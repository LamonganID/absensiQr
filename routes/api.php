<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;      // Controller Login
use App\Http\Controllers\Api\AttendanceController; // Controller Scan

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| URL Prefix otomatis: /api
| Contoh akses: http://ip-laptop:8000/api/login
|
*/

// === 1. PUBLIC ROUTES (Bisa diakses tanpa Token) ===
Route::post('/login', [AuthController::class, 'login'])->name('api.login');


// === 2. PROTECTED ROUTES (Wajib Login / Punya Token) ===
Route::middleware('auth:sanctum')->group(function () {
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

    // Ambil Data User Sendiri
    Route::get('/user', function (Request $request) {
        return $request->user();
    })->name('api.user');

    // === ROUTE SCAN QR ===
    // Android akan menembak ke sini
    Route::post('/scan-attendance', [AttendanceController::class, 'store'])->name('api.scan-attendance');

    // === ROUTE GET QR TOKEN ===
    // Untuk mendapatkan active_qr_token dari ruangan (hanya admin/dosen)
    Route::get('/rooms/{id}/qr-token', [AttendanceController::class, 'getQrToken'])->name('api.room.qr-token');

    // TODO: Add refresh token and profile update routes here if needed
});
