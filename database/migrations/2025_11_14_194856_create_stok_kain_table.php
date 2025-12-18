<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_kain', function (Blueprint $table) {
            $table->id();

            // Relasi ke jenis_kain
            $table->unsignedBigInteger('jenis_kain_id');
            $table
                ->foreign('jenis_kain_id')
                ->references('id')
                ->on('jenis_kain')
                ->cascadeOnDelete();

            // Relasi warna (pastikan tabel warna benar-benar bernama "warna")
            $table->unsignedBigInteger('warna_id');
            $table
                ->foreign('warna_id')
                ->references('id')
                ->on('warnas')
                ->cascadeOnDelete();

            // Kode unik kain
            $table->string('kode_kain')->unique();

            // Informasi pembelian
            $table->date('tgl_beli');
            $table->decimal('jumlah_beli', 10, 2); // KG lebih stabil pakai decimal

            // Informasi produksi
            $table->date('tgl_potong_terakhir')->nullable();
            $table->decimal('total_potong', 10, 2)->default(0);
            $table->integer('total_baju_jadi')->default(0);

            // Sisa bahan
            $table->decimal('sisa_kain', 10, 2)->default(0);

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_kain');
    }
};
