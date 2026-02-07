<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\{
    FromArray,
    WithColumnWidths,
    WithEvents
};
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LaporanTahunanMatrixExport implements FromArray, WithColumnWidths, WithEvents
{
    protected $matrix;
    protected $tahun;

    public function __construct($matrix, $tahun)
    {
        $this->matrix = $matrix;
        $this->tahun  = $tahun;
    }

    public function array(): array
    {
        $rows = [];

        /* ===== JUDUL ===== */
        $rows[] = ["LAPORAN KEUANGAN TAHUN {$this->tahun}", '', '', ''];

        /* ===== HEADER ===== */
        $rows[] = [
            'BULAN',
            'PEMASUKAN',
            'PENGELUARAN',
            'SURPLUS / DEFISIT'
        ];

        $totalMasuk  = 0;
        $totalKeluar = 0;

        foreach ($this->matrix as $row) {

            $masuk  = array_sum($row['in']);
            $keluar = array_sum($row['out']);
            $total  = $masuk - $keluar;

            $totalMasuk  += $masuk;
            $totalKeluar += $keluar;

            $rows[] = [
                $row['bulan'],
                $masuk,
                $keluar,
                $total
            ];
        }

        /* ===== TOTAL AKHIR ===== */
        $rows[] = [
            'TOTAL AKHIR',
            $totalMasuk,
            $totalKeluar,
            $totalMasuk - $totalKeluar
        ];

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet   = $event->sheet->getDelegate();
                $lastRow = count($this->matrix) + 3;

                /* ===== MERGE JUDUL ===== */
                $sheet->mergeCells('A1:D1');

                /* ===== ALIGNMENT ===== */
                $sheet->getStyle("A1:D{$lastRow}")
                    ->getAlignment()
                    ->setVertical(Alignment::VERTICAL_CENTER);

                $sheet->getStyle('A1:D2')
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                /* ===== JUDUL ===== */
                $sheet->getStyle('A1')
                    ->getFont()->setBold(true)->setSize(14);

                /* ===== HEADER ===== */
                $sheet->getStyle('A2:D2')->getFont()->setBold(true);

                $sheet->getStyle('A2')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E5E7EB'); // gray

                $sheet->getStyle('B2')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('DCFCE7'); // green

                $sheet->getStyle('C2')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FEE2E2'); // red

                $sheet->getStyle('D2')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E0F2FE'); // blue

                /* ===== BODY ===== */
                $sheet->getStyle("B3:B{$lastRow}")
                    ->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F0FDF4');

                $sheet->getStyle("C3:C{$lastRow}")
                    ->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FEF2F2');

                /* ===== TOTAL AKHIR ===== */
                $sheet->getStyle("A{$lastRow}:D{$lastRow}")
                    ->getFont()->setBold(true);

                $sheet->getStyle("A{$lastRow}:D{$lastRow}")
                    ->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('1F2937');

                $sheet->getStyle("A{$lastRow}:D{$lastRow}")
                    ->getFont()->getColor()->setRGB('FFFFFF');

                /* ===== FORMAT ANGKA ===== */
                $sheet->getStyle("B3:D{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');
            }
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 22,
            'B' => 20,
            'C' => 20,
            'D' => 22,
        ];
    }
}
