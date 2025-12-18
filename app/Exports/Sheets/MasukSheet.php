<?php

namespace App\Exports\Sheets;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class MasukSheet implements FromView, ShouldAutoSize, WithTitle
{
    protected $rows;
    protected $total;

    public function __construct(array $data)
{
    $rows = collect($data['data'])
        ->flatten(1) // ⬅️ gabungkan semua tanggal
        ->filter(fn ($r) =>
            ($r['debit'] ?? 0) > 0
            && ($r['badge'] ?? '') !== 'saldo_awal'
        )
        ->values();

    $this->rows  = $rows;
    $this->total = $rows->sum('debit');
}

    public function view(): View
    {
        return view('exports.masuk', [
            'rows'  => $this->rows,
            'total' => $this->total,
        ]);
    }

    public function title(): string
    {
        return 'Transaksi Masuk';
    }
}
