<style>
    /* =====================================================
       NAVBAR LANDING PAGE - KUA KONSULTASI
       ADMINLTE 3 / BOOTSTRAP 4
    ===================================================== */

    .navbar-kua {
        position: sticky;
        top: 0;
        z-index: 1030;
        width: 100%;
        min-height: 82px;
        padding: 10px 0;
        background: #ffffff;
        border-bottom: 1px solid #e7eee9;
        box-shadow: 0 3px 18px rgba(0, 0, 0, .055);
        transition: all .25s ease;
    }

    .navbar-kua .container {
        max-width: 1240px;
    }

    /* BRAND */
    .navbar-kua .brand-kua {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 0;
        margin: 0;
        color: #075d38 !important;
        white-space: nowrap;
    }

    .navbar-kua .brand-kua img {
        width: 49px;
        height: 49px;
        object-fit: contain;
    }

    .navbar-kua .brand-text strong {
        display: block;
        font-size: 15px;
        font-weight: 800;
        line-height: 1.3;
        letter-spacing: .1px;
    }

    .navbar-kua .brand-text small {
        display: block;
        margin-top: 3px;
        color: #78877e;
        font-size: 10px;
        font-weight: 500;
        letter-spacing: .35px;
    }

    /* MENU */
    .navbar-kua .navbar-nav {
        align-items: center;
    }

    .navbar-kua .nav-item {
        margin: 0 2px;
    }

    .navbar-kua .nav-link {
        position: relative;
        padding: 12px 13px !important;
        color: #43564a !important;
        font-size: 13.5px;
        font-weight: 600;
        transition: all .2s ease;
    }

    .navbar-kua .nav-link i {
        margin-right: 5px;
        font-size: 12px;
    }

    .navbar-kua .nav-link:hover,
    .navbar-kua .nav-link.active {
        color: #087743 !important;
    }

    .navbar-kua .nav-link.active::after {
        position: absolute;
        right: 13px;
        bottom: 5px;
        left: 13px;
        height: 2px;
        background: #087743;
        border-radius: 5px;
        content: "";
    }

    /* DROPDOWN */
    .navbar-kua .dropdown-menu {
        min-width: 220px;
        margin-top: 9px;
        padding: 8px;
        border: 1px solid #edf1ed;
        border-radius: 11px;
        box-shadow: 0 10px 28px rgba(0, 0, 0, .10);
    }

    .navbar-kua .dropdown-item {
        padding: 11px 12px;
        border-radius: 7px;
        color: #46564c;
        font-size: 13px;
        font-weight: 500;
        transition: all .2s ease;
    }

    .navbar-kua .dropdown-item i {
        width: 20px;
        color: #0b8655;
        text-align: center;
    }

    .navbar-kua .dropdown-item:hover {
        background: #edf8f1;
        color: #087743;
    }

    /* LOGIN BUTTON */
    .navbar-kua .btn-login-kua {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin-left: 9px;
        padding: 11px 19px !important;
        border: 1px solid #087743;
        border-radius: 8px;
        background: #087743;
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 700;
        transition: all .25s ease;
    }

    .navbar-kua .btn-login-kua:hover {
        border-color: #055d35;
        background: #055d35;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(8, 119, 67, .2);
    }

    .navbar-kua .btn-login-kua::after {
        margin-left: 3px;
    }

    /* TOGGLER */
    .navbar-kua .navbar-toggler {
        padding: 8px 11px;
        border: 1px solid #dce9df;
        border-radius: 8px;
        background: #f7faf7;
        outline: none;
        box-shadow: none;
    }

    .navbar-kua .navbar-toggler:hover {
        background: #edf8f1;
    }

    .navbar-kua .navbar-toggler-icon {
        width: 21px;
        height: 21px;
    }

    /* MOBILE */
    @media (max-width: 991.98px) {
        .navbar-kua {
            min-height: 72px;
            padding: 9px 0;
        }

        .navbar-kua .navbar-collapse {
            margin-top: 12px;
            padding: 10px 0 5px;
            border-top: 1px solid #edf1ed;
        }

        .navbar-kua .navbar-nav {
            align-items: stretch;
        }

        .navbar-kua .nav-item {
            margin: 2px 0;
        }

        .navbar-kua .nav-link {
            padding: 11px 12px !important;
            border-radius: 7px;
        }

        .navbar-kua .nav-link:hover,
        .navbar-kua .nav-link.active {
            background: #f0f8f2;
        }

        .navbar-kua .nav-link.active::after {
            display: none;
        }

        .navbar-kua .dropdown-menu {
            margin: 3px 0 7px 12px;
            border: none;
            background: #f7faf7;
            box-shadow: none;
        }

        .navbar-kua .btn-login-kua {
            justify-content: flex-start;
            width: fit-content;
            margin: 8px 0 3px;
            padding: 11px 17px !important;
        }
    }

    @media (max-width: 420px) {
        .navbar-kua .brand-kua img {
            width: 42px;
            height: 42px;
        }

        .navbar-kua .brand-text strong {
            font-size: 13px;
        }

        .navbar-kua .brand-text small {
            font-size: 9px;
        }
    }
</style>

<nav class="main-header navbar navbar-expand-lg navbar-white navbar-light navbar-kua">

    <div class="container">

        <!-- BRAND KUA -->
        <a href="{{ route('home') }}" class="navbar-brand brand-kua">

            <img
                src="{{ asset('images/logo/logo-kua.png') }}"
                alt="Logo KUA Kecamatan Karang Baru"
            >

            <span class="brand-text">
                <strong>Konsultasi Digital</strong>
                <small>KUA Kecamatan Karang Baru</small>
            </span>

        </a>

        <!-- TOGGLER MOBILE -->
        <button
            class="navbar-toggler"
            type="button"
            data-toggle="collapse"
            data-target="#navbarMenuKua"
            aria-controls="navbarMenuKua"
            aria-expanded="false"
            aria-label="Buka navigasi"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- NAVIGATION -->
        <div class="collapse navbar-collapse" id="navbarMenuKua">

            <ul class="navbar-nav ml-auto">

                <!-- BERANDA -->
                <li class="nav-item">
                    <a
                        href="{{ route('home') }}"
                        class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                    >
                        <i class="fas fa-home"></i>
                        Beranda
                    </a>
                </li>

                <!-- PROFIL -->
                <li class="nav-item dropdown">

                    <a
                        href="#"
                        class="nav-link dropdown-toggle {{ request()->routeIs('tentang') ? 'active' : '' }}"
                        data-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >
                        <i class="fas fa-building"></i>
                        Profil
                    </a>

                    <div class="dropdown-menu">

                        <a href="{{ route('tentang') }}" class="dropdown-item">
                            <i class="fas fa-landmark"></i>
                            Tentang KUA
                        </a>

                        <a href="{{ route('tentang') }}#visi-misi" class="dropdown-item">
                            <i class="fas fa-bullseye"></i>
                            Visi dan Misi
                        </a>

                    </div>
                </li>

                <!-- LAYANAN -->
                <li class="nav-item dropdown">

                    <a
                        href="{{ route('layanan') }}"
                        class="nav-link dropdown-toggle {{ request()->routeIs('layanan') ? 'active' : '' }}"
                        data-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >
                        <i class="fas fa-handshake"></i>
                        Layanan
                    </a>

                    <div class="dropdown-menu">

                        <a href="{{ route('layanan') }}#detail-konsultasi" class="dropdown-item">
                            <i class="fas fa-comments"></i>
                            Konsultasi Digital
                        </a>

                        <a href="{{ route('layanan') }}#detail-verifikasi" class="dropdown-item">
                            <i class="fas fa-id-card"></i>
                            Verifikasi Identitas
                        </a>

                        <a href="{{ route('layanan') }}#detail-janji" class="dropdown-item">
                            <i class="fas fa-calendar-check"></i>
                            Janji Temu
                        </a>

                    </div>
                </li>

                <!-- INFORMASI -->
                <li class="nav-item">
                    <a
                        href="{{ route('informasi') }}"
                        class="nav-link {{ request()->routeIs('informasi', 'informasi.detail') ? 'active' : '' }}"
                    >
                        <i class="fas fa-newspaper"></i>
                        Informasi
                    </a>
                </li>

                <!-- KONTAK -->
                <li class="nav-item">
                    <a
                        href="{{ route('kontak') }}"
                        class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}"
                    >
                        <i class="fas fa-phone-alt"></i>
                        Kontak
                    </a>
                </li>

                <!-- LOGIN -->
                <li class="nav-item dropdown">

                    <a
                        href="#"
                        class="nav-link dropdown-toggle btn-login-kua"
                        data-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >
                        <i class="fas fa-sign-in-alt"></i>
                        Login
                    </a>

                    <div class="dropdown-menu dropdown-menu-right">

                        <a href="{{ route('login.user') }}" class="dropdown-item">
                            <i class="fas fa-user-shield"></i>
                            Login Admin/Petugas
                        </a>

                        <a href="{{ route('login.masyarakat') }}" class="dropdown-item">
                            <i class="fas fa-users"></i>
                            Login Masyarakat
                        </a>

                    </div>
                </li>

            </ul>
        </div>
    </div>
</nav>
