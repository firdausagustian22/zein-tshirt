<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PotongHistory extends Model
{
    protected $fillable = [
        'stok_kain_id', 
        'tgl_potong', 
        'jumlah_potong', 
        'jumlah_baju'
    ];

    public function stok()
    {
        return $this->belongsTo(StokKain::class);
    }
}

