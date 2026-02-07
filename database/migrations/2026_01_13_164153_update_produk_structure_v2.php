<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Tambah kolom LD ke tabel harga_produk
        if (!Schema::hasColumn('harga_produk', 'ld')) {
            Schema::table('harga_produk', function (Blueprint $table) {
                $table->integer('ld')->nullable()->after('lebar'); // Lebar Dada
            });
        }

        // 2. Tambah kolom deskripsi ke tabel produks (jika belum ada)
        if (!Schema::hasColumn('produks', 'description')) {
            Schema::table('produks', function (Blueprint $table) {
                $table->text('description')->nullable()->after('image');
            });
        }

        // 3. Buat tabel baru untuk GALERI SLIDE (Max 10 foto)
        // Kita pisah agar tabel 'produks' tetap bersih untuk Invoice
        if (!Schema::hasTable('produk_images')) {
            Schema::create('produk_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('produk_id')->constrained('produks')->onDelete('cascade');
                $table->string('image'); // Path gambar
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::table('harga_produk', function (Blueprint $table) {
            $table->dropColumn('ld');
        });
        Schema::dropIfExists('produk_images');
    }
};