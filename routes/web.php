<?php

use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\SubjectController;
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

    // Subject Routes
    Route::get('/subjects', \App\Livewire\Admin\Subject\Index::class)->name('subjects.index');
    Route::get('/subjects/create', [SubjectController::class, 'create'])->name('subjects.create');
    Route::get('/subjects/{subject}/edit', [SubjectController::class, 'edit'])->name('subjects.edit');

    // Exam Routes

    Route::get('/exams', \App\Livewire\Admin\Exam\Index::class)->name('exams.index');
    Route::get('/exams/create', [\App\Http\Controllers\Admin\ExamController::class, 'create'])->name('exams.create');
    Route::get('/exams/{exam}/edit', [\App\Http\Controllers\Admin\ExamController::class, 'edit'])->name('exams.edit');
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
