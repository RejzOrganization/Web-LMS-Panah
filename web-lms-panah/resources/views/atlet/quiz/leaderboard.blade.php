@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- HEADER KONSISTEN --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-0">Leaderboard</h2>
            <p class="text-muted small">Peringkat atlet dengan skor terbaik pada kuis ini</p>
        </div>

        <a href="{{ auth()->user()->role == 'pelatih' 
                ? route('pelatih.quiz.index') 
                : route('quiz.atlet') }}" 
        class="btn btn-light rounded-pill px-4 fw-bold border shadow-sm btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- KONTEN LEADERBOARD (Dibuat setara lebar card quiz) --}}
    <div class="row justify-content-start">
        <div class="col-12">
            <div class="card border-0 shadow-soft rounded-4 overflow-hidden bg-white">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr class="bg-faint">
                                    <th class="ps-4 py-3 border-0 text-muted small fw-bold" style="width: 80px;">RANK</th>
                                    <th class="py-3 border-0 text-muted small fw-bold">NAMA ATLET</th>
                                    <th class="py-3 border-0 text-muted small fw-bold">SKOR</th>
                                    <th class="py-3 border-0 text-muted small fw-bold">WAKTU SELESAI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($leaderboard as $i => $item)
                                <tr class="{{ Auth::id() == $item->user_id ? 'bg-primary-subtle' : '' }}">
                                    <td class="ps-4">
                                        @if($i == 0) <span class="fs-4">🥇</span>
                                        @elseif($i == 1) <span class="fs-4">🥈</span>
                                        @elseif($i == 2) <span class="fs-4">🥉</span>
                                        @else <span class="fw-bold text-muted ms-2">{{ $i + 1 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle p-2 me-3 shadow-sm border border-white d-none d-sm-block">
                                                <i class="bi bi-person text-primary"></i>
                                            </div>
                                            <div>
                                                <span class="fw-bold text-dark d-block">{{ $item->user->name }}</span>
                                                @if(Auth::id() == $item->user_id)
                                                    <span class="badge bg-primary rounded-pill extra-small">Peringkat Anda</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-black text-primary fs-5">{{ number_format($item->score, 0) }}</span>
                                    </td>
                                    <td>
                                        <small class="text-muted fw-medium">
                                            {{ \Carbon\Carbon::parse($item->finished_at)->translatedFormat('d M Y, H:i') }} WIB
                                        </small>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-info-circle me-1"></i> Belum ada data pengerjaan untuk kuis ini.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8fafb; }
    
    .shadow-soft { 
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; 
        border: 1px solid rgba(0,0,0,0.02) !important;
    }

    .bg-faint { background-color: #fafbfc; }
    .bg-primary-subtle { background-color: #eef4ff !important; }
    
    .fw-black { font-weight: 800; }
    .extra-small { font-size: 0.65rem; }

    .table thead th {
        letter-spacing: 1px;
    }

    .table tbody tr {
        transition: background-color 0.2s ease;
    }

    /* Menghilangkan garis border terakhir agar clean */
    .table tbody tr:last-child td {
        border-bottom: 0;
    }
</style>
@endsection