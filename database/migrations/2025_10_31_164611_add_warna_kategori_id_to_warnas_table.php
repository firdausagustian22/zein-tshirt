<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warnas', function (Blueprint $table) {
            $table->foreignId('warna_kategori_id')
                ->nullable()
                ->constrained('warna_kategoris')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('warnas', function (Blueprint $table) {
            $table->dropForeign(['warna_kategori_id']);
            $table->dropColumn('warna_kategori_id');
        });
    }
};
