@extends('layouts.apppenyewa')

@section('title', 'Dashboard Penyewa')

@section('content')

<div class="content p-3">
    <div class="container-fluid">

        {{-- INFO USER --}}
        <div class="card mb-4">
            <div class="card-body">
                <b>Nama:</b> {{ session('nama') }} <br>
                <b>ID Penyewa:</b> {{ session('idpenyewa') }}
            </div>
        </div>

        {{-- STATISTIK --}}
        <div class="row mb-4">

            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Total Pemesanan</h5>
                        <h3>{{ $totalPemesanan ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Pemesanan Aktif</h5>
                        <h3>{{ $pemesananAktif ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Total Denda</h5>
                        <h3>Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>

        </div>

        {{-- RIWAYAT PEMESANAN --}}
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Riwayat Pemesanan</h5>
            </div>

            <div class="card-body p-0">
                <table class="table table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Tanggal Pesan</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse ($pemesananTerakhir as $i => $item)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $item->tanggalPesan }}</td>
                                <td>{{ $item->tanggalKembali }}</td>
                                <td>
                                    <span class="
                                        badge 
                                        @if($item->status == 'pending') bg-warning
                                        @elseif($item->status == 'dipinjam') bg-primary
                                        @elseif($item->status == 'selesai') bg-success
                                        @endif
                                    ">
                                        {{ $item->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    Belum ada riwayat pemesanan
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@endsection