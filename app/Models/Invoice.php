<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'pelanggan_id',
        'invoice_number',
        'nama_pelanggan',
        'tanggal_pesan',
        'tanggal_mulai',
        'tanggal_selesai',
        'tanggal_lunas',
        'prioritas',
        'metode_pembayaran',
        'status_pembayaran',
        'status_produksi',
        'total',
        'dp',
    ];

    /**
     * Relasi ke item invoice (detail pesanan).
     */
    public function payments()
    {
    return $this->hasMany(InvoicePayment::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function pelanggan()
{
    return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
}

    /**
     * Event saat membuat invoice baru: generate nomor invoice otomatis.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {
            // Jika belum ada invoice_number, generate otomatis
            if (empty($invoice->invoice_number)) {
                // Ambil ID terakhir + 1 untuk membuat nomor urut
                $lastId = self::max('id') + 1;

                // Format: INV-YYYYMMDD-000X (misal: INV-20251113-0001)
                $invoice->invoice_number = 'INV-' . date('Ymd') . '-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
