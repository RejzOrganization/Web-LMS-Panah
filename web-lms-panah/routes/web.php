<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MateriController; // Tambahkan ini
use App\Http\Controllers\JadwalController;

// 1. Halaman Depan & Login
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 2. Halaman yang Butuh Login (Auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Route untuk mengelola Materi (Guru)
    Route::post('/materi/store', [MateriController::class, 'store'])->name('materi.store');
    Route::get('/materi/{id}', [MateriController::class, 'show'])->name('materi.show');
    
    // Opsional: Jika ingin URL khusus
    Route::get('/murid/dashboard', [DashboardController::class, 'index'])->name('murid.dashboard');
    Route::get('/guru/dashboard', [DashboardController::class, 'index'])->name('guru.dashboard');

    Route::delete('/materi/{id}', [MateriController::class, 'destroy'])->name('materi.destroy');
    Route::get('/materi/{id}/edit', [MateriController::class, 'edit'])->name('materi.edit');
    Route::put('/materi/{id}', [MateriController::class, 'update'])->name('materi.update');

    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
    Route::get('/jadwal/{id}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
    Route::put('/jadwal/{id}', [JadwalController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy'])->name('jadwal.delete');

    Route::get('/atlet/jadwal', [JadwalController::class, 'atlet'])->name('jadwal.atlet');
});

// 3. Route untuk Testing Tampilan (Boleh dihapus nanti)
Route::get('/tes-tampilan', function() {
    return view('dashboard.murid', ['materis' => collect()]);
});