<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AttendanceController;

// Route untuk mengambil data user yang sedang login (Bawaan Laravel)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// === ROUTE ABSENSI QR ===
Route::middleware(['auth:sanctum'])->group(function () {
    
    // Endpoint ini yang akan ditembak oleh Android setelah scan QR
    // URL nanti: http://ip-laptop-anda/api/scan-attendance
    Route::post('/scan-attendance', [AttendanceController::class, 'store']);
    Route::post('/logout', [AuthController::class, 'logout']);
});