@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            {{-- Menggunakan ?? agar tidak error saat testing --}}
            <h3>Dashboard Belajar ({{ auth()->user()->level ?? 'Tamu' }})</h3>
            <p class="text-muted">Pantau materi dan tugas mingguanmu di sini.</p>
        </div>
    </div>

    {{-- Cek apakah variabel $materis ada dan tidak kosong --}}
    @if(isset($materis) && $materis->isNotEmpty())
        <div class="accordion" id="accordionLMS">
            @foreach($materis as $minggu => $kumpulanMateri)
            <div class="accordion-item mb-3">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#week{{ $minggu }}">
                        <i class="bi bi-calendar-event me-2 text-primary"></i> MINGGU {{ $minggu }}
                    </button>
                </h2>
                <div id="week{{ $minggu }}" class="accordion-collapse collapse show">
                    <div class="accordion-body">
                        <ul class="list-group list-group-flush">
                            @foreach($kumpulanMateri as $m)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="bi bi-file-earmark-play text-danger me-2"></i>
                                    {{ $m->judul }}
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary">Buka Materi</a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info text-center py-5 shadow-sm">
            <i class="bi bi-info-circle fs-1 d-block mb-3"></i>
            Belum ada materi yang tersedia untuk levelmu saat ini.
        </div>
    @endif
</div>
@endsection