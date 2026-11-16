<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Manajemen Mata Kuliah & Fitur Nyalakan/Matikan Sesi Presensi
Route::prefix('courses')->name('courses.')->group(function () {
    Route::get('/', [CourseController::class, 'index'])->name('index');
    Route::post('/', [CourseController::class, 'store'])->name('store');
    Route::put('/{course}', [CourseController::class, 'update'])->name('update');
    Route::delete('/{course}', [CourseController::class, 'destroy'])->name('destroy');
    Route::post('/{course}/toggle-session', [CourseController::class, 'toggleSession'])->name('toggle-session');
});

// Manajemen Mahasiswa Teknik Komputer & Pairing Kartu RFID
Route::prefix('students')->name('students.')->group(function () {
    Route::get('/', [StudentController::class, 'index'])->name('index');
    Route::post('/', [StudentController::class, 'store'])->name('store');
    Route::put('/{student}', [StudentController::class, 'update'])->name('update');
    Route::delete('/{student}', [StudentController::class, 'destroy'])->name('destroy');
    Route::post('/{student}/pair-rfid', [StudentController::class, 'pairRfid'])->name('pair-rfid');
});

// Pemantauan Live Monitor & Rekapitulasi Presensi
Route::prefix('attendance')->name('attendance.')->group(function () {
    Route::get('/live', [AttendanceController::class, 'live'])->name('live');
    Route::get('/live-data', [AttendanceController::class, 'liveData'])->name('live-data');
    Route::get('/history', [AttendanceController::class, 'history'])->name('history');
});
