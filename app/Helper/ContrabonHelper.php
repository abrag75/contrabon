<?php

namespace App\Helper;

use Illuminate\Support\Facades\Log;

class ContrabonHelper {
    public static function TagihanStatus($status, $lastDivision, $division) {
        if ($lastDivision == '2') {
            $division = $division->firstWhere('id', $lastDivision)->divisi;
        }else{
            $division = '';
        }
        $allstatus = [
            '0' => 'Draft',
            '1' => 'On Proses',
            '2' => 'On Proses Accounting',
            '3' => 'On Proses '.$division,
            '4' => 'On Proses Finance',
            '5' => 'On Proses Finance',
            '6' => 'Selesai',
            '10' => 'Batal'
        ];

        return $allstatus[$status];
    }

    public static function LogSave($th) {
        Log::error('Error: '.$th->getMessage().' in '.$th->getFile().' on line '.$th->getLine());
    }
}