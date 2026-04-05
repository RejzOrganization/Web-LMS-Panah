@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-primary">Manajemen Berita</h2>
            <p class="text-muted">Kelola seluruh pengumuman untuk halaman utama.</p>
        </div>
        <button class="btn btn-primary fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBerita">
            <i class="bi bi-plus-lg me-1"></i> Buat Berita Baru
        </button>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li><i class="bi bi-exclamation-triangle me-2"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    @php $beritas = \App\Models\Berita::with('user')->latest()->get(); @endphp

    @if($beritas->isEmpty())
        <div class="card shadow-sm border-0 p-5 text-center bg-white rounded-4">
            <div class="py-4">
                <i class="bi bi-newspaper display-1 text-primary opacity-25"></i>
                <h5 class="mt-3 fw-bold">Belum Ada Berita</h5>
                <p class="text-muted">Mulai isi homepage dengan informasi terbaru.</p>
            </div>
        </div>
    @else
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Gambar</th>
                            <th>Judul & Konten</th>
                            <th>Penulis</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($beritas as $b)
                        <tr>
                            <td class="ps-4">
                                @if($b->gambar)
                                    <img src="{{ asset('uploads/berita/' . $b->gambar) }}" class="rounded shadow-sm" style="width: 80px; height: 50px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded text-center" style="width: 80px; height: 50px; line-height: 50px;"><i class="bi bi-image"></i></div>
                                @endif
                            </td>
                            <td>
                                <h6 class="fw-bold mb-0">{{ $b->judul }}</h6>
                                <small class="text-muted">{{ Str::limit($b->isi, 60) }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $b->user->name }}</span></td>
                            <td class="text-center pe-4">
                                {{-- Tombol Edit --}}
                                <button class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#modalEditBerita{{ $b->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                {{-- Tombol Hapus --}}
                                <form action="{{ route('berita.destroy', $b->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-berita"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        {{-- MODAL EDIT BERITA --}}
                        <div class="modal fade" id="modalEditBerita{{ $b->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <div class="modal-header border-0 p-4 pb-0">
                                        <h5 class="modal-title fw-bold">Edit Berita</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('berita.update', $b->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <div class="modal-body p-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Judul Berita</label>
                                                <input type="text" name="judul" class="form-control" value="{{ $b->judul }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Isi Berita</label>
                                                <textarea name="isi" class="form-control" rows="6" required>{{ $b->isi }}</textarea>
                                            </div>
                                            <div class="mb-0">
                                                <label class="form-label fw-bold">Ganti Gambar (Opsional)</label>
                                                <input type="file" name="gambar" class="form-control" accept="image/*">
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 p-4 pt-0">
                                            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning px-4 fw-bold">Update Berita</button>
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
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="modal-title fw-bold">Buat Berita Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Berita</label>
                        <input type="text" name="judul" class="form-control" placeholder="Input judul berita" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Isi Berita</label>
                        <textarea name="isi" class="form-control" rows="6" placeholder="Tulis konten berita..." required></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Gambar (Opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">Terbitkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-delete-berita').forEach(button => {
        button.addEventListener('click', function(e) {
            const form = this.closest('form');
            Swal.fire({
                title: 'Hapus Berita?',
                text: "Berita ini akan hilang dari sistem!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) { form.submit(); }
            });
        });
    });
</script>
@endsection