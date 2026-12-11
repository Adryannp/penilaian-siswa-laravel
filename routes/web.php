<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Halaman publik tujuan QR Code rapor (tautan bertanda tangan).
Route::get('/verifikasi', VerifikasiController::class)
    ->middleware('signed')
    ->name('verifikasi');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('register.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Admin dan guru.
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::middleware('role:admin')->group(function () {
        Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
        Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
        Route::get('/siswa/{siswa}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
        Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
        Route::patch('/siswa/{siswa}', [SiswaController::class, 'update']);
        Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
    });
    Route::get('/siswa/{siswa}', [SiswaController::class, 'show'])->name('siswa.show');

    Route::get('/nilai/massal', [NilaiController::class, 'massal'])->name('nilai.massal');
    Route::post('/nilai/massal', [NilaiController::class, 'simpanMassal'])->name('nilai.massal.simpan');
    Route::resource('nilai', NilaiController::class)->parameters(['nilai' => 'nilai'])->except('show');
    Route::get('/peringkat', RankingController::class)->name('peringkat');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/siswa/{siswa}', [LaporanController::class, 'siswa'])->name('laporan.siswa');
    Route::get('/laporan/kelas', [LaporanController::class, 'kelas'])->name('laporan.kelas');

    // Hanya admin: data master.
    Route::middleware('role:admin')->group(function () {
        Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas'])->except('show');
        Route::resource('mapel', MapelController::class)->parameters(['mapel' => 'mapel'])->except('show');
    });
});
