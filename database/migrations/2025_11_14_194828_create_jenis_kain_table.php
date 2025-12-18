<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_kain', function (Blueprint $table) {
            $table->id();                     // bigint unsigned
            $table->string('nama');           // contoh: Cotton Combed 30s
            $table->string('prefix');         // contoh: 30S
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_kain');
    }
};
