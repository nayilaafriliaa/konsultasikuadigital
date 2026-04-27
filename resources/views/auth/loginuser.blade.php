@extends('layouts.apptamu')

@section('title','Login User')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-4 col-sm-10">
        <div class="card card-outline card-danger">
            <div class="card-header text-center">
                <h4 class="text-danger font-weight-bold">Login User</h4>
                <small class="text-muted">Pengelola Sistem</small>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('auth.user.proses') }}">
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

                    <div class="form-group mb-3">
                        <label>Password</label>
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control" 
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-danger btn-block w-100">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection