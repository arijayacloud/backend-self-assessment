@extends('admin.layouts.app')

@section('title', 'Assessment')

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm p-3">

    <h5 class="mb-3">Daftar Assessment</h5>

    <table class="table table-bordered">

        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Status</th>
                <th width="120">Detail</th>
            </tr>
        </thead>

        <tbody>
        @foreach($assessments as $a)
            <tr>
                <td>{{ $a->user->name ?? '-' }}</td>
                <td>{{ $a->user->email ?? '-' }}</td>

                <td>
                    <span class="badge
                        @if($a->status == 'approved') bg-success
                        @elseif($a->status == 'rejected') bg-danger
                        @else bg-warning text-dark
                        @endif
                    ">
                        {{ $a->status }}
                    </span>
                </td>

                <td>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#detail{{ $a->id }}">
                        Detail
                    </button>
                </td>
            </tr>

            <!-- DETAIL -->
            <tr class="collapse" id="detail{{ $a->id }}">
                <td colspan="4">

                    <table class="table">
                        @foreach($a->details as $d)
                            <tr>
                                <td>{{ $d->criteria->name ?? '-' }}</td>
                                <td width="100">{{ $d->score }}</td>
                            </tr>
                        @endforeach
                    </table>

                    @if($a->status == 'submitted')
                    <div class="d-flex gap-2">
                        <form method="POST" action="/admin/assessments/{{ $a->id }}/approve">
                            @csrf
                            <button class="btn btn-success btn-sm">Approve</button>
                        </form>

                        <form method="POST" action="/admin/assessments/{{ $a->id }}/reject">
                            @csrf
                            <button class="btn btn-danger btn-sm">Reject</button>
                        </form>
                    </div>
                    @endif

                </td>
            </tr>

        @endforeach
        </tbody>

    </table>

</div>

@endsection