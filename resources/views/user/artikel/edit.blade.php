@extends('layouts.apptamu') {{-- atau layouts.appuser --}}

@section('title', 'Edit Artikel')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">

            {{-- ALERT ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h5>Edit Artikel</h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('user.artikel.update', $artikel->id) }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- JUDUL --}}
                        <div class="form-group mb-3">
                            <label>Judul Artikel</label>
                            <input type="text"
                                   name="judul"
                                   class="form-control"
                                   value="{{ old('judul', $artikel->judul) }}"
                                   required>
                        </div>

                        {{-- ISI --}}
                        <div class="form-group mb-3">
                            <label>Isi Artikel</label>
                            <textarea name="isi"
                                      rows="6"
                                      class="form-control"
                                      required>{{ old('isi', $artikel->isi) }}</textarea>
                        </div>

                        {{-- GAMBAR --}}
                        <div class="form-group mb-3">
                            <label>Gambar (Opsional)</label>
                            <input type="file"
                                   name="gambar"
                                   class="form-control">
                        </div>

                        {{-- PREVIEW GAMBAR --}}
                        @if ($artikel->gambar)
                            <div class="mb-3">
                                <label>Gambar Saat Ini</label><br>
                                <img src="{{ asset('uploads/artikel/'.$artikel->gambar) }}"
                                     style="max-height:200px">
                            </div>
                        @endif

                        {{-- BUTTON --}}
                        <div class="mt-4">
                            <button class="btn btn-primary">
                                Update
                            </button>

                            <a href="{{ route('user.artikel.index') }}"
                               class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection