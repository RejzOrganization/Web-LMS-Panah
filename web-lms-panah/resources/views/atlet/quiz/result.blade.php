@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row justify-content-center">
        {{-- Menggunakan col-lg-6 untuk Desktop dan col-12 untuk Mobile agar pas --}}
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg rounded-5 overflow-hidden text-center bg-white p-4 p-md-5">
                <div class="mb-4">
                    <div class="bg-primary-subtle d-inline-flex p-3 p-md-4 rounded-circle mb-3">
                        <span class="display-4 display-md-3">🎯</span>
                    </div>
                    <h2 class="fw-black text-dark mb-1 fs-3 fs-md-2">Kuis Selesai!</h2>
                    <p class="text-muted small">Terima kasih telah menyelesaikan tantangan ini.</p>
                </div>

                {{-- Box Skor dengan Font Ukuran Dinamis --}}
                <div class="py-4 px-3 bg-light rounded-4 mb-4 border border-faint shadow-inner">
                    <small class="text-uppercase fw-bold text-muted d-block mb-2" style="letter-spacing: 2px; font-size: 0.7rem;">SKOR AKHIR ANDA</small>
                    <h1 class="display-2 display-md-1 fw-black text-primary mb-0">{{ number_format($score, 0) }}</h1>
                    <div class="mt-2">
                        @if($score >= 80)
                            <span class="badge bg-success rounded-pill px-3 py-2">Sangat Memuaskan! 🌟</span>
                        @elseif($score >= 60)
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Bagus, Terus Berlatih! 💪</span>
                        @else
                            <span class="badge bg-danger rounded-pill px-3 py-2">Jangan Menyerah! 🏹</span>
                        @endif
                    </div>
                </div>

                {{-- Tombol Navigasi --}}
                <div class="d-grid gap-2">
                    <a href="{{ route('quiz.atlet') }}" class="btn btn-primary rounded-pill py-3 fw-bold shadow-sm transition-all hover-scale">
                        <i class="bi bi-house-door me-2"></i>Beranda Kuis
                    </a>
                    <a href="{{ route('quiz.leaderboard', $attempt->quiz_id) }}" class="btn btn-outline-secondary rounded-pill py-3 fw-bold border-0 transition-all hover-gray">
                        <i class="bi bi-trophy me-2 text-warning"></i>Lihat Leaderboard
                    </a>
                </div>
            </div>
            
            {{-- Tambahan informasi kecil di bawah card --}}
            <p class="text-center text-muted mt-4 extra-small fw-medium">
                Sesi pengerjaan dicatat pada {{ \Carbon\Carbon::parse($attempt->finished_at)->translatedFormat('d M Y, H:i') }}
            </p>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .fw-black { font-weight: 800; }
    .tracking-tight { letter-spacing: -0.025em; }
    .extra-small { font-size: 0.65rem; }
    
    /* Efek shadow halus ke dalam untuk box skor */
    .shadow-inner { box-shadow: inset 0 2px 4px rgba(0,0,0,0.03); }
    .border-faint { border-color: rgba(0,0,0,0.03) !important; }

    /* Animasi Hover Tombol */
    .hover-scale { transition: transform 0.2s; }
    .hover-scale:hover { transform: scale(1.02); }
    .hover-gray:hover { background-color: #f1f5f9; }

    /* Penyesuaian Display Font di Mobile */
    @media (max-width: 576px) {
        .display-2 { font-size: 4rem; }
        .rounded-5 { border-radius: 2rem !important; }
    }
</style>
@endsection