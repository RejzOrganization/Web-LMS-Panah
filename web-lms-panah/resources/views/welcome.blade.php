@extends('layouts.app')

@section('content')
<div class="container pb-5">

    {{-- 1. HERO HEADER --}}
    <div class="rounded-5 overflow-hidden mb-5 shadow-lg position-relative hero-header-responsive" 
        style="background: url('{{ asset('uploads/heroHeader/SSP Archery Club Hero Header.png') }}') center/cover;">
        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-center px-3">
        </div>
    </div>

    {{-- 2. BERITA TERKINI --}}
    <div class="mb-5">
        <div class="d-flex justify-content-center mb-4">
            <h3 class="fw-bold text-dark border-bottom border-4 border-primary pb-2">Berita Terkini</h3>
        </div>
        <div class="row g-4">
            @forelse($beritas as $berita)
                <div class="col-12 col-md-6 col-lg-4">
                    {{-- Card sekarang memicu Modal Detail --}}
                    <div class="card h-100 border-0 shadow-soft rounded-4 overflow-hidden hover-up bg-white" 
                         style="cursor: pointer;" 
                         data-bs-toggle="modal" 
                         data-bs-target="#modalDetailBerita{{ $berita->id }}">
                        
                        @if($berita->gambar)
                            <img src="{{ asset('uploads/berita/' . $berita->gambar) }}" class="card-img-top" style="height: 220px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                                <i class="bi bi-newspaper display-4 text-muted opacity-25"></i>
                            </div>
                        @endif
                        
                        <div class="card-body p-4">
                            <h5 class="fw-bold text-dark mb-2">{{ $berita->judul }}</h5>
                            <p class="text-muted small mb-4">{{ Str::limit($berita->isi, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-size: 0.8rem;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <small class="text-primary fw-bold">{{ $berita->user->name }}</small>
                                </div>
                                <small class="text-muted" style="font-size: 0.7rem;">{{ $berita->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- MODAL DETAIL BERITA --}}
                <div class="modal fade" id="modalDetailBerita{{ $berita->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
                            <div class="position-relative">
                                @if($berita->gambar)
                                    <img src="{{ asset('uploads/berita/' . $berita->gambar) }}" class="w-100" style="height: 350px; object-fit: cover;">
                                @endif
                                <button type="button" class="btn-close position-absolute top-0 end-0 m-3 bg-white p-2 rounded-circle shadow-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4 p-md-5">
                                <div class="mb-4">
                                    <h2 class="fw-bold text-dark mb-2">{{ $berita->judul }}</h2>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-bold" style="font-size: 0.7rem;">
                                            <i class="bi bi-person me-1"></i> Oleh: {{ $berita->user->name }}
                                        </span>
                                        <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i> {{ $berita->created_at->translatedFormat('d F Y') }}</span>
                                    </div>
                                </div>
                                
                                <div class="text-secondary lh-lg mb-5" style="text-align: justify; white-space: pre-line;">
                                    {{ $berita->isi }}
                                </div>

                                @if($berita->link)
                                <div class="bg-light p-4 rounded-4 border border-dashed text-center">
                                    <h6 class="fw-bold mb-3 text-dark">Informasi Lebih Lanjut:</h6>
                                    <a href="{{ $berita->link }}" target="_blank" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm py-3 transition-all">
                                        <i class="bi bi-box-arrow-up-right me-2"></i> Kunjungi Tautan Berita
                                    </a>
                                    <small class="text-muted d-block mt-3">Tautan mengarah ke: {{ parse_url($berita->link, PHP_URL_HOST) }}</small>
                                </div>
                                @endif
                            </div>
                            <div class="modal-footer border-0 p-4 pt-0">
                                <button type="button" class="btn btn-outline-dark rounded-pill px-4 fw-bold w-100" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5 card border-0 shadow-soft rounded-4">
                    <i class="bi bi-chat-dots fs-1 opacity-25"></i>
                    <p class="mt-2">Belum ada berita yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>

        {{-- TOMBOL LIHAT LAINNYA (CODE YANG SAYA TAMBAHKAN) --}}
        @if($beritas->count() >= 9)
            <div class="text-center mt-5">
                <a href="{{ route('semua.berita') }}" class="btn btn-outline-primary rounded-pill px-5 py-3 fw-bold shadow-sm transition-all hover-scale">
                    Lihat Berita Lainnya <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        @endif
    </div>

    {{-- 3. CTA SECTION --}}
    @guest
    <div class="text-center mb-5 py-5 rounded-5 shadow-soft position-relative overflow-hidden bg-white">
        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-5" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
        <div class="position-relative px-3">
            <h3 class="fw-bold mb-3">Siap Menjadi Pemanah Profesional?</h3>
            <p class="text-muted mb-4 mx-auto" style="max-width: 500px;">Bergabunglah dengan ratusan atlet lainnya dan mulai pantau perkembangan teknikmu secara digital.</p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5 fw-bold rounded-pill shadow">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg px-5 fw-bold rounded-pill">Daftar Akun</a>
            </div>
        </div>
    </div>
    @endguest

    {{-- 4. FOUNDER PROFILE --}}
    <div class="row align-items-center mb-5 py-5 border-top border-bottom g-5">
        <div class="col-12 col-md-4 text-center">
            <div class="position-relative d-inline-block">
                <img src="{{ asset('uploads/founders/Pak Heri.jpeg') }}" class="rounded-circle shadow-lg border border-5 border-white founder-img-responsive" alt="Founder">
                <div class="position-absolute top-50 start-50 translate-middle w-100 h-100 rounded-circle border border-primary border-2 opacity-25 scale-up"></div>
            </div>
        </div>
        <div class="col-12 col-md-8 text-center text-md-start">
            <i class="bi bi-quote fs-1 text-primary opacity-25"></i>
            <h3 class="fw-bold mb-3 mt-n2">Profile Founder</h3>
            <p class="text-dark fs-5 italic lh-base" style="font-style: italic;">"Panahan bukan sekadar olahraga, tapi tentang fokus dan disiplin diri. Kami membangun LMS ini untuk membantu atlet Indonesia mencapai potensi maksimalnya melalui pendekatan data dan teknologi."</p>
            <div class="mt-4">
                <h5 class="fw-bold text-primary mb-0">- Mamat Heryanto -</h5>
                <small class="text-muted fw-bold text-uppercase tracking-widest" style="font-size: 0.7rem;">Head Coach</small>
            </div>
        </div>
    </div>

    {{-- 5. FOOTER CONTACT --}}
    <div class="bg-dark text-white rounded-5 p-4 p-md-5 shadow-lg">
        <div class="row g-4 text-center text-md-start">
            <div class="col-12 col-md-4">
                <h4 class="fw-black text-primary mb-3">SSP Archery Club</h4>
                <p class="small opacity-50">Platform manajemen latihan panahan terpadu untuk efisiensi dan progresivitas atlet.</p>
            </div>
            <div class="col-12 col-md-4">
                <h6 class="fw-bold text-uppercase opacity-50 mb-3" style="font-size: 0.7rem; letter-spacing: 2px;">Hubungi Kami</h6>
                <div class="d-flex flex-column gap-2 mb-3">
                    <a href="https://wa.me/6281809633375" target="_blank" class="text-white text-decoration-none small opacity-75 hover-active transition-all">
                        <i class="bi bi-whatsapp me-2 text-success"></i> +62 818-0963-3375
                    </a>
                    <a href="mailto:ssparcheryclub.id@gmail.com" class="text-white text-decoration-none small opacity-75 hover-active transition-all">
                        <i class="bi bi-envelope me-2 text-danger"></i> ssparcheryclub.id@gmail.com
                    </a>
                </div>
                <div class="d-flex justify-content-center justify-content-md-start gap-3">
                    <a href="https://youtube.com/@official.ssparcheryclub" target="_blank" class="text-white opacity-50 hover-scale transition-all">
                        <i class="bi bi-youtube fs-5"></i>
                    </a>
                    <a href="#" class="text-white opacity-50 hover-scale transition-all">
                        <i class="bi bi-facebook fs-5"></i>
                    </a>
                    <a href="https://instagram.com/official.ssparcheryclub" target="_blank" class="text-white opacity-50 hover-scale transition-all">
                        <i class="bi bi-instagram fs-5"></i>
                    </a>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <h6 class="fw-bold text-uppercase opacity-50 mb-3" style="font-size: 0.7rem; letter-spacing: 2px;">Lokasi Sekretariat</h6>
                <p class="mb-0 small opacity-75">
                    <i class="bi bi-geo-alt-fill me-2 text-primary"></i> 
                    SSP SALT RIVER | Jl. Ciuyah No.50 Desa Padaasih Kecamatan Cisarua Kabupaten Bandung Barat Indonesia
                </p>
            </div>
        </div>
        <div class="text-center mt-5 pt-4 border-top border-secondary opacity-25">
            <small>&copy; 2026 SSP Archery Club. All rights reserved.</small>
        </div>
    </div>

</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .fw-black { font-weight: 800; }
    .tracking-tight { letter-spacing: -0.025em; }
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; border: 1px solid rgba(0, 0, 0, 0.03) !important; }
    
    .transition-all { transition: all 0.3s ease; }
    .hover-up { transition: transform 0.3s ease; }
    .hover-up:hover { transform: translateY(-10px); }
    .scale-up { animation: pulse 2s infinite; }
    @keyframes pulse { 0% { transform: translate(-50%, -50%) scale(1); opacity: 0.25; } 100% { transform: translate(-50%, -50%) scale(1.3); opacity: 0; } }

    .hover-active:hover { opacity: 1 !important; color: #0d6efd !important; transform: translateX(5px); display: inline-block; }
    .hover-scale:hover { opacity: 1 !important; transform: scale(1.2); display: inline-block; }

    .hero-header-responsive { height: 400px; }
    .founder-img-responsive { width: 220px; height: 220px; object-fit: cover; }
    .border-dashed { border-style: dashed !important; border-width: 2px !important; border-color: #dee2e6 !important; }

    @media (max-width: 768px) {
        .hero-header-responsive { height: 250px; border-radius: 20px !important; }
        .founder-img-responsive { width: 160px; height: 160px; }
    }
</style>
@endsection