
@extends('layouts.appuser')

@section('title', 'Detail Komentar Informasi')

@section('content')

<style>
    .detail-komentar-page {
        padding: 25px 28px 35px;
        color: #34463c;
    }

    .detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .detail-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .detail-heading-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8f5ed;
        color: #087a55;
        border-radius: 12px;
        font-size: 20px;
    }

    .detail-heading h3 {
        font-size: 21px;
        font-weight: 700;
        color: #263b32;
        margin: 0 0 5px;
    }

    .detail-heading p {
        font-size: 12px;
        color: #929e96;
        margin: 0;
    }

    .btn-kembali {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        border: 1px solid #e2e9e4;
        border-radius: 8px;
        color: #617067;
        background: #fff;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-kembali:hover {
        color: #087a55;
        background: #f4f9f5;
        border-color: #cfe4d5;
    }

    .detail-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(270px, .85fr);
        gap: 20px;
        align-items: start;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e9eeeb;
        border-radius: 12px;
        box-shadow: 0 3px 14px rgba(30, 60, 45, .04);
        overflow: hidden;
        margin-bottom: 18px;
    }

    .detail-card-header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 17px 20px;
        border-bottom: 1px solid #edf1ee;
    }

    .detail-card-header i {
        color: #087a55;
        font-size: 15px;
    }

    .detail-card-header h5 {
        font-size: 13px;
        font-weight: 700;
        color: #34463c;
        margin: 0;
    }

    .detail-card-body {
        padding: 21px;
    }

    .komentar-pengguna {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 19px;
        border-bottom: 1px solid #edf1ee;
        margin-bottom: 20px;
    }

    .avatar-besar {
        width: 50px;
        height: 50px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #e7f4eb;
        color: #087a55;
        font-size: 19px;
        font-weight: 700;
    }

    .nama-pengguna {
        font-size: 14px;
        font-weight: 700;
        color: #34463c;
        margin-bottom: 5px;
    }

    .label-pengguna {
        font-size: 11px;
        color: #929e96;
    }

    .label-komentar {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #87948b;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 11px;
    }

    .isi-komentar-box {
        padding: 20px;
        background: #f8fbf9;
        border: 1px solid #eaf1ec;
        border-radius: 10px;
        color: #46574c;
        font-size: 14px;
        line-height: 1.9;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .komentar-meta {
        display: flex;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
        margin-top: 17px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #929e96;
        font-size: 11px;
    }

    .meta-item i {
        color: #91a99a;
    }

    .informasi-terkait {
        display: flex;
        gap: 13px;
        align-items: flex-start;
    }

    .informasi-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf5ed;
        color: #087a55;
        border-radius: 9px;
        font-size: 17px;
    }

    .informasi-judul {
        font-size: 13px;
        font-weight: 700;
        color: #34463c;
        line-height: 1.6;
        margin-bottom: 6px;
    }

    .informasi-kategori {
        font-size: 11px;
        color: #929e96;
    }

    .btn-lihat-informasi {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 15px;
        font-size: 11px;
        font-weight: 600;
        color: #087a55;
    }

    .btn-lihat-informasi:hover {
        color: #055d40;
    }

    .detail-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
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

    .status-description {
        font-size: 11px;
        color: #929e96;
        line-height: 1.7;
        margin: 12px 0 0;
    }

    .aksi-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .btn-aksi {
        width: 100%;
        min-height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
        cursor: pointer;
    }

    .btn-terbitkan {
        border: 1px solid #087a55;
        background: #087a55;
        color: #fff;
    }

    .btn-terbitkan:hover {
        background: #066344;
        color: #fff;
    }

    .btn-tolak {
        border: 1px solid #e9b9b9;
        background: #fff;
        color: #c74c4c;
    }

    .btn-tolak:hover {
        background: #fff2f2;
        color: #b52f2f;
    }

    .btn-hapus {
        border: 1px solid #e5e9e6;
        background: #fff;
        color: #68766e;
    }

    .btn-hapus:hover {
        background: #f8f9f8;
        color: #c03939;
        border-color: #e7caca;
    }

    .aksi-divider {
        border: 0;
        border-top: 1px solid #edf1ee;
        margin: 7px 0;
    }

    .detail-info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding: 11px 0;
        border-bottom: 1px solid #f0f3f1;
    }

    .detail-info-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .detail-info-label {
        color: #929e96;
        font-size: 11px;
    }

    .detail-info-value {
        color: #46574c;
        font-size: 11px;
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .alert {
        border-radius: 8px;
        font-size: 13px;
    }

    @media(max-width: 900px) {
        .detail-layout {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 768px) {
        .detail-komentar-page {
            padding: 18px 12px 25px;
        }

        .detail-card-body {
            padding: 17px;
        }
    }
</style>

<div class="detail-komentar-page">

    {{-- HEADER --}}
    <div class="detail-header">
        <div class="detail-heading">
            <div class="detail-heading-icon">
                <i class="fas fa-comment-dots"></i>
            </div>

            <div>
                <h3>Detail Komentar</h3>
                <p>Informasi lengkap komentar masyarakat.</p>
            </div>
        </div>

        <a href="{{ route('user.komentarInformasi.index') }}"
           class="btn-kembali">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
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

    <div class="detail-layout">

        {{-- KOLOM KIRI --}}
        <div>

            {{-- ISI KOMENTAR --}}
            <div class="detail-card">
                <div class="detail-card-header">
                    <i class="fas fa-comments"></i>
                    <h5>Isi Komentar Masyarakat</h5>
                </div>

                <div class="detail-card-body">

                    <div class="komentar-pengguna">
                        <div class="avatar-besar">
                            {{ strtoupper(substr($komentar->masyarakat->nama ?? 'M', 0, 1)) }}
                        </div>

                        <div>
                            <div class="nama-pengguna">
                                {{ $komentar->masyarakat->nama ?? 'Pengguna tidak ditemukan' }}
                            </div>

                            <div class="label-pengguna">
                                <i class="fas fa-user-check mr-1"></i>
                                Masyarakat
                            </div>
                        </div>
                    </div>

                    <span class="label-komentar">
                        <i class="fas fa-quote-left mr-1"></i>
                        Pesan Komentar
                    </span>

                    <div class="isi-komentar-box">{{ $komentar->komentar }}</div>

                    <div class="komentar-meta">
                        <div class="meta-item">
                            <i class="far fa-calendar-alt"></i>
                            {{ $komentar->created_at
                                ? $komentar->created_at->format('d F Y')
                                : '-' }}
                        </div>

                        <div class="meta-item">
                            <i class="far fa-clock"></i>
                            {{ $komentar->created_at
                                ? $komentar->created_at->format('H:i') . ' WIB'
                                : '-' }}
                        </div>
                    </div>

                </div>
            </div>

            {{-- INFORMASI TERKAIT --}}
            <div class="detail-card">
                <div class="detail-card-header">
                    <i class="fas fa-file-alt"></i>
                    <h5>Informasi yang Dikomentari</h5>
                </div>

                <div class="detail-card-body">

                    @if($komentar->informasi)
                        <div class="informasi-terkait">
                            <div class="informasi-icon">
                                <i class="fas fa-newspaper"></i>
                            </div>

                            <div>
                                <div class="informasi-judul">
                                    {{ $komentar->informasi->judul }}
                                </div>

                                <div class="informasi-kategori">
                                    <i class="fas fa-folder-open mr-1"></i>
                                    {{ $komentar->informasi->kategoriInformasi->namaKategori ?? 'Tanpa kategori' }}
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('user.informasi.show', $komentar->informasi->id) }}"
                           class="btn-lihat-informasi">
                            <i class="fas fa-external-link-alt"></i>
                            Lihat Detail Informasi
                        </a>
                    @else
                        <div class="text-muted" style="font-size:12px;">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            Informasi terkait tidak ditemukan.
                        </div>
                    @endif

                </div>
            </div>

        </div>

        {{-- KOLOM KANAN --}}
        <div>

            {{-- STATUS --}}
            <div class="detail-card">
                <div class="detail-card-header">
                    <i class="fas fa-clipboard-check"></i>
                    <h5>Status Moderasi</h5>
                </div>

                <div class="detail-card-body">

                    @if($komentar->status === 'menunggu')
                        <span class="detail-status status-menunggu">
                            <i class="fas fa-clock"></i>
                            Menunggu
                        </span>

                        <p class="status-description">
                            Komentar ini belum dimoderasi dan masih menunggu keputusan admin.
                        </p>

                    @elseif($komentar->status === 'diterbitkan')
                        <span class="detail-status status-diterbitkan">
                            <i class="fas fa-check-circle"></i>
                            Diterbitkan
                        </span>

                        <p class="status-description">
                            Komentar ini telah disetujui dan dapat ditampilkan kepada masyarakat.
                        </p>

                    @else
                        <span class="detail-status status-ditolak">
                            <i class="fas fa-times-circle"></i>
                            Ditolak
                        </span>

                        <p class="status-description">
                            Komentar ini telah ditolak dan tidak ditampilkan kepada masyarakat.
                        </p>
                    @endif

                </div>
            </div>

            {{-- AKSI ADMIN --}}
            <div class="detail-card">
                <div class="detail-card-header">
                    <i class="fas fa-cogs"></i>
                    <h5>Aksi Pengelolaan</h5>
                </div>

                <div class="detail-card-body">

                    <div class="aksi-list">

                        @if($komentar->status !== 'diterbitkan')
                            <form action="{{ route('user.komentarInformasi.terbitkan', $komentar->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Apakah kamu yakin ingin menerbitkan komentar ini?')">
                                @csrf

                                <button type="submit" class="btn-aksi btn-terbitkan">
                                    <i class="fas fa-check-circle"></i>
                                    Terbitkan Komentar
                                </button>
                            </form>
                        @endif

                        @if($komentar->status !== 'ditolak')
                            <form action="{{ route('user.komentarInformasi.tolak', $komentar->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Apakah kamu yakin ingin menolak komentar ini?')">
                                @csrf

                                <button type="submit" class="btn-aksi btn-tolak">
                                    <i class="fas fa-ban"></i>
                                    Tolak Komentar
                                </button>
                            </form>
                        @endif

                        <hr class="aksi-divider">

                        <form action="{{ route('user.komentarInformasi.destroy', $komentar->id) }}"
                              method="POST"
                              onsubmit="return confirm('Komentar ini akan dihapus secara permanen. Lanjutkan?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-aksi btn-hapus">
                                <i class="fas fa-trash-alt"></i>
                                Hapus Komentar
                            </button>
                        </form>

                    </div>

                </div>
            </div>

            {{-- INFORMASI DETAIL --}}
            <div class="detail-card">
                <div class="detail-card-header">
                    <i class="fas fa-info-circle"></i>
                    <h5>Informasi Detail</h5>
                </div>

                <div class="detail-card-body">

                    <div class="detail-info-row">
                        <span class="detail-info-label">ID Komentar</span>
                        <span class="detail-info-value">#{{ $komentar->id }}</span>
                    </div>

                    <div class="detail-info-row">
                        <span class="detail-info-label">ID Masyarakat</span>
                        <span class="detail-info-value">
                            {{ $komentar->masyarakatId }}
                        </span>
                    </div>

                    <div class="detail-info-row">
                        <span class="detail-info-label">ID Informasi</span>
                        <span class="detail-info-value">
                            {{ $komentar->informasiId }}
                        </span>
                    </div>

                    <div class="detail-info-row">
                        <span class="detail-info-label">Dibuat</span>
                        <span class="detail-info-value">
                            {{ $komentar->created_at
                                ? $komentar->created_at->format('d/m/Y H:i')
                                : '-' }}
                        </span>
                    </div>

                    <div class="detail-info-row">
                        <span class="detail-info-label">Diperbarui</span>
                        <span class="detail-info-value">
                            {{ $komentar->updated_at
                                ? $komentar->updated_at->format('d/m/Y H:i')
                                : '-' }}
                        </span>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
