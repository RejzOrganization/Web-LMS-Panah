@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- Header Page --}}
    <div class="mb-4">
        <h2 class="fw-bold text-primary mb-1"><i class="bi bi-calendar-week me-2"></i>Manajemen Jadwal</h2>
        <p class="text-muted">Atur dan kelola waktu latihan memanah untuk para atlet Anda.</p>
    </div>

    {{-- Card Form Tambah Jadwal --}}
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header bg-white border-0 py-3">
            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Jadwal Latihan Baru</h6>
        </div>
        <div class="card-body pt-0">
            <form action="{{ route('jadwal.store') }}" method="POST" id="formJadwal">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-2">
                        <label class="small fw-bold text-secondary mb-1">Pertemuan Ke-</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-light text-muted"><i class="bi bi-hash"></i></span>
                            <input type="number" name="pertemuan_ke" class="form-control rounded-end-3 border-light bg-light" placeholder="1" required>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label class="small fw-bold text-secondary mb-1">Hari</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-light text-muted"><i class="bi bi-calendar-day"></i></span>
                            <select name="hari" class="form-select rounded-end-3 border-light bg-light">
                                @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                                    <option value="{{ $hari }}">{{ $hari }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label class="small fw-bold text-secondary mb-1">Tanggal</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-light text-muted"><i class="bi bi-calendar3"></i></span>
                            <input type="date" name="tanggal" class="form-control rounded-end-3 border-light bg-light" required>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label class="small fw-bold text-secondary mb-1">Jam Mulai</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-light text-muted"><i class="bi bi-clock"></i></span>
                            <input type="time" name="waktu_awal" id="waktu_awal" class="form-control rounded-end-3 border-light bg-light" required>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label class="small fw-bold text-secondary mb-1">Jam Selesai</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-light text-muted"><i class="bi bi-clock-fill"></i></span>
                            <input type="time" name="waktu_akhir" id="waktu_akhir" class="form-control rounded-end-3 border-light bg-light" required>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 rounded-3 fw-bold shadow-sm py-2">
                            <i class="bi bi-plus-lg me-1"></i> Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Card Daftar Jadwal --}}
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-list-stars me-2 text-primary"></i>Daftar Jadwal Tersimpan</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary small text-uppercase">
                        <tr>
                            <th class="ps-4 py-3">Pertemuan</th>
                            <th>Hari & Tanggal</th>
                            <th>Alokasi Waktu</th>
                            <th class="text-center pe-4">Aksi</th>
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
                                <div class="text-muted small">{{ \Carbon\Carbon::parse($j->tanggal)->translatedFormat('d F Y') }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border fw-medium px-3 py-2">
                                    <i class="bi bi-clock me-1 text-warning"></i> {{ $j->waktu_awal }} - {{ $j->waktu_akhir }}
                                </span>
                            </td>
                            <td class="text-center pe-4">
                                <div class="btn-group shadow-sm rounded-3 overflow-hidden border">
                                    <button class="btn btn-white btn-sm px-3 border-end" data-bs-toggle="modal" data-bs-target="#editModal{{ $j->id }}">
                                        <i class="bi bi-pencil-square text-warning"></i>
                                    </button>
                                    <form action="{{ route('jadwal.delete', $j->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-white btn-sm px-3 btn-hapus">
                                            <i class="bi bi-trash3 text-danger"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="editModal{{ $j->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                                    <div class="modal-header bg-warning border-0 py-3">
                                        <h5 class="modal-title fw-bold text-white"><i class="bi bi-pencil-square me-2"></i>Edit Jadwal</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('jadwal.update', $j->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body p-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold small text-muted">Sesi Pertemuan</label>
                                                <input type="number" name="pertemuan_ke" class="form-control rounded-3" value="{{ $j->pertemuan_ke }}" required>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">Hari</label>
                                                    <select name="hari" class="form-select rounded-3">
                                                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                                                            <option value="{{ $hari }}" {{ $j->hari == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">Tanggal</label>
                                                    <input type="date" name="tanggal" class="form-control rounded-3" value="{{ $j->tanggal }}" required>
                                                </div>
                                            </div>
                                            <div class="row g-3 mt-1">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">Mulai</label>
                                                    <input type="time" name="waktu_awal" class="form-control rounded-3" value="{{ $j->waktu_awal }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">Selesai</label>
                                                    <input type="time" name="waktu_akhir" class="form-control rounded-3" value="{{ $j->waktu_akhir }}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light border-0 p-3">
                                            <button type="button" class="btn btn-secondary px-4 rounded-pill border-0" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning px-4 rounded-pill fw-bold shadow-sm text-white border-0">Update Jadwal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <i class="bi bi-calendar-x display-4 text-muted opacity-25"></i>
                                <h6 class="text-muted fw-bold mt-2">Belum ada jadwal yang tersedia</h6>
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
                confirmButtonColor: '#0d6efd'
            });
        }
    });

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#0d6efd',
            timer: 2500
        });
    @endif

    @if(session('error') || $errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            html: '{!! session('error') ?? "Periksa kembali data yang Anda masukkan." !!}',
            confirmButtonColor: '#dc3545'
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
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>

<style>
    .bg-primary-subtle { background-color: #eef4ff !important; }
    .shadow-soft { box-shadow: 0 0.75rem 1.5rem rgba(18, 38, 63, 0.03); }
    .input-group-text { border-right: none; }
    .form-control, .form-select { border-left: none; }
    .form-control:focus, .form-select:focus {
        background-color: #fff;
        border-color: #dee2e6;
        box-shadow: none;
        outline: none;
    }
    .table thead th { border-top: none; }
    .btn-white { background: #fff; border: none; }
    .btn-white:hover { background: #f8f9fa; }
</style>
@endsection