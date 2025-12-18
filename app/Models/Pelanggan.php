<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggans';

    protected $fillable = [
        'nama',
        'nomor_telepon',
        'email',
        'alamat',
    ];


public function invoices()
{
    return $this->hasMany(Invoice::class, 'pelanggan_id');
}

}