@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    {{-- Back Button --}}
    <div class="mb-4">
        <a href="{{ route('tugas.atlet') }}" class="text-decoration-none text-muted small fw-bold">
            <i class="bi bi-arrow-left me-1"></i> KEMBALI KE DAFTAR TUGAS
        </a>
    </div>

    <div class="row g-4">
        {{-- SISI KIRI: INSTRUKSI TUGAS (LEBAR DI DESKTOP) --}}
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-soft rounded-4 bg-white h-100">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-bold mb-3" style="font-size: 0.7rem;">
                                DETAIL INSTRUKSI
                            </span>
                            <h2 class="fw-black text-dark tracking-tight mb-2 fs-3 fs-md-2">{{ $tugas->judul }}</h2>
                            <div class="d-flex align-items-center text-muted small">
                                <i class="bi bi-calendar-event me-2 text-primary"></i>
                                <span>Batas waktu: <b>{{ \Carbon\Carbon::parse($tugas->deadline)->translatedFormat('d M Y, H:i') }} WIB</b></span>
                            </div>
                        </div>
                    </div>

                    <div class="task-description text-secondary lh-lg mb-5 fs-6 fs-md-5" style="text-align: justify;">
                        {!! nl2br(e($tugas->deskripsi)) !!}
                    </div>

                    @if($tugas->file)
                        <div class="p-3 p-md-4 rounded-4 border bg-light d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-white p-2 p-md-3 rounded-3 shadow-sm me-3">
                                    <i class="bi bi-file-earmark-pdf-fill text-danger fs-3"></i>
                                </div>
                                <div>
                                    <p class="mb-0 fw-bold text-dark small">Lampiran Tugas</p>
                                    <p class="mb-0 text-muted extra-small d-none d-md-block">Klik untuk mengunduh materi pendukung</p>
                                </div>
                            </div>
                            <a href="{{ asset('uploads/tugas/'.$tugas->file) }}" class="btn btn-white btn-sm rounded-pill px-4 border shadow-sm fw-bold w-100 w-sm-auto" download>
                                <i class="bi bi-download me-1"></i> Unduh
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- SISI KANAN: STATUS PENGUMPULAN --}}
        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-soft rounded-4 bg-white overflow-hidden">
                <div class="card-header bg-dark py-3 px-4">
                    <h6 class="text-white mb-0 fw-bold"><i class="bi bi-send me-2"></i>Status Pengumpulan</h6>
                </div>
                <div class="card-body p-4">
                    @if($jawaban)
                        {{-- TAMPILAN JIKA SUDAH DIKUMPULKAN --}}
                        <div class="text-center mb-4">
                            <div class="bg-success-subtle text-success d-inline-flex p-3 rounded-circle mb-3">
                                <i class="bi bi-check-all fs-2"></i>
                            </div>
                            <h5 class="fw-bold text-dark">Tugas Terkirim</h5>
                            <p class="text-muted extra-small">Dikumpulkan pada {{ \Carbon\Carbon::parse($jawaban->created_at)->translatedFormat('d M Y, H:i') }}</p>
                        </div>

                        <div class="submission-content p-3 p-md-4 rounded-4 bg-light mb-4 shadow-inner">
                            <p class="extra-small fw-bold text-muted text-uppercase mb-2">Jawaban Anda:</p>
                            <p class="text-dark small mb-3">{{ $jawaban->jawaban_text }}</p>
                            
                            @if($jawaban->file)
                                <a href="{{ asset('uploads/jawaban/'.$jawaban->file) }}" class="badge bg-white text-primary p-2 border text-decoration-none d-inline-flex align-items-center mb-2" target="_blank">
                                    <i class="bi bi-paperclip me-2"></i> Lihat Lampiran File
                                </a>
                            @endif

                            {{-- INI FIELD LINK YANG TADI HILANG --}}
                            @if($jawaban->link)
                                <div class="mt-2">
                                    <a href="{{ $jawaban->link }}" target="_blank" class="badge bg-white text-info p-2 border text-decoration-none d-inline-flex align-items-center w-100 text-truncate">
                                        <i class="bi bi-link-45deg me-2"></i> {{ $jawaban->link }}
                                    </a>
                                </div>
                            @endif
                        </div>

                        {{-- PANEL NILAI --}}
                        <div class="card border-primary bg-primary-subtle shadow-sm rounded-4 mb-2 overflow-hidden border-2">
                            <div class="card-body p-3 p-md-4">
                                <div class="row align-items-center text-center text-md-start">
                                    <div class="col-12 col-md-4 border-end-md mb-3 mb-md-0">
                                        <small class="text-muted d-block extra-small fw-bold text-uppercase">SKOR AKHIR</small>
                                        <h2 class="fw-black text-primary mb-0 display-5">{{ $jawaban->nilai ?? '-' }}</h2>
                                    </div>
                                    <div class="col-12 col-md-8 ps-md-4">
                                        <small class="text-muted d-block extra-small fw-bold text-uppercase">FEEDBACK PELATIH</small>
                                        <p class="text-dark small mb-0 fw-medium">"{{ $jawaban->komentar ?? 'Belum ada komentar dari pelatih.' }}"</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @else
                        {{-- TAMPILAN FORM KUMPUL (JIKA BELUM) --}}
                        <form method="POST" action="{{ route('tugas.kumpul') }}" enctype="multipart/form-data" id="submissionForm">
                            @csrf
                            <input type="hidden" name="tugas_id" value="{{ $tugas->id }}">

                            <div class="mb-3">
                                <label class="form-label extra-small fw-bold text-muted text-uppercase">Jawaban / Catatan</label>
                                <textarea name="jawaban_text" class="form-control premium-input" rows="4" placeholder="Tuliskan jawaban atau catatan pengerjaan kamu di sini..." required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label extra-small fw-bold text-muted text-uppercase">Upload File Pengerjaan</label>
                                <input type="file" name="file" class="form-control premium-input">
                            </div>

                            {{-- FIELD LINK (INPUT) --}}
                            <div class="mb-4">
                                <label class="form-label extra-small fw-bold text-muted text-uppercase">Tautan Video/Dokumen (Opsional)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-link-45deg"></i></span>
                                    <input type="url" name="link" class="form-control border-start-0 premium-input" placeholder="https://youtube.com/...">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm mb-2 transition-all">
                                <i class="bi bi-send-fill me-2"></i> Kumpulkan Sekarang
                            </button>
                            <p class="text-center extra-small text-muted mb-0">Pastikan semua data sudah benar.</p>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .fw-black { font-weight: 800; }
    .extra-small { font-size: 0.65rem; letter-spacing: 1px; }
    .tracking-tight { letter-spacing: -0.025em; }
    .shadow-soft { box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03), 0 2px 4px rgba(0, 0, 0, 0.02) !important; }
    .shadow-inner { box-shadow: inset 0 2px 4px rgba(0,0,0,0.03); }
    
    .premium-input { border: 1px solid #eef0f2; background-color: #fcfdfe; padding: 0.8rem 1rem; border-radius: 12px; font-size: 0.9rem; transition: 0.2s; }
    .premium-input:focus { background-color: #fff; border-color: #0d6efd; box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.05); }

    .btn-white { background-color: white; color: #334155; }
    .bg-primary-subtle { background-color: #eef4ff !important; color: #0d6efd !important; }
    
    @media (min-width: 768px) {
        .border-end-md { border-right: 1px solid rgba(13, 110, 253, 0.15); }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session("success") }}', timer: 2000, showConfirmButton: false, customClass: { popup: 'rounded-4' } });
    @endif
    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Oops!', text: '{{ session("error") }}', confirmButtonColor: '#0d6efd', customClass: { popup: 'rounded-4' } });
    @endif
</script>
@endsection