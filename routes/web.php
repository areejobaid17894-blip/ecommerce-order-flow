<?php
use App\Http\Controllers\web\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\OrderController;

// Only guests can access login/register
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Only authenticated users can access dashboard
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/products', [ProductController::class, 'index']);

    Route::post('/cart/add', [CartController::class, 'addToCart'])
    ->name('cart.add');

    Route::post('/cart/remove', [CartController::class, 'removeFromCart'])
        ->name('cart.remove');

    Route::get('/cart', [CartController::class, 'viewCart'])
        ->name('cart.index');

    Route::post('/checkout', [CheckoutController::class, 'checkout'])->name('checkout');

    Route::get('/checkout', function () {
        $total = collect(session('cart', []))->sum(fn($item) => $item['price'] * $item['quantity']);
        session(['cart_total' => $total]);
        return view('checkout.index');
    })->name('checkout.page');
    

    Route::middleware(\App\Http\Middleware\IsAdmin::class)->group(function () {
        Route::post('/admin/orders/{order}/refund', [OrderController::class, 'refund']);
        Route::get('/admin/orders', [OrderController::class, 'index']);
    });
});

// Catch-all route for unknown URLs
Route::any('{any}', function () {
    if (Auth::check()) {
        // If user is logged in, redirect to dashboard
        return redirect()->route('dashboard');
    }

    // If user is not logged in, redirect to welcome page
    return redirect()->route('welcome');
})->where('any', '.*');