@extends('layouts.app')

@section('content')
<div class="container py-4">

    @if(session('success'))
        <script>
            Swal.fire('Berhasil', '{{ session('success') }}', 'success');
        </script>
    @endif

    @foreach($tugas as $item)
        <div class="card shadow border-0 mb-3">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start">
                    <h5 class="fw-bold">{{ $item->judul }}</h5>

                    {{-- STATUS --}}
                    @if($item->pengumpulan->count() > 0)
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle"></i> Sudah Dikerjakan
                        </span>
                    @else
                        <span class="badge bg-warning text-dark">
                            <i class="bi bi-hourglass-split"></i> Belum Dikerjakan
                        </span>
                    @endif
                </div>

                <p>{{ $item->deskripsi }}</p>
                <small>Deadline: {{ $item->deadline }}</small>

                <hr>

                <a href="{{ route('tugas.detail', $item->id) }}" class="btn btn-primary btn-sm">
                    Lihat Detail
                </a>

            </div>
        </div>
    @endforeach

</div>
@endsection