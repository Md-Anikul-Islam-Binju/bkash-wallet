<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class WalletPaymentController extends Controller
{
    public function pay(Request $request, WalletService $walletService)
    {
        $user = $request->user();
        $wallet = $user->wallet;

        $lock = Cache::lock("wallet_payment_{$user->id}", 10);

        if (! $lock->get()) {
            return response()->json(['message' => 'Payment running'], 409);
        }

        try {
            $payment = Payment::create([
                'user_id' => $user->id,
                'payment_id' => uniqid('bkash_'),
                'amount' => $request->amount,
                'status' => 'success'
            ]);

            $walletService->credit($wallet, $request->amount, [
                'payment_id' => $payment->payment_id
            ]);

            return response()->json(['message' => 'Payment success']);
        } finally {
            $lock->release();
        }
    }
}
