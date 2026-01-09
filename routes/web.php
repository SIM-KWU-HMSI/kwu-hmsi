<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\LaporanKeuanganController;

/*
|--------------------------------------------------------------------------
| Halaman Umum
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->name('password.email');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Order (Pesanan)
|--------------------------------------------------------------------------
*/
Route::post('/order', [OrderController::class, 'store'])
    ->name('order.store');

// ✅ Edit pesanan (HANYA jika status = pending)
Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])
    ->name('orders.edit');

Route::put('/orders/{order}', [OrderController::class, 'update'])
    ->name('orders.update');

/*
|--------------------------------------------------------------------------
| Middleware Auth Session
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.session'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | USER
    |--------------------------------------------------------------------------
    */
    Route::get('/catalog', function () {
        return view('user.catalog.index');
    })->name('catalog');

    Route::get('/cart', function () {
        return view('user.cart.index');
    })->name('cart');

    Route::get('/dashboard', function () {
        return view('dashboard.user');
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', function () {
            if (session('user_role') !== 'admin') {
                return redirect('/dashboard');
            }
            return view('dashboard.admin');
        })->name('dashboard');

        Route::resource('products', ProductController::class);

        Route::resource('pengeluarans', PengeluaranController::class);

        // ✅ LAPORAN KEUANGAN
        Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'index'])
            ->name('laporan-keuangan');
    });
});
