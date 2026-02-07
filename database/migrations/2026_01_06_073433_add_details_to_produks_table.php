<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            // Menambahkan kolom yang kurang
            $table->string('name')->after('id')->nullable(); // Nama Produk
            $table->string('slug')->nullable()->unique()->after('name'); // Slug URL
            $table->text('description')->nullable()->after('slug'); // Deskripsi
            $table->string('image')->nullable()->after('description'); // Foto Produk
            
            // INI SOLUSI UTAMA ERROR ANDA:
            $table->boolean('is_active')->default(true)->after('image'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn(['name', 'slug', 'description', 'image', 'is_active']);
        });
    }
};