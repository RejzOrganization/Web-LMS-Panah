@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    {{-- Header Page --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end mb-4 mb-md-5 gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-1 tracking-tight">
                <i class="bi bi-patch-question-fill text-primary me-2"></i>Evaluasi Quiz
            </h2>
            <p class="text-muted small mb-0">Uji pengetahuan teknik memanahmu melalui quiz yang tersedia.</p>
        </div>
        
        {{-- Search Box --}}
        <div class="w-100 w-md-auto">
            <form method="GET" action="">
                <div class="input-group shadow-soft rounded-pill bg-white border border-light p-1">
                    <span class="input-group-text bg-transparent border-0 ps-3"><i class="bi bi-search text-muted small"></i></span>
                    <input type="text" name="search" class="form-control border-0 ps-2 py-2" placeholder="Cari quiz..." value="{{ $search ?? '' }}" style="box-shadow: none; font-size: 0.9rem;">
                    <button class="btn btn-primary rounded-pill px-4 fw-bold small">Cari</button>
                </div>
            </form>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-soft rounded-4 mb-4"><i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}</div>
    @endif

    <div class="row g-4">
        @forelse($quizzes as $quiz)
            @php
                $lastAttempt = $quiz->attempts->where('user_id', Auth::id())->first();
                $used = $lastAttempt ? $lastAttempt->attempt_number : 0;
                $remaining = $quiz->max_attempt - $used;
            @endphp
            <div class="col-12">
                <div class="card border-0 shadow-soft rounded-4 transition-all overflow-hidden bg-white hover-up">
                    <div class="card-body p-0">
                        <div class="row g-0 align-items-stretch">
                            {{-- Strip Warna Samping --}}
                            <div class="col-auto d-none d-md-block" style="width: 8px; background-color: {{ $remaining <= 0 ? '#198754' : '#0d6efd' }};"></div>
                            
                            <div class="col p-4 p-md-4 p-lg-5">
                                <div class="row align-items-center">
                                    {{-- Info Quiz (Kiri: Desktop/Tablet lebar 60-70%) --}}
                                    <div class="col-12 col-md-7 col-lg-6 border-end-md pe-md-4 pe-lg-5 mb-4 mb-md-0">
                                        <div class="mb-3 d-flex align-items-center gap-2">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-bold" style="font-size: 0.65rem;">MINGGU {{ $quiz->minggu }}</span>
                                            @if($remaining <= 0)
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-bold" style="font-size: 0.65rem;">SELESAI</span>
                                            @endif
                                        </div>
                                        <h4 class="fw-bold text-dark mb-2 tracking-tight fs-4 fs-lg-3">{{ $quiz->title }}</h4>
                                        <p class="text-muted small mb-0 lh-lg">{{ Str::limit($quiz->description, 150) }}</p>
                                    </div>

                                    {{-- Statistik (Tengah: Optimal untuk Tablet) --}}
                                    <div class="col-12 col-md-5 col-lg-4 px-md-4 text-center text-md-start mb-4 mb-md-0 border-end-lg">
                                        <div class="d-flex flex-column gap-3">
                                            <a href="{{ route('quiz.leaderboard', $quiz->id) }}" class="text-decoration-none d-flex align-items-center justify-content-center justify-content-md-start link-ranking">
                                                <div class="ranking-icon-box rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm"><i class="bi bi-trophy-fill"></i></div>
                                                <span class="small fw-bold text-ranking">Papan Peringkat</span>
                                            </a>
                                            <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-3 gap-lg-4">
                                                <div class="text-dark">
                                                    <small class="text-muted d-block extra-small fw-bold">WAKTU</small>
                                                    <span class="small fw-bold"><i class="bi bi-clock-history me-1 text-primary"></i> {{ $quiz->time_limit ? $quiz->time_limit . ' Min' : 'Bebas' }}</span>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block extra-small fw-bold text-center text-md-start">SISA</small>
                                                    <span class="badge rounded-pill fw-bold {{ $remaining <= 0 ? 'bg-danger-subtle text-danger' : 'bg-light text-dark border' }}" style="font-size: 0.7rem;">{{ $remaining }}x Pakai</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Tombol Aksi (Kanan: Untuk Tablet dia akan pas di pojok) --}}
                                    <div class="col-12 col-lg-2 text-center text-lg-end mt-lg-0 mt-md-3">
                                        @if($remaining <= 0)
                                            <button class="btn btn-light rounded-pill w-100 py-3 fw-bold disabled border">Selesai</button>
                                        @else
                                            <a href="{{ route('quiz.start', $quiz->id) }}" class="btn btn-primary rounded-pill w-100 py-3 fw-bold shadow-sm transition-all hover-scale">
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
            <div class="col-12 text-center py-5 card border-0 shadow-soft rounded-5 bg-white">
                <i class="bi bi-patch-question display-1 text-muted opacity-25"></i>
                <h5 class="fw-bold text-dark mt-3">Belum Ada Quiz</h5>
            </div>
        @endforelse
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .fw-black { font-weight: 800; }
    .tracking-tight { letter-spacing: -0.025em; }
    .extra-small { font-size: 0.6rem; letter-spacing: 1px; }
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; border: 1px solid rgba(0, 0, 0, 0.03) !important; }
    .hover-up:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05) !important; }
    
    .text-ranking { color: #d97706 !important; transition: all 0.2s; }
    .ranking-icon-box { width: 32px; height: 32px; background-color: #fff7ed; color: #d97706; border: 1px solid #ffedd5; font-size: 0.9rem; }
    .link-ranking:hover .text-ranking { color: #b45309 !important; text-decoration: underline; }

    /* Border logic untuk Tablet & Desktop */
    @media (min-width: 768px) { .border-end-md { border-right: 1px solid #f1f3f5; } }
    @media (min-width: 992px) { .border-end-lg { border-right: 1px solid #f1f3f5; } }

    .bg-primary-subtle { background-color: #eef4ff !important; color: #0d6efd !important; }
    .bg-success-subtle { background-color: #e9f7ef !important; color: #198754 !important; }
    .bg-danger-subtle { background-color: #fff1f0 !important; color: #ff4d4f !important; }

    .hover-scale { transition: transform 0.2s; }
    .hover-scale:hover { transform: scale(1.02); }
</style>
@endsection