<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            // Kolom khusus gambar section About di HOME
            if (!Schema::hasColumn('company_profiles', 'home_about_image_1')) {
                $table->string('home_about_image_1')->nullable()->after('home_desc'); // Gambar Besar Home
            }
            if (!Schema::hasColumn('company_profiles', 'home_about_image_2')) {
                $table->string('home_about_image_2')->nullable()->after('home_about_image_1'); // Gambar Kecil Home
            }
        });
    }

    public function down(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->dropColumn(['home_about_image_1', 'home_about_image_2']);
        });
    }
};