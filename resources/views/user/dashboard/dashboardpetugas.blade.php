@extends('layouts.appuser')

@section('title', 'Dashboard Petugas')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <h4 class="mb-2">Dashboard Petugas</h4>
        <p class="text-muted">Ringkasan aktivitas petugas</p>
    </div>
</div>

<div class="content">
    <div class="container-fluid">

        <div class="row">

            <div class="col-lg-4 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ \DB::table('pemesanan')->count() }}</h3>
                        <p>Pemesanan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ \DB::table('pembayaran')->count() }}</h3>
                        <p>Pembayaran</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ \DB::table('denda')->count() }}</h3>
                        <p>Denda</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

@endsection