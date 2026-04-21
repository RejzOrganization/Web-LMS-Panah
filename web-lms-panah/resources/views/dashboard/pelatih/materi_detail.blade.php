@extends('layouts.app')

@section('content')
<div class="container py-3 py-md-4">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3 mb-md-4">
        <ol class="breadcrumb bg-white p-2 p-md-3 rounded-pill shadow-sm border border-light small">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active fw-bold text-primary text-truncate" style="max-width: 150px;" aria-current="page">{{ $materi->judul }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-soft border-0 mb-4 rounded-4 overflow-hidden bg-white">
                <div class="card-body p-4 p-md-5">
                    {{-- Header Meta --}}
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 border-bottom pb-3 gap-2">
                        <div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-bold extra-small">Minggu ke-{{ $materi->minggu_ke }}</span>
                            <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-3 py-1 fw-bold extra-small">Level {{ $materi->level_target }}</span>
                        </div>
                        <div class="text-muted extra-small fw-bold">
                            <i class="bi bi-person-circle me-1 text-primary"></i> Pelatih: {{ $materi->pelatih->name }}
                        </div>
                    </div>
                    
                    <h1 class="fw-black mb-4 text-dark tracking-tight fs-2 fs-md-1">{{ $materi->judul }}</h1>
                    
                    {{-- Deskripsi Materi --}}
                    <div class="materi-content text-secondary lh-lg fs-6 mb-5" style="text-align: justify;">
                        {!! nl2br(e($materi->deskripsi)) !!}
                    </div>

                    {{-- SECTION PDF --}}
                    @if($materi->pdf_path)
                    <div class="mt-4 p-3 p-md-4 bg-light rounded-4 border border-dashed text-center">
                        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row gap-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-danger text-white rounded-3 p-2 p-md-3 me-3">
                                    <i class="bi bi-file-earmark-pdf-fill fs-3 fs-md-2"></i>
                                </div>
                                <div class="text-start">
                                    <h6 class="fw-bold mb-0 small">Modul Materi (PDF)</h6>
                                    <small class="text-muted extra-small d-none d-md-block">Format dokumen lengkap pembelajaran.</small>
                                </div>
                            </div>
                            <a href="{{ asset('uploads/materi/pdf/' . $materi->pdf_path) }}" 
                               download="{{ $materi->judul }}.pdf"
                               class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm py-2 btn-sm w-100 w-md-auto">
                                <i class="bi bi-download me-2"></i>Unduh PDF
                            </a>
                        </div>
                    </div>
                    @endif

                    {{-- Image --}}
                    @if($materi->thumbnail)
                        <div class="mt-5 pt-4 border-top text-center text-md-start">
                            <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-image me-2 text-primary"></i>Gambar Pendukung</h5>
                            <img src="{{ asset('uploads/materi/' . $materi->thumbnail) }}" class="img-fluid rounded-4 shadow-sm border w-100" alt="lampiran">
                        </div>
                    @endif

                    {{-- Video --}}
                    @if($materi->video_url)
                    <div class="mt-5 pt-4 border-top">
                        <h5 class="fw-bold mb-3 d-flex align-items-center text-dark">
                            <i class="bi bi-play-circle-fill text-danger me-2"></i> Video Tutorial
                        </h5>
                        <div class="ratio ratio-16x9 shadow-lg rounded-4 overflow-hidden bg-black">
                            @php
                                $url = $materi->video_url;
                                // Regex ini sakti, dia bisa deteksi ID video dari Shorts, Standar, maupun Shortened URL
                                preg_match('/(?:youtu\.be\/|youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=|shorts\/))([^"&?\/ ]{11})/', $url, $matches);
                                $videoId = $matches[1] ?? null;
                                $embedUrl = $videoId ? "https://www.youtube.com/embed/" . $videoId : $url;
                            @endphp
                            @if($videoId)
                                <div class="ratio ratio-16x9">
                                    <iframe src="{{ $embedUrl }}" title="YouTube video" allowfullscreen></iframe>
                                </div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-soft sticky-top rounded-4 bg-white" style="top: 90px; z-index: 10;">
                <div class="card-body p-4 text-center text-md-start">
                    <h6 class="fw-black text-uppercase tracking-widest text-muted mb-4 extra-small">Info Materi</h6>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3 d-flex align-items-center justify-content-center justify-content-md-start">
                            <div class="bg-primary-subtle text-primary rounded-3 p-2 me-3"><i class="bi bi-calendar-event"></i></div>
                            <div>
                                <small class="text-muted d-block extra-small">Dirilis pada</small>
                                <span class="fw-bold small">{{ $materi->created_at->format('d M Y') }}</span>
                            </div>
                        </li>
                    </ul>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary rounded-pill w-100 fw-bold py-2">
                        <i class="bi bi-arrow-left"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .fw-black { font-weight: 800; }
    .extra-small { font-size: 0.65rem; }
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05) !important; }
    .tracking-tight { letter-spacing: -0.025em; }
</style>
@endsection