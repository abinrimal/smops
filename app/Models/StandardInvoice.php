<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandardInvoice extends Model
{
    protected $fillable = [
        'invoice_sequence',
        'invoice_no',
        'invoice_date',
        'due_date',
        'client_id',
        'user_id',
        'sub_total',
        'tax_rate',
        'tax_amount',
        'total',
        'status',
        'note',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'sub_total' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(StandardInvoiceItem::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
