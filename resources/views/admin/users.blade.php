@extends('admin.layouts.app')

@section('title', 'User Management')

@section('content')

<div class="card shadow-sm p-3">

    <div class="d-flex justify-content-between mb-3">
        <h5>Daftar User</h5>
        <a href="/admin/users/create" class="btn btn-primary">+ Tambah</a>
    </div>

    <table class="table table-bordered">

        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th width="120">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge 
                        @if($user->role == 'admin') bg-primary
                        @elseif($user->role == 'kepsek') bg-success
                        @else bg-warning text-dark
                        @endif
                    ">
                        {{ $user->role }}
                    </span>
                </td>

                <td>
                    <a href="/admin/users/{{ $user->id }}/edit" class="btn btn-sm btn-warning">Edit</a>

                    <form action="/admin/users/{{ $user->id }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Hapus user?')" class="btn btn-sm btn-danger">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</div>

@endsection