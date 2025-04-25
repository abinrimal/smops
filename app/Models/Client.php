<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'contact_person',
        'company',
        'abn',
        'address',
        'phone',
        'email',
        'logo',
        'website'
    ];

    public function user()
    {
        return $this->belongsTo(user::class);
    }


}
