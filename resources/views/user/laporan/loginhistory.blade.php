
@extends('layouts.appuser')

@section('title', 'Laporan Riwayat Login')

@section('content')
@php
    $dataLaporan = $loginHistories instanceof \Illuminate\Pagination\AbstractPaginator
        ? collect($loginHistories->items())
        : collect($loginHistories ?? []);

    $jumlahLaporan = $totalData ?? 0;
    $jumlahInternal = $totalInternal ?? 0;
    $jumlahMasyarakat = $totalMasyarakat ?? 0;
    $jumlahAktif = $totalAktif ?? 0;

    $tanggalAwal = request('tanggalAwal');
    $tanggalAkhir = request('tanggalAkhir');
    $jenisAkun = request('jenisAkun');

    $formatDurasi = function ($login, $logout) {
        if (!$login) {
            return '-';
        }

        if (!$logout) {
            return 'Belum logout';
        }

        $detik = max(0, $login->diffInSeconds($logout));

        $jam = intdiv($detik, 3600);
        $menit = intdiv($detik % 3600, 60);
        $sisaDetik = $detik % 60;

        return sprintf('%02d:%02d:%02d', $jam, $menit, $sisaDetik);
    };

    $formatPerangkat = function ($userAgent) {
        if (!$userAgent) {
            return '-';
        }

        $browser = 'Browser tidak diketahui';

        if (stripos($userAgent, 'Edg/') !== false) {
            $browser = 'Microsoft Edge';
        } elseif (stripos($userAgent, 'Chrome/') !== false) {
            $browser = 'Google Chrome';
        } elseif (stripos($userAgent, 'Firefox/') !== false) {
            $browser = 'Mozilla Firefox';
        } elseif (stripos($userAgent, 'Safari/') !== false) {
            $browser = 'Safari';
        }

        $perangkat = 'Perangkat tidak diketahui';

        if (stripos($userAgent, 'Windows') !== false) {
            $perangkat = 'Windows';
        } elseif (stripos($userAgent, 'Android') !== false) {
            $perangkat = 'Android';
        } elseif (stripos($userAgent, 'iPhone') !== false) {
            $perangkat = 'iPhone';
        } elseif (stripos($userAgent, 'Macintosh') !== false) {
            $perangkat = 'Mac';
        } elseif (stripos($userAgent, 'Linux') !== false) {
            $perangkat = 'Linux';
        }

        return $browser . ' / ' . $perangkat;
    };
@endphp

<style>
    .laporan-page {
        --green: #15966c;
        --green-dark: #08744f;
        --green-soft: #e8f7f0;
        --text: #263d34;
        --muted: #7a9186;
        --border: #e3eee8;

        padding: 20px 26px 35px;
        color: var(--text);
        font-family: 'Poppins', sans-serif;
    }

    .laporan-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .laporan-heading {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .laporan-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--green-soft);
        color: var(--green-dark);
        font-size: 25px;
    }

    .laporan-heading h2 {
        font-size: 23px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .laporan-heading p {
        color: var(--muted);
        margin: 0;
        font-size: 12px;
    }

    .laporan-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .btn-laporan {
        border: 0;
        border-radius: 9px;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: .2s;
    }

    .btn-laporan-primary {
        background: var(--green-dark);
        color: #fff !important;
    }

    .btn-laporan-light {
        background: #fff;
        color: var(--text) !important;
        border: 1px solid var(--border);
    }

    .btn-laporan:hover {
        transform: translateY(-2px);
        opacity: .9;
    }

    .laporan-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 22px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 17px;
        display: flex;
        align-items: center;
        gap: 13px;
        box-shadow: 0 3px 12px rgba(30, 80, 55, .035);
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .stat-card h3 {
        margin: 0 0 4px;
        font-size: 22px;
        font-weight: 700;
    }

    .stat-card p {
        margin: 0;
        font-size: 11px;
        color: var(--muted);
    }

    .stat-green .stat-icon {
        background: #e8f7f0;
        color: #08744f;
    }

    .stat-blue .stat-icon {
        background: #eaf2ff;
        color: #3975c8;
    }

    .stat-purple .stat-icon {
        background: #f1edff;
        color: #7957c8;
    }

    .stat-orange .stat-icon {
        background: #fff3e5;
        color: #d9872c;
    }

    .laporan-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 13px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(30, 80, 55, .035);
        overflow: hidden;
    }

    .laporan-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .laporan-card-header h5 {
        font-size: 14px;
        font-weight: 700;
        margin: 0;
    }

    .laporan-card-body {
        padding: 20px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .filter-group label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 7px;
        color: var(--text);
    }

    .filter-group input,
    .filter-group select {
        width: 100%;
        height: 40px;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 0 11px;
        font-size: 12px;
        color: var(--text);
        background: #fff;
        outline: none;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(21, 150, 108, .08);
    }

    .filter-buttons {
        display: flex;
        gap: 8px;
        margin-top: 17px;
        flex-wrap: wrap;
    }

    .laporan-table-wrapper {
        overflow-x: auto;
    }

    .laporan-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1150px;
    }

    .laporan-table th {
        background: #f4faf6;
        color: #547264;
        font-size: 10px;
        font-weight: 700;
        padding: 13px 12px;
        white-space: nowrap;
        border-bottom: 1px solid var(--border);
    }

    .laporan-table td {
        padding: 13px 12px;
        font-size: 11px;
        border-bottom: 1px solid #edf3ef;
        vertical-align: middle;
    }

    .laporan-table tbody tr:hover {
        background: #fbfefc;
    }

    .akun-info strong {
        display: block;
        font-size: 11px;
        color: var(--text);
    }

    .akun-info small {
        display: block;
        color: var(--muted);
        font-size: 10px;
        margin-top: 3px;
    }

    .badge-jenis {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
    }

    .jenis-internal {
        color: #2867b2;
        background: #eaf2ff;
    }

    .jenis-masyarakat {
        color: #08744f;
        background: #e8f7f0;
    }

    .badge-sesi {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
        background: #fff3e5;
        color: #c47b20;
    }

    .badge-selesai {
        background: #e8f7f0;
        color: #08744f;
    }

    .laporan-empty {
        padding: 45px 20px !important;
        text-align: center;
        color: var(--muted);
    }

    .laporan-empty i {
        display: block;
        font-size: 35px;
        margin-bottom: 12px;
        color: #b7cec1;
    }

    .laporan-footer {
        padding: 15px 20px;
        border-top: 1px solid var(--border);
    }

    .laporan-footer nav {
        display: flex;
        justify-content: flex-end;
    }

    .laporan-footer .pagination {
        margin: 0;
    }

    .laporan-footer .page-link {
        color: var(--green-dark);
        font-size: 11px;
    }

    .laporan-footer .page-item.active .page-link {
        background: var(--green-dark);
        border-color: var(--green-dark);
        color: #fff;
    }

    @media(max-width: 992px) {
        .laporan-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .filter-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 576px) {
        .laporan-page {
            padding: 15px 12px 25px;
        }

        .laporan-stats,
        .filter-grid {
            grid-template-columns: 1fr;
        }

        .laporan-heading h2 {
            font-size: 19px;
        }
    }

    @media print {
        .laporan-actions,
        .filter-card,
        .laporan-footer {
            display: none !important;
        }

        .laporan-page {
            padding: 0;
        }

        .laporan-card,
        .stat-card {
            box-shadow: none;
        }
    }
</style>

<div class="laporan-page">

    {{-- HEADER --}}
    <div class="laporan-header">
        <div class="laporan-heading">
            <div class="laporan-icon">
                <i class="fas fa-history"></i>
            </div>

            <div>
                <h2>Laporan Riwayat Login</h2>
                <p>Monitoring aktivitas login Admin, Petugas, dan Masyarakat</p>
            </div>
        </div>

        <div class="laporan-actions">
            <a href="{{ route('user.laporan.loginHistory.cetak', request()->query()) }}"
               class="btn-laporan btn-laporan-light"
               target="_blank">
                <i class="fas fa-file-pdf text-danger"></i>
                Cetak PDF
            </a>

            <a href="{{ route('user.laporan.loginHistory.excel', request()->query()) }}"
               class="btn-laporan btn-laporan-primary">
                <i class="fas fa-file-excel"></i>
                Export Excel
            </a>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="laporan-stats">

        <div class="stat-card stat-green">
            <div class="stat-icon">
                <i class="fas fa-sign-in-alt"></i>
            </div>
            <div>
                <h3>{{ number_format($jumlahLaporan) }}</h3>
                <p>Total Aktivitas Login</p>
            </div>
        </div>

        <div class="stat-card stat-blue">
            <div class="stat-icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <div>
                <h3>{{ number_format($jumlahInternal) }}</h3>
                <p>Login Admin / Petugas</p>
            </div>
        </div>

        <div class="stat-card stat-purple">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <h3>{{ number_format($jumlahMasyarakat) }}</h3>
                <p>Login Masyarakat</p>
            </div>
        </div>

        <div class="stat-card stat-orange">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <h3>{{ number_format($jumlahAktif) }}</h3>
                <p>Sesi Belum Logout</p>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="laporan-card filter-card">
        <div class="laporan-card-header">
            <h5>
                <i class="fas fa-filter mr-2" style="color:#15966c"></i>
                Filter Laporan
            </h5>
        </div>

        <div class="laporan-card-body">
            <form method="GET"
                  action="{{ route('user.laporan.loginHistory') }}">

                <div class="filter-grid">

                    <div class="filter-group">
                        <label>Tanggal Awal</label>
                        <input type="date"
                               name="tanggalAwal"
                               value="{{ $tanggalAwal }}">
                    </div>

                    <div class="filter-group">
                        <label>Tanggal Akhir</label>
                        <input type="date"
                               name="tanggalAkhir"
                               value="{{ $tanggalAkhir }}">
                    </div>

                    <div class="filter-group">
                        <label>Jenis Akun</label>
                        <select name="jenisAkun">
                            <option value="">Semua Jenis Akun</option>
                            <option value="internal" {{ $jenisAkun === 'internal' ? 'selected' : '' }}>
                                Admin / Petugas
                            </option>
                            <option value="masyarakat" {{ $jenisAkun === 'masyarakat' ? 'selected' : '' }}>
                                Masyarakat
                            </option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Pencarian</label>
                        <input type="text"
                               name="cari"
                               placeholder="Nama, username, atau IP..."
                               value="{{ request('cari') }}">
                    </div>

                </div>

                <div class="filter-buttons">
                    <button type="submit"
                            class="btn-laporan btn-laporan-primary">
                        <i class="fas fa-search"></i>
                        Terapkan Filter
                    </button>

                    <a href="{{ route('user.laporan.loginHistory') }}"
                       class="btn-laporan btn-laporan-light">
                        <i class="fas fa-sync-alt"></i>
                        Reset
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="laporan-card">

        <div class="laporan-card-header">
            <h5>
                <i class="fas fa-list mr-2" style="color:#15966c"></i>
                Data Riwayat Login
            </h5>

            <span style="font-size:11px;color:#7a9186">
                {{ $loginHistories->total() }} data ditemukan
            </span>
        </div>

        <div class="laporan-table-wrapper">
            <table class="laporan-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengguna</th>
                        <th>Username</th>
                        <th>Jenis Akun</th>
                        <th>IP Address</th>
                        <th>Perangkat / Browser</th>
                        <th>Waktu Login</th>
                        <th>Waktu Logout</th>
                        <th>Durasi Sesi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($loginHistories as $index => $item)
                        @php
                            $akun = $item->user ?? $item->masyarakat;

                            $jenisInternal = !is_null($item->userId);
                        @endphp

                        <tr>
                            <td>
                                {{ $loginHistories->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="akun-info">
                                    <strong>{{ $akun->nama ?? 'Akun tidak tersedia' }}</strong>
                                    <small>
                                        {{ $jenisInternal ? 'Pengguna internal' : 'Masyarakat' }}
                                    </small>
                                </div>
                            </td>

                            <td>
                                {{ $akun->username ?? '-' }}
                            </td>

                            <td>
                                <span class="badge-jenis {{ $jenisInternal ? 'jenis-internal' : 'jenis-masyarakat' }}">
                                    {{ $jenisInternal ? 'Admin / Petugas' : 'Masyarakat' }}
                                </span>
                            </td>

                            <td>
                                {{ $item->ipAddress ?? '-' }}
                            </td>

                            <td>
                                <div class="akun-info">
                                    <strong>
                                        {{ $formatPerangkat($item->userAgent) }}
                                    </strong>
                                    <small title="{{ $item->userAgent }}">
                                        {{ \Illuminate\Support\Str::limit($item->userAgent ?? '-', 45) }}
                                    </small>
                                </div>
                            </td>

                            <td>
                                {{ $item->loginAt?->format('d/m/Y H:i:s') ?? '-' }}
                            </td>

                            <td>
                                {{ $item->logoutAt?->format('d/m/Y H:i:s') ?? '-' }}
                            </td>

                            <td>
                                @if($item->logoutAt)
                                    <span class="badge-sesi badge-selesai">
                                        {{ $formatDurasi($item->loginAt, $item->logoutAt) }}
                                    </span>
                                @else
                                    <span class="badge-sesi">
                                        Belum logout
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="laporan-empty">
                                <i class="fas fa-history"></i>
                                <strong>Belum ada riwayat login</strong>
                                <div style="font-size:11px;margin-top:5px">
                                    Data riwayat login tidak ditemukan pada periode atau filter yang dipilih.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($loginHistories->hasPages())
            <div class="laporan-footer">
                {{ $loginHistories->links() }}
            </div>
        @endif

    </div>

    <div style="text-align:right;color:#91a69b;font-size:10px;margin-top:12px">
        Laporan Riwayat Login · Konsultasi Digital KUA
    </div>

</div>
@endsection
