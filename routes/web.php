<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return Auth::user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('anggota.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Group Route Khusus Role ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::resource('kategori', KategoriController::class);
    Route::resource('penerbit', PenerbitController::class);
    Route::resource('buku', BukuController::class);
    Route::resource('anggota', AnggotaController::class);

    Route::get('/peminjaman', [PeminjamanController::class, 'indexAdmin'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [PeminjamanController::class, 'createAdmin'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'storeAdmin'])
        ->middleware('throttle:30,1')
        ->name('peminjaman.store');
    Route::patch('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])
        ->middleware('throttle:30,1')
        ->name('peminjaman.kembalikan');
});

// Group Route Khusus Role ANGGOTA
Route::middleware(['auth', 'role:anggota'])->prefix('anggota')->name('anggota.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'anggota'])->name('dashboard');
    Route::get('/katalog', [BukuController::class, 'katalogAnggota'])->name('katalog');
    Route::get('/peminjaman', [PeminjamanController::class, 'indexAnggota'])->name('peminjaman.index');
    Route::post('/peminjaman', [PeminjamanController::class, 'storeAnggota'])
        ->middleware('throttle:15,1')
        ->name('peminjaman.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';