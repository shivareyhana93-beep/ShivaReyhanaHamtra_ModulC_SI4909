<?php

use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;

Route::middleware('ceklogin')->group(function () {

    // khusus admin: tambah, edit, hapus
    Route::resource('tiket', TiketController::class)
        ->except(['index', 'show'])
        ->middleware('role:admin');

    // khusus peserta: beli tiket (kuota berkurang 1)
    Route::post('tiket/{tiket}/beli', [TiketController::class, 'beli'])
        ->name('tiket.beli')
        ->middleware('role:peserta');

    // admin & peserta: lihat daftar dan detail
    Route::resource('tiket', TiketController::class)
        ->only(['index', 'show']);
});
