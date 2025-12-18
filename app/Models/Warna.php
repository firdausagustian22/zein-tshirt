<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warna extends Model
{
    use HasFactory;

    protected $table = 'warnas';

    protected $fillable = [
        'nama_warna',
        'kode_hex',
        'kategori_id',
        'status', // tambahkan status agar bisa diisi
    ];

    /**
     * Relasi ke kategori warna
     */
    public function kategori()
    {
        return $this->belongsTo(WarnaKategori::class, 'kategori_id');
    }

    /**
     * Scope untuk mengambil warna yang tersedia (status = 1)
     */
    public function scopeTersedia($query)
    {
        return $query->where('status', 1);
    }
}
