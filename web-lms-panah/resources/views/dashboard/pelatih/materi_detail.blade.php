    @extends('layouts.app')

    @section('content')
    <div class="container py-4">
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $materi->judul }}</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 mb-4 rounded-3">
                    <div class="card-body p-4 p-md-5">
                        {{-- Meta Data --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="badge bg-primary px-3 rounded-pill">Minggu ke-{{ $materi->minggu_ke }}</span>
                            <div class="text-muted small">
                                <i class="bi bi-person-circle me-1"></i> {{ $materi->pelatih->name }}
                            </div>
                        </div>
                        
                        <h1 class="fw-bold mb-4 text-dark">{{ $materi->judul }}</h1>
                        
                        {{-- Deskripsi Materi --}}
                        <div class="materi-content text-secondary lh-lg fs-5 mb-5">
                            {!! nl2br(e($materi->deskripsi)) !!}
                        </div>

                        {{-- LAMPIRAN FOTO PENDUKUNG (Direct Link) --}}
                        @if($materi->gambar)
                            <div class="mt-4 p-3 bg-light rounded border border-dashed text-center">
                                <h6 class="fw-bold mb-3 text-start text-dark">
                                    <i class="bi bi-image me-2 text-primary"></i>Lampiran Foto Pendukung:
                                </h6>
                                
                                {{-- Kita langsung panggil URL-nya. Jika file ada di public/uploads/materi, ini PASTI muncul --}}
                                <img src="{{ asset('uploads/materi/' . $materi->gambar) }}" 
                                    class="img-fluid rounded shadow-sm border" 
                                    alt="lampiran materi" 
                                    style="max-height: 600px; width: auto;"
                                    onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=File+Tidak+Terbaca+di+Folder+Public';">
                                
                                <div class="mt-2 small text-muted">
                                    <i class="bi bi-info-circle me-1"></i> Nama file: {{ $materi->gambar }}
                                </div>
                            </div>
                        @endif

                        {{-- Video Pembelajaran --}}
                        @if($materi->video_url)
                        <div class="mt-5 pt-4 border-top">
                            <h5 class="fw-bold mb-3 d-flex align-items-center text-dark">
                                <i class="bi bi-play-circle-fill text-danger me-2"></i> Video Pembelajaran
                            </h5>
                            <div class="ratio ratio-16x9 shadow rounded overflow-hidden bg-black">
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
                                    <iframe src="https://www.youtube.com/embed/{{ $videoId }}" 
                                            title="YouTube video player" 
                                            frameborder="0" 
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                            allowfullscreen></iframe>
                                @else
                                    <div class="text-white d-flex align-items-center justify-content-center h-100">
                                        <span class="small">ID Video YouTube tidak dikenali</span>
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
                <div class="card shadow-sm border-0 sticky-top" style="top: 25px; border-radius: 15px;">
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold mb-4 border-bottom pb-2 text-dark">Informasi Pembelajaran</h5>
                        
                        <div class="mb-3 text-start bg-light p-3 rounded shadow-sm">
                            <div class="mb-2">
                                <small class="text-muted d-block text-uppercase" style="font-size: 0.7rem;">Target Siswa</small>
                                <span class="fw-bold"><i class="bi bi-layers me-2 text-primary"></i>Level {{ $materi->level_target }}</span>
                            </div>
                            <div class="mb-0">
                                <small class="text-muted d-block text-uppercase" style="font-size: 0.7rem;">Tanggal Rilis</small>
                                <span class="fw-bold"><i class="bi bi-calendar-check me-2 text-primary"></i>{{ $materi->created_at->format('d M Y') }}</span>
                            </div>
                        </div>

                        <hr class="my-4">
                        
                        <a href="{{ route('dashboard') }}" class="btn btn-primary w-100 py-2 fw-bold shadow-sm mb-2">
                            <i class="bi bi-arrow-left-circle me-2"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .materi-content { text-align: justify; }
        .border-dashed { border-style: dashed !important; border-width: 2px !important; border-color: #dee2e6 !important; }
    </style>
    @endsection