@extends('layouts.appmasyarakat')

@section('title', 'Dashboard Masyarakat')

@section('content')

@php
    $masyarakat = Auth::guard('masyarakat')->user();
    $nama = $masyarakat->nama ?? 'Masyarakat';

    $jumlahKonsultasi = $jumlahKonsultasi ?? 0;
    $jumlahJanjiTemu = $jumlahJanjiTemu ?? 0;
    $jumlahNotifikasi = $jumlahNotifikasi ?? 0;
    $statusVerifikasi = $statusVerifikasi ?? 'Belum Ada';

    $konsultasiTerbaru = $konsultasiTerbaru ?? collect();
    $janjiTemuTerdekat = $janjiTemuTerdekat ?? collect();
    $notifikasiTerbaru = $notifikasiTerbaru ?? collect();

    $jadwalMingguan = collect(range(0, 4))->map(function ($hari) {
        return now()->startOfWeek()->addDays($hari + 1);
    });

    $fotoMasyarakat = $masyarakat && $masyarakat->foto
        ? asset('fotoupload/masyarakat/' . $masyarakat->foto)
        : asset('dist/img/user2-160x160.jpg');
@endphp

<div class="kua-dashboard">
    <div class="container-fluid">
        <div class="row dashboard-layout">

            {{-- ================= AREA UTAMA ================= --}}
            <div class="col-xl-8 col-lg-8 col-md-12 dashboard-main">

                {{-- HEADER --}}
                <div class="dashboard-topbar">
                    <div>
                        <span class="dashboard-eyebrow">
                            KUA KECAMATAN KARANG BARU
                        </span>

                        <h1>Dashboard</h1>

                        <p>
                            Selamat datang di pusat layanan masyarakat.
                        </p>
                    </div>

                    <div class="dashboard-search-date">
                        <i class="far fa-calendar-alt"></i>
                        {{ now()->locale('id')->translatedFormat('d F Y') }}
                    </div>
                </div>

                {{-- BANNER SELAMAT DATANG --}}
                <div class="welcome-card">
                    <div class="welcome-card-content">

                        <span class="welcome-tag">
                            <i class="fas fa-sun"></i>
                            LAYANAN DIGITAL KUA
                        </span>

                        <h2>
                            Selamat Datang,<br>
                            {{ $nama }}!
                        </h2>

                        <p>
                            Dapatkan kemudahan dalam mengakses layanan konsultasi,
                            membuat janji temu, dan memperoleh informasi
                            seputar pelayanan KUA.
                        </p>

                        <a href="{{ route('konsultasi.masyarakat.create') }}"
                           class="welcome-action">
                            Mulai Konsultasi
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="welcome-decoration">
                        <div class="welcome-circle circle-one"></div>
                        <div class="welcome-circle circle-two"></div>

                        <div class="mosque-illustration">
                            <i class="fas fa-mosque"></i>
                        </div>

                        <span>KUA Karang Baru</span>
                    </div>
                </div>

                {{-- STATISTIK --}}
                <div class="section-title">
                    <div>
                        <h5>Ringkasan Layanan</h5>
                        <p>Pantau aktivitas pelayanan Anda</p>
                    </div>
                </div>

                <div class="row statistics-row">

                    <div class="col-xl-3 col-md-6 col-6">
                        <div class="stat-card stat-green">
                            <div class="stat-top">
                                <div class="stat-icon">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <span class="stat-label">Konsultasi</span>
                            </div>

                            <h3>{{ $jumlahKonsultasi }}</h3>
                            <small>Total konsultasi</small>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 col-6">
                        <div class="stat-card stat-blue">
                            <div class="stat-top">
                                <div class="stat-icon">
                                    <i class="far fa-calendar-check"></i>
                                </div>
                                <span class="stat-label">Janji Temu</span>
                            </div>

                            <h3>{{ $jumlahJanjiTemu }}</h3>
                            <small>Total pengajuan</small>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 col-6">
                        <div class="stat-card stat-orange">
                            <div class="stat-top">
                                <div class="stat-icon">
                                    <i class="fas fa-id-card"></i>
                                </div>
                                <span class="stat-label">Identitas</span>
                            </div>

                            <h3 class="stat-status">{{ $statusVerifikasi }}</h3>
                            <small>Status verifikasi KTP</small>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 col-6">
                        <div class="stat-card stat-purple">
                            <div class="stat-top">
                                <div class="stat-icon">
                                    <i class="far fa-bell"></i>
                                </div>
                                <span class="stat-label">Notifikasi</span>
                            </div>

                            <h3>{{ $jumlahNotifikasi }}</h3>
                            <small>Belum dibaca</small>
                        </div>
                    </div>

                </div>

                {{-- LAYANAN --}}
                <div class="section-title service-title">
                    <div>
                        <h5>Layanan KUA</h5>
                        <p>Akses layanan dengan lebih mudah</p>
                    </div>

                    <span class="section-caption">PILIH LAYANAN</span>
                </div>

                <div class="row service-grid">

                    <div class="col-md-4 col-6">
                        <a href="{{ route('konsultasi.masyarakat.create') }}"
                           class="kua-service-card">
                            <div class="kua-service-icon icon-green">
                                <i class="fas fa-comments"></i>
                            </div>

                            <h6>Konsultasi</h6>
                            <p>Konsultasikan pertanyaan Anda kepada petugas KUA.</p>

                            <span>Mulai layanan <i class="fas fa-arrow-right"></i></span>
                        </a>
                    </div>

                    <div class="col-md-4 col-6">
                        <a href="{{ route('janjiTemu.masyarakat.create') }}"
                           class="kua-service-card">
                            <div class="kua-service-icon icon-blue">
                                <i class="far fa-calendar-alt"></i>
                            </div>

                            <h6>Janji Temu</h6>
                            <p>Atur jadwal pertemuan dengan petugas KUA.</p>

                            <span>Buat jadwal <i class="fas fa-arrow-right"></i></span>
                        </a>
                    </div>

                    <div class="col-md-4 col-6">
                        <a href="{{ route('verifikasi.masyarakat.create') }}"
                           class="kua-service-card">
                            <div class="kua-service-icon icon-orange">
                                <i class="fas fa-id-card"></i>
                            </div>

                            <h6>Verifikasi KTP</h6>
                            <p>Lengkapi verifikasi identitas diri Anda.</p>

                            <span>Periksa identitas <i class="fas fa-arrow-right"></i></span>
                        </a>
                    </div>

                    <div class="col-md-4 col-6">
                        <a href="{{ route('informasi.masyarakat.index') }}"
                           class="kua-service-card">
                            <div class="kua-service-icon icon-purple">
                                <i class="fas fa-newspaper"></i>
                            </div>

                            <h6>Informasi KUA</h6>
                            <p>Baca informasi dan pengumuman terbaru.</p>

                            <span>Lihat informasi <i class="fas fa-arrow-right"></i></span>
                        </a>
                    </div>

                    <div class="col-md-4 col-6">
                        <a href="{{ route('konsultasi.masyarakat.index') }}"
                           class="kua-service-card">
                            <div class="kua-service-icon icon-teal">
                                <i class="fas fa-history"></i>
                            </div>

                            <h6>Riwayat Konsultasi</h6>
                            <p>Pantau riwayat dan perkembangan konsultasi.</p>

                            <span>Lihat riwayat <i class="fas fa-arrow-right"></i></span>
                        </a>
                    </div>

                    <div class="col-md-4 col-6">
                        <a href="{{ route('janjiTemu.masyarakat.index') }}"
                           class="kua-service-card">
                            <div class="kua-service-icon icon-gray">
                                <i class="fas fa-clipboard-list"></i>
                            </div>

                            <h6>Riwayat Janji Temu</h6>
                            <p>Periksa pengajuan dan jadwal pertemuan.</p>

                            <span>Lihat jadwal <i class="fas fa-arrow-right"></i></span>
                        </a>
                    </div>

                </div>

                {{-- AKTIVITAS KONSULTASI --}}
                <div class="section-title activity-title">
                    <div>
                        <h5>Aktivitas Konsultasi</h5>
                        <p>Riwayat konsultasi terbaru Anda</p>
                    </div>

                    <a href="{{ route('konsultasi.masyarakat.index') }}"
                       class="view-all">
                        Lihat semua <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="activity-table-card">
                    <div class="table-responsive">
                        <table class="table kua-activity-table">
                            <thead>
                                <tr>
                                    <th>Topik Konsultasi</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($konsultasiTerbaru as $item)
                                    @php
                                        $status = strtolower(
                                            data_get($item, 'status', 'pending')
                                        );
                                    @endphp

                                    <tr>
                                        <td>
                                            <div class="table-topic">
                                                <span class="table-topic-icon">
                                                    <i class="far fa-comment-dots"></i>
                                                </span>

                                                <strong>
                                                    {{ data_get($item, 'topik', data_get($item, 'judul', 'Konsultasi')) }}
                                                </strong>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="table-date">
                                                {{ $item->created_at
                                                    ? \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('d M Y')
                                                    : '-' }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="table-status
                                                {{ $status == 'selesai'
                                                    ? 'badge-done'
                                                    : (in_array($status, ['ditolak', 'dibatalkan'])
                                                        ? 'badge-rejected'
                                                        : 'badge-waiting') }}">
                                                {{ ucfirst($status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3">
                                            <div class="table-empty">
                                                <i class="far fa-comments"></i>
                                                <strong>Belum ada konsultasi</strong>
                                                <small>
                                                    Aktivitas konsultasi Anda akan ditampilkan di sini.
                                                </small>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- FOOTER --}}
                <div class="dashboard-footer">
                    <span>
                        <i class="fas fa-mosque"></i>
                        KUA Kecamatan Karang Baru
                    </span>

                    <small>
                        Pelayanan masyarakat yang mudah dan informatif.
                    </small>
                </div>

            </div>


            {{-- ================= PANEL KANAN ================= --}}
            <div class="col-xl-4 col-lg-4 col-md-12 dashboard-right">

                {{-- PROFIL --}}
                <div class="profile-mini-card">
                    <div class="profile-mini-info">
                        <img src="{{ $fotoMasyarakat }}" alt="Foto profil">

                        <div>
                            <strong>{{ $nama }}</strong>
                            <small>Akun Masyarakat</small>
                        </div>
                    </div>

                    <a href="{{ url('/profilemasyarakat') }}" title="Lihat profil">
                        <i class="fas fa-ellipsis-v"></i>
                    </a>
                </div>

                {{-- KALENDER --}}
                <div class="right-panel calendar-panel">
                    <div class="right-panel-heading">
                        <div>
                            <h5>Kalender Jadwal</h5>
                            <p>Agenda pelayanan KUA</p>
                        </div>

                        <span class="month-label">
                            {{ now()->locale('id')->translatedFormat('M Y') }}
                        </span>
                    </div>

                    <div class="calendar-weekdays">
                        @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum'] as $hari)
                            <span>{{ $hari }}</span>
                        @endforeach
                    </div>

                    <div class="calendar-days">
                        @foreach($jadwalMingguan as $tanggal)
                            <div class="calendar-day
                                {{ $tanggal->isSameDay(now()) ? 'calendar-today' : '' }}">

                                <span>{{ $tanggal->format('d') }}</span>

                                <small>
                                    {{ $tanggal->isSameDay(now())
                                        ? 'Hari ini'
                                        : $tanggal->locale('id')->translatedFormat('D') }}
                                </small>
                            </div>
                        @endforeach
                    </div>

                    <div class="calendar-note">
                        <span class="calendar-dot"></span>
                        Jadwal pertemuan mengikuti persetujuan petugas KUA.
                    </div>
                </div>

                {{-- JANJI TEMU --}}
                <div class="right-panel">
                    <div class="right-panel-heading">
                        <div>
                            <h5>Janji Temu Anda</h5>
                            <p>Jadwal pertemuan terbaru</p>
                        </div>

                        <a href="{{ route('janjiTemu.masyarakat.index') }}">
                            Lihat
                        </a>
                    </div>

                    <div class="right-panel-body">
                        @forelse($janjiTemuTerdekat as $item)
                            <div class="right-appointment">
                                <div class="right-appointment-icon">
                                    <i class="far fa-calendar-check"></i>
                                </div>

                                <div class="right-appointment-detail">
                                    <strong>
                                        {{ data_get($item, 'keperluan', data_get($item, 'tujuan', 'Janji Temu')) }}
                                    </strong>

                                    <small>
                                        {{ data_get($item, 'tanggal', '-') }}

                                        @if(data_get($item, 'jam'))
                                            • {{ data_get($item, 'jam') }}
                                        @endif
                                    </small>

                                    <span>
                                        {{ ucfirst(data_get($item, 'status', 'pending')) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="right-empty">
                                <i class="far fa-calendar"></i>
                                <strong>Belum ada jadwal</strong>
                                <small>
                                    Jadwal janji temu Anda akan muncul di sini.
                                </small>
                            </div>
                        @endforelse
                    </div>

                    <a href="{{ route('janjiTemu.masyarakat.create') }}"
                       class="right-panel-action">
                        <i class="fas fa-plus"></i>
                        Buat Janji Temu
                    </a>
                </div>

                {{-- NOTIFIKASI --}}
                <div class="right-panel">
                    <div class="right-panel-heading">
                        <div>
                            <h5>Notifikasi Terbaru</h5>
                            <p>Informasi untuk Anda</p>
                        </div>

                        <span class="notification-total">
                            {{ $jumlahNotifikasi }}
                        </span>
                    </div>

                    <div class="right-panel-body">
                        @forelse($notifikasiTerbaru as $item)
                            <div class="notification-item">
                                <div class="notification-icon">
                                    <i class="far fa-bell"></i>
                                </div>

                                <div class="notification-detail">
                                    <strong>
                                        {{ data_get($item, 'judul', data_get($item, 'pesan', 'Notifikasi KUA')) }}
                                    </strong>

                                    <small>
                                        {{ data_get($item, 'created_at')
                                            ? \Carbon\Carbon::parse(data_get($item, 'created_at'))->locale('id')->diffForHumans()
                                            : 'Informasi layanan KUA' }}
                                    </small>
                                </div>
                            </div>
                        @empty
                            <div class="right-empty">
                                <i class="far fa-bell-slash"></i>
                                <strong>Belum ada notifikasi</strong>
                                <small>
                                    Informasi terbaru akan muncul di sini.
                                </small>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- BANTUAN --}}
                <div class="help-card">
                    <div class="help-icon">
                        <i class="fas fa-headset"></i>
                    </div>

                    <div>
                        <strong>Butuh Bantuan?</strong>

                        <p>
                            Gunakan layanan konsultasi untuk menghubungi
                            petugas KUA.
                        </p>

                        <a href="{{ route('konsultasi.masyarakat.create') }}">
                            Hubungi Petugas
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


<style>
/* =========================================
   GLOBAL
========================================= */

.kua-dashboard {
    width: 100%;
    min-height: calc(100vh - 57px);
    padding: 25px 0 18px;
    background: #f4f6f8;
    color: #303942;
    overflow-x: hidden;
    font-size: 13px;
}

.kua-dashboard .container-fluid {
    width: 100%;
    max-width: 100%;
    padding-left: 20px;
    padding-right: 20px;
}

.dashboard-layout {
    align-items: flex-start;
}

/* =========================================
   HEADER
========================================= */

.dashboard-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 22px;
}

.dashboard-eyebrow {
    display: block;
    color: #27835e;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.2px;
    margin-bottom: 7px;
}

.dashboard-topbar h1 {
    font-size: 27px;
    font-weight: 700;
    color: #29333b;
    margin: 0 0 6px;
}

.dashboard-topbar p {
    color: #858e97;
    font-size: 13px;
    margin: 0;
}

.dashboard-search-date {
    background: #fff;
    border: 1px solid #e3e8eb;
    border-radius: 8px;
    padding: 10px 13px;
    color: #707b84;
    font-size: 12px;
    white-space: nowrap;
}

.dashboard-search-date i {
    margin-right: 6px;
    color: #27835e;
}

/* =========================================
   WELCOME BANNER
========================================= */

.welcome-card {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 205px;
    overflow: hidden;
    padding: 27px 30px;
    margin-bottom: 27px;
    border: 1px solid #dce9e1;
    border-radius: 12px;
    background: linear-gradient(
        110deg,
        #e5f3e9 0%,
        #d8ecdf 65%,
        #c9e4d3 100%
    );
}

.welcome-card-content {
    position: relative;
    z-index: 2;
    max-width: 70%;
}

.welcome-tag {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #287b56;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 11px;
}

.welcome-card h2 {
    color: #254c38;
    font-size: 28px;
    line-height: 1.35;
    font-weight: 700;
    margin: 0 0 9px;
}

.welcome-card p {
    color: #617a6a;
    font-size: 12.5px;
    line-height: 1.8;
    max-width: 440px;
    margin-bottom: 16px;
}

.welcome-action {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #287c55;
    color: #fff !important;
    border-radius: 7px;
    padding: 10px 15px;
    font-size: 12px;
    font-weight: 600;
    transition: .2s;
}

.welcome-action:hover {
    background: #1c6242;
    text-decoration: none;
    transform: translateY(-2px);
}

.welcome-decoration {
    position: relative;
    width: 165px;
    min-width: 130px;
    height: 155px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}

.welcome-circle {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,.32);
}

.circle-one {
    width: 135px;
    height: 135px;
    right: 0;
    top: 2px;
}

.circle-two {
    width: 90px;
    height: 90px;
    right: 25px;
    top: 24px;
    background: rgba(255,255,255,.35);
}

.mosque-illustration {
    position: relative;
    z-index: 1;
    color: #36875f;
    font-size: 70px;
}

.welcome-decoration > span {
    position: relative;
    z-index: 1;
    color: #61816d;
    font-size: 11px;
    font-weight: 600;
    margin-top: 6px;
}

/* =========================================
   SECTION TITLE
========================================= */

.section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.section-title h5 {
    color: #303a42;
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 5px;
}

.section-title p {
    color: #8f98a0;
    font-size: 11.5px;
    margin: 0;
}

.section-caption {
    color: #929ba3;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .6px;
}

/* =========================================
   STATISTIK
========================================= */

.statistics-row {
    margin-bottom: 20px;
}

.stat-card {
    min-height: 125px;
    padding: 15px;
    margin-bottom: 13px;
    background: #fff;
    border: 1px solid #e0e6e9;
    border-bottom: 3px solid #dce9e1;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(30,45,38,.055);
    transition: .2s;
}

.stat-card:hover {
    transform: translateY(-3px);
    border-bottom-color: #27835e;
    box-shadow: 0 8px 18px rgba(30,45,38,.09);
}

.stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 5px;
}

.stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 39px;
    height: 39px;
    border-radius: 9px;
    font-size: 16px;
}

.stat-label {
    color: #7e8992;
    font-size: 11px;
    font-weight: 600;
}

.stat-card h3 {
    color: #303942;
    font-size: 27px;
    font-weight: 700;
    margin: 10px 0 2px;
}

.stat-card small {
    color: #89939b;
    font-size: 10.5px;
}

.stat-card .stat-status {
    font-size: 15px;
    text-transform: capitalize;
}

.stat-green .stat-icon {
    background: #e6f3eb;
    color: #27835e;
}

.stat-blue .stat-icon {
    background: #eaf0fa;
    color: #587db6;
}

.stat-orange .stat-icon {
    background: #fff1e1;
    color: #d18c3c;
}

.stat-purple .stat-icon {
    background: #f0ebf8;
    color: #866db2;
}

/* =========================================
   CARD LAYANAN
========================================= */

.service-title {
    margin-top: 6px;
}

.service-grid {
    margin-bottom: 15px;
}

.kua-service-card {
    display: block;
    height: calc(100% - 14px);
    min-height: 165px;
    padding: 16px 15px;
    margin-bottom: 14px;
    background: #fff;
    border: 1px solid #e0e6e9;
    border-bottom: 3px solid #dce9e1;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(30,45,38,.05);
    color: #303942;
    transition: .2s ease;
}

.kua-service-card:hover {
    transform: translateY(-3px);
    border-color: #cbded2;
    border-bottom-color: #27835e;
    box-shadow: 0 8px 18px rgba(30,45,38,.09);
    color: #303942;
    text-decoration: none;
}

.kua-service-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-size: 17px;
    margin-bottom: 12px;
}

.icon-green {
    background: #e6f3eb;
    color: #27835e;
}

.icon-blue {
    background: #eaf0fa;
    color: #587db6;
}

.icon-orange {
    background: #fff1e1;
    color: #d18c3c;
}

.icon-purple {
    background: #f0ebf8;
    color: #866db2;
}

.icon-teal {
    background: #e5f2f2;
    color: #398b91;
}

.icon-gray {
    background: #edf0f3;
    color: #6e7b87;
}

.kua-service-card h6 {
    color: #303942;
    font-size: 13px;
    font-weight: 700;
    margin: 0 0 8px;
}

.kua-service-card p {
    min-height: 39px;
    color: #7f8992;
    font-size: 10.5px;
    line-height: 1.75;
    margin-bottom: 10px;
}

.kua-service-card > span {
    color: #27835e;
    font-size: 10.5px;
    font-weight: 700;
}

.kua-service-card > span i {
    margin-left: 4px;
    font-size: 9px;
}

/* =========================================
   TABEL KONSULTASI
========================================= */

.activity-title {
    margin-top: 10px;
}

.view-all {
    color: #27835e;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.view-all:hover {
    color: #176b49;
    text-decoration: none;
}

.activity-table-card {
    overflow: hidden;
    background: #fff;
    border: 1px solid #e0e6e9;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(30,45,38,.045);
}

.kua-activity-table {
    width: 100%;
    margin-bottom: 0;
}

.kua-activity-table thead th {
    padding: 14px;
    background: #fafbfc;
    color: #77828b;
    border-top: none;
    border-bottom: 1px solid #e9edef;
    font-size: 10.5px;
    font-weight: 600;
    white-space: nowrap;
}

.kua-activity-table tbody td {
    padding: 13px 14px;
    vertical-align: middle;
    border-top: 1px solid #edf0f2;
    color: #606c75;
    font-size: 11px;
}

.table-topic {
    display: flex;
    align-items: center;
    gap: 10px;
}

.table-topic-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 33px;
    height: 33px;
    flex-shrink: 0;
    background: #eaf4ee;
    color: #27835e;
    border-radius: 8px;
}

.table-topic strong {
    color: #48525a;
    font-size: 11px;
    font-weight: 600;
}

.table-date {
    color: #7e8992;
    font-size: 10.5px;
    white-space: nowrap;
}

.table-status {
    display: inline-block;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
    white-space: nowrap;
}

.badge-done {
    color: #27835e;
    background: #e8f4ec;
}

.badge-waiting {
    color: #bd873d;
    background: #fff4e5;
}

.badge-rejected {
    color: #c35d63;
    background: #fbecee;
}

.table-empty {
    display: flex;
    align-items: center;
    flex-direction: column;
    padding: 28px 10px;
}

.table-empty i {
    color: #c5ccd1;
    font-size: 25px;
    margin-bottom: 9px;
}

.table-empty strong {
    color: #59636c;
    font-size: 12px;
}

.table-empty small {
    color: #8f99a1;
    font-size: 10px;
    margin-top: 5px;
}

/* =========================================
   PROFIL PANEL KANAN
========================================= */

.dashboard-right {
    padding-left: 12px;
}

.profile-mini-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px;
    margin-bottom: 16px;
    background: #fff;
    border: 1px solid #e0e6e9;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(30,45,38,.045);
}

.profile-mini-info {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}

.profile-mini-info img {
    width: 43px;
    height: 43px;
    border: 1px solid #e9ecef;
    border-radius: 50%;
    object-fit: cover;
}

.profile-mini-info strong {
    display: block;
    color: #39434b;
    font-size: 12px;
    font-weight: 700;
    max-width: 160px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.profile-mini-info small {
    display: block;
    color: #89939b;
    font-size: 10px;
    margin-top: 4px;
}

.profile-mini-card > a {
    color: #929aa2;
    font-size: 14px;
    padding: 5px;
}

/* =========================================
   PANEL KANAN
========================================= */

.right-panel {
    padding: 17px;
    margin-bottom: 16px;
    background: #fff;
    border: 1px solid #e0e6e9;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(30,45,38,.045);
}

.right-panel-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 16px;
}

.right-panel-heading h5 {
    color: #39434b;
    font-size: 13px;
    font-weight: 700;
    margin: 0 0 5px;
}

.right-panel-heading p {
    color: #89939b;
    font-size: 10px;
    margin: 0;
}

.right-panel-heading > a {
    color: #27835e;
    font-size: 10px;
    font-weight: 600;
}

.month-label {
    padding: 7px 10px;
    color: #27835e;
    background: #edf6f0;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 600;
}

.right-panel-body {
    display: flex;
    flex-direction: column;
}

/* =========================================
   KALENDER
========================================= */

.calendar-weekdays,
.calendar-days {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 7px;
}

.calendar-weekdays {
    margin-bottom: 8px;
}

.calendar-weekdays span {
    text-align: center;
    color: #7e8992;
    font-size: 10px;
    font-weight: 600;
}

.calendar-day {
    min-height: 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 5px;
    background: #f7f9fa;
    border: 1px solid #edf0f2;
    border-radius: 8px;
}

.calendar-day > span {
    color: #46515a;
    font-size: 14px;
    font-weight: 700;
}

.calendar-day small {
    color: #89939b;
    font-size: 9px;
}

.calendar-day.calendar-today {
    background: #27835e;
    border-color: #27835e;
    box-shadow: 0 4px 10px rgba(39,131,94,.18);
}

.calendar-today > span,
.calendar-today small {
    color: #fff;
}

.calendar-note {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    padding-top: 13px;
    margin-top: 13px;
    border-top: 1px solid #f0f2f3;
    color: #7e8992;
    font-size: 10px;
    line-height: 1.7;
}

.calendar-dot {
    width: 8px;
    height: 8px;
    flex-shrink: 0;
    margin-top: 4px;
    border-radius: 50%;
    background: #27835e;
}

/* =========================================
   JANJI TEMU
========================================= */

.right-appointment {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 11px 0;
    border-bottom: 1px solid #f0f2f3;
}

.right-appointment:last-child {
    border-bottom: none;
}

.right-appointment-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    color: #27835e;
    background: #eaf4ee;
    border-radius: 8px;
    font-size: 14px;
}

.right-appointment-detail {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.right-appointment-detail strong {
    color: #4b555e;
    font-size: 11px;
    font-weight: 600;
}

.right-appointment-detail small {
    color: #89939b;
    font-size: 9.5px;
    margin-top: 5px;
}

.right-appointment-detail span {
    color: #27835e;
    font-size: 9.5px;
    margin-top: 5px;
}

.right-panel-action {
    display: block;
    text-align: center;
    padding: 10px;
    margin-top: 12px;
    border: 1px solid #dce9e1;
    border-radius: 7px;
    color: #27835e;
    font-size: 10px;
    font-weight: 600;
    transition: .2s;
}

.right-panel-action:hover {
    background: #27835e;
    color: #fff;
    text-decoration: none;
}

.right-panel-action i {
    margin-right: 6px;
}

/* =========================================
   NOTIFIKASI
========================================= */

.notification-total {
    padding: 5px 9px;
    color: #27835e;
    background: #edf6f0;
    border-radius: 15px;
    font-size: 10px;
    font-weight: 700;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 11px 0;
    border-bottom: 1px solid #f0f2f3;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 35px;
    height: 35px;
    flex-shrink: 0;
    background: #f0ebf8;
    color: #866db2;
    border-radius: 8px;
    font-size: 14px;
}

.notification-detail {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.notification-detail strong {
    color: #4b555e;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.6;
}

.notification-detail small {
    color: #89939b;
    font-size: 9.5px;
    margin-top: 5px;
}

/* =========================================
   DATA KOSONG
========================================= */

.right-empty {
    display: flex;
    align-items: center;
    flex-direction: column;
    text-align: center;
    padding: 20px 8px;
}

.right-empty i {
    color: #c7cdd2;
    font-size: 24px;
    margin-bottom: 9px;
}

.right-empty strong {
    color: #59636c;
    font-size: 11px;
}

.right-empty small {
    color: #89939b;
    font-size: 9.5px;
    margin-top: 5px;
}

/* =========================================
   BANTUAN
========================================= */

.help-card {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px;
    background: #edf5ef;
    border: 1px solid #dce9e1;
    border-radius: 10px;
    margin-bottom: 18px;
}

.help-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: #d8eadf;
    color: #27835e;
    border-radius: 9px;
    font-size: 15px;
}

.help-card strong {
    color: #315c43;
    font-size: 12px;
}

.help-card p {
    color: #748c7b;
    font-size: 10px;
    line-height: 1.7;
    margin: 6px 0 9px;
}

.help-card a {
    color: #27835e;
    font-size: 10px;
    font-weight: 700;
}

.help-card a:hover {
    text-decoration: none;
}

/* =========================================
   FOOTER
========================================= */

.dashboard-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 15px 2px 20px;
    color: #89939b;
}

.dashboard-footer span {
    color: #7e8992;
    font-size: 10px;
    font-weight: 600;
}

.dashboard-footer span i {
    color: #27835e;
    margin-right: 6px;
}

.dashboard-footer small {
    font-size: 9.5px;
}

/* =========================================
   RESPONSIVE TABLET
========================================= */

@media (max-width: 991.98px) {

    .dashboard-right {
        padding-left: 7.5px;
        padding-right: 7.5px;
    }

    .dashboard-right {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 12px;
    }

    .profile-mini-card,
    .calendar-panel,
    .help-card {
        grid-column: 1 / -1;
    }
}

/* =========================================
   RESPONSIVE HP
========================================= */

@media (max-width: 575.98px) {

    .kua-dashboard {
        padding-top: 16px;
    }

    .kua-dashboard .container-fluid {
        padding-left: 12px;
        padding-right: 12px;
    }

    .dashboard-topbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .dashboard-topbar h1 {
        font-size: 23px;
    }

    .dashboard-topbar p {
        font-size: 12px;
    }

    .welcome-card {
        min-height: 185px;
        padding: 21px 18px;
    }

    .welcome-card-content {
        max-width: 100%;
    }

    .welcome-card h2 {
        font-size: 23px;
    }

    .welcome-card p {
        max-width: 100%;
        font-size: 11px;
    }

    .welcome-decoration {
        display: none;
    }

    .section-title h5 {
        font-size: 14px;
    }

    .section-title p {
        font-size: 10.5px;
    }

    .stat-card {
        min-height: 112px;
        padding: 11px;
    }

    .stat-card h3 {
        font-size: 23px;
    }

    .stat-label {
        font-size: 9px;
    }

    .stat-card small {
        font-size: 9px;
    }

    .kua-service-card {
        min-height: 158px;
        padding: 13px 11px;
    }

    .kua-service-card h6 {
        font-size: 11px;
    }

    .kua-service-card p {
        font-size: 9.5px;
    }

    .kua-service-card > span {
        font-size: 9.5px;
    }

    .dashboard-right {
        display: block;
        padding-left: 7.5px;
        padding-right: 7.5px;
    }

    .right-panel-heading h5 {
        font-size: 12px;
    }

    .kua-activity-table thead th,
    .kua-activity-table tbody td {
        font-size: 10px;
    }

    .dashboard-footer {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

@endsection