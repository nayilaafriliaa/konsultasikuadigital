
@extends('layouts.appuser')

@section('title', 'Laporan Verifikasi Identitas')

@section('content')
@php
    $paginator = $identitas ?? null;

    $dataLaporan = $paginator instanceof \Illuminate\Pagination\AbstractPaginator
        ? collect($paginator->items())
        : collect($paginator ?? []);

    $jumlahLaporan = $paginator instanceof \Illuminate\Pagination\AbstractPaginator
        ? $paginator->total()
        : $dataLaporan->count();

    $periode = $filter['periode'] ?? 'bulanan';
    $tanggalFilter = $filter['tanggal'] ?? now()->toDateString();
    $statusFilter = $filter['status'] ?? '';
    $cariFilter = $filter['cari'] ?? '';

    $tanggalMulaiFilter = $filter['tanggalMulai'] ?? '';
    $tanggalAkhirFilter = $filter['tanggalAkhir'] ?? '';

    $statusLabel = [
        'belum' => 'Belum',
        'menunggu' => 'Menunggu',
        'terverifikasi' => 'Terverifikasi',
        'ditolak' => 'Ditolak',
    ];

    $formatTanggal = function ($tanggal) {
        return $tanggal
            ? \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y')
            : '-';
    };
@endphp

<style>
    .laporan-page {
        --green: #15966c;
        --green-dark: #08744f;
        --text: #263d34;
        --muted: #7a9186;
        --border: #e3eee8;

        width: 100%;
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

    .laporan-actions,
    .filter-buttons {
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

    .stat-menunggu .laporan-stat-icon {
        background: #fff5df;
        color: #d59620;
    }

    .stat-terverifikasi .laporan-stat-icon {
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
        margin-top: 16px;
    }

    .laporan-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .laporan-table {
        width: 100%;
        min-width: 1100px;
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

    .nik-identitas {
        font-weight: 700;
        color: var(--green-dark);
        white-space: nowrap;
    }

    .nama-identitas {
        font-weight: 600;
        color: #2d4939;
    }

    .badge-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-belum {
        background: #f0eeee;
        color: #777;
    }

    .status-menunggu {
        background: #fff3d9;
        color: #ad7817;
    }

    .status-terverifikasi {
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
                <i class="fas fa-id-card"></i>
            </div>

            <div>
                <h2>Laporan Verifikasi Identitas</h2>
                <p>Kelola, pantau, dan cetak rekap verifikasi identitas masyarakat.</p>
            </div>
        </div>

        <div class="laporan-actions">

            <a href="{{ route('user.laporan.identitas.cetak', request()->query()) }}"
               class="btn-laporan btn-laporan-light">
                <i class="fas fa-file-pdf"></i>
                Download PDF
            </a>

            <a href="{{ route('user.laporan.identitas.excel', request()->query()) }}"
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
                <i class="fas fa-id-card"></i>
            </div>
            <div>
                <small>Total Pengajuan</small>
                <h3>{{ number_format($totalData ?? 0) }}</h3>
            </div>
        </div>

        <div class="laporan-stat stat-menunggu">
            <div class="laporan-stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <small>Menunggu Verifikasi</small>
                <h3>{{ number_format($totalMenunggu ?? 0) }}</h3>
            </div>
        </div>

        <div class="laporan-stat stat-terverifikasi">
            <div class="laporan-stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <small>Terverifikasi</small>
                <h3>{{ number_format($totalTerverifikasi ?? 0) }}</h3>
            </div>
        </div>

        <div class="laporan-stat stat-ditolak">
            <div class="laporan-stat-icon">
                <i class="fas fa-times-circle"></i>
            </div>
            <div>
                <small>Ditolak</small>
                <h3>{{ number_format($totalDitolak ?? 0) }}</h3>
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

            <form action="{{ route('user.laporan.identitas') }}" method="GET">

                <div class="filter-grid">

                    <div class="filter-group">
                        <label for="periode">Periode Laporan</label>
                        <select name="periode" id="periode">
                            <option value="harian" {{ $periode == 'harian' ? 'selected' : '' }}>Harian</option>
                            <option value="mingguan" {{ $periode == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                            <option value="bulanan" {{ $periode == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                            <option value="tahunan" {{ $periode == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                            <option value="custom" {{ $periode == 'custom' ? 'selected' : '' }}>Rentang Tanggal</option>
                        </select>
                    </div>

                    <div class="filter-group" id="filterTanggal">
                        <label for="tanggal">Pilih Tanggal Acuan</label>
                        <input type="date"
                               name="tanggal"
                               id="tanggal"
                               value="{{ $tanggalFilter }}">
                    </div>

                    <div class="filter-group filter-custom">
                        <label for="tanggalMulai">Tanggal Mulai</label>
                        <input type="date"
                               name="tanggalMulai"
                               id="tanggalMulai"
                               value="{{ $tanggalMulaiFilter }}">
                    </div>

                    <div class="filter-group filter-custom">
                        <label for="tanggalAkhir">Tanggal Akhir</label>
                        <input type="date"
                               name="tanggalAkhir"
                               id="tanggalAkhir"
                               value="{{ $tanggalAkhirFilter }}">
                    </div>

                    <div class="filter-group">
                        <label for="status">Status Verifikasi</label>
                        <select name="status" id="status">
                            <option value="">Semua Status</option>
                            <option value="belum" {{ $statusFilter == 'belum' ? 'selected' : '' }}>Belum</option>
                            <option value="menunggu" {{ $statusFilter == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="terverifikasi" {{ $statusFilter == 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                            <option value="ditolak" {{ $statusFilter == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="cari">Pencarian</label>
                        <input type="text"
                               name="cari"
                               id="cari"
                               value="{{ $cariFilter }}"
                               placeholder="NIK, nama, kecamatan...">
                    </div>

                </div>

                <div class="filter-buttons">

                    <button type="submit" class="btn-laporan btn-laporan-primary">
                        <i class="fas fa-search"></i>
                        Terapkan Filter
                    </button>

                    <a href="{{ route('user.laporan.identitas') }}"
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
                Data Laporan Verifikasi Identitas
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
                        <th>NIK</th>
                        <th>Nama Sesuai KTP</th>
                        <th>Kecamatan</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Tanggal Verifikasi</th>
                        <th>Status</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($dataLaporan as $index => $item)

                        @php
                            $status = $item->status ?? 'belum';

                            $nomor = $paginator instanceof \Illuminate\Pagination\AbstractPaginator
                                ? $paginator->firstItem() + $index
                                : $index + 1;
                        @endphp

                        <tr>

                            <td>{{ $nomor }}</td>

                            <td>
                                <span class="nama-identitas">
                                    {{ $item->masyarakat?->nama ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="nik-identitas">
                                    {{ $item->nik ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $item->namaKtp ?? '-' }}
                            </td>

                            <td>
                                {{ $item->kecamatan ?? '-' }}
                            </td>

                            <td>
                                {{ $formatTanggal($item->created_at) }}
                            </td>

                            <td>
                                {{ $item->diverifikasiAt
                                    ? \Carbon\Carbon::parse($item->diverifikasiAt)->translatedFormat('d F Y')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="badge-status status-{{ $status }}">
                                    {{ $statusLabel[$status] ?? ucfirst($status) }}
                                </span>
                            </td>

                            <td>
                                {{ $item->catatan ?: '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="laporan-empty">
                                <i class="fas fa-folder-open"></i>

                                <strong>Tidak ada data verifikasi identitas</strong>

                                <div style="margin-top:5px;">
                                    Belum terdapat data yang sesuai dengan filter.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- FOOTER --}}
        <div class="laporan-footer">

            <span>
                Menampilkan {{ $dataLaporan->count() }}
                dari {{ number_format($jumlahLaporan) }}
                data verifikasi identitas
            </span>

            @if ($paginator instanceof \Illuminate\Pagination\AbstractPaginator)
                {{ $paginator->withQueryString()->links() }}
            @endif

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const periode = document.getElementById('periode');
    const filterTanggal = document.getElementById('filterTanggal');
    const filterCustom = document.querySelectorAll('.filter-custom');

    function aturFilterTanggal() {

        const custom = periode.value === 'custom';

        filterTanggal.style.display = custom ? 'none' : 'block';

        filterCustom.forEach(function (elemen) {
            elemen.style.display = custom ? 'block' : 'none';
        });
    }

    periode.addEventListener('change', aturFilterTanggal);

    aturFilterTanggal();

});
</script>
@endsection
