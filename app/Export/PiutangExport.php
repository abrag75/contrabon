<?php
namespace App\Export;

use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PiutangExport
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build() {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->setTitle('LK '.Carbon::now()->format('d m Y'));
        $cell = $spreadsheet->setActiveSheetIndex(0);

        $cell->setCellValue('A1', 'Group ID');
        $cell->setCellValue('B1', 'Company ID');
        $cell->setCellValue('C1', 'Perusahaan');
        $cell->setCellValue('D1', 'Area');
        $cell->setCellValue('E1', 'No AR');
        $cell->setCellValue('F1', 'No. Faktur');
        $cell->setCellValue('G1', 'Tanggal');
        $cell->setCellValue('H1', 'Jatuh Tempo');
        $cell->setCellValue('I1', 'Jumlah Faktur');
        $cell->setCellValue('J1', 'Jumlah');
        $cell->setCellValue('K1', 'Note');

        $cell->getColumnDimension('A')->setAutoSize(true);
        $cell->getColumnDimension('B')->setAutoSize(true);
        $cell->getColumnDimension('C')->setAutoSize(true);
        $cell->getColumnDimension('D')->setAutoSize(true);
        $cell->getColumnDimension('E')->setAutoSize(true);
        $cell->getColumnDimension('F')->setAutoSize(true);
        $cell->getColumnDimension('G')->setAutoSize(true);
        $cell->getColumnDimension('H')->setAutoSize(true);
        $cell->getColumnDimension('I')->setAutoSize(true);
        $cell->getColumnDimension('J')->setAutoSize(true);
        $cell->getColumnDimension('K')->setAutoSize(true);

        $row = 2;
        if (count($this->data) > 0) {
            foreach ($this->data  as $companyGroup => $rows) {
                $startRow = $row;
                foreach ($rows as $key => $value) {
                    $cell->setCellValue('A'.$row, $value->companyidgroup);
                    $cell->setCellValue('B'.$row, $value->companyid);
                    $cell->setCellValue('C'.$row, $value->company);
                    $cell->setCellValue('D'.$row, $value->area);
                    $cell->setCellValue('E'.$row, $value->arno);
                    $cell->setCellValue('F'.$row, $value->invoiceno);
                    $cell->setCellValue('G'.$row, Date::PHPToExcel(Carbon::parse($value->ardate)));
                    $cell->getStyle('G'.$row)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
                    $cell->setCellValue('H'.$row, Date::PHPToExcel(Carbon::parse($value->duedate)));
                    $cell->getStyle('H'.$row)->getNumberFormat()->setFormatCode("dd/mm/YYYY");
                    $cell->setCellValue('I'.$row, $value->aramount)->getStyle('I'.$row)->getNumberFormat()->setFormatCode('#,##0');
                    $cell->setCellValue('J'.$row, $value->amount)->getStyle('J'.$row)->getNumberFormat()->setFormatCode('#,##0');
                    $note = $value->isblacklist == 1 ? 'Dist Putus' : '';
                    $cell->setCellValue('K'.$row, $note);
                    $row++;
                }
                $cell->setCellValue('H'.$row, 'TOTAL');
                $cell->setCellValue('I'.$row, '=SUM(I'.$startRow.':I'.($row-1).')')->getStyle('I'.$row)->getNumberFormat()->setFormatCode('#,##0');
                $cell->setCellValue('J'.$row, '=SUM(J'.$startRow.':J'.($row-1).')')->getStyle('J'.$row)->getNumberFormat()->setFormatCode('#,##0');
                $cell->getStyle('H'.$row.':J'.$row)->getFont()->setBold(true);
                $row += 2;
            }
        }

        $cell->getStyle('A1:K1')->getFont()->setBold(true);
        $cell->getStyle('A1:K1')->getAlignment()->setHorizontal('center');
        $cell->getStyle('A1:K'.$row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        return $spreadsheet;
    }
}
