<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandardInvoiceItem extends Model
{
    protected $fillable = [
        'standard_invoice_id',
        'description',
        'quantity',
        'rate',
        'amount',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'rate' => 'decimal:2',
        'amount' => 'decimal:2',
    ];

    public function invoice()
    {
        return $this->belongsTo(StandardInvoice::class, 'standard_invoice_id');
    }
}
