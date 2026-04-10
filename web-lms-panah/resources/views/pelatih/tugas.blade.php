@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div>
        <h2 class="fw-bold text-primary mb-0">Manajemen Tugas</h2>
        <p class="text-muted">Kelola tugas untuk atlet</p>
    </div>
    <div class="card shadow border-0 rounded-3">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Tugas
            </button>
        </div>

        <div class="card-body">

            @if(session('success'))
                <script>
                    Swal.fire('Berhasil', '{{ session('success') }}', 'success');
                </script>
            @endif

            <form method="GET" action="{{ route('tugas.pelatih') }}" class="mb-3">
                <div class="input-group">
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control" 
                        placeholder="Cari tugas..."
                        value="{{ $search ?? '' }}"
                    >
                    <button class="btn btn-primary">
                        🔍
                    </button>
                </div>
            </form>

            {{-- LIST TUGAS --}}
            @foreach($tugas as $t)
            <div class="card mb-3 shadow-sm border-0">
                <div class="card-body">

                    <h5 class="fw-bold">{{ $t->judul }}</h5>
                    <p class="text-muted">{{ $t->deskripsi }}</p>
                    <small>Deadline: {{ $t->deadline }}</small><br>
                    <small class="text-primary">Minggu {{ $t->minggu ?? '-' }}</small>
                    @if($t->file)
                        <div class="mt-2">
                            <a href="{{ asset('uploads/tugas/'.$t->file) }}" target="_blank">
                                📎 Download File
                            </a>
                        </div>
                    @endif

                    <hr>

                    {{-- ACTION BUTTON --}}
                    <div class="d-flex gap-2 mb-3">
                        
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#edit{{ $t->id }}">
                            <i class="bi bi-pencil"></i> Edit
                        </button>

                        <form action="{{ route('tugas.delete', $t->id) }}" method="POST" class="form-delete">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-danger btn-delete">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>

                    </div>

                    {{-- MODAL EDIT --}}
                    <div class="modal fade" id="edit{{ $t->id }}">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('tugas.update', $t->id) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="modal-content">
                                    <div class="modal-header bg-warning">
                                        <h5 class="fw-bold">Edit Tugas</h5>
                                    </div>

                                    <div class="modal-body">

                                        <input type="text" name="judul" class="form-control mb-2" value="{{ $t->judul }}" required>

                                        <textarea name="deskripsi" class="form-control mb-2" required>{{ $t->deskripsi }}</textarea>

                                        <input type="date" name="deadline" class="form-control mb-2" value="{{ $t->deadline }}" required>

                                        <input type="number" name="minggu" class="form-control mb-2" value="{{ $t->minggu }}" placeholder="Minggu ke-" required>

                                        <input type="file" name="file" class="form-control mb-2">

                                        @if($t->file)
                                            <small>File lama: {{ $t->file }}</small>
                                        @endif

                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            Kembali
                                        </button>

                                        <button class="btn btn-primary">
                                            <i class="bi bi-save"></i> Update
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- PENGUMPULAN --}}
                    <h6 class="fw-bold">Pengumpulan Atlet</h6>

                    @foreach($t->pengumpulan as $p)
                    <div class="border p-2 rounded mb-2">
                        <p><b>Atlet:</b> {{ $p->user_id }}</p>
                        <p>{{ $p->jawaban_text }}</p>

                        @if($p->file)
                            <a href="{{ asset('uploads/jawaban/'.$p->file) }}" target="_blank">📎 File</a>
                        @endif

                        <p>Nilai: {{ $p->nilai ?? '-' }}</p>
                        <p>Komentar: {{ $p->komentar ?? '-' }}</p>

                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#nilai{{ $p->id }}">
                            Nilai
                        </button>
                    </div>

                    <div class="modal fade" id="nilai{{ $p->id }}">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('tugas.nilai', $p->id) }}">
                                @csrf
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5>Beri Nilai</h5>
                                    </div>
                                    <div class="modal-body">
                                        <input type="number" name="nilai" class="form-control mb-2" placeholder="Nilai">
                                        <textarea name="komentar" class="form-control" placeholder="Komentar"></textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-primary">Simpan</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
            @endforeach

        </div>
    </div>

</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('tugas.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5>Tambah Tugas</h5>
                </div>

                <div class="modal-body">

                    <input type="text" name="judul" class="form-control mb-2" placeholder="Judul" required>

                    <textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi" required></textarea>

                    <input type="date" name="deadline" class="form-control mb-2" required>

                    <input type="number" name="minggu" class="form-control mb-2" placeholder="Minggu ke-" required>

                    <input type="file" name="file" class="form-control">

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', function() {
        let form = this.closest('form');

        Swal.fire({
            title: 'Yakin?',
            text: "Tugas akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>

@endsection