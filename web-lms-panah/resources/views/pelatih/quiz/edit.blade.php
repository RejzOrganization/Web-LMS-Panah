@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item small"><a href="{{ route('pelatih.quiz.index') }}">Manajemen Quiz</a></li>
                    <li class="breadcrumb-item active small">Edit Quiz</li>
                </ol>
            </nav>
            <h2 class="fw-bold text-dark mb-0">Ubah Kuis: {{ $quiz->title }}</h2>
        </div>

        <a href="{{ route('pelatih.quiz.index') }}" class="btn btn-light rounded-pill px-4 fw-bold border mt-3 mt-md-0">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row g-4">

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 2rem;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Pengaturan Kuis</h5>

                    <form method="POST" action="{{ route('pelatih.quiz.update', $quiz->id) }}">
                        @csrf @method('PUT')
                        
                        <div class="mb-3">
                            <label class="extra-small fw-bold text-muted text-uppercase">Judul</label>
                            <input type="text" name="title" class="form-control premium-input" value="{{ $quiz->title }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="extra-small fw-bold text-muted text-uppercase">Deskripsi</label>
                            <textarea name="description" class="form-control premium-input" rows="3">{{ $quiz->description }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="extra-small fw-bold text-muted text-uppercase">Minggu</label>
                            <input type="number" name="minggu" class="form-control premium-input" value="{{ $quiz->minggu }}" required>
                        </div>

                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <label class="extra-small fw-bold text-muted text-uppercase">Waktu (Min)</label>
                                <input type="number" name="time_limit" class="form-control premium-input" value="{{ $quiz->time_limit }}">
                            </div>
                            <div class="col-6">
                                <label class="extra-small fw-bold text-muted text-uppercase">Percobaan</label>
                                <input type="number" name="max_attempt" class="form-control premium-input" value="{{ $quiz->max_attempt }}">
                            </div>
                        </div>

                        <button class="btn btn-primary w-100 rounded-pill fw-bold py-2 shadow-sm">
                            Update Informasi Dasar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                <div class="card-header bg-faint p-4 border-bottom d-flex justify-content-between">
                    <h5 class="fw-bold mb-0">Daftar Pertanyaan</h5>
                    <span class="badge bg-primary rounded-pill px-3">{{ $quiz->questions->count() }} Soal</span>
                </div>

                <div class="card-body p-4">
                    @foreach($quiz->questions as $index => $q)

                        <div class="border rounded-4 p-4 mb-4 question-edit-block">

                            <form method="POST" action="{{ route('pelatih.question.update', $q->id) }}">
                                @csrf @method('PUT')
                                
                                <div class="mb-3">
                                    <label class="extra-small fw-bold text-primary text-uppercase">
                                        Pertanyaan #{{ $index + 1 }}
                                    </label>
                                    <input type="text" name="question" value="{{ $q->question }}" class="form-control premium-input" required>
                                </div>

                                <div class="row g-2 mb-3">
                                    @foreach($q->options as $i => $opt)
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <div class="input-group-text bg-white border-end-0">
                                                    <input class="form-check-input mt-0" type="radio" 
                                                           name="correct" value="{{ $i }}" 
                                                           {{ $opt->is_correct ? 'checked' : '' }}>
                                                </div>
                                                <input type="text" name="options[]" 
                                                       value="{{ $opt->option_text }}" 
                                                       class="form-control border-start-0 premium-input-sm" required>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-sm btn-dark rounded-pill px-4 fw-bold">
                                        Update Soal
                                    </button>
                            </form>

                            <form action="{{ route('question.delete', $q->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Hapus soal ini?')" 
                                        class="btn btn-sm btn-link text-danger fw-bold text-decoration-none">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                            </form>

                                </div>
                        </div>

                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>

{{-- SWEET ALERT --}}
<script>
document.addEventListener("DOMContentLoaded", function() {

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 2000,
            showConfirmButton: false
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}'
        });
    @endif

});
</script>

<style>
.premium-input {
    border: 1px solid #eef0f2;
    background-color: #fcfdfe;
    padding: 0.7rem 1rem;
    border-radius: 12px;
    font-size: 0.9rem;
}

.premium-input-sm {
    border: 1px solid #eef0f2;
    background-color: #fcfdfe;
    padding: 0.5rem 0.8rem;
    font-size: 0.85rem;
    border-radius: 0 12px 12px 0;
}

.question-edit-block {
    border: 1px solid #f1f3f5 !important;
}

.question-edit-block:hover {
    border-color: #0d6efd !important;
    background-color: #fafbfc;
}

.bg-faint {
    background-color: #fafbfc;
}

.extra-small {
    font-size: 0.65rem;
    letter-spacing: 1px;
}
</style>

@endsection