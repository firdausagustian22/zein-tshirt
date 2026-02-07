<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\{
    FromArray,
    WithStyles,
    WithColumnWidths,
    WithEvents
};
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LaporanBulananMatrixExport implements FromArray, WithColumnWidths, WithEvents
{
    protected $matrix;

    public function __construct($matrix)
    {
        $this->matrix = $matrix;
    }

    public function array(): array
    {
        $rows = [];

        /* ===== HEADER BARIS 1 ===== */
        $rows[] = [
            'TANGGAL',
            'PEMASUKAN', '', '',
            'PENGELUARAN', '', '',
            'TOTAL HARIAN'
        ];

        /* ===== HEADER BARIS 2 ===== */
        $rows[] = [
            '',
            'CASH', 'BRI', 'BCA',
            'CASH', 'BRI', 'BCA',
            ''
        ];

        /* ===== BODY ===== */
        $sumIn  = ['CASH'=>0,'BRI'=>0,'BCA'=>0];
        $sumOut = ['CASH'=>0,'BRI'=>0,'BCA'=>0];

        foreach ($this->matrix as $row) {
            foreach (['CASH','BRI','BCA'] as $m) {
                $sumIn[$m]  += $row['in'][$m];
                $sumOut[$m] += $row['out'][$m];
            }

            $rows[] = [
                $row['tanggal'],
                $row['in']['CASH'],
                $row['in']['BRI'],
                $row['in']['BCA'],
                $row['out']['CASH'],
                $row['out']['BRI'],
                $row['out']['BCA'],
                $row['total']
            ];
        }

        /* ===== FOOTER ===== */
        $rows[] = [
            'TOTAL',
            $sumIn['CASH'],
            $sumIn['BRI'],
            $sumIn['BCA'],
            $sumOut['CASH'],
            $sumOut['BRI'],
            $sumOut['BCA'],
            array_sum($sumIn) - array_sum($sumOut)
        ];

        return $rows;
    }

    /* ===== STYLING & MERGE ===== */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

    $sheet   = $event->sheet->getDelegate();
    $lastRow = count($this->matrix) + 3;

    /*
    |--------------------------------------------------------------------------
    | MERGE HEADER
    |--------------------------------------------------------------------------
    */
    $sheet->mergeCells('A1:A2');
    $sheet->mergeCells('B1:D1');
    $sheet->mergeCells('E1:G1');
    $sheet->mergeCells('H1:H2');

    /*
    |--------------------------------------------------------------------------
    | ALIGNMENT HEADER
    |--------------------------------------------------------------------------
    */
    $sheet->getStyle('A1:H2')->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_CENTER)
        ->setVertical(Alignment::VERTICAL_CENTER);

    /*
    |--------------------------------------------------------------------------
    | HEADER UTAMA
    |--------------------------------------------------------------------------
    */
    $sheet->getStyle('A1:H1')->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setRGB('1F2937'); // gray-800

    $sheet->getStyle('B1:D1')->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setRGB('065F46'); // green-800

    $sheet->getStyle('E1:G1')->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setRGB('7F1D1D'); // red-800

    $sheet->getStyle('A1:H2')->getFont()
        ->setBold(true)
        ->getColor()->setRGB('FFFFFF');

    /*
    |--------------------------------------------------------------------------
    | SUB HEADER
    |--------------------------------------------------------------------------
    */
    $sheet->getStyle('B2:D2')->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setRGB('064E3B'); // green-900

    $sheet->getStyle('E2:G2')->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setRGB('991B1B'); // red-900

    /*
    |--------------------------------------------------------------------------
    | BODY PEMASUKAN (B–D)
    |--------------------------------------------------------------------------
    */
    $sheet->getStyle("B3:D{$lastRow}")
        ->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setRGB('ECFDF5'); // green-50

    /*
    |--------------------------------------------------------------------------
    | BODY PENGELUARAN (E–G) ✅ FIX UTAMA
    |--------------------------------------------------------------------------
    */
    $sheet->getStyle("E3:G{$lastRow}")
        ->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setRGB('FEF2F2'); // red-50

    /*
    |--------------------------------------------------------------------------
    | BODY TOTAL HARIAN (H)
    |--------------------------------------------------------------------------
    */
    $sheet->getStyle("H3:H{$lastRow}")
        ->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setRGB('F3F4F6'); // gray-100

    /*
    |--------------------------------------------------------------------------
    | FOOTER TOTAL
    |--------------------------------------------------------------------------
    */
    $sheet->getStyle("A{$lastRow}:H{$lastRow}")
        ->getFont()->setBold(true);

    $sheet->getStyle("A{$lastRow}:H{$lastRow}")
        ->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setRGB('E5E7EB'); // gray-200

    /*
    |--------------------------------------------------------------------------
    | FORMAT ANGKA
    |--------------------------------------------------------------------------
    */
    $sheet->getStyle("B3:H{$lastRow}")
        ->getNumberFormat()
        ->setFormatCode('#,##0');
}

        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 18,
            'B' => 15,
            'C' => 15,
            'D' => 15,
            'E' => 15,
            'F' => 15,
            'G' => 15,
            'H' => 18,
        ];
    }
}
