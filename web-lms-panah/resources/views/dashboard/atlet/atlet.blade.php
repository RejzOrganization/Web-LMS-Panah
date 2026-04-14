@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- 1. Header Section (Konsisten dengan Jadwal) --}}
    <div class="mb-5">
        <h2 class="fw-bold text-dark mb-1 tracking-tight">
            <i class="bi bi-speedometer2 text-primary me-2"></i>Dashboard Atlet
        </h2>
        <p class="text-muted small">Semangat berlatih, {{ Auth::user()->name }}! Pantau progres belajarmu di sini.</p>
    </div>

    <div class="row g-4">
        {{-- KOLOM KIRI: Timeline Pembelajaran --}}
        <div class="col-lg-8">
            <h5 class="fw-black text-uppercase tracking-widest text-muted mb-4" style="font-size: 0.8rem;">Timeline Pembelajaran</h5>
            
            @php
                $allMinggu = collect()
                    ->merge($materis->keys())
                    ->merge($quiz->keys())
                    ->merge($tugas->keys())
                    ->filter()
                    ->unique()
                    ->sort()
                    ->values();
            @endphp
            
            @forelse($allMinggu as $minggu)
                @php
                    $kumpulanMateri = $materis[$minggu] ?? collect();
                    $quizMinggu = $quiz[$minggu] ?? collect();
                    $tugasMinggu = $tugas[$minggu] ?? collect();
                @endphp

                @if($kumpulanMateri->isEmpty() && $quizMinggu->isEmpty() && $tugasMinggu->isEmpty())
                    @continue
                @endif

                <div class="timeline-section mb-5" id="minggu-{{ $minggu }}">
                    <h5 class="text-primary fw-bold mb-4 d-flex align-items-center">
                        <span class="bg-primary text-white rounded-pill px-3 py-1 me-2" style="font-size: 0.9rem;">Minggu {{ $minggu }}</span>
                        <div class="flex-grow-1 border-bottom border-primary border-opacity-25"></div>
                    </h5>

                    {{-- CARDS: MATERI --}}
                    @foreach($kumpulanMateri as $m)
                    <div id="materi-{{ $m->id }}" class="card mb-3 border-0 shadow-soft rounded-4 transition-all hover-up bg-white">
                        <div class="card-body d-flex align-items-center p-3">
                            <div class="icon-box rounded-4 me-3 d-flex align-items-center justify-content-center" 
                                 style="width: 60px; height: 60px; background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);">
                                <i class="bi bi-journal-richtext text-white fs-3"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="text-primary fw-bold text-uppercase" style="font-size: 0.65rem;">Materi Pembelajaran</small>
                                <h6 class="mb-0 fw-bold text-dark">{{ $m->judul }}</h6>
                            </div>
                            <div class="ms-2">
                                <a href="{{ route('materi.show', $m->id) }}" class="btn btn-sm btn-light rounded-pill px-3 border fw-bold">Buka</a>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    {{-- CARDS: QUIZ --}}
                    @foreach($quizMinggu as $q)
                    <div id="quiz-{{ $q->id }}" class="card mb-3 border-0 shadow-soft rounded-4 transition-all hover-up bg-white border-start border-4 border-success">
                        <div class="card-body d-flex align-items-center p-3">
                            <div class="icon-box bg-success-subtle rounded-4 me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="bi bi-patch-question text-success fs-3"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="text-success fw-bold text-uppercase" style="font-size: 0.65rem;">Quiz Evaluasi</small>
                                <h6 class="mb-0 fw-bold text-dark">{{ $q->title }}</h6>
                            </div>
                            <div class="ms-2">
                                <a href="{{ route('quiz.atlet', ['id' => $q->id]) }}" class="btn btn-sm btn-success rounded-pill px-3 fw-bold">Kerjakan</a>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    {{-- CARDS: TUGAS --}}
                    @foreach($tugasMinggu as $t)
                    <div id="tugas-{{ $t->id }}" class="card mb-3 border-0 shadow-soft rounded-4 transition-all hover-up bg-white border-start border-4 border-warning">
                        <div class="card-body d-flex align-items-center p-3">
                            <div class="icon-box bg-warning-subtle rounded-4 me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="bi bi-journal-text text-warning fs-3"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="text-warning fw-bold text-uppercase" style="font-size: 0.65rem;">Tugas Praktik</small>
                                <h6 class="mb-0 fw-bold text-dark">{{ $t->judul }}</h6>
                                <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-alarm me-1"></i>Deadline: {{ \Carbon\Carbon::parse($t->deadline)->format('d M, H:i') }}</small>
                            </div>
                            <div class="ms-2">
                                <a href="{{ route('tugas.atlet', ['id' => $t->id]) }}" class="btn btn-sm btn-warning rounded-pill px-3 fw-bold">Lihat</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @empty
                <div class="card border-0 shadow-soft rounded-5 p-5 text-center bg-white">
                    <i class="bi bi-inbox display-1 text-muted opacity-25"></i>
                    <h5 class="fw-bold text-secondary mt-3">Belum Ada Pembelajaran</h5>
                    <p class="text-muted small">Konten pembelajaran akan muncul di sini setelah dirilis oleh pelatih.</p>
                </div>
            @endforelse
        </div>

        {{-- KOLOM KANAN: Sidebar Navigasi --}}
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 100px; z-index: 10;">
                <div class="card border-0 shadow-soft rounded-4 bg-white">
                    <div class="card-body p-4">
                        <h6 class="fw-black text-uppercase tracking-widest text-muted mb-4" style="font-size: 0.7rem;">Daftar Isi Pembelajaran</h6>
                        
                        <div class="accordion accordion-flush" id="sidebarMinggu">
                            @foreach($allMinggu as $minggu)
                            <div class="accordion-item mb-2 border rounded-4 overflow-hidden">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-bold py-3 px-4" 
                                            type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#flush-m{{$minggu}}"
                                            style="font-size: 0.85rem;">
                                        MINGGU {{ $minggu }}
                                    </button>
                                </h2>
                                <div id="flush-m{{$minggu}}" class="accordion-collapse collapse" data-bs-parent="#sidebarMinggu">
                                    <div class="accordion-body p-0 bg-light bg-opacity-50">
                                        <ul class="list-group list-group-flush small">
                                            <li class="list-group-item bg-transparent border-0 ps-4 py-2">
                                                <a href="#minggu-{{ $minggu }}" class="nav-link-custom text-primary fw-bold">
                                                    <i class="bi bi-arrow-right-short"></i> Ringkasan Minggu
                                                </a>
                                            </li>
                                            @foreach(($materis[$minggu] ?? []) as $m)
                                            <li class="list-group-item bg-transparent border-0 ps-4 py-2">
                                                <a href="#materi-{{ $m->id }}" class="nav-link-custom"><i class="bi bi-dot"></i> {{ $m->judul }}</a>
                                            </li>
                                            @endforeach
                                            @foreach(($quiz[$minggu] ?? []) as $q)
                                            <li class="list-group-item bg-transparent border-0 ps-4 py-2">
                                                <a href="#quiz-{{ $q->id }}" class="nav-link-custom text-success"><i class="bi bi-dot"></i> {{ $q->title }}</a>
                                            </li>
                                            @endforeach
                                            @foreach(($tugas[$minggu] ?? []) as $t)
                                            <li class="list-group-item bg-transparent border-0 ps-4 py-2">
                                                <a href="#tugas-{{ $t->id }}" class="nav-link-custom text-warning"><i class="bi bi-dot"></i> {{ $t->judul }}</a>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-4 pt-3 border-top">
                            <p class="small text-muted mb-0 text-center italic">Klik item untuk navigasi cepat</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    
    html { scroll-behavior: smooth; }
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    
    .fw-black { font-weight: 800; }
    .tracking-tight { letter-spacing: -0.025em; }
    .tracking-widest { letter-spacing: 0.1em; }

    /* Custom Shadow ala SaaS Premium */
    .shadow-soft { 
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; 
        border: 1px solid rgba(0, 0, 0, 0.03) !important;
    }

    /* Hover Effect */
    .hover-up { transition: all 0.3s ease; }
    .hover-up:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
        border-color: rgba(13, 110, 253, 0.1) !important;
    }

    .nav-link-custom {
        text-decoration: none;
        color: #64748b;
        transition: color 0.2s;
        display: block;
    }
    .nav-link-custom:hover { color: #0d6efd; }

    /* Fix scroll jump agar tidak tertutup Navbar */
    [id] { scroll-margin-top: 100px; }

    /* Customizing Accordion */
    .accordion-button:not(.collapsed) {
        background-color: #f8fafc;
        color: #0d6efd;
        box-shadow: none;
    }
    .accordion-button:focus { box-shadow: none; }
    
    .bg-success-subtle { background-color: #f0fdf4 !important; }
    .bg-warning-subtle { background-color: #fffbeb !important; }
</style>

<script>
    // Script untuk handle active class di sidebar saat di klik
    document.querySelectorAll('.nav-link-custom').forEach(link => {
        link.addEventListener('click', function() {
            document.querySelectorAll('.nav-link-custom').forEach(l => l.classList.remove('fw-bold', 'text-primary'));
            this.classList.add('fw-bold', 'text-primary');
        });
    });
</script>
@endsection