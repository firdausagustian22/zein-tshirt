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
          DB::statement("ALTER TABLE invoices MODIFY metode_pembayaran ENUM('Cash', 'BRI', 'BCA') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE invoices MODIFY metode_pembayaran ENUM('Cash','Transfer','QRIS') NOT NULL");
    }
};
