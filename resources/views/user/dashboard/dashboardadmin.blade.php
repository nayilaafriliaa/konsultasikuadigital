@extends('layouts.appuser')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <h4 class="mb-2">Dashboard Admin</h4>
        <p class="text-muted">Ringkasan data sistem sewa alat</p>
    </div>
</div>

<div class="content">
    <div class="container-fluid">

        <!-- STAT BOX -->
        <div class="row">

            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ \DB::table('alat')->count() }}</h3>
                        <p>Total Alat</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-tools"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ \DB::table('pemesanan')->count() }}</h3>
                        <p>Pemesanan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ \DB::table('penyewa')->count() }}</h3>
                        <p>Penyewa</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ \DB::table('user')->count() }}</h3>
                        <p>User Admin / Petugas</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>
            </div>

        </div>

        <!-- FITUR CEPAT -->
        <div class="row mt-3">

            <div class="col-md-3">
                <a href="{{ route('user.master.user.index') }}" class="btn btn-primary btn-block mb-2">
                    Kelola User
                </a>
            </div>

            <div class="col-md-3">
                <a href="{{ route('user.master.alat.index') }}" class="btn btn-success btn-block mb-2">
                    Data Alat
                </a>
            </div>

            <div class="col-md-3">
                <a href="#" class="btn btn-warning btn-block mb-2">
                    Pemesanan
                </a>
            </div>

            <div class="col-md-3">
                <a href="#" class="btn btn-danger btn-block mb-2">
                    Laporan
                </a>
            </div>

        </div>

    </div>
</div>

@endsection