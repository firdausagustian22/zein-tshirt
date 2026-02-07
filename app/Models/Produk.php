<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = ['tipe', 'jenis_id', 'varian_id', 'warna_id', 'name', 'image', 'description',  'is_active'];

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

    public function images()
    {
        return $this->hasMany(ProdukImage::class, 'produk_id');
}
}
