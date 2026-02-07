<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{


    public function up()
{
    Schema::create('slides', function (Blueprint $table) {
        $table->id();
        $table->string('image'); // Wajib: Path gambar
        $table->string('title')->nullable(); // Wajib untuk teks besar
        $table->string('subtitle')->nullable(); // Wajib untuk teks kecil diatas
        $table->text('description')->nullable(); // Wajib untuk paragraf bawah
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('slides');
    }
};