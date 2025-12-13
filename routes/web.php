<?php

use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\ExamAllocationController; // NEW
use App\Livewire\Proctor\ExamQr;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Livewire\Admin\ExamAllocationForm;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin/Dosen Routes
| Semua rute administrasi (CRUD Rooms, Subjects, Exams) dan Proctoring.
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'dosen'])
    ->prefix('admin')
    ->name('admin.') 
    ->group(function () {


        Route::resource('rooms', RoomController::class)->except(['show']);
        // Override Index untuk langsung memanggil Livewire Component
        Route::get('/rooms', \App\Livewire\Admin\Rooms\Index::class)->name('rooms.index');


        // 2. SUBJECTS (Mata Kuliah)
        Route::resource('subjects', SubjectController::class)->except(['show']);
        // Override Index
        Route::get('/subjects', \App\Livewire\Admin\Subject\Index::class)->name('subjects.index');


        // 3. EXAMS (Jadwal Ujian)
        Route::resource('exams', ExamController::class)->except(['show']);
        Route::get('/exams', \App\Livewire\Admin\Exam\Index::class)->name('exams.index');

        
        Route::get('/exam-allocations', \App\Livewire\Admin\ExamAllocation\Index::class)->name('exam-allocations.index');

        Route::get('/exam-allocations/create', ExamAllocationForm::class)->name('exam-allocations.create');

        Route::get('/exam-allocations/{examAllocation}/edit', \App\Livewire\Admin\ExamAllocation\Edit::class)->name('exam-allocations.edit');

        Route::get('/proctor/exam-qr', action: ExamQr::class)->name('proctor.exam-qr');

        Route::get('/mahasiswa', \App\Livewire\Admin\Mahasiswa\Index::class)->name('mahasiswa.index');
        Route::get('/allocation-report', \App\Livewire\Admin\AllocationReport::class)->name('allocation-report');
    });


/*
|--------------------------------------------------------------------------
| User Settings Routes (Fortify & Volt)
|--------------------------------------------------------------------------
*/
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