@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-white p-3 rounded-pill shadow-sm border border-light">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active fw-bold text-primary" aria-current="page">{{ $materi->judul }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-soft border-0 mb-4 rounded-4 overflow-hidden bg-white">
                <div class="card-body p-4 p-md-5">
                    {{-- Header Meta --}}
                    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                        <div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-bold">Minggu ke-{{ $materi->minggu_ke }}</span>
                            <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-3 py-1 fw-bold ms-1">Level {{ $materi->level_target }}</span>
                        </div>
                        <div class="text-muted small fw-bold">
                            <i class="bi bi-person-circle me-1 text-primary"></i> Pelatih: {{ $materi->pelatih->name }}
                        </div>
                    </div>
                    
                    <h1 class="fw-black mb-4 text-dark tracking-tight">{{ $materi->judul }}</h1>
                    
                    {{-- Deskripsi Materi --}}
                    <div class="materi-content text-secondary lh-lg fs-5 mb-5" style="text-align: justify;">
                        {!! nl2br(e($materi->deskripsi)) !!}
                    </div>

                    {{-- SECTION PDF (Download Area) --}}
                    @if($materi->pdf_path)
                    <div class="mt-4 p-4 bg-light rounded-4 border border-dashed text-center">
                        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row">
                            <div class="d-flex align-items-center mb-3 mb-md-0">
                                <div class="bg-danger text-white rounded-3 p-3 me-3">
                                    <i class="bi bi-file-earmark-pdf-fill fs-2"></i>
                                </div>
                                <div class="text-start">
                                    <h6 class="fw-bold mb-0">Modul Materi Pembelajaran (PDF)</h6>
                                    <small class="text-muted">File ini berisi materi lengkap dalam format dokumen.</small>
                                </div>
                            </div>
                            {{-- Path diarahkan ke subfolder pdf --}}
                            <a href="{{ asset('uploads/materi/pdf/' . $materi->pdf_path) }}" 
                               download="{{ $materi->judul }}.pdf"
                               class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm py-2">
                                <i class="bi bi-download me-2"></i>Download PDF
                            </a>
                        </div>
                    </div>
                    @endif

                    {{-- Lampiran Gambar (Thumbnail jika ada) --}}
                    @if($materi->thumbnail)
                        <div class="mt-5 pt-4 border-top">
                            <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-image me-2 text-primary"></i>Gambar Pendukung</h5>
                            <img src="{{ asset('uploads/materi/' . $materi->thumbnail) }}" 
                                 class="img-fluid rounded-4 shadow-sm border w-100" 
                                 alt="lampiran materi">
                        </div>
                    @endif

                    {{-- Video Pembelajaran --}}
                    @if($materi->video_url)
                    <div class="mt-5 pt-4 border-top">
                        <h5 class="fw-bold mb-3 d-flex align-items-center text-dark">
                            <i class="bi bi-play-circle-fill text-danger me-2"></i> Video Tutorial
                        </h5>
                        <div class="ratio ratio-16x9 shadow-lg rounded-4 overflow-hidden bg-black">
                            @php
                                $url = $materi->video_url;
                                $videoId = "";
                                if(str_contains($url, 'v=')) {
                                    parse_str(parse_url($url, PHP_URL_QUERY), $vars);
                                    $videoId = $vars['v'] ?? '';
                                } elseif(str_contains($url, 'youtu.be/')) {
                                    $videoId = explode('youtu.be/', $url)[1];
                                }
                            @endphp
                            @if($videoId)
                                <iframe src="https://www.youtube.com/embed/{{ $videoId }}" title="Video" allowfullscreen></iframe>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar (Benerin Bug Sticky & Scroll) --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-soft sticky-top rounded-4 bg-white custom-sidebar" style="top: 100px; z-index: 10;">
                <div class="card-body p-4">
                    <h6 class="fw-black text-uppercase tracking-widest text-muted mb-4" style="font-size: 0.7rem;">Informasi Materi</h6>
                    
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3 d-flex align-items-center">
                            <div class="bg-primary-subtle text-primary rounded-3 p-2 me-3"><i class="bi bi-calendar-event"></i></div>
                            <div>
                                <small class="text-muted d-block small">Dirilis pada</small>
                                <span class="fw-bold small">{{ $materi->created_at->format('d M Y') }}</span>
                            </div>
                        </li>
                        <li class="mb-0 d-flex align-items-center">
                            <div class="bg-success-subtle text-success rounded-3 p-2 me-3"><i class="bi bi-check-circle"></i></div>
                            <div>
                                <small class="text-muted d-block small">Status Materi</small>
                                <span class="fw-bold small text-success">Sudah Terbit</span>
                            </div>
                        </li>
                    </ul>

                    <div class="d-grid gap-2">
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary rounded-pill py-2-5 fw-bold">
                            <i class="bi bi-arrow-left-short fs-5"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8fafc; }
    .fw-black { font-weight: 800; }
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05) !important; border: 1px solid rgba(0,0,0,0.02) !important; }
    .border-dashed { border-style: dashed !important; border-width: 2px !important; }
    .py-2-5 { padding-top: 0.65rem; padding-bottom: 0.65rem; }
    .tracking-tight { letter-spacing: -0.025em; }

    /* Fix Sidebar tembus navbar */
    .custom-sidebar {
        /* Sesuaikan top dengan tinggi navbar kamu (biasanya 60px-80px) */
        top: 90px !important; 
        z-index: 1000 !important; /* Supaya di bawah navbar (biasanya navbar 1030) tapi di atas konten */
    }

    /* Pastikan z-index navbar kamu lebih tinggi dari 1000 jika masih tembus */
</style>
@endsection