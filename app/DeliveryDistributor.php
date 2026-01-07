<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use PhpOffice\PhpSpreadsheet\Reader\Xls;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class DeliveryDistributor extends Model
{
    protected $table = 'delivery_distributors';

    protected $fillable = [
        'company_id','unit_id', 'distributor_id','price','rate','note'
    ];

    public function expedition()
    {
        return $this->belongsTo(Companies::class, 'company_id');
    }

    public function distributor()
    {
        return $this->belongsTo(Companies::class, 'distributor_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public static function Import($file)
    {
        // path file server
        $path = public_path('/importDeliveryDist/');

        // Memeriksa extensi file
        $extension_file = $file->getClientOriginalExtension();

        if (!in_array($extension_file, ['xlsx','xls'])) {
            return response()->json(['message' => 'File harus berupa xlsx atau xls'],500);
        }

        $nama_file = Carbon::now()->timestamp.'.'.$extension_file;

        if ( $file->move($path, $nama_file) ){
            $inputFileName = $path.$nama_file;
            if ($extension_file == 'xlsx') {
                $reader = new Xlsx();
            }else if ($extension_file == 'xls'){
                $reader = new Xls();
            }

            $reader->setReadDataOnly(false);
            $spreadSheet = $reader->load($inputFileName);
            $workSheet = $spreadSheet->getActiveSheet();
            $max = count($workSheet->toArray());
            $startRow = 6;
            $allUnit = Unit::select('id','name')->get();
            $companies = Companies::select('id','code')->get();
            $data = [];
            $created_at = now();
            $updated_at = now();
            for ($i=$startRow; $i <= $max ; $i++) {
                $companyId = trim($workSheet->getCell('A'.$i)->getValue());
                $distributorId = trim($workSheet->getCell('B'.$i)->getValue());
                $unitId = trim($workSheet->getCell('C'.$i)->getValue());
                $price = trim($workSheet->getCell('D'.$i)->getValue() ?? 0);
                $rate = trim($workSheet->getCell('E'.$i)->getValue() ?? 0);
                $note = trim($workSheet->getCell('F'.$i)->getValue());

                $units = $allUnit->filter(function ($item) use ($unitId) {
                    return preg_replace('/\s+/', ' ', $item->name) == preg_replace('/\s+/', ' ', $unitId);
                })->first();
                $company = $companies->where('code', $companyId)->first();
                $dist = $companies->where('code', $distributorId)->first();
                if (!is_null($units) && !is_null($company) && !is_null($dist)) {
                    $data[] = [
                        'company_id'        => (int) $company->id, #dist
                        'unit_id'           => (int) $units->id,
                        'distributor_id'    => (int) $dist->id, #ekspedisi
                        'price'             => $price,
                        'rate'              => $rate,
                        'note'              => $note,
                        'created_at'        => $created_at,
                        'updated_at'        => $updated_at
                    ];
                }
            }
            unlink($inputFileName);
            $delivery = DeliveryDistributor::insert($data);
            return [$delivery];
        }
    }
}
