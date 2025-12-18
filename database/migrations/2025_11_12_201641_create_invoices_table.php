<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicesTable extends Migration
{
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->string('nama_pelanggan');
            $table->date('tanggal_pesan')->default(now());
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->enum('prioritas', ['Urgent', 'Sedang', 'Tidak Urgent'])->default('Tidak Urgent');
            $table->enum('metode_pembayaran', ['Cash', 'Transfer', 'QRIS'])->default('Cash');
            $table->enum('status_pembayaran', ['DP', 'Lunas'])->default('DP');
            $table->enum('status_produksi', ['Belum Proses', 'Proses', 'Selesai'])->default('Belum Proses');
            $table->decimal('total', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('invoices');
    }
}
