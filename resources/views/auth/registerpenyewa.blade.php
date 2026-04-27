@extends('layouts.apptamu')

@section('title','Registrasi Penyewa')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5 col-sm-11">
        <div class="card card-outline card-success">
            <div class="card-header text-center">
                <h4 class="text-success font-weight-bold">Registrasi Penyewa</h4>
                <small class="text-muted">Daftar sebagai anggota</small>
            </div>

            <div class="card-body">

                {{-- ALERT ERROR --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('penyewa.register.post') }}">
                    @csrf

                    <div class="form-group mb-3">
                        <label>Nama Lengkap</label>
                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            value="{{ old('nama') }}"
                            required
                        >
                    </div>

                    <div class="form-group mb-3">
                        <label>Username</label>
                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            value="{{ old('username') }}"
                            required
                        >
                    </div>

                    <div class="form-group mb-3">
                        <label>No HP</label>
                        <input
                            type="text"
                            name="noHp"
                            class="form-control"
                            value="{{ old('noHp') }}"
                            required
                        >
                    </div>

                    <div class="form-group mb-3">
                        <label>Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group mb-4">
                        <label>Konfirmasi Password</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-user-plus"></i> Daftar
                    </button>
                </form>
            </div>

            <div class="card-footer text-center">
                <small>
                    Sudah punya akun?
                    <a href="{{ route('penyewa.login') }}">Login Penyewa</a>
                </small>
            </div>
        </div>
    </div>
</div>
@endsection