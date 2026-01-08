<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    protected $fillable = [
        'wallet_id','type','amount','balance_after',
        'payment_id','trx_id'
    ];
}
