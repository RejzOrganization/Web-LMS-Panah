@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-primary text-white p-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i> Edit Materi: {{ $materi->judul }}</h5>
                </div>
                <form action="{{ route('materi.update', $materi->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul Materi</label>
                            <input type="text" name="judul" class="form-control form-control-lg" value="{{ $materi->judul }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Target Level</label>
                                <select name="level_target" class="form-select">
                                    <option value="Pemula" {{ $materi->level_target == 'Pemula' ? 'selected' : '' }}>Pemula</option>
                                    <option value="Menengah" {{ $materi->level_target == 'Menengah' ? 'selected' : '' }}>Menengah</option>
                                    <option value="Mahir" {{ $materi->level_target == 'Mahir' ? 'selected' : '' }}>Mahir</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Minggu Ke</label>
                                <input type="number" name="minggu_ke" class="form-control" value="{{ $materi->minggu_ke }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Isi Materi / Penjelasan Lengkap</label>
                            <textarea name="deskripsi" class="form-control" rows="10" required>{{ $materi->deskripsi }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Link Video YouTube</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-danger"><i class="bi bi-youtube"></i></span>
                                <input type="url" name="video_url" class="form-control" value="{{ $materi->video_url }}">
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-bold">Ganti/Update Lampiran Foto (Opsional)</label>
                            @if($materi->gambar)
                                <div class="mb-3 p-2 border rounded bg-light" style="width: fit-content;">
                                    <small class="text-muted d-block mb-1">Lampiran saat ini:</small>
                                    <img src="{{ asset('uploads/materi/' . $materi->gambar) }}" class="rounded shadow-sm" style="height: 120px;">
                                </div>
                            @endif
                            <input type="file" name="gambar" class="form-control" accept="image/*">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto lampiran.</small>
                        </div>
                    </div>
                    <div class="card-footer bg-light p-3 d-flex justify-content-between">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary px-4">Batal</a>
                        <button type="submit" class="btn btn-primary fw-bold px-5 shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection