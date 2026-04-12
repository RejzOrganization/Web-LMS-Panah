@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-5 overflow-hidden text-center bg-white p-5">
                <div class="mb-4">
                    <div class="bg-primary-subtle d-inline-flex p-4 rounded-circle mb-3">
                        <span class="display-3">🎯</span>
                    </div>
                    <h2 class="fw-black text-dark mb-1">Kuis Selesai!</h2>
                    <p class="text-muted">Terima kasih telah menyelesaikan tantangan ini.</p>
                </div>

                <div class="py-4 px-3 bg-light rounded-4 mb-4 border border-faint">
                    <small class="text-uppercase fw-bold text-muted d-block mb-2" style="letter-spacing: 2px;">SKOR AKHIR ANDA</small>
                    <h1 class="display-1 fw-black text-primary mb-0">{{ number_format($score, 0) }}</h1>
                    <div class="mt-2">
                        @if($score >= 80)
                            <span class="badge bg-success rounded-pill px-3">Sangat Memuaskan! 🌟</span>
                        @elseif($score >= 60)
                            <span class="badge bg-warning text-dark rounded-pill px-3">Bagus, Terus Berlatih! 💪</span>
                        @else
                            <span class="badge bg-danger rounded-pill px-3">Jangan Menyerah! 🏹</span>
                        @endif
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('quiz.atlet') }}" class="btn btn-primary rounded-pill py-3 fw-bold shadow-sm">
                        Kembali ke Beranda Kuis
                    </a>
                    <a href="{{ route('quiz.leaderboard', $attempt->quiz_id) }}" class="btn btn-outline-secondary rounded-pill py-3 fw-bold border-0">
                        <i class="bi bi-trophy me-2"></i>Lihat Leaderboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection