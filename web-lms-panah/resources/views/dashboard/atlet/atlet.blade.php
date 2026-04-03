@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <!-- KOLOM KIRI: Timeline Materi -->
        <div class="col-lg-8">
            <h4 class="fw-bold mb-4">Timeline Pembelajaran</h4>
            
            @forelse($materis as $minggu => $kumpulanMateri)
                <div class="timeline-section mb-5">
                    <h5 class="text-primary fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-calendar3 me-2"></i> Minggu {{ $minggu }}
                    </h5>
                    
                    @foreach($kumpulanMateri as $m)
                    <div class="card mb-3 border-0 shadow-sm hover-shadow transition">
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
                                <a href="{{ route('materi.show', $m->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Buka Materi</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @empty
                <div class="alert alert-light text-center py-5 shadow-sm">
                    <img src="https://illustrations.popsy.co/blue/studying.svg" style="width: 150px" class="mb-3">
                    <p class="text-muted">Belum ada aktivitas pembelajaran untuk levelmu.</p>
                </div>
            @endforelse
        </div>

        <!-- KOLOM KANAN: Sidebar Navigasi Minggu -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">List Pembelajaran</h5>
                    <div class="accordion accordion-flush" id="sidebarMinggu">
                        @for ($i = 1; $i <= 6; $i++)
                        <div class="accordion-item mb-2 border rounded overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold py-2" type="button" data-bs-toggle="collapse" data-bs-target="#flush-m{{$i}}">
                                    MINGGU {{ $i }}
                                </button>
                            </h2>
                            <div id="flush-m{{$i}}" class="accordion-collapse collapse" data-bs-parent="#sidebarMinggu">
                                <div class="accordion-body p-0">
                                    <ul class="list-group list-group-flush small">
                                        <li class="list-group-item list-group-item-action border-0 ps-4 d-flex align-items-center">
                                            <i class="bi bi-circle-fill text-dark me-2" style="font-size: 8px;"></i> Seluruh Pembelajaran
                                        </li>
                                        <li class="list-group-item list-group-item-action border-0 ps-4 d-flex align-items-center">
                                            <i class="bi bi-circle-fill text-dark me-2" style="font-size: 8px;"></i> Materi Panahan
                                        </li>
                                        <li class="list-group-item list-group-item-action border-0 ps-4 d-flex align-items-center text-muted">
                                            <i class="bi bi-lock-fill me-2"></i> Kuis (Coming Soon)
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-primary { background-color: #e7f1ff; }
    .transition { transition: all 0.3s ease; }
    .hover-shadow:hover { transform: translateY(-3px); shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
    .accordion-button:not(.collapsed) { background-color: #f8f9fa; color: #0d6efd; }
</style>
@endsection