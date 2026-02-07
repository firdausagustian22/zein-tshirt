<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukImage extends Model
{
    use HasFactory;

    // Pastikan 'image' dan 'is_primary' ada disini
    protected $fillable = [
        'produk_id',
        'image',       // <--- PENTING: Sesuai nama kolom di database (error Anda bilang 'image')
        'is_primary',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}