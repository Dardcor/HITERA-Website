<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\DataTransferController;
use App\Http\Controllers\Dashboard\KeuanganController;
use App\Http\Controllers\Dashboard\KesehatanController;
use App\Http\Controllers\Dashboard\NotifikasiController;
use App\Http\Controllers\Dashboard\PengaturanController;
use App\Http\Controllers\Dashboard\TugasController;
use Illuminate\Support\Facades\Route;

// URL dipertahankan sama persis dengan versi Next.js (App Router).

Route::view('/', 'landing')->name('landing');
Route::view('/loading', 'loading')->name('loading');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/dashboard/keuangan', [KeuanganController::class, 'index'])->name('keuangan.index');
    Route::post('/dashboard/keuangan', [KeuanganController::class, 'store'])->name('keuangan.store');
    Route::delete('/dashboard/keuangan/{transaksi}', [KeuanganController::class, 'destroy'])->name('keuangan.destroy');
    Route::get('/dashboard/keuangan/history', [KeuanganController::class, 'history'])->name('keuangan.history');

    Route::get('/dashboard/kesehatan', [KesehatanController::class, 'index'])->name('kesehatan.index');
    Route::post('/dashboard/kesehatan', [KesehatanController::class, 'store'])->name('kesehatan.store');
    Route::get('/dashboard/kesehatan/history', [KesehatanController::class, 'history'])->name('kesehatan.history');

    Route::get('/dashboard/tugas', [TugasController::class, 'index'])->name('tugas.index');
    Route::post('/dashboard/tugas', [TugasController::class, 'store'])->name('tugas.store');
    Route::patch('/dashboard/tugas/{tugas}/toggle', [TugasController::class, 'toggle'])->name('tugas.toggle');
    Route::delete('/dashboard/tugas/{tugas}', [TugasController::class, 'destroy'])->name('tugas.destroy');
    Route::get('/dashboard/tugas/history', [TugasController::class, 'history'])->name('tugas.history');

    Route::get('/dashboard/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');

    Route::get('/dashboard/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::post('/dashboard/pengaturan/tema', [PengaturanController::class, 'updateTema'])->name('pengaturan.tema');

    Route::get('/dashboard/pengaturan/profil', [PengaturanController::class, 'profil'])->name('pengaturan.profil');
    Route::put('/dashboard/pengaturan/profil', [PengaturanController::class, 'updateProfil'])->name('pengaturan.profil.update');
    Route::put('/dashboard/pengaturan/profil/password', [PengaturanController::class, 'updatePassword'])->name('pengaturan.password.update');

    Route::get('/dashboard/pengaturan/bahasa', [PengaturanController::class, 'bahasa'])->name('pengaturan.bahasa');
    Route::put('/dashboard/pengaturan/bahasa', [PengaturanController::class, 'updateBahasa'])->name('pengaturan.bahasa.update');

    Route::get('/dashboard/pengaturan/lokasi', [PengaturanController::class, 'lokasi'])->name('pengaturan.lokasi');
    Route::put('/dashboard/pengaturan/lokasi', [PengaturanController::class, 'updateLokasi'])->name('pengaturan.lokasi.update');

    Route::get('/dashboard/pengaturan/notifikasi', [PengaturanController::class, 'notifikasi'])->name('pengaturan.notifikasi');
    Route::put('/dashboard/pengaturan/notifikasi', [PengaturanController::class, 'updateNotifikasi'])->name('pengaturan.notifikasi.update');

    Route::get('/dashboard/pengaturan/kontrol-data', [PengaturanController::class, 'kontrolData'])->name('pengaturan.kontrol-data');
    Route::delete('/dashboard/pengaturan/kontrol-data', [PengaturanController::class, 'deleteAllData'])->name('pengaturan.kontrol-data.delete');
    Route::get('/dashboard/pengaturan/kontrol-data/export', [DataTransferController::class, 'export'])->name('pengaturan.kontrol-data.export');
    Route::post('/dashboard/pengaturan/kontrol-data/import', [DataTransferController::class, 'import'])->name('pengaturan.kontrol-data.import');
});
