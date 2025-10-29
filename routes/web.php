<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PenggunaController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [DashboardController::class, 'guest'])->name('dashboard.guest');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
Route::get('/dashboard/siswa', [DashboardController::class, 'siswa'])->name('dashboard.siswa');
Route::get('/dashboard/guest', [DashboardController::class, 'guest'])->name('dashboard.guest');

Route::prefix('paket')->group(function () {
    Route::get('/', [PaketController::class, 'index'])->name('paket.index');
    Route::get('/cart', [PaketController::class, 'viewCart'])->name('paket.cart');
    Route::get('/{id}/add-to-cart', [PaketController::class, 'addToCart'])->name('paket.addToCart');
    Route::get('/clear-cart', [PaketController::class, 'clearCart'])->name('paket.clearCart');

    Route::get('/create', [PaketController::class, 'create'])->name('paket.create');
    Route::post('/store', [PaketController::class, 'store'])->name('paket.store');
    Route::get('/{id}/edit', [PaketController::class, 'edit'])->name('paket.edit');
    Route::put('/{id}', [PaketController::class, 'update'])->name('paket.update');
    Route::delete('/{id}', [PaketController::class, 'destroy'])->name('paket.destroy');

    Route::get('/{id}', [PaketController::class, 'show'])->name('paket.show');
});

Route::prefix('transaksi')->group(function () {
    Route::get('/', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/store', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::put('/{id}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.updateStatus');
    Route::delete('/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
});

Route::prefix('pengguna')->group(function () {
    Route::get('/', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::get('/{id}/edit', [PenggunaController::class, 'edit'])->name('pengguna.edit');
    Route::put('/{id}', [PenggunaController::class, 'update'])->name('pengguna.update');
});
