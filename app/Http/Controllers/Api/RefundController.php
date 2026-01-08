<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RefundController extends Controller
{
    public function refund(Request $request)
    {
        $request->validate([
            'payment_id' => 'required',
            'amount' => 'required|numeric|min:1'
        ]);

        $payment = Payment::where('payment_id', $request->payment_id)->first();

        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $user = $payment->user;

        if (!$user) {
            return response()->json(['message' => 'User not found for this payment'], 404);
        }

        $wallet = $user->wallet;

        if (!$wallet) {
            return response()->json(['message' => 'Wallet not found for this user'], 404);
        }

        // Refund Transaction
        DB::transaction(function () use ($wallet, $payment, $request) {

            $lastBalance = $wallet->transactions()->lockForUpdate()->latest()->value('balance_after') ?? 0;

            $wallet->transactions()->create([
                'type' => 'refund',
                'amount' => -$request->amount,
                'balance_after' => $lastBalance - $request->amount,
                'payment_id' => $payment->payment_id
            ]);

            $payment->update(['status' => 'refunded']);
        });

        return response()->json(['message' => 'Refund completed successfully']);
    }
}
