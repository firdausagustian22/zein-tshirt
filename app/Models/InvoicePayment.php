<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoicePayment extends Model
{
    protected $fillable = [
        'invoice_id',
        'tanggal_bayar',
        'jumlah',
        'tipe',
        'metode'
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
