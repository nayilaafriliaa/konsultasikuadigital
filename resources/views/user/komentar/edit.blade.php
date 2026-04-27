@extends('layouts.appuser')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h5>Edit Balasan</h5>
        </div>
        <div class="card-body">

            <form action="{{ route('user.komentar.update', $komentar->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Isi Balasan</label>
                    <textarea name="isi" rows="4"
                              class="form-control" required>{{ $komentar->isi }}</textarea>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('user.komentar.index') }}"
                   class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>

</div>
@endsection