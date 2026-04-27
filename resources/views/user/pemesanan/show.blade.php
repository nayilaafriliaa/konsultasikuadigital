@extends('layouts.appuser')  <!-- Sesuaikan dengan layout yang digunakan (admin/petugas) -->

@section('title', 'Detail Pemesanan')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <h4 class="mb-2">Detail Pemesanan</h4>
            <p class="text-muted">Informasi lengkap mengenai pemesanan alat</p>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Pemesanan ID: {{ $pemesanan->id }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Penyewa:</strong>
                            <p>{{ $pemesanan->penyewa->nama }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            <p>
                                @if($pemesanan->status == 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @elseif($pemesanan->status == 'dipinjam')
                                    <span class="badge badge-info">Dipinjam</span>
                                @else
                                    <span class="badge badge-success">Selesai</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <strong>Tanggal Pemesanan:</strong>
                            <p>{{ $pemesanan->tanggalPesan->format('d-m-Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Tanggal Kembali:</strong>
                            <p>{{ $pemesanan->tanggalKembali->format('d-m-Y') }}</p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <h5>Detail Alat yang Dipesan</h5>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Nama Alat</th>
                                    <th>Jumlah</th>
                                    <th>Harga Sewa</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pemesanan->details as $detail)
                                    <tr>
                                        <td>{{ $detail->alat->namaAlat }}</td>
                                        <td>{{ $detail->jumlah }}</td>
                                        <td>{{ number_format($detail->alat->hargaSewa, 0, ',', '.') }}</td>
                                        <td>{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <strong>Total Pembayaran:</strong>
                            <p>{{ number_format($total, 0, ',', '.') }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Denda:</strong>
                            <p>{{ number_format($pemesanan->denda->nominal ?? 0, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('user.transaksi.pemesanan.index') }}" class="btn btn-secondary">Kembali ke Daftar Pemesanan</a>
                </div>
            </div>

        </div>
    </div>
@endsection