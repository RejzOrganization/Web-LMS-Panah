@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- Header Section --}}
    <div class="mb-5">
        <h2 class="fw-bold text-success mb-1"><i class="bi bi-calendar2-check-fill me-2"></i>Jadwal Latihan Saya</h2>
        <p class="text-muted small">Pantau sesi latihanmu dan siapkan performa terbaik hari ini.</p>
    </div>

    @if($jadwals->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
            <div class="py-5">
                <img src="https://illustrations.popsy.co/green/calendar.svg" alt="Empty" style="width: 150px;" class="mb-4 opacity-75">
                <h5 class="fw-bold text-dark">Belum Ada Jadwal Tersedia</h5>
                <p class="text-muted">Santai sejenak, pelatih belum merilis jadwal untuk sesi berikutnya.</p>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($jadwals as $j)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 position-relative hover-card">
                    {{-- Badge Sesi --}}
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 fw-bold">
                            Sesi #{{ $j->pertemuan_ke }}
                        </span>
                    </div>

                    <div class="card-body p-4">
                        <div class="mb-4">
                            <h3 class="fw-black text-dark mb-0">{{ $j->hari }}</h3>
                            <p class="text-muted small fw-medium">{{ \Carbon\Carbon::parse($j->tanggal)->translatedFormat('d F Y') }}</p>
                        </div>

                        <div class="d-flex align-items-center mb-4 p-3 rounded-4 bg-light">
                            <div class="icon-circle bg-white shadow-sm rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="bi bi-alarm-fill text-success fs-4"></i>
                            </div>
                            <div>
                                <small class="text-uppercase fw-bold text-muted" style="font-size: 0.65rem; letter-spacing: 1px;">Waktu</small>
                                <h5 class="fw-bold mb-0 text-dark">{{ $j->waktu_awal }} - {{ $j->waktu_akhir }}</h5>
                            </div>
                        </div>

                        {{-- Tombol Detail di Kanan Bawah --}}
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-outline-success rounded-pill px-4 fw-bold btn-sm shadow-sm transition-all" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalDetail{{ $j->id }}">
                                <i class="bi bi-info-circle me-1"></i> Lihat Detail
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MODAL DETAIL (Didesain sangat bersih/minimalis) --}}
            <div class="modal fade" id="modalDetail{{ $j->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow rounded-5 overflow-hidden">
                        <div class="modal-body p-0">
                            {{-- Header Visual di Modal --}}
                            <div class="bg-success p-4 text-white text-center">
                                <i class="bi bi-bullseye display-4 mb-2"></i>
                                <h4 class="fw-bold mb-0">Informasi Sesi Latihan</h4>
                                <span class="opacity-75 small">Sesi ke-{{ $j->pertemuan_ke }} — {{ $j->hari }}</span>
                            </div>
                            
                            <div class="p-4">
                                <div class="list-group list-group-flush border-0">
                                    <div class="list-group-item d-flex align-items-start border-0 px-0 mb-2">
                                        <i class="bi bi-calendar-check text-success fs-4 me-3"></i>
                                        <div>
                                            <p class="mb-0 fw-bold">Tanggal</p>
                                            <p class="text-muted mb-0 small">{{ \Carbon\Carbon::parse($j->tanggal)->translatedFormat('l, d F Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="list-group-item d-flex align-items-start border-0 px-0 mb-2">
                                        <i class="bi bi-clock text-success fs-4 me-3"></i>
                                        <div>
                                            <p class="mb-0 fw-bold">Durasi Latihan</p>
                                            <p class="text-muted mb-0 small">{{ $j->waktu_awal }} sampai {{ $j->waktu_akhir }} WIB</p>
                                        </div>
                                    </div>
                                    <div class="list-group-item d-flex align-items-start border-0 px-0">
                                        <i class="bi bi-geo-alt text-success fs-4 me-3"></i>
                                        <div>
                                            <p class="mb-0 fw-bold">Lokasi</p>
                                            <p class="text-muted mb-0 small">Lapangan Panahan Utama - Sektor A</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 p-3 bg-light rounded-4 border-start border-success border-4">
                                    <p class="small text-dark mb-0 fw-medium">
                                        <i class="bi bi-lightbulb me-1"></i> <b>Catatan Atlet:</b><br>
                                        Pastikan membawa perlengkapan pribadi dan datang 15 menit sebelum waktu pemanasan.
                                    </p>
                                </div>

                                <button type="button" class="btn btn-dark w-100 rounded-pill mt-4 fw-bold py-2 shadow-sm" data-bs-dismiss="modal">
                                    Siap, Saya Mengerti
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
    body { background-color: #fcfdfc; }
    .fw-black { font-weight: 900; }
    .bg-success-subtle { background-color: #e9f7ef !important; }
    
    .hover-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(0,0,0,0.02) !important;
    }
    
    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(25, 135, 84, 0.08) !important;
        border: 1px solid rgba(25, 135, 84, 0.1) !important;
    }

    .transition-all { transition: all 0.2s; }
    
    .btn-outline-success:hover {
        background-color: #198754;
        color: white;
        transform: scale(1.05);
    }

    /* Modal Backdrop Blur */
    .modal-backdrop.show {
        backdrop-filter: blur(4px);
        background-color: rgba(0,0,0,0.3);
    }
</style>
@endsection