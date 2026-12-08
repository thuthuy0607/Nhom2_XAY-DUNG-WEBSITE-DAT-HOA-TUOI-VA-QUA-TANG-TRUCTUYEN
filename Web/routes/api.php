<?php

use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Api\V1\CartApiController;
use App\Http\Controllers\Api\V1\OrderApiController;
use App\Http\Controllers\Api\V1\PaymentApiController;
use App\Http\Controllers\Api\V1\ProductApiController;
use Illuminate\Support\Facades\Route;

// API v1 Specification per Section 12 of BA Document
Route::prefix('v1')->group(function () {
    // 12.1 Authentication APIs
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthApiController::class, 'register']);
        Route::post('/login', [AuthApiController::class, 'login']);
        Route::post('/logout', [AuthApiController::class, 'logout']);
        Route::post('/verify-otp', [AuthApiController::class, 'verifyOtp']);
    });

    // 12.2 Product APIs
    Route::get('/products', [ProductApiController::class, 'index']);
    Route::get('/products/search', [ProductApiController::class, 'search']);
    Route::get('/products/{id}', [ProductApiController::class, 'show']);
    Route::get('/categories', [ProductApiController::class, 'categories']);
    Route::get('/products/{id}/variants', [ProductApiController::class, 'variants']);

    // 12.3 Cart APIs
    Route::get('/cart', [CartApiController::class, 'index']);
    Route::post('/cart/items', [CartApiController::class, 'addItem']);
    Route::put('/cart/items/{id}', [CartApiController::class, 'updateItem']);
    Route::delete('/cart/items/{id}', [CartApiController::class, 'removeItem']);

    // 12.4 Order APIs
    Route::get('/orders', [OrderApiController::class, 'index']);
    Route::post('/orders', [OrderApiController::class, 'store']);
    Route::get('/orders/{id}', [OrderApiController::class, 'show']);
    Route::post('/orders/{id}/cancel', [OrderApiController::class, 'cancel']);
    Route::get('/orders/{id}/history', [OrderApiController::class, 'history']);

    // 12.5 Payment APIs
    Route::post('/payments', [PaymentApiController::class, 'store']);
    Route::get('/payments/{id}', [PaymentApiController::class, 'show']);
    Route::post('/payments/callback', [PaymentApiController::class, 'callback']);
    Route::post('/payments/{id}/refund', [PaymentApiController::class, 'refund']);
});
