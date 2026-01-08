<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BkashAgreementController;
use App\Http\Controllers\Api\RefundController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\WalletPaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/agreement/bind',[BkashAgreementController::class,'bind']);
    Route::post('/wallet/pay',[WalletPaymentController::class,'pay']);
    Route::post('/wallet/refund',[RefundController::class,'refund']);
    Route::get('/wallet/balance',[WalletController::class,'balance']);
    Route::get('/wallet/history',[WalletController::class,'history']);
});

