<?php

namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\{
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles,
    WithEvents,
    WithColumnFormatting
};
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanPiutangExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles,
    WithEvents,
    WithColumnFormatting
{
    protected $invoices;
    protected int $dataStartRow = 11;

    public function __construct($invoices)
    {
        $this->invoices = $invoices;
    }

    public function collection()
    {
        return $this->invoices;
    }

    /* ==========================
     | HEADINGS
     ========================== */
    public function headings(): array
    {
        return [
            ['LAPORAN PIUTANG'],
            ['Tanggal Cetak: ' . now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB'],
            [''],
            ['Nama Toko', ': Zein T-Shirt'],
            ['Alamat', ': Jl. Ngampelsari, RT.06/RW.02, Candi'],
            ['Kabupaten', ': Sidoarjo'],
            ['Provinsi', ': Jawa Timur'],
            [''],
            ['Tgl Nota', 'No. Nota', 'Customer', 'Tagihan', 'Bayar Cash', 'Non-Tunai', 'Sisa Piutang', 'Status'],
            ['1', '2', '3', '4', '5', '6', '7', '8'],
        ];
    }

    /* ==========================
     | MAP DATA (SINKRON VIEW)
     ========================== */
    public function map($invoice): array
    {
        $totalBayar = $invoice->total_bayar ?? 0;

        $cash = $invoice->payments
            ->where('metode', 'Cash')
            ->sum('jumlah');

        $nonTunai = $invoice->payments
            ->whereIn('metode', ['Transfer', 'QRIS'])
            ->sum('jumlah');

        $sisa = $invoice->total - $totalBayar;

        return [
            Carbon::parse($invoice->tanggal_pesan)->format('d/m/Y'),
            $invoice->invoice_number,
            $invoice->nama_pelanggan,
            $invoice->total,
            $cash,
            $nonTunai,
            max($sisa, 0),
            $sisa <= 0 ? 'LUNAS' : 'BELUM LUNAS',
        ];
    }

    public function columnFormats(): array
    {
        return [];
    }

    /* ==========================
     | STYLING
     ========================== */
    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:H1');
        $sheet->mergeCells('A2:H2');

        return [
            1 => [
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => 'center']
            ],
            2 => ['alignment' => ['horizontal' => 'center']],
            9 => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => 'center'],
                'borders' => ['allBorders' => ['borderStyle' => 'thin']],
            ],
            10 => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => 'center'],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => 'CBD5E1']
                ],
                'borders' => ['allBorders' => ['borderStyle' => 'thin']],
            ],
        ];
    }

    /* ==========================
     | EVENTS
     ========================== */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $start = $this->dataStartRow;
                $last  = $start + $this->invoices->count() - 1;
                $total = $last + 1;

                // Format Rupiah
                $event->sheet
                    ->getStyle("D{$start}:G{$last}")
                    ->getNumberFormat()
                    ->setFormatCode('"Rp "#,##0');

                // Border
                $event->sheet
                    ->getStyle("A9:H{$last}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle('thin');

                // GRAND TOTAL
                $event->sheet->setCellValue("A{$total}", "GRAND TOTAL");
                $event->sheet->mergeCells("A{$total}:C{$total}");

                $event->sheet->setCellValue("D{$total}", "=SUM(D{$start}:D{$last})");
                $event->sheet->setCellValue("E{$total}", "=SUM(E{$start}:E{$last})");
                $event->sheet->setCellValue("F{$total}", "=SUM(F{$start}:F{$last})");
                $event->sheet->setCellValue("G{$total}", "=SUM(G{$start}:G{$last})");

                $event->sheet->getStyle("A{$total}:H{$total}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => ['rgb' => '1E293B']
                    ],
                    'borders' => ['allBorders' => ['borderStyle' => 'thin']],
                ]);
            }
        ];
    }
}
