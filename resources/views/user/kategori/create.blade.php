@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Tambah Kategori</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('user.master.kategori.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Nama Kategori</label>
                    <input type="text" name="namaKategori" class="form-control" required>
                </div>

                <button class="btn btn-success">Simpan</button>
                <a href="{{ route('user.master.kategori.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection