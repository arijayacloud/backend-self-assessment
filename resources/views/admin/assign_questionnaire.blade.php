@extends('admin.layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif


<div class="container mt-4">

    <h4>Assign Questionnaire</h4>

    <form method="POST" action="/admin/questionnaires/assign">
        @csrf

        {{-- ================= USER SELECT ================= --}}

        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Pilih Guru / Karyawan</span>
                <button type="button" class="btn btn-sm btn-secondary" id="select-all">
                    Pilih Semua
                </button>
            </div>

            <div class="card-body">
                <select name="user_ids[]"
                    id="select-users"
                    class="form-control"
                    multiple
                    required>

                    @foreach($users as $u)
                    <option value="{{ $u->id }}"
                        {{ in_array($u->id, $assignedToday) ? 'disabled' : '' }}>
                        {{ $u->name }}
                        {{ in_array($u->id, $assignedToday) ? '(Sudah hari ini)' : '' }}
                    </option>
                    @endforeach

                </select>
            </div>
        </div>


        {{-- ================= QUESTIONNAIRE ================= --}}
        <div class="card p-3">

            <h5>Questionnaire</h5>

            @foreach($categories as $cat)

            <div class="mb-3">

                {{-- CATEGORY HEADER --}}
                <div class="bg-dark text-white p-2 rounded">
                    {{ $cat->name }}
                </div>

                {{-- QUESTION LIST --}}
                <div class="border p-2">

                    @forelse($cat->questionnaires as $q)
                    <div class="form-check">
                        <input class="form-check-input"
                            type="checkbox"
                            name="questionnaires[]"
                            value="{{ $q->id }}"
                            id="q{{ $q->id }}">

                        <label class="form-check-label" for="q{{ $q->id }}">
                            {{ $q->name }}

                            <span class="badge {{ $q->type === 'positive' ? 'bg-success' : 'bg-danger' }}">
                                {{ $q->type }}
                            </span>

                            <span class="badge bg-secondary">
                                weight: {{ $q->weight }}
                            </span>
                        </label>
                    </div>
                    @empty
                    <small class="text-muted">Tidak ada data</small>
                    @endforelse

                </div>
            </div>

            @endforeach

        </div>

        {{-- ================= SUBMIT ================= --}}
        <div class="mt-3">
            <button class="btn btn-primary w-100">
                Assign Questionnaire
            </button>
        </div>

    </form>

</div>

<script>
    $(document).ready(function() {
        $('#select-users').select2({
            placeholder: "Pilih satu atau lebih guru",
            allowClear: true,
            width: '100%'
        });
    });

    $('#select-all').click(function() {
        let allValues = [];

        $('#select-users option').each(function() {
            allValues.push($(this).val());
        });

        $('#select-users').val(allValues).trigger('change');
    });
</script>

@endsection