@extends('admin.layouts.app')

@section('content')

<div class="container mt-4">

    <h4>Tracking Assignment Guru</h4>

    <table class="table table-bordered">

        <thead class="table-dark">
            <tr>
                <th>Guru</th>
                <th>Assigned</th>
                <th>Completed</th>
                <th>Progress</th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $u)

            @php
                $progress = $u->total_assigned > 0
                    ? ($u->completed_assigned / $u->total_assigned) * 100
                    : 0;
            @endphp

            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->total_assigned }}</td>
                <td>{{ $u->completed_assigned }}</td>
                <td>
                    <div class="progress">
                        <div class="progress-bar" style="width: {{ $progress }}%;">
                            {{ round($progress) }}%
                        </div>
                    </div>
                </td>
            </tr>

            @endforeach
        </tbody>

    </table>

</div>

@endsection