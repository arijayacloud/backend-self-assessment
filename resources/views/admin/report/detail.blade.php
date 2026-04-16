@extends('admin.layouts.app')

@section('title', 'Detail Report')

@section('content')

<div class="container mt-4">

    <h4>Detail Kinerja</h4>

    {{-- INFO --}}
    <div class="card p-3 mb-3">
        <h5>{{ $latest->user->name }}</h5>
        <p>Status: {{ $latest->status }}</p>
        <h3>Nilai Akhir: {{ $totalScore }}</h3>
    </div>

    {{-- TABLE --}}
    <div class="card p-3">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Kriteria</th>
                    <th>Type</th>
                    <th>Bobot</th>
                    <th>Nilai</th>
                    <th>Final Score</th>
                </tr>
            </thead>

            <tbody>
                @foreach($details as $d)
                <tr>
                    <td>{{ $d['name'] }}</td>

                    <td>
                        <span class="badge 
                            {{ $d['type'] == 'positive' ? 'bg-success' : 'bg-danger' }}">
                            {{ $d['type'] }}
                        </span>
                    </td>

                    <td>{{ $d['weight'] }}</td>
                    <td>{{ $d['score'] }}</td>
                    <td>{{ $d['final_score'] }}</td>
                    <td>
                        <a href="/admin/report/{{ $row->id }}" class="btn btn-sm btn-primary">
                            Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection