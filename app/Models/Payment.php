<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id','payment_id','trx_id','amount','status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
