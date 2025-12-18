<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentInvoice extends Model
{
    protected $fillable = [
        'invoice_id',
        'amount',
        'tanggal_bayar',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
