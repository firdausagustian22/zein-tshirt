<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_produk',
        'jenis_id',
        'varian_id',
        'warna_id',
        'ukuran_id',
        'jumlah_stok',
    ];

    public function jenis()
    {
        return $this->belongsTo(Jenis::class);
    }

    public function varian()
    {
        return $this->belongsTo(Varian::class);
    }

    public function warna()
    {
        return $this->belongsTo(Warna::class);
    }

    public function ukuran()
    {
        return $this->belongsTo(ProdukUkuran::class, 'ukuran_id');
    }
}
