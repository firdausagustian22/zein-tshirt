<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukUkuran extends Model
{
    use HasFactory;

    protected $table = 'produk_ukurans';

    // Tambahkan kolom status ke fillable
    protected $fillable = [
        'nama_ukuran',
        'status',
    ];

    // Cast kolom status menjadi boolean
    protected $casts = [
        'status' => 'boolean',
    ];

    // Scope untuk mengambil hanya ukuran yang tersedia
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
