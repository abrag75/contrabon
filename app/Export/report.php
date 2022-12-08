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
// $child_no_colom = 4;
$child_no_colom = 3;
$spreadsheet->setActiveSheetIndex(0)
    ->setCellValue('A1', ' ')
    // ->setCellValue('A'.$no_colom, 'No')
    ->setCellValue('A'.$no_colom, 'Tanggal')
    ->setCellValue('B'.$no_colom, 'No Kontrabon')
    ->setCellValue('C'.$no_colom, 'Suplier')
    ->setCellValue('D'.$no_colom, 'Jenis')
    ->setCellValue('E'.$no_colom, 'No Invoice')
    ->setCellValue('F'.$no_colom, 'Nominal Invoice')
    ->setCellValue('G'.$no_colom, 'Status')
    ->setCellValue('H'.$no_colom, 'Nominal Kontrabon')
    ->setCellValue('I'.$no_colom, 'Tambahan Lainnya')
    ->setCellValue('J'.$no_colom, 'Total Kontrabon')
    ->setCellValue('K'.$no_colom, 'Jadwal Bayar 1')
    ->setCellValue('L'.$no_colom, 'Tagihan 1')
    ->setCellValue('M'.$no_colom, 'Jadwal Bayar 2')
    ->setCellValue('N'.$no_colom, 'Tagihan 2')
    ->setCellValue('O'.$no_colom, 'Jadwal Bayar 3')
    ->setCellValue('P'.$no_colom, 'Tagihan 3')
    // ->setCellValue('N'.$no_colom, 'Log Activity')
    ->setCellValue('Q'.$no_colom, 'Finance-Accounting')
    ->setCellValue('R'.$no_colom, 'Accounting-Divisi Bersangkutan')
    ->setCellValue('S'.$no_colom, 'Divisi Bersangkutan-Accounting')
    ->setCellValue('T'.$no_colom, 'Accounting-Finance')
    ->setCellValue('U'.$no_colom, 'Finance-Direksi')
    ->setCellValue('V'.$no_colom, 'Finance-Divisi Bersngkutan')
    ->setCellValue('W'.$no_colom, 'Finance-Direksi')
    ->setCellValue('X'.$no_colom, 'Finance Bayar')
    ->setCellValue('Y'.$no_colom, 'ID SMIS')
    // ->setCellValue('W'.$no_colom, 'FINANCE')
    ;

    #column note finance
    $columnawalfinance = 'Z';
    if ($notefinance != null) {
        for ($i=0; $i < $notefinance->totalnote; $i++) { 
            $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue($columnawalfinance.$no_colom, 'Note '.($i+1));
            $columnawalfinance++;
        }
    }else{
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue($columnawalfinance.$no_colom, '');
    }
    #tambah 1 kolom terakhir untuk kolom accounting
    $tambah1colomfinance = 1;
    // $colomnakhirfinance = $columnawalfinance;
    $colomnawalaccounting = $columnawalfinance;
    for ($k=0; $k < $tambah1colomfinance; $k++) { 
        $colomnawalaccounting++;
    };
    // $spreadsheet->setActiveSheetIndex(0)
    // ->setCellValue($colomnawalaccounting.$no_colom, 'ACCOUNTING');

    #column note accounting
    // $colomnakhiraccounting = $colomnawalaccounting;
    if ($noteaccounting != null) {
        for ($l=0; $l < $noteaccounting->totalnote; $l++) { 
            $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue($colomnawalaccounting.$no_colom, 'Note '.($l+1));
            $colomnawalaccounting++;
        }
    }else{
        $spreadsheet->setActiveSheetIndex(0)
        ->setCellValue($colomnawalaccounting.$no_colom, '');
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
$spreadsheet->getActiveSheet()->getColumnDimension('U')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('V')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('W')->setAutoSize(true);
$spreadsheet->getActiveSheet()->getColumnDimension('X')->setAutoSize(true);

// $spreadsheet->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);

#merge cell & colum
$spreadsheet->getActiveSheet()
    ->mergeCells('A1:I1')
    // ->mergeCells('A'.$no_colom.':A'.$child_no_colom)
    // ->mergeCells('B'.$no_colom.':B'.$child_no_colom)
    // ->mergeCells('C'.$no_colom.':C'.$child_no_colom)
    // ->mergeCells('D'.$no_colom.':D'.$child_no_colom)
    // ->mergeCells('E'.$no_colom.':E'.$child_no_colom)
    // ->mergeCells('F'.$no_colom.':F'.$child_no_colom)
    // ->mergeCells('G'.$no_colom.':G'.$child_no_colom)
    // ->mergeCells('H'.$no_colom.':H'.$child_no_colom)
    // ->mergeCells('I'.$no_colom.':I'.$child_no_colom)
    // ->mergeCells('J'.$no_colom.':J'.$child_no_colom)
    // ->mergeCells('K'.$no_colom.':K'.$child_no_colom)
    // ->mergeCells('L'.$no_colom.':L'.$child_no_colom)
    // ->mergeCells('M'.$no_colom.':M'.$child_no_colom)
    // ->mergeCells('N'.$no_colom.':U'.$no_colom)
    // ->mergeCells('N'.$no_colom.':N'.$child_no_colom)
    // ->mergeCells('O'.$no_colom.':O'.$child_no_colom)
    // ->mergeCells('P'.$no_colom.':P'.$child_no_colom)
    // ->mergeCells('Q'.$no_colom.':Q'.$child_no_colom)
    // ->mergeCells('R'.$no_colom.':R'.$child_no_colom)
    // ->mergeCells('S'.$no_colom.':S'.$child_no_colom)
    // ->mergeCells('T'.$no_colom.':T'.$child_no_colom)
    // ->mergeCells('U'.$no_colom.':U'.$child_no_colom)
    // ->mergeCells('V'.$no_colom.':V'.$child_no_colom)
    // ->mergeCells('W'.$no_colom.':'.$columnawalfinance.$no_colom)
    // ->mergeCells($colomnawalaccounting.$no_colom.':'.$colomnakhiraccounting.$no_colom)
    // ->mergeCells('I'.$no_colom.':I'.$child_no_colom)
    // ->mergeCells('J'.$no_colom.':J'.$child_no_colom)
    ;
#Set Horizontal center text
$spreadsheet->getActiveSheet()
    ->getStyle('A1:I1')->getAlignment()->setHorizontal('center');
$spreadsheet->getActiveSheet()
    ->getStyle('A'.$no_colom.':W'.$child_no_colom)->getAlignment()->setHorizontal('center')->setVertical('center');

    $worksheet = $spreadsheet->getActiveSheet();
    $i = 4;
    $start = 4;
    $startRow = -1;
    $previousKey = '';

    foreach ($data as $key => $value) {
        if($startRow == -1){
            $startRow = $i;
            $previousKey = $value->no_kontrabon;
        }

        $nextKey = isset($data[$key+1]) ? $data[$key+1]->no_kontrabon : null;

        if($i >= $startRow && (($previousKey <> $nextKey) || ($nextKey == null))){
            // $cellToMergeA = 'A'.$startRow.':A'.$i;
            // $cellToMergeB = 'B'.$startRow.':B'.$i;
            // $cellToMergeC = 'C'.$startRow.':C'.$i;
            // $cellToMergeD = 'D'.$startRow.':D'.$i;
            $cellToMergeH = 'H'.$startRow.':H'.$i;
            $cellToMergeI = 'I'.$startRow.':I'.$i;
            $cellToMergeJ = 'J'.$startRow.':J'.$i;
            $cellToMergeK = 'K'.$startRow.':K'.$i;
            $cellToMergeL = 'L'.$startRow.':L'.$i;
            $cellToMergeM = 'M'.$startRow.':M'.$i;
            $cellToMergeU = 'U'.$startRow.':U'.$i;
            $cellToMergeV = 'V'.$startRow.':V'.$i;
            // $cellToMergeU = 'U'.$startRow.':'.$columnawalaccounting.$i;
            // $cellToMergedinamic = $colomakhirfinance.$startRow.':'.$colomakhirfinance.$i;

            // $spreadsheet->getActiveSheet()->mergeCells($cellToMergeA)->getStyle($cellToMergeA)->getAlignment()->setVertical('center');
            // $spreadsheet->getActiveSheet()->mergeCells($cellToMergeB)->getStyle($cellToMergeB)->getAlignment()->setVertical('center');
            // $spreadsheet->getActiveSheet()->mergeCells($cellToMergeC)->getStyle($cellToMergeC)->getAlignment()->setVertical('center');
            // $spreadsheet->getActiveSheet()->mergeCells($cellToMergeD)->getStyle($cellToMergeD)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeH)->getStyle($cellToMergeH)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeI)->getStyle($cellToMergeI)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeJ)->getStyle($cellToMergeJ)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeK)->getStyle($cellToMergeK)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeL)->getStyle($cellToMergeL)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeM)->getStyle($cellToMergeM)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeU)->getStyle($cellToMergeU)->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->mergeCells($cellToMergeV)->getStyle($cellToMergeV)->getAlignment()->setVertical('center');
            // $spreadsheet->getActiveSheet()->mergeCells($cellToMergeU)->getStyle($cellToMergeU);
            // $spreadsheet->getActiveSheet()->mergeCells($cellToMergedinamic)->getStyle($cellToMergedinamic);
            $startRow = -1;
        }

        // $worksheet->setCellValue('A'.$i, $no++);
        $worksheet->setCellValue('A'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->created_at)))->getStyle('A'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        $worksheet->setCellValue('B'.$i, $value->no_kontrabon);
        $worksheet->setCellValue('C'.$i, $value->supplier);
        $worksheet->setCellValue('D'.$i, $value->jeniskontrabon);
        $worksheet->setCellValue('E'.$i, $value->no_invoice);
        if ($value->status == 10) {
            $nominalinvoice = 0;
            $statusbayar = 'Batal';
        }else{
            if ($value->flag_split > 0) {
                $nominalinvoice = 0;
                $statusbayar = 'Invoice tidak ada di kontrabon ini, '.$value->remarks;
            }else{
                $nominalinvoice = $value->nominal_invoice;
                $statusbayar = ($value->status_bayar == '1') ? 'Lunas':'Belum Lunas';
            }
        }
        $worksheet->setCellValue('F'.$i, $nominalinvoice)->getStyle('F'.$i)->getNumberFormat()->setFormatCode('#,###');
        
        $worksheet->setCellValue('G'.$i, $statusbayar);

        $worksheet->setCellValue('H'.$i, $data->where('id_kontrabon',$value->id_kontrabon)->sum('nominal_invoice'))->getStyle('H'.$i)->getNumberFormat()->setFormatCode('#,###');

        $sourcenominal = $additionalcb->where('id_kontrabon',$value->id_kontrabon);
        // $data->where('id_kontrabon',$value->id_kontrabon);
        
        $othernominal = 0;
        if (count($sourcenominal) > 0) {
            foreach ($sourcenominal as $key => $value) {
                if ($value->param_regex != null) {
                    $othernominal -= $value->nominal_addition;
                }else{
                    $othernominal += $value->nominal_addition;
                }
            }
        }
        $worksheet->setCellValue('I'.$i, $othernominal)->getStyle('I'.$i)->getNumberFormat()->setFormatCode('#,###');

        $worksheet->setCellValue('J'.$i, '=H'.$i.'+ I'.$i)->getStyle('J'.$i)->getNumberFormat()->setFormatCode('#,###');

        $worksheet->setCellValue('K'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->tanggal_bayar)))->getStyle('K'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");

        $worksheet->setCellValue('L'.$i, $value->nominal)->getStyle('L'.$i)->getNumberFormat()->setFormatCode('#,###');

        $worksheet->setCellValue('M'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->tanggal_bayar2)))->getStyle('M'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");

        $worksheet->setCellValue('N'.$i, $value->nominal2)->getStyle('N'.$i)->getNumberFormat()->setFormatCode('#,###');

        $worksheet->setCellValue('O'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->tanggal_bayar3)))->getStyle('O'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");

        $worksheet->setCellValue('P'.$i, $value->nominal3)->getStyle('P'.$i)->getNumberFormat()->setFormatCode('#,###');
        $financetoacc = Log_activityinvoice::where('from',$finance)->where('to',$accounting)->where('id_invoice',$value->id)->first();

        if ($financetoacc == null) {
            $worksheet->setCellValue('Q'.$i, "");
        }else{
            $worksheet->setCellValue('Q'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($financetoacc->created_at)))->getStyle('Q'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        $acctoother = Log_activityinvoice::where('from',$accounting)->where('to',"!=",$finance)->where('id_invoice',$value->id)->first();

        if ($acctoother == null) {
            $worksheet->setCellValue('R'.$i, "");
        }else{
            $worksheet->setCellValue('R'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($acctoother->created_at)))->getStyle('R'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        $othertoacc = Log_activityinvoice::where('from',"!=", $finance)->where('to',"=",$accounting)->where('id_invoice',$value->id)->first();

        if ($othertoacc == null) {
            $worksheet->setCellValue('S'.$i, "");
        }else{
            $worksheet->setCellValue('S'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($othertoacc->created_at)))->getStyle('S'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        $acctofinance = Log_activityinvoice::where('from', $accounting)->where('to',"=",$finance)->where('id_invoice',$value->id)->first();

        if ($acctofinance == null) {
            $worksheet->setCellValue('T'.$i, "");
        }else{
            $worksheet->setCellValue('T'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($acctofinance->created_at)))->getStyle('T'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        $accdireksi = Logskontrabon::where('no_kontrabon', $value->no_kontrabon)->where('deskripsi',"Meminta Acc Direktur")->first();

        if ($accdireksi == null) {
            $worksheet->setCellValue('U'.$i, "");
        }else{
            $worksheet->setCellValue('U'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($accdireksi->created_at)))->getStyle('U'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        $financetoother = Log_activityinvoice::where('from', $finance)->where('to',"!=",$accounting)->where('id_invoice',$value->id)->first();

        if ($financetoother == null) {
            $worksheet->setCellValue('V'.$i, "");
        }else{
            $worksheet->setCellValue('V'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($financetoother->created_at)))->getStyle('V'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        $diaccdireksi = Logskontrabon::where('no_kontrabon', $value->no_kontrabon)->where('deskripsi',"Kontrabon di Acc Direktur")->first();

        if ($diaccdireksi == null) {
            $worksheet->setCellValue('W'.$i, "");
        }else{
            $worksheet->setCellValue('W'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($diaccdireksi->created_at)))->getStyle('W'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
        }

        if ($value->waktu_pembayaran == null) {
            $worksheet->setCellValue('X'.$i, "");
        }else{
            $worksheet->setCellValue('X'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->waktu_pembayaran)))->getStyle('X'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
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

        $worksheet->setCellValue('Y'.$i, $smis);

        #cell note Finance
        $ceknotefinance = Trackingkontrabon::select('deskripsi')
        ->where('deskripsi','like',"Menambahkan Note%")
        ->where('divisi',$finance)
        ->where('id_kontrabon',$value->idkontrabon)->get();

        $columnawalisifinance = 'Z';
        if ($ceknotefinance->isEmpty()) {
            $worksheet->setCellValue('Z'.$i, "");
        }else{
            foreach ($ceknotefinance as $key => $v) {
                $worksheet->setCellValue($columnawalisifinance.$i, substr($v->deskripsi,19));
                $columnawalisifinance++;
            }
        }

        $tambah1colomterakhirfinance = 1;
        // $colomnterakhirfinance = $columnawalisifinance;
        for ($k=0; $k < $tambah1colomterakhirfinance; $k++) { 
            $columnawalisifinance++;
        };

        #cell note Accounting
        $ceknoteaccounting = Trackingkontrabon::select('deskripsi')
        ->where('deskripsi','like',"Menambahkan Note%")
        ->where('divisi',$accounting)
        ->where('id_kontrabon',$value->idkontrabon)->get();

        $columnawalisiaccounting = $columnawalisifinance;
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

    $spreadsheet->getActiveSheet()->mergeCells('A'.($i).':E'.($i))->setCellValue('A'.($i), 'Total');

    $worksheet->setCellValue('F'.($i), "=SUM(F".$start.":F".($i-1).")")->getStyle('F'.($i))->getNumberFormat()->setFormatCode('#,###');

    $spreadsheet->getActiveSheet()
        ->getStyle('A'.($i).':E'.($i))->getAlignment()->setHorizontal('center')->setVertical('center');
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
