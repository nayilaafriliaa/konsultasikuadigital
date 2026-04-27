@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Tambah Kondisi</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('user.master.kondisi.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Nama Kondisi</label>
                    <input type="text" name="namaKondisi" class="form-control" required>
                </div>

                <button class="btn btn-success">Simpan</button>
                <a href="{{ route('user.master.kondisi.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection