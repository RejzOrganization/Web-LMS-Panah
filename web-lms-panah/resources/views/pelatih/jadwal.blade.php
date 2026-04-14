@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- 1. Header Page (Standard Konsisten) --}}
    <div class="mb-5">
        <h2 class="fw-bold text-dark mb-1 tracking-tight">
            <i class="bi bi-calendar-week text-primary me-2"></i>Manajemen Jadwal
        </h2>
        <p class="text-muted small">Atur dan kelola waktu latihan memanah untuk para atlet Anda secara sistematis.</p>
    </div>

    {{-- 2. Card Form Tambah Jadwal --}}
    <div class="card border-0 shadow-soft rounded-4 mb-5 bg-white overflow-hidden">
        <div class="card-header bg-dark text-white py-3 px-4 border-0">
            <h6 class="fw-bold mb-0 small text-uppercase tracking-widest"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Sesi Baru</h6>
        </div>
        <div class="card-body p-4 p-md-5">
            <form action="{{ route('jadwal.store') }}" method="POST" id="formJadwal">
                @csrf
                <div class="row g-4 align-items-end">
                    <div class="col-md-2">
                        <label class="extra-small fw-bold text-muted text-uppercase mb-1">Pertemuan #</label>
                        <input type="number" name="pertemuan_ke" class="form-control premium-input" placeholder="1" required>
                    </div>

                    <div class="col-md-2">
                        <label class="extra-small fw-bold text-muted text-uppercase mb-1">Hari</label>
                        <select name="hari" class="form-select premium-input">
                            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                                <option value="{{ $hari }}">{{ $hari }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="extra-small fw-bold text-muted text-uppercase mb-1">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control premium-input" required>
                    </div>

                    <div class="col-md-2">
                        <label class="extra-small fw-bold text-muted text-uppercase mb-1">Jam Mulai</label>
                        <input type="time" name="waktu_awal" id="waktu_awal" class="form-control premium-input" required>
                    </div>

                    <div class="col-md-2">
                        <label class="extra-small fw-bold text-muted text-uppercase mb-1">Jam Selesai</label>
                        <input type="time" name="waktu_akhir" id="waktu_akhir" class="form-control premium-input" required>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2-5 fw-bold shadow-sm transition-all">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- 3. Card Daftar Jadwal --}}
    <div class="card border-0 shadow-soft rounded-4 overflow-hidden bg-white">
        <div class="card-header bg-white py-4 px-4 border-bottom">
            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-list-stars me-2 text-primary"></i>Jadwal Tersimpan</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4 py-3 border-0">SESI</th>
                            <th class="border-0">HARI & TANGGAL</th>
                            <th class="border-0">ALOKASI WAKTU</th>
                            <th class="text-center pe-4 border-0">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwals as $j)
                        <tr>
                            <td class="ps-4">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-bold">
                                    #{{ $j->pertemuan_ke }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $j->hari }}</div>
                                <div class="text-muted extra-small">{{ \Carbon\Carbon::parse($j->tanggal)->translatedFormat('d F Y') }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border fw-medium px-3 py-2 rounded-pill shadow-sm">
                                    <i class="bi bi-clock me-1 text-warning"></i> 
                                    {{ date('H:i', strtotime($j->waktu_awal)) }} - {{ date('H:i', strtotime($j->waktu_akhir)) }}
                                </span>
                            </td>
                            <td class="text-center pe-4">
                                <div class="btn-group shadow-sm rounded-pill overflow-hidden border">
                                    <button class="btn btn-white btn-sm px-3 border-end" data-bs-toggle="modal" data-bs-target="#editModal{{ $j->id }}">
                                        <i class="bi bi-pencil-square text-warning"></i>
                                    </button>
                                    <form action="{{ route('jadwal.delete', $j->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-white btn-sm px-3 btn-hapus">
                                            <i class="bi bi-trash3 text-danger"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- MODAL EDIT JADWAL --}}
                        <div class="modal fade" id="editModal{{ $j->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
                                    <div class="modal-header bg-dark text-white border-0 p-4">
                                        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Sesi Latihan</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('jadwal.update', $j->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-body p-4 p-md-5">
                                            <div class="mb-4">
                                                <label class="extra-small fw-bold text-muted text-uppercase mb-1">Sesi Pertemuan</label>
                                                <input type="number" name="pertemuan_ke" class="form-control premium-input" value="{{ $j->pertemuan_ke }}" required>
                                            </div>
                                            <div class="row g-3 mb-4">
                                                <div class="col-md-6">
                                                    <label class="extra-small fw-bold text-muted text-uppercase mb-1">Hari</label>
                                                    <select name="hari" class="form-select premium-input">
                                                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                                                            <option value="{{ $hari }}" {{ $j->hari == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="extra-small fw-bold text-muted text-uppercase mb-1">Tanggal</label>
                                                    <input type="date" name="tanggal" class="form-control premium-input" value="{{ $j->tanggal }}" required>
                                                </div>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="extra-small fw-bold text-muted text-uppercase mb-1">Jam Mulai</label>
                                                    <input type="time" name="waktu_awal" class="form-control premium-input" value="{{ $j->waktu_awal }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="extra-small fw-bold text-muted text-uppercase mb-1">Jam Selesai</label>
                                                    <input type="time" name="waktu_akhir" class="form-control premium-input" value="{{ $j->waktu_akhir }}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light border-0 p-4">
                                            <button type="button" class="btn btn-secondary px-4 rounded-pill fw-bold border-0" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold shadow-sm border-0">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="opacity-25 py-4">
                                    <i class="bi bi-calendar-x display-4 text-muted"></i>
                                    <h6 class="text-muted fw-bold mt-2">Belum ada jadwal yang tersedia</h6>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- SweetAlert2 Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Validasi Waktu Real-time
    document.getElementById('formJadwal').addEventListener('submit', function(e) {
        const mulai = document.getElementById('waktu_awal').value;
        const selesai = document.getElementById('waktu_akhir').value;

        if (selesai <= mulai) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Waktu Tidak Valid',
                text: 'Waktu selesai harus lebih lambat dari waktu mulai!',
                confirmButtonColor: '#0d6efd',
                customClass: { popup: 'rounded-4' }
            });
        }
    });

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#0d6efd',
            timer: 2500,
            customClass: { popup: 'rounded-4' }
        });
    @endif

    @if(session('error') || $errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            html: '{!! session('error') ?? "Periksa kembali data yang Anda masukkan." !!}',
            confirmButtonColor: '#dc3545',
            customClass: { popup: 'rounded-4' }
        });
    @endif

    document.querySelectorAll('.btn-hapus').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            Swal.fire({
                title: 'Hapus Jadwal?',
                text: "Data ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    
    .fw-black { font-weight: 800; }
    .tracking-tight { letter-spacing: -0.025em; }
    .tracking-widest { letter-spacing: 0.1em; }
    .extra-small { font-size: 0.65rem; }

    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; border: 1px solid rgba(0, 0, 0, 0.03) !important; }

    .premium-input { 
        border: 1px solid #eef0f2; 
        background-color: #fcfdfe; 
        padding: 0.8rem 1rem; 
        border-radius: 12px; 
        transition: all 0.2s ease; 
    }
    .premium-input:focus { 
        border-color: #0d6efd; 
        background-color: #fff; 
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.05); 
        outline: none;
    }

    .bg-primary-subtle { background-color: #eef4ff !important; color: #0d6efd !important; }
    .table thead th { border-top: none; }
    .btn-white { background: #fff; border: none; }
    .btn-white:hover { background: #f8f9fa; }
    .py-2-5 { padding-top: 0.65rem; padding-bottom: 0.65rem; }
    .transition-all { transition: all 0.3s ease; }
    
    .modal-backdrop.show { backdrop-filter: blur(5px); }
</style>
@endsection