<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\JenisDendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AturanController;
use App\Http\Controllers\Admin\SiswaController;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'pilihPeran'])->name('pilih-peran');
    Route::get('login/{peran}', [AuthController::class, 'create'])->name('login');
    Route::post('login/{peran}', [AuthController::class, 'store'])->name('login.store');
});

Route::post('logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::post('/logout', fn () => back())->name('logout');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('pengguna', PenggunaController::class)->except(['create', 'edit', 'show']);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('kategori', KategoriController::class)->except(['create', 'edit', 'show']);
    Route::resource('jenis-denda', JenisDendaController::class)->except(['create', 'edit', 'show']);
    Route::resource('aturan', AturanController::class)->except(['create', 'edit', 'show']);

    Route::post('siswa/impor', [SiswaController::class, 'impor'])->name('siswa.impor');
    Route::resource('siswa', SiswaController::class)->except(['create', 'edit', 'show']);
});