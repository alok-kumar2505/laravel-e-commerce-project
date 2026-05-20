<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'index']);
Route::get('/collections', [StorefrontController::class, 'collection'])->name('collections.index');
Route::get('/about-us', [StorefrontController::class, 'about'])->name('about');
Route::get('/contact-us', [StorefrontController::class, 'contact'])->name('contact');
Route::post('/contact-us', [StorefrontController::class, 'sendContact'])->name('contact.send');
Route::get('/faq', [StorefrontController::class, 'faq'])->name('faq');

// Product detail & reviews
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('product.show');
Route::post('/products/{product:slug}/review', [ProductController::class, 'storeReview'])->name('product.review');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'createLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'storeLogin']);

    Route::get('/register', [AuthController::class, 'createRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'storeRegister']);
});

Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{productId}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

// Checkout & Payment (auth required)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [PaymentController::class, 'showCheckout'])->name('checkout.show');
    Route::post('/checkout/razorpay/create-order', [PaymentController::class, 'createRazorpayOrder'])->name('checkout.razorpay.create');
    Route::post('/checkout/razorpay/verify', [PaymentController::class, 'verifyPayment'])->name('checkout.razorpay.verify');
    Route::post('/checkout/cod', [PaymentController::class, 'codCheckout'])->name('checkout.cod');
    Route::get('/orders', [PaymentController::class, 'myOrders'])->name('orders.index');
});

// Result pages (no auth needed — user may already be done)
Route::get('/checkout/success', [PaymentController::class, 'success'])->name('checkout.success');
Route::get('/checkout/failed', [PaymentController::class, 'failed'])->name('checkout.failed');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);

    // Order management
    Route::get('orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

