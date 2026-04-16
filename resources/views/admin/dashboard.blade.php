@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="row">

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Total User</h6>
            <h3>{{ $totalUser }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Approved</h6>
            <h3>{{ $approved }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Pending</h6>
            <h3>{{ $pending }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Avg Score</h6>
            <h3>{{ number_format($avgScore, 2) }}</h3>
        </div>
    </div>

</div>

@endsection