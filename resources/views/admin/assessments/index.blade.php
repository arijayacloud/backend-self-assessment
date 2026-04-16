@extends('admin.layouts.app')

@section('content')

<div class="container mt-4">

    <h4>Approval Assessment</h4>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>Nama</th>
                <th>Nilai</th>
                <th>Status</th>
                <th>Approved By</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($data as $a)
            <tr>
                <td>{{ $a->user->name }}</td>
                <td>{{ $a->total_score }}</td>

                <td>
                    <span class="badge 
                        {{ $a->status == 'submitted' ? 'bg-warning' : 
                           ($a->status == 'approved' ? 'bg-success' : 'bg-danger') }}">
                        {{ $a->status }}
                    </span>
                </td>

                <td>
                    {{ $a->approver->name ?? '-' }}
                </td>

                <td>
                    @if($a->status == 'submitted')

                        <form method="POST" action="/admin/assessments/{{ $a->id }}/approve" style="display:inline;">
                            @csrf
                            <button class="btn btn-success btn-sm">Approve</button>
                        </form>

                        <form method="POST" action="/admin/assessments/{{ $a->id }}/reject" style="display:inline;">
                            @csrf
                            <button class="btn btn-danger btn-sm">Reject</button>
                        </form>

                    @else
                        <span class="text-muted">Selesai</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</div>

@endsection