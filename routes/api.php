<?php

use App\Models\Pelatih;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PelatihController;
use App\Http\Controllers\Api\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::name('api.')->group(function () {
    // Tanpa token
    Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')->name('login');
    Route::apiResource('pelatih', PelatihController::class)
    ->only(['index', 'store', 'show']);
    // Wajib token
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::put('/pelatih/{pelatih}', [PelatihController::class, 'update'])
        ->middleware('role:admin,staff')
        ->can('update', 'pelatih')->name('pelatih.update');
        
        Route::delete('/pelatih/{pelatih}', [PelatihController::class,
        'destroy'])
        ->middleware('role:admin')
        ->can('delete', 'pelatih')->name('pelatih.destroy');
    });
});