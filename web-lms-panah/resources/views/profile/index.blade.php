@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-primary"><i class="bi bi-person-gear me-2"></i>Pengaturan Akun</h5>
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light border small">Kembali</a>
                </div>
                <div class="card-body p-4">
                    @if(session('success')) <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div> @endif

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(Auth::user()->role === 'super_admin')
                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                        @endif

                        {{-- Section Foto --}}
                        <div class="text-center mb-5">
                            <div class="position-relative d-inline-block">
                                @if($user->avatar)
                                    <img src="{{ asset('uploads/avatars/'.$user->avatar) }}?v={{ time() }}" class="rounded-circle shadow" style="width: 120px; height: 120px; object-fit: cover;">
                                @else
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;"><i class="bi bi-person-fill" style="font-size: 3rem;"></i></div>
                                @endif
                                <label class="position-absolute bottom-0 end-0 bg-white rounded-circle shadow-sm p-2" style="cursor: pointer;">
                                    <i class="bi bi-camera-fill text-primary"></i><input type="file" name="avatar" hidden accept="image/*">
                                </label>
                            </div>
                            <h4 class="fw-bold mt-2 mb-0">{{ $user->name }}</h4>
                        </div>

                        <div class="row">
                            {{-- Nama Lengkap (Semua Bisa Edit) --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                            </div>

                            {{-- Email (Hanya SuperAdmin) --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ $user->email }}" 
                                    {{ Auth::user()->role !== 'super_admin' ? 'readonly' : '' }} required>
                                @if(Auth::user()->role !== 'super_admin') <small class="text-muted">Hubungi Admin untuk ganti email.</small> @endif
                            </div>

                            {{-- Password (Semua Bisa Edit + Tombol Mata) --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold small">Password Baru (Kosongkan jika tidak ganti)</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="passInput" class="form-control" placeholder="••••••••">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass('passInput', 'iconPass')">
                                        <i class="bi bi-eye-slash" id="iconPass"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Field Khusus Atlet --}}
                            @if($user->role == 'atlet')
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small">NISN</label>
                                    <input type="text" name="nisn" class="form-control" value="{{ $user->nisn }}" 
                                        {{ Auth::user()->role !== 'super_admin' ? 'readonly' : '' }}>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small">Tingkatan</label>
                                    @if(Auth::user()->role === 'super_admin')
                                        <select name="level" class="form-select">
                                            <option value="Pemula" {{ $user->level == 'Pemula' ? 'selected' : '' }}>Pemula</option>
                                            <option value="Menengah" {{ $user->level == 'Menengah' ? 'selected' : '' }}>Menengah</option>
                                            <option value="Mahir" {{ $user->level == 'Mahir' ? 'selected' : '' }}>Mahir</option>
                                        </select>
                                    @else
                                        <input type="text" class="form-control" value="{{ $user->level }}" readonly>
                                    @endif
                                </div>

                                <div class="col-12"><hr class="my-3"></div>

                                {{-- Berkas (Hanya Atlet yang bisa edit berkasnya sendiri atau SuperAdmin) --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold">Berkas Pendaftaran</label>
                                    <input type="file" name="document" class="form-control mb-1" accept="application/pdf">
                                    @if($user->document_path) <a href="{{ asset($user->document_path) }}" target="_blank" class="small text-danger text-decoration-none"><i class="bi bi-file-pdf"></i> Lihat File</a> @endif
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold">Riwayat Cedera</label>
                                    <input type="file" name="file_cedera" class="form-control mb-1" accept="application/pdf">
                                    @if($user->file_cedera) <a href="{{ asset($user->file_cedera) }}" target="_blank" class="small text-danger text-decoration-none"><i class="bi bi-file-pdf"></i> Lihat File</a> @endif
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold">Sertifikat Prestasi</label>
                                    <input type="file" name="file_prestasi" class="form-control mb-1" accept="application/pdf">
                                    @if($user->file_prestasi) <a href="{{ asset($user->file_prestasi) }}" target="_blank" class="small text-danger text-decoration-none"><i class="bi bi-file-pdf"></i> Lihat File</a> @endif
                                </div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mt-3 shadow-sm">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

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