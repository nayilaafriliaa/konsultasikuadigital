@extends('layouts.appuser')

@section('content')
<div class="content p-2">
    <div class="container-fluid">

        <div class="d-flex justify-content-between mb-3">
            <h4>Tambah Artikel</h4>
            <a href="{{ route('user.artikel.index') }}" class="btn btn-secondary btn-sm">
                ← Kembali
            </a>
        </div>

        {{-- ERROR VALIDATION --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ERROR SESSION --}}
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <form action="{{ route('user.artikel.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Isi</label>
                        <textarea name="isi" rows="5" class="form-control" required>{{ old('isi') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label>Gambar</label>
                        <input type="file" name="gambar" class="form-control">
                    </div>

                    <button class="btn btn-primary">Simpan</button>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection