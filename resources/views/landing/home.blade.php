@extends('layouts.apptamu')

@section('title', 'Home')

@section('content')

<div class="row">

    <div class="col-md-8">

        {{-- Hero --}}
        <div class="jumbotron">
            <h3>Sewa Alat Mudah & Cepat</h3>
            <p>Temukan berbagai alat terbaik untuk kebutuhan Anda</p>
        </div>

        {{-- Artikel --}}
        <div class="row">

            @forelse($artikel as $a)
            <div class="col-md-6">
                <div class="card mb-3">

                    {{-- Gambar --}}
                    <img 
                        src="{{ $a->gambar 
                            ? asset('uploads/artikel/'.$a->gambar) 
                            : asset('dist/img/photo1.png') }}" 
                        class="card-img-top"
                        style="height:200px; object-fit:cover;"
                    >

                    <div class="card-body">

                        {{-- Judul --}}
                        <h5>{{ $a->judul }}</h5>

                        {{-- Isi singkat --}}
                        <p>
                            {{ \Illuminate\Support\Str::limit($a->isi, 100) }}
                        </p>

                        {{-- Link detail --}}
                        <a href="{{ route('detailartikel', $a->id) }}" 
                           class="btn btn-primary btn-sm">
                            Baca Selengkapnya
                        </a>

                    </div>
                </div>
            </div>

            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        Belum ada artikel tersedia
                    </div>
                </div>
            @endforelse

        </div>

    </div>

    {{-- Sidebar --}}
    @include('layouts.tamu.sidebar')

</div>

@endsection