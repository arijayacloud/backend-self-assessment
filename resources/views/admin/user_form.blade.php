@extends('admin.layouts.app')

@section('title', isset($user) ? 'Edit User' : 'Tambah User')

@section('content')

<div class="card" style="max-width:500px;">

    <h3>{{ isset($user) ? 'Edit User' : 'Tambah User' }}</h3>

    <form method="POST" action="{{ isset($user) ? '/admin/users/'.$user->id : '/admin/users' }}">
        @csrf

        @if(isset($user))
            @method('PUT')
        @endif

        <div style="margin-top:10px;">
            <label>Nama</label>
            <input type="text" name="name" value="{{ $user->name ?? '' }}">
        </div>

        <div style="margin-top:10px;">
            <label>Email</label>
            <input type="email" name="email" value="{{ $user->email ?? '' }}">
        </div>

        <div style="margin-top:10px;">
            <label>Password</label>
            <input type="password" name="password">
            <small>Kosongkan jika tidak ingin mengubah</small>
        </div>

        <div style="margin-top:10px;">
            <label>Role</label>
            <select name="role">
                <option value="guru" {{ ($user->role ?? '') == 'guru' ? 'selected' : '' }}>Guru</option>
                <option value="kepsek" {{ ($user->role ?? '') == 'kepsek' ? 'selected' : '' }}>Kepsek</option>
                <option value="admin" {{ ($user->role ?? '') == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <button type="submit" style="margin-top:20px;">Simpan</button>

    </form>

</div>

@endsection