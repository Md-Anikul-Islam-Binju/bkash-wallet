<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function balance(Request $request)
    {
        return response()->json([
            'balance' => $request->user()->wallet->balance()
        ]);
    }

    public function history(Request $request)
    {
        return $request->user()
            ->wallet
            ->transactions()
            ->latest()
            ->paginate(10);
    }
}
