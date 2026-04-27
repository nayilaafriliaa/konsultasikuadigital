@extends('layouts.appuser')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h5>Balas Komentar</h5>
        </div>
        <div class="card-body">

            <form action="{{ route('user.komentar.store') }}" method="POST">
                @csrf

                <input type="hidden" name="parent_id" value="{{ $komentar->id }}">
                <input type="hidden" name="artikel_id" value="{{ $komentar->artikel_id }}">

                <div class="mb-3">
                    <label>Komentar Asli</label>
                    <div class="border p-2">
                        {{ $komentar->isi }}
                    </div>
                </div>

                <div class="mb-3">
                    <label>Balasan</label>
                    <textarea name="isi" rows="4"
                              class="form-control" required></textarea>
                </div>

                <button class="btn btn-primary">Kirim Balasan</button>
                <a href="{{ route('user.komentar.index') }}"
                   class="btn btn-secondary">Batal</a>
            </form>

        </div>
    </div>

</div>
@endsection