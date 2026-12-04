
@extends('layouts.appuser')

@section('title', 'Detail Informasi')

@section('content')

<style>
    .info-detail-page {
        padding: 24px 28px;
        background: #f5f8f6;
        min-height: 100vh;
        color: #34443b;
    }

    .info-detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .info-detail-header h3 {
        font-size: 23px;
        font-weight: 700;
        color: #234b38;
        margin: 0 0 5px;
    }

    .info-detail-header p {
        font-size: 13px;
        color: #89958d;
        margin: 0;
    }

    .info-detail-breadcrumb {
        font-size: 12px;
        color: #89958d;
        margin-bottom: 7px;
    }

    .info-detail-breadcrumb a {
        color: #16835b;
        text-decoration: none;
    }

    .info-detail-card {
        background: #fff;
        border: 1px solid #e9efeb;
        border-radius: 13px;
        box-shadow: 0 4px 18px rgba(28, 75, 49, .045);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .info-detail-card-heading {
        padding: 19px 23px;
        border-bottom: 1px solid #edf1ee;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .info-detail-card-heading h5 {
        color: #31513e;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .info-detail-card-heading small {
        color: #9aa69e;
        font-size: 11px;
    }

    .info-detail-card-body {
        padding: 23px;
    }

    .info-detail-image {
    display: block;
    width: 100%;
    height: auto;
    max-height: 520px;
    object-fit: contain;
    object-position: center;
    background: #f8faf9;
    border-radius: 11px;
    margin-bottom: 22px;
    border: 1px solid #edf1ee;
}

    .info-detail-no-image {
        width: 100%;
        height: 220px;
        border-radius: 11px;
        background: #f2f8f4;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #a2b8a8;
        margin-bottom: 22px;
    }

    .info-detail-no-image i {
        font-size: 38px;
        margin-bottom: 10px;
    }

    .info-detail-category {
        display: inline-block;
        background: #eaf7ef;
        color: #16835b;
        font-size: 11px;
        font-weight: 600;
        padding: 7px 12px;
        border-radius: 20px;
        margin-bottom: 13px;
    }

    .info-detail-title {
        font-size: 25px;
        font-weight: 750;
        line-height: 1.4;
        color: #294b36;
        margin-bottom: 15px;
        overflow-wrap: anywhere;
    }

    .info-detail-meta {
        display: flex;
        gap: 17px;
        flex-wrap: wrap;
        padding-bottom: 18px;
        border-bottom: 1px solid #edf1ee;
        margin-bottom: 19px;
    }

    .info-detail-meta span {
        color: #8c9a90;
        font-size: 11px;
    }

    .info-detail-meta i {
        color: #29946a;
        margin-right: 5px;
    }

    .info-detail-summary {
        background: #f5faf6;
        border-left: 3px solid #239667;
        padding: 15px 17px;
        border-radius: 0 9px 9px 0;
        color: #526b59;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 23px;
    }

    .info-detail-content {
        color: #59675e;
        font-size: 13px;
        line-height: 1.95;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    .info-detail-content img {
        max-width: 100%;
        height: auto;
    }

    .info-detail-side-item {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 0;
        border-bottom: 1px solid #edf1ee;
        font-size: 12px;
    }

    .info-detail-side-item:last-child {
        border-bottom: none;
    }

    .info-detail-side-item span {
        color: #94a097;
    }

    .info-detail-side-item strong {
        color: #405c48;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .info-status-badge {
        display: inline-block;
        border-radius: 20px;
        padding: 6px 11px;
        font-size: 10px;
        font-weight: 700;
    }

    .info-status-published {
        color: #16835b;
        background: #e8f7ee;
    }

    .info-status-draft {
        color: #a36d21;
        background: #fff4df;
    }

    .info-comment-item {
        border-bottom: 1px solid #edf1ee;
        padding: 15px 0;
    }

    .info-comment-item:last-child {
        border-bottom: none;
    }

    .info-comment-name {
        font-size: 12px;
        font-weight: 700;
        color: #3e6048;
    }

    .info-comment-date {
        color: #a0aaa3;
        font-size: 10px;
    }

    .info-comment-text {
        color: #68776d;
        font-size: 12px;
        line-height: 1.7;
        margin-top: 8px;
        white-space: pre-line;
    }

    .info-detail-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    .info-detail-actions .btn {
        font-size: 12px;
        font-weight: 600;
        border-radius: 8px;
        padding: 9px 15px;
    }

    .btn-info-edit {
        background: #16835b;
        color: #fff;
    }

    .btn-info-edit:hover {
        background: #106b49;
        color: #fff;
    }

    .btn-info-detail-back {
        background: #f1f4f2;
        color: #617067;
    }

    .btn-info-detail-back:hover {
        background: #e5ece7;
        color: #34443b;
    }

    @media(max-width: 767px) {
        .info-detail-page {
            padding: 18px 12px;
        }

        .info-detail-card-body {
            padding: 17px;
        }

        .info-detail-title {
            font-size: 21px;
        }
    }
</style>

<div class="info-detail-page">

    <div class="info-detail-header">

        <div>
            <div class="info-detail-breadcrumb">
                <a href="{{ route('user.informasi.index') }}">Informasi</a>
                / Detail Informasi
            </div>

            <h3>Detail Informasi</h3>
            <p>Lihat informasi lengkap yang tersimpan dalam sistem.</p>
        </div>

        <div class="info-detail-actions">

            <a href="{{ route('user.informasi.index') }}"
               class="btn btn-info-detail-back">
                <i class="fas fa-arrow-left mr-1"></i>
                Kembali
            </a>

            <a href="{{ route('user.informasi.edit', $informasi->id) }}"
               class="btn btn-info-edit">
                <i class="fas fa-edit mr-1"></i>
                Edit Informasi
            </a>

        </div>

    </div>

    <div class="row">

        <div class="col-lg-8">

            <div class="info-detail-card">

                <div class="info-detail-card-body">

                    @if ($informasi->gambar)
                        <img src="{{ asset('storage/' . $informasi->gambar) }}"
                             class="info-detail-image"
                             alt="{{ $informasi->judul }}">
                    @else
                        <div class="info-detail-no-image">
                            <i class="fas fa-image"></i>
                            <span>Belum ada gambar informasi</span>
                        </div>
                    @endif

                    <div>
                        <span class="info-detail-category">
                            <i class="fas fa-folder mr-1"></i>
                            {{ $informasi->kategoriInformasi->namaKategori ?? 'Tanpa Kategori' }}
                        </span>
                    </div>

                    <h2 class="info-detail-title">
                        {{ $informasi->judul }}
                    </h2>

                    <div class="info-detail-meta">

                        <span>
                            <i class="fas fa-user"></i>
                            {{ $informasi->user->nama ?? $informasi->user->username ?? 'Administrator' }}
                        </span>

                        <span>
                            <i class="fas fa-calendar-alt"></i>
                            {{ $informasi->created_at?->translatedFormat('d F Y') ?? '-' }}
                        </span>

                        <span>
                            <i class="fas fa-clock"></i>
                            {{ $informasi->created_at?->format('H:i') ?? '-' }}
                        </span>

                    </div>

                    @if ($informasi->ringkasan)
                        <div class="info-detail-summary">
                            <strong>
                                <i class="fas fa-info-circle mr-1"></i>
                                Ringkasan Informasi
                            </strong>

                            <div class="mt-2">
                                {{ $informasi->ringkasan }}
                            </div>
                        </div>
                    @endif

                    <div class="info-detail-content">
                        {{ $informasi->isi }}
                    </div>

                </div>

            </div>

            <div class="info-detail-card">

                <div class="info-detail-card-heading">
                    <div>
                        <h5>
                            <i class="fas fa-comments mr-2"
                               style="color:#16835b;"></i>
                            Komentar Masyarakat
                        </h5>
                        <small>Komentar yang terhubung dengan informasi ini.</small>
                    </div>
                </div>

                <div class="info-detail-card-body">

                    @forelse ($informasi->komentarInformasi as $komentar)

                        <div class="info-comment-item">

                            <div class="d-flex justify-content-between flex-wrap">

                                <span class="info-comment-name">
                                    <i class="fas fa-user-circle mr-1"
                                       style="color:#26976a;"></i>

                                    {{ $komentar->masyarakat->nama ?? 'Masyarakat' }}
                                </span>

                                <span class="info-comment-date">
                                    {{ $komentar->created_at?->translatedFormat('d F Y, H:i') }}
                                </span>

                            </div>

                            <div class="info-comment-text">
                                {{ $komentar->komentar }}
                            </div>

                            <div class="mt-2">

                                @if ($komentar->status === 'diterbitkan')
                                    <span class="badge badge-success">Diterbitkan</span>
                                @elseif ($komentar->status === 'menunggu')
                                    <span class="badge badge-warning">Menunggu</span>
                                @else
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-4">
                            <i class="far fa-comment-dots"
                               style="font-size:32px;color:#b7c9bc;"></i>

                            <p class="mt-3 mb-0"
                               style="font-size:12px;color:#98a69c;">
                                Belum ada komentar pada informasi ini.
                            </p>
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="info-detail-card">

                <div class="info-detail-card-heading">
                    <div>
                        <h5>
                            <i class="fas fa-clipboard-list mr-2"
                               style="color:#16835b;"></i>
                            Informasi Publikasi
                        </h5>
                        <small>Ringkasan data informasi.</small>
                    </div>
                </div>

                <div class="info-detail-card-body">

                    <div class="info-detail-side-item">
                        <span>ID Informasi</span>
                        <strong>#{{ $informasi->id }}</strong>
                    </div>

                    <div class="info-detail-side-item">
                        <span>Kategori</span>
                        <strong>
                            {{ $informasi->kategoriInformasi->namaKategori ?? '-' }}
                        </strong>
                    </div>

                    <div class="info-detail-side-item">
                        <span>Status</span>

                        <strong>
                            @if ($informasi->status === 'diterbitkan')
                                <span class="info-status-badge info-status-published">
                                    Diterbitkan
                                </span>
                            @else
                                <span class="info-status-badge info-status-draft">
                                    Draft
                                </span>
                            @endif
                        </strong>
                    </div>

                    <div class="info-detail-side-item">
                        <span>Tanggal Dibuat</span>
                        <strong>
                            {{ $informasi->created_at?->format('d/m/Y') ?? '-' }}
                        </strong>
                    </div>

                    <div class="info-detail-side-item">
                        <span>Terakhir Diperbarui</span>
                        <strong>
                            {{ $informasi->updated_at?->format('d/m/Y') ?? '-' }}
                        </strong>
                    </div>

                    <div class="info-detail-side-item">
                        <span>Tanggal Publikasi</span>
                        <strong>
                            {{ $informasi->diterbitkanAt?->format('d/m/Y H:i') ?? '-' }}
                        </strong>
                    </div>

                    <div class="info-detail-side-item">
                        <span>Penulis</span>
                        <strong>
                            {{ $informasi->user->nama ?? $informasi->user->username ?? '-' }}
                        </strong>
                    </div>

                </div>

            </div>

            <div class="info-detail-card">

                <div class="info-detail-card-body">

                    <div class="d-flex align-items-center mb-3">
                        <div style="width:38px;height:38px;border-radius:10px;background:#eaf7ef;color:#16835b;display:flex;align-items:center;justify-content:center;margin-right:11px;">
                            <i class="fas fa-lightbulb"></i>
                        </div>

                        <div>
                            <strong style="font-size:13px;color:#31513e;">
                                Informasi Sistem
                            </strong>

                            <div style="font-size:10px;color:#9aa69e;">
                                KUA Konsultasi Karang Baru
                            </div>
                        </div>
                    </div>

                    <p style="font-size:12px;color:#849188;line-height:1.8;margin:0;">
                        Pastikan informasi yang diterbitkan sudah diperiksa
                        dan sesuai dengan ketentuan informasi resmi KUA.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
