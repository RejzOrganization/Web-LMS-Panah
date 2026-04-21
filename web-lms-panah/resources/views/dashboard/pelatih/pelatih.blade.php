@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    {{-- 1. Header Dashboard (FIXED: Tombol di Kanan pada Desktop) --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 mb-md-5 gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-1 tracking-tight">
                <i class="bi bi-speedometer2 text-primary me-2"></i>Dashboard Pelatih
            </h2>
            <p class="text-muted mb-0 small">Selamat datang kembali! Kelola seluruh instrumen pelatihan Anda di sini.</p>
        </div>
        {{-- Area Tombol --}}
        <div class="d-flex flex-wrap gap-2 w-100 w-md-auto justify-content-md-end">
            <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm flex-grow-1 flex-md-grow-0" data-bs-toggle="modal" data-bs-target="#modalTambahMateri">
                <i class="bi bi-plus-lg me-1"></i> Materi
            </button>
            <a href="{{ route('tugas.pelatih') }}" class="btn btn-outline-dark rounded-pill px-4 fw-bold shadow-sm flex-grow-1 flex-md-grow-0">
                <i class="bi bi-journal-plus me-1"></i> Tugas
            </a>
            <a href="{{ route('pelatih.quiz.index') }}" class="btn btn-outline-dark rounded-pill px-4 fw-bold shadow-sm flex-grow-1 flex-md-grow-0">
                <i class="bi bi-patch-question me-1"></i> Quiz
            </a>
        </div>
    </div>

    {{-- 2. Statistik Ringkasan --}}
    <div class="row g-3 g-md-4 mb-5">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-soft rounded-4 bg-white p-2">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-4 p-3 me-3">
                        <i class="bi bi-book fs-3"></i>
                    </div>
                    <div>
                        <h3 class="fw-black mb-0">{{ $materiSaya->count() }}</h3>
                        <p class="text-muted extra-small mb-0 fw-bold text-uppercase tracking-wider">Total Materi</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-soft rounded-4 bg-white p-2">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-success-subtle text-success rounded-4 p-3 me-3">
                        <i class="bi bi-journal-check fs-3"></i>
                    </div>
                    <div>
                        <h3 class="fw-black mb-0">{{ $totalTugas ?? 0 }}</h3>
                        <p class="text-muted extra-small mb-0 fw-bold text-uppercase tracking-wider">Tugas Aktif</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-soft rounded-4 bg-white p-2">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-warning-subtle text-warning rounded-4 p-3 me-3">
                        <i class="bi bi-patch-question-fill fs-3"></i>
                    </div>
                    <div>
                        <h3 class="fw-black mb-0">{{ $totalQuiz ?? 0 }}</h3>
                        <p class="text-muted extra-small mb-0 fw-bold text-uppercase tracking-wider">Quiz Diterbitkan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Navigasi Tab (Stack di HP, Row di Desktop) --}}
    <ul class="nav nav-pills flex-column flex-md-row bg-white p-2 shadow-sm rounded-4 rounded-md-pill mb-4 border border-light gap-2" id="coachTab" role="tablist">
        <li class="nav-item flex-md-grow-1" role="presentation">
            <button class="nav-link active rounded-pill fw-bold w-100" id="materi-tab" data-bs-toggle="tab" data-bs-target="#materiContent" type="button">
                <i class="bi bi-grid-fill me-2"></i>Materi Saya
            </button>
        </li>
        <li class="nav-item flex-md-grow-1" role="presentation">
            <button class="nav-link rounded-pill fw-bold w-100" id="tugas-tab" data-bs-toggle="tab" data-bs-target="#tugasContent" type="button">
                <i class="bi bi-journal-text me-2"></i>Ringkasan Tugas
            </button>
        </li>
        <li class="nav-item flex-md-grow-1" role="presentation">
            <button class="nav-link rounded-pill fw-bold w-100" id="quiz-tab" data-bs-toggle="tab" data-bs-target="#quizContent" type="button">
                <i class="bi bi-lightning-fill me-2"></i>Ringkasan Quiz
            </button>
        </li>
    </ul>

    <div class="tab-content" id="coachTabContent">
        {{-- TAB MATERI --}}
        <div class="tab-pane fade show active" id="materiContent" role="tabpanel">
            <div class="row g-4">
                @forelse($materiSaya as $m)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-soft rounded-4 overflow-hidden bg-white hover-up">
                        <div class="position-relative">
                            <div class="p-5 text-center text-white d-flex align-items-center justify-content-center" 
                                 style="height: 180px; background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);">
                                <i class="bi bi-journal-richtext display-2 opacity-50"></i>
                            </div>
                            <span class="position-absolute bottom-0 start-0 m-3 badge bg-dark bg-opacity-75 rounded-pill">
                                Minggu {{ $m->minggu_ke }}
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-primary extra-small fw-black text-uppercase tracking-widest">{{ $m->level_target }}</span>
                                {{-- LABEL PEMBUAT --}}
                                <span class="badge bg-light text-dark extra-small rounded-pill">
                                    <i class="bi bi-person-fill"></i> {{ $m->pelatih->name ?? 'Admin' }}
                                </span>
                            </div>
                            <h5 class="fw-bold text-dark mt-2 mb-3 lh-base">{{ $m->judul }}</h5>
                            <p class="text-muted small mb-4 text-truncate-2">{{ $m->deskripsi }}</p>
                            
                            <div class="d-flex gap-2">
                                <a href="{{ route('materi.show', $m->id) }}" class="btn btn-primary rounded-pill btn-sm flex-grow-1 fw-bold">Lihat Isi</a>
                                @if(Auth::id() == $m->user_id)
                                <div class="dropdown">
                                    <button class="btn btn-light rounded-circle btn-sm shadow-sm" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu border-0 shadow rounded-3">
                                        <li><a class="dropdown-item" href="{{ route('materi.edit', $m->id) }}"><i class="bi bi-pencil me-2 text-warning"></i>Edit</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('materi.destroy', $m->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="button" class="dropdown-item text-danger btn-hapus"><i class="bi bi-trash me-2"></i>Hapus</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted fw-bold">Belum ada materi.</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- TAB TUGAS --}}
        <div class="tab-pane fade" id="tugasContent" role="tabpanel">
            <div class="row g-3">
                @forelse($tugasTerbaru as $t)
                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-soft rounded-4 p-3 hover-up bg-white h-100">
                        <div class="d-flex align-items-start justify-content-between mb-3 gap-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-success-subtle rounded-3 p-2 me-3"><i class="bi bi-journal-text text-success"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-truncate" style="max-width: 200px;">{{ $t->judul }}</h6>
                                    <small class="text-muted small">Minggu {{ $t->minggu }}</small>
                                </div>
                            </div>
                            <span class="badge bg-light text-dark rounded-pill px-3 flex-shrink-0">Tugas</span>
                        </div>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <small class="extra-small text-muted fw-bold">Oleh: {{ $t->pelatih->name ?? 'Admin' }}</small>
                            <a href="{{ route('tugas.pelatih') }}?id={{ $t->id }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">Lihat</a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5"><p class="text-muted fw-bold">Belum ada tugas.</p></div>
                @endforelse
            </div>
        </div>

        {{-- TAB QUIZ --}}
        <div class="tab-pane fade" id="quizContent" role="tabpanel">
            <div class="row g-3">
                @forelse($quizTerbaru as $q)
                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-soft rounded-4 p-3 hover-up bg-white h-100">
                        <div class="d-flex align-items-start justify-content-between mb-3 gap-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning-subtle rounded-3 p-2 me-3"><i class="bi bi-patch-question text-warning"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-truncate" style="max-width: 200px;">{{ $q->title }}</h6>
                                    <small class="text-muted small">Minggu {{ $q->minggu }}</small>
                                </div>
                            </div>
                            <span class="badge {{ $q->is_active ? 'bg-success' : 'bg-secondary' }} rounded-pill px-3 flex-shrink-0">{{ $q->is_active ? 'Aktif' : 'Draft' }}</span>
                        </div>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <small class="extra-small text-muted fw-bold">Oleh: {{ $q->pelatih->name ?? 'Admin' }}</small>
                            <a href="{{ route('pelatih.quiz.index', ['id' => $q->id]) }}" class="btn btn-sm btn-warning rounded-pill px-3 fw-bold text-white">Lihat</a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5"><p class="text-muted fw-bold">Belum ada kuis.</p></div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH MATERI --}}
<div class="modal fade" id="modalTambahMateri" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Publikasikan Materi Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('materi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4 p-md-5" style="max-height: 75vh; overflow-y: auto;">
                    <div class="row g-4">
                        <div class="col-12 col-md-8">
                            <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Judul Materi</label>
                            <input type="text" name="judul" class="form-control premium-input" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Target Level</label>
                            <select name="level_target" class="form-select premium-input">
                                <option value="Pemula">Pemula</option>
                                <option value="Menengah">Menengah</option>
                                <option value="Mahir">Mahir</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-4">
                            <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Minggu</label>
                            <input type="number" name="minggu_ke" class="form-control premium-input" required>
                        </div>
                        <div class="col-12 col-md-8">
                            <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Tautan YouTube</label>
                            <input type="url" name="video_url" class="form-control premium-input">
                        </div>
                        <div class="col-12">
                            <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Konten Pembelajaran</label>
                            <textarea name="deskripsi" class="form-control premium-input" rows="6" required></textarea>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">File PDF</label>
                            <input type="file" name="pdf" class="form-control premium-input" accept=".pdf">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Cover Image</label>
                            <input type="file" name="gambar" class="form-control premium-input" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">Simpan Materi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .fw-black { font-weight: 800; }
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; border: 1px solid rgba(0, 0, 0, 0.03) !important; }
    
    .nav-pills .nav-link { color: #64748b; background-color: #fff; transition: all 0.3s; border: 1px solid #f1f5f9; }
    .nav-pills .nav-link.active { background-color: #111827; color: #fff; border-color: #111827; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    
    .hover-up { transition: transform 0.3s ease; }
    .hover-up:hover { transform: translateY(-8px); }
    .premium-input { border: 1px solid #eef0f2; background-color: #fcfdfe; padding: 0.8rem 1rem; border-radius: 12px; font-size: 0.9rem; }
    .bg-primary-subtle { background-color: #eef4ff !important; color: #0d6efd !important; }
    .bg-success-subtle { background-color: #f0fdf4 !important; color: #16a34a !important; }
    .bg-warning-subtle { background-color: #fffbeb !important; color: #d97706 !important; }
    .extra-small { font-size: 0.65rem; }
    .text-truncate-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-hapus').forEach(button => {
        button.addEventListener('click', function() {
            Swal.fire({
                title: 'Hapus Materi?',
                text: "Langkah ini tidak dapat dibatalkan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => { if (result.isConfirmed) this.closest('form').submit(); });
        });
    });
</script>
@endsection