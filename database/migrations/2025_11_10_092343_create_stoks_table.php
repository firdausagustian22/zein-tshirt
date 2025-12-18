<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('stoks', function (Blueprint $table) {
            $table->id();
            
            // Kode produk unik (bisa seperti S1W, KCI001, dsb)
            $table->string('kode_produk', 20)->unique();

            // Relasi ke master data
            $table->unsignedBigInteger('jenis_id');
            $table->unsignedBigInteger('varian_id');
            $table->unsignedBigInteger('warna_id');
            $table->unsignedBigInteger('ukuran_id');

            // Ukuran & stok
            $table->integer('jumlah_stok')->default(0);

            $table->timestamps();

            // Foreign key constraints
            $table->foreign('jenis_id')->references('id')->on('jenis')->onDelete('cascade');
            $table->foreign('varian_id')->references('id')->on('varians')->onDelete('cascade');
            $table->foreign('warna_id')->references('id')->on('warnas')->onDelete('cascade');
            $table->foreign('ukuran_id')->references('id')->on('produk_ukurans')->onDelete('cascade');
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('stoks');
    }
};
