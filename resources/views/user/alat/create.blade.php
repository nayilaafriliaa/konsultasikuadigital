@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Tambah Alat</h4>

    <form action="{{ route('user.master.alat.store') }}" method="POST">
        @csrf
        @include('user.alat._form')

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('user.master.alat.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection