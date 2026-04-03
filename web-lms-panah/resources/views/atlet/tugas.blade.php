@extends('layouts.app')

@section('content')
<div class="container py-4">

    @if(session('success'))
        <script>
            Swal.fire('Berhasil', '{{ session('success') }}', 'success');
        </script>
    @endif

    @foreach($tugas as $t)
    <div class="card mb-3 shadow border-0">
        <div class="card-body">

            <h5 class="fw-bold">{{ $t->judul }}</h5>
            <p>{{ $t->deskripsi }}</p>
            <small>Deadline: {{ $t->deadline }}</small>

            @if($t->file)
                <div>
                    <a href="{{ asset('uploads/tugas/'.$t->file) }}">📎 Download</a>
                </div>
            @endif

            <hr>

            {{-- FORM KUMPUL --}}
            <form method="POST" action="{{ route('tugas.kumpul') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="tugas_id" value="{{ $t->id }}">
                <a href="{{ route('tugas.detail', $t->id) }}" class="btn btn-primary btn-sm">
                    Lihat Detail
                </a>

            </form>
            {{-- HASIL --}}
            @php
                $jawaban = $t->pengumpulan->where('user_id', auth()->id())->first();
            @endphp



        </div>
    </div>
    @endforeach

</div>
@endsection