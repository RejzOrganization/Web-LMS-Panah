@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    {{-- Header Page --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end mb-4 mb-md-5 gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-1 tracking-tight">
                <i class="bi bi-journal-bookmark-fill text-primary me-2"></i>Tugas Latihan
            </h2>
            <p class="text-muted small mb-0">Monitor progres dan selesaikan tugas sebelum batas waktu berakhir.</p>
        </div>
        
        <div class="w-100 w-md-auto">
            <form method="GET" action="{{ route('tugas.atlet') }}">
                <div class="input-group shadow-soft rounded-pill bg-white border border-light p-1">
                    <span class="input-group-text bg-transparent border-0 ps-3">
                        <i class="bi bi-search text-muted small"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-0 ps-2 py-2" placeholder="Cari tugas..." value="{{ $search ?? '' }}" style="box-shadow: none; font-size: 0.9rem;">
                    <button class="btn btn-primary rounded-pill px-4 fw-bold small">Cari</button>
                </div>
            </form>
        </div>
    </div>

    @if($tugas->isEmpty())
        <div class="card border-0 shadow-soft rounded-5 p-5 text-center bg-white">
            <i class="bi bi-journal-x display-1 text-muted opacity-25"></i>
            <h5 class="fw-bold text-dark mt-3">Belum Ada Tugas</h5>
        </div>
    @else
        <div class="row">
            @foreach($tugas as $item)
            <div class="col-12 mb-4">
                <div class="card border-0 shadow-soft rounded-4 transition-all overflow-hidden bg-white hover-up">
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <div class="col-auto d-none d-md-block" style="width: 6px; background: {{ $item->pengumpulan->count() > 0 ? '#198754' : '#ffc107' }};"></div>
                            
                            <div class="col p-4 p-md-5">
                                <div class="row align-items-center">
                                    <div class="col-12 col-md-7 border-end-md pe-md-5 mb-3 mb-md-0">
                                        <div class="mb-2">
                                            @if($item->pengumpulan->count() > 0)
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-bold" style="font-size: 0.65rem;">SELESAI</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-1 fw-bold" style="font-size: 0.65rem;">MENUNGGU</span>
                                            @endif
                                        </div>
                                        <h4 class="fw-bold text-dark mb-2 tracking-tight">{{ $item->judul }}</h4>
                                        <p class="text-muted small mb-0 lh-lg">{{ Str::limit($item->deskripsi, 150) }}</p>
                                    </div>
                                    <div class="col-12 col-md-3 border-end-md text-center text-md-start mb-3 mb-md-0 px-md-4">
                                        <small class="text-uppercase fw-black text-muted mb-1 d-block" style="font-size: 0.6rem;">DEADLINE</small>
                                        <span class="fw-bold d-block small">{{ \Carbon\Carbon::parse($item->deadline)->translatedFormat('d M Y') }}</span>
                                        <span class="text-muted small">{{ \Carbon\Carbon::parse($item->deadline)->format('H:i') }} WIB</span>
                                    </div>
                                    <div class="col-12 col-md-2 text-center text-md-end">
                                        <a href="{{ route('tugas.detail', $item->id) }}" class="btn btn-dark rounded-pill px-4 fw-bold w-100 py-2">Detail</a>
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
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05) !important; border: 1px solid rgba(0, 0, 0, 0.02) !important; }
    .hover-up:hover { transform: translateY(-5px); }
    @media (min-width: 768px) { .border-end-md { border-right: 1px solid #f1f3f5; } }
    .bg-success-subtle { background-color: #e9f7ef !important; color: #198754 !important; }
    .bg-warning-subtle { background-color: #fffbeb !important; color: #d97706 !important; }
</style>
@endsection