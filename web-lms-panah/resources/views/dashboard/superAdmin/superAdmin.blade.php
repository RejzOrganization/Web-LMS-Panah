@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4 text-primary"><i class="bi bi-shield-lock-fill me-2"></i>Panel Super Admin</h2>

    {{-- 1. TABEL PENDING APPROVAL --}}
    <div class="card shadow-sm border-0 mb-5 rounded-4 overflow-hidden">
        <div class="card-header bg-warning text-dark fw-bold px-4 py-3">
            <i class="bi bi-clock-history me-2"></i> Menunggu Persetujuan Pendaftaran
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nama</th>
                            <th>Role</th>
                            <th>Dokumen</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingUsers as $u)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold">{{ $u->name }}</span><br>
                                <small class="text-muted">{{ $u->email }}</small>
                            </td>
                            <td><span class="badge bg-secondary">{{ strtoupper($u->role) }}</span></td>
                            <td>
                                <a href="{{ asset($u->document_path) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                </a>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.approve', $u->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success px-3 fw-bold">Terima</button>
                                </form>
                                <form action="{{ route('admin.reject', $u->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-danger px-3 fw-bold">Tolak</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Tidak ada permintaan pendaftaran baru.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 2. NAVIGASI DATA TERDAFTAR --}}
    <ul class="nav nav-tabs border-0" id="myTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active fw-bold px-4" data-bs-toggle="tab" data-bs-target="#atlet">Data Atlet</button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-bold px-4" data-bs-toggle="tab" data-bs-target="#pelatih">Data Pelatih</button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-bold px-4" data-bs-toggle="tab" data-bs-target="#admin">Data Admin</button>
        </li>
    </ul>

    <div class="tab-content card border-0 shadow-sm rounded-bottom-4 rounded-end-4 bg-white p-3">
        {{-- TAB ATLET --}}
        <div class="tab-pane fade show active" id="atlet">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama Atlet</th>
                            <th>NISN</th>
                            <th>Level</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allAtlet as $atlet)
                        <tr>
                            <td>{{ $atlet->name }}</td>
                            <td>{{ $atlet->nisn ?? '-' }}</td>
                            <td><span class="badge bg-light text-primary border border-primary">{{ $atlet->level }}</span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary px-2" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $atlet->id }}">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                                <a href="{{ route('profile.index', $atlet->id) }}" class="btn btn-sm btn-warning px-2">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('superadmin.user.destroy', $atlet->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus atlet ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger px-2"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TAB PELATIH --}}
        <div class="tab-pane fade" id="pelatih">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama Pelatih</th>
                            <th>Email</th>
                            <th>No. Telp</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allPelatih as $p)
                        <tr>
                            <td>{{ $p->name }}</td>
                            <td>{{ $p->email }}</td>
                            <td>{{ $p->phone ?? '-' }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary px-2" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $p->id }}">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                                <a href="{{ route('profile.index', $p->id) }}" class="btn btn-sm btn-warning px-2">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('superadmin.user.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pelatih ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger px-2"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TAB ADMIN --}}
        <div class="tab-pane fade" id="admin">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama Admin</th>
                            <th>Email</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allAdmin as $adm)
                        <tr>
                           <td>{{ $adm->name }}</td>
                            <td>{{ $adm->email }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary px-2" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $adm->id }}">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                                <a href="{{ route('profile.index', $adm->id) }}" class="btn btn-sm btn-warning px-2">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('superadmin.user.destroy', $adm->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus admin ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger px-2"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- 3. MODAL DETAIL USER --}}
@php 
    $fullList = $allAtlet->merge($allPelatih)->merge($allAdmin);
@endphp

@foreach($fullList as $user)
<div class="modal fade" id="modalDetail{{ $user->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-person-vcard me-2"></i>Detail Profil User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    @if($user->avatar)
                        <img src="{{ asset('uploads/avatars/'.$user->avatar) }}?v={{ time() }}" class="rounded-circle shadow-sm mb-2" style="width: 100px; height: 100px; object-fit: cover;">
                    @else
                        <i class="bi bi-person-circle display-1 text-primary"></i>
                    @endif
                    <h4 class="fw-bold mb-0 mt-2">{{ $user->name }}</h4>
                    <span class="badge bg-light text-primary border border-primary mt-1">{{ strtoupper($user->role) }}</span>
                </div>

                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between border-0 px-0">
                        <span class="text-muted small">Email</span><span class="fw-bold small">{{ $user->email }}</span>
                    </div>
                    @if($user->role == 'atlet')
                        <div class="list-group-item d-flex justify-content-between border-0 px-0">
                            <span class="text-muted small">NISN</span><span class="fw-bold text-primary small">{{ $user->nisn ?? '-' }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between border-0 px-0">
                            <span class="text-muted small">Tingkatan</span><span class="fw-bold small">{{ $user->level }}</span>
                        </div>
                    @elseif($user->role == 'pelatih')
                        <div class="list-group-item d-flex justify-content-between border-0 px-0">
                            <span class="text-muted small">Nomor HP</span><span class="fw-bold text-success small">{{ $user->phone ?? '-' }}</span>
                        </div>
                    @endif
                </div>

                @if($user->document_path)
                <hr>
                <div class="mt-3">
                    <label class="form-label fw-bold small text-muted">Berkas Pendaftaran:</label>
                    <a href="{{ asset($user->document_path) }}" target="_blank" class="btn btn-outline-danger w-100 fw-bold btn-sm mb-2">
                        <i class="bi bi-file-pdf me-1"></i> Buka Berkas PDF
                    </a>
                </div>
                @endif

                @if($user->role == 'atlet')
                    @if($user->file_cedera)
                        <a href="{{ asset($user->file_cedera) }}" target="_blank" class="btn btn-outline-warning w-100 fw-bold btn-sm mb-2">
                            <i class="bi bi-heart-pulse me-1"></i> Riwayat Cedera
                        </a>
                    @endif
                    @if($user->file_prestasi)
                        <a href="{{ asset($user->file_prestasi) }}" target="_blank" class="btn btn-outline-success w-100 fw-bold btn-sm">
                            <i class="bi bi-trophy me-1"></i> Sertifikat Prestasi
                        </a>
                    @endif
                @endif
            </div>
            <div class="modal-footer border-0 p-3">
                <button type="button" class="btn btn-secondary w-100 rounded-pill fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach

<style>
    .nav-tabs .nav-link { color: #6c757d; border: none; }
    .nav-tabs .nav-link.active { color: #0d6efd; border-bottom: 3px solid #0d6efd; background: transparent; }
    .table-responsive { max-height: 400px; overflow-y: auto; }
</style>
@endsection