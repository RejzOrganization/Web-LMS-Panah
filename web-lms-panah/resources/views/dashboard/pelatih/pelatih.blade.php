@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- Header Dashboard --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-primary">Dashboard Pelatih</h2>
            <p class="text-muted">Kelola materi pembelajaran untuk atlet-atletmu.</p>
        </div>
        <button class="btn btn-primary fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahMateri">
            <i class="bi bi-plus-lg me-1"></i> Tambah Materi Baru
        </button>
    </div>

    {{-- Penanganan Pesan Error (Bahasa Indonesia) --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li><i class="bi bi-exclamation-triangle me-2"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Penanganan Pesan Sukses --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Grid List Materi --}}
    <div class="row">
        @if($materiSaya->isEmpty())
            <div class="col-12 text-center py-5">
                <img src="https://illustrations.popsy.co/blue/online-registration.svg" alt="empty" style="width: 200px;" class="mb-3">
                <h5 class="fw-bold">Belum ada materi yang kamu buat.</h5>
                <p class="text-muted">Mulai dengan menekan tombol "Tambah Materi Baru".</p>
            </div>
        @else
            @foreach($materiSaya as $m)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="card-body">
                        {{-- Badge Info --}}
                        <div class="d-flex justify-content-between mb-3">
                            <span class="badge bg-info text-dark px-3 rounded-pill">Level {{ $m->level_target }}</span>
                            <span class="text-muted small fw-bold">Minggu ke-{{ $m->minggu_ke }}</span>
                        </div>

                        {{-- Konten Materi --}}
                        <h5 class="card-title fw-bold mb-2 text-dark">{{ $m->judul }}</h5>
                        <p class="card-text text-muted small mb-3">
                            {{ Str::limit($m->deskripsi, 100) }}
                        </p>

                        <a href="{{ route('materi.show', $m->id) }}" class="btn btn-sm btn-light w-100 border text-primary fw-bold mb-2 shadow-sm">
                            <i class="bi bi-eye me-1"></i> Lihat Detail Materi
                        </a>
                    </div>

                    {{-- Aksi (Edit & Hapus) --}}
                    <div class="card-footer bg-white border-0 pb-3 d-flex justify-content-between">
                        <a href="{{ route('materi.edit', $m->id) }}" class="btn btn-sm btn-outline-warning px-3 rounded-2 fw-bold">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        
                        <form action="{{ route('materi.destroy', $m->id) }}" method="POST" class="form-delete">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-outline-danger px-3 rounded-2 fw-bold btn-hapus">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>

{{-- MODAL TAMBAH MATERI --}}
<div class="modal fade" id="modalTambahMateri" tabindex="-1" aria-labelledby="modalTambahMateriLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title fw-bold" id="modalTambahMateriLabel">Buat Materi Pembelajaran Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('materi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    {{-- Judul --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Materi</label>
                        <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" placeholder="Masukkan judul materi" required>
                    </div>
                    
                    <div class="row">
                        {{-- Target Level --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Target Level Atlet</label>
                            <select name="level_target" class="form-select">
                                <option value="Pemula" {{ old('level_target') == 'Pemula' ? 'selected' : '' }}>Pemula</option>
                                <option value="Menengah" {{ old('level_target') == 'Menengah' ? 'selected' : '' }}>Menengah</option>
                                <option value="Mahir" {{ old('level_target') == 'Mahir' ? 'selected' : '' }}>Mahir</option>
                            </select>
                        </div>
                        {{-- Minggu Ke --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Minggu Ke</label>
                            <input type="number" name="minggu_ke" class="form-control" value="{{ old('minggu_ke') }}" placeholder="Contoh: 1" min="1" required>
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Isi Materi / Penjelasan</label>
                        <textarea name="deskripsi" class="form-control" rows="6" placeholder="Tuliskan isi materi secara detail di sini..." required>{{ old('deskripsi') }}</textarea>
                    </div>

                    {{-- Link Video --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Link Video YouTube (Opsional)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-danger"><i class="bi bi-youtube"></i></span>
                            <input type="url" name="video_url" class="form-control" value="{{ old('video_url') }}" placeholder="https://youtube.com/watch?v=...">
                        </div>
                    </div>

                    {{-- Upload Gambar --}}
                    <div class="mb-0">
                        <label class="form-label fw-bold">Lampiran Foto / Gambar Pendukung (Opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB.</small>
                    </div>
                </div>
                {{-- Footer Modal --}}
                <div class="modal-footer bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">Simpan & Terbitkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SweetAlert2 untuk Konfirmasi Hapus --}}
<script>
    document.querySelectorAll('.btn-hapus').forEach(button => {
        button.addEventListener('click', function(e) {
            const form = this.closest('form');
            Swal.fire({
                title: 'Hapus Materi?',
                text: "Data materi ini akan dihapus permanen dari sistem!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection