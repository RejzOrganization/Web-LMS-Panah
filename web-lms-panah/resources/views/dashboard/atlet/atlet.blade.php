@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        
        <!-- KOLOM KIRI: Timeline -->
        <div class="col-lg-8">
            <h4 class="fw-bold mb-4">Timeline Pembelajaran</h4>
            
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

                {{-- OPTIONAL: skip kalau kosong semua --}}
                @if($kumpulanMateri->isEmpty() && $quizMinggu->isEmpty() && $tugasMinggu->isEmpty())
                    @continue
                @endif

                <div class="timeline-section mb-5" id="minggu-{{ $minggu }}">
                    
                    <h5 class="text-primary fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-calendar3 me-2"></i> Minggu {{ $minggu }}
                    </h5>

                    {{-- ================= MATERI ================= --}}
                    @foreach($kumpulanMateri as $m)
                    <div id="materi-{{ $m->id }}" class="card mb-3 border-0 shadow-sm hover-shadow transition">
                        <div class="card-body d-flex align-items-center">
                            
                            <div class="icon-box bg-light-primary rounded me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                @if($m->gambar)
                                    <img src="{{ asset('uploads/materi/' . $m->gambar) }}" class="rounded shadow-sm" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <i class="bi bi-file-earmark-text fs-3 text-primary"></i>
                                @endif
                            </div>

                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">{{ $m->judul }}</h6>
                                <p class="small text-muted mb-0">{{ Str::limit($m->deskripsi, 80) }}</p>
                            </div>

                            <div>
                                <a href="{{ route('materi.show', $m->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    Buka Materi
                                </a>
                            </div>

                        </div>
                    </div>
                    @endforeach

                    {{-- ================= QUIZ ================= --}}
                    @foreach($quizMinggu as $q)
                    <div id="quiz-{{ $q->id }}" class="card mb-3 border-0 shadow-sm hover-shadow transition border-start border-4 border-success">
                        <div class="card-body d-flex align-items-center">

                            <div class="icon-box bg-success-subtle rounded me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="bi bi-patch-question fs-3 text-success"></i>
                            </div>

                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">{{ $q->title }}</h6>
                                <p class="small text-muted mb-0">Quiz Minggu {{ $minggu }}</p>
                            </div>

                            <div>
                                <a href="{{ route('quiz.atlet', ['id' => $q->id]) }}"
                                    class="btn btn-sm btn-success rounded-pill px-3">
                                    Kerjakan
                                </a>
                            </div>

                        </div>
                    </div>
                    @endforeach

                    {{-- ================= TUGAS ================= --}}
                    @foreach($tugasMinggu as $t)
                    <div id="tugas-{{ $t->id }}" class="card mb-3 border-0 shadow-sm hover-shadow transition border-start border-4 border-warning">
                        
                        <div class="card-body d-flex align-items-center">

                            <div class="icon-box bg-warning-subtle rounded me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="bi bi-journal-text fs-3 text-warning"></i>
                            </div>

                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">{{ $t->judul }}</h6>
                                <p class="small text-muted mb-0">{{ Str::limit($t->deskripsi, 80) }}</p>
                                <small class="text-danger">Deadline: {{ $t->deadline }}</small>
                            </div>

                            <div>
                            <a href="{{ route('tugas.atlet', ['id' => $t->id]) }}" 
                                class="btn btn-sm btn-warning rounded-pill px-3">
                                Lihat Tugas
                            </a>
                            </div>

                        </div>

                    </div>
                    @endforeach

                </div>

            @empty
                <div class="alert alert-light text-center py-5 shadow-sm">
                    <p class="text-muted">Belum ada aktivitas pembelajaran.</p>
                </div>
            @endforelse
        </div>

        <!-- KOLOM KANAN: SIDEBAR -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm position-fixed" style="top: 100px; width: 400px;">
                <div class="card-body">
                    
                    <h5 class="fw-bold mb-4">List Pembelajaran</h5>

                    <div class="accordion accordion-flush" id="sidebarMinggu">

                        @foreach($allMinggu as $minggu)
                        <div class="accordion-item mb-2 border rounded overflow-hidden">
                            
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold py-2" 
                                        type="button" 
                                        data-bs-toggle="collapse" 
                                        data-bs-target="#flush-m{{$minggu}}">
                                    MINGGU {{ $minggu }}
                                </button>
                            </h2>

                            <div id="flush-m{{$minggu}}" 
                                 class="accordion-collapse collapse" 
                                 data-bs-parent="#sidebarMinggu">

                                <div class="accordion-body p-0">

                                    <ul class="list-group list-group-flush small">

                                        <li class="list-group-item border-0 ps-4">
                                            <a href="#minggu-{{ $minggu }}" class="nav-link-custom">
                                                Seluruh Pembelajaran
                                            </a>
                                        </li>

                                        {{-- Materi --}}
                                        @foreach(($materis[$minggu] ?? []) as $m)
                                        <li class="list-group-item border-0 ps-4">
                                            <a href="#materi-{{ $m->id }}" class="nav-link-custom">
                                                {{ $m->judul }}
                                            </a>
                                        </li>
                                        @endforeach

                                        {{-- Quiz --}}
                                        @foreach(($quiz[$minggu] ?? []) as $q)
                                        <li class="list-group-item border-0 ps-4">
                                            <a href="#quiz-{{ $q->id }}" class="nav-link-custom text-success">
                                                {{ $q->title }}
                                            </a>
                                        </li>
                                        @endforeach

                                        {{-- Tugas --}}
                                        @foreach(($tugas[$minggu] ?? []) as $t)
                                        <li class="list-group-item border-0 ps-4">
                                            <a href="#tugas-{{ $t->id }}" class="nav-link-custom">
                                                {{ $t->judul }}
                                            </a>
                                        </li>
                                        @endforeach

                                    </ul>

                                </div>
                            </div>
                        </div>
                        @endforeach

                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<style>
html {
    scroll-behavior: smooth;
}

.bg-light-primary { background-color: #e7f1ff; }

.transition { transition: all 0.3s ease; }

.hover-shadow:hover { 
    transform: translateY(-3px); 
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; 
}

.nav-link-custom {
    text-decoration: none;
    color: inherit;
    padding: 4px 0;
    display: block;
}

.nav-link-custom.active {
    font-weight: bold;
    color: #0d6efd;
}

#sidebarMinggu {
    max-height: 80vh;
    overflow-y: auto;
}

[id] {
    scroll-margin-top: 80px;
}
</style>

<script>
document.querySelectorAll('.nav-link-custom').forEach(link => {
    link.addEventListener('click', function () {
        document.querySelectorAll('.nav-link-custom').forEach(el => el.classList.remove('active'));
        this.classList.add('active');
    });
});
</script>

@endsection