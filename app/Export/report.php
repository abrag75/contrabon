<?php

use App\Log_activityinvoice;
use App\Logskontrabon;
use App\Trackingkontrabon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
if ($request->no_kontrabon != null) {
    $name = trim($request->no_kontrabon);
}else{
    $name = 'Kontrabon_Report';
}
#Nama Sheet
$spreadsheet->getActiveSheet()
    ->setTitle('Laporan Kontrabon');

#Sheet yang di tampilkan saat document di buka
$spreadsheet->setActiveSheetIndex(0);

$no_colom = 3;
$child_no_colom = 4;
$spreadsheet->setActiveSheetIndex(0)
    ->setCellValue('A1', 'Laporan Kontrabon')
    // ->setCellValue('A'.$no_colom, 'No')
    ->setCellValue('A'.$no_colom, 'Tanggal')
    ->setCellValue('B'.$no_colom, 'No Kontrabon')
    ->setCellValue('C'.$no_colom, 'Suplier')
    ->setCellValue('D'.$no_colom, 'No Invoice')
    ->setCellValue('E'.$no_colom, 'Nominal Invoice')
    ->setCellValue('F'.$no_colom, 'Status')
    ->setCellValue('G'.$no_colom, 'Jadwal Bayar 1')
    ->setCellValue('H'.$no_colom, 'Tagihan 1')
    ->setCellValue('I'.$no_colom, 'Jadwal Bayar 2')
    ->setCellValue('J'.$no_colom, 'Tagihan 2')
    ->setCellValue('K'.$no_colom, 'Jadwal Bayar 3')
    ->setCellValue('L'.$no_colom, 'Tagihan 3')
    ->setCellValue('M'.$no_colom, 'Log Activity')
    ->setCellValue('M'.$child_no_colom, 'Finance-Accounting')
    ->setCellValue('N'.$child_no_colom, 'Accounting-Divisi Bersangkutan')
    ->setCellValue('O'.$child_no_colom, 'Divisi Bersangkutan-Accounting')
    ->setCellValue('P'.$child_no_colom, 'Accounting-Finance')
    ->setCellValue('Q'.$child_no_colom, 'Finance-Direksi')
    ->setCellValue('R'.$child_no_colom, 'Finance-Divisi Bersngkutan')
    ->setCellValue('S'.$child_no_colom, 'Finance-Direksi')
    ->setCellValue('T'.$child_no_colom, 'Finance Bayar')
    ->setCellValue('U'.$no_colom, 'ID SMIS')
    ->setCellValue('V'.$no_colom, 'FINANCE')
    ;

    #column note finance
    $columnawalfinance = 'V';
    if ($notefinance != null) {
        for ($i=0; $i < $notefinance->totalnote; $i++) { 
            $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue($columnawalfinance.$child_no_colom, 'Note '.($i+1));
            $columnawalfinance++;
        }
    }else{
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue($columnawalfinance.$child_no_colom, '');
    }
    #tambah 1 kolom terakhir untuk kolom finance
    $tambah1colomfinance = 1;
    $colomnakhirfinance = $columnawalfinance;
    $colomnawalaccounting = $colomnakhirfinance;
    for ($k=0; $k < $tambah1colomfinance; $k++) { 
        $colomnawalaccounting++;
    };
    $spreadsheet->setActiveSheetIndex(0)
    ->setCellValue($colomnawalaccounting.$no_colom, 'ACCOUNTING');

    #column note accounting
    $colomnakhiraccounting = $colomnawalaccounting;
    if ($noteaccounting != null) {
        for ($i=0; $i < $noteaccounting->totalnote; $i++) { 
            $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue($colomnakhiraccounting.$child_no_colom, 'Note '.($i+1));
            $colomnakhiraccounting++;
        }
    }else{
        $spreadsheet->setActiveSheetIndex(0)
        ->setCellValue($colomnakhiraccounting.$child_no_colom, '');
    }

#colum autosize
$spreadsheet->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('S')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('T')->setAutoSize(true);
// $spreadsheet->getActiveSheet()->getColumnDimension('U')->setAutoSize(true);
// $spreadsheet->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);

#merge cell & colum
$spreadsheet->getActiveSheet()
    ->mergeCells('A1:I1')
    ->mergeCells('A'.$no_colom.':A'.$child_no_colom)
    ->mergeCells('B'.$no_colom.':B'.$child_no_colom)
    ->mergeCells('C'.$no_colom.':C'.$child_no_colom)
    ->mergeCells('D'.$no_colom.':D'.$child_no_colom)
    ->mergeCells('E'.$no_colom.':E'.$child_no_colom)
    ->mergeCells('F'.$no_colom.':F'.$child_no_colom)
    ->mergeCells('G'.$no_colom.':G'.$child_no_colom)
    ->mergeCells('H'.$no_colom.':H'.$child_no_colom)
    ->mergeCells('I'.$no_colom.':I'.$child_no_colom)
    ->mergeCells('J'.$no_colom.':J'.$child_no_colom)
    ->mergeCells('K'.$no_colom.':K'.$child_no_colom)
    ->mergeCells('L'.$no_colom.':L'.$child_no_colom)
    ->mergeCells('M'.$no_colom.':T'.$no_colom)
    ->mergeCells('V'.$no_colom.':'.$columnawalfinance.$no_colom)
    ->mergeCells($colomnawalaccounting.$no_colom.':'.$colomnakhiraccounting.$no_colom)
    // ->mergeCells('I'.$no_colom.':I'.$child_no_colom)
    // ->mergeCells('J'.$no_colom.':J'.$child_no_colom)
    ;

#Set Horizontal center text
$spreadsheet->getActiveSheet()
    ->getStyle('A1:I1')->getAlignment()->setHorizontal('center');
$spreadsheet->getActiveSheet()
    ->getStyle('A'.$no_colom.':V'.$child_no_colom)->getAlignment()->setHorizontal('center')->setVertical('center');

    $worksheet = $spreadsheet->getActiveSheet();
    $i = 5;
    $start = 5;
    $startRow = -1;
    $previousKey = '';

    foreach ($data as $key => $value) {
        if($startRow == -1){
            $startRow = $i;
            $previousKey = $value->no_kontrabon;
        }

        $nextKey = isset($data[$key+1]) ? $data[$key+1]->no_kontrabon : null;

        if($i >= $startRow && (($previousKey <> $nextKey) || ($nextKey == null))){
            $cellToMergeA = 'A'.$startRow.':A'.$i;
            $cellToMergeB = 'B'.$startRow.':B'.$i;
            $cellToMergeC = 'C'.$startRow.':C'.$i;
            $cellToMergeG = 'G'.$startRow.':G'.$i;
            $cellToMergeH = 'H'.$startRow.':H'.$i;
            $cellToMergeI = 'I'.$startRow.':I'.$i;
            $cellToMergeJ = 'J'.$startRow.':J'.$i;
            $cellToMergeK = 'K'.$startRow.':K'.$i;
            $cellToMergeL = 'L'.$startRow.':L'.$i;
            // $cellToMergeU = 'U'.$startRow.':'.$columnawalaccounting.$i;
            // $cellToMergedinamic = $colomakhirfinance.$startRow.':'.$colomakhirfinance.$i;

            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeA)->getStyle($cellToMergeA)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeB)->getStyle($cellToMergeB)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeC)->getStyle($cellToMergeC)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeG)->getStyle($cellToMergeG)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeH)->getStyle($cellToMergeH)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeI)->getStyle($cellToMergeI)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeJ)->getStyle($cellToMergeJ)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeK)->getStyle($cellToMergeK)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeL)->getStyle($cellToMergeL)->getAlignment()->setVertical('center');
            // $spreadsheet->getActiveSheet()->mergeCells($cellToMergeU)->getStyle($cellToMergeU);
            // $spreadsheet->getActiveSheet()->mergeCells($cellToMergedinamic)->getStyle($cellToMergedinamic);
            $startRow = -1;
        }

        // $worksheet->setCellValue('A'.$i, $no++);
        $worksheet->setCellValue('A'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->created_at)))->getStyle('A'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        $worksheet->setCellValue('B'.$i, $value->no_kontrabon);
        $worksheet->setCellValue('C'.$i, $value->supplier);
        $worksheet->setCellValue('D'.$i, $value->no_invoice);
        if ($value->flag_split > 0) {
            $nominalinvoice = 0;
            $statusbayar = 'Invoice tidak ada di kontrabon ini';
        }else{
            $nominalinvoice = $value->nominal_invoice;
            $statusbayar = ($value->status_bayar == '1') ? 'Lunas':'Belum Lunas';
        }
        $worksheet->setCellValue('E'.$i, $nominalinvoice)->getStyle('E'.$i)->getNumberFormat()->setFormatCode('#,###');
        $worksheet->setCellValue('F'.$i, $statusbayar);

        $worksheet->setCellValue('G'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->tanggal_bayar)))->getStyle('G'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");

        $worksheet->setCellValue('H'.$i, $value->nominal)->getStyle('H'.$i)->getNumberFormat()->setFormatCode('#,###');

        $worksheet->setCellValue('I'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->tanggal_bayar2)))->getStyle('I'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");

        $worksheet->setCellValue('J'.$i, $value->nominal2)->getStyle('J'.$i)->getNumberFormat()->setFormatCode('#,###');

        $worksheet->setCellValue('K'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->tanggal_bayar3)))->getStyle('K'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");

        $worksheet->setCellValue('L'.$i, $value->nominal3)->getStyle('L'.$i)->getNumberFormat()->setFormatCode('#,###');
        $financetoacc = Log_activityinvoice::where('from',$finance)->where('to',$accounting)->where('id_invoice',$value->id)->first();

        if ($financetoacc == null) {
            $worksheet->setCellValue('M'.$i, "");
        }else{
            $worksheet->setCellValue('M'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($financetoacc->created_at)))->getStyle('M'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        $acctoother = Log_activityinvoice::where('from',$accounting)->where('to',"!=",$finance)->where('id_invoice',$value->id)->first();

        if ($acctoother == null) {
            $worksheet->setCellValue('N'.$i, "");
        }else{
            $worksheet->setCellValue('N'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($acctoother->created_at)))->getStyle('N'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        $othertoacc = Log_activityinvoice::where('from',"!=", $finance)->where('to',"=",$accounting)->where('id_invoice',$value->id)->first();

        if ($othertoacc == null) {
            $worksheet->setCellValue('O'.$i, "");
        }else{
            $worksheet->setCellValue('O'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($othertoacc->created_at)))->getStyle('O'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        $acctofinance = Log_activityinvoice::where('from', $accounting)->where('to',"=",$finance)->where('id_invoice',$value->id)->first();

        if ($acctofinance == null) {
            $worksheet->setCellValue('P'.$i, "");
        }else{
            $worksheet->setCellValue('P'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($acctofinance->created_at)))->getStyle('P'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        $accdireksi = Logskontrabon::where('no_kontrabon', $value->no_kontrabon)->where('deskripsi',"Meminta Acc Direktur")->first();

        if ($accdireksi == null) {
            $worksheet->setCellValue('Q'.$i, "");
        }else{
            $worksheet->setCellValue('Q'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($accdireksi->created_at)))->getStyle('Q'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        $financetoother = Log_activityinvoice::where('from', $finance)->where('to',"!=",$accounting)->where('id_invoice',$value->id)->first();

        if ($financetoother == null) {
            $worksheet->setCellValue('R'.$i, "");
        }else{
            $worksheet->setCellValue('R'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($financetoother->created_at)))->getStyle('R'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        $diaccdireksi = Logskontrabon::where('no_kontrabon', $value->no_kontrabon)->where('deskripsi',"Kontrabon di Acc Direktur")->first();

        if ($diaccdireksi == null) {
            $worksheet->setCellValue('S'.$i, "");
        }else{
            $worksheet->setCellValue('S'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($diaccdireksi->created_at)))->getStyle('S'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        if ($value->waktu_pembayaran == null) {
            $worksheet->setCellValue('T'.$i, "");
        }else{
            $worksheet->setCellValue('T'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->waktu_pembayaran)))->getStyle('T'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        $idsmis = App\smis::select('idsmis')->where('id_kontrabon',$value->idkontrabon)->get();
        if (count($idsmis) > 0) {
            if (count($idsmis) > 1) {
                $smisids = array();
                foreach ($idsmis as $d => $row) {
                    $smisids[] .= $row->idsmis;
                }
                $smis = implode(",",$smisids);
            }else{
                foreach ($idsmis as $d => $row) {
                    $smis = $row->idsmis;
                }
            }
        }else{
            $smis = '';
        }

        $worksheet->setCellValue('U'.$i, $smis);

        #cell note Finance
        $ceknotefinance = Trackingkontrabon::select('deskripsi')
        ->where('deskripsi','like',"Menambahkan Note%")
        ->where('divisi',$finance)
        ->where('id_kontrabon',$value->idkontrabon)->get();

        $columnawalisifinance = 'V';
        if ($ceknotefinance->isEmpty()) {
            $worksheet->setCellValue('V'.$i, "");
        }else{
            foreach ($ceknotefinance as $key => $v) {
                $worksheet->setCellValue($columnawalisifinance.$i, substr($v->deskripsi,19));
                $columnawalisifinance++;
            }
        }

        $tambah1colomterakhirfinance = 1;
        $colomnterakhirfinance = $columnawalisifinance;
        for ($k=0; $k < $tambah1colomterakhirfinance; $k++) { 
            $colomnterakhirfinance++;
        };

        #cell note Accounting
        $ceknoteaccounting = Trackingkontrabon::select('deskripsi')
        ->where('deskripsi','like',"Menambahkan Note%")
        ->where('divisi',$accounting)
        ->where('id_kontrabon',$value->idkontrabon)->get();

        $columnawalisiaccounting = $colomnawalaccounting;
        if ($ceknoteaccounting->isEmpty()) {
            $worksheet->setCellValue($columnawalisiaccounting.$i, "");
        }else{
            foreach ($ceknoteaccounting as $key => $va) {
                $worksheet->setCellValue($columnawalisiaccounting.$i, substr($va->deskripsi,19));
                $columnawalisiaccounting++;
            }
        }
        $i++;
    }

    $spreadsheet->getActiveSheet()->mergeCells('A'.($i).':D'.($i))->setCellValue('A'.($i), 'Total');

    $worksheet->setCellValue('E'.($i), "=SUM(E".$start.":E".($i-1).")")->getStyle('E'.($i))->getNumberFormat()->setFormatCode('#,###');

    $spreadsheet->getActiveSheet()
        ->getStyle('A'.($i).':D'.($i))->getAlignment()->setHorizontal('center')->setVertical('center');
// Save
// Redirect output to a client’s web browser (Xlsx)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename='.$name.'.xlsx');
header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
header('Cache-Control: max-age=1');

// If you're serving to IE over SSL, then the following may be needed
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header('Pragma: public'); // HTTP/1.0

$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
$writer->save('php://output');
exit;
