@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-primary">Dashboard Pelatih</h2>
            <p class="text-muted">Kelola materi pembelajaran untuk atlet-atletmu.</p>
        </div>
        <button class="btn btn-primary fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahMateri">
            <i class="bi bi-plus-lg me-1"></i> Tambah Materi Baru
        </button>
    </div>

    {{-- Grid Materi --}}
    <div class="row">
        @if($materiSaya->isEmpty())
            <div class="col-12 text-center py-5">
                <img src="https://illustrations.popsy.co/blue/online-registration.svg" alt="empty" style="width: 200px;" class="mb-3">
                <h5>Belum ada materi yang kamu buat.</h5>
                <p class="text-muted">Mulai dengan menekan tombol "Tambah Materi Baru".</p>
            </div>
        @else
            @foreach($materiSaya as $m)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden">
                    {{-- Cover dihapus sesuai permintaan --}}
                    
                    <div class="card-body">
                        {{-- Label Level & Minggu --}}
                        <div class="d-flex justify-content-between mb-3">
                            <span class="badge bg-info text-dark px-3 rounded-pill">{{ $m->level_target }}</span>
                            <span class="text-muted small fw-bold">Minggu ke-{{ $m->minggu_ke }}</span>
                        </div>

                        {{-- Judul & Deskripsi --}}
                        <h5 class="card-title fw-bold mb-2 text-dark">{{ $m->judul }}</h5>
                        <p class="card-text text-muted small mb-3">
                            {{ Str::limit($m->deskripsi, 100) }}
                        </p>

                        {{-- Tombol Lihat Detail --}}
                        <a href="{{ route('materi.show', $m->id) }}" class="btn btn-sm btn-light w-100 border text-primary fw-bold mb-2 shadow-sm">
                            <i class="bi bi-eye me-1"></i> Lihat Detail Materi
                        </a>
                    </div>

                    {{-- Footer Action --}}
                    <div class="card-footer bg-white border-0 pb-3 d-flex justify-content-between">
                        {{-- Tombol Edit Mengarah ke Halaman Edit --}}
                        <a href="{{ route('materi.edit', $m->id) }}" class="btn btn-sm btn-outline-warning px-3 rounded-2 fw-bold">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        
                        {{-- Form Hapus dengan SweetAlert2 --}}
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

{{-- Modal Tambah Materi --}}
<div class="modal fade" id="modalTambahMateri" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">Buat Materi Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('materi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Materi</label>
                        <input type="text" name="judul" class="form-control" placeholder="Masukkan judul materi" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Target Level Atlet</label>
                            <select name="level_target" class="form-select">
                                <option value="Pemula">Pemula</option>
                                <option value="Menengah">Menengah</option>
                                <option value="Mahir">Mahir</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Minggu Ke</label>
                            <input type="number" name="minggu_ke" class="form-control" placeholder="1-6" min="1" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Isi Materi / Penjelasan</label>
                        <textarea name="deskripsi" class="form-control" rows="6" placeholder="Tulis penjelasan materi di sini..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Link Video (YouTube)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-danger"><i class="bi bi-youtube"></i></span>
                            <input type="url" name="video_url" class="form-control" placeholder="https://youtube.com/watch?v=...">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-bold">Lampiran Foto Pendukung (Opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted italic">Gunakan ini untuk melampirkan foto diagram/penjelasan di dalam materi.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan Materi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-hapus').forEach(button => {
        button.addEventListener('click', function(e) {
            const form = this.closest('form');
            Swal.fire({
                title: 'Apakah anda yakin?',
                text: "Data materi ini akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) { form.submit(); }
            });
        });
    });

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000
        });
    @endif
</script>
@endsection