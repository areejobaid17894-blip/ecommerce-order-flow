<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\OrderController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/products', action: [ProductController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::get('/cart', [CartController::class, 'view']);
    Route::post('/checkout', action: [CheckoutController::class, 'checkout'])->name('api.checkout');

    Route::middleware(\App\Http\Middleware\IsAdmin::class)->group(function () {
        Route::post('/admin/orders/{order}/refund', [OrderController::class, 'refund']);
        Route::get('/admin/orders', [OrderController::class, 'index']);
    });
});
