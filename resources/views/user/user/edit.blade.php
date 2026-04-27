@extends('layouts.appuser')

@section('title', 'Edit User')

@section('content')
<div class="card">

    <div class="card-header">
        <h5>Edit User</h5>
    </div>

    <div class="card-body">

        {{-- ERROR VALIDASI --}}
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('user.master.user.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- 🔥 WAJIB --}}
            <div class="form-group mb-2">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control"
                    value="{{ $user->nama }}" required>
            </div>

            <div class="form-group mb-2">
                <label>Username</label>
                <input type="text" name="username" class="form-control"
                    value="{{ $user->username }}" required>
            </div>

            <div class="form-group mb-2">
                <label>Password (kosongkan jika tidak diubah)</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div class="form-group mb-2">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

        </form>

    </div>
</div>
@endsection