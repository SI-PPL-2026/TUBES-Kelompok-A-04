<?php

use App\Http\Controllers\Admin\AturanController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ItemBukuController;
use App\Http\Controllers\Admin\JenisDendaController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Petugas\DendaController;
use App\Http\Controllers\Petugas\PeminjamanController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'pilihPeran'])->name('pilih-peran');
    Route::get('login/{peran}', [AuthController::class, 'create'])->name('login');
    Route::post('login/{peran}', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'destroy'])->name('logout');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::redirect('/', '/admin/dashboard');
        Route::get('dashboard', DashboardController::class)
            ->name('dashboard.index');
        Route::get('beranda', DashboardController::class)
            ->name('dashboard');
        Route::resource('buku', BukuController::class)->parameters([
            'buku' => 'buku:id_buku',
        ]);
        Route::post('buku/{buku:id_buku}/items', [ItemBukuController::class, 'store'])
            ->name('buku.items.store');
        Route::put('item-buku/{itemBuku:id_item_buku}', [ItemBukuController::class, 'update'])
            ->name('item-buku.update');
        Route::delete('item-buku/{itemBuku:id_item_buku}', [ItemBukuController::class, 'destroy'])
            ->name('item-buku.destroy');

        Route::resource('pengguna', PenggunaController::class)->except(['create', 'edit', 'show']);
        Route::resource('kategori', KategoriController::class)->except(['create', 'edit', 'show']);
        Route::resource('jenis-denda', JenisDendaController::class)->except(['create', 'edit', 'show']);
        Route::resource('aturan', AturanController::class)->except(['create', 'edit', 'show']);

        Route::post('siswa/impor', [SiswaController::class, 'impor'])->name('siswa.impor');
        Route::resource('siswa', SiswaController::class)->except(['create', 'edit', 'show']);
    });

    Route::prefix('petugas')->name('petugas.')->group(function () {
        Route::redirect('/', '/petugas/peminjaman');

        Route::resource('denda', DendaController::class)
            ->except(['create', 'edit', 'show'])
            ->parameters(['denda' => 'denda:id_denda']);
        Route::resource('peminjaman', PeminjamanController::class)->parameters(['peminjaman' => 'peminjaman']);
        Route::patch('peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])
            ->name('peminjaman.kembalikan');
    });
});