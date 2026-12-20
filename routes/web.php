<?php

use App\Http\Controllers\Admin\AdminAromaStoryController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// Public Customer Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/produk', [CatalogController::class, 'index'])->name('catalog.produk');
Route::get('/produk/{slug}', [CatalogController::class, 'show'])->name('catalog.show');

// Customer Authenticated Routes
Route::middleware(['auth'])->group(function () {
    // Shopping Cart
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

    // Customer Orders & Payment
    Route::get('/pesanan', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{order}/pembayaran', [CustomerOrderController::class, 'payment'])->name('orders.payment');
    Route::post('/pesanan/{order}/charge', [CustomerOrderController::class, 'charge'])->name('orders.charge');
    Route::post('/pesanan/{order}/batalkan', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/pesanan/{order}/check-status', [CustomerOrderController::class, 'checkStatus'])->name('orders.check_status');
    Route::match(['GET', 'POST'], '/pesanan/{order}/sinkron-pembayaran', [CustomerOrderController::class, 'syncPayment'])->name('orders.sync_payment');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Category Management
        Route::resource('categories', AdminCategoryController::class);

        // Product Management
        Route::resource('products', AdminProductController::class);

        // Cerita Aroma (Review Video Carousel Management)
        Route::resource('aroma-stories', AdminAromaStoryController::class)->except(['show']);

        // Order Management
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update_status');
    });

require __DIR__.'/auth.php';
