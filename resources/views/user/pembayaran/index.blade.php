@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">💰 Data Pembayaran</h4>

    <div class="card">
        <div class="card-body">
            @if ($pembayaran->isEmpty())
                <p class="text-center text-muted">Belum ada data pembayaran.</p>
            @else
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Penyewa</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pembayaran as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->nama_penyewa }}</td>
                            <td>Rp {{ number_format($row->jumlah,0,',','.') }}</td>
                            <td>{{ ucfirst($row->status) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection