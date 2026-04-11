@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- Header Page --}}
    <div class="mb-5">
        <h2 class="fw-bold text-dark mb-1">
            <i class="bi bi-calendar2-check text-primary me-2"></i>Agenda Latihan
        </h2>
        <p class="text-muted small">Berikut adalah jadwal sesi latihan panahan Anda yang tersedia.</p>
    </div>

    @if($jadwals->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
            <div class="py-5">
                <i class="bi bi-calendar-x display-1 text-muted opacity-25"></i>
                <h5 class="mt-3 fw-bold text-secondary">Belum Ada Jadwal</h5>
                <p class="text-muted small">Pelatih belum merilis jadwal latihan untuk saat ini.</p>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($jadwals as $j)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 card-schedule transition-all">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div class="bg-primary-subtle text-primary fw-bold rounded-pill px-3 py-1 small">
                                Sesi #{{ $j->pertemuan_ke }}
                            </div>
                            <button class="btn btn-link text-primary p-0 text-decoration-none fw-bold small" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalDetail{{ $j->id }}">
                                Detail <i class="bi bi-arrow-right-short"></i>
                            </button>
                        </div>

                        <div class="mb-4">
                            <h3 class="fw-black text-dark mb-0">{{ $j->hari }}</h3>
                            <p class="text-muted fw-medium small mb-0">
                                {{ \Carbon\Carbon::parse($j->tanggal)->translatedFormat('d F Y') }}
                            </p>
                        </div>

                        <div class="p-3 rounded-4 bg-light d-flex align-items-center">
                            <div class="bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                <i class="bi bi-clock-fill text-warning fs-5"></i>
                            </div>
                            <div>
                                <small class="text-uppercase fw-bold text-muted d-block" style="font-size: 0.6rem; letter-spacing: 0.5px;">Waktu Operasional</small>
                                {{-- Detik Dihapus Di Sini --}}
                                <span class="fw-bold text-dark small">
                                    {{ date('H:i', strtotime($j->waktu_awal)) }} — {{ date('H:i', strtotime($j->waktu_akhir)) }} WIB
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MODAL DETAIL --}}
            <div class="modal fade" id="modalDetail{{ $j->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
                        <div class="modal-body p-0">
                            {{-- Visual Header Modal --}}
                            <div class="bg-primary p-4 text-white text-center position-relative">
                                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                                <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                                    <i class="bi bi-bullseye fs-1"></i>
                                </div>
                                <h4 class="fw-bold mb-0">Detail Sesi Latihan</h4>
                                <p class="small mb-0 opacity-75">Sesi Ke-{{ $j->pertemuan_ke }}</p>
                            </div>
                            
                            <div class="p-4">
                                <div class="row g-4">
                                    <div class="col-6">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-calendar-event text-primary fs-4 me-3"></i>
                                            <div>
                                                <small class="text-muted d-block">Hari</small>
                                                <span class="fw-bold">{{ $j->hari }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-calendar3 text-primary fs-4 me-3"></i>
                                            <div>
                                                <small class="text-muted d-block">Tanggal</small>
                                                <span class="fw-bold small">{{ \Carbon\Carbon::parse($j->tanggal)->translatedFormat('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-stopwatch text-primary fs-4 me-3"></i>
                                            <div>
                                                <small class="text-muted d-block">Jam Latihan</small>
                                                {{-- Detik Dihapus Di Sini Juga --}}
                                                <span class="fw-bold">
                                                    {{ date('H:i', strtotime($j->waktu_awal)) }} - {{ date('H:i', strtotime($j->waktu_akhir)) }} WIB
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-start p-3 bg-light rounded-4 border-start border-primary border-4">
                                            <i class="bi bi-info-circle-fill text-primary me-2 mt-1"></i>
                                            <p class="small mb-0 text-dark">
                                                <b>Instruksi:</b> Harap datang 15 menit lebih awal untuk pemanasan mandiri dan pengecekan peralatan.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                
                                <button type="button" class="btn btn-primary w-100 rounded-pill mt-4 fw-bold py-2 shadow-sm" data-bs-dismiss="modal">
                                    Siap, Saya Hadir
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

<style>
    .fw-black { font-weight: 900; }
    .fw-bold { font-weight: 700; }
    .card-schedule {
        background: #ffffff;
        border: 1px solid rgba(0,0,0,0.05) !important;
        transition: all 0.3s ease;
    }
    .card-schedule:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(13, 110, 253, 0.1) !important;
        border-color: rgba(13, 110, 253, 0.2) !important;
    }
    .bg-primary-subtle { background-color: #e7f1ff !important; }
    .modal-content { border: none; }
    .modal-backdrop.show { backdrop-filter: blur(5px); background-color: rgba(0, 0, 0, 0.4); }
    .transition-all { transition: all 0.3s ease; }
</style>
@endsection