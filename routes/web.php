<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LapanganController;

// Route untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
    Route::get('/', [HomeController::class, 'index']);
    Route::get('/pelanggan/tambah', [HomeController::class, 'create']);
    Route::post('/pelanggan/simpan', [HomeController::class, 'store']);
    Route::get('/pelanggan/edit/{id}', [HomeController::class, 'edit']);
    Route::post('/pelanggan/update/{id}', [HomeController::class, 'update']);

// Route yang wajib login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Masukkan route lapanganmu di sini (sesuaikan dengan nama route punyamu)
    Route::get('/', [LapanganController::class, 'index'])->name('lapangan.index');
    Route::resource('lapangan', LapanganController::class)->except(['index']);
});
