<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SEDAMEL - Web Routes
|--------------------------------------------------------------------------
*/

// ═══════════════════════════════════════════════════════════════════════════
//  PUBLIC / GUEST ROUTES
// ═══════════════════════════════════════════════════════════════════════════

Route::get('/', [Customer\HomeController::class, 'index'])->name('home');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ═══════════════════════════════════════════════════════════════════════════
//  CUSTOMER ROUTES (role: pelanggan)
// ═══════════════════════════════════════════════════════════════════════════

Route::middleware(['auth', 'role:pelanggan,admin', 'active'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        // Dashboard Pelanggan
        Route::get('/dashboard', [Customer\DashboardController::class, 'index'])
            ->name('dashboard');

        // Wizard Reservasi (Step-by-step)
        Route::prefix('reservasi')->name('reservasi.')->group(function () {
            Route::get('/step-1',  [Customer\ReservasiController::class, 'step1'])->name('step1');
            Route::post('/step-1', [Customer\ReservasiController::class, 'postStep1'])->name('step1.post');

            Route::get('/step-2',  [Customer\ReservasiController::class, 'step2'])->name('step2');
            Route::post('/step-2', [Customer\ReservasiController::class, 'postStep2'])->name('step2.post');

            Route::get('/step-3',  [Customer\ReservasiController::class, 'step3'])->name('step3');
            Route::post('/step-3', [Customer\ReservasiController::class, 'postStep3'])->name('step3.post');

            Route::get('/step-4',  [Customer\ReservasiController::class, 'step4'])->name('step4');

            Route::post('/store',  [Customer\ReservasiController::class, 'store'])->name('store');

            Route::get('/success/{reservasi}', [Customer\ReservasiController::class, 'success'])
                ->name('success');
        });

        // Detail Reservasi (ditaruh setelah wizard agar tidak menabrak /step-1)
        Route::get('/reservasi/{id}', [Customer\DashboardController::class, 'showReservasi'])
            ->whereNumber('id')
            ->name('reservasi.detail');
    });

// ═══════════════════════════════════════════════════════════════════════════
//  ADMIN PANEL ROUTES
//  admin: everything | kasir: reservasi + pembayaran | dapur: kitchen
// ═══════════════════════════════════════════════════════════════════════════

Route::middleware(['auth', 'role:admin,staf', 'active'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Admin only: dashboard + master data
        Route::middleware('staf:')->group(function () {
            Route::get('/dashboard', [Admin\DashboardController::class, 'index'])
                ->name('dashboard');

            Route::resource('meja', Admin\MejaController::class)->except(['show']);
            Route::resource('kategori', Admin\KategoriMenuController::class)->except(['show']);
            Route::resource('menu', Admin\MenuController::class)->except(['show']);
            Route::resource('sesi', Admin\SesiOperasionalController::class)->except(['show']);
        });

        // Admin + kasir: reservasi & pembayaran
        Route::middleware('staf:kasir')->group(function () {
            Route::prefix('reservasi')->name('reservasi.')->group(function () {
                Route::get('/',          [Admin\ReservasiController::class, 'index'])->name('index');
                Route::get('/{reservasi}', [Admin\ReservasiController::class, 'show'])->name('show');
                Route::patch('/{reservasi}/confirm',  [Admin\ReservasiController::class, 'confirm'])->name('confirm');
                Route::patch('/{reservasi}/cancel',   [Admin\ReservasiController::class, 'cancel'])->name('cancel');
                Route::patch('/{reservasi}/complete', [Admin\ReservasiController::class, 'complete'])->name('complete');
            });

            Route::prefix('pembayaran')->name('pembayaran.')->group(function () {
                Route::get('/',                      [Admin\PembayaranController::class, 'index'])->name('index');
                Route::patch('/{pembayaran}/verify', [Admin\PembayaranController::class, 'verify'])->name('verify');
                Route::patch('/{pembayaran}/reject', [Admin\PembayaranController::class, 'reject'])->name('reject');
            });
        });

        // Admin + dapur: kitchen display
        Route::middleware('staf:dapur')->prefix('kitchen')->name('kitchen.')->group(function () {
            Route::get('/',                       [Admin\KitchenController::class, 'index'])->name('index');
            Route::patch('/{detail}/status',      [Admin\KitchenController::class, 'updateStatus'])->name('updateStatus');
            Route::patch('/bulk-status',          [Admin\KitchenController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });
    });
