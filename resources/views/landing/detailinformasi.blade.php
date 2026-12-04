
@extends('layouts.apptamu')

@section('title', 'Detail Informasi')

@section('content')

<style>
    .detail-page { background:#F7FAF8; padding-bottom:80px; }
    .detail-container { width:min(1120px,92%); margin:auto; }
    .detail-top {
        background:linear-gradient(120deg,#08744F,#15966C);
        color:white;
        padding:48px 0;
    }
    .detail-top h1 { font-size:32px; font-weight:800; margin:0; }
    .detail-top a { color:#D9F2E2; text-decoration:none; }
    .detail-breadcrumb { font-size:12px; margin-bottom:18px; }
    .detail-layout {
        display:grid;
        grid-template-columns:minmax(0,1fr) 290px;
        gap:28px;
        align-items:start;
        padding-top:45px;
    }
    .detail-article,.detail-sidebar {
        background:white;
        border:1px solid #E9EFEB;
        border-radius:13px;
    }
    .detail-article { padding:35px; }
    .detail-meta {
        display:flex;
        gap:18px;
        flex-wrap:wrap;
        color:#849087;
        font-size:12px;
        margin-bottom:20px;
    }
    .detail-meta i { color:#08744F; margin-right:5px; }
    .detail-title {
        font-size:28px;
        line-height:1.4;
        font-weight:800;
        color:#283A2F;
        margin-bottom:25px;
    }
    .detail-cover {
        width:100%;
        max-height:420px;
        object-fit:cover;
        border-radius:10px;
        margin-bottom:25px;
    }
    .detail-content {
        color:#56655B;
        font-size:14px;
        line-height:2;
        overflow-wrap:anywhere;
    }
    .detail-content img { max-width:100%; height:auto; border-radius:8px; }
    .detail-content h2,.detail-content h3 {
        color:#273A2E;
        margin-top:25px;
    }
    .detail-back {
        display:inline-flex;
        gap:8px;
        align-items:center;
        margin-top:30px;
        background:#08744F;
        color:white !important;
        border-radius:7px;
        padding:12px 18px;
        text-decoration:none !important;
        font-size:12px;
        font-weight:700;
    }
    .detail-sidebar { padding:23px; }
    .detail-sidebar h4 {
        font-size:15px;
        font-weight:800;
        border-bottom:1px solid #E9EFEB;
        padding-bottom:15px;
        margin-bottom:18px;
    }
    .detail-sidebar p {
        color:#77847B;
        font-size:12px;
        line-height:1.8;
    }
    .detail-sidebar a {
        display:block;
        color:#08744F;
        font-size:12px;
        font-weight:700;
        text-decoration:none;
        margin-top:15px;
    }
    .detail-sidebar i { margin-right:7px; }
    @media(max-width:800px) {
        .detail-layout { grid-template-columns:1fr; }
        .detail-article { padding:23px; }
        .detail-title { font-size:23px; }
    }
</style>

<div class="detail-page">

    <section class="detail-top">
        <div class="detail-container">
            <div class="detail-breadcrumb">
                <a href="{{ url('/') }}">Beranda</a>
                <i class="fas fa-chevron-right mx-2"></i>
                <a href="{{ url('/informasi') }}">Informasi</a>
                <i class="fas fa-chevron-right mx-2"></i>
                Detail
            </div>
            <h1>Detail Informasi</h1>
        </div>
    </section>

    <div class="detail-container">

        <div class="detail-layout">

            <main class="detail-article">

                <div class="detail-meta">
                    <span>
                        <i class="far fa-calendar-alt"></i>
                        {{ $informasi->created_at ? $informasi->created_at->format('d F Y') : '-' }}
                    </span>
                    <span>
                        <i class="fas fa-building"></i>
                        KUA Karang Baru
                    </span>
                </div>

                <h2 class="detail-title">
                    {{ $informasi->judul ?? 'Informasi KUA' }}
                </h2>

                @if(!empty($informasi->gambar))
                    <img
                        src="{{ asset('storage/'.$informasi->gambar) }}"
                        alt="{{ $informasi->judul ?? 'Informasi KUA' }}"
                        class="detail-cover">
                @endif

                <div class="detail-content">
                    {!! $informasi->isi ?? $informasi->deskripsi ?? '' !!}
                </div>

                <a href="{{ url('/informasi') }}" class="detail-back">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Informasi
                </a>

            </main>

            <aside class="detail-sidebar">

                <h4>Tentang Informasi</h4>

                <p>
                    Halaman ini menyajikan informasi dan publikasi
                    dari Kantor Urusan Agama Kecamatan Karang Baru
                    untuk masyarakat.
                </p>

                <hr>

                <h4>Informasi Lainnya</h4>

                <a href="{{ url('/informasi') }}">
                    <i class="fas fa-newspaper"></i>
                    Lihat Semua Informasi
                </a>

                <a href="{{ url('/tentang') }}">
                    <i class="fas fa-building"></i>
                    Tentang KUA
                </a>

                <a href="{{ url('/kontak') }}">
                    <i class="fas fa-phone-alt"></i>
                    Hubungi Kami
                </a>

            </aside>

        </div>

    </div>

</div>

@endsection
