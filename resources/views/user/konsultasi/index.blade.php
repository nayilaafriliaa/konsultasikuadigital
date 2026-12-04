
@extends('layouts.appuser')

@section('title', 'Data Konsultasi')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | Penyesuaian data dari Controller
    |--------------------------------------------------------------------------
    | View ini dipakai bersama oleh Admin dan Petugas.
    | Controller sebelumnya mengirim paginator dengan nama $konsultasi,
    | sedangkan bagian tabel menggunakan $konsultasis.
    */

    $konsultasis = $konsultasis ?? $konsultasi ?? collect();

    $formatKategori = [
        'pernikahan' => 'Pernikahan',
        'perceraian' => 'Perceraian',
        'keluarga' => 'Keluarga',
        'rujuk' => 'Rujuk',
        'waris' => 'Waris',
        'keagamaan' => 'Keagamaan',
        'lainnya' => 'Lainnya',
    ];

    $formatStatus = [
        'menunggu' => 'Menunggu',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    // Gunakan daftar dari Controller jika tersedia.
    $kategoriList = $kategoriList ?? $formatKategori;

    // Statistik dapat dikirim sebagai variabel terpisah atau melalui array $statistik.
    $statistik = $statistik ?? [];

    $totalKonsultasi = $totalKonsultasi ?? data_get($statistik, 'total', 0);
    $totalMenunggu = $totalMenunggu ?? data_get($statistik, 'menunggu', 0);
    $totalDiproses = $totalDiproses ?? data_get($statistik, 'diproses', 0);
    $totalSelesai = $totalSelesai ?? data_get($statistik, 'selesai', 0);
    $totalDibatalkan = $totalDibatalkan ?? data_get($statistik, 'dibatalkan', 0);

    // Tentukan nama route sesuai halaman Admin atau Petugas.
    $routeKonsultasi = request()->routeIs('petugas.*')
        ? 'petugas.konsultasi'
        : 'user.konsultasi';
@endphp

<style>
    .konsultasi-page {
        padding: 10px 8px 30px;
        color: #344054;
    }

    .konsultasi-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .konsultasi-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .konsultasi-heading-icon {
        width: 49px;
        height: 49px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #e8f5ef;
        color: #087a55;
        font-size: 21px;
    }

    .konsultasi-heading h3 {
        font-size: 21px;
        font-weight: 700;
        color: #25352f;
        margin: 0 0 5px;
    }

    .konsultasi-heading p {
        color: #87918c;
        font-size: 13px;
        margin: 0;
    }

    .konsultasi-total-label {
        background: #e8f5ef;
        color: #087a55;
        border-radius: 30px;
        padding: 8px 14px;
        font-size: 12px;
        font-weight: 600;
    }

    /* Statistik */
    .konsultasi-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 23px;
    }

    .konsultasi-stat {
        background: #fff;
        border: 1px solid #edf0ee;
        border-radius: 13px;
        padding: 17px;
        min-height: 112px;
        box-shadow: 0 3px 12px rgba(28, 53, 40, .035);
        transition: .2s ease;
    }

    .konsultasi-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(28, 53, 40, .07);
    }

    .konsultasi-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .konsultasi-stat-label {
        font-size: 12px;
        font-weight: 600;
        color: #7b8781;
    }

    .konsultasi-stat-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 14px;
    }

    .konsultasi-stat-number {
        font-size: 25px;
        font-weight: 700;
        color: #263b31;
        line-height: 1;
    }

    .stat-green .konsultasi-stat-icon {
        color: #087a55;
        background: #e8f5ef;
    }

    .stat-orange .konsultasi-stat-icon {
        color: #d18a22;
        background: #fff4df;
    }

    .stat-blue .konsultasi-stat-icon {
        color: #4384bd;
        background: #eaf3fb;
    }

    .stat-purple .konsultasi-stat-icon {
        color: #8462b7;
        background: #f2edfa;
    }

    .stat-red .konsultasi-stat-icon {
        color: #d35b5b;
        background: #fff0f0;
    }

    /* Panel */
    .konsultasi-panel {
        background: #fff;
        border: 1px solid #edf0ee;
        border-radius: 14px;
        box-shadow: 0 3px 14px rgba(28, 53, 40, .035);
        overflow: hidden;
    }

    .konsultasi-panel-header {
        padding: 19px 21px;
        border-bottom: 1px solid #eef1ef;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .konsultasi-panel-title {
        font-size: 15px;
        font-weight: 700;
        color: #34463c;
        margin: 0;
    }

    .konsultasi-panel-title i {
        color: #0a875e;
        margin-right: 8px;
    }

    .konsultasi-panel-body {
        padding: 20px;
    }

    /* Filter */
    .konsultasi-filter {
        display: grid;
        grid-template-columns: minmax(220px, 1.6fr) minmax(150px, .9fr) minmax(150px, .9fr) auto auto;
        gap: 10px;
        align-items: center;
        margin-bottom: 19px;
    }

    .konsultasi-input,
    .konsultasi-select {
        height: 40px;
        border: 1px solid #e5eae7;
        border-radius: 8px;
        font-size: 12px;
        color: #46534b;
        background-color: #fff;
        width: 100%;
        padding: 0 12px;
        outline: none;
        transition: .2s;
    }

    .konsultasi-input:focus,
    .konsultasi-select:focus {
        border-color: #15966c;
        box-shadow: 0 0 0 3px rgba(21, 150, 108, .09);
    }

    .konsultasi-search {
        position: relative;
    }

    .konsultasi-search i {
        position: absolute;
        left: 13px;
        top: 13px;
        color: #9ba69f;
        font-size: 13px;
    }

    .konsultasi-search input {
        padding-left: 35px;
    }

    .btn-konsultasi-filter {
        height: 40px;
        padding: 0 16px;
        border: none;
        border-radius: 8px;
        background: #087a55;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-konsultasi-filter:hover {
        background: #066443;
        color: #fff;
    }

    .btn-konsultasi-reset {
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 13px;
        border: 1px solid #e5eae7;
        border-radius: 8px;
        color: #6d7971;
        background: #fff;
        font-size: 12px;
        text-decoration: none !important;
        white-space: nowrap;
    }

    .btn-konsultasi-reset:hover {
        background: #f6f8f6;
        color: #087a55;
    }

    /* Tabel */
    .konsultasi-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .konsultasi-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 920px;
    }

    .konsultasi-table thead th {
        background: #f7f9f7;
        color: #78847d;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
        padding: 13px 14px;
        border-top: 1px solid #edf0ee;
        border-bottom: 1px solid #edf0ee;
        white-space: nowrap;
    }

    .konsultasi-table tbody td {
        padding: 15px 14px;
        border-bottom: 1px solid #f0f2f0;
        vertical-align: middle;
        font-size: 12px;
        color: #56635b;
    }

    .konsultasi-table tbody tr:hover {
        background: #fbfdfb;
    }

    .konsultasi-code {
        color: #087a55;
        font-weight: 700;
        font-size: 11px;
        display: block;
        margin-bottom: 5px;
    }

    .konsultasi-subtitle {
        color: #34463c;
        font-weight: 600;
        font-size: 12px;
        display: block;
        max-width: 210px;
        white-space: normal;
        line-height: 1.5;
    }

    .konsultasi-person {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 150px;
    }

    .konsultasi-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #e8f5ef;
        color: #087a55;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 12px;
        flex-shrink: 0;
    }

    .konsultasi-person-name {
        color: #34463c;
        font-weight: 600;
        display: block;
        font-size: 12px;
    }

    .konsultasi-person-role {
        color: #9aa49e;
        display: block;
        font-size: 10px;
        margin-top: 3px;
    }

    .konsultasi-category {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 6px;
        background: #f0f5f1;
        color: #5c7163;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .konsultasi-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .konsultasi-status i {
        font-size: 6px;
    }

    .status-menunggu {
        color: #bd8124;
        background: #fff5e3;
    }

    .status-diproses {
        color: #347bb5;
        background: #eaf4fc;
    }

    .status-selesai {
        color: #16845b;
        background: #e8f6ef;
    }

    .status-dibatalkan {
        color: #c65353;
        background: #fff0f0;
    }

    .konsultasi-date {
        font-size: 11px;
        color: #59675f;
        white-space: nowrap;
    }

    .konsultasi-date small {
        display: block;
        color: #a0aaa3;
        margin-top: 4px;
        font-size: 10px;
    }

    .btn-konsultasi-detail {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid #dcebe2;
        background: #f2f8f4;
        color: #087a55;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: .2s;
    }

    .btn-konsultasi-detail:hover {
        background: #087a55;
        color: #fff;
        border-color: #087a55;
    }

    .konsultasi-empty {
        text-align: center;
        padding: 55px 20px !important;
        color: #9aa49e !important;
    }

    .konsultasi-empty i {
        display: block;
        font-size: 34px;
        color: #cbd8ce;
        margin-bottom: 12px;
    }

    .konsultasi-empty strong {
        color: #53645a;
        font-size: 14px;
        display: block;
        margin-bottom: 5px;
    }

    .konsultasi-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 17px;
    }

    .konsultasi-pagination-info {
        font-size: 11px;
        color: #8b968f;
    }

    .konsultasi-pagination nav {
        margin-left: auto;
    }

    .konsultasi-pagination .pagination {
        margin-bottom: 0;
    }

    .konsultasi-pagination .page-link {
        color: #087a55;
        border-color: #e7eee9;
        font-size: 11px;
    }

    .konsultasi-pagination .page-item.active .page-link {
        background: #087a55;
        border-color: #087a55;
        color: #fff;
    }

    @media (max-width: 1100px) {
        .konsultasi-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .konsultasi-filter {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .konsultasi-search {
            grid-column: span 2;
        }
    }

    @media (max-width: 600px) {
        .konsultasi-page {
            padding: 5px 0 20px;
        }

        .konsultasi-heading h3 {
            font-size: 18px;
        }

        .konsultasi-heading-icon {
            width: 42px;
            height: 42px;
        }

        .konsultasi-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .konsultasi-stat {
            padding: 13px;
            min-height: 100px;
        }

        .konsultasi-stat-number {
            font-size: 22px;
        }

        .konsultasi-filter {
            grid-template-columns: 1fr;
        }

        .konsultasi-search {
            grid-column: auto;
        }

        .konsultasi-panel-body {
            padding: 13px;
        }

        .konsultasi-panel-header {
            padding: 16px;
        }
    }
</style>

<div class="konsultasi-page">

    {{-- HEADER --}}
    <div class="konsultasi-header">
        <div class="konsultasi-heading">
            <div class="konsultasi-heading-icon">
                <i class="fas fa-comments"></i>
            </div>

            <div>
                <h3>Data Konsultasi</h3>
                <p>Kelola dan pantau seluruh layanan konsultasi masyarakat.</p>
            </div>
        </div>

        <div class="konsultasi-total-label">
            <i class="fas fa-database mr-1"></i>
            {{ number_format($totalKonsultasi) }} Total Konsultasi
        </div>
    </div>


    {{-- STATISTIK --}}
    <div class="konsultasi-stats">

        <div class="konsultasi-stat stat-green">
            <div class="konsultasi-stat-top">
                <span class="konsultasi-stat-label">Total Konsultasi</span>
                <div class="konsultasi-stat-icon">
                    <i class="fas fa-comments"></i>
                </div>
            </div>
            <div class="konsultasi-stat-number">
                {{ number_format($totalKonsultasi) }}
            </div>
        </div>

        <div class="konsultasi-stat stat-orange">
            <div class="konsultasi-stat-top">
                <span class="konsultasi-stat-label">Menunggu</span>
                <div class="konsultasi-stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
            <div class="konsultasi-stat-number">
                {{ number_format($totalMenunggu) }}
            </div>
        </div>

        <div class="konsultasi-stat stat-blue">
            <div class="konsultasi-stat-top">
                <span class="konsultasi-stat-label">Diproses</span>
                <div class="konsultasi-stat-icon">
                    <i class="fas fa-spinner"></i>
                </div>
            </div>
            <div class="konsultasi-stat-number">
                {{ number_format($totalDiproses) }}
            </div>
        </div>

        <div class="konsultasi-stat stat-purple">
            <div class="konsultasi-stat-top">
                <span class="konsultasi-stat-label">Selesai</span>
                <div class="konsultasi-stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
            <div class="konsultasi-stat-number">
                {{ number_format($totalSelesai) }}
            </div>
        </div>

        <div class="konsultasi-stat stat-red">
            <div class="konsultasi-stat-top">
                <span class="konsultasi-stat-label">Dibatalkan</span>
                <div class="konsultasi-stat-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>
            <div class="konsultasi-stat-number">
                {{ number_format($totalDibatalkan) }}
            </div>
        </div>

    </div>


    {{-- PANEL DATA --}}
    <div class="konsultasi-panel">

        <div class="konsultasi-panel-header">
            <h5 class="konsultasi-panel-title">
                <i class="fas fa-list-ul"></i>
                Daftar Konsultasi Masyarakat
            </h5>

            <span class="text-muted" style="font-size:11px;">
                <i class="fas fa-sync-alt mr-1"></i>
                Data konsultasi terbaru
            </span>
        </div>

        <div class="konsultasi-panel-body">

            {{-- FILTER --}}
            <form action="{{ route($routeKonsultasi . '.index') }}"
                  method="GET"
                  class="konsultasi-filter">

                <div class="konsultasi-search">
                    <i class="fas fa-search"></i>

                    <input
                        type="text"
                        name="cari"
                        class="konsultasi-input"
                        placeholder="Cari kode, judul, atau nama masyarakat..."
                        value="{{ request('cari') }}">
                </div>

                <select name="kategori"
                        class="konsultasi-select"
                        onchange="this.form.submit()">

                    <option value="">Semua Kategori</option>

@foreach($kategoriList as $key => $kategori)
    <option value="{{ $key }}"
        {{ request('kategori') == $key ? 'selected' : '' }}>
        {{ $kategori }}
    </option>
@endforeach

                </select>

                <select name="status"
                        class="konsultasi-select"
                        onchange="this.form.submit()">

                    <option value="">Semua Status</option>

                    @foreach($formatStatus as $key => $status)
                        <option value="{{ $key }}"
                            {{ request('status') == $key ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach

                </select>

                <button type="submit" class="btn-konsultasi-filter">
                    <i class="fas fa-search mr-1"></i>
                    Cari
                </button>

                <a href="{{ route($routeKonsultasi . '.index') }}"
                   class="btn-konsultasi-reset">
                    <i class="fas fa-redo mr-1"></i>
                    Reset
                </a>

            </form>


            {{-- TABEL --}}
            <div class="konsultasi-table-wrapper">

                <table class="konsultasi-table">

                    <thead>
                        <tr>
                            <th width="55">No.</th>
                            <th>Informasi Konsultasi</th>
                            <th>Masyarakat</th>
                            <th>Petugas</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th width="75" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($konsultasis as $index => $konsultasi)

                            @php
                                $statusClass = [
                                    'menunggu' => 'status-menunggu',
                                    'diproses' => 'status-diproses',
                                    'selesai' => 'status-selesai',
                                    'dibatalkan' => 'status-dibatalkan',
                                ][$konsultasi->status] ?? 'status-menunggu';

                                $namaMasyarakat = $konsultasi->masyarakat->nama ?? 'Masyarakat';
                                $namaPetugas = $konsultasi->petugas->nama ?? 'Belum ditugaskan';
                            @endphp

                            <tr>

                                <td>
                                    {{ $konsultasis->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="konsultasi-code">
                                        {{ $konsultasi->kodeKonsultasi }}
                                    </span>

                                    <span class="konsultasi-subtitle">
                                        {{ $konsultasi->judul }}
                                    </span>
                                </td>

                                <td>
                                    <div class="konsultasi-person">
                                        <div class="konsultasi-avatar">
                                            {{ strtoupper(substr($namaMasyarakat, 0, 1)) }}
                                        </div>

                                        <div>
                                            <span class="konsultasi-person-name">
                                                {{ $namaMasyarakat }}
                                            </span>

                                            <span class="konsultasi-person-role">
                                                Pemohon konsultasi
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="konsultasi-person">
                                        <div class="konsultasi-avatar"
                                             style="background:#edf2fa;color:#5576a6;">
                                            {{ $konsultasi->petugas
                                                ? strtoupper(substr($namaPetugas, 0, 1))
                                                : '?' }}
                                        </div>

                                        <div>
                                            <span class="konsultasi-person-name">
                                                {{ $namaPetugas }}
                                            </span>

                                            <span class="konsultasi-person-role">
                                                {{ $konsultasi->petugas ? 'Petugas KUA' : 'Belum ditugaskan' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="konsultasi-category">
                                        {{ $formatKategori[$konsultasi->kategori] ?? ucfirst($konsultasi->kategori) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="konsultasi-status {{ $statusClass }}">
                                        <i class="fas fa-circle"></i>
                                        {{ $formatStatus[$konsultasi->status] ?? ucfirst($konsultasi->status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="konsultasi-date">
                                        {{ $konsultasi->created_at
                                            ? $konsultasi->created_at->format('d/m/Y')
                                            : '-' }}

                                        <small>
                                            {{ $konsultasi->created_at
                                                ? $konsultasi->created_at->format('H:i') . ' WIB'
                                                : '-' }}
                                        </small>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <a href="{{ route($routeKonsultasi . '.show', $konsultasi->id) }}"
                                       class="btn-konsultasi-detail"
                                       title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="konsultasi-empty">
                                    <i class="fas fa-comments"></i>

                                    <strong>Belum Ada Data Konsultasi</strong>

                                    Tidak ditemukan konsultasi yang sesuai dengan pencarian.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="konsultasi-pagination">

                <div class="konsultasi-pagination-info">
                    @if($konsultasis->total() > 0)
                        Menampilkan
                        <strong>{{ $konsultasis->firstItem() }}</strong>
                        sampai
                        <strong>{{ $konsultasis->lastItem() }}</strong>
                        dari
                        <strong>{{ $konsultasis->total() }}</strong>
                        konsultasi
                    @else
                        Tidak ada data konsultasi
                    @endif
                </div>

                <div>
                    {{ $konsultasis->links() }}
                </div>

            </div>

        </div>
    </div>

</div>

@endsection
