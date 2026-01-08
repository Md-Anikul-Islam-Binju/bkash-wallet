<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BkashAgreementController extends Controller
{
    public function bind(Request $request)
    {
        $request->validate(['agreementId' => 'required']);

        $wallet = $request->user()->wallet;

        $wallet->update([
            'agreement_token' => encrypt($request->agreementId),
            'masked_account' => '01929918378'
        ]);

        return response()->json(['message' => 'Agreement bound']);
    }
}
