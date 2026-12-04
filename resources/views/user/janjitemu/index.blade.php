@extends('layouts.appuser')

@section('title', 'Data Janji Temu')

@section('content')

<style>
    .janji-page {
        padding: 22px 24px 35px;
        color: #34443c;
    }

    .janji-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .janji-title {
        font-size: 23px;
        font-weight: 700;
        color: #263b32;
        margin: 0 0 5px;
    }

    .janji-subtitle {
        font-size: 13px;
        color: #89958f;
        margin: 0;
    }

    .janji-card {
        background: #fff;
        border: 1px solid #e8efeb;
        border-radius: 11px;
        box-shadow: 0 3px 12px rgba(31, 61, 48, .035);
        overflow: hidden;
    }

    .janji-filter {
        padding: 17px 19px;
        border-bottom: 1px solid #edf1ee;
    }

    .janji-filter .form-control {
        height: 39px;
        border: 1px solid #dfe7e2;
        border-radius: 7px;
        font-size: 12px;
        color: #46574e;
    }

    .janji-filter .form-control:focus {
        border-color: #15966c;
        box-shadow: 0 0 0 2px rgba(21,150,108,.08);
    }

    .filter-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #66756d;
        margin-bottom: 6px;
    }

    .btn-filter {
        background: #087a55;
        color: white;
        border: none;
        height: 39px;
        padding: 0 16px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-filter:hover {
        background: #066744;
        color: white;
    }

    .btn-reset {
        background: #f3f6f4;
        color: #64746b;
        border: 1px solid #e2e9e4;
        height: 39px;
        padding: 0 14px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .janji-table-wrapper {
        overflow-x: auto;
    }

    .janji-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
        margin: 0;
    }

    .janji-table thead th {
        background: #f8faf9;
        color: #748078;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .45px;
        padding: 14px 13px;
        border-bottom: 1px solid #e9efeb;
        white-space: nowrap;
    }

    .janji-table tbody td {
        padding: 15px 13px;
        border-bottom: 1px solid #f0f3f1;
        font-size: 12px;
        color: #536159;
        vertical-align: middle;
    }

    .janji-table tbody tr:hover {
        background: #fbfdfc;
    }

    .janji-table tbody tr:last-child td {
        border-bottom: none;
    }

    .kode-janji {
        font-size: 12px;
        font-weight: 700;
        color: #087a55;
    }

    .nama-masyarakat {
        color: #354a3e;
        font-weight: 700;
        font-size: 12px;
        margin-bottom: 3px;
    }

    .sub-info {
        color: #9aa49e;
        font-size: 10px;
    }

    .tanggal-text {
        color: #46584e;
        font-weight: 600;
        white-space: nowrap;
    }

    .jam-text {
        color: #89958e;
        font-size: 11px;
        margin-top: 4px;
        white-space: nowrap;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #fff5df;
        color: #a66a00;
    }

    .status-disetujui {
        background: #e5f6ed;
        color: #16804d;
    }

    .status-ditolak {
        background: #fdebec;
        color: #c03945;
    }

    .status-selesai {
        background: #e8f2ff;
        color: #2865a8;
    }

    .status-dibatalkan {
        background: #f0eeee;
        color: #77716f;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #eaf5ef;
        color: #087a55;
        border: 1px solid #dceee3;
        border-radius: 6px;
        padding: 7px 11px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none !important;
        white-space: nowrap;
    }

    .btn-detail:hover {
        background: #087a55;
        color: #fff;
    }

    .empty-data {
        text-align: center;
        padding: 65px 15px !important;
        color: #9ba69f !important;
    }

    .empty-data i {
        font-size: 35px;
        color: #cbd9d1;
        display: block;
        margin-bottom: 12px;
    }

    .empty-data strong {
        display: block;
        color: #68766e;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .janji-footer {
        padding: 15px 19px;
        border-top: 1px solid #edf1ee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .janji-footer .pagination {
        margin: 0;
    }

    .janji-footer .page-link {
        color: #087a55;
        border-color: #e5ece7;
        font-size: 11px;
    }

    .janji-footer .page-item.active .page-link {
        background: #087a55;
        border-color: #087a55;
        color: white;
    }

    @media (max-width: 767px) {
        .janji-page {
            padding: 15px 10px 25px;
        }

        .janji-title {
            font-size: 19px;
        }

        .janji-filter {
            padding: 14px;
        }

        .janji-footer {
            align-items: flex-start;
        }
    }
</style>

<div class="janji-page">

    {{-- HEADER --}}
    <div class="janji-header">
        <div>
            <h3 class="janji-title">
                <i class="fas fa-calendar-check mr-2" style="color:#087a55;"></i>
                Data Janji Temu
            </h3>

            <p class="janji-subtitle">
                Kelola dan pantau pengajuan jadwal pertemuan masyarakat dengan petugas KUA.
            </p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- CARD UTAMA --}}
    <div class="janji-card">

        {{-- FILTER --}}
        <div class="janji-filter">
            <form action="{{ route('user.janjitemu.index') }}" method="GET">

                <div class="row align-items-end">

                    <div class="col-lg-4 col-md-6 mb-2">
                        <label class="filter-label">
                            <i class="fas fa-search mr-1"></i> Pencarian
                        </label>

                        <input
                            type="text"
                            name="cari"
                            class="form-control"
                            placeholder="Cari kode, nama masyarakat, keperluan..."
                            value="{{ request('cari') }}"
                        >
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label">
                            <i class="fas fa-filter mr-1"></i> Status
                        </label>

                        <select name="status" class="form-control"
                                onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                                Menunggu
                            </option>
                            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>
                                Disetujui
                            </option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>
                            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>
                            <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>
                                Dibatalkan
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label">
                            <i class="fas fa-calendar-alt mr-1"></i> Tanggal
                        </label>

                        <input
                            type="date"
                            name="tanggal"
                            class="form-control"
                            value="{{ request('tanggal') }}"
                            onchange="this.form.submit()"
                        >
                    </div>

                    <div class="col-lg-2 col-md-6 mb-2 d-flex">
                        <button type="submit" class="btn-filter mr-2">
                            <i class="fas fa-search"></i>
                        </button>

                        <a href="{{ route('user.janjitemu.index') }}"
                           class="btn-reset d-flex align-items-center justify-content-center"
                           title="Reset filter">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>

        {{-- TABEL --}}
        <div class="janji-table-wrapper">

            <table class="janji-table">

                <thead>
                    <tr>
                        <th width="50">No.</th>
                        <th>Informasi Janji Temu</th>
                        <th>Masyarakat</th>
                        <th>Petugas</th>
                        <th>Jadwal Pertemuan</th>
                        <th>Status</th>
                        <th width="100" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($janjiTemus as $index => $janji)

                        @php
                            $statusClass = [
                                'menunggu' => 'status-menunggu',
                                'disetujui' => 'status-disetujui',
                                'ditolak' => 'status-ditolak',
                                'selesai' => 'status-selesai',
                                'dibatalkan' => 'status-dibatalkan',
                            ];

                            $statusLabel = [
                                'menunggu' => 'Menunggu',
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                'selesai' => 'Selesai',
                                'dibatalkan' => 'Dibatalkan',
                            ];
                        @endphp

                        <tr>

                            <td>
                                {{ $janjiTemus->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="kode-janji">
                                    {{ $janji->kodeJanji }}
                                </div>

                                <div class="sub-info mt-1">
                                    {{ \Illuminate\Support\Str::limit($janji->keperluan, 48) }}
                                </div>
                            </td>

                            <td>
                                <div class="nama-masyarakat">
                                    {{ $janji->masyarakat->nama ?? 'Tidak tersedia' }}
                                </div>

                                <div class="sub-info">
                                    {{ $janji->masyarakat->noHp ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="nama-masyarakat">
                                    {{ $janji->petugas->nama ?? 'Belum ditentukan' }}
                                </div>

                                <div class="sub-info">
                                    {{ $janji->petugas->role ?? 'Petugas KUA' }}
                                </div>
                            </td>

                            <td>
                                <div class="tanggal-text">
                                    <i class="far fa-calendar-alt mr-1 text-success"></i>
                                    {{ $janji->tanggal
                                        ? $janji->tanggal->translatedFormat('d M Y')
                                        : '-' }}
                                </div>

                                <div class="jam-text">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ substr($janji->jamMulai, 0, 5) }}
                                    –
                                    {{ substr($janji->jamSelesai, 0, 5) }}
                                </div>
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClass[$janji->status] ?? '' }}">
                                    {{ $statusLabel[$janji->status] ?? ucfirst($janji->status) }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('user.janjitemu.show', $janji->id) }}"
                                   class="btn-detail">
                                    <i class="fas fa-eye"></i>
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty-data">
                                <i class="far fa-calendar-times"></i>
                                <strong>Belum Ada Data Janji Temu</strong>
                                Data pengajuan janji temu masyarakat belum tersedia.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="janji-footer">

            <div class="text-muted" style="font-size:11px;">
                @if($janjiTemus->total() > 0)
                    Menampilkan {{ $janjiTemus->firstItem() }}
                    sampai {{ $janjiTemus->lastItem() }}
                    dari {{ $janjiTemus->total() }} data
                @else
                    Tidak ada data untuk ditampilkan
                @endif
            </div>

            {{ $janjiTemus->links() }}

        </div>

    </div>
</div>

@endsection
