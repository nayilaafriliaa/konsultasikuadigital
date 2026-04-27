@extends('layouts.appuser')

@section('title','Detail Penyewa')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h4>Detail Penyewa</h4>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">

                <table class="table table-bordered">
                    <tr>
                        <th>Nama</th>
                        <td>{{ $penyewa->nama }}</td>
                    </tr>
                    <tr>
                        <th>Username</th>
                        <td>{{ $penyewa->username }}</td>
                    </tr>
                    <tr>
                        <th>No HP</th>
                        <td>{{ $penyewa->no_hp }}</td>
                    </tr>
                </table>

                <a href="{{ route('user.master.penyewa.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </div>
        </div>
    </div>
</div>
@endsection