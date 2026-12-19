<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\BukuApiController;
use App\Http\Controllers\Api\PeminjamanApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/buku', [BukuApiController::class, 'index']);
    Route::get('/buku/{id}', [BukuApiController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthApiController::class, 'logout']);
        Route::post('/buku', [BukuApiController::class, 'store']);
        Route::put('/buku/{id}', [BukuApiController::class, 'update']);
        Route::delete('/buku/{id}', [BukuApiController::class, 'destroy']);

        Route::post('/peminjaman', [PeminjamanApiController::class, 'pinjam']);
    });
}); 