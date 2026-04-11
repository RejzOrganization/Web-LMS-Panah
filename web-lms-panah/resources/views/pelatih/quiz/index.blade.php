@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-0">Manajemen Quiz</h2>
            <p class="text-muted">Kelola quiz untuk atlet</p>
        </div>

        <button class="btn btn-primary fw-bold px-4 shadow-sm"
                data-bs-toggle="modal"
                data-bs-target="#modalQuiz">
            + Buat Quiz
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success shadow-sm border-0">
            {{ session('success') }}
        </div>
    @endif

    {{-- SEARCH --}}
    <form method="GET" action="" class="mb-3">
        <div class="input-group">
            <input 
                type="text" 
                name="search" 
                class="form-control" 
                placeholder="Cari judul quiz..."
                value="{{ $search ?? '' }}"
            >
            <button class="btn btn-primary" type="submit">🔍</button>
        </div>
    </form>

    @forelse($quizzes as $quiz)
        <div class="card shadow-sm border-0 rounded-4 mb-3">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h5 class="fw-bold mb-1">{{ $quiz->title }}</h5>

                        <span class="badge bg-light text-dark border mb-2">
                            {{ $quiz->questions->count() }} soal
                        </span>

                        <p class="text-muted mb-0">
                            {{ $quiz->description }}
                        </p>

            
                        <small class="text-primary">Minggu ke-{{ $quiz->minggu }}</small>
                    </div>

                    <div class="d-flex gap-2">

                        <form action="{{ route('pelatih.quiz.toggle', $quiz->id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            @if($quiz->is_active)
                                <button class="btn btn-sm btn-warning">Sembunyikan</button>
                            @else
                                <button class="btn btn-sm btn-success">Tampilkan</button>
                            @endif
                        </form>

                        <a href="{{ route('quiz.leaderboard', $quiz->id) }}" class="btn btn-info btn-sm">
                            Leaderboard
                        </a>

                        <a href="{{ route('pelatih.quiz.edit', $quiz->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('pelatih.quiz.delete', $quiz->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>

                    </div>

                </div>

            </div>
        </div>
    @empty
        <div class="card text-center p-5 border-0 shadow-sm">
            <h5 class="text-muted">Belum ada quiz</h5>
        </div>
    @endforelse

</div>

<div class="modal fade" id="modalQuiz">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow rounded-4">

            <form method="POST" action="{{ route('pelatih.quiz.store') }}">
                @csrf

                <div class="modal-header border-0">
                    <h5 class="fw-bold">Buat Quiz</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="text" name="title" class="form-control mb-2" placeholder="Judul Quiz" required>

                    <textarea name="description" class="form-control mb-2" placeholder="Deskripsi"></textarea>

                    <input type="number" name="time_limit" class="form-control mb-2" placeholder="Waktu (menit, opsional)">

                    <input type="number" name="max_attempt" class="form-control mb-2" placeholder="Max Attempt" required>

                    <select name="minggu" class="form-control mb-3" required>
                        <option value="">Pilih Minggu</option>
                        @for($i = 1; $i <= 16; $i++)
                            <option value="{{ $i }}">Minggu {{ $i }}</option>
                        @endfor
                    </select>

                    <hr>

                    <h5 class="fw-bold">Soal</h5>

                    <div id="questions"></div>

                    <button type="button" class="btn btn-secondary mt-2" onclick="addQuestion()">
                        + Tambah Soal
                    </button>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-primary fw-bold">
                            Simpan
                        </button>
                    </div>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>
let qIndex = 0;

function addQuestion() {
    let html = `
        <div class="border rounded-3 p-3 mb-3">
            <input type="text" name="questions[${qIndex}][question]" class="form-control mb-2" placeholder="Pertanyaan" required>

            ${[0,1,2,3].map(i => `
                <input type="text" name="questions[${qIndex}][options][${i}]" class="form-control mb-1" placeholder="Opsi ${i+1}" required>
            `).join('')}

            <select name="questions[${qIndex}][correct]" class="form-control">
                <option value="0">Opsi 1 benar</option>
                <option value="1">Opsi 2 benar</option>
                <option value="2">Opsi 3 benar</option>
                <option value="3">Opsi 4 benar</option>
            </select>
        </div>
    `;

    document.getElementById('questions').insertAdjacentHTML('beforeend', html);
    qIndex++;
}
</script>

@endsection