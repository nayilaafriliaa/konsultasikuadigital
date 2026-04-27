@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Edit Kondisi</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('user.master.kondisi.update',$kondisi->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Kondisi</label>
                    <input type="text"
                           name="namaKondisi"
                           value="{{ $kondisi->namaKondisi }}"
                           class="form-control"
                           required>
                </div>

                <button class="btn btn-success">Update</button>
                <a href="{{ route('user.master.kondisi.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection