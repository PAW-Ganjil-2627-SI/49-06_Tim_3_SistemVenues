<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Models\Pelatih;

Route::get('/', function () {
    return view('welcome');
});

// Route yang wajib login
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan');
    Route::get('/pelanggan/tambah', [PelangganController::class, 'create'])->name('pelanggan.add');
    Route::post('/pelanggan/simpan', [PelangganController::class, 'store'])->name('pelanggan.save');
    Route::get('/pelanggan/edit/{id}', [PelangganController::class, 'edit'])->name('pelanggan.edit');
    Route::post('/pelanggan/update/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');
    Route::delete('/pelanggan/hapus/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.delete');

    Route::get('/intructor', [InstructorController::class, 'index'])->name('intructor');
    Route::get('/intructor/form/{id?}', [InstructorController::class, 'formPage'])->name('intructor.form');
    Route::post('/intructor', [InstructorController::class, 'storeNewInstructor'])->name('intructor.post');
    Route::put('/intructor/{id}', [InstructorController::class, 'updateInstructor'])->name('intructor.update');
    Route::delete('/intructor/{id}', [InstructorController::class, 'destroyInstructor'])->middleware('role:admin')->name('intructor.delete');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

   Route::get('/lapangan', [LapanganController::class, 'index'])->name('lapangan.index');
    Route::resource('lapangan', LapanganController::class)->except(['index', 'create', 'show']);
});

Route::get('/api/pelanggan', function () {
    return \App\Models\Pelanggan::all();
});
Route::get('/api/test', function() {
    return Pelatih::all();
});

require __DIR__.'/auth.php';
