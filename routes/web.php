<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\CatatanStokController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PembayaranTransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Transaksi
    Route::resource('transaksi', TransaksiController::class);
    Route::patch('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])
        ->name('transaksi.status');
    Route::patch('/transaksi/{transaksi}/cancel', [TransaksiController::class, 'cancel'])
        ->name('transaksi.cancel');
    Route::get('/transaksi/riwayat', [TransaksiController::class, 'riwayat'])
        ->name('transaksi.riwayat');
    Route::get('/transaksi/{transaksi}/bayar', [PembayaranTransaksiController::class, 'show'])->name('transaksi.bayar');
    Route::post('/transaksi/{transaksi}/bayar/cash', [PembayaranTransaksiController::class, 'bayarCash'])->name('transaksi.bayar.cash');
    Route::post('/transaksi/{transaksi}/bayar/qris', [PembayaranTransaksiController::class, 'buatQris'])->name('transaksi.bayar.qris');
    Route::post('/transaksi/{transaksi}/bayar/qris/konfirmasi', [PembayaranTransaksiController::class, 'konfirmasiQris'])->name('transaksi.bayar.qris.konfirmasi');


    // Catatan Stok
    Route::get('/catatan-stok', [CatatanStokController::class, 'index'])
        ->name('catatan-stok.index');
    Route::get('/catatan-stok/create', [CatatanStokController::class, 'create'])
        ->name('catatan-stok.create');
    Route::post('/catatan-stok', [CatatanStokController::class, 'store'])
        ->name('catatan-stok.store');

    // Fitur untuk Pemilik dan Staf
    Route::middleware('role:pemilik,staf')->group(function () {
        Route::get('bahan-baku', [BahanBakuController::class, 'index'])
            ->name('bahan-baku.index');

        Route::get('menus', [MenuController::class, 'index'])
            ->name('menus.index');

        Route::post('menus/pemakaian', [MenuController::class, 'storePemakaian'])
            ->name('menus.pemakaian');
    });

    // Fitur khusus Pemilik
    Route::middleware('role:pemilik')->group(function () {
        Route::get('/catatan-stok/{catatanStok}/edit', [CatatanStokController::class, 'edit'])
            ->name('catatan-stok.edit');
        Route::put('/catatan-stok/{catatanStok}', [CatatanStokController::class, 'update'])
            ->name('catatan-stok.update');
        Route::delete('/catatan-stok/{catatanStok}', [CatatanStokController::class, 'destroy'])
            ->name('catatan-stok.destroy');

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/export-csv', [LaporanController::class, 'exportCsv'])
            ->name('laporan.export-csv');

        Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])
            ->name('laporan.export-pdf');

        Route::resource('users', UserController::class);

        Route::resource('bahan-baku', BahanBakuController::class)
            ->except(['index', 'show']);

        Route::resource('menus', MenuController::class)
            ->except(['index', 'show']);
    });
    Route::post('/midtrans/callback', [PembayaranTransaksiController::class, 'callback'])->name('midtrans.callback');
});