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
    Schema::create('company_services', function (Blueprint $table) {
        $table->id();
        $table->string('icon'); // Contoh: fas fa-tshirt
        $table->string('title'); // Contoh: Kaos Polos
        $table->string('description'); // Contoh: Ready Stock Berbagai Warna
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_services');
    }
};