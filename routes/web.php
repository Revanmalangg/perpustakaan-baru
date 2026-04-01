<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriBukuController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Semua route di bawah ini harus Login dulu (Auth)
Route::middleware(['auth'])->group(function () {
    
    // Resource Controller (Index, Create, Edit, Delete)
    Route::resource('buku', BukuController::class);
    Route::resource('kategori', KategoriBukuController::class);

    // Fitur Peminjaman untuk USER (Peminjam)
    Route::post('/pinjam/{id}', [PeminjamanController::class, 'pinjam'])->name('pinjam.buku');
    Route::get('/koleksi', [PeminjamanController::class, 'koleksi'])->name('peminjaman.koleksi');

    // Fitur Manajemen Peminjaman untuk ADMIN/PETUGAS
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman/konfirmasi/{id}', [PeminjamanController::class, 'konfirmasi'])->name('peminjaman.konfirmasi');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';