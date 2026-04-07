@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="card shadow-sm border-0 rounded-4 text-center p-5">
        <h3 class="fw-bold mb-3">Quiz Selesai 🎯</h3>

        <p class="text-muted">Nilai kamu:</p>

        <h1 class="fw-bold text-primary mb-4">
            {{ number_format($score, 2) }}
        </h1>

        <a href="{{ route('quiz.atlet') }}" class="btn btn-primary">
            Kembali ke Quiz
        </a>
    </div>

</div>
@endsection