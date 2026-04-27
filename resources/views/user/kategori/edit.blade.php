@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Edit Kategori</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('user.master.kategori.update',$kategori->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Kategori</label>
                    <input type="text" name="namaKategori"
                           value="{{ $kategori->namaKategori }}"
                           class="form-control" required>
                </div>

                <button class="btn btn-success">Update</button>
                <a href="{{ route('user.master.kategori.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection