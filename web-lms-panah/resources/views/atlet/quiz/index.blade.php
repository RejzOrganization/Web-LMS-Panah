@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- HEADER (Konsisten) --}}
    <div class="mb-4">
        <h2 class="fw-bold text-primary mb-0">Quiz</h2>
        <p class="text-muted">Kerjakan quiz yang tersedia</p>
    </div>

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
        </div>
    @endif

    {{-- SEARCH --}}
    <div class="mb-4">
        <form method="GET" action="" class="search-container">
            <div class="input-group shadow-sm rounded-pill bg-white overflow-hidden border">
                <span class="input-group-text bg-white border-0 ps-3">
                    <i class="bi bi-search text-muted small"></i>
                </span>
                <input 
                    type="text" 
                    name="search" 
                    class="form-control border-0 ps-2 py-2" 
                    placeholder="Cari judul quiz..."
                    value="{{ $search ?? '' }}"
                    style="box-shadow: none; min-width: 250px;"
                >
                <button class="btn btn-primary px-4 fw-bold">Cari</button>
            </div>
        </form>
    </div>

    {{-- QUIZ LIST --}}
    <div class="row g-3">
        @forelse($quizzes as $quiz)
            @php
                $lastAttempt = $quiz->attempts->where('user_id', Auth::id())->first();
                $used = $lastAttempt ? $lastAttempt->attempt_number : 0;
                $remaining = $quiz->max_attempt - $used;
            @endphp
            <div class="col-12">
                <div class="card border-0 shadow-soft rounded-4 transition-all overflow-hidden bg-white quiz-card">
                    <div class="card-body p-0">
                        <div class="row g-0 align-items-center">
                            {{-- Strip Warna Status --}}
                            <div class="col-auto" style="width: 6px; background-color: {{ $remaining <= 0 ? '#198754' : '#0d6efd' }}; min-height: 120px;"></div>

                            <div class="col p-4">
                                <div class="row align-items-center">
                                    {{-- Info Utama --}}
                                    <div class="col-md-6 border-end-md pe-md-4">
                                        <div class="mb-2">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-bold" style="font-size: 0.65rem;">
                                                MINGGU {{ $quiz->minggu }}
                                            </span>
                                            @if($remaining <= 0)
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-bold ms-1" style="font-size: 0.65rem;">
                                                    <i class="bi bi-check-lg me-1"></i> SELESAI
                                                </span>
                                            @endif
                                        </div>
                                        <h5 class="fw-bold text-dark mb-1">{{ $quiz->title }}</h5>
                                        <p class="text-muted small mb-0">{{ Str::limit($quiz->description, 120) }}</p>
                                    </div>

                                    {{-- Status & Ranking (Warna Oren Gelap) --}}
                                    <div class="col-md-4 mt-3 mt-md-0 px-md-4 text-center text-md-start border-end-md">
                                        <div class="d-flex flex-column gap-2">
                                            {{-- TOMBOL RANKING - PERBAIKAN WARNA OREN GELAP --}}
                                            <a href="{{ route('quiz.leaderboard', $quiz->id) }}" class="text-decoration-none d-flex align-items-center mb-1 link-ranking">
                                                <div class="ranking-icon-box rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm">
                                                    <i class="bi bi-trophy-fill"></i>
                                                </div>
                                                <span class="small fw-bold text-ranking">Lihat Ranking Atlet</span>
                                            </a>

                                            <div class="d-flex align-items-center gap-3">
                                                <span class="small fw-bold text-dark">
                                                    <i class="bi bi-clock-history me-1 text-primary"></i>
                                                    {{ $quiz->time_limit ? $quiz->time_limit . ' Menit' : 'Tanpa Batas' }}
                                                </span>
                                                <span class="badge rounded-pill fw-bold {{ $remaining <= 0 ? 'bg-danger-subtle text-danger' : ($remaining == 1 ? 'bg-warning-subtle text-warning' : 'bg-light text-dark border') }}" style="font-size: 0.7rem;">
                                                    Sisa: {{ $remaining }}x Percobaan
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Tombol Aksi --}}
                                    <div class="col-md-2 mt-3 mt-md-0 text-center text-md-end ps-md-4">
                                        @if($remaining <= 0)
                                            <button class="btn btn-light rounded-pill w-100 py-2-5 fw-bold disabled border">Selesai</button>
                                        @else
                                            <a href="{{ route('quiz.start', $quiz->id) }}" class="btn btn-primary rounded-pill w-100 py-2-5 fw-bold shadow-sm transition-all text-white">
                                                Mulai <i class="bi bi-play-fill ms-1"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-patch-question display-1 text-muted opacity-25"></i>
                <h5 class="fw-bold text-secondary mt-3">Belum Ada Quiz</h5>
                <p class="text-muted small">Hubungi pelatih jika jadwal kuis belum muncul.</p>
            </div>
        @endforelse
    </div>
</div>

<style>
    body { background-color: #f8fafb; }
    
    .shadow-soft { 
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; 
        border: 1px solid rgba(0,0,0,0.02) !important;
    }

    .quiz-card { transition: all 0.3s ease-in-out; }
    .quiz-card:hover { transform: translateX(8px); border-color: rgba(13, 110, 253, 0.1) !important; box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; }

    .py-2-5 { padding-top: 0.6rem !important; padding-bottom: 0.6rem !important; }

    @media (min-width: 768px) {
        .border-end-md { border-right: 1px solid #f1f3f5; }
    }

    /* KUSTOM WARNA OREN GELAP UNTUK RANKING */
    .text-ranking {
        color: #d97706 !important; /* Oren Gelap (Amber 600) */
        border-bottom: 1px solid rgba(217, 119, 6, 0.2);
        transition: all 0.2s;
    }
    
    .ranking-icon-box {
        width: 28px; height: 28px;
        background-color: #fff7ed; /* Oren sangat muda */
        color: #d97706;
        font-size: 0.8rem;
        border: 1px solid #ffedd5;
    }

    .link-ranking:hover .text-ranking {
        color: #b45309 !important; /* Lebih gelap saat di hover */
        border-bottom-color: #b45309;
    }

    .link-ranking:hover .ranking-icon-box {
        background-color: #d97706;
        color: #fff;
        border-color: #d97706;
    }

    /* Badge & Background Colors */
    .bg-primary-subtle { background-color: #eef4ff !important; color: #0d6efd !important; }
    .bg-success-subtle { background-color: #e9f7ef !important; color: #198754 !important; }
    .bg-danger-subtle { background-color: #fff1f0 !important; color: #ff4d4f !important; }
    .bg-warning-subtle { background-color: #fff8ec !important; color: #d97706 !important; }
    
    .transition-all { transition: all 0.2s ease; }
</style>
@endsection