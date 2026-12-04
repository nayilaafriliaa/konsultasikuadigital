
@extends('layouts.apptamu')

@section('title', 'Profil KUA Kecamatan Karang Baru')

@section('content')

<style>
    .profil-page {
        font-family: 'Source Sans Pro', 'Segoe UI', sans-serif;
        color: #344b3d;
        background: #fff;
        overflow: hidden;
    }

    .profil-page * {
        box-sizing: border-box;
    }

    .profil-container {
        max-width: 1140px;
        margin: auto;
    }

    /* HERO */
    .profil-hero {
        position: relative;
        padding: 85px 0 90px;
        background: #f1f8f3;
        overflow: hidden;
    }

    .profil-hero::before {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        border: 1px solid rgba(8, 123, 73, .10);
        border-radius: 50%;
        right: -120px;
        top: -190px;
    }

    .profil-hero::after {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border: 1px solid rgba(8, 123, 73, .10);
        border-radius: 50%;
        right: 30px;
        bottom: -190px;
    }

    .profil-eyebrow {
        display: inline-block;
        color: #087b49;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        margin-bottom: 18px;
    }

    .profil-hero h1 {
        color: #164b31;
        font-size: 43px;
        font-weight: 800;
        line-height: 1.25;
        margin-bottom: 18px;
    }

    .profil-hero h1 span {
        color: #0b9256;
    }

    .profil-hero p {
        max-width: 570px;
        color: #6d8173;
        font-size: 16px;
        line-height: 1.9;
        margin-bottom: 25px;
    }

    .profil-hero-image {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 450px;
        height: 300px;
        margin-left: auto;
        border-radius: 18px;
        overflow: hidden;
        background: #dceee1;
    }

    .profil-hero-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profil-hero-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        color: #087b49;
        background: linear-gradient(135deg, #e3f2e7, #f4faf5);
    }

    .profil-hero-placeholder i {
        font-size: 75px;
        margin-bottom: 12px;
    }

    .profil-hero-placeholder span {
        font-size: 13px;
        font-weight: 700;
    }

    .profil-button {
        display: inline-block;
        background: #087b49;
        color: white !important;
        padding: 12px 22px;
        border-radius: 5px;
        text-decoration: none !important;
        font-size: 13px;
        font-weight: 700;
        transition: .3s;
    }

    .profil-button:hover {
        background: #045b36;
        transform: translateY(-2px);
    }

    /* SECTION UMUM */
    .profil-section {
        padding: 75px 0;
    }

    .profil-section-soft {
        background: #f8fbf8;
    }

    .profil-section-label {
        color: #07804a;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        margin-bottom: 12px;
        display: block;
    }

    .profil-section-title {
        color: #194b32;
        font-size: 30px;
        font-weight: 800;
        line-height: 1.35;
        margin-bottom: 17px;
    }

    .profil-description {
        color: #718278;
        font-size: 15px;
        line-height: 1.95;
    }

    .profil-image {
        width: 100%;
        height: 330px;
        object-fit: cover;
        border-radius: 12px;
    }

    .profil-image-placeholder {
        width: 100%;
        height: 330px;
        background: #edf6ef;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 12px;
        color: #0b9256;
        font-size: 75px;
    }

    /* PEMBATAS */
    .profil-line {
        width: 55px;
        height: 3px;
        background: #0b9256;
        margin: 18px 0 22px;
    }

    /* VISI */
    .visi-area {
        padding: 75px 0;
        background: #fff;
    }

    .visi-content {
        max-width: 900px;
        margin: auto;
        text-align: center;
    }

    .visi-icon {
        color: #0b9256;
        font-size: 35px;
        margin-bottom: 20px;
    }

    .visi-text {
        color: #315c42;
        font-size: 22px;
        line-height: 1.8;
        font-weight: 600;
        margin: 0;
    }

    .visi-line {
        width: 70px;
        height: 3px;
        background: #0b9256;
        margin: 28px auto 0;
    }

    /* MISI */
    .misi-list {
        max-width: 900px;
        margin: 35px auto 0;
    }

    .misi-item {
        display: flex;
        align-items: flex-start;
        padding: 20px 0;
        border-bottom: 1px solid #e9f0eb;
    }

    .misi-item:first-child {
        border-top: 1px solid #e9f0eb;
    }

    .misi-number {
        flex: 0 0 48px;
        color: #0b9256;
        font-size: 19px;
        font-weight: 800;
    }

    .misi-item p {
        color: #63776a;
        font-size: 15px;
        line-height: 1.8;
        margin: 0;
    }

    /* TUGAS FUNGSI */
    .fungsi-item {
        display: flex;
        align-items: flex-start;
        padding: 19px 0;
        border-bottom: 1px solid #e8efe9;
    }

    .fungsi-item:first-child {
        border-top: 1px solid #e8efe9;
    }

    .fungsi-icon {
        color: #0b9256;
        font-size: 21px;
        width: 45px;
        flex: 0 0 45px;
        padding-top: 3px;
    }

    .fungsi-item h5 {
        color: #31543e;
        font-weight: 800;
        font-size: 16px;
        margin-bottom: 6px;
    }

    .fungsi-item p {
        color: #7a8980;
        font-size: 13px;
        line-height: 1.8;
        margin: 0;
    }

    /* NILAI */
    .nilai-section {
        padding: 70px 0;
        background: #f1f8f3;
    }

    .nilai-item {
        padding: 12px 0;
    }

    .nilai-item i {
        color: #0b9256;
        font-size: 25px;
        margin-bottom: 14px;
    }

    .nilai-item h5 {
        font-size: 16px;
        color: #28513a;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .nilai-item p {
        color: #7b8980;
        font-size: 13px;
        line-height: 1.8;
    }

    /* CTA */
    .profil-cta {
        padding: 55px 0;
        background: #075b37;
        color: white;
        text-align: center;
    }

    .profil-cta h3 {
        font-size: 26px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .profil-cta p {
        color: rgba(255,255,255,.85);
        font-size: 14px;
        margin-bottom: 22px;
    }

    .profil-cta a {
        display: inline-block;
        background: white;
        color: #087b49 !important;
        padding: 12px 22px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none !important;
    }

    .profil-cta a:hover {
        background: #e9f7ed;
    }

    @media(max-width:767px) {
        .profil-hero {
            padding: 55px 0;
        }

        .profil-hero h1 {
            font-size: 32px;
        }

        .profil-hero p {
            font-size: 14px;
        }

        .profil-hero-image {
            height: 230px;
            margin-top: 30px;
        }

        .profil-section,
        .visi-area {
            padding: 55px 0;
        }

        .profil-section-title {
            font-size: 25px;
        }

        .profil-image,
        .profil-image-placeholder {
            height: 240px;
            margin-top: 25px;
        }

        .visi-text {
            font-size: 18px;
        }

        .nilai-section {
            padding: 50px 0;
        }
    }
</style>

<div class="profil-page">

    {{-- HERO PROFIL --}}
    <section class="profil-hero">
        <div class="container profil-container">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <span class="profil-eyebrow">
                        PROFIL KANTOR URUSAN AGAMA
                    </span>

                    <h1>
                        Mengenal Lebih Dekat
                        <span>KUA Karang Baru</span>
                    </h1>

                    <p>
                        Kantor Urusan Agama Kecamatan Karang Baru merupakan
                        bagian dari Kementerian Agama yang memberikan pelayanan
                        keagamaan kepada masyarakat dengan mengutamakan
                        profesionalitas, tanggung jawab, dan pelayanan yang baik.
                    </p>

                    <a href="#tentang-kua" class="profil-button">
                        Tentang KUA
                        <i class="fas fa-arrow-down ml-2"></i>
                    </a>
                </div>

                <div class="col-lg-6">
                    <div class="profil-hero-image">
                        <img
                            src="{{ asset('images/kua-karang-baru.jpg') }}"
                            alt="Kantor KUA Kecamatan Karang Baru"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >

                        <div class="profil-hero-placeholder" style="display:none">
                            <i class="fas fa-landmark"></i>
                            <span>Foto Kantor KUA Karang Baru</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- TENTANG KUA --}}
    <section class="profil-section" id="tentang-kua">
        <div class="container profil-container">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <span class="profil-section-label">TENTANG KAMI</span>

                    <h2 class="profil-section-title">
                        Kantor Urusan Agama Kecamatan Karang Baru
                    </h2>

                    <div class="profil-line"></div>

                    <p class="profil-description">
                        Kantor Urusan Agama (KUA) Kecamatan Karang Baru
                        merupakan unit pelaksana teknis Kementerian Agama
                        yang berada di tingkat kecamatan dan bertugas
                        memberikan pelayanan serta bimbingan keagamaan
                        kepada masyarakat.
                    </p>

                    <p class="profil-description">
                        Dalam menjalankan tugasnya, KUA berperan dalam
                        pelayanan pencatatan pernikahan, bimbingan keluarga
                        sakinah, pelayanan konsultasi keagamaan, serta
                        berbagai kegiatan pembinaan kehidupan beragama
                        di lingkungan masyarakat.
                    </p>

                    <p class="profil-description">
                        Melalui pengembangan Konsultasi Digital KUA,
                        masyarakat diharapkan dapat memperoleh informasi
                        dan mengakses layanan dengan lebih mudah,
                        praktis, dan terarah.
                    </p>
                </div>

                <div class="col-lg-6">
                    <div class="profil-image-placeholder">
                        <i class="fas fa-users"></i>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- VISI --}}
    <section class="visi-area profil-section-soft" id="visi">
        <div class="container profil-container">
            <div class="visi-content">

                <span class="profil-section-label">ARAH DAN TUJUAN</span>

                <h2 class="profil-section-title">Visi</h2>

                <div class="visi-icon">
                    <i class="fas fa-eye"></i>
                </div>

                <p class="visi-text">
                    "Terwujudnya pelayanan keagamaan yang profesional,
                    transparan, mudah diakses, dan berorientasi pada
                    kebutuhan masyarakat."
                </p>

                <div class="visi-line"></div>

            </div>
        </div>
    </section>

    {{-- MISI --}}
    <section class="profil-section" id="misi">
        <div class="container profil-container">

            <div class="text-center">
                <span class="profil-section-label">LANGKAH PELAYANAN</span>
                <h2 class="profil-section-title">Misi</h2>
                <p class="profil-description">
                    Upaya yang dilakukan untuk mewujudkan pelayanan
                    keagamaan yang berkualitas.
                </p>
            </div>

            <div class="misi-list">

                <div class="misi-item">
                    <div class="misi-number">01.</div>
                    <p>
                        Memberikan pelayanan keagamaan kepada masyarakat
                        secara profesional, ramah, dan bertanggung jawab.
                    </p>
                </div>

                <div class="misi-item">
                    <div class="misi-number">02.</div>
                    <p>
                        Meningkatkan kualitas bimbingan perkawinan,
                        keluarga sakinah, dan pembinaan kehidupan beragama.
                    </p>
                </div>

                <div class="misi-item">
                    <div class="misi-number">03.</div>
                    <p>
                        Menyediakan informasi dan konsultasi keagamaan
                        yang mudah dipahami serta mudah diakses masyarakat.
                    </p>
                </div>

                <div class="misi-item">
                    <div class="misi-number">04.</div>
                    <p>
                        Memanfaatkan teknologi informasi untuk mendukung
                        pelayanan yang lebih efektif, transparan, dan efisien.
                    </p>
                </div>

                <div class="misi-item">
                    <div class="misi-number">05.</div>
                    <p>
                        Membangun hubungan dan kerja sama yang baik
                        dengan masyarakat serta pihak terkait dalam
                        meningkatkan pelayanan keagamaan.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- TUGAS DAN FUNGSI --}}
    <section class="profil-section profil-section-soft">
        <div class="container profil-container">
            <div class="row">

                <div class="col-lg-5 mb-4">
                    <span class="profil-section-label">PERAN KUA</span>

                    <h2 class="profil-section-title">
                        Tugas dan Fungsi Pelayanan
                    </h2>

                    <div class="profil-line"></div>

                    <p class="profil-description">
                        KUA menjalankan berbagai tugas pelayanan
                        dan pembinaan kehidupan beragama di wilayah
                        kecamatan sesuai dengan ketentuan yang berlaku.
                    </p>
                </div>

                <div class="col-lg-7">

                    <div class="fungsi-item">
                        <div class="fungsi-icon">
                            <i class="fas fa-ring"></i>
                        </div>
                        <div>
                            <h5>Pelayanan Pernikahan</h5>
                            <p>
                                Memberikan pelayanan pencatatan nikah
                                dan rujuk sesuai ketentuan yang berlaku.
                            </p>
                        </div>
                    </div>

                    <div class="fungsi-item">
                        <div class="fungsi-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div>
                            <h5>Bimbingan Keluarga Sakinah</h5>
                            <p>
                                Memberikan bimbingan dan pembinaan
                                untuk membangun kehidupan keluarga
                                yang harmonis dan sejahtera.
                            </p>
                        </div>
                    </div>

                    <div class="fungsi-item">
                        <div class="fungsi-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div>
                            <h5>Bimbingan Keagamaan</h5>
                            <p>
                                Mendukung pembinaan dan penyuluhan
                                kehidupan beragama kepada masyarakat.
                            </p>
                        </div>
                    </div>

                    <div class="fungsi-item">
                        <div class="fungsi-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <div>
                            <h5>Pelayanan Konsultasi</h5>
                            <p>
                                Memberikan informasi dan arahan
                                terkait permasalahan keluarga serta
                                persoalan keagamaan sesuai kewenangan.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- NILAI PELAYANAN --}}
    <section class="nilai-section">
        <div class="container profil-container">

            <div class="text-center mb-5">
                <span class="profil-section-label">KOMITMEN KAMI</span>
                <h2 class="profil-section-title">Nilai Pelayanan</h2>
                <p class="profil-description">
                    Prinsip yang menjadi dasar dalam memberikan
                    pelayanan kepada masyarakat.
                </p>
            </div>

            <div class="row text-center">

                <div class="col-md-4 col-6 mb-4">
                    <div class="nilai-item">
                        <i class="fas fa-user-shield"></i>
                        <h5>Profesional</h5>
                        <p>Memberikan pelayanan sesuai tugas dan tanggung jawab.</p>
                    </div>
                </div>

                <div class="col-md-4 col-6 mb-4">
                    <div class="nilai-item">
                        <i class="fas fa-handshake"></i>
                        <h5>Ramah</h5>
                        <p>Melayani masyarakat dengan sikap santun dan terbuka.</p>
                    </div>
                </div>

                <div class="col-md-4 col-6 mb-4">
                    <div class="nilai-item">
                        <i class="fas fa-balance-scale"></i>
                        <h5>Transparan</h5>
                        <p>Mengutamakan kejelasan informasi dan pelayanan.</p>
                    </div>
                </div>

                <div class="col-md-4 col-6 mb-4">
                    <div class="nilai-item">
                        <i class="fas fa-clock"></i>
                        <h5>Efisien</h5>
                        <p>Mengupayakan pelayanan yang mudah dan tepat waktu.</p>
                    </div>
                </div>

                <div class="col-md-4 col-6 mb-4">
                    <div class="nilai-item">
                        <i class="fas fa-heart"></i>
                        <h5>Peduli</h5>
                        <p>Memahami kebutuhan dan kondisi masyarakat.</p>
                    </div>
                </div>

                <div class="col-md-4 col-6 mb-4">
                    <div class="nilai-item">
                        <i class="fas fa-laptop"></i>
                        <h5>Inovatif</h5>
                        <p>Memanfaatkan teknologi untuk mendukung pelayanan.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

@endsection
