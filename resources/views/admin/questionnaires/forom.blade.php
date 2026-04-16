@extends('admin.layouts.app')

@section('title', isset($item) ? 'Edit Questionnaire' : 'Tambah Questionnaire')

@section('content')

<div class="card p-3" style="max-width:500px;">

<form method="POST" action="{{ isset($item) ? '/admin/questionnaires/'.$item->id : '/admin/questionnaires' }}">
    @csrf
    @if(isset($item)) @method('PUT') @endif

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" value="{{ $item->name ?? '' }}">
    </div>

    <div class="mb-3">
        <label>Tipe</label>
        <select name="type" class="form-control">
            <option value="positive" {{ ($item->type ?? '') == 'positive' ? 'selected' : '' }}>Positive</option>
            <option value="negative" {{ ($item->type ?? '') == 'negative' ? 'selected' : '' }}>Negative</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Weight</label>
        <input type="number" name="weight" class="form-control" value="{{ $item->weight ?? 1 }}">
    </div>

    <button class="btn btn-primary">Simpan</button>

</form>

</div>

@endsection