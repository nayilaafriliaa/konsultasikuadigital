@extends('layouts.apptamu')

@section('title', 'Detail Artikel')

@section('content')

<div class="row">
    <div class="col-md-8">

        <div class="card">

            {{-- Gambar --}}
            <img 
                src="{{ $artikel->gambar ? asset('uploads/artikel/'.$artikel->gambar) : asset('dist/img/photo1.png') }}" 
                class="card-img-top"
                style="height:300px; object-fit:cover;"
            >

            <div class="card-body">

                {{-- Judul --}}
                <h3>{{ $artikel->judul }}</h3>

                {{-- Info --}}
                <p class="text-muted">
                    Kategori: {{ $artikel->kategori->nama ?? 'Tanpa Kategori' }} |
                    Tanggal: {{ $artikel->created_at->format('d M Y') }}
                </p>

                <hr>

                {{-- Isi --}}
                <p>
                    {{ $artikel->isi }}
                </p>

                <hr>

                {{-- Tombol kembali --}}
                <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">
                    Kembali
                </a>

            </div>
        </div>

    </div>

    @include('layouts.tamu.sidebar')
</div>

@endsection