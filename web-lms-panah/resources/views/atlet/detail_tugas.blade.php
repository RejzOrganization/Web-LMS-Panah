@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- ALERT --}}
    @if(session('error'))
        <script>
            Swal.fire('Oops', '{{ session('error') }}', 'error');
        </script>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if(session('success'))
        <script>
            Swal.fire('Berhasil', '{{ session('success') }}', 'success');
        </script>
    @endif

    <div class="card shadow border-0">
        <div class="card-body">

            <h4 class="fw-bold">{{ $tugas->judul }}</h4>
            <p>{{ $tugas->deskripsi }}</p>
            <small>Deadline: {{ $tugas->deadline }}</small>

            @if($tugas->file)
                <div class="mt-2">
                    <a href="{{ asset('uploads/tugas/'.$tugas->file) }}">📎 Download File</a>
                </div>
            @endif

            <hr>
            @if($jawaban)

                <div class="alert alert-success">
                    ✅ Tugas sudah dikumpulkan
                </div>

                <div class="bg-light p-3 rounded">
                    <p><b>Jawaban:</b></p>
                    <p>{{ $jawaban->jawaban_text }}</p>

                    @if($jawaban->file)
                        <a href="{{ asset('uploads/jawaban/'.$jawaban->file) }}">📎 File</a>
                    @endif

                    <hr>

                    <p><b>Nilai:</b> {{ $jawaban->nilai ?? '-' }}</p>
                    <p><b>Komentar:</b> {{ $jawaban->komentar ?? '-' }}</p>
                </div>
                <a href="{{ route('tugas.atlet') }}" class="btn btn-secondary mb-3">
                    Kembali
                </a>

            @else

                {{-- FORM KUMPUL --}}
                <form method="POST" action="{{ route('tugas.kumpul') }}" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="tugas_id" value="{{ $tugas->id }}">

                    <textarea name="jawaban_text" class="form-control mb-2" placeholder="Jawaban"></textarea>

                    <input type="file" name="file" class="form-control mb-2">

                    <input type="text" name="link" class="form-control mb-2" placeholder="Link (opsional)">

                    <button class="btn btn-primary">Kumpulkan</button>
                    <a href="{{ route('tugas.atlet') }}" class="btn btn-secondary ">
                        Kembali
                    </a>
                </form>

            @endif

        </div>
    </div>

</div>
@endsection