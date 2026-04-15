@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    {{-- Header Page --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 mb-md-5 gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-1 tracking-tight">
                <i class="bi bi-journal-bookmark-fill text-primary me-2"></i>Manajemen Tugas
            </h2>
            <p class="text-muted small mb-0">Rilis instruksi latihan dan kelola hasil pengumpulan atlet di sini.</p>
        </div>
        <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i> Rilis Tugas Baru
        </button>
    </div>

    {{-- Search Bar --}}
    <div class="mb-4">
        <form method="GET" action="{{ route('tugas.pelatih') }}">
            <div class="input-group shadow-soft rounded-pill bg-white border border-light p-1">
                <span class="input-group-text bg-transparent border-0 ps-3">
                    <i class="bi bi-search text-muted small"></i>
                </span>
                <input type="text" name="search" class="form-control border-0 ps-2 py-2" placeholder="Cari judul tugas..." value="{{ $search ?? '' }}" style="box-shadow: none; font-size: 0.9rem;">
                <button class="btn btn-primary rounded-pill px-4 fw-bold small">Cari</button>
            </div>
        </form>
    </div>

    {{-- LIST TUGAS --}}
    <div class="row">
        @forelse($tugas as $t)
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-soft rounded-4 overflow-hidden bg-white task-card">
                <div class="card-body p-0">
                    <div class="row g-0 align-items-stretch">
                        {{-- Strip Minggu --}}
                        <div class="col-12 col-md-auto bg-primary d-flex align-items-center justify-content-center text-white fw-bold px-4 py-3 py-md-0" style="min-width: 80px;">
                            <div class="text-center">
                                <small class="d-block text-uppercase extra-small opacity-75">MG</small>
                                <span class="fs-3 fw-black">{{ $t->minggu ?? '-' }}</span>
                            </div>
                        </div>

                        <div class="col p-4 p-md-5">
                            <div class="row align-items-center">
                                <div class="col-12 col-md-6 border-end-md pe-md-5 mb-3 mb-md-0">
                                    <h4 class="fw-bold text-dark mb-2 tracking-tight">{{ $t->judul }}</h4>
                                    <p class="text-muted small mb-3 lh-lg">{{ Str::limit($t->deskripsi, 180) }}</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-bold" style="font-size: 0.7rem;">
                                            <i class="bi bi-calendar-x me-1"></i>Batas: {{ \Carbon\Carbon::parse($t->deadline)->translatedFormat('d M Y') }}
                                        </span>
                                        @if($t->file)
                                            <a href="{{ asset('uploads/tugas/'.$t->file) }}" target="_blank" class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold text-decoration-none" style="font-size: 0.7rem;">
                                                <i class="bi bi-paperclip me-1"></i>Lampiran
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-6 col-md-3 border-end-md text-center text-md-start">
                                    <small class="text-uppercase fw-bold text-muted extra-small d-block mb-1 tracking-widest">Pengumpulan</small>
                                    <h3 class="fw-black text-dark mb-0">{{ $t->pengumpulan->count() }} <span class="small fw-normal text-muted fs-6">Atlet</span></h3>
                                </div>

                                <div class="col-6 col-md-3 text-center text-md-end">
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-dark rounded-pill py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#edit{{ $t->id }}">Edit</button>
                                        <form action="{{ route('tugas.delete', $t->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="button" class="btn btn-outline-danger w-100 rounded-pill py-2 fw-bold btn-delete">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- SECTION PENGUMPULAN ATLET --}}
                            <div class="mt-4 pt-3 border-top">
                                <button class="btn btn-link text-decoration-none p-0 fw-bold small text-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAtlet{{ $t->id }}">
                                    <i class="bi bi-people-fill me-1"></i> Lihat Jawaban & Beri Nilai <i class="bi bi-chevron-down ms-1"></i>
                                </button>
                                <div class="collapse mt-3" id="collapseAtlet{{ $t->id }}">
                                    <div class="row g-3">
                                        @forelse($t->pengumpulan as $p)
                                        <div class="col-12 col-md-6">
                                            <div class="p-4 rounded-4 border bg-light-subtle shadow-sm h-100">
                                                <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                                                    <div>
                                                        <h6 class="fw-bold mb-0 text-dark">Atlet ID: {{ $p->user_id }}</h6>
                                                        <small class="text-muted">{{ $p->created_at->diffForHumans() }}</small>
                                                    </div>
                                                    <span class="badge {{ $p->nilai ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-2 rounded-pill flex-shrink-0">
                                                        {{ $p->nilai ? 'Skor: '.$p->nilai : 'Menunggu' }}
                                                    </span>
                                                </div>
                                                <p class="small text-secondary mb-3 text-truncate-2">{{ $p->jawaban_text }}</p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    @if($p->file) <a href="{{ asset('uploads/jawaban/'.$p->file) }}" target="_blank" class="small fw-bold text-primary text-decoration-none">Berkas</a> @else <span></span> @endif
                                                    <button class="btn btn-primary btn-sm rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#nilai{{ $p->id }}">Beri Nilai</button>
                                                </div>
                                            </div>
                                        </div>
                                        @empty
                                            <div class="col-12 text-center py-4 bg-light rounded-4"><p class="text-muted small mb-0">Belum ada pengumpulan.</p></div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MODAL EDIT TUGAS --}}
            <div class="modal fade" id="edit{{ $t->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
                        <form method="POST" action="{{ route('tugas.update', $t->id) }}" enctype="multipart/form-data">
                            @csrf @method('PUT')
                            <div class="modal-header bg-dark text-white border-0 p-4">
                                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Tugas</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="extra-small fw-bold text-muted mb-1 text-uppercase">Judul</label>
                                    <input type="text" name="judul" class="form-control premium-input" value="{{ $t->judul }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="extra-small fw-bold text-muted mb-1 text-uppercase">Instruksi</label>
                                    <textarea name="deskripsi" class="form-control premium-input" rows="4" required>{{ $t->deskripsi }}</textarea>
                                </div>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label class="extra-small fw-bold text-muted mb-1 text-uppercase">Deadline</label>
                                        <input type="date" name="deadline" class="form-control premium-input" value="{{ $t->deadline }}" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="extra-small fw-bold text-muted mb-1 text-uppercase">Minggu Ke</label>
                                        <input type="number" name="minggu" class="form-control premium-input" value="{{ $t->minggu }}" required>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <label class="extra-small fw-bold text-muted mb-1 text-uppercase">Ganti Lampiran</label>
                                    <input type="file" name="file" class="form-control premium-input">
                                </div>
                            </div>
                            <div class="modal-footer border-0 p-4 pt-0">
                                <button class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- MODAL BERI NILAI --}}
            @foreach($t->pengumpulan as $p)
            <div class="modal fade" id="nilai{{ $p->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow rounded-5 overflow-hidden">
                        <form method="POST" action="{{ route('tugas.nilai', $p->id) }}">
                            @csrf
                            <div class="modal-body p-4 text-center">
                                <h6 class="fw-bold mb-4">Penilaian Atlet</h6>
                                <div class="mb-4">
                                    <label class="extra-small fw-bold text-muted mb-2 text-uppercase d-block">Skor (0-100)</label>
                                    <input type="number" name="nilai" class="form-control premium-input text-center fs-3 fw-black text-primary" value="{{ $p->nilai }}" required>
                                </div>
                                <div class="mb-4 text-start">
                                    <label class="extra-small fw-bold text-muted mb-2 text-uppercase">Feedback</label>
                                    <textarea name="komentar" class="form-control premium-input" rows="3">{{ $p->komentar }}</textarea>
                                </div>
                                <button class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">Simpan Nilai</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @empty
            <div class="col-12 text-center py-5 card border-0 shadow-soft rounded-5">
                <i class="bi bi-journal-x display-1 text-muted opacity-25"></i>
                <h5 class="fw-bold mt-3">Belum Ada Tugas</h5>
            </div>
        @endforelse
    </div>
</div>

{{-- MODAL TAMBAH TUGAS --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <form method="POST" action="{{ route('tugas.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-dark text-white border-0 p-4">
                    <h5 class="modal-title fw-bold">Rilis Tugas Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="extra-small fw-bold text-muted mb-1 text-uppercase">Judul Tugas</label>
                        <input type="text" name="judul" class="form-control premium-input" placeholder="Masukkan judul..." required>
                    </div>
                    <div class="mb-3">
                        <label class="extra-small fw-bold text-muted mb-1 text-uppercase">Instruksi</label>
                        <textarea name="deskripsi" class="form-control premium-input" rows="4" placeholder="Detail tugas..." required></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="extra-small fw-bold text-muted mb-1 text-uppercase">Deadline</label>
                            <input type="date" name="deadline" class="form-control premium-input" required>
                        </div>
                        <div class="col-6">
                            <label class="extra-small fw-bold text-muted mb-1 text-uppercase">Minggu Ke</label>
                            <input type="number" name="minggu" class="form-control premium-input" placeholder="1" required>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="extra-small fw-bold text-muted mb-1 text-uppercase">Upload Lampiran</label>
                        <input type="file" name="file" class="form-control premium-input">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow">Terbitkan Tugas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .fw-black { font-weight: 800; }
    .tracking-tight { letter-spacing: -0.025em; }
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05) !important; border: 1px solid rgba(0, 0, 0, 0.02) !important; }
    .premium-input { border: 1px solid #eef0f2; background-color: #fcfdfe; padding: 0.8rem 1rem; border-radius: 12px; transition: 0.2s; font-size: 0.9rem; }
    .extra-small { font-size: 0.65rem; }
    .text-truncate-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    @media (min-width: 768px) { .border-end-md { border-right: 1px solid #f1f3f5; } }
    .bg-primary-subtle { background-color: #eef4ff !important; color: #0d6efd !important; }
    .bg-danger-subtle { background-color: #fff1f0 !important; color: #ff4d4f !important; }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', function() {
        let form = this.closest('form');
        Swal.fire({
            title: 'Hapus Tugas?',
            text: "Data pengumpulan atlet akan hilang permanen!",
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