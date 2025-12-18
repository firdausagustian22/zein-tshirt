<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = ['jenis_id', 'varian_id', 'warna_id'];

    public function jenis()
    {
        return $this->belongsTo(Jenis::class, 'jenis_id');
    }

    public function varian()
    {
        return $this->belongsTo(Varian::class, 'varian_id');
    }

    public function warna()
    {
        return $this->belongsTo(Warna::class, 'warna_id');
    }

    public function harga()
    {
        return $this->hasMany(HargaProduk::class, 'produk_id');
    }
}
