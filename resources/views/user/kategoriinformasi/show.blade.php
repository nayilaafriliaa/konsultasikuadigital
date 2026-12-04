
@extends('layouts.appuser')

@section('title', 'Detail Kategori Informasi')

@section('content')

<style>
    .kategori-show {
        padding: 25px;
        color: #34483e;
    }

    /* HEADER */
    .ks-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .ks-header h3 {
        font-size: 22px;
        font-weight: 700;
        color: #263b32;
        margin: 0 0 6px;
    }

    .ks-header p {
        font-size: 12px;
        color: #89968e;
        margin: 0;
    }

    .ks-actions {
        display: flex;
        gap: 8px;
    }

    .ks-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 15px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none !important;
        transition: .2s;
    }

    .ks-btn-back {
        color: #637168 !important;
        background: #fff;
        border: 1px solid #e5ebe7;
    }

    .ks-btn-back:hover {
        background: #f5f8f6;
        color: #087a55 !important;
    }

    .ks-btn-edit {
        background: #087a55;
        color: #fff !important;
        border: 1px solid #087a55;
    }

    .ks-btn-edit:hover {
        background: #066544;
        color: #fff !important;
    }

    /* CATEGORY INTRO */
    .ks-intro {
        background: #fff;
        border: 1px solid #e9efeb;
        border-radius: 11px;
        padding: 25px 27px;
        margin-bottom: 22px;
        display: flex;
        align-items: flex-start;
        gap: 19px;
        box-shadow: 0 3px 12px rgba(25, 50, 35, .025);
    }

    .ks-icon {
        width: 57px;
        height: 57px;
        min-width: 57px;
        border-radius: 12px;
        background: #eaf6ef;
        color: #087a55;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }

    .ks-intro-content {
        flex: 1;
        min-width: 0;
    }

    .ks-intro-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 8px;
    }

    .ks-intro h4 {
        font-size: 19px;
        font-weight: 700;
        color: #304b3c;
        margin: 0;
    }

    .ks-slug {
        color: #98a49c;
        font-size: 11px;
        margin-bottom: 12px;
    }

    .ks-description {
        color: #6f7e74;
        font-size: 12px;
        line-height: 1.8;
        margin: 0;
    }

    .ks-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ks-status.aktif {
        background: #e7f6ed;
        color: #087a55;
    }

    .ks-status.nonaktif {
        background: #f0f1f3;
        color: #737d87;
    }

    /* MAIN LAYOUT */
    .ks-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 280px;
        gap: 22px;
        align-items: start;
    }

    /* SECTION */
    .ks-section {
        background: #fff;
        border: 1px solid #e9efeb;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(25, 50, 35, .025);
    }

    .ks-section-header {
        padding: 19px 21px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        border-bottom: 1px solid #edf1ee;
    }

    .ks-section-header h5 {
        font-size: 14px;
        font-weight: 700;
        color: #34483e;
        margin: 0;
    }

    .ks-section-header h5 i {
        color: #087a55;
        margin-right: 8px;
    }

    .ks-total {
        color: #087a55;
        font-size: 11px;
        font-weight: 600;
    }

    /* TABLE */
    .ks-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .ks-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .ks-table thead th {
        background: #f8faf9;
        color: #849188;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
        padding: 14px 17px;
        white-space: nowrap;
        border-bottom: 1px solid #edf1ee;
    }

    .ks-table tbody td {
        padding: 16px 17px;
        border-bottom: 1px solid #edf1ee;
        font-size: 11px;
        color: #6d7b72;
        vertical-align: middle;
    }

    .ks-table tbody tr:last-child td {
        border-bottom: none;
    }

    .ks-table tbody tr:hover {
        background: #fbfdfb;
    }

    .ks-number {
        color: #9aa59d;
        width: 45px;
    }

    .ks-article-title {
        font-size: 12px;
        font-weight: 700;
        color: #354b3e;
        margin-bottom: 5px;
        line-height: 1.5;
    }

    .ks-article-slug {
        color: #a0aaa3;
        font-size: 10px;
    }

    .ks-author {
        color: #64736a;
        white-space: nowrap;
    }

    .ks-date {
        white-space: nowrap;
        color: #89968e;
    }

    .ks-published {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 20px;
        padding: 6px 9px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ks-published.draft {
        color: #c88727;
        background: #fff4e5;
    }

    .ks-published.diterbitkan {
        color: #087a55;
        background: #e7f6ed;
    }

    .ks-view {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 6px;
        background: #edf5ff;
        color: #3674b9 !important;
        text-decoration: none !important;
        transition: .2s;
    }

    .ks-view:hover {
        background: #dcecff;
    }

    /* EMPTY */
    .ks-empty {
        text-align: center;
        padding: 45px 15px !important;
    }

    .ks-empty i {
        font-size: 30px;
        color: #c5d2ca;
        display: block;
        margin-bottom: 12px;
    }

    .ks-empty strong {
        font-size: 12px;
        color: #59675e;
    }

    .ks-empty p {
        font-size: 11px;
        color: #9aa49d;
        margin: 6px 0 0;
    }

    /* SIDE DETAILS - NO SEPARATE STATISTIC BOXES */
    .ks-side {
        background: #fff;
        border: 1px solid #e9efeb;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(25, 50, 35, .025);
    }

    .ks-side h5 {
        font-size: 13px;
        font-weight: 700;
        color: #34483e;
        margin: 0 0 18px;
        padding-bottom: 13px;
        border-bottom: 1px solid #edf1ee;
    }

    .ks-side h5 i {
        color: #087a55;
        margin-right: 7px;
    }

    .ks-detail-item {
        margin-bottom: 17px;
    }

    .ks-detail-item:last-child {
        margin-bottom: 0;
    }

    .ks-detail-item small {
        display: block;
        font-size: 10px;
        color: #9aa49d;
        margin-bottom: 5px;
    }

    .ks-detail-item strong {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #47574d;
        word-break: break-word;
    }

    .ks-divider {
        height: 1px;
        background: #edf1ee;
        margin: 17px 0;
    }

    .ks-note {
        margin-top: 17px;
        padding: 13px 14px;
        border-left: 3px solid #15966c;
        background: #f3f9f5;
        color: #718379;
        font-size: 10px;
        line-height: 1.8;
    }

    .ks-note i {
        color: #087a55;
        margin-right: 5px;
    }

    /* RESPONSIVE */
    @media(max-width: 991px) {
        .ks-layout {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 767px) {
        .kategori-show {
            padding: 17px 12px 25px;
        }

        .ks-intro {
            padding: 18px;
            gap: 13px;
        }

        .ks-icon {
            width: 46px;
            height: 46px;
            min-width: 46px;
            font-size: 19px;
        }

        .ks-intro h4 {
            font-size: 16px;
        }

        .ks-table {
            min-width: 690px;
        }

        .ks-section-header {
            padding: 16px;
        }

        .ks-actions {
            width: 100%;
        }

        .ks-btn {
            flex: 1;
        }
    }
</style>

<div class="kategori-show">

    {{-- HEADER --}}
    <div class="ks-header">

        <div>
            <h3>
                <i class="fas fa-folder-open mr-2"
                   style="color:#087a55;"></i>
                Detail Kategori Informasi
            </h3>

            <p>
                Lihat detail kategori dan informasi yang terhubung.
            </p>
        </div>

        <div class="ks-actions">

            <a href="{{ route('user.kategoriInformasi.index') }}"
               class="ks-btn ks-btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>

            <a href="{{ route('user.kategoriInformasi.edit', $kategoriInformasi->id) }}"
               class="ks-btn ks-btn-edit">
                <i class="fas fa-edit"></i>
                Edit Kategori
            </a>

        </div>

    </div>

    {{-- CATEGORY INTRO --}}
    <div class="ks-intro">

        <div class="ks-icon">
            <i class="fas fa-layer-group"></i>
        </div>

        <div class="ks-intro-content">

            <div class="ks-intro-top">

                <h4>{{ $kategoriInformasi->namaKategori }}</h4>

                @if($kategoriInformasi->status === 'aktif')
                    <span class="ks-status aktif">
                        <i class="fas fa-check-circle"></i>
                        Aktif
                    </span>
                @else
                    <span class="ks-status nonaktif">
                        <i class="fas fa-ban"></i>
                        Nonaktif
                    </span>
                @endif

            </div>

            <div class="ks-slug">
                <i class="fas fa-link mr-1"></i>
                {{ $kategoriInformasi->slug }}
            </div>

            <p class="ks-description">
                {{ $kategoriInformasi->deskripsi ?: 'Belum ada deskripsi untuk kategori ini.' }}
            </p>

        </div>

    </div>

    {{-- MAIN CONTENT --}}
    <div class="ks-layout">

        {{-- INFORMASI TABLE --}}
        <div class="ks-section">

            <div class="ks-section-header">

                <h5>
                    <i class="fas fa-newspaper"></i>
                    Daftar Informasi
                </h5>

                <span class="ks-total">
                    {{ $informasis->count() }} informasi
                </span>

            </div>

            <div class="ks-table-wrap">

                <table class="ks-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul Informasi</th>
                            <th>Penulis</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($informasis as $index => $informasi)

                            <tr>

                                <td class="ks-number">
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    <div class="ks-article-title">
                                        {{ $informasi->judul }}
                                    </div>

                                    <div class="ks-article-slug">
                                        {{ $informasi->slug }}
                                    </div>
                                </td>

                                <td class="ks-author">
                                    {{ $informasi->user->nama ?? $informasi->user->username ?? 'Administrator' }}
                                </td>

                                <td class="ks-date">
                                    {{ $informasi->created_at?->format('d M Y') ?? '-' }}
                                </td>

                                <td>
                                    @if($informasi->status === 'diterbitkan')
                                        <span class="ks-published diterbitkan">
                                            <i class="fas fa-check-circle"></i>
                                            Diterbitkan
                                        </span>
                                    @else
                                        <span class="ks-published draft">
                                            <i class="fas fa-file-alt"></i>
                                            Draft
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('user.informasi.show', $informasi->id) }}"
                                       class="ks-view"
                                       title="Lihat detail informasi">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="ks-empty">
                                    <i class="fas fa-folder-open"></i>
                                    <strong>Belum Ada Informasi</strong>
                                    <p>
                                        Belum ada informasi yang terhubung dengan kategori ini.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- DETAIL KATEGORI --}}
        <div>

            <div class="ks-side">

                <h5>
                    <i class="fas fa-info-circle"></i>
                    Informasi Kategori
                </h5>

                <div class="ks-detail-item">
                    <small>ID Kategori</small>
                    <strong>#{{ $kategoriInformasi->id }}</strong>
                </div>

                <div class="ks-detail-item">
                    <small>Nama Kategori</small>
                    <strong>{{ $kategoriInformasi->namaKategori }}</strong>
                </div>

                <div class="ks-detail-item">
                    <small>Slug</small>
                    <strong>{{ $kategoriInformasi->slug }}</strong>
                </div>

                <div class="ks-detail-item">
                    <small>Status</small>
                    <strong>
                        {{ ucfirst($kategoriInformasi->status) }}
                    </strong>
                </div>

                <div class="ks-divider"></div>

                <div class="ks-detail-item">
                    <small>Total Informasi</small>
                    <strong>{{ $informasis->count() }} Informasi</strong>
                </div>

                <div class="ks-detail-item">
                    <small>Dibuat Pada</small>
                    <strong>
                        {{ $kategoriInformasi->created_at?->format('d M Y, H:i') ?? '-' }}
                    </strong>
                </div>

                <div class="ks-detail-item">
                    <small>Terakhir Diperbarui</small>
                    <strong>
                        {{ $kategoriInformasi->updated_at?->format('d M Y, H:i') ?? '-' }}
                    </strong>
                </div>

            </div>

            <div class="ks-note">
                <i class="fas fa-lightbulb"></i>
                <strong>Catatan:</strong>
                Kategori ini digunakan untuk mengelompokkan informasi KUA.
                Perubahan data kategori tidak menghapus informasi yang sudah terhubung.
            </div>

        </div>

    </div>

</div>

@endsection
