@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- HEADER KONSISTEN --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5">
        <div>
            <h2 class="fw-bold text-primary mb-0">Manajemen Tugas</h2>
            <p class="text-muted">Kelola tugas untuk atlet</p>
        </div>
        <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm mt-3 mt-md-0" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i> Tambah Tugas
        </button>
    </div>

    @if(session('success'))
        <script>
            Swal.fire({ icon: 'success', title: 'Berhasil', text: '{{ session('success') }}', timer: 2000, showConfirmButton: false, customClass: { popup: 'rounded-4' } });
        </script>
    @endif

    {{-- SEARCH BAR MODERN --}}
    <div class="mb-4">
        <form method="GET" action="{{ route('tugas.pelatih') }}">
            <div class="input-group shadow-sm rounded-pill bg-white overflow-hidden border">
                <span class="input-group-text bg-white border-0 ps-3">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" name="search" class="form-control border-0 ps-2 py-2" placeholder="Cari judul tugas..." value="{{ $search ?? '' }}" style="box-shadow: none;">
                <button class="btn btn-primary px-4 fw-bold">Cari</button>
            </div>
        </form>
    </div>

    {{-- LIST TUGAS --}}
    <div class="row">
        @forelse($tugas as $t)
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-soft rounded-4 overflow-hidden bg-white task-card">
                <div class="card-body p-0">
                    <div class="row g-0">
                        {{-- Strip Minggu --}}
                        <div class="col-auto bg-primary d-flex align-items-center justify-content-center text-white fw-bold px-3" style="min-width: 60px;">
                            <div class="text-center">
                                <small class="d-block text-uppercase extra-small opacity-75">MG</small>
                                <span class="fs-4">{{ $t->minggu ?? '-' }}</span>
                            </div>
                        </div>

                        <div class="col p-4">
                            <div class="row align-items-center">
                                {{-- Detail Info --}}
                                <div class="col-md-6 border-end-md">
                                    <h5 class="fw-bold text-dark mb-1">{{ $t->judul }}</h5>
                                    <p class="text-muted small mb-3">{{ Str::limit($t->deskripsi, 150) }}</p>
                                    
                                    <div class="d-flex gap-3">
                                        <span class="small text-danger fw-bold">
                                            <i class="bi bi-calendar-x me-1"></i>Deadline: {{ \Carbon\Carbon::parse($t->deadline)->translatedFormat('d M Y') }}
                                        </span>
                                        @if($t->file)
                                            <a href="{{ asset('uploads/tugas/'.$t->file) }}" target="_blank" class="small text-primary fw-bold text-decoration-none">
                                                <i class="bi bi-paperclip"></i> Lampiran
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                {{-- Statistik Pengumpulan --}}
                                <div class="col-md-3 mt-3 mt-md-0 px-md-4 text-center text-md-start border-end-md">
                                    <small class="text-uppercase fw-bold text-muted extra-small d-block mb-1">Pengumpulan</small>
                                    <h4 class="fw-black text-dark mb-0">{{ $t->pengumpulan->count() }} <span class="small fw-normal text-muted">Atlet</span></h4>
                                </div>

                                {{-- Aksi Utama --}}
                                <div class="col-md-3 mt-3 mt-md-0 text-center text-md-end ps-md-4">
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-warning rounded-pill btn-sm fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#edit{{ $t->id }}">
                                            <i class="bi bi-pencil-square me-1"></i> Edit Tugas
                                        </button>
                                        <form action="{{ route('tugas.delete', $t->id) }}" method="POST" class="form-delete">
                                            @csrf @method('DELETE')
                                            <button type="button" class="btn btn-outline-danger rounded-pill btn-sm fw-bold w-100 btn-delete">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- SECTION PENGUMPULAN ATLET (ACCORDION STYLE) --}}
                            <div class="mt-4 pt-3 border-top">
                                <button class="btn btn-link text-decoration-none p-0 fw-bold small" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAtlet{{ $t->id }}">
                                    <i class="bi bi-people-fill me-1"></i> Lihat Jawaban Atlet <i class="bi bi-chevron-down ms-1"></i>
                                </button>

                                <div class="collapse mt-3" id="collapseAtlet{{ $t->id }}">
                                    <div class="row g-3">
                                        @forelse($t->pengumpulan as $p)
                                        <div class="col-md-6">
                                            <div class="p-3 rounded-4 border bg-light position-relative">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <span class="fw-bold text-dark small">ID Atlet: {{ $p->user_id }}</span>
                                                    @if($p->nilai)
                                                        <span class="badge bg-success rounded-pill px-2">Skor: {{ $p->nilai }}</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark rounded-pill px-2">Belum Dinilai</span>
                                                    @endif
                                                </div>
                                                <p class="extra-small text-muted mb-2 text-truncate-2">{{ $p->jawaban_text }}</p>
                                                
                                                <div class="d-flex justify-content-between align-items-center">
                                                    @if($p->file)
                                                        <a href="{{ asset('uploads/jawaban/'.$p->file) }}" target="_blank" class="extra-small fw-bold text-decoration-none text-primary">
                                                            <i class="bi bi-file-earmark-arrow-down"></i> File Jawaban
                                                        </a>
                                                    @else
                                                        <span></span>
                                                    @endif
                                                    <button class="btn btn-dark btn-xs rounded-pill px-3 fw-bold" style="font-size: 0.65rem;" data-bs-toggle="modal" data-bs-target="#nilai{{ $p->id }}">
                                                        Beri Nilai
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        @empty
                                        <div class="col-12 text-center py-3">
                                            <p class="text-muted extra-small mb-0">Belum ada atlet yang mengumpulkan.</p>
                                        </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MODAL EDIT --}}
            <div class="modal fade" id="edit{{ $t->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow rounded-5 overflow-hidden">
                        <form method="POST" action="{{ route('tugas.update', $t->id) }}" enctype="multipart/form-data">
                            @csrf @method('PUT')
                            <div class="modal-header bg-warning border-0 p-4">
                                <h5 class="fw-bold text-white mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Instruksi Tugas</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="extra-small fw-bold text-muted mb-1">JUDUL TUGAS</label>
                                    <input type="text" name="judul" class="form-control premium-input" value="{{ $t->judul }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="extra-small fw-bold text-muted mb-1">DESKRIPSI / INSTRUKSI</label>
                                    <textarea name="deskripsi" class="form-control premium-input" rows="4" required>{{ $t->deskripsi }}</textarea>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="extra-small fw-bold text-muted mb-1">DEADLINE</label>
                                        <input type="date" name="deadline" class="form-control premium-input" value="{{ $t->deadline }}" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="extra-small fw-bold text-muted mb-1">MINGGU KE-</label>
                                        <input type="number" name="minggu" class="form-control premium-input" value="{{ $t->minggu }}" required>
                                    </div>
                                </div>
                                <div class="mb-0">
                                    <label class="extra-small fw-bold text-muted mb-1">GANTI FILE LAMPIRAN (OPSIONAL)</label>
                                    <input type="file" name="file" class="form-control premium-input">
                                </div>
                            </div>
                            <div class="modal-footer border-0 p-4 pt-0">
                                <button class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- MODAL BERI NILAI --}}
            @foreach($t->pengumpulan as $p)
            <div class="modal fade" id="nilai{{ $p->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow rounded-5">
                        <form method="POST" action="{{ route('tugas.nilai', $p->id) }}">
                            @csrf
                            <div class="modal-body p-4">
                                <h6 class="fw-bold mb-3 text-center">Penilaian Atlet</h6>
                                <div class="mb-3">
                                    <label class="extra-small fw-bold text-muted mb-1 text-uppercase">Input Nilai (0-100)</label>
                                    <input type="number" name="nilai" class="form-control premium-input text-center fs-4 fw-black text-primary" placeholder="85" value="{{ $p->nilai }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="extra-small fw-bold text-muted mb-1 text-uppercase">Feedback / Komentar</label>
                                    <textarea name="komentar" class="form-control premium-input" rows="3" placeholder="Contoh: Teknik tarikan sudah bagus...">{{ $p->komentar }}</textarea>
                                </div>
                                <button class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">Simpan Nilai</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-journal-x display-1 text-muted opacity-25"></i>
                <h5 class="fw-bold text-secondary mt-3">Belum Ada Tugas Dibuat</h5>
            </div>
        @endforelse
    </div>
</div>

{{-- MODAL TAMBAH TUGAS --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-5 overflow-hidden">
            <form method="POST" action="{{ route('tugas.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-primary border-0 p-4">
                    <h5 class="fw-bold text-white mb-0"><i class="bi bi-plus-circle me-2"></i>Rilis Tugas Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="extra-small fw-bold text-muted mb-1">JUDUL TUGAS</label>
                        <input type="text" name="judul" class="form-control premium-input" placeholder="Masukkan judul..." required>
                    </div>
                    <div class="mb-3">
                        <label class="extra-small fw-bold text-muted mb-1">DESKRIPSI / INSTRUKSI</label>
                        <textarea name="deskripsi" class="form-control premium-input" rows="4" placeholder="Jelaskan detail tugas di sini..." required></textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="extra-small fw-bold text-muted mb-1">DEADLINE</label>
                            <input type="date" name="deadline" class="form-control premium-input" required>
                        </div>
                        <div class="col-6">
                            <label class="extra-small fw-bold text-muted mb-1">MINGGU KE-</label>
                            <input type="number" name="minggu" class="form-control premium-input" placeholder="1" required>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="extra-small fw-bold text-muted mb-1">UPLOAD LAMPIRAN (OPSIONAL)</label>
                        <input type="file" name="file" class="form-control premium-input">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">Terbitkan Tugas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8fafc; }
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; }
    .task-card { transition: all 0.3s ease; border: 1px solid rgba(0,0,0,0.03) !important; }
    .task-card:hover { transform: translateX(8px); border-color: rgba(13, 110, 253, 0.1) !important; }
    
    .premium-input { border: 1px solid #eef0f2; background-color: #fcfdfe; padding: 0.75rem 1rem; border-radius: 12px; font-size: 0.9rem; }
    .premium-input:focus { background-color: #fff; border-color: #0d6efd; box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.05); }

    .extra-small { font-size: 0.65rem; letter-spacing: 1px; }
    .fw-black { font-weight: 800; }
    .text-truncate-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    @media (min-width: 768px) { .border-end-md { border-right: 1px solid #f1f3f5; } }
</style>

<script>
document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', function() {
        let form = this.closest('form');
        Swal.fire({
            title: 'Hapus Tugas?',
            text: "Seluruh data pengumpulan atlet juga akan hilang!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-4' }
        }).then((result) => { if (result.isConfirmed) form.submit(); });
    });
});
</script>
@endsection