<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController; // Pakai yang ini saja
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// --- GROUP ADMIN ---
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('buku', BukuController::class);

    Route::get('/stats/anggota',  [DashboardController::class, 'statsAnggota'])->name('admin.anggota');
    Route::get('/stats/buku',     [DashboardController::class, 'statsBuku'])->name('buku.edit.blade');
    Route::get('/stats/pinjaman', [DashboardController::class, 'statsPinjaman'])->name('admin.pinjaman.aktif');
    Route::get('/stats/stok', [DashboardController::class, 'statsStok'])->name('admin.stats.stok');
});

// --- GROUP SISWA ---
// Semua urusan pinjam-meminjam dikumpulkan di sini
Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/pinjam', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/pinjam', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/riwayat-pinjam', [PeminjamanController::class, 'history'])->name('peminjaman.history');
    Route::post('/kembali-buku/{id}', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');
});

// --- PROFILE UMUM ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
