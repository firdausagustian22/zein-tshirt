<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class LaporanHarianExport implements WithMultipleSheets
{
    protected $data;

    public function __construct(array $result)
    {
        $this->data = $result;
    }

    public function sheets(): array
    {
        return [
            new Sheets\MasukSheet($this->data),
            new Sheets\KeluarSheet($this->data),
        ];
    }
}
