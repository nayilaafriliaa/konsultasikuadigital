
@php
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Route;

    $akun = Auth::guard('user')->user();

    $namaAkun = $akun->nama ?? 'Pengguna';
    $roleAkun = ucfirst($akun->role ?? 'Petugas');

    $fotoAkun = !empty($akun->foto)
        ? asset('fotoupload/user/' . $akun->foto)
        : asset('dist/img/user2-160x160.jpg');

    $jumlahNotifikasi = $jumlahNotifikasi ?? $notifikasiBelumDibaca ?? 0;

    $dashboardUrl = ($akun->role ?? '') === 'admin'
        ? url('/dashboardadmin')
        : url('/dashboardpetugas');

    $profilUrl = Route::has('profile.user')
        ? route('profile.user')
        : url('/profileuser');
@endphp

<nav class="main-header navbar navbar-expand navbar-white navbar-light navbar-kua">

    {{-- BAGIAN KIRI --}}
    <ul class="navbar-nav navbar-left">
        <li class="nav-item">
            <a class="nav-link sidebar-toggle"
               data-widget="pushmenu"
               href="#"
               role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>

        <li class="navbar-divider"></li>

        <li class="nav-item">
            <a href="{{ $dashboardUrl }}" class="navbar-brand-kua">
                <span class="brand-text">
                    <strong>KUA</strong> Konsultasi
                    <small>Karang Baru</small>
                </span>
            </a>
        </li>
    </ul>


    {{-- BAGIAN KANAN --}}
    <ul class="navbar-nav ml-auto navbar-right">

        {{-- NOTIFIKASI --}}
        <li class="nav-item dropdown">
            <a class="nav-link navbar-action"
               data-toggle="dropdown"
               href="#"
               role="button">
                <i class="far fa-bell"></i>

                @if($jumlahNotifikasi > 0)
                    <span class="navbar-notification-badge">
                        {{ $jumlahNotifikasi > 9 ? '9+' : $jumlahNotifikasi }}
                    </span>
                @endif
            </a>

            <div class="dropdown-menu dropdown-menu-right notification-menu">
                <div class="dropdown-heading">
                    <strong>Notifikasi</strong>
                    <span>{{ $jumlahNotifikasi }} belum dibaca</span>
                </div>

                <div class="dropdown-divider"></div>

                <div class="notification-content">
                    @if($jumlahNotifikasi > 0)
                        <i class="far fa-envelope-open"></i>
                        <p>Anda memiliki notifikasi baru.</p>
                    @else
                        <i class="far fa-check-circle"></i>
                        <p>Tidak ada notifikasi baru.</p>
                    @endif
                </div>

                <div class="dropdown-divider"></div>

                <a href="{{ url('/petugas/notifikasi') }}"
                   class="notification-link">
                    Lihat semua notifikasi
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </li>


        <li class="navbar-divider"></li>


        {{-- DROPDOWN AKUN --}}
        <li class="nav-item dropdown account-dropdown">

            <a class="nav-link account-trigger"
               data-toggle="dropdown"
               href="#"
               role="button">

                <img src="{{ $fotoAkun }}"
                     class="account-photo"
                     alt="Foto akun"
                     onerror="this.src='{{ asset('dist/img/user2-160x160.jpg') }}'">

                <span class="account-info">
                    <strong>{{ $namaAkun }}</strong>
                    <small>{{ $roleAkun }}</small>
                </span>

                <i class="fas fa-chevron-down account-arrow"></i>
            </a>


            {{-- ISI DROPDOWN --}}
            <div class="dropdown-menu dropdown-menu-right account-menu">

                <div class="account-menu-header">
                    <img src="{{ $fotoAkun }}"
                         alt="Foto akun"
                         onerror="this.src='{{ asset('dist/img/user2-160x160.jpg') }}'">

                    <div>
                        <strong>{{ $namaAkun }}</strong>
                        <small>{{ $roleAkun }}</small>
                    </div>
                </div>

                <div class="dropdown-divider"></div>

                <a href="{{ $profilUrl }}" class="account-menu-item">
                    <i class="far fa-user"></i>
                    <span>Profil Saya</span>
                    <i class="fas fa-chevron-right menu-arrow"></i>
                </a>

                <div class="dropdown-divider"></div>

                <div class="account-menu-footer">
                    <form action="{{ route('logout.user') }}" method="POST">
                        @csrf

                        <button type="submit" class="logout-button">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>

            </div>
        </li>

    </ul>
</nav>


<style>
/* NAVBAR UTAMA */
.navbar-kua {
    height: 65px;
    min-height: 65px;
    padding: 0 25px;
    background: #fff !important;
    border-bottom: 1px solid #edf1ee !important;
    box-shadow: 0 2px 8px rgba(0,0,0,.035);
    display: flex;
    align-items: center;
}

.navbar-kua .navbar-nav {
    height: 100%;
    align-items: center;
}

.navbar-left,
.navbar-right {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* TOMBOL SIDEBAR */
.sidebar-toggle {
    width: 39px;
    height: 39px;
    display: flex !important;
    align-items: center;
    justify-content: center;
    color: #08744f !important;
    border-radius: 9px;
    transition: .2s;
}

.sidebar-toggle i {
    font-size: 17px;
}

.sidebar-toggle:hover {
    background: #edf6f0;
}

/* PEMISAH */
.navbar-divider {
    width: 1px;
    height: 30px;
    background: #e9eeeb;
    margin: 0 5px;
}

/* BRAND TANPA IKON */
.navbar-brand-kua {
    text-decoration: none !important;
    display: flex;
    align-items: center;
}

.brand-text {
    display: flex;
    flex-direction: column;
    color: #33473c;
    font-size: 15px;
    font-weight: 500;
    line-height: 1.2;
}

.brand-text strong {
    color: #08744f;
    font-weight: 700;
}

.brand-text small {
    font-size: 10px;
    color: #929e97;
    margin-top: 3px;
    letter-spacing: .4px;
}

/* NOTIFIKASI */
.navbar-action {
    width: 39px;
    height: 39px;
    display: flex !important;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    color: #64736b !important;
    position: relative;
}

.navbar-action:hover {
    background: #edf6f0;
    color: #08744f !important;
}

.navbar-action i {
    font-size: 17px;
}

.navbar-notification-badge {
    position: absolute;
    top: 0;
    right: 0;
    background: #e05252;
    color: #fff;
    border: 2px solid #fff;
    border-radius: 20px;
    min-width: 17px;
    height: 17px;
    font-size: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 4px;
}

/* DROPDOWN NOTIFIKASI */
.notification-menu {
    width: 290px;
    padding: 0;
    margin-top: 10px;
    border: 1px solid #edf1ee;
    border-radius: 11px;
    box-shadow: 0 8px 25px rgba(0,0,0,.09);
    overflow: hidden;
}

.dropdown-heading {
    padding: 15px 17px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.dropdown-heading strong {
    font-size: 13px;
    color: #34483c;
}

.dropdown-heading span {
    font-size: 10px;
    color: #929e97;
}

.notification-content {
    text-align: center;
    padding: 22px 15px;
}

.notification-content i {
    font-size: 25px;
    color: #15966c;
    margin-bottom: 9px;
}

.notification-content p {
    font-size: 12px;
    color: #849088;
    margin: 0;
}

.notification-link {
    display: flex;
    justify-content: space-between;
    padding: 13px 17px;
    color: #08744f !important;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none !important;
}

/* TRIGGER DROPDOWN AKUN */
.account-trigger {
    display: flex !important;
    align-items: center;
    gap: 10px;
    padding: 5px 10px !important;
    border-radius: 10px;
    transition: .2s;
}

.account-trigger:hover,
.account-trigger[aria-expanded="true"] {
    background: #f2f7f3;
}

.account-photo {
    width: 37px;
    height: 37px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e1eee6;
}

.account-info {
    display: flex;
    flex-direction: column;
    line-height: 1.3;
    min-width: 90px;
}

.account-info strong {
    font-size: 12px;
    color: #34483c;
    font-weight: 600;
}

.account-info small {
    color: #929e97;
    font-size: 10px;
    margin-top: 3px;
}

.account-arrow {
    font-size: 10px;
    color: #9ba79f;
    margin-left: 5px;
}

/* MENU AKUN */
.account-menu {
    width: 245px;
    padding: 0;
    margin-top: 10px;
    border: 1px solid #edf1ee;
    border-radius: 12px;
    box-shadow: 0 9px 28px rgba(0,0,0,.10);
    overflow: hidden;
}

.account-menu-header {
    padding: 17px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.account-menu-header img {
    width: 43px;
    height: 43px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e1eee6;
}

.account-menu-header div {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.account-menu-header strong {
    color: #34483c;
    font-size: 13px;
}

.account-menu-header small {
    color: #929e97;
    font-size: 11px;
    margin-top: 4px;
}

/* ITEM PROFIL */
.account-menu-item {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 12px 17px;
    color: #56665d !important;
    font-size: 12px;
    text-decoration: none !important;
    transition: .2s;
}

.account-menu-item > i:first-child {
    color: #08744f;
    font-size: 15px;
    width: 17px;
}

.account-menu-item:hover {
    background: #f2f8f4;
    color: #08744f !important;
}

.menu-arrow {
    margin-left: auto;
    font-size: 9px;
    color: #a6b0aa;
}

/* TOMBOL KELUAR */
.account-menu-footer {
    padding: 10px;
}

.logout-button {
    width: 100%;
    border: none;
    border-radius: 8px;
    padding: 11px 12px;
    background: #fff2f1;
    color: #d64c4c;
    font-size: 12px;
    font-weight: 600;
    text-align: left;
    transition: .2s;
}

.logout-button i {
    margin-right: 9px;
}

.logout-button:hover {
    background: #ffe5e3;
}

/* RESPONSIVE */
@media(max-width: 576px) {
    .navbar-kua {
        padding: 0 10px;
    }

    .navbar-left,
    .navbar-right {
        gap: 4px;
    }

    .account-info,
    .account-arrow,
    .navbar-divider {
        display: none;
    }

    .account-trigger {
        padding: 5px !important;
    }
}
</style>
