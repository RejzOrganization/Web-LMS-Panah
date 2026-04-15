@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    {{-- Header Section --}}
    <div class="row align-items-center mb-4 mb-md-5 g-3">
        <div class="col-12 col-md-auto me-auto">
            <h2 class="fw-bold mb-1 text-primary tracking-tight text-nowrap">
                <i class="bi bi-newspaper me-2"></i>Manajemen Berita
            </h2>
            <p class="text-muted small mb-0">Kelola seluruh pengumuman untuk halaman utama klub.</p>
        </div>
        <div class="col-12 col-md-auto text-md-end">
            <button class="btn btn-primary fw-bold px-4 py-2 shadow-sm rounded-pill w-100 w-md-auto" data-bs-toggle="modal" data-bs-target="#modalTambahBerita">
                <i class="bi bi-plus-lg me-1"></i> Buat Berita Baru
            </button>
        </div>
    </div>

    {{-- Alert Section --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <ul class="mb-0 small fw-bold">
                @foreach ($errors->all() as $error)
                    <li><i class="bi bi-exclamation-triangle me-2"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 fw-bold small">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    @php $beritas = \App\Models\Berita::with('user')->latest()->get(); @endphp

    {{-- List Berita --}}
    @if($beritas->isEmpty())
        <div class="card shadow-soft border-0 p-5 text-center bg-white rounded-4">
            <div class="py-5">
                <i class="bi bi-card-checklist display-1 text-primary opacity-25"></i>
                <h5 class="mt-3 fw-bold text-dark">Belum Ada Berita</h5>
                <p class="text-muted small mx-auto" style="max-width: 300px;">Mulai isi beranda dengan informasi terbaru mengenai kegiatan Archery Club.</p>
            </div>
        </div>
    @else
        <div class="card shadow-soft border-0 rounded-4 overflow-hidden bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 850px;">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted extra-small fw-bold" style="width: 150px;">GAMBAR</th>
                            <th class="text-muted extra-small fw-bold">JUDUL & RINGKASAN</th>
                            <th class="text-muted extra-small fw-bold" style="width: 180px;">PENULIS</th>
                            <th class="text-center pe-4 text-muted extra-small fw-bold" style="width: 200px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($beritas as $b)
                        <tr>
                            <td class="ps-4">
                                @if($b->gambar)
                                    <img src="{{ asset('uploads/berita/' . $b->gambar) }}" class="rounded-3 shadow-sm border" style="width: 100px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded-3 text-center border" style="width: 100px; height: 60px; line-height: 60px;">
                                        <i class="bi bi-image text-muted opacity-50"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <h6 class="fw-bold mb-1 text-dark">{{ $b->judul }}</h6>
                                <p class="text-muted small mb-0 text-truncate" style="max-width: 450px;">{{ $b->isi }}</p>
                                @if($b->link)
                                    <small class="text-primary fw-bold"><i class="bi bi-link-45deg"></i> Link Terlampir</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 border border-primary-subtle fw-bold" style="font-size: 0.7rem;">
                                    <i class="bi bi-person me-1"></i>{{ $b->user->name }}
                                </span>
                            </td>
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-sm btn-white border shadow-sm rounded-pill px-3 fw-bold text-warning" data-bs-toggle="modal" data-bs-target="#modalEditBerita{{ $b->id }}">
                                        <i class="bi bi-pencil-square"></i> <span class="d-none d-lg-inline">Edit</span>
                                    </button>
                                    <form action="{{ route('berita.destroy', $b->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-white border shadow-sm rounded-pill px-3 fw-bold text-danger btn-delete-berita">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- MODAL EDIT BERITA --}}
                        <div class="modal fade" id="modalEditBerita{{ $b->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
                                    <div class="modal-header bg-dark text-white border-0 p-4">
                                        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Berita</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('berita.update', $b->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <div class="modal-body p-4 p-md-5">
                                            <div class="mb-3">
                                                <label class="form-label extra-small fw-bold text-muted text-uppercase">Judul Berita</label>
                                                <input type="text" name="judul" class="form-control premium-input" value="{{ $b->judul }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label extra-small fw-bold text-muted text-uppercase">Konten Berita</label>
                                                <textarea name="isi" class="form-control premium-input" rows="6" required>{{ $b->isi }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label extra-small fw-bold text-muted text-uppercase">Tautan Luar / Link (Opsional)</label>
                                                <input type="url" name="link" class="form-control premium-input" value="{{ $b->link }}" placeholder="https://example.com">
                                            </div>
                                            <div class="mb-0">
                                                <label class="form-label extra-small fw-bold text-muted text-uppercase">Ganti Gambar (Opsional)</label>
                                                <input type="file" name="gambar" class="form-control premium-input" accept="image/*">
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 p-4 pt-0">
                                            <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

{{-- MODAL TAMBAH BERITA --}}
<div class="modal fade" id="modalTambahBerita" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-lg me-2 text-primary"></i>Buat Berita Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4 p-md-5">
                    <div class="mb-3">
                        <label class="form-label extra-small fw-bold text-muted text-uppercase">Judul Berita</label>
                        <input type="text" name="judul" class="form-control premium-input" placeholder="Masukkan judul..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label extra-small fw-bold text-muted text-uppercase">Isi Konten</label>
                        <textarea name="isi" class="form-control premium-input" rows="6" placeholder="Tuliskan detail berita..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label extra-small fw-bold text-muted text-uppercase">Tautan Luar / Link (Opsional)</label>
                        <input type="url" name="link" class="form-control premium-input" placeholder="https://example.com">
                    </div>
                    <div class="mb-0">
                        <label class="form-label extra-small fw-bold text-muted text-uppercase">Gambar Berita</label>
                        <input type="file" name="gambar" class="form-control premium-input" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow">Terbitkan Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .tracking-tight { letter-spacing: -0.025em; }
    .extra-small { font-size: 0.65rem; letter-spacing: 1px; }
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; border: 1px solid rgba(0, 0, 0, 0.03) !important; }
    
    @media (min-width: 768px) {
        .text-nowrap { white-space: nowrap !important; }
    }

    .premium-input { border: 1px solid #eef0f2; background-color: #fcfdfe; padding: 0.8rem 1rem; border-radius: 12px; transition: 0.2s; font-size: 0.95rem; }
    .premium-input:focus { background-color: #fff; border-color: #0d6efd; box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.05); outline: none; }
    .btn-white { background-color: #fff; }
    .btn-white:hover { background-color: #f8fafc; }
    .bg-primary-subtle { background-color: #eef4ff !important; color: #0d6efd !important; }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-delete-berita').forEach(button => {
        button.addEventListener('click', function(e) {
            const form = this.closest('form');
            Swal.fire({
                title: 'Hapus Berita?',
                text: "Berita ini tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: { popup: 'rounded-4' }
            }).then((result) => { if (result.isConfirmed) form.submit(); });
        });
    });
</script>
@endsection