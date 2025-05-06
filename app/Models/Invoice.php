<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $dates = ['invoice_date', 'due_date'];

    protected $fillable = [
        'invoice_no',
        'invoice_date',
        'due_date',
        'period_from',
        'period_to',
        'client_id',
        'user_id',
        'sub_total',
        'tax_rate',
        'tax_amount',
        'total',
        'status',
        'note',
    ];

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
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
