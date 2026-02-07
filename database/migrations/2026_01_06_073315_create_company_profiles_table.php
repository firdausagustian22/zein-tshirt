<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            // Bagian Tentang Kami
            $table->text('history')->nullable();  // Sejarah Perusahaan
            $table->text('vision')->nullable();   // Visi & Misi
            $table->text('material')->nullable(); // Penjelasan keunggulan material (Cotton Combed, dll)
            
            // Bagian Kontak
            $table->string('email')->nullable();
            $table->string('phone')->nullable();  // No WA
            $table->text('address')->nullable();  // Alamat Lengkap
            $table->text('maps_embed')->nullable(); // Link Iframe Google Maps
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};