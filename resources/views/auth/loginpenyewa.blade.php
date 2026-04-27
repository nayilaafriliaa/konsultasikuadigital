@extends('layouts.apptamu')

@section('title','Login Penyewa')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-4 col-sm-10">
        <div class="card card-outline card-primary">
            <div class="card-header text-center">
                <h4 class="text-primary font-weight-bold">Login Penyewa</h4>
                <small class="text-muted">Akses Anggota</small>
            </div>

            <div class="card-body">

                {{-- ALERT ERROR --}}
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('auth.penyewa.proses') }}">
                    @csrf

                    <div class="form-group mb-3">
                        <label>Username</label>
                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            required
                            autofocus
                        >
                    </div>

                    <div class="form-group mb-4">
                        <label>Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>
            </div>

            <div class="card-footer text-center">
                <small>
                    Belum punya akun?
                    <a href="{{ route('auth.penyewa.register') }}">Daftar di sini</a>
                </small>
            </div>
        </div>
    </div>
</div>
@endsection