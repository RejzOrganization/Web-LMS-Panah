@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Dashboard Guru</h3>
            <p class="text-muted">Kelola materi pembelajaran untuk murid-muridmu.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahMateri">
            <i class="bi bi-plus-lg"></i> Tambah Materi Baru
        </button>
    </div>

    <div class="row">
        @if($materiSaya->isEmpty())
            <div class="col-12 text-center py-5">
                <img src="https://illustrations.popsy.co/blue/online-registration.svg" alt="empty" style="width: 200px;" class="mb-3">
                <h5>Belum ada materi yang kamu buat.</h5>
                <p class="text-muted">Mulai dengan menekan tombol "Tambah Materi Baru".</p>
            </div>
        @else
            @foreach($materiSaya as $m)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-info text-dark">{{ $m->level_target }}</span>
                            <span class="text-muted small">Minggu ke-{{ $m->minggu_ke }}</span>
                        </div>
                        <h5 class="card-title fw-bold">{{ $m->judul }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($m->deskripsi, 100) }}</p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-3 d-flex justify-content-between">
                        <button class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i> Edit</button>
                        <form action="#" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>

<!-- Modal Tambah Materi (Simple) -->
<div class="modal fade" id="modalTambahMateri" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Buat Materi Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('materi.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Materi</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Target Level</label>
                            <select name="level_target" class="form-select">
                                <option value="SD">SD</option>
                                <option value="SMP">SMP</option>
                                <option value="SMK">SMK</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Minggu Ke</label>
                            <input type="number" name="minggu_ke" class="form-control" min="1" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Link Video (Opsional)</label>
                        <input type="url" name="video_url" class="form-control" placeholder="https://youtube.com/...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Materi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection