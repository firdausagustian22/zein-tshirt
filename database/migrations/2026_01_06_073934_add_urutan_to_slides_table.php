<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('slides', function (Blueprint $table) {
            // HAPUS bagian ->after('link_2')
            // Biarkan kolom urutan ditambahkan di urutan terakhir secara otomatis
            if (!Schema::hasColumn('slides', 'urutan')) {
                $table->integer('urutan')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('slides', function (Blueprint $table) {
            if (Schema::hasColumn('slides', 'urutan')) {
                $table->dropColumn('urutan');
            }
        });
    }
};