<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class UserProfile extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'company_name',
        'abn',
        'phone',
        'email',
        'logo',
        'website',
        'account_name',
        'bsb',
        'account_number',
        'pay_id',
        'address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
