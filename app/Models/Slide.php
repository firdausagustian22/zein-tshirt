<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'title',
        'subtitle',
        'description',
        'urutan',   
        'is_active',
        
    ];
    protected $casts = [
        'urutan'    => 'integer', // Memastikan urutan selalu dianggap angka
        'is_active' => 'boolean', // Memastikan is_active jadi true/false (bukan 1/0)
    ];
}