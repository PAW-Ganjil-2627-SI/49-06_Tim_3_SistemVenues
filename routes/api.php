<?php

use App\Http\Controllers\Api\LapanganController;
use Illuminate\Support\Facades\Route;

Route::apiResource('lapangans', LapanganController::class);