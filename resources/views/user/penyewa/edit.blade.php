@extends('layouts.appuser')

@section('title','Edit Penyewa')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h4>Edit Penyewa</h4>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">

                <form action="{{ route('user.master.penyewa.update', $penyewa->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                               value="{{ $penyewa->nama }}" required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control"
                               value="{{ $penyewa->username }}" required>
                    </div>

                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control"
                               value="{{ $penyewa->no_hp }}" required>
                    </div>

                    <button class="btn btn-primary">Update</button>
                    <a href="{{ route('user.master.penyewa.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection