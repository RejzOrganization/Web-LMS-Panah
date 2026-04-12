@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- 1. Header Dashboard --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
        <div>
            <h2 class="fw-bold text-dark mb-1 tracking-tight">
                <i class="bi bi-speedometer2 text-primary me-2"></i>Dashboard Pelatih
            </h2>
            <p class="text-muted mb-0">Selamat datang kembali! Kelola seluruh instrumen pelatihan Anda di sini.</p>
        </div>
        <div class="mt-3 mt-md-0 d-flex gap-2">
            <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahMateri">
                <i class="bi bi-plus-lg me-1"></i> Materi
            </button>
            {{-- Tombol cepat ke halaman lain --}}
            <a href="{{ route('tugas.pelatih') }}" class="btn btn-outline-dark rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-journal-plus me-1"></i> Tugas
            </a>
            <a href="{{ route('pelatih.quiz.index') }}" class="btn btn-outline-dark rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-patch-question me-1"></i> Quiz
            </a>
        </div>
    </div>

    {{-- 2. Statistik Ringkasan (Visual Mahal) --}}
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-soft rounded-4 bg-white p-2">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-4 p-3 me-3">
                        <i class="bi bi-book fs-3"></i>
                    </div>
                    <div>
                        <h3 class="fw-black mb-0">{{ $materiSaya->count() }}</h3>
                        <p class="text-muted small mb-0 fw-bold text-uppercase tracking-wider">Total Materi</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-soft rounded-4 bg-white p-2">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-success-subtle text-success rounded-4 p-3 me-3">
                        <i class="bi bi-journal-check fs-3"></i>
                    </div>
                    <div>
                        <h3 class="fw-black mb-0">{{ $totalTugas ?? 0 }}</h3> {{-- Asumsi ada variabel totalTugas --}}
                        <p class="text-muted small mb-0 fw-bold text-uppercase tracking-wider">Tugas Aktif</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-soft rounded-4 bg-white p-2">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-warning-subtle text-warning rounded-4 p-3 me-3">
                        <i class="bi bi-patch-question-fill fs-3"></i>
                    </div>
                    <div>
                        <h3 class="fw-black mb-0">{{ $totalQuiz ?? 0 }}</h3> {{-- Asumsi ada variabel totalQuiz --}}
                        <p class="text-muted small mb-0 fw-bold text-uppercase tracking-wider">Quiz Diterbitkan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Navigasi Tab (Pilih Konten) --}}
    <ul class="nav nav-pills nav-fill bg-white p-2 shadow-sm rounded-pill mb-4 border border-light" id="coachTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill fw-bold" id="materi-tab" data-bs-toggle="tab" data-bs-target="#materiContent" type="button">
                <i class="bi bi-grid-fill me-2"></i>Materi Saya
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill fw-bold" id="tugas-tab" data-bs-toggle="tab" data-bs-target="#tugasContent" type="button">
                <i class="bi bi-journal-text me-2"></i>Ringkasan Tugas
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill fw-bold" id="quiz-tab" data-bs-toggle="tab" data-bs-target="#quizContent" type="button">
                <i class="bi bi-lightning-fill me-2"></i>Ringkasan Quiz
            </button>
        </li>
    </ul>

    {{-- 4. Konten Tab --}}
    <div class="tab-content" id="coachTabContent">
        {{-- Tab Materi (Desain Artikel/Blog Modern) --}}
        <div class="tab-pane fade show active" id="materiContent" role="tabpanel">
            <div class="row g-4">
                @forelse($materiSaya as $m)
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-soft rounded-4 overflow-hidden bg-white hover-up">
                        {{-- Cover Image/Placeholder --}}
                        <div class="position-relative">
                            @if($m->gambar)
                                <img src="{{ asset('storage/'.$m->gambar) }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                            @else
                                <div class="bg-primary p-5 text-center text-white" style="height: 180px;">
                                    <i class="bi bi-file-earmark-text display-4 opacity-50"></i>
                                </div>
                            @endif
                            <span class="position-absolute bottom-0 start-0 m-3 badge bg-dark bg-opacity-75 rounded-pill">
                                Minggu {{ $m->minggu_ke }}
                            </span>
                        </div>
                        
                        <div class="card-body p-4">
                            <span class="text-primary small fw-black text-uppercase tracking-widest">{{ $m->level_target }}</span>
                            <h5 class="fw-bold text-dark mt-2 mb-3 lh-base">{{ $m->judul }}</h5>
                            <p class="text-muted small mb-4">
                                {{ Str::limit($m->deskripsi, 120) }}
                            </p>
                            
                            <div class="d-flex gap-2">
                                <a href="{{ route('materi.show', $m->id) }}" class="btn btn-primary rounded-pill btn-sm flex-grow-1 fw-bold">
                                    Lihat Isi
                                </a>
                                <div class="dropdown">
                                    <button class="btn btn-light rounded-circle btn-sm shadow-sm" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu border-0 shadow rounded-3">
                                        <li><a class="dropdown-item" href="{{ route('materi.edit', $m->id) }}"><i class="bi bi-pencil me-2 text-warning"></i>Edit</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('materi.destroy', $m->id) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="button" class="dropdown-item text-danger btn-hapus"><i class="bi bi-trash me-2"></i>Hapus</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <img src="https://illustrations.popsy.co/blue/online-registration.svg" style="width: 150px;" class="mb-3 opacity-50">
                    <p class="text-muted fw-bold">Anda belum mempublikasikan materi apapun.</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Tab Tugas (Mini List) --}}
        <div class="tab-pane fade" id="tugasContent" role="tabpanel">
            <div class="row g-4">
                @forelse($tugasTerbaru as $t)
                <div class="col-md-6">
                    <div class="card border-0 shadow-soft rounded-4 p-3 hover-up bg-white h-100">
                        
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success-subtle rounded-3 p-2 me-3">
                                    <i class="bi bi-journal-text text-success"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0">{{ $t->judul ?? 'Tugas' }}</h6>
                                    <small class="text-muted">Minggu {{ $t->minggu }}</small>
                                </div>
                            </div>

                            <span class="badge bg-light text-dark rounded-pill px-3">
                                Tugas
                            </span>
                        </div>

                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                Dibuat: {{ $t->created_at->format('d M Y') }}
                            </small>

                            <a href="{{ route('tugas.pelatih') }}?id={{ $t->id }}" 
                            class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                                Lihat
                            </a>
                        </div>

                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-journal-x display-5 text-muted"></i>
                    <p class="text-muted mt-3 fw-bold">Belum ada tugas dibuat</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Tab Quiz (Mini List) --}}
       <div class="tab-pane fade" id="quizContent" role="tabpanel">
            <div class="row g-4">
                @forelse($quizTerbaru as $q)
                <div class="col-md-6">
                    <div class="card border-0 shadow-soft rounded-4 p-3 hover-up bg-white h-100">

                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning-subtle rounded-3 p-2 me-3">
                                    <i class="bi bi-patch-question text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0">{{ $q->title }}</h6>
                                    <small class="text-muted">Minggu {{ $q->minggu }}</small>
                                </div>
                            </div>

                            @if($q->is_active)
                                <span class="badge bg-success rounded-pill px-3">Aktif</span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-3">Draft</span>
                            @endif
                        </div>

                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                Dibuat: {{ $q->created_at->format('d M Y') }}
                            </small>

                            <a href="{{ route('pelatih.quiz.index', ['id' => $q->id]) }}"
                                class="btn btn-sm btn-warning rounded-pill px-3 fw-bold text-white">
                                Lihat <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>

                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-patch-question display-5 text-muted"></i>
                    <p class="text-muted mt-3 fw-bold">Belum ada quiz dibuat</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH MATERI (Ditingkatkan Visualnya) --}}
<div class="modal fade" id="modalTambahMateri" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Publikasikan Materi Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('materi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4 p-md-5">
                    <div class="row g-4">
                        <div class="col-md-8">
                            <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Judul Materi</label>
                            <input type="text" name="judul" class="form-control premium-input" placeholder="Masukkan judul materi..." required>
                        </div>
                        <div class="col-md-4">
                            <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Target Level</label>
                            <select name="level_target" class="form-select premium-input">
                                <option value="Pemula">Pemula</option>
                                <option value="Menengah">Menengah</option>
                                <option value="Mahir">Mahir</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Minggu Pelaksanaan</label>
                            <input type="number" name="minggu_ke" class="form-control premium-input" placeholder="01" min="1" required>
                        </div>
                        <div class="col-md-8">
                            <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Tautan YouTube (Opsional)</label>
                            <input type="url" name="video_url" class="form-control premium-input" placeholder="https://youtube.com/...">
                        </div>
                        <div class="col-12">
                            <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Konten Pembelajaran</label>
                            <textarea name="deskripsi" class="form-control premium-input" rows="6" placeholder="Tuliskan isi materi secara detail..." required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Gambar Cover</label>
                            <input type="file" name="gambar" class="form-control premium-input" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm transition-all">Simpan & Publikasikan Materi</button>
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
    .tracking-widest { letter-spacing: 0.1em; }
    .extra-small { font-size: 0.65rem; }

    /* Premium Shadows */
    .shadow-soft {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important;
        border: 1px solid rgba(0, 0, 0, 0.03) !important;
    }

    /* Tabs Styling */
    .nav-pills .nav-link { color: #64748b; background-color: #fff; transition: all 0.3s; }
    .nav-pills .nav-link.active { background-color: #111827; color: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
    .nav-pills .nav-link:hover:not(.active) { background-color: #f1f5f9; color: #111827; }

    /* Card Hover */
    .hover-up { transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); }
    .hover-up:hover { transform: translateY(-8px); }

    /* Premium Input */
    .premium-input {
        border: 1px solid #eef0f2;
        background-color: #fcfdfe;
        padding: 0.8rem 1rem;
        border-radius: 12px;
        transition: all 0.2s ease;
    }
    .premium-input:focus { border-color: #0d6efd; background-color: #fff; box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.05); }

    .bg-primary-subtle { background-color: #eef4ff !important; color: #0d6efd !important; }
    .bg-success-subtle { background-color: #f0fdf4 !important; color: #16a34a !important; }
    .bg-warning-subtle { background-color: #fffbeb !important; color: #d97706 !important; }
    
    .modal-backdrop.show { backdrop-filter: blur(4px); }
</style>

<script>
    {{-- SweetAlert2 Logic --}}
    document.querySelectorAll('.btn-hapus').forEach(button => {
        button.addEventListener('click', function() {
            Swal.fire({
                title: 'Hapus Materi?',
                text: "Langkah ini tidak dapat dibatalkan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#000',
                cancelButtonColor: '#f1f1f1',
                confirmButtonText: '<span style="color: #fff">Ya, Hapus</span>',
                cancelButtonText: '<span style="color: #000">Batal</span>',
                reverseButtons: true,
                customClass: { popup: 'rounded-4' }
            }).then((result) => { if (result.isConfirmed) this.closest('form').submit(); });
        });
    });
</script>
@endsection