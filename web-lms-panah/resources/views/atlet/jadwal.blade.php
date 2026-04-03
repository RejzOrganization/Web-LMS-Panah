@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0 fw-bold">Jadwal Latihan</h5>
        </div>

        <div class="card-body">

            @if($jadwals->isEmpty())
                <div class="text-center text-muted py-5">
                    <h6>Belum ada jadwal tersedia</h6>
                </div>
            @else

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Pertemuan</th>
                            <th>Hari</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwals as $j)
                        <tr>
                            <td>

                                <span class="badge bg-success">
                                    {{ $j->pertemuan_ke }}
                                </span>
                            </td>
                            <td>{{ $j->hari }}</td>
                            <td>{{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $j->waktu_awal }} - {{ $j->waktu_akhir }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @endif

        </div>
    </div>

</div>
@endsection