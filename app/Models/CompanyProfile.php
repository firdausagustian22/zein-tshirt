<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use HasFactory;

    // Pastikan field gambar ditambahkan di sini
  protected $fillable = [
        'history', 'vision', 'material', 
        'email', 'phone', 'address', 'maps_embed',
        
        // --- BAGIAN BERANDA ---
        'home_subtitle', 
        'home_title', 
        'home_desc',
        'home_about_image_1', // <--- BARU (Gambar Home)
        'home_about_image_2', // <--- BARU (Gambar Home)
        'home_feature_1_title', 'home_feature_1_desc',
        'home_feature_2_title', 'home_feature_2_desc',
        
        // --- BAGIAN HALAMAN ABOUT ---
        'material_title', 'material_desc', 'material_points',
        'about_image_1', // Tetap untuk Halaman About
        'about_image_2', // Tetap untuk Halaman About
        'about_stat_icon', 'about_stat_value', 'about_stat_title', // Statistik About

        'link_instagram', 'link_tiktok', 'link_tiktok_shop', 
        'hari_kerja', 'jam_kerja'
    ];
}