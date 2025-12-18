<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('warnas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_warna');
            $table->string('kode_hex')->nullable();
            $table->foreignId('kategori_id')->constrained('warna_kategoris')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('warnas');
    }
};
