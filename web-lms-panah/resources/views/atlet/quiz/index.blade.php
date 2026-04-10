@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-0">Quiz</h2>
            <p class="text-muted">Kerjakan quiz yang tersedia</p>
        </div>
    </div>

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <form method="GET" action="" class="mb-3">
        <div class="input-group">
            <input 
                type="text" 
                name="search" 
                class="form-control" 
                placeholder="Cari judul quiz..."
                value="{{ $search ?? '' }}"
            >
            <button class="btn btn-primary" type="submit">
                🔍
            </button>
        </div>
    </form>
    <div class="row">
        @foreach($quizzes as $quiz)
        <div class="col-md-12 mb-4">
            <div class="card shadow-sm border-0 rounded-4 mb-3">
                <div class="card-body">
                    <h5 class="fw-bold">{{ $quiz->title }}</h5>
                    <p class="text-muted">{{ $quiz->description }}</p>

                    @php
                        $lastAttempt = $quiz->attempts->first();
                        $used = $lastAttempt ? $lastAttempt->attempt_number : 0;
                        $remaining = $quiz->max_attempt - $used;
                    @endphp

                    <div class="mb-3">
                        {{-- SISA ATTEMPT --}}
                        <span class="badge 
                            {{ $remaining <= 0 ? 'bg-danger' : ($remaining == 1 ? 'bg-warning text-dark' : 'bg-light text-dark border') }}">
                            Sisa Attempt: {{ $remaining }}x
                        </span>

                        {{-- TIME LIMIT --}}
                        <span class="badge bg-light text-dark border ms-2">
                            {{ $quiz->time_limit ? $quiz->time_limit . ' menit' : 'Tanpa batas' }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between">

                        @if($remaining <= 0)
                            <button class="btn btn-secondary" disabled>
                                Kesempatan Habis
                            </button>
                        @else
                            <a href="{{ route('quiz.start', $quiz->id) }}" class="btn btn-primary">
                                Mulai
                            </a>
                        @endif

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