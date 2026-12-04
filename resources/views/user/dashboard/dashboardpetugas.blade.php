
@extends('layouts.appuser')

@section('title', 'Dashboard Petugas')

@section('content')

@php
    $fotoPetugas = !empty($petugas->foto)
        ? asset('fotoupload/user/' . $petugas->foto)
        : asset('dist/img/user2-160x160.jpg');

    $namaPetugas = $petugas->nama
        ?? $petugas->name
        ?? 'Petugas';

    $sapaan = now()->hour < 11
        ? 'Selamat Pagi'
        : (now()->hour < 15
            ? 'Selamat Siang'
            : (now()->hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
@endphp

<style>
    .dashboard-petugas {
        padding-bottom: 25px;
    }

    .dashboard-petugas .content-header {
        padding: 15px 0 20px;
    }

    .dashboard-heading h1 {
        font-size: 25px;
        font-weight: 700;
        color: #263b35;
        margin-bottom: 5px;
    }

    .dashboard-heading p {
        color: #83918b;
        font-size: 13px;
        margin: 0;
    }

    .dashboard-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 13px;
        border: 1px solid #e8eeeb;
        background: #fff;
        border-radius: 9px;
        color: #697871;
        font-size: 12px;
    }

    /* Banner petugas */
    .petugas-banner {
        position: relative;
        overflow: hidden;
        min-height: 155px;
        padding: 25px 30px;
        border-radius: 15px;
        background: linear-gradient(115deg, #087d5c, #159b72);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 7px 20px rgba(10, 130, 93, .13);
        margin-bottom: 25px;
    }

    .petugas-banner::before {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
        top: -105px;
        right: 100px;
    }

    .petugas-banner::after {
        content: "";
        position: absolute;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
        bottom: -75px;
        right: 20px;
    }

    .banner-information {
        position: relative;
        z-index: 2;
    }

    .banner-information .banner-greeting {
        font-size: 13px;
        color: rgba(255,255,255,.8);
        margin-bottom: 6px;
    }

    .banner-information h2 {
        font-size: 23px;
        font-weight: 700;
        margin: 0 0 7px;
        color: #fff;
    }

    .banner-information p {
        margin: 0;
        font-size: 12px;
        color: rgba(255,255,255,.85);
    }

    .banner-profile {
        width: 88px;
        height: 88px;
        flex-shrink: 0;
        border-radius: 20px;
        padding: 4px;
        background: rgba(255,255,255,.22);
        border: 1px solid rgba(255,255,255,.45);
        position: relative;
        z-index: 2;
        box-shadow: 0 5px 15px rgba(0,0,0,.12);
    }

    .banner-profile img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 16px;
        display: block;
    }

    /* Statistik */
    .stat-card {
        background: #fff;
        border: 1px solid #edf1ef;
        border-radius: 13px;
        padding: 19px;
        min-height: 112px;
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 20px;
        transition: .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(30, 60, 45, .07);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .stat-icon.green {
        background: #e5f6ef;
        color: #11966c;
    }

    .stat-icon.blue {
        background: #eaf2ff;
        color: #4584d8;
    }

    .stat-icon.orange {
        background: #fff3e6;
        color: #e59a39;
    }

    .stat-icon.purple {
        background: #f2ebff;
        color: #9270d3;
    }

    .stat-info small {
        display: block;
        color: #87938d;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .stat-info h3 {
        font-size: 25px;
        font-weight: 700;
        color: #263a32;
        margin: 0;
        line-height: 1.2;
    }

    /* Panel */
    .dashboard-panel {
        background: #fff;
        border: 1px solid #edf1ef;
        border-radius: 13px;
        margin-bottom: 22px;
        overflow: hidden;
    }

    .panel-heading {
        padding: 17px 20px;
        border-bottom: 1px solid #edf1ef;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .panel-heading h5 {
        font-size: 15px;
        font-weight: 700;
        color: #30443a;
        margin: 0;
    }

    .panel-heading a {
        color: #11966c;
        font-size: 12px;
        font-weight: 600;
    }

    .panel-body {
        padding: 0;
    }

    .dashboard-table {
        width: 100%;
        margin: 0;
    }

    .dashboard-table thead th {
        background: #f8faf9;
        color: #84918b;
        font-size: 11px;
        font-weight: 600;
        border: 0;
        padding: 13px 17px;
        white-space: nowrap;
    }

    .dashboard-table tbody td {
        padding: 14px 17px;
        vertical-align: middle;
        font-size: 12px;
        color: #58665f;
        border-top: 1px solid #f0f3f1;
    }

    .dashboard-table tbody tr:hover {
        background: #fbfdfc;
    }

    .person-name {
        color: #34483e;
        font-weight: 600;
    }

    .person-subtitle {
        color: #a0aaa5;
        font-size: 10px;
        margin-top: 3px;
    }

    .status-label {
        display: inline-block;
        border-radius: 20px;
        padding: 5px 10px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #fff4df;
        color: #c58b26;
    }

    .status-diproses {
        background: #e8f1ff;
        color: #3979c7;
    }

    .status-selesai {
        background: #e3f7ed;
        color: #168457;
    }

    .status-ditolak,
    .status-dibatalkan {
        background: #ffebeb;
        color: #cf5555;
    }

    .status-disetujui {
        background: #e3f7ed;
        color: #168457;
    }

    .empty-table {
        text-align: center;
        padding: 30px 15px !important;
        color: #9aa69f !important;
    }

    .empty-table i {
        display: block;
        font-size: 27px;
        margin-bottom: 9px;
        color: #c5d2ca;
    }

    /* Akses cepat */
    .quick-menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        padding: 18px;
    }

    .quick-menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px;
        border: 1px solid #edf1ef;
        border-radius: 10px;
        color: #43544b;
        transition: .2s ease;
        text-decoration: none !important;
    }

    .quick-menu-item:hover {
        border-color: #b9e6d4;
        background: #f7fcf9;
        color: #0d9067;
    }

    .quick-menu-item i {
        width: 37px;
        height: 37px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e7f6ef;
        color: #12956c;
        font-size: 15px;
        flex-shrink: 0;
    }

    .quick-menu-item span {
        font-size: 12px;
        font-weight: 600;
    }

    @media (max-width: 767px) {
        .petugas-banner {
            padding: 22px 19px;
            min-height: 135px;
        }

        .banner-information h2 {
            font-size: 19px;
        }

        .banner-profile {
            width: 70px;
            height: 70px;
            border-radius: 16px;
        }

        .dashboard-date {
            margin-top: 12px;
        }

        .quick-menu {
            grid-template-columns: 1fr;
        }

        .dashboard-table {
            min-width: 600px;
        }

        .panel-body {
            overflow-x: auto;
        }
    }
</style>

<div class="dashboard-petugas">

    {{-- HEADER --}}
    <section class="content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-7 dashboard-heading">
                    <h1>Dashboard Petugas</h1>
                    <p>Ringkasan aktivitas pelayanan konsultasi KUA.</p>
                </div>

                <div class="col-md-5 text-md-right">
                    <div class="dashboard-date">
                        <i class="far fa-calendar-alt"></i>
                        {{ now()->translatedFormat('l, d F Y') }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            {{-- BANNER PROFIL --}}
            <div class="petugas-banner">
                <div class="banner-information">
                    <div class="banner-greeting">
                        {{ $sapaan }}, selamat bertugas!
                    </div>

                    <h2>{{ $namaPetugas }}</h2>

                    <p>
                        <i class="fas fa-user-shield mr-1"></i>
                        Petugas KUA Kecamatan Karang Baru
                    </p>
                </div>

                <div class="banner-profile">
                    <img
                        src="{{ $fotoPetugas }}"
                        alt="Foto {{ $namaPetugas }}"
                        onerror="this.onerror=null;this.src='{{ asset('dist/img/user2-160x160.jpg') }}';">
                </div>
            </div>

            {{-- STATISTIK --}}
            <div class="row">

                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="stat-info">
                            <small>Total Konsultasi</small>
                            <h3>{{ $jumlahKonsultasi ?? 0 }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <small>Menunggu Diproses</small>
                            <h3>{{ $konsultasiMenunggu ?? 0 }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="fas fa-spinner"></i>
                        </div>
                        <div class="stat-info">
                            <small>Sedang Diproses</small>
                            <h3>{{ $konsultasiDiproses ?? 0 }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon purple">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-info">
                            <small>Janji Temu Hari Ini</small>
                            <h3>{{ $janjiTemuHariIni ?? 0 }}</h3>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row">

                {{-- KONSULTASI TERBARU --}}
                <div class="col-lg-8">
                    <div class="dashboard-panel">

                        <div class="panel-heading">
                            <h5>
                                <i class="fas fa-comments text-success mr-2"></i>
                                Konsultasi Terbaru
                            </h5>

                            @if(Route::has('petugas.konsultasi.index'))
                                <a href="{{ route('petugas.konsultasi.index') }}">
                                    Lihat Semua
                                    <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            @endif
                        </div>

                        <div class="panel-body">
                            <table class="table dashboard-table">
                                <thead>
                                    <tr>
                                        <th>KODE</th>
                                        <th>MASYARAKAT</th>
                                        <th>JUDUL</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($konsultasiTerbaru ?? [] as $item)
                                        <tr>
                                            <td>
                                                <strong>{{ $item->kodeKonsultasi }}</strong>
                                            </td>

                                            <td>
                                                <div class="person-name">
                                                    {{ $item->masyarakat->nama ?? 'Masyarakat' }}
                                                </div>
                                                <div class="person-subtitle">
                                                    Pengaju konsultasi
                                                </div>
                                            </td>

                                            <td>
                                                {{ \Illuminate\Support\Str::limit($item->judul, 30) }}
                                            </td>

                                            <td>
                                                <span class="status-label status-{{ $item->status }}">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="empty-table">
                                                <i class="far fa-folder-open"></i>
                                                Belum ada konsultasi yang ditugaskan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

                {{-- AKSES CEPAT --}}
                <div class="col-lg-4">
                    <div class="dashboard-panel">

                        <div class="panel-heading">
                            <h5>
                                <i class="fas fa-bolt text-success mr-2"></i>
                                Akses Cepat
                            </h5>
                        </div>

                        <div class="quick-menu">

                            @if(Route::has('petugas.konsultasi.index'))
                                <a href="{{ route('petugas.konsultasi.index') }}"
                                   class="quick-menu-item">
                                    <i class="fas fa-comments"></i>
                                    <span>Data Konsultasi</span>
                                </a>
                            @endif

                            @if(Route::has('user.janjitemu.indexPetugas'))
                                <a href="{{ route('user.janjitemu.indexPetugas') }}"
                                   class="quick-menu-item">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>Data Janji Temu</span>
                                </a>
                            @endif

                            <a href="{{ url('/dashboardpetugas') }}"
                               class="quick-menu-item">
                                <i class="fas fa-home"></i>
                                <span>Dashboard</span>
                            </a>

                            <a href="{{ url('/logoutuser') }}"
                               class="quick-menu-item"
                               onclick="event.preventDefault(); document.getElementById('logout-dashboard-form').submit();">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Keluar</span>
                            </a>

                            <form id="logout-dashboard-form"
                                  action="{{ route('logout.user') }}"
                                  method="POST"
                                  style="display:none;">
                                @csrf
                            </form>

                        </div>
                    </div>
                </div>

            </div>

            {{-- JANJI TEMU TERBARU --}}
            <div class="row">
                <div class="col-12">
                    <div class="dashboard-panel">

                        <div class="panel-heading">
                            <h5>
                                <i class="fas fa-calendar-check text-success mr-2"></i>
                                Janji Temu Terbaru
                            </h5>

                            @if(Route::has('user.janjitemu.indexPetugas'))
                                <a href="{{ route('user.janjitemu.indexPetugas') }}">
                                    Lihat Semua
                                    <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            @endif
                        </div>

                        <div class="panel-body">
                            <table class="table dashboard-table">
                                <thead>
                                    <tr>
                                        <th>KODE JANJI</th>
                                        <th>MASYARAKAT</th>
                                        <th>TANGGAL</th>
                                        <th>JAM</th>
                                        <th>KEPERLUAN</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($janjiTemuTerbaru ?? [] as $janji)
                                        <tr>
                                            <td>
                                                <strong>{{ $janji->kodeJanji }}</strong>
                                            </td>

                                            <td>
                                                <span class="person-name">
                                                    {{ $janji->masyarakat->nama ?? 'Masyarakat' }}
                                                </span>
                                            </td>

                                            <td>
                                                {{ $janji->tanggal
                                                    ? \Carbon\Carbon::parse($janji->tanggal)->translatedFormat('d M Y')
                                                    : '-' }}
                                            </td>

                                            <td>
                                                {{ $janji->jamMulai ?? '-' }}
                                            </td>

                                            <td>
                                                {{ \Illuminate\Support\Str::limit($janji->keperluan, 30) }}
                                            </td>

                                            <td>
                                                <span class="status-label status-{{ $janji->status }}">
                                                    {{ ucfirst($janji->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="empty-table">
                                                <i class="far fa-calendar-times"></i>
                                                Belum ada janji temu yang ditugaskan kepada Anda.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

@endsection
