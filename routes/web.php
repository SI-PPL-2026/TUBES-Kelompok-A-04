<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\JenisDendaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::post('/logout', fn () => back())->name('logout');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('pengguna', PenggunaController::class)->except(['create', 'edit', 'show']);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('kategori', KategoriController::class)->except(['create', 'edit', 'show']);
});
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('jenis-denda', JenisDendaController::class)->except(['create', 'edit', 'show']);
});
