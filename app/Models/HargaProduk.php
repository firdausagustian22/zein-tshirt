<?php

namespace App\Models;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HargaProduk extends Model
{
    use HasFactory;
     protected $table = 'harga_produk';
    protected $fillable = ['produk_id', 'ukuran_id', 'harga', 'panjang', 'lebar'];

    public function produk() {
        return $this->belongsTo(Produk::class);
    }

    public function ukuran() {
        return $this->belongsTo(ProdukUkuran::class);
    }
}

