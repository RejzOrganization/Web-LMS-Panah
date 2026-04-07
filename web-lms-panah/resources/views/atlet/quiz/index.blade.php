@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-0">Quiz</h2>
            <p class="text-muted">Kerjakan quiz yang tersedia</p>
        </div>
    </div>

    <div class="row">
        @foreach($quizzes as $quiz)
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body">
                    <h5 class="fw-bold">{{ $quiz->title }}</h5>
                    <p class="text-muted">{{ $quiz->description }}</p>

                    <div class="mb-3">
                        <span class="badge bg-light text-dark border me-2">
                            Attempt: {{ $quiz->max_attempt }}x
                        </span>

                        <span class="badge bg-light text-dark border">
                            {{ $quiz->time_limit ? $quiz->time_limit . ' menit' : 'Tanpa batas' }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('quiz.start', $quiz->id) }}" class="btn btn-primary">
                            Mulai
                        </a>

                        <a href="{{ route('quiz.leaderboard', $quiz->id) }}" class="btn btn-outline-secondary">
                            Leaderboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection