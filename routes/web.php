<?php

use App\Http\Controllers\Admin\RoomController;
use Livewire\Livewire;
use Livewire\Volt\Volt;
use Laravel\Fortify\Features;
use App\Livewire\Proctor\ExamQr;
use App\Livewire\admin\Rooms\Index;
use App\Livewire\admin\RoomForm;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth','dosen'])->group(function () {
    // Halaman QR Code
    Route::get('/proctor/exam-qr', ExamQr::class)->name('proctor.exam-qr');
    Route::get('/rooms', Index::class)->name('rooms.index');
    Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
    Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
    // Route::get('/examp', \App\Http\Livewire\examp\Index::class)->name('examp.index');
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
