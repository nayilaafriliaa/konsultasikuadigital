
@extends('layouts.apptamu')

@section('title', 'Informasi KUA Kecamatan Karang Baru')

@section('content')

<style>
    /* ================================
       INFORMASI KUA - ADMINLTE 3 STYLE
    ================================= */

    .informasi-page {
        font-family: 'Source Sans Pro', 'Segoe UI', sans-serif;
        color: #344b3d;
        background: #f7faf8;
        padding-bottom: 55px;
    }

    .informasi-page * {
        box-sizing: border-box;
    }

    /* HERO */
    .informasi-hero {
        position: relative;
        overflow: hidden;
        padding: 65px 0 75px;
        background: linear-gradient(120deg, #075c37 0%, #087b49 55%, #12a363 100%);
        color: #fff;
    }

    .informasi-hero::before,
    .informasi-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .informasi-hero::before {
        width: 350px;
        height: 350px;
        right: -80px;
        top: -150px;
    }

    .informasi-hero::after {
        width: 230px;
        height: 230px;
        right: 180px;
        bottom: -160px;
    }

    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 15px;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 17px;
    }

    .informasi-hero h1 {
        font-size: 39px;
        font-weight: 800;
        margin-bottom: 13px;
        line-height: 1.2;
    }

    .informasi-hero p {
        font-size: 16px;
        max-width: 570px;
        line-height: 1.8;
        color: rgba(255,255,255,.88);
        margin-bottom: 0;
    }

    .hero-illustration {
        position: absolute;
        right: 9%;
        top: 50%;
        transform: translateY(-50%);
        width: 180px;
        height: 180px;
        border-radius: 35px;
        background: rgba(255,255,255,.13);
        border: 1px solid rgba(255,255,255,.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 95px;
        transform-origin: center;
        animation: heroFloat 4s ease-in-out infinite;
    }

    @keyframes heroFloat {
        0%, 100% { margin-top: 0; }
        50% { margin-top: -12px; }
    }

    /* BREADCRUMB */
    .informasi-breadcrumb {
        padding: 22px 0;
        font-size: 13px;
        color: #89968e;
    }

    .informasi-breadcrumb a {
        color: #07804a;
        font-weight: 700;
        text-decoration: none;
    }

    .informasi-breadcrumb i {
        margin: 0 9px;
        font-size: 10px;
    }

    /* SECTION HEADING */
    .section-heading {
        margin-bottom: 25px;
    }

    .section-heading h3 {
        font-size: 25px;
        font-weight: 800;
        color: #254c36;
        margin-bottom: 5px;
    }

    .section-heading p {
        color: #89968e;
        font-size: 14px;
        margin: 0;
    }

    .total-informasi {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #e7f6ec;
        color: #087b49;
        border-radius: 30px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 700;
    }

    /* CARD */
    .informasi-card {
        height: 100%;
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(0,0,0,.035);
        transition: all .3s ease;
        display: flex;
        flex-direction: column;
    }

    .informasi-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 28px rgba(8, 89, 49, .12);
        border-color: #cce8d5;
    }

    .informasi-image-wrapper {
        height: 210px;
        overflow: hidden;
        position: relative;
        background: #eaf5ed;
    }

    .informasi-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .informasi-card:hover .informasi-image {
        transform: scale(1.06);
    }

    .informasi-image-placeholder {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #e2f5e8, #f4faf5);
        color: #15945b;
        font-size: 58px;
    }

    .informasi-category {
        position: absolute;
        left: 15px;
        top: 15px;
        background: #fff;
        color: #087b49;
        padding: 6px 12px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(0,0,0,.08);
    }

    .informasi-card-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .informasi-date {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #8a9a90;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .informasi-date i {
        color: #0a9254;
    }

    .informasi-card-title {
        color: #294b38;
        font-size: 18px;
        font-weight: 700;
        line-height: 1.45;
        margin-bottom: 11px;
        min-height: 52px;
    }

    .informasi-summary {
        color: #7a8980;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 20px;
        flex: 1;
    }

    .informasi-footer {
        border-top: 1px solid #f0f3f0;
        padding-top: 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .informasi-source {
        color: #9aa69e;
        font-size: 11px;
    }

    .btn-baca {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border-radius: 6px;
        background: #087b49;
        color: #fff !important;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        transition: .2s;
    }

    .btn-baca:hover {
        background: #045b36;
        box-shadow: 0 4px 10px rgba(8,123,73,.2);
    }

    /* EMPTY */
    .informasi-empty {
        background: #fff;
        border: 1px dashed #cfe4d5;
        border-radius: 12px;
        padding: 65px 20px;
        text-align: center;
    }

    .informasi-empty-icon {
        width: 85px;
        height: 85px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        border-radius: 50%;
        background: #e9f7ed;
        color: #0b8a50;
        font-size: 37px;
    }

    .informasi-empty h5 {
        font-weight: 700;
        color: #31543e;
    }

    .informasi-empty p {
        color: #8b9990;
        font-size: 14px;
    }

    /* PAGINATION */
    .informasi-pagination {
        margin-top: 30px;
    }

    .informasi-pagination .pagination {
        justify-content: center;
        flex-wrap: wrap;
    }

    .informasi-pagination .page-link {
        color: #087b49;
        border-color: #e1ece4;
        margin: 0 3px;
        border-radius: 5px !important;
    }

    .informasi-pagination .page-item.active .page-link {
        background: #087b49;
        border-color: #087b49;
        color: white;
    }

    @media(max-width: 767px) {
        .informasi-hero {
            padding: 48px 0 55px;
        }

        .informasi-hero h1 {
            font-size: 29px;
        }

        .informasi-hero p {
            font-size: 14px;
            max-width: 85%;
        }

        .hero-illustration {
            width: 85px;
            height: 85px;
            font-size: 45px;
            right: 5%;
            border-radius: 20px;
        }

        .section-heading h3 {
            font-size: 21px;
        }

        .informasi-image-wrapper {
            height: 190px;
        }

        .informasi-card-title {
            min-height: auto;
        }
    }
</style>

<div class="informasi-page">

    {{-- HERO --}}
    <section class="informasi-hero">
        <div class="container position-relative" style="z-index:2">
            <div class="hero-label">
                <i class="fas fa-book-open"></i>
                PUSAT INFORMASI KUA
            </div>

            <h1>Informasi & Artikel</h1>

            <p>
                Dapatkan berbagai informasi, berita, panduan, dan edukasi
                seputar layanan Kantor Urusan Agama Kecamatan Karang Baru.
            </p>
        </div>

        <div class="hero-illustration">
            <i class="fas fa-book-reader"></i>
        </div>
    </section>

    <div class="container">

        {{-- BREADCRUMB --}}
        <div class="informasi-breadcrumb">
            <a href="{{ route('home') }}">
                <i class="fas fa-home mr-1"></i> Beranda
            </a>
            <i class="fas fa-chevron-right"></i>
            <span>Informasi</span>
        </div>

        {{-- HEADING --}}
        <div class="section-heading d-flex flex-wrap align-items-center justify-content-between">
            <div>
                <h3>Informasi Terbaru</h3>
                <p>Jelajahi informasi terbaru dari KUA Kecamatan Karang Baru.</p>
            </div>

            <div class="total-informasi mt-3 mt-md-0">
                <i class="fas fa-file-alt"></i>
                {{ $informasi->total() }} Informasi
            </div>
        </div>

        {{-- DAFTAR INFORMASI --}}
        @if($informasi->count() > 0)

            <div class="row">
                @foreach($informasi as $item)

                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="informasi-card">

                            {{-- GAMBAR --}}
                            <div class="informasi-image-wrapper">

                                @if($item->gambar)
                                    <img
                                        src="{{ asset('fotoupload/informasi/' . $item->gambar) }}"
                                        class="informasi-image"
                                        alt="{{ $item->judul }}"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    >

                                    <div class="informasi-image-placeholder" style="display:none">
                                        <i class="fas fa-newspaper"></i>
                                    </div>
                                @else
                                    <div class="informasi-image-placeholder">
                                        <i class="fas fa-newspaper"></i>
                                    </div>
                                @endif

                                <span class="informasi-category">
                                    <i class="fas fa-bookmark mr-1"></i>
                                    INFORMASI KUA
                                </span>
                            </div>

                            {{-- ISI CARD --}}
                            <div class="informasi-card-body">

                                <div class="informasi-date">
                                    <i class="far fa-calendar-alt"></i>

                                    {{ $item->diterbitkanAt
                                        ? \Carbon\Carbon::parse($item->diterbitkanAt)->translatedFormat('d F Y')
                                        : $item->created_at->translatedFormat('d F Y') }}
                                </div>

                                <h5 class="informasi-card-title">
                                    {{ $item->judul }}
                                </h5>

                                <p class="informasi-summary">
                                    {{ \Illuminate\Support\Str::limit($item->ringkasan, 120) }}
                                </p>

                                <div class="informasi-footer">
                                    <span class="informasi-source">
                                        <i class="fas fa-landmark mr-1"></i>
                                        KUA Karang Baru
                                    </span>

                                    <a
                                        href="{{ url('/informasi/' . $item->id) }}"
                                        class="btn-baca"
                                    >
                                        Baca Selengkapnya
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>

                @endforeach
            </div>

            {{-- PAGINATION --}}
            <div class="informasi-pagination">
                {{ $informasi->links() }}
            </div>

        @else

            {{-- JIKA BELUM ADA INFORMASI --}}
            <div class="informasi-empty">
                <div class="informasi-empty-icon">
                    <i class="far fa-folder-open"></i>
                </div>

                <h5>Belum Ada Informasi</h5>

                <p>
                    Informasi terbaru dari KUA Kecamatan Karang Baru
                    akan ditampilkan di halaman ini.
                </p>
            </div>

        @endif

    </div>
</div>

@endsection
