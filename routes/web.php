<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TahunAjarController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard menggunakan Controller
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Semua route harus login dulu
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Tahun Ajar
    Route::resource('tahunajar', TahunAjarController::class);

    // Jurusan
    Route::resource('jurusan', JurusanController::class);

    // Kelas
    Route::resource('kelas', KelasController::class);

    // Siswa
    Route::resource('siswa', SiswaController::class);
    
    // Siswa – Naik Kelas (custom route)
    Route::post('/siswa/{siswa}/naik-kelas', [SiswaController::class, 'naikKelas'])
        ->name('siswa.naikKelas');

    // 🔥 USER MANAGEMENT KHUSUS ADMIN
    Route::middleware('is_Admin')->group(function () {
        Route::resource('users', UserController::class);
    });

});

require __DIR__ . '/auth.php';