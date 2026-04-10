@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div>
        <h2 class="fw-bold text-primary mb-0">Tugas</h2>
        <p class="text-muted">Kerjakan tugas dan selalu perhatikan deadline</p>
    </div>
    @if(session('success'))
        <script>
            Swal.fire('Berhasil', '{{ session('success') }}', 'success');
        </script>
    @endif
    <form method="GET" action="{{ route('tugas.pelatih') }}" class="mb-3">
        <div class="input-group">
            <input 
                type="text" 
                name="search" 
                class="form-control" 
                placeholder="Cari tugas..."
                value="{{ $search ?? '' }}"
            >
            <button class="btn btn-primary">
                🔍
            </button>
        </div>
    </form>
    @foreach($tugas as $item)
        <div class="card shadow border-0 mb-3">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start">
                    <h5 class="fw-bold">{{ $item->judul }}</h5>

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