<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            // Menambahkan kolom untuk Fitur Beranda jika belum ada
            if (!Schema::hasColumn('company_profiles', 'home_feature_1_title')) {
                $table->string('home_feature_1_title')->nullable();
                $table->string('home_feature_1_desc')->nullable();
                $table->string('home_feature_2_title')->nullable();
                $table->string('home_feature_2_desc')->nullable();
            }

            // Menambahkan kolom untuk Material jika belum ada
            if (!Schema::hasColumn('company_profiles', 'material_title')) {
                $table->string('material_title')->nullable();
                $table->text('material_desc')->nullable();
                $table->text('material_points')->nullable();
            }
            
            // Menambahkan kolom Judul & Subjudul Home jika belum ada
            if (!Schema::hasColumn('company_profiles', 'home_subtitle')) {
                $table->string('home_subtitle')->nullable();
                $table->string('home_title')->nullable();
                $table->text('home_desc')->nullable();
            }

            // Memastikan kolom gambar ada
            if (!Schema::hasColumn('company_profiles', 'about_image_1')) {
                $table->string('about_image_1')->nullable();
            }
            if (!Schema::hasColumn('company_profiles', 'about_image_2')) {
                $table->string('about_image_2')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'home_feature_1_title', 'home_feature_1_desc',
                'home_feature_2_title', 'home_feature_2_desc',
                'material_title', 'material_desc', 'material_points',
                'home_subtitle', 'home_title', 'home_desc',
                'about_image_1', 'about_image_2'
            ]);
        });
    }
};