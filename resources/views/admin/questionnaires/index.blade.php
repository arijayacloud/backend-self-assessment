@extends('admin.layouts.app')

@section('content')

<div class="container mt-4">

    <h4>Management Questionnaire</h4>

    {{-- FORM TAMBAH --}}
    <div class="card p-3 mb-3">
        <form method="POST" action="/admin/questionnaires">
            @csrf

            <div class="row">

                <div class="col-md-3">
                    <input type="text" name="name" class="form-control" placeholder="Nama Question">
                </div>

                <div class="col-md-2">
                    <select name="type" class="form-control">
                        <option value="positive">Positive</option>
                        <option value="negative">Negative</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="number" name="weight" class="form-control" placeholder="Weight">
                </div>

                <div class="col-md-3">
                    <select name="category_id" class="form-control">
                        <option value="">Kategori</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Tambah</button>
                </div>

            </div>
        </form>
    </div>

    {{-- TABLE --}}
    <div class="card p-3">

        <table class="table table-bordered align-middle">

            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Type</th>
                    <th>Weight</th>
                    <th>Status</th>
                    <th width="200">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($data as $q)
                <tr>

                    <td>{{ $q->name }}</td>

                    <td>{{ $q->category->name ?? '-' }}</td>

                    <td>
                        <span class="badge {{ $q->type === 'positive' ? 'bg-success' : 'bg-danger' }}">
                            {{ $q->type }}
                        </span>
                    </td>

                    <td>{{ $q->weight }}</td>

                    {{-- 🔥 STATUS + TOGGLE --}}
                    <td>
                        <form method="POST" action="/admin/questionnaires/{{ $q->id }}/toggle">
                            @csrf

                            <button type="submit" class="btn btn-sm 
                                {{ $q->is_active ? 'btn-info' : 'btn-secondary' }}">

                                {{ $q->is_active ? 'Active' : 'Inactive' }}

                            </button>
                        </form>
                    </td>

                    {{-- 🔧 ACTIONS --}}
                    <td class="d-flex gap-1">

                        {{-- EDIT --}}
                        <button class="btn btn-warning btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal{{ $q->id }}">
                            Edit
                        </button>

                        {{-- DELETE --}}
                        <form method="POST" action="/admin/questionnaires/{{ $q->id }}">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus data?')">
                                Delete
                            </button>
                        </form>

                    </td>

                </tr>

                {{-- 🔥 MODAL EDIT --}}
                <div class="modal fade" id="editModal{{ $q->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <form method="POST" action="/admin/questionnaires/{{ $q->id }}/update">
                                @csrf

                                <div class="modal-header">
                                    <h5>Edit Question</h5>
                                </div>

                                <div class="modal-body">

                                    <input type="text"
                                           name="name"
                                           value="{{ $q->name }}"
                                           class="form-control mb-2">

                                    <select name="type" class="form-control mb-2">
                                        <option value="positive" {{ $q->type == 'positive' ? 'selected' : '' }}>
                                            Positive
                                        </option>
                                        <option value="negative" {{ $q->type == 'negative' ? 'selected' : '' }}>
                                            Negative
                                        </option>
                                    </select>

                                    <input type="number"
                                           name="weight"
                                           value="{{ $q->weight }}"
                                           class="form-control mb-2">

                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-primary">Save</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>

                @endforeach
            </tbody>

        </table>

    </div>

</div>

@endsection