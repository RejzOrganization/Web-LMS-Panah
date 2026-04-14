@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- Header Page (Standard Konsisten) --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
        <div>
            <h2 class="fw-bold text-dark mb-1 tracking-tight">
                <i class="bi bi-patch-question-fill text-primary me-2"></i>Evaluasi Quiz
            </h2>
            <p class="text-muted small mb-0">Uji pengetahuan teknik memanahmu melalui quiz yang tersedia.</p>
        </div>
        
        {{-- Search Box --}}
        <div class="mt-3 mt-md-0">
            <form method="GET" action="">
                <div class="input-group shadow-soft rounded-pill bg-white border border-light p-1">
                    <span class="input-group-text bg-transparent border-0 ps-3"><i class="bi bi-search text-muted small"></i></span>
                    <input type="text" name="search" class="form-control border-0 ps-2 py-2" placeholder="Cari quiz..." value="{{ $search ?? '' }}" style="box-shadow: none; min-width: 200px; font-size: 0.9rem;">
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
                        <div class="row g-0 align-items-center">
                            <div class="col-auto" style="width: 6px; background-color: {{ $remaining <= 0 ? '#198754' : '#0d6efd' }}; min-height: 120px;"></div>
                            <div class="col p-4 p-md-5">
                                <div class="row align-items-center">
                                    <div class="col-md-6 border-end-md pe-md-4">
                                        <div class="mb-2">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-bold" style="font-size: 0.65rem;">MINGGU {{ $quiz->minggu }}</span>
                                            @if($remaining <= 0)
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-bold ms-1" style="font-size: 0.65rem;">SELESAI</span>
                                            @endif
                                        </div>
                                        <h4 class="fw-bold text-dark mb-1 tracking-tight">{{ $quiz->title }}</h4>
                                        <p class="text-muted small mb-0">{{ Str::limit($quiz->description, 120) }}</p>
                                    </div>
                                    <div class="col-md-4 px-md-4 text-center text-md-start border-end-md">
                                        <div class="d-flex flex-column gap-2">
                                            <a href="{{ route('quiz.leaderboard', $quiz->id) }}" class="text-decoration-none d-flex align-items-center link-ranking">
                                                <div class="ranking-icon-box rounded-circle d-flex align-items-center justify-content-center me-2"><i class="bi bi-trophy-fill"></i></div>
                                                <span class="small fw-bold text-ranking">Papan Peringkat</span>
                                            </a>
                                            <div class="d-flex align-items-center gap-3">
                                                <span class="small fw-bold text-dark"><i class="bi bi-clock-history me-1 text-primary"></i> {{ $quiz->time_limit ? $quiz->time_limit . ' Menit' : 'Bebas' }}</span>
                                                <span class="badge rounded-pill fw-bold {{ $remaining <= 0 ? 'bg-danger-subtle text-danger' : 'bg-light text-dark border' }}" style="font-size: 0.7rem;">Sisa: {{ $remaining }}x</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 text-center text-md-end ps-md-4">
                                        @if($remaining <= 0)
                                            <button class="btn btn-light rounded-pill w-100 py-2-5 fw-bold disabled border">Selesai</button>
                                        @else
                                            <a href="{{ route('quiz.start', $quiz->id) }}" class="btn btn-primary rounded-pill w-100 py-2-5 fw-bold shadow-sm transition-all">Mulai</a>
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
                <h5 class="fw-bold text-dark mt-3">Belum Ada Quiz</h5>
            </div>
        @endforelse
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .tracking-tight { letter-spacing: -0.025em; }
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; border: 1px solid rgba(0, 0, 0, 0.02) !important; }
    .hover-up:hover { transform: translateX(8px); }
    @media (min-width: 768px) { .border-end-md { border-right: 1px solid #f1f3f5; } }
    .text-ranking { color: #d97706 !important; transition: all 0.2s; }
    .ranking-icon-box { width: 30px; height: 30px; background-color: #fff7ed; color: #d97706; border: 1px solid #ffedd5; }
    .link-ranking:hover .text-ranking { color: #b45309 !important; }
    .bg-primary-subtle { background-color: #eef4ff !important; color: #0d6efd !important; }
    .bg-success-subtle { background-color: #e9f7ef !important; color: #198754 !important; }
    .bg-danger-subtle { background-color: #fff1f0 !important; color: #ff4d4f !important; }
</style>
@endsection