
@extends('layouts.apptamu')

@section('title', 'Layanan Digital | KUA Kecamatan Karang Baru')

@section('content')

<style>
:root {
    --layanan-green: #087b49;
    --layanan-dark: #045b36;
    --layanan-soft: #eaf7ef;
    --layanan-yellow: #ffd66b;
    --layanan-text: #263a30;
    --layanan-muted: #718078;
}

.layanan-page {
    font-family: 'Source Sans Pro', 'Segoe UI', sans-serif;
    color: var(--layanan-text);
    overflow: hidden;
}

.layanan-page .container {
    max-width: 1180px;
}

.layanan-page a {
    text-decoration: none;
}

/* HERO */

.layanan-hero {
    background: linear-gradient(120deg, #045b36, #078c52);
    color: white;
    position: relative;
    overflow: hidden;
    padding: 75px 0 85px;
}

.layanan-hero::before {
    content: "";
    width: 420px;
    height: 420px;
    border: 65px solid rgba(255,255,255,.07);
    border-radius: 50%;
    position: absolute;
    right: -100px;
    top: -190px;
}

.layanan-hero::after {
    content: "";
    width: 220px;
    height: 220px;
    background: rgba(255,255,255,.06);
    border-radius: 50%;
    position: absolute;
    left: -100px;
    bottom: -130px;
}

.layanan-hero-content {
    position: relative;
    z-index: 2;
}

.layanan-tag {
    display: inline-block;
    padding: 8px 15px;
    border-radius: 30px;
    background: rgba(255,255,255,.15);
    border: 1px solid rgba(255,255,255,.2);
    color: white;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 19px;
}

.layanan-tag i {
    color: var(--layanan-yellow);
    margin-right: 6px;
}

.layanan-hero h1 {
    font-size: clamp(32px, 4vw, 47px);
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 17px;
}

.layanan-hero h1 span {
    color: var(--layanan-yellow);
}

.layanan-hero p {
    max-width: 560px;
    font-size: 14px;
    color: rgba(255,255,255,.88);
    line-height: 1.9;
    margin-bottom: 24px;
}

.layanan-hero-art {
    text-align: center;
    font-size: 115px;
    position: relative;
    z-index: 2;
    animation: layananFloat 4s ease-in-out infinite;
}

.layanan-hero-art small {
    display: block;
    color: rgba(255,255,255,.8);
    font-size: 12px;
    font-weight: 700;
    margin-top: 10px;
}

.layanan-button {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    background: var(--layanan-yellow);
    color: #29452f;
    padding: 13px 21px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 800;
    transition: .25s;
}

.layanan-button:hover {
    color: #29452f;
    background: #ffe18e;
    transform: translateY(-3px);
}

/* BREADCRUMB */

.layanan-breadcrumb {
    background: #f6faf7;
    padding: 14px 0;
    border-bottom: 1px solid #edf2ee;
}

.layanan-breadcrumb a,
.layanan-breadcrumb span {
    font-size: 11px;
}

.layanan-breadcrumb a {
    color: var(--layanan-green);
    font-weight: 700;
}

.layanan-breadcrumb span {
    color: var(--layanan-muted);
}

/* GENERAL */

.layanan-section {
    padding: 75px 0;
}

.layanan-soft-bg {
    background: #f7faf8;
}

.layanan-heading {
    text-align: center;
    max-width: 660px;
    margin: 0 auto 40px;
}

.layanan-heading .eyebrow {
    display: inline-block;
    background: var(--layanan-soft);
    color: var(--layanan-green);
    padding: 7px 14px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 13px;
}

.layanan-heading h2 {
    font-size: 29px;
    font-weight: 800;
    color: var(--layanan-dark);
    margin-bottom: 12px;
}

.layanan-heading p {
    font-size: 13px;
    color: var(--layanan-muted);
    line-height: 1.8;
    margin: 0;
}

/* INTRO */

.layanan-intro-art {
    min-height: 260px;
    border-radius: 20px;
    background: #eaf7ef;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 105px;
    position: relative;
    overflow: hidden;
}

.layanan-intro-art::before {
    content: "";
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: rgba(8,123,73,.08);
    position: absolute;
}

.layanan-intro-art span {
    position: relative;
    animation: layananFloat 4s ease-in-out infinite;
}

.layanan-intro-text h2 {
    color: var(--layanan-dark);
    font-size: 27px;
    font-weight: 800;
    margin: 10px 0 13px;
}

.layanan-intro-text p {
    font-size: 13px;
    color: var(--layanan-muted);
    line-height: 1.9;
}

.layanan-check {
    list-style: none;
    padding: 0;
    margin: 18px 0 0;
}

.layanan-check li {
    font-size: 12px;
    color: #52665a;
    margin-bottom: 11px;
}

.layanan-check i {
    color: var(--layanan-green);
    margin-right: 8px;
}

/* SERVICE OVERVIEW */

.layanan-card {
    display: block;
    height: 100%;
    padding: 23px;
    background: white;
    border: 1px solid #e9f0eb;
    border-radius: 15px;
    box-shadow: 0 5px 18px rgba(20,70,40,.04);
    transition: .3s;
}

.layanan-card:hover {
    transform: translateY(-7px);
    border-color: #b9dfc7;
    box-shadow: 0 14px 30px rgba(20,70,40,.10);
}

.layanan-card-icon {
    width: 58px;
    height: 58px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--layanan-soft);
    color: var(--layanan-green);
    font-size: 24px;
    margin-bottom: 17px;
    transition: .3s;
}

.layanan-card:hover .layanan-card-icon {
    background: var(--layanan-green);
    color: white;
}

.layanan-card h4 {
    font-size: 15px;
    font-weight: 800;
    color: var(--layanan-dark);
    margin-bottom: 9px;
}

.layanan-card p {
    font-size: 12px;
    line-height: 1.8;
    color: var(--layanan-muted);
    margin-bottom: 13px;
}

.layanan-card small {
    color: var(--layanan-green);
    font-size: 11px;
    font-weight: 800;
}

/* DETAIL SERVICES */

.layanan-detail {
    padding: 75px 0;
    scroll-margin-top: 90px;
}

.layanan-detail:nth-child(even) {
    background: #f7faf8;
}

.detail-illustration {
    min-height: 300px;
    border-radius: 20px;
    background: #eaf7ef;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    font-size: 105px;
}

.detail-illustration.alt {
    background: #fff5dc;
}

.detail-illustration.blue {
    background: #e9f3ff;
}

.detail-illustration span {
    position: relative;
    animation: layananFloat 4s ease-in-out infinite;
}

.detail-number {
    display: inline-block;
    background: var(--layanan-soft);
    color: var(--layanan-green);
    border-radius: 30px;
    padding: 7px 13px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .5px;
    margin-bottom: 13px;
}

.detail-content h2 {
    font-size: 27px;
    color: var(--layanan-dark);
    font-weight: 800;
    margin-bottom: 13px;
}

.detail-content p {
    color: var(--layanan-muted);
    font-size: 13px;
    line-height: 1.9;
}

.detail-list {
    list-style: none;
    padding: 0;
    margin: 20px 0;
}

.detail-list li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    color: #52665a;
    font-size: 12px;
    line-height: 1.7;
    margin-bottom: 12px;
}

.detail-list i {
    color: var(--layanan-green);
    margin-top: 3px;
}

.detail-login {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--layanan-green);
    color: white;
    padding: 12px 19px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 800;
    transition: .25s;
}

.detail-login:hover {
    background: var(--layanan-dark);
    color: white;
    transform: translateY(-2px);
}

/* EXTRA SERVICES */

.extra-service {
    background: white;
    border: 1px solid #e9f0eb;
    padding: 22px;
    height: 100%;
    border-radius: 14px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
}

.extra-service-icon {
    width: 45px;
    height: 45px;
    flex: 0 0 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--layanan-soft);
    color: var(--layanan-green);
    border-radius: 12px;
    font-size: 18px;
}

.extra-service h5 {
    font-size: 13px;
    font-weight: 800;
    color: var(--layanan-dark);
    margin-bottom: 7px;
}

.extra-service p {
    font-size: 11px;
    line-height: 1.8;
    color: var(--layanan-muted);
    margin: 0;
}

/* FLOW */

.layanan-step {
    text-align: center;
    position: relative;
    padding: 20px 15px;
}

.layanan-step-number {
    width: 53px;
    height: 53px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 15px;
    border-radius: 50%;
    background: var(--layanan-green);
    color: white;
    font-size: 18px;
    font-weight: 800;
    box-shadow: 0 6px 17px rgba(8,123,73,.2);
}

.layanan-step h5 {
    color: var(--layanan-dark);
    font-size: 13px;
    font-weight: 800;
    margin-bottom: 8px;
}

.layanan-step p {
    font-size: 11px;
    color: var(--layanan-muted);
    line-height: 1.8;
}

/* CTA */

.layanan-cta {
    background: linear-gradient(120deg, #045b36, #0b9458);
    color: white;
    text-align: center;
    border-radius: 20px;
    padding: 43px 25px;
    position: relative;
    overflow: hidden;
}

.layanan-cta h2 {
    font-size: 27px;
    font-weight: 800;
    margin-bottom: 12px;
}

.layanan-cta p {
    max-width: 600px;
    margin: 0 auto 22px;
    font-size: 13px;
    line-height: 1.8;
    color: rgba(255,255,255,.85);
}

@keyframes layananFloat {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

/* RESPONSIVE */

@media(max-width: 991px) {
    .layanan-hero-art {
        margin-top: 30px;
        font-size: 95px;
    }

    .detail-illustration {
        min-height: 250px;
        margin-bottom: 25px;
    }
}

@media(max-width: 767px) {
    .layanan-hero {
        padding: 55px 0 65px;
        text-align: center;
    }

    .layanan-hero h1 {
        font-size: 33px;
    }

    .layanan-hero p {
        margin-left: auto;
        margin-right: auto;
    }

    .layanan-hero-art {
        font-size: 80px;
    }

    .layanan-section,
    .layanan-detail {
        padding: 55px 0;
    }

    .layanan-heading h2 {
        font-size: 25px;
    }

    .layanan-intro-art {
        min-height: 220px;
        margin-bottom: 25px;
    }

    .detail-illustration {
        min-height: 220px;
        font-size: 85px;
    }

    .detail-content h2 {
        font-size: 24px;
    }

    .layanan-cta h2 {
        font-size: 23px;
    }
}
</style>


<div class="layanan-page">

    {{-- HERO --}}
    <section class="layanan-hero">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-7">
                    <div class="layanan-hero-content">

                        <div class="layanan-tag">
                            <i class="fas fa-leaf"></i>
                            LAYANAN DIGITAL KUA
                        </div>

                        <h1>
                            Layanan KUA untuk
                            <span>Kebutuhan Masyarakat.</span>
                        </h1>

                        <p>
                            Temukan berbagai layanan Konsultasi Digital KUA
                            Kecamatan Karang Baru. Mulai dari konsultasi online,
                            verifikasi identitas, hingga pengajuan janji temu
                            dengan petugas.
                        </p>

                        <a href="#daftar-layanan" class="layanan-button">
                            Jelajahi Layanan
                            <i class="fas fa-arrow-down"></i>
                        </a>

                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="layanan-hero-art">
                        👩🏻‍💼🤝👨🏻‍💼
                        <small>Siap Membantu Masyarakat</small>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- BREADCRUMB --}}
    <div class="layanan-breadcrumb">
        <div class="container">
            <a href="{{ route('home') }}">
                <i class="fas fa-home"></i> Beranda
            </a>
            <span class="mx-2">/</span>
            <span>Layanan</span>
        </div>
    </div>


    {{-- PENGENALAN --}}
    <section class="layanan-section">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-5">
                    <div class="layanan-intro-art">
                        <span>🧑🏻‍💼💚👩🏻‍💼</span>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="layanan-intro-text pl-lg-4">

                        <span class="detail-number">
                            PELAYANAN UNTUK ANDA
                        </span>

                        <h2>
                            Satu Platform, Berbagai Kemudahan Layanan
                        </h2>

                        <p>
                            Konsultasi Digital KUA Kecamatan Karang Baru
                            menyediakan sarana untuk membantu masyarakat
                            memperoleh informasi dan mengakses layanan secara
                            lebih mudah. Masyarakat dapat menggunakan layanan
                            sesuai kebutuhan melalui akun masing-masing.
                        </p>

                        <ul class="layanan-check">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Informasi layanan yang mudah ditemukan.
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Sarana konsultasi secara digital.
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Pengajuan janji temu dengan petugas.
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Pengelolaan data identitas masyarakat.
                            </li>
                        </ul>

                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- DAFTAR LAYANAN --}}
    <section class="layanan-section layanan-soft-bg" id="daftar-layanan">
        <div class="container">

            <div class="layanan-heading">
                <span class="eyebrow">Pilihan Layanan</span>
                <h2>Jelajahi Layanan Kami</h2>
                <p>
                    Pilih layanan yang sesuai dengan kebutuhan Anda.
                    Setiap layanan memiliki fungsi dan manfaat masing-masing.
                </p>
            </div>

            <div class="row">

                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="#detail-konsultasi" class="layanan-card">
                        <div class="layanan-card-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h4>Konsultasi Online</h4>
                        <p>
                            Sarana menyampaikan pertanyaan dan permasalahan
                            seputar keluarga, pernikahan, dan layanan KUA.
                        </p>
                        <small>Pelajari Selengkapnya <i class="fas fa-arrow-right"></i></small>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="#detail-verifikasi" class="layanan-card">
                        <div class="layanan-card-icon">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <h4>Verifikasi Identitas</h4>
                        <p>
                            Pengisian dan pengunggahan dokumen identitas
                            untuk membantu proses pemeriksaan data.
                        </p>
                        <small>Pelajari Selengkapnya <i class="fas fa-arrow-right"></i></small>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="#detail-janji" class="layanan-card">
                        <div class="layanan-card-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h4>Janji Temu</h4>
                        <p>
                            Pengajuan jadwal pertemuan dengan petugas
                            KUA secara digital.
                        </p>
                        <small>Pelajari Selengkapnya <i class="fas fa-arrow-right"></i></small>
                    </a>
                </div>

            </div>
        </div>
    </section>


    {{-- DETAIL 1: KONSULTASI --}}
    <section class="layanan-detail" id="detail-konsultasi">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-5">
                    <div class="detail-illustration">
                        <span>👩🏻‍💻💬👨🏻‍💼</span>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="detail-content pl-lg-4">

                        <span class="detail-number">
                            LAYANAN 01
                        </span>

                        <h2>Konsultasi Online</h2>

                        <p>
                            Konsultasi Online merupakan layanan yang membantu
                            masyarakat menyampaikan pertanyaan atau permasalahan
                            kepada petugas KUA melalui platform digital.
                            Layanan ini dapat digunakan untuk konsultasi
                            seputar persiapan pernikahan, keluarga, dan
                            informasi pelayanan KUA.
                        </p>

                        <ul class="detail-list">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Menyampaikan pertanyaan atau permasalahan secara tertulis.
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Memilih kategori konsultasi sesuai kebutuhan.
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Melihat perkembangan status konsultasi.
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Membaca balasan dari petugas melalui akun masyarakat.
                            </li>
                        </ul>

                        <a href="{{ route('login.masyarakat') }}"
                           class="detail-login">
                            <i class="fas fa-comments"></i>
                            Mulai Konsultasi
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- DETAIL 2: VERIFIKASI --}}
    <section class="layanan-detail layanan-soft-bg" id="detail-verifikasi">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-7 order-2 order-lg-1">
                    <div class="detail-content pr-lg-4">

                        <span class="detail-number">
                            LAYANAN 02
                        </span>

                        <h2>Verifikasi Identitas</h2>

                        <p>
                            Verifikasi Identitas merupakan fitur untuk membantu
                            masyarakat melengkapi data identitas melalui
                            pengunggahan dokumen. Sistem dapat membantu
                            membaca informasi pada KTP menggunakan teknologi
                            OCR, kemudian data perlu diperiksa kembali
                            sebelum digunakan.
                        </p>

                        <ul class="detail-list">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Mengunggah foto atau hasil pindai KTP.
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Membantu membaca NIK, nama, alamat, dan data lainnya.
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Memeriksa kembali hasil pembacaan data.
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Mengirimkan data untuk proses verifikasi sesuai ketentuan.
                            </li>
                        </ul>

                        <a href="{{ route('login.masyarakat') }}"
                           class="detail-login">
                            <i class="fas fa-id-card"></i>
                            Masuk untuk Verifikasi
                        </a>

                    </div>
                </div>

                <div class="col-lg-5 order-1 order-lg-2">
                    <div class="detail-illustration alt">
                        <span>🪪📱👩🏻‍💻</span>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- DETAIL 3: JANJI TEMU --}}
    <section class="layanan-detail" id="detail-janji">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-5">
                    <div class="detail-illustration blue">
                        <span>👩🏻‍💼📅🧑🏻‍💼</span>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="detail-content pl-lg-4">

                        <span class="detail-number">
                            LAYANAN 03
                        </span>

                        <h2>Janji Temu Petugas</h2>

                        <p>
                            Fitur Janji Temu membantu masyarakat mengajukan
                            permohonan pertemuan dengan petugas KUA.
                            Masyarakat dapat mengisi keperluan kunjungan
                            dan mengajukan jadwal yang diinginkan.
                            Jadwal akan menunggu pemeriksaan serta
                            konfirmasi dari petugas.
                        </p>

                        <ul class="detail-list">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Mengisi tujuan atau keperluan kunjungan.
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Memilih tanggal dan waktu yang tersedia.
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Memantau status pengajuan janji temu.
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Melihat informasi konfirmasi jadwal dari petugas.
                            </li>
                        </ul>

                        <a href="{{ route('login.masyarakat') }}"
                           class="detail-login">
                            <i class="fas fa-calendar-plus"></i>
                            Ajukan Janji Temu
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- LAYANAN PENDUKUNG --}}
    <section class="layanan-section layanan-soft-bg">
        <div class="container">

            <div class="layanan-heading">
                <span class="eyebrow">Fitur Pendukung</span>
                <h2>Fitur Lain yang Bisa Anda Gunakan</h2>
                <p>
                    Selain layanan utama, tersedia fitur pendukung
                    untuk membantu masyarakat memperoleh informasi.
                </p>
            </div>

            <div class="row">

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="extra-service">
                        <div class="extra-service-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div>
                            <h5>Informasi dan Artikel</h5>
                            <p>
                                Membaca informasi, panduan, dan artikel
                                yang diterbitkan melalui website KUA.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="extra-service">
                        <div class="extra-service-icon">
                            <i class="fas fa-robot"></i>
                        </div>
                        <div>
                            <h5>Chatbot Bantuan</h5>
                            <p>
                                Mendapatkan informasi awal melalui
                                bantuan chatbot digital.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="extra-service">
                        <div class="extra-service-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div>
                            <h5>Notifikasi</h5>
                            <p>
                                Memperoleh pemberitahuan terkait
                                perkembangan layanan dan konsultasi.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="extra-service">
                        <div class="extra-service-icon">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <div>
                            <h5>Pertanyaan Umum</h5>
                            <p>
                                Menemukan jawaban dari pertanyaan
                                yang sering diajukan masyarakat.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="extra-service">
                        <div class="extra-service-icon">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <div>
                            <h5>Profil Masyarakat</h5>
                            <p>
                                Melihat dan memperbarui informasi
                                profil melalui akun masyarakat.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="extra-service">
                        <div class="extra-service-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div>
                            <h5>Riwayat Konsultasi</h5>
                            <p>
                                Melihat daftar konsultasi yang pernah
                                diajukan melalui platform.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- CARA MENGGUNAKAN --}}
    <section class="layanan-section">
        <div class="container">

            <div class="layanan-heading">
                <span class="eyebrow">Panduan Penggunaan</span>
                <h2>Bagaimana Cara Menggunakan Layanan?</h2>
                <p>
                    Ikuti langkah sederhana berikut untuk mulai
                    mengakses layanan digital KUA.
                </p>
            </div>

            <div class="row">

                <div class="col-lg-3 col-md-6">
                    <div class="layanan-step">
                        <div class="layanan-step-number">1</div>
                        <h5>Buat Akun</h5>
                        <p>
                            Daftarkan akun masyarakat menggunakan
                            data yang diperlukan.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="layanan-step">
                        <div class="layanan-step-number">2</div>
                        <h5>Masuk ke Sistem</h5>
                        <p>
                            Login menggunakan akun yang telah
                            didaftarkan.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="layanan-step">
                        <div class="layanan-step-number">3</div>
                        <h5>Pilih Layanan</h5>
                        <p>
                            Tentukan layanan yang sesuai
                            dengan kebutuhan Anda.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="layanan-step">
                        <div class="layanan-step-number">4</div>
                        <h5>Pantau Proses</h5>
                        <p>
                            Periksa status layanan dan informasi
                            balasan melalui akun Anda.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>


    {{-- CTA --}}
    <section class="layanan-section layanan-soft-bg">
        <div class="container">
            <div class="layanan-cta">

                <div style="font-size:55px;margin-bottom:13px;">
                    💚
                </div>

                <h2>Butuh Bantuan dari KUA?</h2>

                <p>
                    Mari gunakan Konsultasi Digital KUA Kecamatan
                    Karang Baru untuk memperoleh informasi dan
                    mengakses layanan yang Anda perlukan.
                </p>

                <a href="{{ route('login.masyarakat') }}"
                   class="layanan-button">
                    Masuk ke Akun Masyarakat
                    <i class="fas fa-arrow-right"></i>
                </a>

            </div>
        </div>
    </section>

</div>

@endsection
