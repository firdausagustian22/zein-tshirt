<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $table = 'testimonials';

    protected $fillable = [
        'nama_customer', // Sesuai migration
        'role',          // Sesuai migration
        'isi_testimoni', // Sesuai migration
        'foto',          // Sesuai migration
        'is_active',
    ];
}