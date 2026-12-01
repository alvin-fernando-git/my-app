<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tahap 1 - Admin: kelola mahasiswa, dosen, kelas les, dan jadwal (online / tatap muka)
    Route::middleware('role:admin')->group(function () {
        Route::resource('students', StudentController::class);
        Route::resource('teachers', TeacherController::class);
        Route::resource('courses', CourseController::class);
        Route::resource('schedules', ScheduleController::class);
    });

    // Tahap 2 - Dosen: membuka dan menutup presensi untuk jadwal kelas yang diampu
    Route::middleware('role:dosen')->prefix('presensi')->name('presence.')->group(function () {
        Route::get('/', [PresenceController::class, 'index'])->name('index');
        Route::get('/{schedule}', [PresenceController::class, 'show'])->name('show');
        Route::post('/{schedule}/buka', [PresenceController::class, 'open'])->name('open');
        Route::post('/{schedule}/tutup', [PresenceController::class, 'close'])->name('close');
        Route::put('/{schedule}/mahasiswa/{student}', [PresenceController::class, 'updateStatus'])->name('update');
    });

    // Tahap 3 - Mahasiswa: melihat jadwal dan melakukan absensi saat presensi dibuka
    Route::middleware('role:mahasiswa')->prefix('absensi')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::post('/{schedule}', [AttendanceController::class, 'store'])->name('store');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
