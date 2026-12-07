<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LimitController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/limits', [LimitController::class, 'apiIndex']);

Route::post('/payments/stk-push', [PaymentController::class, 'initiate']);
Route::get('/payments/status/{transactionId}', [PaymentController::class, 'status']);
Route::post('/payments/mpesa/callback', [PaymentController::class, 'callback']);

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/limits', [AdminController::class, 'limits']);
    Route::post('/limits', [AdminController::class, 'createLimit']);
    Route::get('/transactions', [AdminController::class, 'transactions']);
});
