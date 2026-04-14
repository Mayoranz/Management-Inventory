@extends('layouts.kai')

@section('page_title', 'Data Akun')

@section('content')

<div class="card">
    <div class="card-body">

        {{-- FORM TAMBAH --}}
        <form method="POST" action="{{ route('admin.users.store') }}" class="mb-4">
            @csrf
            <div class="row">
                <div class="col"><input name="name" class="form-control" placeholder="Name"></div>
                <div class="col"><input name="email" class="form-control" placeholder="Email"></div>
                <div class="col">
                    <select name="role" class="form-control">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="col"><input type="password" name="password" class="form-control" placeholder="Password"></div>
                <div class="col"><button class="btn btn-primary">Tambah</button></div>
            </div>
        </form>

        {{-- TABLE --}}
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $i => $user)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                    <td class="d-flex gap-2">

                        {{-- EDIT --}}
                        <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="name" value="{{ $user->name }}">
                            <input type="hidden" name="email" value="{{ $user->email }}">
                            <input type="hidden" name="role" value="{{ $user->role }}">
                            <button class="btn btn-warning btn-sm">Edit</button>
                        </form>

                        {{-- DELETE --}}
                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $users->links() }}

    </div>
</div>

@endsection