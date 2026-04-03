@extends('layouts.app')

@section('content')
<div class="container pb-5">
    
    {{-- 1. TOP HEADER (Gambar) --}}
    <div class="rounded-4 overflow-hidden mb-5 shadow-sm" style="height: 300px; background: url('https://source.unsplash.com/1200x400/?archery') center/cover;">
        <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.4);">
            <h1 class="text-white fw-bold display-4">LMS PANAHAN</h1>
        </div>
    </div>

    {{-- 2. BERITA (Informasi) --}}
    <h3 class="fw-bold mb-4 text-center">Berita Terkini</h3>
    <div class="row mb-5">
        @forelse($beritas as $berita)
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    @if($berita->gambar)
                        <img src="{{ asset('uploads/berita/' . $berita->gambar) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-newspaper display-4 text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="fw-bold">{{ $berita->judul }}</h5>
                        <p class="text-muted small">{{ Str::limit($berita->isi, 100) }}</p>
                        <hr>
                        <small class="text-primary fw-bold">Oleh: {{ $berita->user->name }}</small>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-4">Belum ada berita.</div>
        @endforelse
    </div>

    {{-- 3. TOMBOL LOGIN & DAFTAR (Hanya muncul jika belum login) --}}
    @guest
    <div class="text-center mb-5 py-5 bg-white rounded-4 shadow-sm">
        <h4 class="fw-bold mb-4">Mulai Belajar Panahan Sekarang</h4>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5 fw-bold rounded-pill shadow">Login</a>
            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg px-5 fw-bold rounded-pill">Daftar</a>
        </div>
    </div>
    @endguest

    {{-- 4. PROFILE FOUNDER --}}
    <div class="row align-items-center mb-5 py-5 border-top">
        <div class="col-md-4 text-center">
            <img src="https://ui-avatars.com/api/?name=Founder+Name&size=200" class="rounded-circle shadow" alt="Founder">
        </div>
        <div class="col-md-8">
            <h3 class="fw-bold">Profile Founder</h3>
            <p class="text-muted fs-5">"Panahan bukan sekadar olahraga, tapi tentang fokus dan disiplin diri. Kami membangun LMS ini untuk membantu atlet Indonesia mencapai potensi maksimalnya."</p>
            <h5 class="fw-bold text-primary">- Nama Founder -</h5>
        </div>
    </div>

    {{-- 5. BOTTOM HEADER (Kontak) --}}
    <div class="bg-dark text-white rounded-4 p-4 text-center">
        <div class="row">
            <div class="col-md-6 mb-3 mb-md-0">
                <h6 class="fw-bold text-uppercase opacity-50">Kontak Person</h6>
                <p class="mb-0"><i class="bi bi-whatsapp me-2 text-success"></i> +62 812-3456-7890</p>
                <p><i class="bi bi-envelope me-2 text-danger"></i> info@lmspanah.com</p>
            </div>
            <div class="col-md-6">
                <h6 class="fw-bold text-uppercase opacity-50">Alamat</h6>
                <p class="mb-0">Jl. Panahan No. 123, Semarang, Jawa Tengah</p>
            </div>
        </div>
    </div>

</div>
@endsection