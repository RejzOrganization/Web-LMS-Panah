@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    {{-- Header Page (Standard Konsisten) --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end mb-4 mb-md-5 gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-1 tracking-tight">
                <i class="bi bi-person-gear text-primary me-2"></i>Pengaturan Akun
            </h2>
            <p class="text-muted small mb-0">Kelola informasi profil dan keamanan akun Anda.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-dark rounded-pill px-4 fw-bold btn-sm shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-soft rounded-4 overflow-hidden bg-white">
                <div class="card-body p-4 p-md-5">
                    @if(session('success')) 
                        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        </div> 
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(Auth::user()->role === 'super_admin')
                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                        @endif

                        {{-- Section Foto Profil --}}
                        <div class="text-center mb-5">
                            <div class="position-relative d-inline-block">
                                @if($user->avatar)
                                    <img src="{{ asset('uploads/avatars/'.$user->avatar) }}?v={{ time() }}" class="rounded-circle shadow-sm border border-4 border-white" style="width: 140px; height: 140px; object-fit: cover;">
                                @else
                                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto border border-4 border-white shadow-sm" style="width: 140px; height: 140px;">
                                        <i class="bi bi-person-fill" style="font-size: 4rem;"></i>
                                    </div>
                                @endif
                                <label class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle shadow p-2" style="cursor: pointer; width: 40px; height: 40px;">
                                    <i class="bi bi-camera-fill"></i>
                                    <input type="file" name="avatar" hidden accept="image/*">
                                </label>
                            </div>
                            <h4 class="fw-bold mt-3 mb-1">{{ $user->name }}</h4>
                            <span class="badge bg-dark rounded-pill px-3 py-2 text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">{{ $user->role }}</span>
                        </div>

                        <div class="row g-3 g-md-4">
                            {{-- Info Dasar --}}
                            <div class="col-12 col-md-6">
                                <label class="fw-bold small text-muted text-uppercase mb-2">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control premium-input" value="{{ $user->name }}" required>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="fw-bold small text-muted text-uppercase mb-2">Email</label>
                                <input type="email" name="email" class="form-control premium-input bg-light" value="{{ $user->email }}" 
                                    {{ Auth::user()->role !== 'super_admin' ? 'readonly' : '' }} required>
                                @if(Auth::user()->role !== 'super_admin') <small class="text-muted extra-small mt-1 d-block">* Hubungi Admin untuk perubahan email.</small> @endif
                            </div>

                            {{-- Password Section --}}
                            <div class="col-12">
                                <label class="fw-bold small text-muted text-uppercase mb-2">Password Baru (Kosongkan jika tidak ganti)</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="passInput" class="form-control premium-input border-end-0" placeholder="••••••••">
                                    <button class="btn btn-outline-light border text-muted px-3" type="button" onclick="togglePass('passInput', 'iconPass')" style="border-top-right-radius: 12px; border-bottom-right-radius: 12px;">
                                        <i class="bi bi-eye-slash" id="iconPass"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Field Khusus Atlet --}}
                            @if($user->role == 'atlet')
                                <div class="col-12"><hr class="my-2 opacity-50"></div>
                                <div class="col-12 col-md-6">
                                    <label class="fw-bold small text-muted text-uppercase mb-2">NISN</label>
                                    <input type="text" name="nisn" class="form-control premium-input {{ Auth::user()->role !== 'super_admin' ? 'bg-light' : '' }}" value="{{ $user->nisn }}" 
                                        {{ Auth::user()->role !== 'super_admin' ? 'readonly' : '' }}>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="fw-bold small text-muted text-uppercase mb-2">Tingkatan</label>
                                    @if(Auth::user()->role === 'super_admin')
                                        <select name="level" class="form-select premium-input">
                                            <option value="Pemula" {{ $user->level == 'Pemula' ? 'selected' : '' }}>Pemula</option>
                                            <option value="Menengah" {{ $user->level == 'Menengah' ? 'selected' : '' }}>Menengah</option>
                                            <option value="Mahir" {{ $user->level == 'Mahir' ? 'selected' : '' }}>Mahir</option>
                                        </select>
                                    @else
                                        <input type="text" class="form-control premium-input bg-light" value="{{ $user->level }}" readonly>
                                    @endif
                                </div>

                                {{-- Berkas Atlet --}}
                                <div class="col-12 col-md-4">
                                    <label class="fw-bold small text-muted text-uppercase mb-2">Berkas Pendaftaran</label>
                                    <input type="file" name="document" class="form-control mb-2" accept="application/pdf">
                                    @if($user->document_path) <a href="{{ asset($user->document_path) }}" target="_blank" class="small text-danger fw-bold text-decoration-none"><i class="bi bi-file-pdf"></i> Lihat PDF</a> @endif
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="fw-bold small text-muted text-uppercase mb-2">Riwayat Cedera</label>
                                    <input type="file" name="file_cedera" class="form-control mb-2" accept="application/pdf">
                                    @if($user->file_cedera) <a href="{{ asset($user->file_cedera) }}" target="_blank" class="small text-danger fw-bold text-decoration-none"><i class="bi bi-file-pdf"></i> Lihat PDF</a> @endif
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="fw-bold small text-muted text-uppercase mb-2">Sertifikat Prestasi</label>
                                    <input type="file" name="file_prestasi" class="form-control mb-2" accept="application/pdf">
                                    @if($user->file_prestasi) <a href="{{ asset($user->file_prestasi) }}" target="_blank" class="small text-danger fw-bold text-decoration-none"><i class="bi bi-file-pdf"></i> Lihat PDF</a> @endif
                                </div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-3 mt-5 shadow rounded-pill">Simpan Perubahan Profil</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .fw-black { font-weight: 800; }
    .tracking-tight { letter-spacing: -0.025em; }
    .extra-small { font-size: 0.7rem; }
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; border: 1px solid rgba(0, 0, 0, 0.03) !important; }
    .premium-input { border: 1px solid #e2e8f0; padding: 0.75rem 1rem; border-radius: 12px; transition: all 0.2s; }
    .premium-input:focus { border-color: #0d6efd; box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.05); }
    .bg-primary-subtle { background-color: #eef4ff !important; color: #0d6efd !important; }
</style>

<script>
    function togglePass(id, iconId) {
        const input = document.getElementById(id);
        const icon = document.getElementById(iconId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace("bi-eye-slash", "bi-eye");
        } else {
            input.type = "password";
            icon.classList.replace("bi-eye", "bi-eye-slash");
        }
    }
</script>
@endsection