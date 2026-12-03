<?php

use App\Http\Controllers\Admin\AturanController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\ItemBukuController;
use App\Http\Controllers\Admin\JenisDendaController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Petugas\DendaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::post('logout', function () {
    return redirect('/');
})->name('logout');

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
    Route::resource('jenis-denda', JenisDendaController::class)->except(['create', 'edit', 'show']);
    Route::resource('aturan', AturanController::class)->except(['create', 'edit', 'show']);
});

Route::prefix('petugas')->name('petugas.')->group(function () {
    Route::resource('denda', DendaController::class)
        ->except(['create', 'edit', 'show'])
        ->parameters(['denda' => 'denda:id_denda']);
});