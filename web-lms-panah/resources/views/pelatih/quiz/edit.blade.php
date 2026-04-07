@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Edit Quiz</h4>
            <p class="text-muted">Ubah data quiz dan soal</p>
        </div>

        <a href="{{ route('pelatih.quiz.store') }}" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>
    <div class="card shadow-sm p-4">

        <h4 class="fw-bold mb-3">Quiz</h4>

        <form method="POST" action="{{ route('pelatih.quiz.update', $quiz->id) }}">
            @csrf @method('PUT')

            <input type="text" name="title" class="form-control mb-2" value="{{ $quiz->title }}">
            <textarea name="description" class="form-control mb-2">{{ $quiz->description }}</textarea>

            <input type="number" name="time_limit" class="form-control mb-2" value="{{ $quiz->time_limit }}">
            <input type="number" name="max_attempt" class="form-control mb-3" value="{{ $quiz->max_attempt }}">

            <button class="btn btn-primary">Update Quiz</button>
        </form>

        <hr>

        <h5 class="fw-bold mt-4">Daftar Soal</h5>

        @foreach($quiz->questions as $q)
        <div class="border p-3 mb-3 rounded-3">

            <form method="POST" action="{{ route('pelatih.question.update', $q->id) }}">
                @csrf @method('PUT')

                {{-- PERTANYAAN --}}
                <input type="text"
                    name="question"
                    value="{{ $q->question }}"
                    class="form-control mb-2"
                    required>

                {{-- OPSI --}}
                @foreach($q->options as $i => $opt)
                    <div class="d-flex mb-1">
                        <input type="text"
                            name="options[]"
                            value="{{ $opt->option_text }}"
                            class="form-control me-2"
                            required>

                        <input type="radio"
                            name="correct"
                            value="{{ $i }}"
                            {{ $opt->is_correct ? 'checked' : '' }}>
                    </div>
                @endforeach

                <div class="d-flex justify-content-between mt-2">

                    <button class="btn btn-sm btn-primary">
                        Update Soal
                    </button>
            </form>

                    {{-- DELETE --}}
                    <form action="{{ route('question.delete', $q->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">
                            Hapus
                        </button>
                    </form>

                </div>

        </div>
        @endforeach

    </div>

</div>
@endsection