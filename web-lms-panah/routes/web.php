<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\AttemptController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\ProfileController;
use App\Models\Berita;

// 1. Guest Routes (Sebelum Login)
Route::get('/', [BeritaController::class, 'welcome'])->name('welcome');

Route::get('/semua-berita', [BeritaController::class, 'allBerita'])->name('semua.berita');

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 2. Protected Routes (Harus Login & Sudah di-Approve)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Utama (Redirect otomatis di index sesuai role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- FITUR PROFILE (Bisa diakses SEMUA ROLE yang sudah Login) ---
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');


    // --- FITUR SUPER ADMIN ---
    Route::middleware(['can:is-super-admin'])->group(function () {
        Route::get('/super-admin/dashboard', [DashboardController::class, 'index'])->name('superAdmin.dashboard');
        Route::post('/admin/approve/{id}', [AdminController::class, 'approve'])->name('admin.approve');
        Route::post('/admin/reject/{id}', [AdminController::class, 'reject'])->name('admin.reject');
        Route::get('/admin/user/edit/{id}', [ProfileController::class, 'editUserByAdmin'])->name('admin.user.edit');
        Route::get('/profile/{id?}', [ProfileController::class, 'index'])->name('profile.index');
        
        // Hapus User (Hanya Super Admin)
        Route::delete('/superadmin/user/{id}', [AdminController::class, 'destroyUser'])->name('superadmin.user.destroy');
        Route::delete('/admin/user/{id}', [AdminController::class, 'destroyUser'])->name('admin.user.delete');
    });


    // --- FITUR ADMIN (BERITA) ---
    Route::middleware(['can:is-admin'])->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::post('/berita/store', [BeritaController::class, 'store'])->name('berita.store');
        Route::put('/berita/update/{id}', [BeritaController::class, 'update'])->name('berita.update');
        Route::delete('/berita/destroy/{id}', [BeritaController::class, 'destroy'])->name('berita.destroy');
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
        Route::get('pelatih/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
        Route::post('pelatih/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
        Route::get('/jadwal/{id}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
        Route::put('/jadwal/{id}', [JadwalController::class, 'update'])->name('jadwal.update');
        Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy'])->name('jadwal.delete');

        // Tugas Pelatih
        Route::get('pelatih/tugas', [TugasController::class, 'index'])->name('tugas.pelatih');
        Route::get('/pelatih/tugas/{id}/edit', [TugasController::class, 'edit'])->name('tugas.edit');
        Route::put('/pelatih/tugas/{id}', [TugasController::class, 'update'])->name('tugas.update');
        Route::delete('/pelatih/tugas/{id}', [TugasController::class, 'destroy'])->name('tugas.delete');
        Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');
        Route::post('/nilai/{id}', [TugasController::class, 'nilai'])->name('tugas.nilai');

        // Quiz Pelatih
        Route::get('/pelatih/quiz', [QuizController::class, 'pelatihIndex'])->name('pelatih.quiz.index');
        Route::post('/pelatih/quiz', [QuizController::class, 'store'])->name('pelatih.quiz.store');
        Route::get('/pelatih/quiz/{id}/edit', [QuizController::class, 'edit'])->name('pelatih.quiz.edit');
        Route::put('/pelatih/quiz/{id}', [QuizController::class, 'update'])->name('pelatih.quiz.update');
        Route::put('/question/{id}', [QuizController::class, 'updateQuestion'])->name('pelatih.question.update');
        Route::delete('/pelatih/quiz/{id}', [QuizController::class, 'destroy'])->name('pelatih.quiz.delete');
        Route::delete('/question/{id}', [QuizController::class, 'deleteQuestion'])->name('question.delete');
        Route::patch('/pelatih/quiz/{id}/toggle', [QuizController::class, 'toggleStatus'])->name('pelatih.quiz.toggle');
    });


    // --- FITUR ATLET (MURID) ---
    Route::middleware(['can:is-atlet'])->group(function () {
        Route::get('/atlet/dashboard', [DashboardController::class, 'index'])->name('atlet.dashboard');
        Route::get('/atlet/jadwal', [JadwalController::class, 'atlet'])->name('jadwal.atlet');

        // Tugas Atlet
        Route::get('atlet/tugas', [TugasController::class, 'atlet'])->name('tugas.atlet');
        Route::post('/kumpul', [TugasController::class, 'kumpul'])->name('tugas.kumpul');
        Route::get('/atlet/tugas/{id}', [TugasController::class, 'detail'])->name('tugas.detail');

        // Quiz Atlet
        Route::get('/atlet/quiz', [QuizController::class, 'index'])->name('quiz.atlet');
        Route::get('/quiz/{quizId}/start', [AttemptController::class, 'start'])->name('quiz.start');
        Route::get('/quiz/{attemptId}/question/{index}', [AttemptController::class, 'question'])->name('quiz.question');
        Route::post('/quiz/{attemptId}/answer/{index}', [AttemptController::class, 'answer'])->name('quiz.answer');
        Route::get('/quiz/{attemptId}/submit', [AttemptController::class, 'submit'])->name('quiz.submit');
    });


    // --- SHARED ROUTES (Bisa diakses beberapa Role) ---
    Route::get('/materi/{id}', [MateriController::class, 'show'])->name('materi.show');
    Route::get('/quiz/{quizId}/leaderboard', [LeaderboardController::class, 'show'])->name('quiz.leaderboard');

    // Pengelolaan Berita (Admin & Super Admin)
    Route::middleware(['can:can-manage-news'])->group(function () {
        Route::post('/berita/store', [BeritaController::class, 'store'])->name('berita.store');
        Route::delete('/berita/{id}', [BeritaController::class, 'destroy'])->name('berita.destroy');
        Route::put('/berita/{id}', [BeritaController::class, 'update'])->name('berita.update');
    });
});

// 3. Route untuk Testing Tampilan
Route::get('/tes-tampilan', function() {
    return view('dashboard.atlet.atlet', ['materis' => collect()]);
});