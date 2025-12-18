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
        Schema::table('transaksis', function (Blueprint $table) {

            if (!Schema::hasColumn('transaksis', 'kode_transaksi')) {
                $table->string('kode_transaksi')->nullable()->after('id');
            }

            if (!Schema::hasColumn('transaksis', 'keterangan')) {
                $table->string('keterangan')->nullable()->after('pelanggan_id');
            }

            if (!Schema::hasColumn('transaksis', 'jenis')) {
                $table->string('jenis')->nullable()->after('keterangan'); // masuk / pengeluaran
            }

            if (!Schema::hasColumn('transaksis', 'debit')) {
                $table->decimal('debit', 12, 2)->default(0)->after('jenis');
            }

            if (!Schema::hasColumn('transaksis', 'kredit')) {
                $table->decimal('kredit', 12, 2)->default(0)->after('debit');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn([
                'kode_transaksi',
                'keterangan',
                'jenis',
                'debit',
                'kredit',
            ]);
        });
    }
};
