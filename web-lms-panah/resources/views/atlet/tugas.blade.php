@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- Header Page (Standard Konsisten) --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
        <div>
            <h2 class="fw-bold text-dark mb-1 tracking-tight">
                <i class="bi bi-journal-bookmark-fill text-primary me-2"></i>Tugas Latihan
            </h2>
            <p class="text-muted small mb-0">Monitor progres dan selesaikan tugas sebelum batas waktu berakhir.</p>
        </div>
        
        {{-- Search Box --}}
        <div class="mt-3 mt-md-0">
            <form method="GET" action="{{ route('tugas.atlet') }}">
                <div class="input-group shadow-soft rounded-pill bg-white border border-light p-1">
                    <span class="input-group-text bg-transparent border-0 ps-3">
                        <i class="bi bi-search text-muted small"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-0 ps-2 py-2" placeholder="Cari tugas..." value="{{ $search ?? '' }}" style="box-shadow: none; min-width: 200px; font-size: 0.9rem;">
                    <button class="btn btn-primary rounded-pill px-4 fw-bold small">Cari</button>
                </div>
            </form>
        </div>
    </div>

    @if($tugas->isEmpty())
        <div class="card border-0 shadow-soft rounded-5 p-5 text-center bg-white">
            <div class="py-5">
                <div class="bg-light d-inline-flex p-4 rounded-circle mb-4">
                    <i class="bi bi-journal-x display-4 text-muted opacity-50"></i>
                </div>
                <h5 class="fw-bold text-dark">Belum Ada Tugas</h5>
                <p class="text-muted small mx-auto" style="max-width: 300px;">Tetaplah mengasah teknikmu secara mandiri sampai ada instruksi baru.</p>
            </div>
        </div>
    @else
        <div class="row">
            @foreach($tugas as $item)
            <div class="col-12 mb-4">
                <div class="card border-0 shadow-soft rounded-4 transition-all overflow-hidden bg-white hover-up">
                    <div class="card-body p-0">
                        <div class="row g-0 align-items-stretch">
                            <div class="col-auto" style="width: 6px; background: {{ $item->pengumpulan->count() > 0 ? 'linear-gradient(180deg, #198754 0%, #2ecc71 100%)' : 'linear-gradient(180deg, #ffc107 0%, #ffdb6d 100%)' }};"></div>
                            
                            <div class="col p-4 p-md-5">
                                <div class="row align-items-center">
                                    <div class="col-md-7 border-end-md pe-md-5">
                                        <div class="mb-3">
                                            @if($item->pengumpulan->count() > 0)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 fw-bold" style="font-size: 0.65rem;">SESI SELESAI</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-1 fw-bold" style="font-size: 0.65rem;">MENUNGGU RESPON</span>
                                            @endif
                                        </div>
                                        <h4 class="fw-bold text-dark mb-2 tracking-tight">{{ $item->judul }}</h4>
                                        <p class="text-muted small mb-0 lh-lg">{{ Str::limit($item->deskripsi, 200) }}</p>
                                    </div>
                                    <div class="col-md-3 mt-4 mt-md-0 px-md-5 border-end-md text-center text-md-start">
                                        <small class="text-uppercase fw-black text-muted mb-2 d-block" style="font-size: 0.6rem; letter-spacing: 2px;">DEADLINE</small>
                                        <div class="text-dark">
                                            <span class="fw-bold d-block mb-1 {{ \Carbon\Carbon::parse($item->deadline)->isPast() ? 'text-danger' : '' }}">
                                                {{ \Carbon\Carbon::parse($item->deadline)->translatedFormat('d M Y') }}
                                            </span>
                                            <span class="text-muted small fw-medium">{{ \Carbon\Carbon::parse($item->deadline)->translatedFormat('H:i') }} WIB</span>
                                        </div>
                                    </div>
                                    <div class="col-md-2 mt-4 mt-md-0 text-center text-md-end ps-md-4">
                                        <a href="{{ route('tugas.detail', $item->id) }}" class="btn btn-dark rounded-pill px-4 fw-bold w-100 py-3 transition-all border-0 shadow-sm">Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .tracking-tight { letter-spacing: -0.025em; }
    .fw-black { font-weight: 800; }
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; border: 1px solid rgba(0, 0, 0, 0.03) !important; }
    .hover-up:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05) !important; }
    @media (min-width: 768px) { .border-end-md { border-right: 1px solid #f1f3f5; } }
    .bg-success-subtle { background-color: #f0fdf4 !important; color: #16a34a !important; }
    .bg-warning-subtle { background-color: #fffbeb !important; color: #d97706 !important; }
</style>
@endsection