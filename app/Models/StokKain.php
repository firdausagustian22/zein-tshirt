<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokKain extends Model
{
    use HasFactory;

    // HAPUS baris ini jika tabel kamu stok_kains (default Laravel)
    protected $table = 'stok_kain';

    protected $fillable = [
        'jenis_kain_id',
        'warna_id',
        'kode_kain',
        'tgl_beli',
        'jumlah_beli',
        'tgl_potong_terakhir',
        'total_potong',
        'total_baju_jadi',
        'sisa_kain',
        'keterangan',
    ];

    public function jenisKain()
    {
        return $this->belongsTo(JenisKain::class, 'jenis_kain_id');
    }

    public function warna()
    {
        return $this->belongsTo(Warna::class, 'warna_id');
    }

    public function getSisaKainAttribute($value)
    {
        return $value ?? ($this->jumlah_beli - $this->total_potong);
    }

    public function histories()
{
    return $this->hasMany(PotongHistory::class, 'stok_kain_id');
}


}
