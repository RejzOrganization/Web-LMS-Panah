@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            <h4 class="fw-bold mb-4">Leaderboard</h4>

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Score</th>
                        <th>Waktu</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($leaderboard as $i => $item)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ number_format($item->score,2) }}</td>
                        <td>{{ $item->finished_at }}</td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection