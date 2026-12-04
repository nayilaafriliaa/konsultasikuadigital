
@extends('layouts.appuser')

@section('title', 'Komentar Informasi')

@section('content')

<style>
    .komentar-page {
        padding: 25px 28px 35px;
        color: #34463c;
    }

    .komentar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .komentar-title {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .komentar-title-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #e8f5ed;
        color: #087a55;
        font-size: 20px;
    }

    .komentar-title h3 {
        font-size: 21px;
        font-weight: 700;
        color: #263b32;
        margin: 0 0 5px;
    }

    .komentar-title p {
        color: #929e96;
        font-size: 12px;
        margin: 0;
    }

    .total-komentar {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 10px 15px;
        background: #f0f8f3;
        border: 1px solid #dcefe2;
        border-radius: 8px;
        color: #65746b;
        font-size: 12px;
    }

    .total-komentar i {
        color: #087a55;
        font-size: 15px;
    }

    .total-komentar strong {
        color: #087a55;
        font-size: 15px;
    }

    .komentar-panel {
        background: #fff;
        border: 1px solid #e9eeeb;
        border-radius: 12px;
        box-shadow: 0 3px 14px rgba(30, 60, 45, .04);
        overflow: hidden;
    }

    .panel-heading {
        padding: 19px 21px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        border-bottom: 1px solid #edf1ee;
    }

    .panel-heading h5 {
        font-size: 14px;
        font-weight: 700;
        color: #34463c;
        margin: 0 0 5px;
    }

    .panel-heading p {
        font-size: 11px;
        color: #9aa49d;
        margin: 0;
    }

    .filter-form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .filter-form .form-control {
        height: 38px;
        border: 1px solid #e2e9e4;
        border-radius: 7px;
        font-size: 12px;
        box-shadow: none;
    }

    .filter-form .form-control:focus {
        border-color: #70b991;
    }

    .search-box {
        width: 235px;
    }

    .status-select {
        width: 145px;
    }

    .btn-search {
        height: 38px;
        padding: 0 14px;
        background: #087a55;
        color: #fff;
        border: none;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-search:hover {
        background: #066344;
        color: #fff;
    }

    .btn-reset {
        height: 38px;
        display: inline-flex;
        align-items: center;
        padding: 0 12px;
        border: 1px solid #e2e8e4;
        border-radius: 7px;
        color: #68766e;
        font-size: 12px;
        background: #fff;
    }

    .btn-reset:hover {
        background: #f4f8f5;
        color: #087a55;
    }

    .komentar-table {
        width: 100%;
        margin: 0;
    }

    .komentar-table thead th {
        background: #f8faf9;
        color: #78857d;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .45px;
        border-top: none;
        border-bottom: 1px solid #edf1ee;
        padding: 15px 16px;
        white-space: nowrap;
    }

    .komentar-table tbody td {
        padding: 15px 16px;
        border-top: 1px solid #f0f3f1;
        vertical-align: middle;
        font-size: 12px;
        color: #59665e;
    }

    .komentar-table tbody tr:hover {
        background: #fbfdfb;
    }

    .nomor-data {
        color: #a0aaa3;
        font-weight: 600;
    }

    .pengguna-info {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 155px;
    }

    .pengguna-avatar {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #e7f4eb;
        color: #087a55;
        font-size: 13px;
        font-weight: 700;
    }

    .pengguna-nama {
        font-size: 12px;
        font-weight: 700;
        color: #34463c;
        margin-bottom: 3px;
    }

    .pengguna-label {
        font-size: 10px;
        color: #a0aaa3;
    }

    .artikel-info {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        min-width: 160px;
        max-width: 230px;
    }

    .artikel-info i {
        color: #91a99a;
        margin-top: 3px;
    }

    .artikel-title {
        color: #34463c;
        font-weight: 600;
        font-size: 12px;
        line-height: 1.5;
    }

    .isi-komentar {
        max-width: 250px;
        min-width: 160px;
        color: #78847c;
        line-height: 1.6;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #fff5df;
        color: #b77912;
    }

    .status-diterbitkan {
        background: #e7f6ec;
        color: #16804a;
    }

    .status-ditolak {
        background: #fdecec;
        color: #cb4141;
    }

    .tanggal-komentar {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #87938b;
        font-size: 11px;
        white-space: nowrap;
    }

    .tanggal-komentar i {
        color: #a5b0a8;
    }

    .btn-detail {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #edf7f0;
        color: #087a55;
        border-radius: 7px;
        font-size: 13px;
        transition: .2s;
    }

    .btn-detail:hover {
        background: #087a55;
        color: #fff;
    }

    .empty-state {
        padding: 55px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #f0f7f2;
        color: #83a991;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        margin: 0 auto 14px;
    }

    .empty-state h5 {
        font-size: 14px;
        font-weight: 700;
        color: #46564c;
    }

    .empty-state p {
        font-size: 12px;
        color: #98a29b;
        margin: 0;
    }

    .komentar-footer {
        padding: 15px 20px;
        border-top: 1px solid #edf1ee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .pagination-info {
        font-size: 11px;
        color: #929e96;
    }

    .komentar-footer .pagination {
        margin: 0;
    }

    .komentar-footer .page-link {
        color: #087a55;
        border-color: #e8eee9;
        font-size: 11px;
    }

    .komentar-footer .page-item.active .page-link {
        background: #087a55;
        border-color: #087a55;
        color: #fff;
    }

    .alert {
        border-radius: 8px;
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .komentar-page {
            padding: 18px 12px 25px;
        }

        .filter-form {
            width: 100%;
        }

        .search-box {
            width: 100%;
        }

        .status-select {
            flex: 1;
        }
    }
</style>

<div class="komentar-page">

    {{-- HEADER --}}
    <div class="komentar-header">
        <div class="komentar-title">
            <div class="komentar-title-icon">
                <i class="fas fa-comments"></i>
            </div>

            <div>
                <h3>Komentar Informasi</h3>
                <p>Kelola dan moderasi komentar masyarakat pada informasi KUA.</p>
            </div>
        </div>

        <div class="total-komentar">
            <i class="fas fa-comment-dots"></i>
            <span>Total Komentar</span>
            <strong>{{ $komentars->total() }}</strong>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- PANEL --}}
    <div class="komentar-panel">

        <div class="panel-heading">
            <div>
                <h5>
                    <i class="fas fa-list-ul mr-2" style="color:#087a55;"></i>
                    Daftar Komentar
                </h5>
                <p>Periksa dan kelola komentar yang dikirimkan masyarakat.</p>
            </div>

            {{-- FILTER --}}
            <form action="{{ route('user.komentarInformasi.index') }}"
                  method="GET"
                  class="filter-form">

                <input
                    type="text"
                    name="cari"
                    class="form-control search-box"
                    placeholder="&#xf002; Cari komentar atau artikel..."
                    value="{{ request('cari') }}"
                >

                <select name="status" class="form-control status-select">
                    <option value="">Semua Status</option>
                    <option value="menunggu"
                        {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>
                    <option value="diterbitkan"
                        {{ request('status') == 'diterbitkan' ? 'selected' : '' }}>
                        Diterbitkan
                    </option>
                    <option value="ditolak"
                        {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                        Ditolak
                    </option>
                </select>

                <button type="submit" class="btn-search">
                    <i class="fas fa-search mr-1"></i>
                    Cari
                </button>

                @if(request()->filled('cari') || request()->filled('status'))
                    <a href="{{ route('user.komentarInformasi.index') }}"
                       class="btn-reset">
                        <i class="fas fa-undo mr-1"></i>
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- TABEL --}}
        <div class="table-responsive">
            <table class="table komentar-table">
                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th><i class="fas fa-user mr-1"></i> Masyarakat</th>
                        <th><i class="fas fa-file-alt mr-1"></i> Informasi</th>
                        <th><i class="fas fa-comment mr-1"></i> Komentar</th>
                        <th><i class="fas fa-flag mr-1"></i> Status</th>
                        <th><i class="fas fa-calendar-alt mr-1"></i> Tanggal</th>
                        <th width="75" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($komentars as $index => $komentar)
                        <tr>
                            <td>
                                <span class="nomor-data">
                                    {{ $komentars->firstItem() + $index }}
                                </span>
                            </td>

                            <td>
                                <div class="pengguna-info">
                                    <div class="pengguna-avatar">
                                        {{ strtoupper(substr($komentar->masyarakat->nama ?? 'M', 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="pengguna-nama">
                                            {{ $komentar->masyarakat->nama ?? 'Pengguna tidak ditemukan' }}
                                        </div>
                                        <div class="pengguna-label">
                                            <i class="fas fa-user-check mr-1"></i>
                                            Masyarakat
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="artikel-info">
                                    <i class="fas fa-file-alt"></i>
                                    <div class="artikel-title">
                                        {{ $komentar->informasi->judul ?? 'Informasi tidak ditemukan' }}
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="isi-komentar">
                                    {{ \Illuminate\Support\Str::limit($komentar->komentar, 85) }}
                                </div>
                            </td>

                            <td>
                                @if($komentar->status === 'menunggu')
                                    <span class="status-badge status-menunggu">
                                        <i class="fas fa-clock"></i>
                                        Menunggu
                                    </span>
                                @elseif($komentar->status === 'diterbitkan')
                                    <span class="status-badge status-diterbitkan">
                                        <i class="fas fa-check-circle"></i>
                                        Diterbitkan
                                    </span>
                                @else
                                    <span class="status-badge status-ditolak">
                                        <i class="fas fa-times-circle"></i>
                                        Ditolak
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="tanggal-komentar">
                                    <i class="far fa-calendar-alt"></i>
                                    {{ $komentar->created_at
                                        ? $komentar->created_at->format('d M Y')
                                        : '-' }}
                                </div>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('user.komentarInformasi.show', $komentar->id) }}"
                                   class="btn-detail"
                                   title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="far fa-comments"></i>
                                    </div>

                                    <h5>Belum Ada Komentar</h5>

                                    <p>
                                        Tidak ada komentar yang ditemukan.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($komentars->hasPages())
            <div class="komentar-footer">
                <div class="pagination-info">
                    <i class="fas fa-info-circle mr-1"></i>
                    Menampilkan {{ $komentars->firstItem() }}
                    - {{ $komentars->lastItem() }}
                    dari {{ $komentars->total() }} komentar
                </div>

                {{ $komentars->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
