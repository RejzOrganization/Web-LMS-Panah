@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- Header Section --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5">
        <div>
            <h2 class="fw-bold text-dark mb-1 tracking-tight">
                <i class="bi bi-patch-question text-primary me-2 shadow-sm"></i>Manajemen Quiz
            </h2>
            <p class="text-muted small mb-0">Rancang dan kelola kuis interaktif untuk menguji pemahaman atlet.</p>
        </div>
        
        <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm mt-3 mt-md-0"
                data-bs-toggle="modal" data-bs-target="#modalQuiz">
            <i class="bi bi-plus-lg me-1"></i> Buat Quiz Baru
        </button>
    </div>

    @if(session('success'))
        <script>
            Swal.fire({ icon: 'success', title: 'Berhasil', text: '{{ session('success') }}', timer: 2000, showConfirmButton: false, customClass: { popup: 'rounded-4' } });
        </script>
    @endif

    {{-- Search --}}
    <div class="mb-4">
        <form method="GET" action="" class="search-container">
            <div class="input-group shadow-sm rounded-4 bg-white border border-light p-1">
                <span class="input-group-text bg-transparent border-0 ps-3">
                    <i class="bi bi-search text-muted small"></i>
                </span>
                <input type="text" name="search" class="form-control border-0 ps-2" placeholder="Cari judul quiz..." value="{{ $search ?? '' }}" style="box-shadow: none;">
                <button class="btn btn-primary rounded-4 px-4 fw-bold small">Cari</button>
            </div>
        </form>
    </div>

    {{-- Quiz List --}}
    <div class="row">
        @forelse($quizzes as $quiz)
        <div class="col-12 mb-3">
            <div class="card border-0 shadow-soft rounded-4 transition-all overflow-hidden bg-white">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2 flex-wrap gap-2">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-bold" style="font-size: 0.65rem;">
                                    MINGGU {{ $quiz->minggu }}
                                </span>
                                @if($quiz->is_active)
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-bold" style="font-size: 0.65rem;">
                                        <i class="bi bi-eye me-1"></i> TERLIHAT OLEH ATLET
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-1 fw-bold" style="font-size: 0.65rem;">
                                        <i class="bi bi-eye-slash me-1"></i> DISEMBUNYIKAN
                                    </span>
                                @endif
                            </div>
                            <h5 class="fw-bold text-dark mb-1">{{ $quiz->title }}</h5>
                            <p class="text-muted small mb-2 text-truncate">{{ $quiz->description }}</p>
                            <div class="d-flex gap-3 small text-muted">
                                <span><i class="bi bi-card-list me-1 text-primary"></i> {{ $quiz->questions->count() }} Soal</span>
                                <span><i class="bi bi-stopwatch me-1 text-warning"></i> {{ $quiz->time_limit ?? '∞' }} Menit</span>
                                <span><i class="bi bi-person-check me-1 text-info"></i> {{ $quiz->max_attempt }}x Percobaan</span>
                            </div>
                        </div>

                        <div class="col-md-6 mt-4 mt-md-0">
                            <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                {{-- Tombol Toggle Status (Sembunyi/Tampil) --}}
                                <form action="{{ route('pelatih.quiz.toggle', $quiz->id) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    @if($quiz->is_active)
                                        <button class="btn btn-sm btn-outline-warning rounded-pill px-3 fw-bold">
                                            <i class="bi bi-eye-slash me-1"></i> Sembunyikan
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold">
                                            <i class="bi bi-eye me-1"></i> Tampilkan
                                        </button>
                                    @endif
                                </form>

                                {{-- Tombol Leaderboard --}}
                                <a href="{{ route('quiz.leaderboard', $quiz->id) }}" class="btn btn-sm btn-outline-info rounded-pill px-3 fw-bold">
                                    <i class="bi bi-trophy me-1"></i> Ranking
                                </a>

                                {{-- Tombol Edit --}}
                                <a href="{{ route('pelatih.quiz.edit', $quiz->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('pelatih.quiz.delete', $quiz->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus quiz ini? Semua data pengerjaan atlet juga akan terhapus.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="bg-light d-inline-flex p-4 rounded-circle mb-4">
                <i class="bi bi-journal-x display-4 text-muted opacity-50"></i>
            </div>
            <h5 class="fw-bold text-dark">Belum Ada Quiz</h5>
            <p class="text-muted small">Klik tombol di atas untuk mulai merancang quiz pertama Anda.</p>
        </div>
        @endforelse
    </div>
</div>

{{-- MODAL CREATE (Tetap Sama, Sudah Bagus) --}}
<div class="modal fade" id="modalQuiz" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <form method="POST" action="{{ route('pelatih.quiz.store') }}">
                @csrf
                <div class="modal-header bg-dark text-white border-0 p-4">
                    <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Rancang Quiz Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 p-md-5" style="max-height: 70vh; overflow-y: auto;">
                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label class="small fw-bold text-muted text-uppercase mb-1">Judul Quiz</label>
                            <input type="text" name="title" class="form-control premium-input" placeholder="Contoh: Teknik Dasar Recurve" required>
                        </div>
                        <div class="col-md-4">
                            <label class="small fw-bold text-muted text-uppercase mb-1">Minggu Ke</label>
                            <select name="minggu" class="form-select premium-input" required>
                                @for($i = 1; $i <= 16; $i++)
                                    <option value="{{ $i }}">Minggu {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold text-muted text-uppercase mb-1">Deskripsi Singkat</label>
                            <textarea name="description" class="form-control premium-input" rows="2" placeholder="Apa yang dipelajari di kuis ini?"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted text-uppercase mb-1">Limit Waktu (Menit)</label>
                            <input type="number" name="time_limit" class="form-control premium-input" placeholder="Beri 0 untuk tanpa batas">
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted text-uppercase mb-1">Max Percobaan</label>
                            <input type="number" name="max_attempt" class="form-control premium-input" value="1" required>
                        </div>
                    </div>

                    <hr class="opacity-10 mb-4">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0">Daftar Pertanyaan</h5>
                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill fw-bold" onclick="addQuestion()">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Soal
                        </button>
                    </div>

                    <div id="questionsContainer"></div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0 text-center">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm transition-all">Simpan & Publikasikan Quiz</button>
                    <small class="text-muted d-block mt-2">Quiz yang disimpan akan muncul sebagai 'Aktif' secara default.</small>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let qIndex = 0;
function addQuestion() {
    let html = `
        <div class="question-block bg-light rounded-4 p-4 mb-3 border border-light position-relative shadow-sm transition-all">
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3" style="font-size: 0.7rem;" onclick="this.parentElement.remove()"></button>
            <div class="mb-3">
                <label class="extra-small fw-bold text-primary text-uppercase mb-1">Pertanyaan #${qIndex + 1}</label>
                <input type="text" name="questions[${qIndex}][question]" class="form-control premium-input" placeholder="Tulis soal di sini..." required>
            </div>
            <div class="row g-2 mb-3">
                ${[0,1,2,3].map(i => `
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 small">Opsi ${i+1}</span>
                            <input type="text" name="questions[${qIndex}][options][${i}]" class="form-control border-start-0 premium-input" placeholder="..." required>
                        </div>
                    </div>
                `).join('')}
            </div>
            <div>
                <label class="extra-small fw-bold text-success text-uppercase mb-1">Jawaban Benar</label>
                <select name="questions[${qIndex}][correct]" class="form-select premium-input">
                    <option value="0">Opsi 1</option>
                    <option value="1">Opsi 2</option>
                    <option value="2">Opsi 3</option>
                    <option value="3">Opsi 4</option>
                </select>
            </div>
        </div>
    `;
    document.getElementById('questionsContainer').insertAdjacentHTML('beforeend', html);
    qIndex++;
}
</script>

<style>
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; }
    .premium-input { border: 1px solid #eef0f2; background-color: #fcfdfe; padding: 0.7rem 1rem; border-radius: 12px; font-size: 0.9rem; transition: all 0.2s ease; }
    .premium-input:focus { background-color: #fff; border-color: #0d6efd; box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.05); }
    .transition-all { transition: all 0.3s ease; }
    .bg-primary-subtle { background-color: #eef4ff !important; color: #0d6efd !important; }
    .bg-success-subtle { background-color: #f0fdf4 !important; color: #16a34a !important; }
    .bg-secondary-subtle { background-color: #f8f9fa !important; color: #6c757d !important; }
    .extra-small { font-size: 0.65rem; letter-spacing: 1px; }
    .question-block:hover { border-color: #0d6efd !important; }
    
    /* Tombol Style */
    .btn-sm { font-size: 0.75rem; }
</style>
@endsection