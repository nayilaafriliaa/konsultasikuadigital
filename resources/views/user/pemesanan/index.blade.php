@extends('layouts.appuser')

@section('title', 'Data Pemesanan')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">📦 Data Pemesanan</h4>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Penyewa</th>
                        <th>Tanggal Sewa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pemesanan as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->nama_penyewa }}</td>
                            <td>
                                {{ $row->tanggalPesan }} <br>
                                <small class="text-muted">
                                    s/d {{ $row->tanggalKembali }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-warning">
                                    {{ ucfirst($row->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Belum ada data pemesanan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection