<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\JadwalController;
<<<<<<< Updated upstream
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BeritaController;
use App\Models\Berita;
=======
use App\Http\Controllers\TugasController;
>>>>>>> Stashed changes

// 1. Guest Routes (Sebelum Login)
Route::get('/', function () {
    $beritas = Berita::with('user')->latest()->get();
    return view('welcome', compact('beritas'));
});

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 2. Protected Routes (Harus Login & Sudah di-Approve)
Route::middleware(['auth'])->group(function () {
    
    // Route Dashboard Utama: Mengarah ke DashboardController@index 
    // Di dalam index() nanti yang menentukan mau return view atlet, pelatih, admin, atau superAdmin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- FITUR SUPER ADMIN ---
    Route::middleware(['can:is-super-admin'])->group(function () {
        Route::get('/super-admin/dashboard', [DashboardController::class, 'index'])->name('superAdmin.dashboard');
        Route::post('/admin/approve/{id}', [AdminController::class, 'approve'])->name('admin.approve');
        Route::post('/admin/reject/{id}', [AdminController::class, 'reject'])->name('admin.reject');
    });

    // --- FITUR ADMIN (BERITA) ---
    Route::middleware(['can:is-admin'])->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    });

    // --- FITUR PELATIH (GURU) ---
    Route::middleware(['can:is-pelatih'])->group(function () {
        Route::get('/pelatih/dashboard', [DashboardController::class, 'index'])->name('pelatih.dashboard');
        
        // CRUD Materi
        Route::post('/materi/store', [MateriController::class, 'store'])->name('materi.store');
        Route::get('/materi/{id}/edit', [MateriController::class, 'edit'])->name('materi.edit');
        Route::put('/materi/{id}', [MateriController::class, 'update'])->name('materi.update');
        Route::delete('/materi/{id}', [MateriController::class, 'destroy'])->name('materi.destroy');
        
        // CRUD Jadwal Pelatih
        Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
        Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
        Route::get('/jadwal/{id}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
        Route::put('/jadwal/{id}', [JadwalController::class, 'update'])->name('jadwal.update');
        Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy'])->name('jadwal.delete');
    });

    // --- FITUR ATLET (MURID) ---
    Route::middleware(['can:is-atlet'])->group(function () {
        // Ini dashboard atlet yang tadi terhapus/salah
        Route::get('/atlet/dashboard', [DashboardController::class, 'index'])->name('atlet.dashboard');
        Route::get('/atlet/jadwal', [JadwalController::class, 'atlet'])->name('jadwal.atlet');
    });

    // --- SHARED (Detail Materi bisa dilihat Pelatih & Atlet) ---
    Route::get('/materi/{id}', [MateriController::class, 'show'])->name('materi.show');

<<<<<<< Updated upstream
    Route::middleware(['can:can-manage-news'])->group(function () {
        Route::post('/berita/store', [BeritaController::class, 'store'])->name('berita.store');
        Route::delete('/berita/{id}', [BeritaController::class, 'destroy'])->name('berita.destroy');
        Route::put('/berita/{id}', [BeritaController::class, 'update'])->name('berita.update');
    });
=======
    Route::delete('/materi/{id}', [MateriController::class, 'destroy'])->name('materi.destroy');
    Route::get('/materi/{id}/edit', [MateriController::class, 'edit'])->name('materi.edit');
    Route::put('/materi/{id}', [MateriController::class, 'update'])->name('materi.update');

    Route::get('jadwal/pelatih', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::post('jadwal/pelatih', [JadwalController::class, 'store'])->name('jadwal.store');
    Route::get('/jadwal/{id}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
    Route::put('/jadwal/{id}', [JadwalController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy'])->name('jadwal.delete');

    Route::get('jadwal/atlet', [JadwalController::class, 'atlet'])->name('jadwal.atlet');

    Route::get('tugas/pelatih', [TugasController::class, 'index'])->name('tugas.pelatih');
    Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');

    Route::get('tugas/atlet', [TugasController::class, 'atlet'])->name('tugas.atlet');
    Route::post('/kumpul', [TugasController::class, 'kumpul'])->name('tugas.kumpul');
    Route::get('/atlet/tugas/{id}', [TugasController::class, 'detail'])->name('tugas.detail');

    Route::post('/nilai/{id}', [TugasController::class, 'nilai'])->name('tugas.nilai');
>>>>>>> Stashed changes
});

// 3. Route untuk Testing Tampilan (Path disesuaikan ke folder baru)
Route::get('/tes-tampilan', function() {
    return view('dashboard.atlet.atlet', ['materis' => collect()]);
});