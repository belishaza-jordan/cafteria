<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Public routes
Route::get('/foods', [FoodController::class, 'index'])->name('foods.index');
Route::get('/foods/{food}', [FoodController::class, 'show'])->name('foods.show');
Route::get('/weather/{city?}', [WeatherController::class, 'show'])->name('weather.show');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Cart routes
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('cart.index');
        Route::post('/add/{food}', [CartController::class, 'add'])->name('cart.add');
        Route::patch('/{foodId}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/{foodId}', [CartController::class, 'remove'])->name('cart.remove');
        Route::delete('/', [CartController::class, 'clear'])->name('cart.clear');
    });

    // Order routes
    Route::resource('orders', OrderController::class);
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Payment routes
    Route::get('/payments/{order}/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{order}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
    Route::get('/payment-history', [PaymentController::class, 'history'])->name('payments.history');

    // Recommendation routes
    Route::get('/recommendations', [RecommendationController::class, 'show'])->name('recommendations');

    // Admin routes
    Route::group(['prefix' => 'admin', 'middleware' => 'admin'], function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders.index');
        Route::patch('/orders/{order}/status/{status}', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
        
        // Food management
        Route::resource('foods', FoodController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    });

    // Cashier routes
    Route::group(['prefix' => 'cashier', 'middleware' => 'cashier'], function () {
        Route::get('/dashboard', [DashboardController::class, 'cashierDashboard'])->name('cashier.dashboard');
    });

    // Customer routes
    Route::group(['prefix' => 'customer', 'middleware' => 'customer'], function () {
        Route::get('/dashboard', [DashboardController::class, 'customerDashboard'])->name('customer.dashboard');
    });
});

require __DIR__.'/auth.php';
