<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\KrsController;

// --- Rute Tamu (Guest) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerPost'])->name('register.post');
});

// --- Rute Terautentikasi (Auth) ---
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // 1. AKSES ADMIN: Semua Fitur Master
    Route::middleware('role:admin')->group(function () {
        Route::resource('mahasiswa', MahasiswaController::class);
        Route::resource('dosen', DosenController::class);
        Route::resource('matakuliah', MatakuliahController::class);
    });

    // 2. AKSES ADMIN & DOSEN: Operasional
    Route::middleware('role:admin,dosen')->group(function () {
        Route::resource('jadwal', JadwalController::class);
        Route::resource('presensi', PresensiController::class);
    });

    // 3. AKSES MAHASISWA: Data Pribadi & KRS
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/krs', [KrsController::class, 'index'])->name('krs.index');
        Route::get('/my-jadwal', [JadwalController::class, 'myJadwal'])->name('jadwal.milikku');
        Route::get('/my-presensi', [PresensiController::class, 'myPresensi'])->name('presensi.milikku');
        Route::put('/submit-presensi/{id}', [PresensiController::class, 'submitPresensi'])->name('presensi.submit');
        Route::get('/my-profile', [MahasiswaController::class, 'showProfile'])->name('mahasiswa.profile');
    
        // UBAH NAMA RUTE INI (tambahkan kata 'self' atau 'personal')
        Route::get('/my-profile/edit', [MahasiswaController::class, 'editProfile'])->name('mahasiswa.edit_self');
        Route::put('/my-profile/update', [MahasiswaController::class, 'updateProfile'])->name('mahasiswa.update_self');
    });

    // 4. AKSES KHUSUS DOSEN: Profil & Pengampu
    Route::middleware('role:dosen')->group(function () {
        Route::get('/dosen-profile', [DosenController::class, 'showProfile'])->name('dosen.profile');
        Route::get('/matakuliah-diampu', [DosenController::class, 'myCourses'])->name('dosen.courses');
    });
});