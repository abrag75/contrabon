<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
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
    ->setCellValue('E'.$no_colom, 'Tagihan')
    ->setCellValue('F'.$no_colom, 'Log')
    ->setCellValue('F'.$child_no_colom, 'Tanggal')
    ->setCellValue('G'.$child_no_colom, 'Di pegang')
    ->setCellValue('H'.$no_colom, 'Status')
    ->setCellValue('I'.$no_colom, 'Jadwal Bayar')
    ;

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
// $spreadsheet->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);

#merge cell & colum
$spreadsheet->getActiveSheet()
    ->mergeCells('A1:I1')
    ->mergeCells('A'.$no_colom.':A'.$child_no_colom)
    ->mergeCells('B'.$no_colom.':B'.$child_no_colom)
    ->mergeCells('C'.$no_colom.':C'.$child_no_colom)
    ->mergeCells('D'.$no_colom.':D'.$child_no_colom)
    ->mergeCells('E'.$no_colom.':E'.$child_no_colom)
    ->mergeCells('F'.$no_colom.':G'.$no_colom)
    ->mergeCells('H'.$no_colom.':H'.$child_no_colom)
    ->mergeCells('I'.$no_colom.':I'.$child_no_colom)
    // ->mergeCells('J'.$no_colom.':J'.$child_no_colom)
    ;

#Set Horizontal center text
$spreadsheet->getActiveSheet()
    ->getStyle('A1:I1')->getAlignment()->setHorizontal('center');
$spreadsheet->getActiveSheet()
    ->getStyle('A'.$no_colom.':I'.$no_colom)->getAlignment()->setHorizontal('center')->setVertical('center');

$worksheet = $spreadsheet->getActiveSheet();
$i = 5;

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
        $cellToMergeI = 'I'.$startRow.':I'.$i;
        $spreadsheet->getActiveSheet()->mergeCells($cellToMergeA)->getStyle($cellToMergeA)->getAlignment()->setVertical('center');
        $spreadsheet->getActiveSheet()->mergeCells($cellToMergeB)->getStyle($cellToMergeB)->getAlignment()->setVertical('center');
        $spreadsheet->getActiveSheet()->mergeCells($cellToMergeC)->getStyle($cellToMergeC)->getAlignment()->setVertical('center');
        $spreadsheet->getActiveSheet()->mergeCells($cellToMergeI)->getStyle($cellToMergeI)->getAlignment()->setVertical('center');
        $startRow = -1;
    }

    // $worksheet->setCellValue('A'.$i, $no++);
    $worksheet->setCellValue('A'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->created_at)))->getStyle('A'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
    $worksheet->setCellValue('B'.$i, $value->no_kontrabon);
    $worksheet->setCellValue('C'.$i, $value->supplier);
    $worksheet->setCellValue('D'.$i, $value->no_invoice);
    $worksheet->setCellValue('E'.$i, $value->jumlah_tagihan)->getStyle('E'.$i)->getNumberFormat()->setFormatCode('#,###');
    $worksheet->setCellValue('F'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->updated_at)))->getStyle('F'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
    $worksheet->setCellValue('G'.$i, App\Divisi::find($value->divisi_from)->divisi);
    $worksheet->setCellValue('H'.$i, ($value->status_bayar == '1') ? 'Lunas':'Belum Lunas');
    $worksheet->setCellValue('I'.$i, $value->ket_tanggal_bayar);
    #$worksheet->setCellValue('I'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->tanggal_bayar)))->getStyle('I'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
    $i++;
}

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
