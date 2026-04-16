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
        <div class="card p-3 mb-3">
            <label class="form-label">Pilih Guru / Karyawan</label>

            <select name="user_id" class="form-control" required>
                <option value="">-- Pilih User --</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}">
                        {{ $u->name }}
                    </option>
                @endforeach
            </select>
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

@endsection