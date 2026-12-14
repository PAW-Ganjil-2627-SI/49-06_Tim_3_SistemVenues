<?php

<<<<<<< HEAD
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InstrukturController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PerlengkapanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
})->name('home');


/*
|--------------------------------------------------------------------------
| LOGIN & LOGOUT
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN DAN PETUGAS
| Dashboard & pengelolaan seluruh modul Wakanda Olahraga
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('lapangan', LapanganController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);

    Route::resource('perlengkapan', PerlengkapanController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);

    Route::resource('member', MemberController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);

    Route::resource('instruktur', InstrukturController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);
});


/*
|--------------------------------------------------------------------------
| KHUSUS ADMIN
| Hanya admin yang boleh menghapus data master
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/lapangan/{lapangan}', [LapanganController::class, 'destroy'])
        ->name('lapangan.destroy');

    Route::delete('/perlengkapan/{perlengkapan}', [PerlengkapanController::class, 'destroy'])
        ->name('perlengkapan.destroy');

    Route::delete('/member/{member}', [MemberController::class, 'destroy'])
        ->name('member.destroy');
});


/*
|--------------------------------------------------------------------------
| ENDPOINT API PUBLIK (TANPA LOGIN)
|--------------------------------------------------------------------------
*/

Route::get('/api/instruktur', function () {
    return response()->json(\App\Models\Instruktur::all());
});
=======
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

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

    Route::get('/intructor', [InstructorController::class, 'index'])->name('intructor');
    Route::get('/intructor/form/{id?}', [InstructorController::class, 'formPage'])->name('intructor.form');
    Route::post('/intructor', [InstructorController::class, 'storeNewInstructor'])->name('intructor.post');
    Route::put('/intructor/{id}', [InstructorController::class, 'updateInstructor'])->name('intructor.update');
    Route::delete('/intructor/{id}', [InstructorController::class, 'destroyInstructor'])->middleware('role:admin')->name('intructor.delete');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/lapangan', [LapanganController::class, 'index'])->name('lapangan');
    Route::resource('lapangan', LapanganController::class)->except(['index']);
});

require __DIR__.'/auth.php';
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
