
@extends('layouts.appmasyarakat')

@section('content')

<style>
    .riwayat-konsultasi {
        color: #34463d;
        padding: 6px 3px 24px;
    }

    .riwayat-konsultasi .heading {
        margin-bottom: 22px;
    }

    .riwayat-konsultasi .heading h3 {
        font-size: 23px;
        font-weight: 700;
        color: #2d4436;
        margin: 0 0 7px;
    }

    .riwayat-konsultasi .heading p {
        color: #89958d;
        font-size: 13px;
        margin: 0;
    }

    .btn-konsultasi-baru {
        background: #16835a;
        color: #fff !important;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        transition: .2s;
    }

    .btn-konsultasi-baru:hover {
        background: #106c49;
    }

    /* Statistik */

    .rk-stat {
        background: #fff;
        border: 1px solid #edf1ed;
        border-radius: 12px;
        padding: 16px 18px;
        margin-bottom: 15px;
        transition: .2s;
    }

    .rk-stat:hover {
        border-color: #d8e9dd;
    }

    .rk-stat-label {
        font-size: 12px;
        color: #8b978f;
        margin-bottom: 8px;
    }

    .rk-stat-number {
        font-size: 25px;
        font-weight: 700;
        color: #35483b;
    }

    .rk-stat-icon {
        width: 39px;
        height: 39px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .rk-green {
        background: #eaf5ee;
        color: #16835a;
    }

    .rk-yellow {
        background: #fff5e2;
        color: #c08b2a;
    }

    .rk-blue {
        background: #eaf1ff;
        color: #5480c0;
    }

    .rk-mint {
        background: #e5f5ed;
        color: #27936a;
    }

    /* Filter */

    .rk-filter {
        background: #fff;
        border: 1px solid #edf1ed;
        border-radius: 12px;
        padding: 16px;
        margin: 8px 0 18px;
    }

    .rk-filter .form-control {
        height: 40px;
        border-radius: 8px;
        border-color: #e5ece6;
        font-size: 12.5px;
        box-shadow: none;
    }

    .rk-filter .form-control:focus {
        border-color: #8dbda0;
    }

    .rk-btn-filter {
        height: 40px;
        border-radius: 8px;
        background: #eaf4ed;
        color: #26764d;
        border: 1px solid #deebe1;
        font-size: 12.5px;
        font-weight: 600;
        padding: 0 16px;
    }

    .rk-btn-filter:hover {
        background: #dceee1;
        color: #1b6841;
    }

    .rk-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 40px;
        width: 38px;
        border-radius: 8px;
        color: #89958c;
        border: 1px solid #e8ede9;
        background: #fff;
    }

    .rk-reset:hover {
        color: #26764d;
        background: #f5faf6;
    }

    /* List container */

    .rk-list {
        background: #fff;
        border: 1px solid #edf1ed;
        border-radius: 12px;
        overflow: hidden;
    }

    .rk-list-header {
        padding: 17px 20px;
        border-bottom: 1px solid #f0f2f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .rk-list-header h5 {
        font-size: 14px;
        font-weight: 700;
        margin: 0;
        color: #35483b;
    }

    .rk-list-header .total {
        color: #97a198;
        font-size: 12px;
    }

    .rk-item {
        padding: 19px 20px;
        border-bottom: 1px solid #f0f2f0;
        transition: .2s;
    }

    .rk-item:last-child {
        border-bottom: none;
    }

    .rk-item:hover {
        background: #fcfdfc;
    }

    .rk-item-main {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
    }

    .rk-code {
        color: #16835a;
        font-weight: 700;
        font-size: 11px;
        letter-spacing: .3px;
        margin-bottom: 5px;
    }

    .rk-title {
        color: #34473a;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 10px;
        line-height: 1.5;
    }

    .rk-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 13px;
        font-size: 11.5px;
        color: #89958d;
    }

    .rk-meta i {
        color: #a0ada4;
        margin-right: 4px;
    }

    .rk-preview {
        margin-top: 12px;
        font-size: 12px;
        color: #859188;
        line-height: 1.6;
        word-break: break-word;
    }

    .rk-preview .sender {
        font-weight: 600;
        color: #748379;
    }

    .rk-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .rk-status-menunggu {
        color: #b17d1e;
        background: #fff5df;
    }

    .rk-status-diproses {
        color: #4779ba;
        background: #eaf2ff;
    }

    .rk-status-selesai {
        color: #258157;
        background: #e5f5eb;
    }

    .rk-status-dibatalkan {
        color: #bd6060;
        background: #fbeaea;
    }

    .rk-btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        margin-top: 8px;
        background: #edf6f0;
        color: #287d52;
        border: 1px solid #e0eee4;
        border-radius: 8px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
        transition: .2s;
    }

    .rk-btn-detail:hover {
        background: #16835a;
        color: #fff;
        text-decoration: none;
        border-color: #16835a;
    }

    /* Empty state */

    .rk-empty {
        text-align: center;
        padding: 50px 20px;
    }

    .rk-empty-icon {
        width: 62px;
        height: 62px;
        border-radius: 18px;
        background: #eff6f0;
        color: #77a889;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        margin: 0 auto 15px;
    }

    .rk-empty h5 {
        font-size: 15px;
        font-weight: 700;
        color: #405246;
        margin-bottom: 8px;
    }

    .rk-empty p {
        max-width: 360px;
        margin: 0 auto 17px;
        color: #929d95;
        font-size: 12.5px;
        line-height: 1.7;
    }

    /* Pagination */

    .rk-pagination {
        border-top: 1px solid #f0f2f0;
        padding: 15px 20px;
    }

    .rk-pagination nav p {
        font-size: 12px;
        color: #89958c;
    }

    .rk-pagination nav a,
    .rk-pagination nav span {
        font-size: 12px;
    }

    @media(max-width: 767px) {
        .riwayat-konsultasi .heading h3 {
            font-size: 20px;
        }

        .rk-stat {
            padding: 14px;
        }

        .rk-stat-number {
            font-size: 22px;
        }

        .rk-item {
            padding: 16px;
        }

        .rk-item-main {
            flex-direction: column;
        }

        .rk-item-action {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .rk-list-header {
            padding: 15px 16px;
        }
    }
</style>

<div class="riwayat-konsultasi">

    {{-- HEADER --}}
    <div class="heading">
        <div class="d-flex flex-wrap align-items-center justify-content-between">

            <div class="mb-3 mb-md-0">
                <h3>Konsultasi</h3>
                <p>Sampaikan pertanyaan dan dapatkan bimbingan dari petugas KUA.</p>
            </div>

            <a href="{{ route('konsultasi.masyarakat.create') }}"
               class="btn btn-konsultasi-baru">
                <i class="fas fa-plus mr-1"></i>
                Konsultasi Baru
            </a>

        </div>
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row">

        <div class="col-6 col-lg-3">
            <div class="rk-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="rk-stat-label">Total Konsultasi</div>
                        <div class="rk-stat-number">{{ $statistik['total'] ?? 0 }}</div>
                    </div>
                    <div class="rk-stat-icon rk-green">
                        <i class="fas fa-comments"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="rk-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="rk-stat-label">Menunggu</div>
                        <div class="rk-stat-number">{{ $statistik['menunggu'] ?? 0 }}</div>
                    </div>
                    <div class="rk-stat-icon rk-yellow">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="rk-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="rk-stat-label">Diproses</div>
                        <div class="rk-stat-number">{{ $statistik['diproses'] ?? 0 }}</div>
                    </div>
                    <div class="rk-stat-icon rk-blue">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="rk-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="rk-stat-label">Selesai</div>
                        <div class="rk-stat-number">{{ $statistik['selesai'] ?? 0 }}</div>
                    </div>
                    <div class="rk-stat-icon rk-mint">
                        <i class="fas fa-check"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="rk-filter">
        <form method="GET" action="{{ route('konsultasi.masyarakat.index') }}">
            <div class="row align-items-center">

                <div class="col-lg-5 mb-2 mb-lg-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"
                                  style="border-color:#e5ece6;border-radius:8px 0 0 8px;">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                        </div>
                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Cari judul atau kode konsultasi..."
                               style="border-left:0;">
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-2 mb-lg-0">
                    <select name="kategori" class="form-control">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $key => $label)
                            <option value="{{ $key }}" {{ request('kategori') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-6 mb-2 mb-lg-0">
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        @foreach($statusList as $key => $label)
                            <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 d-flex">
                    <button type="submit" class="rk-btn-filter mr-2">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>

                    <a href="{{ route('konsultasi.masyarakat.index') }}"
                       class="rk-reset"
                       title="Reset filter">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- RIWAYAT LIST --}}
    <div class="rk-list">

        <div class="rk-list-header">
            <h5>
                <i class="fas fa-history mr-2" style="color:#76a786;"></i>
                Riwayat Konsultasi
            </h5>
            <span class="total">{{ $konsultasi->total() }} konsultasi</span>
        </div>

        @forelse($konsultasi as $item)

            @php
                $statusClass = [
                    'menunggu' => 'rk-status-menunggu',
                    'diproses' => 'rk-status-diproses',
                    'selesai' => 'rk-status-selesai',
                    'dibatalkan' => 'rk-status-dibatalkan',
                ];

                $statusLabel = [
                    'menunggu' => 'Menunggu',
                    'diproses' => 'Diproses',
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                ];

                $pesanTerakhirItem = $item->pesanTerakhir->first();
            @endphp

            <div class="rk-item">

                <div class="rk-item-main">

                    <div class="flex-grow-1">

                        <div class="rk-code">{{ $item->kodeKonsultasi }}</div>

                        <div class="rk-title">{{ $item->judul }}</div>

                        <div class="rk-meta">
                            <span>
                                <i class="fas fa-folder"></i>
                                {{ $kategoriList[$item->kategori] ?? ucfirst($item->kategori) }}
                            </span>

                            <span>
                                <i class="far fa-calendar"></i>
                                {{ $item->created_at?->format('d M Y, H:i') ?? '-' }}
                            </span>

                            <span>
                                <i class="fas fa-user-tie"></i>
                                {{ $item->petugas->nama ?? 'Belum ditangani' }}
                            </span>
                        </div>

                    </div>

                    <div class="rk-item-action text-md-right">

                        <span class="rk-status {{ $statusClass[$item->status] ?? '' }}">
                            {{ $statusLabel[$item->status] ?? ucfirst($item->status) }}
                        </span>

                        <div>
                            <a href="{{ route('konsultasi.masyarakat.show', $item->id) }}"
                               class="rk-btn-detail">
                                Buka Konsultasi
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>

                    </div>

                </div>

                {{-- PREVIEW PESAN --}}
                @if($pesanTerakhirItem)
                    <div class="rk-preview">
                        <i class="far fa-comment-dots mr-1"></i>

                        <span class="sender">
                            {{ $pesanTerakhirItem->pengirim === 'masyarakat' ? 'Anda:' : 'Petugas:' }}
                        </span>

                        @if($pesanTerakhirItem->pesan)
                            {{ \Illuminate\Support\Str::limit($pesanTerakhirItem->pesan, 110) }}
                        @elseif($pesanTerakhirItem->fileAudio)
                            <i class="fas fa-microphone ml-1"></i> Voice note
                        @else
                            Pesan
                        @endif
                    </div>
                @else
                    <div class="rk-preview">
                        <i class="far fa-comment mr-1"></i> Belum ada pesan.
                    </div>
                @endif

            </div>

        @empty

            <div class="rk-empty">

                <div class="rk-empty-icon">
                    <i class="fas fa-comments"></i>
                </div>

                @if(request()->hasAny(['search', 'kategori', 'status']))
                    <h5>Konsultasi Tidak Ditemukan</h5>
                    <p>
                        Tidak ada konsultasi yang sesuai dengan pencarian atau filter.
                        Silakan ubah kata kunci atau reset filter.
                    </p>

                    <a href="{{ route('konsultasi.masyarakat.index') }}"
                       class="btn btn-sm btn-outline-secondary">
                        Reset Filter
                    </a>
                @else
                    <h5>Belum Ada Konsultasi</h5>
                    <p>
                        Kamu belum memiliki riwayat konsultasi.
                        Mulai konsultasi untuk mendapatkan bimbingan dari petugas KUA.
                    </p>

                    <a href="{{ route('konsultasi.masyarakat.create') }}"
                       class="btn btn-konsultasi-baru">
                        <i class="fas fa-plus mr-1"></i>
                        Mulai Konsultasi
                    </a>
                @endif

            </div>

        @endforelse

        {{-- PAGINATION --}}
        @if($konsultasi->hasPages())
            <div class="rk-pagination">
                {{ $konsultasi->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
