@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    <h2 class="fw-bold mb-4 text-primary fs-3 fs-md-2">
        <i class="bi bi-shield-lock-fill me-2"></i>Panel Super Admin
    </h2>

    {{-- 1. TABEL PENDING APPROVAL --}}
    <div class="card shadow-sm border-0 mb-5 rounded-4 overflow-hidden">
        <div class="card-header bg-warning text-dark fw-bold px-4 py-3 border-0">
            <i class="bi bi-clock-history me-2"></i> Menunggu Persetujuan
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 700px;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">User</th>
                            <th>Role</th>
                            <th>Dokumen</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingUsers as $u)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $u->name }}</div>
                                <small class="text-muted d-block text-truncate" style="max-width: 200px;">{{ $u->email }}</small>
                            </td>
                            <td><span class="badge bg-secondary rounded-pill px-3">{{ strtoupper($u->role) }}</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-info rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $u->id }}">
                                    <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                </button>
                            </td>
                            <td class="text-center px-4">
                                <div class="d-flex justify-content-center gap-2">
                                    <form action="{{ route('admin.approve', $u->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm">Terima</button>
                                    </form>
                                    <form action="{{ route('admin.reject', $u->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-danger rounded-pill px-3 fw-bold shadow-sm">Tolak</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-check2-circle display-4 d-block mb-2 opacity-25"></i>
                                Tidak ada permintaan pendaftaran baru.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 2. NAVIGASI DATA TERDAFTAR (Responsive Tab) --}}
    <div class="nav-scroller mb-0">
        <ul class="nav nav-tabs border-0 flex-nowrap flex-md-wrap overflow-auto" id="myTab" role="tablist" style="scrollbar-width: none; -ms-overflow-style: none;">
            <li class="nav-item">
                <button class="nav-link active fw-bold px-4 text-nowrap" data-bs-toggle="tab" data-bs-target="#atlet">Data Atlet</button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold px-4 text-nowrap" data-bs-toggle="tab" data-bs-target="#pelatih">Data Pelatih</button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold px-4 text-nowrap" data-bs-toggle="tab" data-bs-target="#admin">Data Admin</button>
            </li>
        </ul>
    </div>

    <div class="tab-content card border-0 shadow-sm rounded-bottom-4 rounded-end-4 bg-white p-2 p-md-3">
        {{-- TAB ATLET --}}
        <div class="tab-pane fade show active" id="atlet">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 600px;">
                    <thead class="bg-faint">
                        <tr>
                            <th class="ps-3">Nama</th>
                            <th>NISN</th>
                            <th>Level</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allAtlet as $atlet)
                        <tr>
                            <td class="ps-3 fw-medium">{{ $atlet->name }}</td>
                            <td><code>{{ $atlet->nisn ?? '-' }}</code></td>
                            <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3">{{ $atlet->level }}</span></td>
                            <td class="text-center">
                                <div class="btn-group border rounded-pill overflow-hidden shadow-sm bg-white">
                                    <button class="btn btn-white btn-sm px-2 text-primary border-end" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $atlet->id }}">
                                        <i class="bi bi-info-circle"></i>
                                    </button>
                                    <a href="{{ route('profile.index', $atlet->id) }}" class="btn btn-white btn-sm px-2 text-warning border-end">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('superadmin.user.destroy', $atlet->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus atlet ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-white btn-sm px-2 text-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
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
                <table class="table table-hover align-middle mb-0" style="min-width: 600px;">
                    <thead>
                        <tr>
                            <th class="ps-3">Nama</th>
                            <th>Email</th>
                            <th>No. Telp</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allPelatih as $p)
                        <tr>
                            <td class="ps-3 fw-medium">{{ $p->name }}</td>
                            <td><small>{{ $p->email }}</small></td>
                            <td><span class="text-success fw-bold">{{ $p->phone ?? '-' }}</span></td>
                            <td class="text-center">
                                <div class="btn-group border rounded-pill overflow-hidden shadow-sm bg-white">
                                    <button class="btn btn-white btn-sm px-2 text-primary border-end" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $p->id }}"><i class="bi bi-info-circle"></i></button>
                                    <a href="{{ route('profile.index', $p->id) }}" class="btn btn-white btn-sm px-2 text-warning border-end"><i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('superadmin.user.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pelatih ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-white btn-sm px-2 text-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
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
                <table class="table table-hover align-middle mb-0" style="min-width: 500px;">
                    <thead>
                        <tr>
                            <th class="ps-3">Nama</th>
                            <th>Email</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allAdmin as $adm)
                        <tr>
                            <td class="ps-3 fw-medium">{{ $adm->name }}</td>
                            <td><small>{{ $adm->email }}</small></td>
                            <td class="text-center">
                                <div class="btn-group border rounded-pill overflow-hidden shadow-sm bg-white">
                                    <button class="btn btn-white btn-sm px-2 text-primary border-end" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $adm->id }}"><i class="bi bi-info-circle"></i></button>
                                    <a href="{{ route('profile.index', $adm->id) }}" class="btn btn-white btn-sm px-2 text-warning border-end"><i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('superadmin.user.destroy', $adm->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus admin ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-white btn-sm px-2 text-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- 3. MODAL DETAIL USER (Updated to use split columns) --}}
@php $fullList = $pendingUsers->merge($allAtlet)->merge($allPelatih)->merge($allAdmin); @endphp
@foreach($fullList as $user)
<div class="modal fade" id="modalDetail{{ $user->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm-res">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold small text-uppercase tracking-widest"><i class="bi bi-person-vcard me-2"></i>Detail User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    @if($user->avatar)
                        <img src="{{ asset('uploads/avatars/'.$user->avatar) }}?v={{ time() }}" class="rounded-circle shadow border border-4 border-light mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                    @else
                        <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 100px; height: 100px;">
                            <i class="bi bi-person-fill display-4"></i>
                        </div>
                    @endif
                    <h4 class="fw-black text-dark mb-1">{{ $user->name }}</h4>
                    <span class="badge bg-dark rounded-pill px-3 py-2 extra-small">{{ strtoupper($user->role) }}</span>
                </div>

                <div class="p-3 bg-light rounded-4 mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Email</span><span class="fw-bold small text-dark text-truncate ms-2">{{ $user->email }}</span>
                    </div>
                    @if($user->role == 'atlet')
                        <div class="d-flex justify-content-between mb-2 border-top pt-2"><span class="text-muted small">NISN</span><span class="fw-bold text-primary small">{{ $user->nisn ?? '-' }}</span></div>
                        <div class="d-flex justify-content-between mb-2 border-top pt-2"><span class="text-muted small">Tingkatan</span><span class="fw-bold small text-dark">{{ $user->level }}</span></div>
                    @elseif($user->role == 'pelatih')
                        <div class="d-flex justify-content-between border-top pt-2"><span class="text-muted small">WhatsApp</span><span class="fw-bold text-success small">{{ $user->phone ?? '-' }}</span></div>
                    @endif
                </div>

                {{-- DOKUMEN (Mapping ke kolom database baru) --}}
                <div class="d-grid gap-2">
                    @if($user->role == 'atlet')
                        @if($user->file_foto_3x4_atlet)<a href="{{ asset($user->file_foto_3x4_atlet) }}" target="_blank" class="btn btn-outline-dark btn-sm">Foto 3x4</a>@endif
                        @if($user->file_kk_atlet)<a href="{{ asset($user->file_kk_atlet) }}" target="_blank" class="btn btn-outline-dark btn-sm">Kartu Keluarga</a>@endif
                        @if($user->file_kartu_pelajar)<a href="{{ asset($user->file_kartu_pelajar) }}" target="_blank" class="btn btn-outline-dark btn-sm">Kartu Pelajar</a>@endif
                        @if($user->file_sertifikat_kejuaraan)<a href="{{ asset($user->file_sertifikat_kejuaraan) }}" target="_blank" class="btn btn-outline-dark btn-sm">Sertifikat</a>@endif
                        @if($user->file_foto_kejuaraan)<a href="{{ asset($user->file_foto_kejuaraan) }}" target="_blank" class="btn btn-outline-dark btn-sm">Foto Kejuaraan</a>@endif
                    @elseif($user->role == 'pelatih')
                        @if($user->file_foto_3x4_pelatih)<a href="{{ asset($user->file_foto_3x4_pelatih) }}" target="_blank" class="btn btn-outline-dark btn-sm">Foto 3x4</a>@endif
                        @if($user->file_kk_pelatih)<a href="{{ asset($user->file_kk_pelatih) }}" target="_blank" class="btn btn-outline-dark btn-sm">Kartu Keluarga</a>@endif
                        @if($user->file_ktp)<a href="{{ asset($user->file_ktp) }}" target="_blank" class="btn btn-outline-dark btn-sm">KTP</a>@endif
                        @if($user->file_sertifikat_pelatih)<a href="{{ asset($user->file_sertifikat_pelatih) }}" target="_blank" class="btn btn-outline-dark btn-sm">Sertifikat Pelatih</a>@endif
                        @if($user->file_daftar_prestasi)<a href="{{ asset($user->file_daftar_prestasi) }}" target="_blank" class="btn btn-outline-dark btn-sm">Daftar Prestasi</a>@endif
                    @endif
                </div>
            </div>
            <div class="modal-footer border-0 p-3 bg-light bg-opacity-50">
                <button type="button" class="btn btn-secondary w-100 rounded-pill fw-bold" data-bs-dismiss="modal">Tutup Detail</button>
            </div>
        </div>
    </div>
</div>
@endforeach

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .fw-black { font-weight: 800; }
    .bg-faint { background-color: #fafbfc; }
    .extra-small { font-size: 0.65rem; letter-spacing: 1px; }
    .nav-tabs .nav-link { color: #64748b; border: none; padding: 1rem 1.5rem; transition: all 0.3s; }
    .nav-tabs .nav-link.active { color: #0d6efd; border-bottom: 4px solid #0d6efd; background: white; }
    .table-responsive { max-height: 500px; overflow-y: auto; }
    .btn-white { background: #fff; border: none; }
    .btn-white:hover { background: #f1f5f9; }
    @media (max-width: 768px) { .nav-tabs .nav-link { padding: 0.8rem 1rem; font-size: 0.85rem; } .modal-sm-res { margin: 10px; } }
    .nav-scroller::-webkit-scrollbar { display: none; }
</style>
@endsection