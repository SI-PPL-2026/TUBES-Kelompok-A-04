<?php

use App\Http\Controllers\Admin\AturanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\JenisDendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\ItemBukuController;
use App\Http\Controllers\Petugas\DendaController;
Route::get('/', function () {
    return view('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'pilihPeran'])->name('pilih-peran');
    Route::get('login/{peran}', [AuthController::class, 'create'])->name('login');
    Route::post('login/{peran}', [AuthController::class, 'store'])->name('login.store');
});

Route::post('logout', [AuthController::class, 'destroy'], ) 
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
    Route::resource('buku', BukuController::class)->parameters([
        'buku' => 'buku:id_buku',
    ]);

    Route::post('buku/{buku:id_buku}/items', [ItemBukuController::class, 'store'])
        ->name('buku.items.store');
    Route::put('item-buku/{itemBuku:id_item_buku}', [ItemBukuController::class, 'update'])
        ->name('item-buku.update');
    Route::delete('item-buku/{itemBuku:id_item_buku}', [ItemBukuController::class, 'destroy'])
        ->name('item-buku.destroy');

    Route::resource('kategori', KategoriController::class)->except(['create', 'edit', 'show']);
    Route::resource('jenis-denda', JenisDendaController::class)->except(['create', 'edit', 'show'])->parameters(['jenis-denda' => 'jenisDenda']);;
    Route::resource('aturan', AturanController::class)->except(['create', 'edit', 'show']);
    Route::resource('jenis-denda', JenisDendaController::class)->except(['create', 'edit', 'show']);
    Route::resource('aturan', AturanController::class)->except(['create', 'edit', 'show']);
});

Route::prefix('petugas')->name('petugas.')->group(function () {
    Route::resource('denda', DendaController::class)
        ->except(['create', 'edit', 'show'])
        ->parameters(['denda' => 'denda:id_denda']);
});