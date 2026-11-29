<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrganisasiController;
use App\Http\Controllers\PengumumanController;
use Illuminate\Support\Facades\Route;

// ─── Frontend Routes ─────────────────────────────────────────────────────────

Route::get('/', [HomeController::class, 'index'])->name('home');

// Organisasi
Route::prefix('organisasi')->name('organisasi.')->group(function () {
    Route::get('/tentang', [OrganisasiController::class, 'tentang'])->name('tentang');
    Route::get('/susunan-pengurus', [OrganisasiController::class, 'susunanPengurus'])->name('susunan-pengurus');
    Route::get('/8-pokok-pikiran', [OrganisasiController::class, 'delapanPokokPikiran'])->name('8-pokok-pikiran');
    Route::get('/contact', [OrganisasiController::class, 'contact'])->name('contact');
});

// Berita
Route::prefix('berita')->name('berita.')->group(function () {
    Route::get('/', [BeritaController::class, 'index'])->name('index');
    Route::get('/{slug}', [BeritaController::class, 'show'])->name('show');
});

// Pengumuman
Route::prefix('pengumuman')->name('pengumuman.')->group(function () {
    Route::get('/', [PengumumanController::class, 'index'])->name('index');
    Route::get('/{pengumuman}', [PengumumanController::class, 'show'])->name('show');
});

// ─── Admin Routes ─────────────────────────────────────────────────────────────

Route::prefix('admin')->name('admin.')->group(function () {
    // Auth (guest only)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AuthController::class, 'loginForm'])->name('login');
        Route::post('/login', [Admin\AuthController::class, 'login'])->name('login.post');
    });

    // Protected admin routes
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('berita', Admin\BeritaController::class)->except(['show']);
        Route::resource('pengumuman', Admin\PengumumanController::class)->except(['show']);
        Route::resource('kategori', Admin\KategoriController::class)->except(['show']);
    });
});
