<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Varian extends Model
{
    protected $table = 'varians';
    protected $fillable = ['nama'];

    public function produk()
    {
        return $this->hasMany(Produk::class);
    }
}
