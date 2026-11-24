<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PenggunaController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('pengguna', PenggunaController::class)->except(['create', 'edit', 'show']);
});
