@extends('admin.layouts.app')

@section('title', 'Report Kinerja')

@section('content')

<div class="container mt-4">

    <h3 class="mb-4">📊 Report Kinerja Guru</h3>

    {{-- SUMMARY --}}
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card text-white bg-primary p-3">
                <h6>Rata-rata Nilai</h6>
                <h3>{{ $avgAll }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success p-3">
                <h6>Terbaik</h6>
                <h5>{{ $best->name ?? '-' }}</h5>
                <small>{{ round($best->avg_score ?? 0,2) }}</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-danger p-3">
                <h6>Terburuk</h6>
                <h5>{{ $worst->name ?? '-' }}</h5>
                <small>{{ round($worst->avg_score ?? 0,2) }}</small>
            </div>
        </div>

    </div>

    {{-- TABLE --}}
    <div class="card p-3">

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Rank</th>
                    <th>Nama</th>
                    <th>Rata-rata Nilai</th>
                    <th>Total Assessment</th>
                </tr>
            </thead>

            <tbody>
                @foreach($data as $i => $row)
                    <tr
                        @if($i == 0) class="table-success"
                        @elseif($i == count($data)-1) class="table-danger"
                        @endif
                    >
                        <td>{{ $i+1 }}</td>
                        <td>{{ $row->name }}</td>
                        <td>{{ round($row->avg_score,2) }}</td>
                        <td>{{ $row->total_assessment }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</div>

@endsection