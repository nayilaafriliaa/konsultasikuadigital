
@extends('layouts.appuser')

@section('title', 'Laporan Masyarakat')

@section('content')
@php
    $paginator = $masyarakats ?? null;

    $dataLaporan = $paginator instanceof \Illuminate\Pagination\AbstractPaginator
        ? collect($paginator->items())
        : collect($paginator ?? []);

    $jumlahLaporan = $paginator instanceof \Illuminate\Pagination\AbstractPaginator
        ? $paginator->total()
        : $dataLaporan->count();

    $jumlahPending = $totalPending ?? 0;
    $jumlahDisetujui = $totalDisetujui ?? 0;
    $jumlahDitolak = $totalDitolak ?? 0;

    $tanggalAwal = request('tanggalAwal');
    $tanggalAkhir = request('tanggalAkhir');
    $statusFilter = request('status');

    $formatTanggal = function ($tanggal) {
        return $tanggal
            ? \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y')
            : '-';
    };

    $statusLabel = [
        'pending' => 'Menunggu Persetujuan',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
    ];
@endphp

<style>
    .laporan-page {
        --green: #15966c;
        --green-dark: #08744f;
        --green-soft: #e8f7f0;
        --text: #263d34;
        --muted: #7a9186;
        --border: #e3eee8;

        width: 100%;
        max-width: 100%;
        padding: 20px 26px 35px;
        color: var(--text);
        box-sizing: border-box;
    }

    .laporan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .laporan-heading {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .laporan-heading-icon {
        width: 60px;
        height: 60px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 17px;
        background: linear-gradient(135deg, #e3f7ed, #c8efdc);
        color: var(--green-dark);
        font-size: 25px;
    }

    .laporan-heading h2 {
        margin: 0 0 5px;
        font-size: 23px;
        font-weight: 700;
        color: #183d2e;
    }

    .laporan-heading p {
        margin: 0;
        font-size: 13px;
        color: var(--muted);
    }

    .laporan-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    .btn-laporan {
        border: none;
        border-radius: 9px;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        cursor: pointer;
        transition: .2s;
    }

    .btn-laporan-primary {
        color: #fff !important;
        background: var(--green-dark);
    }

    .btn-laporan-primary:hover {
        background: #065c40;
        color: #fff;
    }

    .btn-laporan-light {
        color: var(--green-dark) !important;
        background: #edf7f2;
        border: 1px solid #d9eee3;
    }

    .btn-laporan-light:hover {
        background: #dff1e7;
    }

    .laporan-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 23px;
    }

    .laporan-stat {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
        box-shadow: 0 3px 12px rgba(20, 75, 50, .035);
    }

    .laporan-stat-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .stat-total .laporan-stat-icon {
        background: #e8f7f0;
        color: #08744f;
    }

    .stat-pending .laporan-stat-icon {
        background: #fff5df;
        color: #d59620;
    }

    .stat-disetujui .laporan-stat-icon {
        background: #e6f7ed;
        color: #20965c;
    }

    .stat-ditolak .laporan-stat-icon {
        background: #fdeaea;
        color: #c24b4b;
    }

    .laporan-stat small {
        display: block;
        color: var(--muted);
        font-size: 11px;
        margin-bottom: 4px;
    }

    .laporan-stat h3 {
        margin: 0;
        font-size: 23px;
        font-weight: 700;
        color: #244334;
    }

    .laporan-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 13px;
        margin-bottom: 20px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(20, 75, 50, .035);
    }

    .laporan-card-header {
        padding: 16px 19px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .laporan-card-header h5 {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        color: #244334;
    }

    .laporan-card-header h5 i {
        color: var(--green);
        margin-right: 7px;
    }

    .laporan-card-body {
        padding: 19px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        align-items: end;
    }

    .filter-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 7px;
        color: #526b5e;
    }

    .filter-group input,
    .filter-group select {
        width: 100%;
        height: 39px;
        padding: 8px 11px;
        border: 1px solid #dce9e1;
        border-radius: 8px;
        background: #fff;
        color: #344c40;
        font-size: 12px;
        outline: none;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 2px rgba(21, 150, 108, .10);
    }

    .filter-buttons {
        display: flex;
        gap: 8px;
        margin-top: 16px;
    }

    .laporan-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .laporan-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
    }

    .laporan-table thead th {
        background: #f4faf6;
        color: #587365;
        padding: 13px 14px;
        text-align: left;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        border-bottom: 1px solid var(--border);
    }

    .laporan-table tbody td {
        padding: 13px 14px;
        border-bottom: 1px solid #edf3ef;
        font-size: 12px;
        color: #40594c;
        vertical-align: middle;
    }

    .laporan-table tbody tr:hover {
        background: #fbfefc;
    }

    .nama-masyarakat {
        font-weight: 700;
        color: #2d4939;
    }

    .username-masyarakat {
        color: #81968a;
        font-size: 11px;
    }

    .badge-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff3d9;
        color: #ad7817;
    }

    .status-disetujui {
        background: #e4f6eb;
        color: #18804a;
    }

    .status-ditolak {
        background: #fdeaea;
        color: #c24b4b;
    }

    .laporan-empty {
        padding: 45px 15px !important;
        text-align: center;
        color: #91a59a !important;
    }

    .laporan-empty i {
        display: block;
        font-size: 35px;
        margin-bottom: 12px;
        color: #b4cfc0;
    }

    .laporan-footer {
        padding: 14px 18px;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        color: var(--muted);
        font-size: 11px;
    }

    .laporan-footer .pagination {
        margin: 0;
    }

    .laporan-footer .page-link {
        font-size: 11px;
        color: var(--green-dark);
    }

    @media (max-width: 992px) {
        .laporan-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .laporan-page {
            padding: 13px 9px 25px;
        }

        .laporan-heading-icon {
            width: 48px;
            height: 48px;
            font-size: 20px;
        }

        .laporan-heading h2 {
            font-size: 19px;
        }

        .laporan-heading p {
            font-size: 11px;
        }

        .laporan-stats {
            gap: 9px;
        }

        .laporan-stat {
            padding: 12px;
            gap: 9px;
        }

        .laporan-stat-icon {
            width: 35px;
            height: 35px;
            font-size: 15px;
        }

        .laporan-stat h3 {
            font-size: 19px;
        }

        .filter-grid {
            grid-template-columns: 1fr;
        }

        .laporan-card-body {
            padding: 14px;
        }

        .laporan-actions {
            width: 100%;
        }

        .laporan-actions .btn-laporan {
            flex: 1;
        }
    }

    @media print {
        @page {
            size: landscape;
            margin: 12mm;
        }

        body {
            background: #fff !important;
        }

        .main-sidebar,
        .main-header,
        .main-footer,
        .laporan-actions,
        .filter-card,
        .laporan-footer .pagination {
            display: none !important;
        }

        .content-wrapper {
            margin-left: 0 !important;
            min-height: auto !important;
        }

        .content-wrapper .content {
            padding: 0 !important;
        }

        .laporan-page {
            padding: 0 !important;
        }

        .laporan-card,
        .laporan-stat {
            box-shadow: none !important;
            break-inside: avoid;
        }

        .laporan-table {
            min-width: 100%;
        }

        .laporan-table thead th,
        .laporan-table tbody td {
            font-size: 9px;
            padding: 8px;
        }

        .laporan-table-wrapper {
            overflow: visible;
        }
    }
</style>

<div class="laporan-page">

    {{-- HEADER --}}
    <div class="laporan-header">

        <div class="laporan-heading">
            <div class="laporan-heading-icon">
                <i class="fas fa-users"></i>
            </div>

            <div>
                <h2>Laporan Masyarakat</h2>
                <p>Kelola, pantau, dan cetak rekap data pendaftaran masyarakat.</p>
            </div>
        </div>

        {{-- TOMBOL DOWNLOAD --}}
        <div class="laporan-actions">

            <a href="{{ route('user.laporan.masyarakat.cetak', request()->query()) }}"
               class="btn-laporan btn-laporan-light">
                <i class="fas fa-file-pdf"></i>
                Download PDF
            </a>

            <a href="{{ route('user.laporan.masyarakat.excel', request()->query()) }}"
               class="btn-laporan btn-laporan-primary">
                <i class="fas fa-file-excel"></i>
                Download Excel
            </a>

            <button type="button"
                    class="btn-laporan btn-laporan-light"
                    onclick="window.print()">
                <i class="fas fa-print"></i>
                Cetak
            </button>

        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="laporan-stats">

        <div class="laporan-stat stat-total">
            <div class="laporan-stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <small>Total Masyarakat</small>
                <h3>{{ number_format($jumlahLaporan) }}</h3>
            </div>
        </div>

        <div class="laporan-stat stat-pending">
            <div class="laporan-stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <small>Menunggu Persetujuan</small>
                <h3>{{ number_format($jumlahPending) }}</h3>
            </div>
        </div>

        <div class="laporan-stat stat-disetujui">
            <div class="laporan-stat-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <div>
                <small>Disetujui</small>
                <h3>{{ number_format($jumlahDisetujui) }}</h3>
            </div>
        </div>

        <div class="laporan-stat stat-ditolak">
            <div class="laporan-stat-icon">
                <i class="fas fa-user-times"></i>
            </div>
            <div>
                <small>Ditolak</small>
                <h3>{{ number_format($jumlahDitolak) }}</h3>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="laporan-card filter-card">

        <div class="laporan-card-header">
            <h5>
                <i class="fas fa-filter"></i>
                Filter Laporan
            </h5>
        </div>

        <div class="laporan-card-body">

            <form action="{{ route('user.laporan.masyarakat') }}" method="GET">

                <div class="filter-grid">

                    <div class="filter-group">
                        <label for="tanggalAwal">Tanggal Awal Pendaftaran</label>
                        <input type="date"
                               id="tanggalAwal"
                               name="tanggalAwal"
                               value="{{ $tanggalAwal }}">
                    </div>

                    <div class="filter-group">
                        <label for="tanggalAkhir">Tanggal Akhir Pendaftaran</label>
                        <input type="date"
                               id="tanggalAkhir"
                               name="tanggalAkhir"
                               value="{{ $tanggalAkhir }}">
                    </div>

                    <div class="filter-group">
                        <label for="status">Status Akun</label>

                        <select name="status" id="status">
                            <option value="">Semua Status</option>

                            <option value="pending"
                                {{ $statusFilter == 'pending' ? 'selected' : '' }}>
                                Menunggu Persetujuan
                            </option>

                            <option value="disetujui"
                                {{ $statusFilter == 'disetujui' ? 'selected' : '' }}>
                                Disetujui
                            </option>

                            <option value="ditolak"
                                {{ $statusFilter == 'ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>
                        </select>
                    </div>

                </div>

                <div class="filter-buttons">

                    <button type="submit"
                            class="btn-laporan btn-laporan-primary">
                        <i class="fas fa-search"></i>
                        Terapkan Filter
                    </button>

                    <a href="{{ route('user.laporan.masyarakat') }}"
                       class="btn-laporan btn-laporan-light">
                        <i class="fas fa-sync-alt"></i>
                        Reset
                    </a>

                </div>

            </form>

        </div>
    </div>

    {{-- TABEL LAPORAN --}}
    <div class="laporan-card">

        <div class="laporan-card-header">

            <h5>
                <i class="fas fa-table"></i>
                Data Laporan Masyarakat
            </h5>

            <span style="font-size:11px;color:#81968a;">
                {{ number_format($jumlahLaporan) }} data
            </span>

        </div>

        <div class="laporan-table-wrapper">

            <table class="laporan-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Masyarakat</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Nomor HP</th>
                        <th>Alamat</th>
                        <th>Tanggal Pendaftaran</th>
                        <th>Tanggal Persetujuan</th>
                        <th>Status Akun</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($dataLaporan as $index => $item)

                        @php
                            $status = $item->status ?? 'pending';

                            $nomor = $paginator instanceof \Illuminate\Pagination\AbstractPaginator
                                ? $paginator->firstItem() + $index
                                : $index + 1;
                        @endphp

                        <tr>

                            <td>{{ $nomor }}</td>

                            <td>
                                <span class="nama-masyarakat">
                                    {{ $item->nama ?? '-' }}
                                </span>
                            </td>

                            <td>{{ $item->username ?? '-' }}</td>

                            <td>{{ $item->email ?? '-' }}</td>

                            <td>{{ $item->noHp ?? '-' }}</td>

                            <td>{{ $item->alamat ?? '-' }}</td>

                            <td>
                                {{ $formatTanggal($item->created_at ?? null) }}
                            </td>

                            <td>
                                {{ $formatTanggal($item->approvedAt ?? null) }}
                            </td>

                            <td>
                                <span class="badge-status status-{{ $status }}">
                                    {{ $statusLabel[$status] ?? ucfirst($status) }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="laporan-empty">
                                <i class="fas fa-folder-open"></i>

                                <strong>Tidak ada data masyarakat</strong>

                                <div style="margin-top:5px;">
                                    Belum terdapat data yang sesuai dengan filter.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- FOOTER TABEL --}}
        <div class="laporan-footer">

            <span>
                Menampilkan
                {{ $dataLaporan->count() }}
                dari
                {{ number_format($jumlahLaporan) }}
                data masyarakat
            </span>

            @if ($paginator instanceof \Illuminate\Pagination\AbstractPaginator)
                {{ $paginator->withQueryString()->links() }}
            @endif

        </div>

    </div>

</div>
@endsection
