<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $fillable = [
        'user_id', 'currency', 'agreement_token', 'masked_account'
    ];

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function balance()
    {
        return $this->transactions()
            ->latest()
            ->value('balance_after') ?? 0;
    }
}
