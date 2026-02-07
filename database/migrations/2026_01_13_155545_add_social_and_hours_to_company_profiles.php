<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            // Media Sosial
            $table->string('link_instagram')->nullable();
            $table->string('link_tiktok')->nullable();
            $table->string('link_tiktok_shop')->nullable();
            
            // Jam Operasional
            $table->string('hari_kerja')->nullable()->default('Senin - Sabtu');
            $table->string('jam_kerja')->nullable()->default('08.00 - 17.00 WIB');
        });
    }

    public function down()
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'link_instagram', 'link_tiktok', 'link_tiktok_shop',
                'hari_kerja', 'jam_kerja'
            ]);
        });
    }
};