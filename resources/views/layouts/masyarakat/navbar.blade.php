<nav class="main-header navbar navbar-expand navbar-white navbar-light custom-navbar">

    {{-- BAGIAN KIRI --}}
    <ul class="navbar-nav align-items-center">
        <li class="nav-item">
           <a class="nav-link sidebar-toggle" href="javascript:void(0)" role="button"
   id="toggleSidebar">
    <i class="fas fa-bars"></i>
</a>
        </li>

        <li class="nav-item d-none d-sm-inline-block">
            <span class="navbar-page-title">
                KUA Konsultasi
            </span>
        </li>
    </ul>

    {{-- BAGIAN KANAN --}}
    <ul class="navbar-nav ml-auto align-items-center">

        {{-- TANGGAL --}}
        <li class="nav-item d-none d-md-flex align-items-center mr-3">
            <div class="navbar-date">
                <i class="far fa-calendar-alt"></i>
                <span>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
            </div>
        </li>

        {{-- NOTIFIKASI --}}
        <li class="nav-item dropdown">
            <a class="nav-link navbar-icon-link" data-toggle="dropdown" href="#" aria-label="Notifikasi">
                <i class="far fa-bell"></i>

                @if(($jumlahNotifikasi ?? 0) > 0)
                    <span class="navbar-notification-badge">
                        {{ $jumlahNotifikasi > 9 ? '9+' : $jumlahNotifikasi }}
                    </span>
                @endif
            </a>

            <div class="dropdown-menu dropdown-menu-right navbar-dropdown notification-dropdown">

                <div class="dropdown-header-custom">
                    <span>Notifikasi</span>
                    <span class="notification-count">
                        {{ $jumlahNotifikasi ?? 0 }}
                    </span>
                </div>

                <div class="notification-empty">
                    <i class="far fa-bell-slash"></i>
                    <p>Belum ada notifikasi</p>
                    <small>Notifikasi terbaru akan muncul di sini.</small>
                </div>

                <div class="dropdown-footer-custom">
                    <a href="{{ url('/notifikasi') }}">
                        Lihat semua notifikasi
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

            </div>
        </li>

        {{-- PEMBATAS --}}
        <li class="nav-item d-none d-sm-block">
            <span class="navbar-divider"></span>
        </li>

        {{-- AKUN MASYARAKAT --}}
        @php
            $masyarakatNavbar = Auth::guard('masyarakat')->user();
            $fotoNavbar = $masyarakatNavbar && $masyarakatNavbar->foto
                ? asset('fotoupload/masyarakat/' . $masyarakatNavbar->foto)
                : asset('dist/img/user2-160x160.jpg');
        @endphp

        <li class="nav-item dropdown">
            <a class="nav-link account-toggle" data-toggle="dropdown" href="#">
                <img src="{{ $fotoNavbar }}" class="navbar-user-image" alt="Foto Profil">

                <span class="navbar-user-name d-none d-md-inline">
                    {{ $masyarakatNavbar->nama ?? 'Masyarakat' }}
                </span>

                <i class="fas fa-chevron-down account-chevron"></i>
            </a>

            <div class="dropdown-menu dropdown-menu-right account-dropdown">

                <div class="account-dropdown-header">
                    <img src="{{ $fotoNavbar }}" alt="Foto Profil">
                    <div>
                        <strong>{{ $masyarakatNavbar->nama ?? 'Masyarakat' }}</strong>
                        <small>Akun Masyarakat</small>
                    </div>
                </div>

                <div class="dropdown-divider"></div>

                <a href="{{ url('/profilemasyarakat') }}" class="dropdown-item">
                    <i class="far fa-user"></i>
                    Profil Saya
                </a>

                <a href="{{ url('/notifikasi') }}" class="dropdown-item">
                    <i class="far fa-bell"></i>
                    Notifikasi
                </a>

                <div class="dropdown-divider"></div>

                <form action="{{ route('logout.masyarakat') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item logout-item">
                        <i class="fas fa-sign-out-alt"></i>
                        Keluar
                    </button>
                </form>

            </div>
        </li>

    </ul>
</nav>


<style>
/* =========================================
   NAVBAR UTAMA
========================================= */
.custom-navbar {
    min-height: 65px;
    background: #ffffff !important;
    border-bottom: 1px solid #eeeeee;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.025);
    padding: 0 22px;
}

/* HAMBURGER */
.custom-navbar .sidebar-toggle {
    color: #555b65;
    font-size: 18px;
    padding: 10px 12px;
    margin-right: 10px;
    border-radius: 7px;
    transition: .2s ease;
}

.custom-navbar .sidebar-toggle:hover {
    background: #f5f6f8;
    color: #171b22;
}

/* JUDUL */
.navbar-page-title {
    font-size: 15px;
    font-weight: 600;
    color: #343a40;
    letter-spacing: .1px;
}

/* TANGGAL */
.navbar-date {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #777e87;
    font-size: 12.5px;
    font-weight: 500;
    white-space: nowrap;
}

.navbar-date i {
    color: #9299a2;
    font-size: 15px;
}

/* ICON NAVBAR */
.navbar-icon-link {
    position: relative;
    color: #555b65 !important;
    font-size: 17px;
    padding: 12px 14px !important;
    border-radius: 7px;
    transition: .2s ease;
}

.navbar-icon-link:hover {
    color: #171b22 !important;
    background: #f6f7f8;
}

/* BADGE NOTIFIKASI */
.navbar-notification-badge {
    position: absolute;
    top: 5px;
    right: 5px;
    min-width: 15px;
    height: 15px;
    padding: 0 4px;
    border-radius: 20px;
    background: #dc3545;
    color: #fff;
    font-size: 9px;
    font-weight: 600;
    display: flex;
    justify-content: center;
    align-items: center;
    border: 2px solid #fff;
}

/* PEMBATAS */
.navbar-divider {
    display: block;
    height: 27px;
    width: 1px;
    background: #e9eaec;
    margin: 0 13px;
}

/* AKUN */
.account-toggle {
    display: flex !important;
    align-items: center;
    gap: 10px;
    padding: 8px 5px 8px 10px !important;
    border-radius: 8px;
    color: #343a40 !important;
    transition: .2s ease;
}

.account-toggle:hover {
    background: #f7f8f9;
}

.navbar-user-image {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid #e7e8eb;
}

.navbar-user-name {
    font-size: 12.5px;
    font-weight: 600;
    color: #424750;
    max-width: 130px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.account-chevron {
    font-size: 9px;
    color: #9299a2;
    margin-left: 2px;
}

/* DROPDOWN */
.navbar-dropdown {
    min-width: 290px;
    margin-top: 12px;
    padding: 0;
    border: 1px solid #eeeeee;
    border-radius: 10px;
    box-shadow: 0 8px 25px rgba(0,0,0,.09);
    overflow: hidden;
}

.dropdown-header-custom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px 17px;
    font-size: 13px;
    font-weight: 600;
    color: #343a40;
    border-bottom: 1px solid #f0f0f0;
}

.notification-count {
    background: #f1f2f4;
    color: #666d76;
    font-size: 11px;
    padding: 3px 8px;
    border-radius: 20px;
}

.notification-empty {
    padding: 27px 15px;
    text-align: center;
}

.notification-empty i {
    color: #c3c7cd;
    font-size: 27px;
    margin-bottom: 10px;
}

.notification-empty p {
    color: #4b5159;
    font-size: 12.5px;
    font-weight: 600;
    margin: 0 0 4px;
}

.notification-empty small {
    color: #999fa7;
    font-size: 11px;
}

.dropdown-footer-custom {
    padding: 11px 15px;
    text-align: center;
    border-top: 1px solid #f0f0f0;
}

.dropdown-footer-custom a {
    color: #555d67;
    font-size: 11.5px;
    font-weight: 600;
}

.dropdown-footer-custom a:hover {
    color: #171b22;
    text-decoration: none;
}

.dropdown-footer-custom i {
    margin-left: 5px;
    font-size: 10px;
}

/* DROPDOWN AKUN */
.account-dropdown {
    width: 235px;
    margin-top: 12px;
    padding: 8px;
    border: 1px solid #eeeeee;
    border-radius: 10px;
    box-shadow: 0 8px 25px rgba(0,0,0,.09);
}

.account-dropdown-header {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 8px;
}

.account-dropdown-header img {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    object-fit: cover;
}

.account-dropdown-header strong {
    display: block;
    font-size: 12px;
    color: #343a40;
    max-width: 145px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.account-dropdown-header small {
    display: block;
    font-size: 10.5px;
    color: #9299a2;
    margin-top: 3px;
}

.account-dropdown .dropdown-item {
    padding: 10px;
    border-radius: 6px;
    font-size: 12px;
    color: #555b65;
}

.account-dropdown .dropdown-item i {
    width: 22px;
    color: #858c95;
}

.account-dropdown .dropdown-item:hover {
    background: #f5f6f8;
    color: #222831;
}

.logout-item {
    width: 100%;
    text-align: left;
    border: none;
    background: transparent;
}

/* RESPONSIVE */
@media (max-width: 576px) {
    .custom-navbar {
        padding: 0 10px;
        min-height: 58px;
    }

    .navbar-page-title {
        font-size: 13px;
    }

    .navbar-icon-link {
        padding: 10px !important;
    }

    .navbar-user-image {
        width: 31px;
        height: 31px;
    }

    .account-toggle {
        gap: 5px;
    }

    .navbar-divider {
        margin: 0 5px;
    }

    .notification-dropdown {
        min-width: 260px;
    }
}
</style>