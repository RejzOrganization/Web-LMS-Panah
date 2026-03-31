@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Kelola Jadwal</h5>
        </div>

        <div class="card-body">

            {{-- ALERT --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORM TAMBAH --}}
            <form action="{{ route('jadwal.store') }}" method="POST" class="mb-4">
                @csrf
                <div class="row g-2">

                    <div class="col-md-2">
                        <input type="number" name="pertemuan_ke" class="form-control rounded-3" placeholder="Pertemuan" required>
                    </div>

                    <div class="col-md-2">
                        <select name="hari" class="form-select rounded-3">
                            <option>Senin</option>
                            <option>Selasa</option>
                            <option>Rabu</option>
                            <option>Kamis</option>
                            <option>Jumat</option>
                            <option>Sabtu</option>
                            <option>Minggu</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <input type="date" name="tanggal" class="form-control rounded-3" required>
                    </div>

                    <div class="col-md-2">
                        <input type="time" name="waktu_awal" class="form-control rounded-3" required>
                    </div>

                    <div class="col-md-2">
                        <input type="time" name="waktu_akhir" class="form-control rounded-3" required>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary w-100 rounded-3 fw-bold">Tambah</button>
                    </div>

                </div>
            </form>

            {{-- TABEL --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Pertemuan</th>
                            <th>Hari</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwals as $j)
                        <tr>
                            <td><span class="badge bg-primary">{{ $j->pertemuan_ke }}</span></td>
                            <td>{{ $j->hari }}</td>
                            <td>{{ $j->tanggal }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $j->waktu_awal }} - {{ $j->waktu_akhir }}
                                </span>
                            </td>
                            <td class="text-center">

                                {{-- BUTTON EDIT --}}
                                <button 
                                    class="btn btn-warning btn-sm rounded-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $j->id }}">
                                    Edit
                                </button>

                                {{-- DELETE --}}
                                <form action="{{ route('jadwal.delete', $j->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm rounded-3">Hapus</button>
                                </form>

                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="editModal{{ $j->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0 shadow">

                                    <form action="{{ route('jadwal.update', $j->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header bg-warning text-white rounded-top-4">
                                            <h5 class="modal-title fw-bold">Edit Jadwal</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <div class="mb-2">
                                                <label class="fw-semibold">Pertemuan</label>
                                                <input type="number" name="pertemuan_ke" class="form-control rounded-3" value="{{ $j->pertemuan_ke }}">
                                            </div>

                                            <div class="mb-2">
                                                <label class="fw-semibold">Hari</label>
                                                <select name="hari" class="form-select rounded-3">
                                                    <option {{ $j->hari == 'Senin' ? 'selected' : '' }}>Senin</option>
                                                    <option {{ $j->hari == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                                                    <option {{ $j->hari == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                                                    <option {{ $j->hari == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                                                    <option {{ $j->hari == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                                                    <option {{ $j->hari == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                                                    <option {{ $j->hari == 'Minggu' ? 'selected' : '' }}>Minggu</option>
                                                </select>
                                            </div>

                                            <div class="mb-2">
                                                <label class="fw-semibold">Tanggal</label>
                                                <input type="date" name="tanggal" class="form-control rounded-3" value="{{ $j->tanggal }}">
                                            </div>

                                            <div class="row">
                                                <div class="col">
                                                    <label class="fw-semibold">Mulai</label>
                                                    <input type="time" name="waktu_awal" class="form-control rounded-3" value="{{ $j->waktu_awal }}">
                                                </div>
                                                <div class="col">
                                                    <label class="fw-semibold">Selesai</label>
                                                    <input type="time" name="waktu_akhir" class="form-control rounded-3" value="{{ $j->waktu_akhir }}">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                                            <button class="btn btn-warning rounded-3 fw-bold">Update</button>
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
    </div>

</div>
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        confirmButtonColor: '#3085d6'
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: '{{ session('error') }}',
        confirmButtonColor: '#d33'
    });
</script>
@endif

@if ($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Validasi Gagal',
        html: `{!! implode('<br>', $errors->all()) !!}`,
        confirmButtonColor: '#d33'
    });
</script>
@endif
@endsection