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
        Schema::table('company_profiles', function (Blueprint $table) {
            // Cek dulu apakah kolom sudah ada biar tidak error jika dijalankan ulang
            if (!Schema::hasColumn('company_profiles', 'about_stat_icon')) {
                $table->string('about_stat_icon')->nullable()->default('fas fa-users')->after('about_image_1');
            }
            if (!Schema::hasColumn('company_profiles', 'about_stat_value')) {
                $table->string('about_stat_value')->nullable()->after('about_stat_icon');
            }
            if (!Schema::hasColumn('company_profiles', 'about_stat_title')) {
                $table->string('about_stat_title')->nullable()->after('about_stat_value');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->dropColumn(['about_stat_icon', 'about_stat_value', 'about_stat_title']);
        });
    }
};