<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InterviewController;
use Illuminate\Support\Facades\Route;


// Publik: login (dibatasi 10 percobaan per menit untuk mengurangi tebak-tebakan password)
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Terlindungi: wajib token Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('applications', ApplicationController::class);

    // Jadwal wawancara: daftar dan tambah di bawah lamaran, hapus langsung per jadwal
    Route::apiResource('applications.interviews', InterviewController::class)
        ->only(['index', 'store', 'destroy'])
        ->shallow();

});