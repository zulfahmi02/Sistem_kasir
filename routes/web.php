<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;

// Guest routes (not logged in)
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Routes untuk Admin & Kasir (Pelanggan)
    Route::middleware('role:admin,kasir')->group(function () {
        Route::resource('pelanggan', PelangganController::class);
    });

    // Routes untuk Admin only (User Management & Laporan)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    });

    // Routes untuk Kasir & Admin (Barang)
    Route::middleware('role:admin,kasir')->group(function () {
        Route::resource('barang', BarangController::class);
    });

    // Routes untuk Kasir only (Transaksi)
    Route::middleware('role:kasir')->group(function () {
        Route::get('transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
        Route::post('transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
        Route::get('transaksi/{id}/struk', [TransaksiController::class, 'struk'])->name('transaksi.struk');
    });
});