<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;


Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
    Route::resource('transaksi', TransaksiController::class);
    Route::patch('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.status');
    Route::patch('/transaksi/{transaksi}/cancel', [TransaksiController::class, 'cancel'])->name('transaksi.cancel');
    Route::get('/transaksi/riwayat', [TransaksiController::class, 'riwayat'])->name('transaksi.riwayat');
    Route::get('/catatan-stok', [CatatanStokController::class, 'index'])->name('catatan-stok.index');
    Route::post('/catatan-stok', [CatatanStokController::class, 'store'])->name('catatan-stok.store');
    Route::put('/catatan-stok/{catatanStok}', [CatatanStokController::class, 'update'])->name('catatan-stok.update');
    Route::delete('/catatan-stok/{catatanStok}', [CatatanStokController::class, 'destroy'])->name('catatan-stok.destroy');

Route::middleware('role:pemilik,staf')->group(function () {
    Route::get('bahan-baku', [BahanBakuController::class, 'index'])->name('bahan-baku.index');
    Route::get('menus', [MenuController::class, 'index'])->name('menus.index');
    Route::resource('transaksi', TransaksiController::class);
    Route::patch('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.status');
    Route::patch('/transaksi/{transaksi}/cancel', [TransaksiController::class, 'cancel'])->name('transaksi.cancel');
    Route::get('/transaksi/riwayat', [TransaksiController::class, 'riwayat'])->name('transaksi.riwayat');
    Route::get('/catatan-stok', [CatatanStokController::class, 'index'])->name('catatan-stok.index');
    Route::post('/catatan-stok', [CatatanStokController::class, 'store'])->name('catatan-stok.store');
    Route::put('/catatan-stok/{catatanStok}', [CatatanStokController::class, 'update'])->name('catatan-stok.update');
    Route::delete('/catatan-stok/{catatanStok}', [CatatanStokController::class, 'destroy'])->name('catatan-stok.destroy');

    });

    Route::middleware('role:pemilik')->group(function () {
        Route::resource('users', UserController::class);

        Route::resource('bahan-baku', BahanBakuController::class)->except(['index', 'show']);

        Route::resource('menus', MenuController::class)->except(['index', 'show']);
    });
});

