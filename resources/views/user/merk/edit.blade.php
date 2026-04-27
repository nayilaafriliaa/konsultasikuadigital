@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Edit Merk</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('user.master.merk.update',$merk->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Merk</label>
                    <input type="text"
                           name="namaMerk"
                           value="{{ $merk->namaMerk }}"
                           class="form-control"
                           required>
                </div>

                <button class="btn btn-success">Update</button>
                <a href="{{ route('user.master.merk.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection