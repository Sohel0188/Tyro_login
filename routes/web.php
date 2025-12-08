<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;

// Route::get('/', function () {
//     $products = App\Models\Product::where('is_active', true)->get();
//     return view('welcome', compact('products'));
// });

Route::get("/", [HomeController::class,"index"])->name("home");
Route::get('/old',[HomeController::class,'old'])->name('old-home');

// Dashboard Route (Protected by auth middleware)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Product Routes
    Route::controller(App\Http\Controllers\ProductController::class)->group(function () {
        Route::get('/products', 'index')->name('products.index');
        Route::get('/products/data', 'getData')->name('products.data');
        Route::post('/products/store', 'store')->name('products.store');
        Route::get('/products/edit/{id}', 'edit')->name('products.edit');
        Route::get('/products/edit/{id}', 'edit')->name('products.edit');
        Route::post('/products/update/{id}', 'update')->name('products.update');
        Route::post('/products/status/{id}', 'updateStatus')->name('products.status');
        Route::post('/products/default/{id}', 'setDefault')->name('products.default');
        Route::delete('/products/destroy/{id}', 'destroy')->name('products.destroy');
    });

    // Order Routes (Admin)
    Route::controller(App\Http\Controllers\OrderController::class)->group(function () {
        Route::get('/orders', 'index')->name('orders.index');
        Route::get('/orders/data', 'getData')->name('orders.data');
        Route::get('/orders/{id}/invoice', 'invoice')->name('orders.invoice');
        Route::post('/orders/{id}/status', 'updateStatus')->name('orders.status');
        Route::delete('/orders/{id}', 'destroy')->name('orders.destroy');
    });
});

// Public Order Route
Route::post('/order/store', [App\Http\Controllers\OrderController::class, 'store'])->name('order.store');
