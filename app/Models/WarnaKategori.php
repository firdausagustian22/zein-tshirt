<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarnaKategori extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kategori'];

    public function warnas()
    {
        return $this->hasMany(Warna::class, 'kategori_id');
    }
}
