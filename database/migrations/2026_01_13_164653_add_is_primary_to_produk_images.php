<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk_images', function (Blueprint $table) {
            // Menambahkan kolom is_primary (boolean) dengan default 0 (bukan utama)
            $table->boolean('is_primary')->default(0)->after('image'); 
        });
    }

    public function down(): void
    {
        Schema::table('produk_images', function (Blueprint $table) {
            $table->dropColumn('is_primary');
        });
    }
};