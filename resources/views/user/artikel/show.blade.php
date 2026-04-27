@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Detail Artikel</h4>

    <div class="card">
        <div class="card-body">
            <h5>{{ $artikel->judul }}</h5>
            <p class="text-muted">{{ $artikel->created_at->format('d-m-Y') }}</p>

            @if($artikel->gambar)
                <img src="{{ asset('uploads/artikel/'.$artikel->gambar) }}" class="img-fluid mb-3" width="300">
            @endif

            <p>{{ $artikel->isi }}</p>

            <a href="{{ route('user.artikel.index') }}" class="btn btn-secondary mt-3">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection