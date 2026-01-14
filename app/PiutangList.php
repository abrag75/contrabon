<?php

namespace App;

use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;

class PiutangList extends Model
{
    protected $table = 'piutang_lists';

    protected $fillable = [
        'uid',
        'companyidgroup',
        'companyid',
        'company',
        'area',
        'arno',
        'invoiceno',
        'ardate',
        'duedate',
        'aramount',
        'amount',
        'status',
        'isemail',
        'isblacklist',
        'date_lastsend'
    ];

    public static function getGenerateUid() {
        $uid = Str::uuid()->toString();
        return $uid;
    }

    public static function syncronize() {
        $client = new Client();
        $response = $client->get(config('smis.smisapi').'arlist');
        $data = json_decode($response->getBody(), true);
        $keysFromApi = [];
        DB::beginTransaction();
        try {
            foreach($data['data'] as $k => $value) {
                $arno = isset($value['arno']) ? (int)$value['arno'] : 0;
                if ($arno === 0) {
                    continue;
                }

                $duedate = Carbon::parse($value['duedate'])->format('Y-m-d');
                $ardate = Carbon::parse($value['ardate'])->format('Y-m-d');
                $uid = self::getGenerateUid();
                $keysFromApi[] = $value['companyidgroup'].'|'.$arno.'|'.$duedate;
                $key = $value['companyidgroup'].'|'.$arno.'|'.$duedate;
                #$keysFromApi[$key] = true;

                PiutangList::updateOrCreate(
                    [
                        'companyidgroup'=> $value['companyidgroup'],
                        'arno'          => $arno,
                        'duedate'       => $duedate,
                    ],
                    [
                        'uid'           => $uid,
                        'companyidgroup'=> $value['companyidgroup'],
                        'companyid'     => $value['companyid'],
                        'company'       => $value['company'],
                        'area'          => $value['area'],
                        'arno'          => $arno,
                        'invoiceno'     => $value['invoiceno'],
                        'ardate'        => $ardate,
                        'duedate'       => $duedate,
                        'aramount'      => $value['aramount'],
                        'amount'        => $value['amount'],
                    ]
                );
            }

            if (!empty($keysFromApi)) {
                PiutangList::where('status', 0) // Cuma cek yang masih aktif
                ->whereRaw("CONCAT(companyidgroup, '|', arno, '|', duedate) NOT IN ('" . implode("','", $keysFromApi) . "')")
                ->update(['status' => 1]);
                // $all = PiutangList::select('id','companyidgroup','arno','duedate')
                // ->where('status',0)
                // ->get();

                // foreach ($all as $row) {
                //     $key = $row->companyidgroup.'|'.$row->arno.'|'.$row->duedate;
                //     if (!isset($keysFromApi[$key])) {
                //         $row->update(['status' => 1]);
                //     }
                // }

                #PiutangList::whereNotIn('arno', $arnoFromApi)->update(['status' => 1]);
            }
            DB::commit();
            $status = 200;
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Error: '.$th->getMessage().' in '.$th->getFile().' on line '.$th->getLine());
            $status = 500;
        }
        return $status;
    }
}
