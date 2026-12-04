<style>
    .sidebar-kua {
        background: #075234 !important;
    }

    .sidebar-kua .brand-link {
        border-bottom: 1px solid rgba(255,255,255,.12);
        padding: 17px 14px;
    }

    .sidebar-kua .brand-image {
        width: 35px;
        height: 35px;
        object-fit: contain;
        background: white;
        border-radius: 50%;
        padding: 3px;
        margin-left: 5px;
        margin-right: 10px;
        opacity: 1;
    }

    .sidebar-kua .brand-text {
        color: #fff;
        font-weight: 700 !important;
        font-size: 14px;
    }

    .sidebar-kua .nav-header {
        color: #a9d7bb;
        font-size: 11px;
        font-weight: 700;
        padding: 16px 15px 7px;
    }

    .sidebar-kua .nav-sidebar .nav-link {
        color: #dceee3;
        border-radius: 7px;
        margin: 3px 8px;
        padding: 11px 12px;
        font-size: 14px;
    }

    .sidebar-kua .nav-sidebar .nav-link:hover {
        background: rgba(255,255,255,.12);
        color: white;
    }

    .sidebar-kua .nav-sidebar .nav-link.active {
        background: #ffffff;
        color: #075d38;
        box-shadow: 0 3px 8px rgba(0,0,0,.12);
    }

    .sidebar-kua .nav-sidebar .nav-icon {
        font-size: 15px;
    }

    .sidebar-kua .nav-treeview {
        padding-left: 10px;
    }

    .sidebar-kua .nav-treeview .nav-link {
        font-size: 13px;
    }
</style>

<aside class="main-sidebar sidebar-dark-success elevation-4 sidebar-kua">

    <!-- BRAND -->
    <a href="{{ route('home') }}" class="brand-link">

        <img src="{{ asset('images/logo-kua.png') }}"
             alt="Logo KUA"
             class="brand-image">

        <span class="brand-text">
            KUA Karang Baru
        </span>

    </a>

    <div class="sidebar">

        <!-- IDENTITAS -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">

            <div class="image">
                <i class="fas fa-users text-white fa-2x"></i>
            </div>

            <div class="info">
                <span class="d-block text-white font-weight-bold">
                    Layanan Masyarakat
                </span>
                <small class="text-light">
                    Konsultasi Digital
                </small>
            </div>

        </div>

        <!-- MENU -->
        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                <li class="nav-header">MENU UTAMA</li>

                <li class="nav-item">
                    <a href="{{ route('home') }}"
                       class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Beranda</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('tentang') }}"
                       class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-building"></i>
                        <p>Profil KUA</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('layanan') }}"
                       class="nav-link {{ request()->routeIs('layanan') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-handshake"></i>
                        <p>Layanan Konsultasi</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('informasi') }}"
                       class="nav-link {{ request()->routeIs('informasi') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-newspaper"></i>
                        <p>Informasi</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kontak') }}"
                       class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-phone-alt"></i>
                        <p>Kontak</p>
                    </a>
                </li>

                <li class="nav-header">AKSES MASYARAKAT</li>

                <li class="nav-item">
                    <a href="{{ route('login.masyarakat') }}"
                       class="nav-link">
                        <i class="nav-icon fas fa-sign-in-alt"></i>
                        <p>Masuk Akun</p>
                    </a>
                </li>

                @if(Route::has('register.masyarakat'))
                    <li class="nav-item">
                        <a href="{{ route('register.masyarakat') }}"
                           class="nav-link">
                            <i class="nav-icon fas fa-user-plus"></i>
                            <p>Daftar Akun</p>
                        </a>
                    </li>
                @endif

            </ul>

        </nav>

    </div>

</aside>