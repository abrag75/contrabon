<?php

namespace App\Jobs;

use Carbon\Carbon;
use App\PiutangList;
use App\Mail\SendEmailAR;
use Illuminate\Support\Str;
use Illuminate\Bus\Queueable;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use PhpOffice\PhpWord\TemplateProcessor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class GenerateARJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    private $companys;
    private $ids;
    private $email;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($ids, $companys, $email)
    {
        $this->ids = $ids;
        $this->companys = $companys;
        $this->email = $email;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $piutang = PiutangList::whereIn('id', $this->ids)
                ->where('companyid', $this->companys)
                ->where('isblacklist', 0)
                ->orderby('duedate', 'asc')
                ->get();

            if ($piutang->isEmpty()) {
                throw new \Exception('Data piutang kosong');
            }

            $template = new TemplateProcessor(storage_path('app/template/template_piutang.docx'));
            $template->setValue('dateTitle', 'Jakarta, ' . now()->translatedFormat('d F Y'));
            $template->setValue('company', $piutang->first()->company);
            $template->setValue('area', $piutang->first()->area);
            $template->setValue('total_amount', number_format($piutang->sum('aramount'), 0, ',', '.'));
            $template->cloneRow('invoiceno', $piutang->count());

            foreach ($piutang as $i => $row) {
                $index = $i + 1;
                $template->setValue("company#{$index}", $row['company']);
                $template->setValue("arno#{$index}", $row['arno']);
                $template->setValue("invoiceno#{$index}", $row['invoiceno']);
                $template->setValue("date#{$index}", Carbon::parse($row['date'])->format('d/m/Y'));
                $template->setValue("duedate#{$index}", Carbon::parse($row['duedate'])->format('d/m/Y'));
                $template->setValue("aramount#{$index}", number_format($row['aramount'], 0, ',', '.'));
            }

            $companySlug = Str::slug($piutang->first()->company);

            $docxPath = storage_path("app/tmp/ar_{$companySlug}_" . uniqid() . ".docx");
            $template->saveAs($docxPath);

            $toEmails = $this->email->pluck('email')->unique()->values()->toArray();

            $emailCC = collect(['finance@unitamasarimas.co.id'])
                ->merge(
                    $this->email
                        ->pluck('ccEmail')
                        ->flatten()
                        ->pluck('email')
                )
            ->unique()
            ->values()
            ->toArray();

            Mail::to($toEmails)
                ->cc($emailCC)
                ->send(new SendEmailAR($piutang->first()->company, $docxPath));

            if (file_exists($docxPath)) {
                unlink($docxPath);
            }

            foreach ($piutang as $p => $value) {
                $value->update([
                    'isemail'       => $value->isemail + 1,
                    'date_lastsend' => now()
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('AR Job failed', [
                'company' => $this->companys,
                'error'   => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
