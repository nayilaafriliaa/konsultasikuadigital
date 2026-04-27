@extends('layouts.appuser')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h5>Detail Komentar</h5>
        </div>
        <div class="card-body">

            <p><strong>Artikel:</strong> {{ $komentar->artikel->judul ?? '-' }}</p>
            <p><strong>Pengirim:</strong>
                {{ $komentar->user->nama ?? $komentar->penyewa->nama ?? 'Anonim' }}
            </p>
            <p><strong>Komentar:</strong></p>
            <div class="border p-2 mb-3">{{ $komentar->isi }}</div>

            <hr>
            <h6>Balasan</h6>

            @forelse ($komentar->replies as $reply)
                <div class="border p-2 mb-2">
                    <strong>{{ $reply->user->nama ?? 'Admin' }}</strong>
                    <small class="text-muted">({{ $reply->created_at->diffForHumans() }})</small>
                    <p class="mb-0">{{ $reply->isi }}</p>
                </div>
            @empty
                <p class="text-muted">Belum ada balasan</p>
            @endforelse

            <a href="{{ route('user.komentar.index') }}"
               class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>

</div>
@endsection