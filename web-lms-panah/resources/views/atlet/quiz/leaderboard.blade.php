@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    {{-- HEADER KONSISTEN --}}
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 mb-md-5 gap-3">
        <div>
            <h2 class="fw-bold text-primary mb-1 tracking-tight">
                <i class="bi bi-trophy-fill me-2 text-warning"></i>Leaderboard
            </h2>
            <p class="text-muted small mb-0">Peringkat atlet dengan skor terbaik pada kuis ini.</p>
        </div>

        <a href="{{ auth()->user()->role == 'pelatih' ? route('pelatih.quiz.index') : route('quiz.atlet') }}" 
           class="btn btn-light rounded-pill px-4 fw-bold border shadow-sm btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- KONTEN LEADERBOARD --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-soft rounded-4 overflow-hidden bg-white">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="min-width: 600px;">
                            <thead>
                                <tr class="bg-light bg-opacity-50">
                                    <th class="ps-4 py-3 border-0 text-muted extra-small fw-bold" style="width: 100px;">RANKING</th>
                                    <th class="py-3 border-0 text-muted extra-small fw-bold">NAMA ATLET</th>
                                    <th class="py-3 border-0 text-muted extra-small fw-bold text-center">SKOR TERBAIK</th>
                                    <th class="py-3 border-0 text-muted extra-small fw-bold text-end pe-4">WAKTU SELESAI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($leaderboard as $i => $item)
                                <tr class="{{ Auth::id() == $item->user_id ? 'bg-primary-subtle' : '' }}">
                                    <td class="ps-4">
                                        @if($i == 0) <span class="fs-3">🥇</span>
                                        @elseif($i == 1) <span class="fs-3">🥈</span>
                                        @elseif($i == 2) <span class="fs-3">🥉</span>
                                        @else <span class="fw-bold text-muted ms-2">{{ $i + 1 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle p-2 me-3 d-none d-md-block border border-white shadow-sm">
                                                <i class="bi bi-person text-primary"></i>
                                            </div>
                                            <div>
                                                <span class="fw-bold text-dark d-block fs-6">{{ $item->user->name }}</span>
                                                @if(Auth::id() == $item->user_id)
                                                    <span class="badge bg-primary rounded-pill" style="font-size: 0.55rem; letter-spacing: 0.5px;">PERINGKAT ANDA</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="fw-black text-primary fs-5">{{ number_format($item->score, 0) }}</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="text-muted small fw-medium">
                                            <span class="d-block">{{ \Carbon\Carbon::parse($item->finished_at)->translatedFormat('d M Y') }}</span>
                                            <span class="extra-small opacity-75">{{ \Carbon\Carbon::parse($item->finished_at)->format('H:i') }} WIB</span>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <div class="py-4">
                                            <i class="bi bi-info-circle display-4 opacity-25"></i>
                                            <p class="mt-3 fw-bold small">Belum ada atlet yang menyelesaikan kuis ini.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 p-3 bg-primary bg-opacity-10 rounded-4 border border-primary border-opacity-10 text-center">
                <p class="mb-0 small text-primary fw-medium">
                    <i class="bi bi-info-circle-fill me-2"></i> Papan peringkat diperbarui secara otomatis setiap ada penyelesaian kuis baru.
                </p>
            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .fw-black { font-weight: 800; }
    .tracking-tight { letter-spacing: -0.025em; }
    .extra-small { font-size: 0.65rem; letter-spacing: 1px; }
    .shadow-soft { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important; border: 1px solid rgba(0, 0, 0, 0.03) !important; }
    .bg-primary-subtle { background-color: #eef4ff !important; }
    .table tbody tr { transition: all 0.2s; }
    .table tbody tr:hover { background-color: rgba(13, 110, 253, 0.02); }
</style>
@endsection