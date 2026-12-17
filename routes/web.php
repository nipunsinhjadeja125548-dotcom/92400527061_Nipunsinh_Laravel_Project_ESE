<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserCouponController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin panel (full CRUD)
    Route::middleware(AdminMiddleware::class)->prefix('admin')->group(function () {
        Route::get('coupons/export', [CouponController::class, 'export'])->name('coupons.export');
        Route::resource('coupons', CouponController::class)->except('show');
        Route::patch('coupons/{coupon}/status', [CouponController::class, 'toggleStatus'])->name('coupons.status');
    });

    // User panel (read-only)
    Route::prefix('user')->group(function () {
        Route::get('coupons', [UserCouponController::class, 'index'])->name('user.coupons.index');
        Route::get('coupons/{coupon}', [UserCouponController::class, 'show'])->name('user.coupons.show');
    });
});
