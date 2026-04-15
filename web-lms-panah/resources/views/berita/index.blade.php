@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    {{-- Header Halaman --}}
    <div class="text-center mb-4 mb-md-5">
        <h2 class="fw-black text-dark tracking-tight mb-2 header-title-responsive">ARSIP BERITA</h2>
        <p class="text-muted small px-3">Seluruh informasi dan perkembangan terbaru SSP Archery Club</p>
        <div class="mx-auto bg-primary rounded-pill mt-3" style="width: 60px; height: 5px;"></div>
    </div>

    <div class="row g-3 g-md-4">
        @forelse($allBeritas as $berita)
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 border-0 shadow-soft rounded-4 overflow-hidden hover-up bg-white" 
                     style="cursor: pointer;" 
                     data-bs-toggle="modal" 
                     data-bs-target="#modalDetailBerita{{ $berita->id }}">
                    
                    @if($berita->gambar)
                        <img src="{{ asset('uploads/berita/' . $berita->gambar) }}" class="card-img-top news-card-img" style="height: 180px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center news-card-img" style="height: 180px;">
                            <i class="bi bi-newspaper display-4 text-muted opacity-25"></i>
                        </div>
                    @endif
                    
                    <div class="card-body p-3 p-md-4">
                        <h6 class="fw-bold text-dark mb-2 lh-base text-truncate-2">{{ Str::limit($berita->judul, 60) }}</h6>
                        <p class="text-muted extra-small mb-3 text-truncate-3">{{ Str::limit($berita->isi, 80) }}</p>
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <small class="text-primary fw-bold text-truncate" style="max-width: 60%;">{{ $berita->user->name }}</small>
                            <small class="text-muted" style="font-size: 0.65rem;">{{ $berita->created_at->format('d M Y') }}</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MODAL DETAIL --}}
            <div class="modal fade" id="modalDetailBerita{{ $berita->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
                        <div class="position-relative">
                            @if($berita->gambar)
                                <img src="{{ asset('uploads/berita/' . $berita->gambar) }}" class="w-100 modal-news-img" style="height: 350px; object-fit: cover;">
                            @endif
                            <button type="button" class="btn-close position-absolute top-0 end-0 m-3 bg-white p-2 rounded-circle shadow-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4 p-md-5">
                            <h2 class="fw-bold text-dark mb-3 modal-news-title">{{ $berita->judul }}</h2>
                            <div class="d-flex align-items-center mb-4 gap-2">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">Oleh: {{ $berita->user->name }}</span>
                                <small class="text-muted">{{ $berita->created_at->format('d M Y') }}</small>
                            </div>
                            <div class="text-secondary lh-lg mb-5" style="text-align: justify; white-space: pre-line; font-size: 0.95rem;">{{ $berita->isi }}</div>
                            
                            @if($berita->link)
                                <div class="bg-light p-3 p-md-4 rounded-4 border border-dashed text-center">
                                    <a href="{{ $berita->link }}" target="_blank" class="btn btn-primary rounded-pill px-4 px-md-5 fw-bold py-2 py-md-3 shadow-sm w-100 w-md-auto">
                                        <i class="bi bi-box-arrow-up-right me-2"></i> Kunjungi Tautan Berita
                                    </a>
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer border-0 p-3 p-md-4 pt-0">
                            <button type="button" class="btn btn-outline-dark rounded-pill px-4 fw-bold w-100" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 card border-0 shadow-soft rounded-4 bg-white">
                <i class="bi bi-newspaper display-3 text-muted opacity-25"></i>
                <p class="text-muted mt-3">Belum ada berita lainnya.</p>
            </div>
        @endforelse
    </div>

    {{-- PAGINATION --}}
    <div class="d-flex justify-content-center mt-5 overflow-auto">
        {{ $allBeritas->links('pagination::bootstrap-5') }}
    </div>

    <div class="text-center mt-4">
        <a href="{{ url('/') }}" class="text-decoration-none fw-bold small text-primary">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .fw-black { font-weight: 800; }
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05) !important; }
    .hover-up { transition: all 0.3s ease; }
    .hover-up:hover { transform: translateY(-10px); }
    .extra-small { font-size: 0.75rem; }
    .border-dashed { border-style: dashed !important; border-width: 2px !important; border-color: #dee2e6 !important; }
    
    /* Text Truncate Helper */
    .text-truncate-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .text-truncate-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }

    /* Responsive Spacing & Scaling */
    @media (max-width: 768px) {
        .header-title-responsive { font-size: 1.5rem; }
        .news-card-img { height: 150px !important; }
        .modal-news-img { height: 200px !important; }
        .modal-news-title { font-size: 1.25rem; }
        .container { padding-left: 1.25rem; padding-right: 1.25rem; }
    }
</style>
@endsection