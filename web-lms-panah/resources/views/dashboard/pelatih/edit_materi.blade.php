@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-lg rounded-5 overflow-hidden bg-white">
                <div class="card-header bg-dark text-white p-4 border-0">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i> Perbarui Materi: {{ $materi->judul }}</h5>
                </div>
                <form action="{{ route('materi.update', $materi->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body p-4 p-md-5">
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Judul Materi</label>
                                <input type="text" name="judul" class="form-control premium-input" value="{{ $materi->judul }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Target Atlet</label>
                                <select name="level_target" class="form-select premium-input">
                                    <option value="Pemula" {{ $materi->level_target == 'Pemula' ? 'selected' : '' }}>Pemula</option>
                                    <option value="Menengah" {{ $materi->level_target == 'Menengah' ? 'selected' : '' }}>Menengah</option>
                                    <option value="Mahir" {{ $materi->level_target == 'Mahir' ? 'selected' : '' }}>Mahir</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Minggu Pelaksanaan</label>
                                <input type="number" name="minggu_ke" class="form-control premium-input" value="{{ $materi->minggu_ke }}" required>
                            </div>
                            <div class="col-12">
                                <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Isi Materi</label>
                                <textarea name="deskripsi" class="form-control premium-input" rows="10" required>{{ $materi->deskripsi }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Link Video YouTube</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-danger"><i class="bi bi-youtube"></i></span>
                                    <input type="url" name="video_url" class="form-control premium-input" value="{{ $materi->video_url }}">
                                </div>
                            </div>

                            {{-- Update PDF --}}
                            <div class="col-md-6">
                                <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Ganti Modul PDF (Opsional)</label>
                                <input type="file" name="pdf" class="form-control premium-input" accept=".pdf">
                                @if($materi->pdf_path)
                                    <small class="text-success fw-bold d-block mt-1"><i class="bi bi-file-check"></i> File Terpasang: {{ Str::limit($materi->pdf_path, 20) }}</small>
                                @endif
                            </div>

                            {{-- Update Gambar --}}
                            <div class="col-md-6">
                                <label class="extra-small fw-black text-muted text-uppercase tracking-widest mb-1">Ganti Foto Lampiran (Opsional)</label>
                                <input type="file" name="gambar" class="form-control premium-input" accept="image/*">
                                @if($materi->thumbnail)
                                    <small class="text-primary fw-bold d-block mt-1"><i class="bi bi-image"></i> Gambar Saat Ini Terpasang</small>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light p-4 d-flex justify-content-between border-0">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary rounded-pill px-4 fw-bold">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .premium-input { border: 1px solid #eef0f2; background-color: #fcfdfe; padding: 0.8rem 1rem; border-radius: 12px; transition: all 0.2s; }
    .premium-input:focus { border-color: #0d6efd; box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.05); }
    .extra-small { font-size: 0.65rem; }
    .fw-black { font-weight: 800; }
</style>
@endsection