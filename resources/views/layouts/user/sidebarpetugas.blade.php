{{-- =========================================================
     SIDEBAR PETUGAS
     ADMINLTE 3 - KUA KONSULTASI KARANG BARU
========================================================= --}}

@php
    $petugas = Auth::guard('user')->user();

    $namaPetugas = $petugas->nama ?? 'Petugas';
    $fotoPetugas = $petugas->foto ?? null;

    $fotoDefault = asset('dist/img/user2-160x160.jpg');

    $fotoProfil = $fotoPetugas
        ? asset('fotoupload/user/' . basename($fotoPetugas))
        : $fotoDefault;

    $rolePetugas = ucfirst($petugas->role ?? 'Petugas');
@endphp

<aside class="main-sidebar sidebar-dark-primary elevation-4 kua-petugas-sidebar">

    {{-- BRAND --}}
    <a href="{{ Route::has('dashboard.petugas') ? route('dashboard.petugas') : '#' }}"
        class="brand-link kua-petugas-brand">

        <img
            src="{{ asset('images/logo/logo-kua.png') }}"
            alt="Logo KUA"
            class="petugas-brand-logo"
            onerror="this.style.display='none'">

        <span class="petugas-brand-text">
            <strong>KUA KONSULTASI</strong>
            <small>KECAMATAN KARANG BARU</small>
        </span>

    </a>

    <div class="sidebar">

        {{-- PROFIL PETUGAS --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex kua-petugas-panel">

            <div class="image">
                <img
                    src="{{ $fotoProfil }}"
                    class="img-circle elevation-2"
                    alt="Foto Petugas"
                    onerror="this.src='{{ $fotoDefault }}'">
            </div>

            <div class="info">
                <span class="d-block petugas-user-name">
                    {{ $namaPetugas }}
                </span>

                <span class="petugas-user-role">
                    <i class="fas fa-circle"></i>
                    {{ $rolePetugas }}
                </span>
            </div>

        </div>

        {{-- NAVIGASI --}}
        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                {{-- DASHBOARD --}}
                <li class="nav-item">
                    <a href="{{ Route::has('dashboard.petugas') ? route('dashboard.petugas') : '#' }}"
                        class="nav-link {{ request()->routeIs('dashboard.petugas') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>

                    </a>
                </li>


                {{-- ==========================================
                     PELAYANAN
                =========================================== --}}

                <li class="nav-header">PELAYANAN</li>

                {{-- KONSULTASI --}}
                <li class="nav-item">
                    <a href="{{ Route::has('petugas.konsultasi.index') ? route('petugas.konsultasi.index') : '#' }}"
                        class="nav-link {{ request()->routeIs('petugas.konsultasi.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-comments"></i>
                        <p>Konsultasi</p>

                    </a>
                </li>


                {{-- JANJI TEMU --}}
                <li class="nav-item">
    <a href="{{ route('petugas.janjiTemu.index') }}"
       class="nav-link {{ request()->routeIs('petugas.janjiTemu.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-calendar-check"></i>
        <p>Janji Temu</p>
    </a>
</li>

                {{-- JADWAL PETUGAS --}}
                <li class="nav-item">
                    <a href="{{ Route::has('petugas.jadwalPetugas.index') ? route('petugas.jadwalPetugas.index') : '#' }}"
                        class="nav-link {{ request()->routeIs('petugas.jadwalPetugas.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-calendar-alt"></i>
                        <p>Jadwal Petugas</p>

                    </a>
                </li>


                {{-- ==========================================
                     KOMUNIKASI
                =========================================== --}}

                <li class="nav-header">KOMUNIKASI</li>

                {{-- NOTIFIKASI --}}
                <li class="nav-item">
                    <a href="{{ Route::has('petugas.notifikasi.index') ? route('petugas.notifikasi.index') : '#' }}"
                        class="nav-link {{ request()->routeIs('petugas.notifikasi.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-bell"></i>
                        <p>Notifikasi</p>

                    </a>
                </li>

                    <form id="petugasLogoutForm"
                        action="{{ route('logout.user') }}"
                        method="POST"
                        style="display: none;">
                        @csrf
                    </form>

                </li>

            </ul>

        </nav>

    </div>

</aside>


{{-- =========================================================
     CUSTOM STYLE SIDEBAR PETUGAS
========================================================= --}}

<style>
    /* SIDEBAR UTAMA */
    .kua-petugas-sidebar {
        background: #171b22 !important;
        border-right: 1px solid rgba(255, 255, 255, .05);
    }

    /* BRAND */
    .kua-petugas-sidebar .kua-petugas-brand {
        display: flex !important;
        align-items: center !important;
        min-height: 76px;
        padding: 10px 15px !important;
        background: #171b22 !important;
        border-bottom: 1px solid rgba(255, 255, 255, .08);
        overflow: hidden;
    }

    .kua-petugas-sidebar .petugas-brand-logo {
        display: block;
        width: 56px !important;
        height: 56px !important;
        min-width: 56px !important;
        max-width: 56px !important;
        max-height: 56px !important;
        flex-shrink: 0;
        margin: 0 12px 0 0 !important;
        object-fit: contain !important;
        object-position: center !important;
        background: transparent !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }

    .kua-petugas-sidebar .petugas-brand-text {
        display: flex;
        flex-direction: column;
        min-width: 0;
        color: #fff;
        line-height: 1.3;
        white-space: normal;
    }

    .kua-petugas-sidebar .petugas-brand-text strong {
        font-size: 14px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .kua-petugas-sidebar .petugas-brand-text small {
        margin-top: 5px;
        color: #aeb8c3;
        font-size: 9px;
        font-weight: 600;
        letter-spacing: .7px;
    }

    /* PROFIL PETUGAS */
    .kua-petugas-panel {
        align-items: center;
        border-bottom: 1px solid rgba(255, 255, 255, .09) !important;
    }

    .kua-petugas-panel .image img {
        width: 39px;
        height: 39px;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, .15);
    }

    .kua-petugas-panel .info {
        min-width: 0;
        padding-left: 9px;
    }

    .kua-petugas-sidebar .petugas-user-name {
        max-width: 160px;
        overflow: hidden;
        color: #f5f7fa !important;
        font-size: 12px;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .kua-petugas-sidebar .petugas-user-role {
        display: block;
        margin-top: 5px;
        color: #a8b4c2;
        font-size: 10px;
    }

    .kua-petugas-sidebar .petugas-user-role i {
        margin-right: 4px;
        color: #32bd83;
        font-size: 7px;
    }

    /* HEADER MENU */
    .kua-petugas-sidebar .nav-header {
        padding: 15px 13px 8px;
        color: #8793a1;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.1px;
    }

    .kua-petugas-sidebar .nav-sidebar > .nav-item {
        margin-bottom: 3px;
    }

    /* MENU UTAMA */
    .kua-petugas-sidebar .nav-sidebar .nav-link {
        margin: 0 9px;
        padding: 10px 12px;
        border-radius: 7px;
        color: #c0c9d3;
        font-size: 12px;
        transition: all .2s ease;
    }

    /* HOVER */
    .kua-petugas-sidebar .nav-sidebar .nav-link:hover {
        color: #fff !important;
        background: rgba(21, 150, 108, .18) !important;
    }

    /* AKTIF */
    .kua-petugas-sidebar .nav-sidebar .nav-link.active {
        color: #fff !important;
        background: linear-gradient(100deg, #08744f, #15966c) !important;
        box-shadow: 0 4px 10px rgba(0, 0, 0, .15);
    }

    .kua-petugas-sidebar .nav-sidebar .nav-icon {
        width: 24px;
        margin-right: 8px;
        color: #9eafc0;
        font-size: 14px;
        text-align: center;
    }

    .kua-petugas-sidebar .nav-sidebar .nav-link.active .nav-icon {
        color: #fff !important;
    }

    /* LOGOUT */
    .kua-petugas-sidebar .kua-petugas-logout {
        color: #f18b8b !important;
    }

    .kua-petugas-sidebar .kua-petugas-logout .nav-icon {
        color: #f18b8b !important;
    }

    .kua-petugas-sidebar .kua-petugas-logout:hover {
        color: #ffaaaa !important;
        background: rgba(220, 70, 70, .12) !important;
    }

    /* SCROLLBAR */
    .kua-petugas-sidebar .sidebar::-webkit-scrollbar {
        width: 4px;
    }

    .kua-petugas-sidebar .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, .16);
        border-radius: 10px;
    }

    /* RESPONSIVE */
    @media (max-width: 767.98px) {
        .kua-petugas-sidebar .petugas-brand-logo {
            width: 50px !important;
            height: 50px !important;
            min-width: 50px !important;
            max-width: 50px !important;
        }

        .kua-petugas-sidebar .petugas-brand-text strong {
            font-size: 12px;
        }
    }
</style>