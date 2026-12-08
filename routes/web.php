<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMenuItemController;
use App\Http\Controllers\Admin\AdminOrderHistoryController;
use App\Http\Controllers\Admin\AdminTableController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Cashier\CashierController;
use App\Http\Controllers\Customer\OrderingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Kitchen\KitchenController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])
    ->middleware('throttle:login')
    ->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function (): void {
        Route::get('/', AdminDashboardController::class)->name('index');
        Route::get('/riwayat-pesanan', AdminOrderHistoryController::class)->name('orders.history');
        Route::get('/meja', [AdminTableController::class, 'index'])->name('tables.index');
        Route::post('/meja', [AdminTableController::class, 'store'])->name('tables.store');
        Route::get('/menu', [AdminMenuItemController::class, 'index'])->name('menu-items.index');
        Route::get('/menu/tambah', [AdminMenuItemController::class, 'create'])->name('menu-items.create');
        Route::post('/menu', [AdminMenuItemController::class, 'store'])->name('menu-items.store');
        Route::get('/menu/{menuItem}/edit', [AdminMenuItemController::class, 'edit'])->name('menu-items.edit');
        Route::put('/menu/{menuItem}', [AdminMenuItemController::class, 'update'])->name('menu-items.update');
        Route::patch('/menu/{menuItem}/ketersediaan', [AdminMenuItemController::class, 'toggleAvailability'])
            ->name('menu-items.toggle');
    });

Route::prefix('pesan/{table}')->name('customer.')->group(function (): void {
    Route::get('/', [OrderingController::class, 'menu'])->name('menu');
    Route::post('/orders', [OrderingController::class, 'storeOrder'])
        ->middleware('throttle:orders')
        ->name('orders.store');
    Route::get('/pembayaran/{order}', [OrderingController::class, 'payment'])->name('payment');
    Route::post('/pembayaran/{order}', [OrderingController::class, 'processPayment'])
        ->middleware('throttle:orders')
        ->name('payment.process');
    Route::get('/status/{order}', [OrderingController::class, 'status'])->name('status');
    Route::get('/status/{order}/json', [OrderingController::class, 'statusJson'])->name('status.json');
});

Route::prefix('kasir')
    ->name('cashier.')
    ->middleware(['auth', 'role:cashier'])
    ->group(function (): void {
        Route::get('/', [CashierController::class, 'index'])->name('index');
        Route::get('/feed', [CashierController::class, 'feed'])->name('feed');
        Route::post('/pesanan/{order}/konfirmasi', [CashierController::class, 'confirmPayment'])->name('orders.confirm');
        Route::post('/pesanan/{order}/selesai-diantar', [CashierController::class, 'completeDelivery'])->name('orders.complete-delivery');
        Route::post('/pesanan/{order}/batal', [CashierController::class, 'cancelOrder'])->name('orders.cancel');
        Route::get('/riwayat', [CashierController::class, 'history'])->name('history');
        Route::get('/meja', [CashierController::class, 'tables'])->name('tables');
        Route::patch('/meja/{table}/toggle', [CashierController::class, 'toggleTable'])->name('tables.toggle');
        Route::post('/meja/{table}/regenerate', [CashierController::class, 'regenerateQr'])->name('tables.regenerate');
    });

Route::prefix('dapur')
    ->name('kitchen.')
    ->middleware(['auth', 'role:kitchen'])
    ->group(function (): void {
        Route::get('/', [KitchenController::class, 'index'])->name('index');
        Route::get('/feed', [KitchenController::class, 'feed'])->name('feed');
        Route::post('/pesanan/{order}/lanjut', [KitchenController::class, 'advanceStatus'])->name('orders.advance');
        Route::get('/riwayat', [KitchenController::class, 'history'])->name('history');
    });
