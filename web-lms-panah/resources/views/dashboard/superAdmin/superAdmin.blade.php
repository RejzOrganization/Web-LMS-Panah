@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Panel Super Admin</h2>

    {{-- Tabel Pending Approval --}}
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-warning text-dark fw-bold">Menunggu Persetujuan</div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Role</th>
                        <th>Dokumen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingUsers as $u)
                    <tr>
                        <td>{{ $u->name }} <br> <small>{{ $u->email }}</small></td>
                        <td><span class="badge bg-secondary">{{ strtoupper($u->role) }}</span></td>
                        <td>
                            <a href="{{ asset($u->document_path) }}" target="_blank" class="btn btn-sm btn-outline-info">Lihat PDF</a>
                        </td>
                        <td>
                            <form action="{{ route('admin.approve', $u->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success">Setujui</button>
                            </form>
                            <form action="{{ route('admin.reject', $u->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-danger">Tolak</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Navigasi Tab untuk Data Atlet/Pelatih --}}
    <ul class="nav nav-tabs" id="myTab" role="tablist">s
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#atlet">Data Atlet</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#pelatih">Data Pelatih</button></li>
    </ul>
    <div class="tab-content border border-top-0 p-3 bg-white">
        <div class="tab-pane fade show active" id="atlet">
            @foreach($allAtlet as $atlet) <li>{{ $atlet->name }} ({{ $atlet->level }})</li> @endforeach
        </div>
        <div class="tab-pane fade" id="pelatih">
            @foreach($allPelatih as $p) <li>{{ $p->name }}</li> @endforeach
        </div>
    </div>
</div>
@endsection