
@extends('layouts.appuser')

@section('title', 'Dashboard Admin')

@php
    $admin = auth('user')->user();

    $namaAdmin = $admin->nama
        ?? $admin->name
        ?? $admin->username
        ?? 'Administrator';

    $usernameAdmin = $admin->username ?? '-';
    $emailAdmin = $admin->email ?? '-';

    $fotoAdmin = $admin->foto ?? null;

    $fotoProfil = $fotoAdmin
        ? asset('fotoupload/user/' . basename($fotoAdmin))
        : asset('dist/img/user2-160x160.jpg');

    $totalUser = $totalUser ?? 0;
    $totalMasyarakat = $totalMasyarakat ?? 0;
    $totalKonsultasi = $totalKonsultasi ?? 0;
    $totalJanjiTemu = $totalJanjiTemu ?? 0;

    $totalSeluruhData = $totalUser
        + $totalMasyarakat
        + $totalKonsultasi
        + $totalJanjiTemu;

    $maksimumData = max(
        $totalUser,
        $totalMasyarakat,
        $totalKonsultasi,
        $totalJanjiTemu,
        1
    );

    $statistik = [
        [
            'label' => 'Total User',
            'jumlah' => $totalUser,
            'kategori' => 'Pengguna',
            'deskripsi' => 'Data akun pengelola',
            'icon' => 'fas fa-user-cog',
            'warna' => 'green',
        ],
        [
            'label' => 'Total Masyarakat',
            'jumlah' => $totalMasyarakat,
            'kategori' => 'Masyarakat',
            'deskripsi' => 'Data akun masyarakat',
            'icon' => 'fas fa-users',
            'warna' => 'blue',
        ],
        [
            'label' => 'Total Konsultasi',
            'jumlah' => $totalKonsultasi,
            'kategori' => 'Pelayanan',
            'deskripsi' => 'Data konsultasi masuk',
            'icon' => 'fas fa-comments',
            'warna' => 'orange',
        ],
        [
            'label' => 'Total Janji Temu',
            'jumlah' => $totalJanjiTemu,
            'kategori' => 'Layanan',
            'deskripsi' => 'Data pertemuan masyarakat',
            'icon' => 'fas fa-calendar-check',
            'warna' => 'purple',
        ],
    ];
@endphp

@section('content')

{{-- Jangan menambahkan content-wrapper karena sudah ada di appuser --}}

<div class="dashboard-kua">

    {{-- HEADER --}}
    <section class="content-header dashboard-header">
        <div class="container-fluid">
            <div class="header-content">
                <div>
                    </span>
                    <h1>Dashboard</h1>

                    <p>
                        Ringkasan aktivitas dan pengelolaan sistem
                        KUA Konsultasi Karang Baru.
                    </p>
                </div>

                <div class="header-date">
                    <div class="header-date-icon">
                        <i class="far fa-calendar-alt"></i>
                    </div>

                    <div>
                        <span>Hari ini</span>
                        <strong>{{ now()->translatedFormat('l, d F Y') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content dashboard-content">
        <div class="container-fluid">

            {{-- WELCOME CARD --}}
            <div class="welcome-card">

                <div class="welcome-content">
                    <span class="welcome-label">
                        <i class="fas fa-hand-sparkles"></i>
                        Selamat datang kembali
                    </span>

                    <h2>
                        Halo, {{ $namaAdmin }}!
                    </h2>

                    <p>
                        Senang melihat Anda kembali. Pantau dan kelola
                        seluruh aktivitas pelayanan KUA melalui
                        halaman administrator ini.
                    </p>

                    <div class="welcome-role">
                        <i class="fas fa-shield-alt"></i>
                        Administrator KUA
                    </div>
                </div>

                <div class="welcome-profile">
                    <div class="welcome-avatar">
                        <img
                            src="{{ $fotoProfil }}"
                            alt="Foto {{ $namaAdmin }}"
                            onerror="this.onerror=null;this.src='{{ asset('dist/img/user2-160x160.jpg') }}';"
                        >
                    </div>

                    <div class="welcome-profile-info">
                        <strong>{{ $namaAdmin }}</strong>
                        <span>Administrator</span>

                        <span class="online-status">
                            <i class="fas fa-circle"></i>
                            Sedang aktif
                        </span>
                    </div>
                </div>

                <div class="welcome-decoration decoration-one"></div>
                <div class="welcome-decoration decoration-two"></div>
                <div class="welcome-decoration decoration-three"></div>

            </div>

            {{-- STATISTIK --}}
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">OVERVIEW</span>
                    <h4>Ringkasan Data</h4>
                    <p>Informasi jumlah data dalam sistem KUA.</p>
                </div>

                <div class="section-icon">
                    <i class="fas fa-chart-pie"></i>
                </div>
            </div>

            <div class="row dashboard-stats">

                @foreach ($statistik as $index => $item)
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="stat-card animation-delay-{{ $index + 1 }}">

                            <div class="stat-top">
                                <div class="stat-icon icon-{{ $item['warna'] }}">
                                    <i class="{{ $item['icon'] }}"></i>
                                </div>

                                <span class="stat-tag">
                                    {{ $item['kategori'] }}
                                </span>
                            </div>

                            <div
                                class="stat-number count-up"
                                data-count="{{ $item['jumlah'] }}"
                            >
                                0
                            </div>

                            <div class="stat-label">
                                {{ $item['label'] }}
                            </div>

                            <div class="stat-footer">
                                <span>{{ $item['deskripsi'] }}</span>
                                <i class="fas fa-arrow-right"></i>
                            </div>

                        </div>
                    </div>
                @endforeach

            </div>

            {{-- GRAFIK DAN JAM DIGITAL --}}
            <div class="section-heading section-heading-extra">
                <div>
                    <span class="section-eyebrow">SYSTEM MONITORING</span>
                    <h4>Monitoring Sistem</h4>
                    <p>Gambaran umum data dan sesi administrator.</p>
                </div>
            </div>

            <div class="row">

                {{-- GRAFIK DATA --}}
                <div class="col-lg-7 col-12">
                    <div class="panel-card chart-panel">

                        <div class="panel-header">
                            <div>
                                <h5>Ringkasan Data Sistem</h5>
                                <p>Perbandingan jumlah data setiap layanan</p>
                            </div>

                            <div class="panel-header-icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                        </div>

                        <div class="chart-body">

                            <div class="chart-summary">
                                <div>
                                    <span>Total seluruh data</span>
                                    <strong>
                                        {{ number_format($totalSeluruhData) }}
                                    </strong>
                                </div>

                                <span class="chart-period">
                                    <i class="fas fa-database"></i>
                                    Data saat ini
                                </span>
                            </div>

                            @foreach ($statistik as $item)
                                <div class="data-bar-item">

                                    <div class="data-bar-heading">
                                        <span>
                                            <i class="{{ $item['icon'] }}"></i>
                                            {{ $item['label'] }}
                                        </span>

                                        <strong>
                                            {{ number_format($item['jumlah']) }}
                                        </strong>
                                    </div>

                                    <div class="data-bar-track">
                                        <div
                                            class="data-bar-fill bar-{{ $item['warna'] }}"
                                            style="--bar-width: {{ ($item['jumlah'] / $maksimumData) * 100 }}%"
                                        ></div>
                                    </div>

                                </div>
                            @endforeach

                            <div class="chart-note">
                                <i class="fas fa-info-circle"></i>
                                Grafik menampilkan perbandingan jumlah data
                                yang tersedia saat halaman dibuka.
                            </div>

                        </div>
                    </div>
                </div>

                {{-- JAM DIGITAL --}}
                <div class="col-lg-5 col-12">
                    <div class="panel-card time-panel">

                        <div class="panel-header">
                            <div>
                                <h5>Waktu dan Status</h5>
                                <p>Informasi sesi administrator</p>
                            </div>

                            <div class="panel-header-icon">
                                <i class="far fa-clock"></i>
                            </div>
                        </div>

                        <div class="time-body">

                            <div class="time-icon">
                                <i class="fas fa-clock"></i>
                            </div>

                            <div class="digital-time" id="dashboardClock">
                                00:00:00
                            </div>

                            <div class="time-caption" id="dashboardDate">
                                Memuat tanggal...
                            </div>

                            <div class="session-status">
                                <span class="session-indicator"></span>
                                Sesi administrator aktif
                            </div>

                            <div class="session-info">
                                <div>
                                    <i class="fas fa-user-shield"></i>
                                    Login sebagai
                                </div>

                                <strong>{{ $namaAdmin }}</strong>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            {{-- PANEL PROFIL DAN INFORMASI --}}
            <div class="section-heading section-heading-extra">
                <div>
                    <span class="section-eyebrow">ADMINISTRATION</span>
                    <h4>Informasi Administrator</h4>
                    <p>Informasi akun dan pengelolaan sistem.</p>
                </div>
            </div>

            <div class="row">

                {{-- PROFIL ADMIN --}}
                <div class="col-lg-5 col-12">
                    <div class="panel-card profile-panel">

                        <div class="panel-header">
                            <div>
                                <h5>Profil Administrator</h5>
                                <p>Informasi akun yang sedang digunakan</p>
                            </div>

                            <div class="panel-header-icon">
                                <i class="fas fa-id-card"></i>
                            </div>
                        </div>

                        <div class="profile-body">

                            <div class="profile-avatar">
                                <img
                                    src="{{ $fotoProfil }}"
                                    alt="Foto profil administrator"
                                    onerror="this.onerror=null;this.src='{{ asset('dist/img/user2-160x160.jpg') }}';"
                                >

                                <span class="profile-online"></span>
                            </div>

                            <h4>{{ $namaAdmin }}</h4>

                            <span class="profile-role">
                                Administrator
                            </span>

                            <div class="profile-details">

                                <div class="profile-detail-item">
                                    <span>
                                        <i class="fas fa-user"></i>
                                        Username
                                    </span>

                                    <strong>{{ $usernameAdmin }}</strong>
                                </div>

                                <div class="profile-detail-item">
                                    <span>
                                        <i class="fas fa-envelope"></i>
                                        Email
                                    </span>

                                    <strong>{{ $emailAdmin }}</strong>
                                </div>

                                <div class="profile-detail-item">
                                    <span>
                                        <i class="fas fa-shield-alt"></i>
                                        Hak Akses
                                    </span>

                                    <strong>Administrator</strong>
                                </div>

                                <div class="profile-detail-item">
                                    <span>
                                        <i class="fas fa-circle"></i>
                                        Status
                                    </span>

                                    <strong class="text-active">
                                        Aktif
                                    </strong>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

                {{-- INFORMASI SISTEM --}}
                <div class="col-lg-7 col-12">
                    <div class="panel-card system-panel">

                        <div class="panel-header">
                            <div>
                                <h5>Informasi Sistem</h5>
                                <p>Modul pengelolaan KUA Konsultasi</p>
                            </div>

                            <div class="panel-header-icon">
                                <i class="fas fa-layer-group"></i>
                            </div>
                        </div>

                        <div class="system-body">

                            <div class="system-item">
                                <div class="system-item-icon bg-soft-green">
                                    <i class="fas fa-user-friends"></i>
                                </div>

                                <div class="system-item-content">
                                    <strong>Manajemen Pengguna</strong>
                                    <p>
                                        Kelola akun administrator, petugas,
                                        dan masyarakat.
                                    </p>
                                </div>

                                <i class="fas fa-check-circle system-check"></i>
                            </div>

                            <div class="system-item">
                                <div class="system-item-icon bg-soft-blue">
                                    <i class="fas fa-comments"></i>
                                </div>

                                <div class="system-item-content">
                                    <strong>Layanan Konsultasi</strong>
                                    <p>
                                        Pantau aktivitas konsultasi dan
                                        pelayanan masyarakat.
                                    </p>
                                </div>

                                <i class="fas fa-check-circle system-check"></i>
                            </div>

                            <div class="system-item">
                                <div class="system-item-icon bg-soft-orange">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>

                                <div class="system-item-content">
                                    <strong>Manajemen Janji Temu</strong>
                                    <p>
                                        Kelola jadwal dan data pertemuan
                                        pelayanan KUA.
                                    </p>
                                </div>

                                <i class="fas fa-check-circle system-check"></i>
                            </div>

                            <div class="system-item">
                                <div class="system-item-icon bg-soft-purple">
                                    <i class="fas fa-newspaper"></i>
                                </div>

                                <div class="system-item-content">
                                    <strong>Konten Informasi</strong>
                                    <p>
                                        Kelola informasi, FAQ, dan konten
                                        publikasi KUA.
                                    </p>
                                </div>

                                <i class="fas fa-check-circle system-check"></i>
                            </div>

                        </div>

                        <div class="system-footer">
                            <i class="fas fa-shield-alt"></i>
                            Sistem pengelolaan KUA Konsultasi
                        </div>

                    </div>
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="dashboard-footer">
                <div>
                    <i class="fas fa-heart"></i>
                    KUA Konsultasi Karang Baru
                </div>

                <span>
                    Dashboard Administrator
                </span>
            </div>

        </div>
    </section>

</div>

@endsection


@push('styles')
<style>

/* =========================================
   DASAR DASHBOARD
========================================= */

.dashboard-kua {
    min-height: 100vh;
    background: #f5f8f6;
    padding-bottom: 25px;
    overflow-x: hidden;
    animation: dashboardFade .6s ease both;
}

.dashboard-kua .container-fluid {
    padding-left: 15px;
    padding-right: 15px;
}

.dashboard-kua .content-header {
    padding: 23px 15px 18px;
}

.dashboard-kua .content {
    padding-bottom: 10px;
}

@keyframes dashboardFade {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =========================================
   HEADER
========================================= */

.header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
}

.header-eyebrow {
    display: inline-block;
    color: #128353;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.1px;
    margin-bottom: 7px;
}

.header-eyebrow i {
    margin-right: 5px;
}

.dashboard-title,
.header-content h1 {
    color: #243b2f;
    font-size: 26px;
    font-weight: 700;
    margin: 0 0 5px;
}

.header-content p {
    color: #849188;
    font-size: 13px;
    margin: 0;
}

.header-date {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 11px 15px;
    background: #fff;
    border: 1px solid #e9efeb;
    border-radius: 11px;
    box-shadow: 0 4px 13px rgba(30, 70, 45, .04);
}

.header-date-icon {
    width: 36px;
    height: 36px;
    background: #e8f5ed;
    color: #128353;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
}

.header-date div:last-child {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.header-date span {
    color: #98a39b;
    font-size: 10px;
}

.header-date strong {
    color: #455a4c;
    font-size: 11px;
}

/* =========================================
   WELCOME CARD
========================================= */

.welcome-card {
    position: relative;
    overflow: hidden;
    min-height: 210px;
    padding: 30px 32px;
    margin-bottom: 29px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    color: #fff;
    background: linear-gradient(
        115deg,
        #076c49 0%,
        #0b875b 55%,
        #35ad7d 100%
    );
    box-shadow: 0 10px 26px rgba(8, 116, 79, .16);
    animation: welcomeEnter .75s ease both;
}

@keyframes welcomeEnter {
    from {
        opacity: 0;
        transform: translateY(-15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.welcome-content {
    position: relative;
    z-index: 2;
    max-width: 560px;
}

.welcome-label {
    display: inline-block;
    color: rgba(255,255,255,.86);
    font-size: 12px;
    margin-bottom: 10px;
}

.welcome-label i {
    margin-right: 5px;
}

.welcome-content h2 {
    color: #fff;
    font-size: 28px;
    font-weight: 700;
    margin: 0 0 9px;
}

.welcome-content p {
    color: rgba(255,255,255,.84);
    font-size: 13px;
    line-height: 1.7;
    max-width: 490px;
    margin-bottom: 16px;
}

.welcome-role {
    display: inline-block;
    padding: 8px 13px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 30px;
    background: rgba(255,255,255,.14);
    color: #fff;
    font-size: 11px;
}

.welcome-profile {
    position: relative;
    z-index: 2;
    min-width: 225px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 13px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 14px;
    background: rgba(255,255,255,.13);
    backdrop-filter: blur(6px);
}

.welcome-avatar {
    width: 58px;
    height: 58px;
    flex-shrink: 0;
    border: 3px solid rgba(255,255,255,.85);
    border-radius: 50%;
    overflow: hidden;
}

.welcome-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s ease;
}

.welcome-avatar:hover img {
    transform: scale(1.1);
}

.welcome-profile-info {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
}

.welcome-profile-info strong {
    color: #fff;
    font-size: 13px;
    overflow-wrap: anywhere;
}

.welcome-profile-info span {
    color: rgba(255,255,255,.8);
    font-size: 11px;
}

.welcome-profile-info .online-status {
    color: #d7ffe8;
    font-size: 10px;
}

.online-status i {
    font-size: 7px;
    margin-right: 4px;
}

.welcome-decoration {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,.055);
    pointer-events: none;
    animation: floatingDecoration 7s ease-in-out infinite alternate;
}

.decoration-one {
    width: 230px;
    height: 230px;
    top: -130px;
    right: 17%;
}

.decoration-two {
    width: 180px;
    height: 180px;
    bottom: -125px;
    right: 5%;
    animation-delay: 1s;
}

.decoration-three {
    width: 90px;
    height: 90px;
    bottom: 15px;
    right: 42%;
    animation-delay: 2s;
}

@keyframes floatingDecoration {
    from {
        transform: translateY(-10px) scale(1);
    }
    to {
        transform: translateY(15px) scale(1.08);
    }
}

/* =========================================
   SECTION HEADING
========================================= */

.section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
}

.section-heading-extra {
    margin-top: 13px;
}

.section-eyebrow {
    display: block;
    color: #15945e;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 4px;
}

.section-heading h4 {
    color: #263d31;
    font-size: 17px;
    font-weight: 700;
    margin: 0 0 4px;
}

.section-heading p {
    color: #89968e;
    font-size: 12px;
    margin: 0;
}

.section-icon {
    width: 39px;
    height: 39px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #e6f4ec;
    color: #108054;
}

/* =========================================
   STATISTIK CARD
========================================= */

.stat-card {
    position: relative;
    background: #fff;
    border: 1px solid #edf1ee;
    border-radius: 14px;
    padding: 19px;
    margin-bottom: 17px;
    min-height: 166px;
    box-shadow: 0 4px 15px rgba(30,60,40,.035);
    transition: transform .25s ease, box-shadow .25s ease;
    animation: cardEnter .7s ease both;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 11px 25px rgba(30,60,40,.09);
}

.animation-delay-1 { animation-delay: .08s; }
.animation-delay-2 { animation-delay: .16s; }
.animation-delay-3 { animation-delay: .24s; }
.animation-delay-4 { animation-delay: .32s; }

@keyframes cardEnter {
    from {
        opacity: 0;
        transform: translateY(18px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 13px;
}

.stat-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 17px;
}

.icon-green {
    background: #e5f5eb;
    color: #15945e;
}

.icon-blue {
    background: #e9f2ff;
    color: #4386d9;
}

.icon-orange {
    background: #fff1e5;
    color: #e58a35;
}

.icon-purple {
    background: #f1eaff;
    color: #9166d2;
}

.stat-tag {
    color: #94a098;
    background: #f6f8f6;
    border-radius: 20px;
    padding: 5px 9px;
    font-size: 10px;
}

.stat-number {
    color: #263c30;
    font-size: 28px;
    line-height: 1.2;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}

.stat-label {
    color: #6f7d74;
    font-size: 12px;
    margin-top: 3px;
}

.stat-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    border-top: 1px solid #f0f3f0;
    padding-top: 10px;
    margin-top: 12px;
    color: #9aa59e;
    font-size: 10px;
}

.stat-footer i {
    color: #15945e;
}

/* =========================================
   PANEL UMUM
========================================= */

.panel-card {
    height: calc(100% - 18px);
    background: #fff;
    border: 1px solid #edf1ee;
    border-radius: 14px;
    margin-bottom: 18px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(30,60,40,.035);
    transition: box-shadow .25s ease;
    animation: cardEnter .7s ease both;
}

.panel-card:hover {
    box-shadow: 0 9px 23px rgba(30,60,40,.07);
}

.panel-header {
    min-height: 70px;
    padding: 17px 21px;
    border-bottom: 1px solid #f0f3f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.panel-header h5 {
    color: #263c30;
    font-size: 14px;
    font-weight: 700;
    margin: 0 0 4px;
}

.panel-header p {
    color: #99a39d;
    font-size: 11px;
    margin: 0;
}

.panel-header-icon {
    width: 37px;
    height: 37px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #e8f5ed;
    color: #169465;
    flex-shrink: 0;
}

/* =========================================
   GRAFIK DATA
========================================= */

.chart-body {
    padding: 21px 22px 23px;
}

.chart-summary {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 26px;
}

.chart-summary div {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.chart-summary div span {
    color: #89968e;
    font-size: 11px;
}

.chart-summary div strong {
    color: #08744f;
    font-size: 26px;
    font-weight: 700;
}

.chart-period {
    padding: 7px 10px;
    border-radius: 20px;
    background: #edf7f0;
    color: #168456;
    font-size: 10px;
    white-space: nowrap;
}

.data-bar-item {
    margin-bottom: 19px;
}

.data-bar-item:last-of-type {
    margin-bottom: 0;
}

.data-bar-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 9px;
    font-size: 12px;
}

.data-bar-heading span {
    color: #637269;
}

.data-bar-heading span i {
    width: 20px;
    color: #138354;
}

.data-bar-heading strong {
    color: #33483b;
    font-size: 12px;
}

.data-bar-track {
    width: 100%;
    height: 9px;
    background: #eff3f0;
    border-radius: 20px;
    overflow: hidden;
}

.data-bar-fill {
    width: 0;
    height: 100%;
    border-radius: 20px;
    animation: barGrow 1.2s ease forwards;
}

.bar-green {
    background: linear-gradient(90deg, #08744f, #36b47e);
}

.bar-blue {
    background: linear-gradient(90deg, #4284d5, #7ab5ed);
}

.bar-orange {
    background: linear-gradient(90deg, #e58a35, #f5bb70);
}

.bar-purple {
    background: linear-gradient(90deg, #8961cb, #b39ae9);
}

@keyframes barGrow {
    to {
        width: var(--bar-width);
    }
}

.chart-note {
    border-top: 1px solid #f0f3f0;
    padding-top: 13px;
    margin-top: 21px;
    color: #99a39d;
    font-size: 10px;
    line-height: 1.6;
}

.chart-note i {
    color: #15945e;
    margin-right: 4px;
}

/* =========================================
   JAM DIGITAL
========================================= */

.time-body {
    padding: 23px 20px;
    text-align: center;
}

.time-icon {
    width: 54px;
    height: 54px;
    margin: 0 auto 13px;
    border-radius: 16px;
    background: #e6f5ec;
    color: #118354;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    animation: clockPulse 2.5s ease-in-out infinite;
}

@keyframes clockPulse {
    50% {
        box-shadow: 0 0 0 9px rgba(17,131,84,.07);
    }
}

.digital-time {
    color: #263c30;
    font-size: 36px;
    font-weight: 700;
    letter-spacing: 2px;
    font-variant-numeric: tabular-nums;
}

.time-caption {
    color: #8d9a91;
    font-size: 12px;
    margin-top: 3px;
}

.session-status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 19px;
    padding: 8px 13px;
    border-radius: 30px;
    background: #e9f7ee;
    color: #138354;
    font-size: 11px;
    font-weight: 600;
}

.session-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #22b573;
    animation: statusBlink 1.5s infinite;
}

@keyframes statusBlink {
    50% {
        opacity: .3;
    }
}

.session-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    border-top: 1px solid #eff2ef;
    margin-top: 20px;
    padding-top: 15px;
    font-size: 11px;
    text-align: left;
}

.session-info div {
    color: #89968e;
}

.session-info div i {
    color: #138354;
    margin-right: 5px;
}

.session-info strong {
    color: #405348;
    text-align: right;
    overflow-wrap: anywhere;
}

/* =========================================
   PROFIL ADMINISTRATOR
========================================= */

.profile-body {
    padding: 23px;
    text-align: center;
}

.profile-avatar {
    width: 88px;
    height: 88px;
    border-radius: 50%;
    margin: 0 auto 13px;
    padding: 4px;
    border: 2px solid #d8eee1;
    position: relative;
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    transition: transform .4s ease;
}

.profile-avatar:hover img {
    transform: scale(1.08);
}

.profile-online {
    width: 14px;
    height: 14px;
    position: absolute;
    right: 2px;
    bottom: 6px;
    background: #22b573;
    border: 2px solid #fff;
    border-radius: 50%;
}

.profile-body h4 {
    color: #263c30;
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 5px;
}

.profile-role {
    color: #15945e;
    font-size: 11px;
    font-weight: 600;
}

.profile-details {
    text-align: left;
    margin-top: 20px;
    border-top: 1px solid #eff2ef;
    padding-top: 10px;
}

.profile-detail-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding: 11px 2px;
    border-bottom: 1px solid #f3f5f3;
    font-size: 11px;
}

.profile-detail-item span {
    color: #8a968e;
    flex-shrink: 0;
}

.profile-detail-item span i {
    color: #15945e;
    width: 17px;
}

.profile-detail-item strong {
    color: #405348;
    text-align: right;
    overflow-wrap: anywhere;
}

.profile-detail-item .text-active {
    color: #15945e;
}

/* =========================================
   INFORMASI SISTEM
========================================= */

.system-body {
    padding: 9px 21px 14px;
}

.system-item {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 15px 0;
    border-bottom: 1px solid #f0f3f0;
    transition: transform .2s ease;
}

.system-item:hover {
    transform: translateX(4px);
}

.system-item:last-child {
    border-bottom: 0;
}

.system-item-icon {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    font-size: 16px;
}

.bg-soft-green {
    background: #e5f5eb;
    color: #15945e;
}

.bg-soft-blue {
    background: #e9f2ff;
    color: #4386d9;
}

.bg-soft-orange {
    background: #fff1e5;
    color: #e58a35;
}

.bg-soft-purple {
    background: #f1eaff;
    color: #9166d2;
}

.system-item-content {
    flex: 1;
    min-width: 0;
}

.system-item-content strong {
    color: #405348;
    font-size: 12px;
    display: block;
    margin-bottom: 4px;
}

.system-item-content p {
    color: #97a19a;
    font-size: 11px;
    margin: 0;
    line-height: 1.5;
}

.system-check {
    color: #25a66d;
    font-size: 14px;
}

.system-footer {
    padding: 13px 21px;
    border-top: 1px solid #f0f3f0;
    background: #fbfdfb;
    color: #89968e;
    font-size: 10px;
}

.system-footer i {
    color: #15945e;
    margin-right: 5px;
}

/* =========================================
   FOOTER
========================================= */

.dashboard-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    padding: 18px 3px 5px;
    color: #9aa69e;
    font-size: 11px;
}

.dashboard-footer i {
    color: #15945e;
    margin-right: 5px;
}

/* =========================================
   RESPONSIVE TABLET DAN HP
========================================= */

@media (max-width: 991.98px) {

    .welcome-card {
        padding: 25px;
    }

    .welcome-profile {
        min-width: 205px;
    }

    .panel-card {
        height: auto;
    }
}

@media (max-width: 767.98px) {

    .dashboard-kua .content-header {
        padding: 18px 10px 14px;
    }

    .dashboard-kua .container-fluid {
        padding-left: 12px;
        padding-right: 12px;
    }

    .header-content {
        align-items: flex-start;
    }

    .header-content h1 {
        font-size: 22px;
    }

    .header-content p {
        font-size: 12px;
        line-height: 1.6;
    }

    .header-date {
        width: 100%;
        max-width: 290px;
    }

    .welcome-card {
        display: block;
        min-height: auto;
        padding: 23px 19px;
        margin-bottom: 24px;
    }

    .welcome-content h2 {
        font-size: 23px;
        overflow-wrap: anywhere;
    }

    .welcome-content p {
        font-size: 12px;
    }

    .welcome-profile {
        width: 100%;
        max-width: 290px;
        margin-top: 19px;
    }

    .decoration-one {
        right: -60px;
    }

    .decoration-two {
        right: -30px;
    }

    .section-heading h4 {
        font-size: 16px;
    }

    .stat-card {
        padding: 16px;
        min-height: 148px;
    }

    .stat-number {
        font-size: 25px;
    }

    .panel-header {
        padding: 16px;
    }

    .chart-body {
        padding: 18px 16px;
    }

    .chart-summary div strong {
        font-size: 23px;
    }

    .time-body {
        padding: 21px 16px;
    }

    .digital-time {
        font-size: 32px;
    }

    .profile-body {
        padding: 20px 16px;
    }

    .system-body {
        padding: 8px 16px 13px;
    }

    .system-footer {
        padding: 12px 16px;
    }

    .dashboard-footer {
        flex-direction: column;
        align-items: flex-start;
        line-height: 1.6;
    }
}

@media (max-width: 380px) {

    .welcome-content h2 {
        font-size: 20px;
    }

    .stat-number {
        font-size: 23px;
    }

    .profile-detail-item {
        font-size: 10px;
    }

    .digital-time {
        font-size: 28px;
    }

    .chart-period {
        font-size: 9px;
        padding: 6px 8px;
    }
}

/* =========================================
   AKSESIBILITAS
========================================= */

@media (prefers-reduced-motion: reduce) {

    .dashboard-kua *,
    .dashboard-kua *::before,
    .dashboard-kua *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}

</style>
@endpush


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================
       JAM DIGITAL
    ===================================== */

    function updateDashboardClock() {

        const clock = document.getElementById('dashboardClock');
        const date = document.getElementById('dashboardDate');

        if (!clock || !date) {
            return;
        }

        const now = new Date();

        clock.textContent = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });

        date.textContent = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    }

    updateDashboardClock();
    setInterval(updateDashboardClock, 1000);


    /* =====================================
       ANIMASI ANGKA STATISTIK
    ===================================== */

    const counters = document.querySelectorAll('.count-up');

    counters.forEach(function (counter) {

        const target = Number(counter.dataset.count || 0);

        if (!Number.isFinite(target) || target <= 0) {
            counter.textContent = '0';
            return;
        }

        const duration = 1300;
        const startTime = performance.now();

        function animateCounter(currentTime) {

            const progress = Math.min(
                (currentTime - startTime) / duration,
                1
            );

            const easedProgress = 1 - Math.pow(1 - progress, 3);

            const currentValue = Math.floor(
                easedProgress * target
            );

            counter.textContent = currentValue.toLocaleString('id-ID');

            if (progress < 1) {
                requestAnimationFrame(animateCounter);
            } else {
                counter.textContent = target.toLocaleString('id-ID');
            }
        }

        requestAnimationFrame(animateCounter);
    });

});
</script>
@endpush
