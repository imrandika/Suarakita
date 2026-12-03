<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KandidatController;
use App\Http\Controllers\Admin\PemilihController;
use App\Http\Controllers\Admin\PeriodeController;
use App\Http\Controllers\Admin\SuaraController;
use App\Http\Controllers\Auth\RegisterAdminController;
use App\Http\Controllers\Auth\UnifiedAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VotingController;
use Illuminate\Support\Facades\Route;

// Halaman Pertama (Login) & Beranda Terproteksi
Route::get('/', [UnifiedAuthController::class, 'showLoginForm'])->name('home');
Route::get('/beranda', [HomeController::class, 'index'])
    ->middleware(['auth:pemilih,web'])
    ->name('beranda');

// Autentikasi Terpadu (Admin via Email & Pemilih via NIM)
Route::get('/login', [UnifiedAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UnifiedAuthController::class, 'login'])->name('login.store');
Route::post('/logout', [UnifiedAuthController::class, 'logout'])->name('logout');
Route::get('/register-admin', [RegisterAdminController::class, 'create'])
    ->name('admin.register');

Route::post('/register-admin', [RegisterAdminController::class, 'store'])
    ->name('admin.register.store');

// Area Panitia / Admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth:web', 'admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/quick-count', [DashboardController::class, 'quickCountJson'])->name('quick-count');

        Route::resource('periode', PeriodeController::class)->except(['create', 'edit', 'show']);
        Route::patch('/periode/{periode}/toggle', [PeriodeController::class, 'toggleAktif'])->name('periode.toggle');

        Route::resource('kandidat', KandidatController::class)->except(['show']);
        Route::resource('pemilih', PemilihController::class)->except(['create', 'edit', 'show']);

        Route::get('/suara', [SuaraController::class, 'index'])->name('suara.index');
        Route::get('/suara/export-pdf', [SuaraController::class, 'exportPdf'])->name('suara.export-pdf');
        Route::get('/suara/export-excel', [SuaraController::class, 'exportExcel'])->name('suara.export-excel');
    });

// Area Pemilih / Bilik Suara
Route::prefix('voting')
    ->name('voting.')
    ->middleware(['auth:pemilih'])
    ->group(function () {
        // Terkunci otomatis jika sudah memilih (belum.memilih) atau di luar jam pemilihan (jadwal.aktif)
        Route::middleware(['belum.memilih', 'jadwal.aktif'])->group(function () {
            Route::get('/', [VotingController::class, 'index'])->name('index');
            Route::post('/', [VotingController::class, 'store'])->name('store');
        });

        // Halaman bukti partisipasi setelah memilih
        Route::get('/selesai', [VotingController::class, 'selesai'])->name('selesai');
    });
