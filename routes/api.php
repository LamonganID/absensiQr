<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;      
use App\Http\Controllers\Api\AttendanceController; 

Route::post('/login', [AuthController::class, 'login'])->name('api.login');


Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

    Route::get('/user', function (Request $request) {
        return $request->user();
    })->name('api.user');

    // === ROUTE SCAN QR ===
    // Android akan menembak ke sini
    Route::post('/scan-attendance', [AttendanceController::class, 'store'])->name('api.scan-attendance');

    // === ROUTE GET QR TOKEN ===
    // Untuk mendapatkan active_qr_token dari ruangan (hanya admin/dosen)
    Route::get('/rooms/{id}/qr-token', [AttendanceController::class, 'getQrToken'])->name('api.room.qr-token');

});
