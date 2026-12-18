<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\OrderConfirmController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderStatusController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RubroController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserManagementController;
use App\Models\Order;
use App\Models\Sale;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $pendingOrders = Order::where('status', Order::STATUS_PENDING)->count();
    $todaySales = Sale::whereDate('sold_at', today())->count();
    $todayTotal = (float) Sale::whereDate('sold_at', today())->sum('total');

    return view('dashboard', compact('pendingOrders', 'todaySales', 'todayTotal'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('rubros', RubroController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('clients', ClientController::class)->except(['show']);
    Route::resource('orders', OrderController::class);
    Route::post('orders/{order}/confirm', OrderConfirmController::class)->name('orders.confirm')->middleware('permission:orders.confirm');
    Route::patch('orders/{order}/status', OrderStatusController::class)->name('orders.status');
    Route::get('sales', [SaleController::class, 'index'])->name('sales.index')->middleware('permission:sales.view');
    Route::get('sales/{sale}', [SaleController::class, 'show'])->name('sales.show')->middleware('permission:sales.view');
    Route::get('sales/{sale}/ticket', [SaleController::class, 'ticket'])->name('sales.ticket')->middleware('permission:sales.view');
    Route::resource('users', UserManagementController::class)->except(['show'])->middleware('role:admin');
});

require __DIR__.'/auth.php';
