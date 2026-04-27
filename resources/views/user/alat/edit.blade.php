@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Edit Alat</h4>

    <form action="{{ route('user.master.alat.update', $alat->id) }}" method="POST">
        @csrf
        @method('PUT')

        @include('user.alat._form')

        <button class="btn btn-warning">Update</button>
        <a href="{{ route('user.master.alat.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection