@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- Header Section --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 pb-2">
        <div class="mb-3 mb-md-0">
            <h2 class="fw-bold text-dark mb-1 tracking-tight">
                <i class="bi bi-journal-bookmark-fill text-primary me-2 shadow-sm"></i>Tugas Latihan
            </h2>
            <p class="text-muted small mb-0">Monitor progres dan selesaikan tugas sebelum batas waktu berakhir.</p>
        </div>
        
        {{-- Search Box --}}
        <div class="search-container">
            <form method="GET" action="{{ route('tugas.atlet') }}">
                <div class="input-group shadow-sm rounded-4 bg-white border border-light p-1">
                    <span class="input-group-text bg-transparent border-0 ps-3">
                        <i class="bi bi-search text-muted small"></i>
                    </span>
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control border-0 ps-2 py-2" 
                        placeholder="Cari tugas..."
                        value="{{ $search ?? '' }}"
                        style="box-shadow: none; min-width: 250px; font-size: 0.9rem;"
                    >
                    <button class="btn btn-primary rounded-4 px-4 fw-bold small">Cari</button>
                </div>
            </form>
        </div>
    </div>

    @if($tugas->isEmpty())
        <div class="card border-0 shadow-sm rounded-5 p-5 text-center bg-white border border-light">
            <div class="py-5">
                <div class="bg-light d-inline-flex p-4 rounded-circle mb-4">
                    <i class="bi bi-journal-x display-4 text-muted opacity-50"></i>
                </div>
                <h5 class="fw-bold text-dark">Belum Ada Tugas</h5>
                <p class="text-muted small mx-auto" style="max-width: 300px;">Tetaplah mengasah teknikmu secara mandiri sampai ada instruksi tugas baru dari pelatih.</p>
            </div>
        </div>
    @else
        <div class="row">
            @foreach($tugas as $item)
            <div class="col-12 mb-4">
                <div class="card border-0 shadow-soft rounded-4 task-card-horizontal transition-all overflow-hidden bg-white">
                    <div class="card-body p-0">
                        <div class="row g-0 align-items-stretch">
                            {{-- Color Strip with Glow --}}
                            <div class="col-auto" style="width: 6px; background: {{ $item->pengumpulan->count() > 0 ? 'linear-gradient(180deg, #198754 0%, #2ecc71 100%)' : 'linear-gradient(180deg, #ffc107 0%, #ffdb6d 100%)' }};">
                            </div>
                            
                            <div class="col p-4 p-md-5">
                                <div class="row align-items-center">
                                    {{-- Content Column --}}
                                    <div class="col-md-7 border-end-md pe-md-5">
                                        <div class="status-meta mb-3">
                                            @if($item->pengumpulan->count() > 0)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.7rem;">
                                                    <i class="bi bi-check2-all me-1"></i> SESI SELESAI
                                                </span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.7rem;">
                                                    <i class="bi bi-clock-history me-1"></i> MENUNGGU RESPON
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <h4 class="fw-bold text-dark mb-2 tracking-tight">{{ $item->judul }}</h4>
                                        <p class="text-muted small mb-0 lh-lg" style="opacity: 0.85;">
                                            {{ Str::limit($item->deskripsi, 200) }}
                                        </p>
                                    </div>

                                    {{-- Deadline Column --}}
                                    <div class="col-md-3 mt-4 mt-md-0 px-md-5 border-end-md text-center text-md-start">
                                        <div class="d-flex flex-column">
                                            <small class="text-uppercase fw-black text-muted mb-2 opacity-50" style="font-size: 0.6rem; letter-spacing: 2px;">DEADLINE</small>
                                            <div class="d-flex align-items-center justify-content-center justify-content-md-start">
                                                <div class="bg-light rounded-3 p-2 me-3 d-none d-xl-block">
                                                    <i class="bi bi-calendar-event text-primary fs-5"></i>
                                                </div>
                                                <div>
                                                    <span class="fw-bold text-dark d-block mb-1 {{ \Carbon\Carbon::parse($item->deadline)->isPast() ? 'text-danger' : '' }}" style="font-size: 0.95rem;">
                                                        {{ \Carbon\Carbon::parse($item->deadline)->translatedFormat('d M Y') }}
                                                    </span>
                                                    <span class="text-secondary small fw-medium" style="font-size: 0.85rem;">{{ \Carbon\Carbon::parse($item->deadline)->translatedFormat('H:i') }} WIB</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Action Column --}}
                                    <div class="col-md-2 mt-4 mt-md-0 text-center text-md-end">
                                        <a href="{{ route('tugas.detail', $item->id) }}" class="btn btn-dark rounded-4 px-4 fw-bold w-100 py-3 transition-all border-0 shadow-sm btn-open">
                                            Detail <i class="bi bi-arrow-right-short ms-1"></i>
                                        </a>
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

    body { 
        background-color: #fcfdfe; 
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .tracking-tight { letter-spacing: -0.025em; }
    .fw-black { font-weight: 800; }

    /* Shadow Custom - Premium Feel */
    .shadow-soft {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important;
        border: 1px solid rgba(0, 0, 0, 0.03) !important;
    }

    .task-card-horizontal {
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    
    .task-card-horizontal:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02) !important;
        border-color: rgba(13, 110, 253, 0.1) !important;
    }

    /* Divider Logic */
    @media (min-width: 768px) {
        .border-end-md {
            border-right: 1px solid #f3f4f6;
        }
    }

    /* Sublte Color Badges */
    .bg-success-subtle { background-color: #f0fdf4 !important; color: #16a34a !important; }
    .bg-warning-subtle { background-color: #fffbeb !important; color: #d97706 !important; }
    
    .btn-dark {
        background-color: #111827;
    }

    .btn-dark:hover {
        background-color: #374151;
        transform: scale(1.02);
    }

    .btn-open {
        font-size: 0.9rem;
    }

    /* Search Input Custom */
    .search-input:focus {
        background-color: white;
    }

    .transition-all { transition: all 0.3s ease; }
</style>

{{-- SweetAlert2 for Premium Notification --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
<script>
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    Toast.fire({
        icon: 'success',
        title: '{{ session('success') }}'
    });
</script>
@endif
@endsection