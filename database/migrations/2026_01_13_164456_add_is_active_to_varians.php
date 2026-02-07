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
    // Perhatikan 'varians' di bawah ini
    Schema::table('varians', function (Blueprint $table) {
        $table->boolean('is_active')->default(1)->after('nama');
    });
}

public function down()
{
    // Perhatikan 'varians' di bawah ini
    Schema::table('varians', function (Blueprint $table) {
        $table->dropColumn('is_active');
    });
}
};