<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});
    Route::get('/', [HomeController::class, 'index']);
    Route::get('/pelanggan/tambah', [HomeController::class, 'create']);
    Route::post('/pelanggan/simpan', [HomeController::class, 'store']);
    Route::get('/pelanggan/edit/{id}', [HomeController::class, 'edit']);
    Route::post('/pelanggan/update/{id}', [HomeController::class, 'update']);