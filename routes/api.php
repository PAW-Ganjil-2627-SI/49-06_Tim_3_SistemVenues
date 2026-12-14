<?php

<<<<<<< HEAD
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PerlengkapanApiController;

Route::apiResource('perlengkapan', PerlengkapanApiController::class)
    ->names('api.perlengkapan');
=======
use App\Http\Controllers\Api\LapanganController;
use Illuminate\Support\Facades\Route;

Route::apiResource('lapangans', LapanganController::class);
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
