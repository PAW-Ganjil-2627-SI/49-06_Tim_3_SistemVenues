<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PerlengkapanApiController;

Route::apiResource('perlengkapan', PerlengkapanApiController::class)
    ->names('api.perlengkapan');
