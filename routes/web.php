<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::middleware('role:pemilik,staf')->group(function () {
        Route::get('bahan-baku', [BahanBakuController::class, 'index'])->name('bahan-baku.index');

        Route::get('menus', [MenuController::class, 'index'])->name('menus.index');

    });

    Route::middleware('role:pemilik')->group(function () {
        Route::resource('users', UserController::class);

        Route::resource('bahan-baku', BahanBakuController::class)->except(['index', 'show']);

        Route::resource('menus', MenuController::class)->except(['index', 'show']);
    });
});

