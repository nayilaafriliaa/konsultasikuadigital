<style>
    .footer-kua {
        background: linear-gradient(135deg, #06452d, #032f20);
        color: #dcebe1;
        padding: 55px 0 0;
        margin-top: 0;
    }

    .footer-kua .container {
        max-width: 1200px;
    }

    .footer-brand {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 18px;
    }

    .footer-brand img {
        width: 57px;
        height: 57px;
        object-fit: contain;
        background: white;
        border-radius: 50%;
        padding: 5px;
    }

    .footer-brand h5 {
        color: white;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .footer-brand small {
        color: #c1d8ca;
    }

    .footer-heading {
        color: #fff;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 10px;
    }

    .footer-heading::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 38px;
        height: 3px;
        border-radius: 5px;
        background: #d7ae4c;
    }

    .footer-kua p {
        color: #c4d8cb;
        font-size: 14px;
        line-height: 1.9;
    }

    .footer-kua a {
        color: #c4d8cb;
        display: block;
        font-size: 14px;
        margin-bottom: 11px;
        transition: .25s;
    }

    .footer-kua a:hover {
        color: #e7c66d;
        padding-left: 4px;
    }

    .footer-contact i {
        color: #e7c66d;
        width: 22px;
    }

    .footer-social {
        display: flex;
        gap: 10px;
        margin-top: 18px;
    }

    .footer-social a {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255,255,255,.12);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
    }

    .footer-social a:hover {
        background: #d7ae4c;
        color: #073d29;
    }

    .footer-bottom-kua {
        margin-top: 38px;
        padding: 20px 0;
        text-align: center;
        border-top: 1px solid rgba(255,255,255,.13);
        color: #b8cfc0;
        font-size: 13px;
    }

    @media (max-width: 767px) {
        .footer-kua {
            padding-top: 38px;
        }

        .footer-column {
            margin-bottom: 28px;
        }
    }
</style>

<footer class="footer-kua">

    <div class="container">

        <div class="row">

            <!-- IDENTITAS -->
            <div class="col-lg-5 col-md-6 footer-column">

                <div class="footer-brand">

                    <img src="{{ asset('images/logo/logo-kua.png') }}"
                         alt="Logo KUA">

                    <div>
                        <h5>Konsultasi Digital KUA</h5>
                        <small>Kecamatan Karang Baru</small>
                    </div>

                </div>

                <p>
                    Platform pelayanan digital KUA Kecamatan Karang Baru
                    yang membantu masyarakat memperoleh informasi,
                    melakukan konsultasi, dan mengakses pelayanan
                    secara lebih mudah dan praktis.
                </p>

            </div>

            <!-- NAVIGASI -->
            <div class="col-lg-3 col-md-6 footer-column">

                <h5 class="footer-heading">Tautan Cepat</h5>

                <a href="{{ route('home') }}">
                    <i class="fas fa-angle-right mr-2"></i> Beranda
                </a>

                <a href="{{ route('tentang') }}">
                    <i class="fas fa-angle-right mr-2"></i> Profil KUA
                </a>

                <a href="{{ route('layanan') }}">
                    <i class="fas fa-angle-right mr-2"></i> Layanan
                </a>

                <a href="{{ route('informasi') }}">
                    <i class="fas fa-angle-right mr-2"></i> Informasi
                </a>

                <a href="{{ route('kontak') }}">
                    <i class="fas fa-angle-right mr-2"></i> Kontak
                </a>

            </div>

            <!-- INFORMASI -->
            <div class="col-lg-4 col-md-12 footer-column">

                <h5 class="footer-heading">Informasi Pelayanan</h5>

                <div class="footer-contact">

                    <p>
                        <i class="fas fa-map-marker-alt"></i>
                        Kecamatan Karang Baru, Kabupaten Aceh Tamiang
                    </p>

                    <p>
                        <i class="far fa-clock"></i>
                        Senin – Jumat
                    </p>

                    <p>
                        <i class="fas fa-globe"></i>
                        Konsultasi Digital KUA
                    </p>

                </div>

                <div class="footer-social">
                    <a href="#" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>

                    <a href="#" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>

                    <a href="#" aria-label="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>

            </div>

        </div>

        <div class="footer-bottom-kua">
            &copy; {{ date('Y') }}
            Konsultasi Digital KUA Kecamatan Karang Baru.
            Seluruh Hak Cipta Dilindungi.
        </div>

    </div>

</footer>
