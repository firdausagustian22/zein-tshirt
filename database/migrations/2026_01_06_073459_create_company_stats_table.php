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
    Schema::create('company_stats', function (Blueprint $table) {
        $table->id();
        $table->string('label'); // Contoh: "Proyek Selesai", "Pelanggan Puas"
        $table->integer('value'); // Contoh: 150, 500
        $table->string('icon')->nullable(); // Class icon (misal: fas fa-check)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_stats');
    }
};