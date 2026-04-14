@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- Header Section --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
        <div>
            <h2 class="fw-bold text-dark mb-1 tracking-tight">
                <i class="bi bi-patch-question text-primary me-2"></i>Manajemen Quiz
            </h2>
            <p class="text-muted small mb-0">Rancang dan kelola kuis interaktif untuk menguji pemahaman atlet.</p>
        </div>
        <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm mt-3 mt-md-0" data-bs-toggle="modal" data-bs-target="#modalQuiz">
            <i class="bi bi-plus-lg me-1"></i> Rancang Quiz Baru
        </button>
    </div>

    {{-- Search Bar --}}
    <div class="mb-4">
        <form method="GET" action="">
            <div class="input-group shadow-soft rounded-pill bg-white border border-light p-1">
                <span class="input-group-text bg-transparent border-0 ps-3"><i class="bi bi-search text-muted small"></i></span>
                <input type="text" name="search" class="form-control border-0 ps-2 py-2" placeholder="Cari judul quiz..." value="{{ $search ?? '' }}" style="box-shadow: none;">
                <button class="btn btn-primary rounded-pill px-4 fw-bold small">Cari</button>
            </div>
        </form>
    </div>

    <div class="row">
        @forelse($quizzes as $quiz)
        <div class="col-12 mb-3">
            <div class="card border-0 shadow-soft rounded-4 transition-all overflow-hidden bg-white hover-side">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-md-7 border-end-md pe-md-5">
                            <div class="d-flex align-items-center mb-3 gap-2">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-bold" style="font-size: 0.65rem;">MINGGU {{ $quiz->minggu }}</span>
                                <span class="badge {{ $quiz->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} rounded-pill px-3 py-2 fw-bold" style="font-size: 0.65rem;">{{ $quiz->is_active ? 'PUBLISHED' : 'DRAFT' }}</span>
                            </div>
                            <h4 class="fw-bold text-dark mb-2 tracking-tight">{{ $quiz->title }}</h4>
                            <p class="text-muted small mb-0 lh-lg opacity-75">{{ Str::limit($quiz->description, 150) }}</p>
                            <div class="d-flex gap-4 mt-3 small text-muted fw-bold">
                                <span><i class="bi bi-card-list me-1 text-primary"></i> {{ $quiz->questions->count() }} Soal</span>
                                <span><i class="bi bi-stopwatch me-1 text-warning"></i> {{ $quiz->time_limit ?? '∞' }} Menit</span>
                                <span><i class="bi bi-person-check me-1 text-info"></i> {{ $quiz->max_attempt }}x Percobaan</span>
                            </div>
                        </div>
                        <div class="col-md-5 mt-4 mt-md-0 ps-md-5 text-md-end">
                            <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                <form action="{{ route('pelatih.quiz.toggle', $quiz->id) }}" method="POST">@csrf @method('PATCH')<button class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-bold">{{ $quiz->is_active ? 'Sembunyikan' : 'Aktifkan' }}</button></form>
                                <a href="{{ route('quiz.leaderboard', $quiz->id) }}" class="btn btn-outline-info btn-sm rounded-pill px-3 fw-bold">Ranking</a>
                                <a href="{{ route('pelatih.quiz.edit', $quiz->id) }}" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-white shadow-sm">Edit</a>
                                <form action="{{ route('pelatih.quiz.delete', $quiz->id) }}" method="POST" onsubmit="return confirm('Hapus quiz?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm rounded-pill px-3 fw-bold shadow-sm">Hapus</button></form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 card border-0 shadow-soft rounded-5"><i class="bi bi-journal-x display-1 text-muted opacity-25"></i><h5 class="fw-bold text-dark mt-3">Belum Ada Quiz</h5></div>
        @endforelse
    </div>
</div>

{{-- MODAL CREATE QUIZ (Lengkap dengan JS addQuestion) --}}
<div class="modal fade" id="modalQuiz" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <form method="POST" action="{{ route('pelatih.quiz.store') }}">
                @csrf
                <div class="modal-header bg-dark text-white border-0 p-4">
                    <h5 class="modal-title fw-bold">Rancang Quiz Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 p-md-5" style="max-height: 70vh; overflow-y: auto;">
                    <div class="row g-3 mb-4">
                        <div class="col-md-8"><label class="small fw-bold text-muted text-uppercase mb-1">Judul Quiz</label><input type="text" name="title" class="form-control premium-input" required></div>
                        <div class="col-md-4"><label class="small fw-bold text-muted text-uppercase mb-1">Minggu</label><input type="number" name="minggu" class="form-control premium-input" required></div>
                        <div class="col-12"><label class="small fw-bold text-muted text-uppercase mb-1">Deskripsi</label><textarea name="description" class="form-control premium-input" rows="2"></textarea></div>
                        <div class="col-md-6"><label class="small fw-bold text-muted text-uppercase mb-1">Limit (Menit)</label><input type="number" name="time_limit" class="form-control premium-input" value="0"></div>
                        <div class="col-md-6"><label class="small fw-bold text-muted text-uppercase mb-1">Max Percobaan</label><input type="number" name="max_attempt" class="form-control premium-input" value="1" required></div>
                    </div>
                    <hr class="opacity-10 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0">Daftar Pertanyaan</h5>
                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill fw-bold" onclick="addQuestion()"><i class="bi bi-plus-lg me-1"></i> Tambah Soal</button>
                    </div>
                    <div id="questionsContainer"></div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0"><button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow">Simpan & Publikasikan Quiz</button></div>
            </form>
        </div>
    </div>
</div>

<script>
let qIndex = 0;
function addQuestion() {
    let html = `
        <div class="question-block bg-light rounded-4 p-4 mb-3 border border-light position-relative shadow-sm">
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()"></button>
            <div class="mb-3">
                <label class="extra-small fw-bold text-primary text-uppercase mb-1">Pertanyaan #${qIndex + 1}</label>
                <input type="text" name="questions[${qIndex}][question]" class="form-control premium-input" required>
            </div>
            <div class="row g-2 mb-3">
                ${[0,1,2,3].map(i => `
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 small">Opsi ${i+1}</span>
                            <input type="text" name="questions[${qIndex}][options][${i}]" class="form-control border-start-0 premium-input" required>
                        </div>
                    </div>
                `).join('')}
            </div>
            <div>
                <label class="extra-small fw-bold text-success text-uppercase mb-1">Jawaban Benar</label>
                <select name="questions[${qIndex}][correct]" class="form-select premium-input">
                    <option value="0">Opsi 1</option><option value="1">Opsi 2</option><option value="2">Opsi 3</option><option value="3">Opsi 4</option>
                </select>
            </div>
        </div>`;
    document.getElementById('questionsContainer').insertAdjacentHTML('beforeend', html);
    qIndex++;
}
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; border: 1px solid rgba(0, 0, 0, 0.02) !important; }
    .premium-input { border: 1px solid #eef0f2; background-color: #fcfdfe; padding: 0.8rem 1rem; border-radius: 12px; transition: 0.2s; }
    .premium-input:focus { border-color: #0d6efd; background-color: #fff; box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.05); }
    .hover-side:hover { transform: translateX(8px); }
    .bg-primary-subtle { background-color: #eef4ff !important; color: #0d6efd !important; }
    .bg-success-subtle { background-color: #f0fdf4 !important; color: #16a34a !important; }
    .bg-secondary-subtle { background-color: #f8f9fa !important; color: #6c757d !important; }
    @media (min-width: 768px) { .border-end-md { border-right: 1px solid #f1f3f5; } }
</style>
@endsection