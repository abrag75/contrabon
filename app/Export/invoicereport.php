<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;

$spreadsheet = new Spreadsheet();
// if ($request->no_kontrabon != null) {
//     $name = trim($request->no_kontrabon);
// }else{
    $name = 'Kontrabon_Report';
// }
$worksheet = $spreadsheet->getActiveSheet();

#Nama Sheet
$spreadsheet->getActiveSheet()
    ->setTitle('Faktur Kontrabon');

#Sheet yang di tampilkan saat document di buka
$spreadsheet->setActiveSheetIndex(0);

#header
$spreadsheet->setActiveSheetIndex(0)
    ->setCellValue('A2','PT UNITAMA SARI MAS')
    ->setCellValue('A3','Jl Raya Pluit Selatan Blok S No 3 Jakarta 14450')
    ->setCellValue('A4','Tel (021) 6680103 (Hunting) Fax (021) 6680104')
    ->setCellValue('F2','No CB')
    ->setCellValue('F3','Tanggal')
    ->setCellValue('D6','CONTRABON')
    ->setCellValue('A7','Supplier')
    ->setCellValue('A8','Tanggal Bayar');

#set width colum
$worksheet->getColumnDimension('C')->setWidth(18);

#bold font
$worksheet->getStyle("A2")->getFont()->setBold(true);
$worksheet->getStyle("F2")->getFont()->setBold(true);
$worksheet->getStyle("F3")->getFont()->setBold(true);
$worksheet->getStyle("D6")->getFont()->setBold(true);
$worksheet->getStyle("A7:C10")->getFont()->setBold(true);
// $worksheet->getStyle("A8")->getFont()->setBold(true);

#setunderline
$worksheet->getStyle("D6")->getFont()->setunderline(true)->setsize(12);

#header faktur
$no_colom = 12;
// $child_no_colom = 4;
$spreadsheet->setActiveSheetIndex(0)
    ->setCellValue('A'.$no_colom, 'No')
    ->setCellValue('B'.$no_colom, 'Tgl Faktur')
    ->setCellValue('C'.$no_colom, 'No Faktur')
    ->setCellValue('E'.$no_colom, 'Nilai');

#set border top bottom\
$worksheet->getStyle("A".$no_colom.":G".$no_colom)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THICK);
$worksheet->getStyle("A".$no_colom.":G".$no_colom)->getBorders()->getBottom()->setBorderStyle(Border::BORDER_DOTTED);

#set hight cell
$worksheet->getRowDimension($no_colom)->setRowHeight(30);

#align top
$worksheet->getStyle("A".$no_colom.":G".$no_colom)->getAlignment()->setVertical('top');
if (count($data) > 0) {
    $worksheet->setCellValue('G2', $data[0]->kontrabon->no_kontrabon)->getStyle('G2')->getAlignment()->setHorizontal('right');
    $worksheet->setCellValue('G3', date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($data[0]->kontrabon->created_at)))->getStyle('G3')->getNumberFormat()->setFormatCode("dd/mm/YYYY");
    #supplier
    $worksheet->setCellValue('B7', $data[0]->kontrabon->supplier);
    #Tanggal Bayar
    $worksheet->setCellValue('B8', '1.');
    $worksheet->setCellValue('B9', '2.');
    $worksheet->setCellValue('B10', '3.');
    if ($data[0]->kontrabon->tanggal_bayar != null) {
        $worksheet->setCellValue('C8', date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($data[0]->kontrabon->tanggal_bayar)))->getStyle('C8')->getNumberFormat()->setFormatCode("dd/mm/YYYY");
    }
    if ($data[0]->kontrabon->tanggal_bayar2 != null) {
        $worksheet->setCellValue('C9', date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($data[0]->kontrabon->tanggal_bayar2)))->getStyle('C9')->getNumberFormat()->setFormatCode("dd/mm/YYYY");
    }
    if ($data[0]->kontrabon->tanggal_bayar3 != null) {
        $worksheet->setCellValue('C10', date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($data[0]->kontrabon->tanggal_bayar3)))->getStyle('C10')->getNumberFormat()->setFormatCode("dd/mm/YYYY");
    }
}

$no_isicolom = 13;
$no = 1;
if (count($data) > 0) {
foreach ($data as $key => $value) {
    $worksheet->setCellValue('A'.$no_isicolom, $no++);
    $worksheet->setCellValue('B'.$no_isicolom, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->tgl_faktur)))->getStyle('B'.$no_isicolom)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
    $worksheet->setCellValue('C'.$no_isicolom, "'".$value->no_invoice);
    $worksheet->setCellValue('F'.$no_isicolom, $value->nominal_invoice)->getStyle('F'.$no_isicolom)->getNumberFormat()->setFormatCode('#,##0');
    $worksheet->mergeCells('F'.$no_isicolom.':G'.$no_isicolom);
    $no_isicolom++;
}
}
#Total Rp
$no_total = $no_isicolom+1;
$worksheet->setCellValue('E'.$no_total, 'Total Rp.');
$worksheet->mergeCells('F'.$no_total.':G'.$no_total)->getStyle('F'.$no_total.':G'.$no_total)->getAlignment()->setHorizontal('right');
$worksheet->setCellValue('F'.$no_total, '=sum(F9:F'.$no_isicolom.')')->getStyle('F'.$no_total)->getNumberFormat()->setFormatCode('#,##0');
#lain-lain
$no_lain = $no_total+2;
$baris = 1;
$worksheet->mergeCells('A'.$no_lain.':B'.$no_lain);
$worksheet->setCellValue('A'.$no_lain, 'Lain-lain');
if (count($additional) > 0) {
    foreach ($additional as $key => $value) {
        $worksheet->setCellValue('A'.($no_lain+$baris), $baris.'. '.$value->keterangan);
        $worksheet->mergeCells('A'.($no_lain+$baris).':D'.($no_lain+$baris))->getStyle('A'.($no_lain+$baris).':D'.($no_lain+$baris));
        if ($value->param_regex != null) {
            $regex = '-';
        }else{
            $regex = '';
        }
        $worksheet->setCellValue('F'.($no_lain+$baris), $regex.$value->nominal_addition)->getStyle('F'.($no_lain+$baris))->getNumberFormat()->setFormatCode('#,##0');
        $worksheet->mergeCells('F'.($no_lain+$baris).':G'.($no_lain+$baris))->getStyle('F'.($no_lain+$baris).':G'.($no_lain+$baris))->getAlignment()->setHorizontal('right');
        $baris++;
    }
}else{
    $worksheet->setCellValue('A'.($no_lain+1), '1');
    $worksheet->mergeCells('F'.($no_lain+1).':G'.($no_lain+1))->getStyle('F'.($no_lain+1).':G'.($no_lain+1))->getAlignment()->setHorizontal('right');
}
#Total tambah
$worksheet->setCellValue('E'.($no_lain+$baris), 'Total Rp.');
$worksheet->setCellValue('F'.($no_lain+$baris), '=sum(F'.($no_lain+1).':F'.($no_lain+$baris-1).')')->getStyle('F'.($no_lain+$baris))->getNumberFormat()->setFormatCode('#,##0');;
$worksheet->mergeCells('F'.($no_lain+$baris).':G'.($no_lain+$baris))->getStyle('F'.($no_lain+$baris).':G'.($no_lain+$baris))->getAlignment()->setHorizontal('right');

#total All
$no_totalall = $no_lain+$baris;
$worksheet->setCellValue('E'.($no_totalall+2), 'TOTAL');
$worksheet->setCellValue('F'.($no_totalall+2), '=F'.$no_total.'+F'.($no_lain+$baris))->getStyle('F'.($no_totalall+2))->getNumberFormat()->setFormatCode('#,##0');
$worksheet->mergeCells('F'.($no_totalall+2).':G'.($no_totalall+2))->getStyle('F'.($no_totalall+2).':G'.($no_totalall+2))->getAlignment()->setHorizontal('right');
#set hight cell
$worksheet->getRowDimension($no_totalall+2)->setRowHeight(30);

#set border top bottom\
$worksheet->getStyle('A'.($no_totalall+2).':G'.($no_totalall+2))->getBorders()->getTop()->setBorderStyle(Border::BORDER_THICK);
$worksheet->getStyle('A'.($no_totalall+2).':G'.($no_totalall+2))->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THICK);

#align top
$worksheet->getStyle('A'.($no_totalall+2).':G'.($no_totalall+2))->getAlignment()->setVertical('top');

$no_acc = ($no_totalall+2)+2;
$worksheet->setCellValue('A'.$no_acc, 'Acc :');
$worksheet->setCellValue('A'.($no_acc+2), 'Acc :');
$worksheet->setCellValue('A'.($no_acc+4), 'Acc :');
$worksheet->setCellValue('A'.($no_acc+6), 'Acc :');

#colum autosize
$worksheet->getColumnDimension('A')->setAutoSize(true);
$worksheet->getColumnDimension('B')->setAutoSize(true);
// $worksheet->getColumnDimension('C')->setAutoSize(true);
$worksheet->getColumnDimension('F')->setAutoSize(true);
$worksheet->getColumnDimension('G')->setAutoSize(true);

// #merge cell & colum
$spreadsheet->getActiveSheet()
    ->mergeCells('A2:C2')
    ->mergeCells('A3:C3')
    ->mergeCells('A4:C4');

#bold font
$worksheet->getStyle("A".$no_colom.":G".($no_acc+6))->getFont()->setBold(true);

// #Set Horizontal center text
// $spreadsheet->getActiveSheet()
//     ->getStyle('A1:I1')->getAlignment()->setHorizontal('center');
// $spreadsheet->getActiveSheet()
//     ->getStyle('A'.$no_colom.':I'.$no_colom)->getAlignment()->setHorizontal('center')->setVertical('center');

// $i = 5;

// $startRow = -1;
// $previousKey = '';

// foreach ($data as $key => $value) {
//     if($startRow == -1){
//         $startRow = $i;
//         $previousKey = $value->no_kontrabon;
//     }

//     $nextKey = isset($data[$key+1]) ? $data[$key+1]->no_kontrabon : null;

//     if($i >= $startRow && (($previousKey <> $nextKey) || ($nextKey == null))){
//         $cellToMergeA = 'A'.$startRow.':A'.$i;
//         $cellToMergeB = 'B'.$startRow.':B'.$i;
//         $cellToMergeC = 'C'.$startRow.':C'.$i;
//         $cellToMergeI = 'I'.$startRow.':I'.$i;
//         $spreadsheet->getActiveSheet()->mergeCells($cellToMergeA)->getStyle($cellToMergeA)->getAlignment()->setVertical('center');
//         $spreadsheet->getActiveSheet()->mergeCells($cellToMergeB)->getStyle($cellToMergeB)->getAlignment()->setVertical('center');
//         $spreadsheet->getActiveSheet()->mergeCells($cellToMergeC)->getStyle($cellToMergeC)->getAlignment()->setVertical('center');
//         $spreadsheet->getActiveSheet()->mergeCells($cellToMergeI)->getStyle($cellToMergeI)->getAlignment()->setVertical('center');
//         $startRow = -1;
//     }

//     // $worksheet->setCellValue('A'.$i, $no++);
//     $worksheet->setCellValue('A'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->created_at)))->getStyle('A'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
//     $worksheet->setCellValue('B'.$i, $value->no_kontrabon);
//     $worksheet->setCellValue('C'.$i, $value->supplier);
//     $worksheet->setCellValue('D'.$i, $value->no_invoice);
//     $worksheet->setCellValue('E'.$i, $value->jumlah_tagihan)->getStyle('E'.$i)->getNumberFormat()->setFormatCode('#,###');
//     $worksheet->setCellValue('F'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->updated_at)))->getStyle('F'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
//     $worksheet->setCellValue('G'.$i, App\Divisi::find($value->divisi_from)->divisi);
//     $worksheet->setCellValue('H'.$i, ($value->status_bayar == '1') ? 'Lunas':'Belum Lunas');
//     $worksheet->setCellValue('I'.$i, $value->ket_tanggal_bayar);
//     #$worksheet->setCellValue('I'.$i, date(\PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value->tanggal_bayar)))->getStyle('I'.$i)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
//     $i++;
// }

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
