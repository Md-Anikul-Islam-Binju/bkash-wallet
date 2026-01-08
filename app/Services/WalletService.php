<?php

namespace App\Services;

use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

class WalletService
{
    public function credit(Wallet $wallet, float $amount, array $data = [])
    {
        return DB::transaction(function () use ($wallet, $amount, $data) {

            $lastBalance = $wallet->transactions()
                ->lockForUpdate()
                ->latest()
                ->value('balance_after') ?? 0;

            return $wallet->transactions()->create([
                'type' => 'credit',
                'amount' => $amount,
                'balance_after' => $lastBalance + $amount,
                'payment_id' => $data['payment_id'] ?? null,
                'trx_id' => $data['trx_id'] ?? null,
            ]);
        });
    }
}
