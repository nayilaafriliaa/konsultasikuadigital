@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Detail Kategori</h4>

    <div class="card">
        <div class="card-body">
            <table class="table">
                <tr>
                    <th width="200">Nama Kategori</th>
                    <td>{{ $kategori->namaKategori }}</td>
                </tr>
                <tr>
                    <th>Dibuat</th>
                    <td>{{ $kategori->created_at }}</td>
                </tr>
            </table>

            <a href="{{ route('user.master.kategori.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection