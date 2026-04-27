@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Detail Kondisi</h4>

    <div class="card">
        <div class="card-body">
            <table class="table">
                <tr>
                    <th width="200">Nama Kondisi</th>
                    <td>{{ $kondisi->namaKondisi }}</td>
                </tr>
                <tr>
                    <th>Dibuat</th>
                    <td>{{ $kondisi->created_at }}</td>
                </tr>
            </table>

            <a href="{{ route('user.master.kondisi.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection