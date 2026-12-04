
@extends('layouts.apptamu')

@section('title', 'Kontak Kami - KUA Karang Baru')

@section('content')

<style>
    .contact-page {
        background: #f7faf8;
        color: #304b3a;
        font-family: 'Source Sans Pro', 'Segoe UI', sans-serif;
        padding-bottom: 60px;
    }

    /* HERO */
    .contact-hero {
        background: linear-gradient(120deg, #075b37, #07834c);
        color: #fff;
        padding: 65px 0;
        position: relative;
        overflow: hidden;
    }

    .contact-hero::before {
        content: "";
        position: absolute;
        width: 330px;
        height: 330px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
        right: -90px;
        top: -170px;
    }

    .contact-hero::after {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
        right: 230px;
        bottom: -140px;
    }

    .contact-tag {
        display: inline-block;
        padding: 8px 15px;
        border-radius: 30px;
        background: rgba(255,255,255,.14);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 15px;
    }

    .contact-hero h1 {
        font-size: 40px;
        font-weight: 800;
        margin-bottom: 13px;
    }

    .contact-hero p {
        max-width: 570px;
        color: rgba(255,255,255,.88);
        font-size: 16px;
        line-height: 1.8;
        margin: 0;
    }

    .contact-hero-art {
        position: absolute;
        right: 12%;
        top: 50%;
        transform: translateY(-50%);
        width: 145px;
        height: 145px;
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 65px;
        border: 1px solid rgba(255,255,255,.15);
        animation: contactFloat 4s ease-in-out infinite;
    }

    @keyframes contactFloat {
        0%,100% { margin-top: 0; }
        50% { margin-top: -12px; }
    }

    /* BREADCRUMB */
    .contact-breadcrumb {
        padding: 23px 0;
        color: #8a978e;
        font-size: 13px;
    }

    .contact-breadcrumb a {
        color: #07834c;
        font-weight: 700;
    }

    /* CONTENT */
    .contact-heading {
        margin-bottom: 25px;
    }

    .contact-heading h3 {
        font-size: 25px;
        font-weight: 800;
        color: #254c36;
        margin-bottom: 8px;
    }

    .contact-heading p {
        font-size: 14px;
        color: #829087;
        margin: 0;
    }

    .contact-info {
        background: #fff;
        border-radius: 13px;
        border: 1px solid #e7eee9;
        padding: 28px;
        height: 100%;
        box-shadow: 0 4px 16px rgba(0,0,0,.035);
    }

    .contact-info-title {
        font-size: 20px;
        font-weight: 800;
        color: #28503a;
        margin-bottom: 23px;
    }

    .contact-detail {
        display: flex;
        align-items: flex-start;
        margin-bottom: 22px;
    }

    .contact-detail:last-of-type {
        margin-bottom: 0;
    }

    .contact-detail-icon {
        width: 43px;
        height: 43px;
        flex: 0 0 43px;
        border-radius: 11px;
        background: #e9f6ed;
        color: #087b49;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-right: 14px;
        font-size: 17px;
    }

    .contact-detail strong {
        display: block;
        color: #355642;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .contact-detail span {
        display: block;
        color: #78877e;
        font-size: 13px;
        line-height: 1.8;
    }

    .contact-note {
        background: #f0f8f2;
        border-left: 3px solid #07834c;
        border-radius: 5px;
        padding: 13px 15px;
        margin-top: 25px;
        color: #55705e;
        font-size: 12px;
        line-height: 1.7;
    }

    .contact-map {
        height: 100%;
        min-height: 390px;
        background: #e8f3eb;
        border-radius: 13px;
        overflow: hidden;
        border: 1px solid #e4ece6;
        box-shadow: 0 4px 16px rgba(0,0,0,.035);
    }

    .contact-map iframe {
        width: 100%;
        height: 100%;
        min-height: 390px;
        border: 0;
        display: block;
    }

    .contact-direction {
        display: inline-flex;
        align-items: center;
        background: #087b49;
        color: #fff !important;
        padding: 11px 18px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        margin-top: 22px;
        transition: .2s;
    }

    .contact-direction:hover {
        background: #045b36;
    }

    /* BOTTOM */
    .contact-cta {
        margin-top: 30px;
        background: linear-gradient(110deg, #075b37, #0b9256);
        color: white;
        padding: 30px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .contact-cta h4 {
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .contact-cta p {
        color: rgba(255,255,255,.85);
        font-size: 13px;
        margin: 0;
    }

    .contact-cta a {
        background: #fff;
        color: #087b49 !important;
        padding: 11px 18px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 13px;
        text-decoration: none !important;
        white-space: nowrap;
    }

    .contact-cta a:hover {
        background: #e9f7ed;
    }

    @media(max-width:767px) {
        .contact-hero {
            padding: 48px 0;
        }

        .contact-hero h1 {
            font-size: 30px;
        }

        .contact-hero p {
            max-width: 80%;
            font-size: 14px;
        }

        .contact-hero-art {
            width: 80px;
            height: 80px;
            right: 5%;
            font-size: 38px;
            border-radius: 18px;
        }

        .contact-info {
            padding: 22px;
        }

        .contact-map,
        .contact-map iframe {
            min-height: 300px;
        }

        .contact-cta {
            display: block;
            padding: 25px;
        }

        .contact-cta a {
            display: inline-block;
            margin-top: 17px;
        }
    }
</style>

<div class="contact-page">

    {{-- HERO --}}
    <section class="contact-hero">
        <div class="container position-relative" style="z-index:2">
            <div class="contact-tag">
                <i class="fas fa-headset mr-1"></i>
                KONTAK DAN LOKASI
            </div>

            <h1>Hubungi Kami</h1>

            <p>
                Kantor Urusan Agama Kecamatan Karang Baru hadir
                untuk memberikan pelayanan dan informasi kepada
                masyarakat. Temukan lokasi kantor kami di bawah ini.
            </p>
        </div>

        <div class="contact-hero-art">
            <i class="fas fa-map-marked-alt"></i>
        </div>
    </section>

    <div class="container">

        {{-- BREADCRUMB --}}
        <div class="contact-breadcrumb">
            <a href="{{ route('home') }}">
                <i class="fas fa-home mr-1"></i> Beranda
            </a>
            <i class="fas fa-chevron-right mx-2"></i>
            Kontak Kami
        </div>

        {{-- JUDUL --}}
        <div class="contact-heading">
            <h3>Temukan Kantor Kami</h3>
            <p>
                Informasi alamat dan lokasi Kantor Urusan Agama Kecamatan Karang Baru.
            </p>
        </div>

        {{-- INFORMASI DAN MAP --}}
        <div class="row">

            <div class="col-lg-5 mb-4">
                <div class="contact-info">

                    <div class="contact-info-title">
                        <i class="fas fa-landmark text-success mr-2"></i>
                        KUA Kecamatan Karang Baru
                    </div>

                    <div class="contact-detail">
                        <div class="contact-detail-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <strong>Alamat Kantor</strong>
                            <span>
                                Medang Ara, Kecamatan Karang Baru,
                                Kabupaten Aceh Tamiang, Provinsi Aceh,
                                Indonesia.
                            </span>
                        </div>
                    </div>

                    <div class="contact-detail">
                        <div class="contact-detail-icon">
                            <i class="fas fa-city"></i>
                        </div>
                        <div>
                            <strong>Wilayah Pelayanan</strong>
                            <span>
                                Kecamatan Karang Baru dan wilayah
                                pelayanan sesuai kewenangan KUA.
                            </span>
                        </div>
                    </div>

                    <div class="contact-detail">
                        <div class="contact-detail-icon">
                            <i class="far fa-clock"></i>
                        </div>
                        <div>
                            <strong>Hari Pelayanan</strong>
                            <span>Senin - Jumat</span>
                        </div>
                    </div>

                    <div class="contact-note">
                        <i class="fas fa-info-circle mr-1"></i>
                        Untuk informasi jadwal pelayanan lebih lanjut,
                        masyarakat dapat menghubungi atau mengunjungi
                        kantor KUA secara langsung.
                    </div>

                    <a
                        href="https://www.google.com/maps/search/?api=1&query=Kantor+KUA+Karang+Baru+Aceh+Tamiang"
                        target="_blank"
                        rel="noopener"
                        class="contact-direction"
                    >
                        <i class="fas fa-directions mr-2"></i>
                        Lihat Petunjuk Arah
                    </a>

                </div>
            </div>

            <div class="col-lg-7 mb-4">
                <div class="contact-map">
                    <iframe
                        src="https://www.google.com/maps?q=Kantor+KUA+Karang+Baru+Aceh+Tamiang&output=embed"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Peta KUA Kecamatan Karang Baru">
                    </iframe>
                </div>
            </div>

        </div>

        {{-- CTA --}}
        <div class="contact-cta">
            <div>
                <h4>Ingin Mendapatkan Layanan KUA?</h4>
                <p>
                    Jelajahi berbagai layanan konsultasi dan informasi
                    melalui Konsultasi Digital KUA.
                </p>
            </div>

            <a href="{{ route('layanan') }}">
                Jelajahi Layanan
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

    </div>
</div>

@endsection
