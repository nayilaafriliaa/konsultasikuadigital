@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Detail Merk</h4>

    <div class="card">
        <div class="card-body">
            <table class="table">
                <tr>
                    <th width="200">Nama Merk</th>
                    <td>{{ $merk->namaMerk }}</td>
                </tr>
                <tr>
                    <th>Dibuat</th>
                    <td>{{ $merk->created_at }}</td>
                </tr>
            </table>

            <a href="{{ route('user.master.merk.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection