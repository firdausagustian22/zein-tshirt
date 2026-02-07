<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('company_profiles', function (Blueprint $table) {
        $table->string('home_subtitle')->nullable()->after('vision'); // Sub Judul
        $table->string('home_title')->nullable()->after('home_subtitle'); // Judul Utama
        $table->text('home_desc')->nullable()->after('home_title'); // Deskripsi Khusus Home
    });
}

public function down()
{
    Schema::table('company_profiles', function (Blueprint $table) {
        $table->dropColumn(['home_subtitle', 'home_title', 'home_desc']);
    });
}
};