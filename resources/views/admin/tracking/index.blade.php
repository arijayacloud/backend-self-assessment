@extends('admin.layouts.app')

@section('content')

<div class="container mt-4">

    <h4>Tracking Assignment Guru</h4>

    <form method="GET" action="{{ route('admin.tracking.index') }}" class="row mb-3">

        <div class="col-md-4">
            <input type="text"
                id="date-range"
                class="form-control"
                placeholder="Pilih rentang tanggal">
        </div>

        {{-- hidden input untuk kirim ke backend --}}
        <input type="hidden" name="start_date" id="start_date" value="{{ request('start_date') }}">
        <input type="hidden" name="end_date" id="end_date" value="{{ request('end_date') }}">

        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary me-2">Filter</button>

            <a href="{{ route('admin.tracking.index') }}" class="btn btn-secondary">
                Reset
            </a>
        </div>

    </form>

    <table class="table table-bordered">

        <thead class="table-dark">
            <tr>
                <th>Nama</th>
                <th>Total Assignment</th>
                <th>Last Assign</th>
                <th>Completed</th>
                <th>Progress</th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $u)

            @php
            $total = $u->total_assigned ?? 0;
            $completed = $u->completed_assigned ?? 0;

            $progress = $total > 0
            ? round(($completed / $total) * 100)
            : 0;

            // 🎨 WARNA DINAMIS
            if ($progress < 50) {
                $color='bg-danger' ;
                } elseif ($progress < 80) {
                $color='bg-warning' ;
                } else {
                $color='bg-success' ;
                }
                @endphp

                <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $total }}</td>
                <td>
                    @if($u->last_assigned_date)
                    {{ \Carbon\Carbon::parse($u->last_assigned_date)->translatedFormat('d M Y') }}
                    @else
                    <span class="text-muted">-</span>
                    @endif
                </td>
                <td>{{ $completed }}</td>

                <td style="width: 250px;">

                    @if($total == 0)
                    <span class="text-muted">Belum ada assignment</span>
                    @else

                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar {{ $color }}"
                            role="progressbar"
                            style="width: {{ $progress }}%;"
                            aria-valuenow="{{ $progress }}"
                            aria-valuemin="0"
                            aria-valuemax="100">

                            {{ $progress }}%
                        </div>
                    </div>

                    @endif

                </td>
                </tr>

                @endforeach
        </tbody>

    </table>

</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        flatpickr("#date-range", {
            mode: "range",
            dateFormat: "Y-m-d",
            locale: "id",
            defaultDate: [
                "{{ request('start_date') }}",
                "{{ request('end_date') }}"
            ],

            onChange: function(selectedDates, dateStr, instance) {

                if (selectedDates.length === 2) {

                    let start = instance.formatDate(selectedDates[0], "Y-m-d");
                    let end = instance.formatDate(selectedDates[1], "Y-m-d");

                    document.getElementById('start_date').value = start;
                    document.getElementById('end_date').value = end;
                }
            }
        });

    });
</script>

@endsection