{{-- =========================================================
     SIDEBAR ADMIN
     ADMINLTE 3 - KUA KONSULTASI KARANG BARU
========================================================= --}}

@php
$admin = Auth::guard('user')->user();

$namaAdmin = $admin->nama ?? 'Administrator';
$fotoAdmin = $admin->foto ?? null;

$fotoDefault = asset('dist/img/user2-160x160.jpg');

$fotoProfil = $fotoAdmin
? asset('fotoupload/user/' . basename($fotoAdmin))
: $fotoDefault;

$roleAdmin = ucfirst($admin->role ?? 'Admin');
@endphp

<aside class="main-sidebar sidebar-dark-primary elevation-4 kua-admin-sidebar">

    {{-- BRAND --}}
    <a href="{{ route('dashboard.admin') }}"
        class="brand-link kua-admin-brand">

        <img
            src="{{ asset('images/logo/logo-kua.png') }}"
            alt="Logo KUA"
            class="admin-brand-logo"
            onerror="this.style.display='none'">

        <span class="admin-brand-text">
            <strong>KUA KONSULTASI</strong>
            <small>KECAMATAN KARANG BARU</small>
        </span>

    </a>

    <div class="sidebar">

        {{-- PROFIL ADMIN --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex kua-admin-panel">

            <div class="image">
                <img
                    src="{{ $fotoProfil }}"
                    class="img-circle elevation-2"
                    alt="Foto Admin"
                    onerror="this.src='{{ $fotoDefault }}'">
            </div>

            <div class="info">
                <span class="d-block admin-user-name">
                    {{ $namaAdmin }}
                </span>

                <span class="admin-user-role">
                    <i class="fas fa-circle"></i>
                    {{ $roleAdmin }}
                </span>
            </div>

        </div>

        {{-- NAVIGASI --}}
        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                {{-- ==========================================
                     DASHBOARD
                =========================================== --}}

                <li class="nav-item">
                    <a href="{{ route('dashboard.admin') }}"
                        class="nav-link {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>

                    </a>
                </li>


                {{-- ==========================================
                     MASTER DATA
                =========================================== --}}

                <li class="nav-header">MASTER DATA</li>

                {{-- DATA USER --}}
                <li class="nav-item has-treeview
                    {{ request()->routeIs('user.user.*') ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link {{ request()->routeIs('user.user.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-users-cog"></i>

                        <p>
                            Data User
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('user.user.index') }}"
                                class="nav-link {{ request()->routeIs('user.user.index', 'user.user.show', 'user.user.edit') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Daftar User</p>

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('user.user.create') }}"
                                class="nav-link {{ request()->routeIs('user.user.create') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Tambah User</p>

                            </a>
                        </li>

                    </ul>
                </li>


                {{-- DATA MASYARAKAT --}}
                <li class="nav-item has-treeview
                    {{ request()->routeIs('user.masyarakat.*') ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link {{ request()->routeIs('user.masyarakat.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-user-friends"></i>

                        <p>
                            Data Masyarakat
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('user.masyarakat.index') }}"
                                class="nav-link {{ request()->routeIs('user.masyarakat.index', 'user.masyarakat.show', 'user.masyarakat.edit') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Daftar Masyarakat</p>

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('user.masyarakat.create') }}"
                                class="nav-link {{ request()->routeIs('user.masyarakat.create') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Tambah Masyarakat</p>

                            </a>
                        </li>

                    </ul>
                </li>


                {{-- ==========================================
                     MANAJEMEN KONTEN
                =========================================== --}}

                <li class="nav-header">MANAJEMEN KONTEN</li>

                {{-- INFORMASI KUA --}}
                <li class="nav-item has-treeview
                    {{ request()->routeIs('user.informasi.*', 'user.kategoriInformasi.*', 'user.komentarInformasi.*') ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link {{ request()->routeIs('user.informasi.*', 'user.kategoriInformasi.*', 'user.komentarInformasi.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-newspaper"></i>

                        <p>
                            Informasi KUA
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('user.informasi.index') }}"
                                class="nav-link {{ request()->routeIs('user.informasi.index', 'user.informasi.show', 'user.informasi.edit') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Daftar Informasi</p>

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('user.informasi.create') }}"
                                class="nav-link {{ request()->routeIs('user.informasi.create') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Tambah Informasi</p>

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('user.kategoriInformasi.index') }}"
                                class="nav-link {{ request()->routeIs('user.kategoriInformasi.*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Kategori Informasi</p>

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('user.komentarInformasi.index') }}"
                                class="nav-link {{ request()->routeIs('user.komentarInformasi.*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Komentar Informasi</p>

                            </a>
                        </li>

                    </ul>
                </li>


                {{-- FAQ --}}
                <li class="nav-item has-treeview
                    {{ request()->routeIs('user.faq.*') ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link {{ request()->routeIs('user.faq.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-question-circle"></i>

                        <p>
                            FAQ
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('user.faq.index') }}"
                                class="nav-link {{ request()->routeIs('user.faq.index', 'user.faq.show', 'user.faq.edit') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Daftar FAQ</p>

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('user.faq.create') }}"
                                class="nav-link {{ request()->routeIs('user.faq.create') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Tambah FAQ</p>

                            </a>
                        </li>

                    </ul>
                </li>


                {{-- KNOWLEDGE BASE --}}
                <li class="nav-item has-treeview
                    {{ request()->routeIs('user.knowledgebase.*') ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link {{ request()->routeIs('user.knowledgebase.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-brain"></i>

                        <p>
                            Knowledge Base
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('user.knowledgebase.index') }}"
                                class="nav-link {{ request()->routeIs('user.knowledgebase.index', 'user.knowledgebase.show', 'user.knowledgebase.edit') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Daftar Knowledge Base</p>

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('user.knowledgebase.create') }}"
                                class="nav-link {{ request()->routeIs('user.knowledgebase.create') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Tambah Knowledge</p>

                            </a>
                        </li>

                    </ul>
                </li>


                {{-- ==========================================
                     LAYANAN
                =========================================== --}}

                <li class="nav-header">MANAJEMEN LAYANAN</li>

                {{-- KONSULTASI --}}
                <li class="nav-item has-treeview
                    {{ request()->routeIs('user.konsultasi.*') ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link {{ request()->routeIs('user.konsultasi.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-comments"></i>

                        <p>
                            Konsultasi
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('user.konsultasi.index') }}"
                                class="nav-link {{ request()->routeIs('user.konsultasi.index', 'user.konsultasi.show') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Daftar Konsultasi</p>

                            </a>
                        </li>

                    </ul>
                </li>


                {{-- JANJI TEMU --}}
                <li class="nav-item has-treeview
                    {{ request()->routeIs('user.janjiTemu.*', 'user.jadwalPetugas.*') ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link {{ request()->routeIs('user.janjiTemu.*', 'user.jadwalPetugas.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-calendar-check"></i>

                        <p>
                            Janji Temu
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('user.janjitemu.index') }}"
                                class="nav-link {{ request()->routeIs('user.janjitemu.*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Daftar Janji Temu</p>

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('user.jadwalPetugas.index') }}"
                                class="nav-link {{ request()->routeIs('user.jadwalPetugas.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-calendar-alt"></i>
                                <p>Jadwal Petugas</p>
                            </a>
                        </li>

                    </ul>
                </li>


                {{-- VERIFIKASI IDENTITAS --}}
                <li class="nav-item has-treeview
                    {{ request()->routeIs('user.verifikasi.*') ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link {{ request()->routeIs('user.verifikasi.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-id-card"></i>

                        <p>
                            Verifikasi Identitas
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('user.verifikasi.index') }}"
                                class="nav-link {{ request()->routeIs('user.verifikasi.index', 'user.verifikasi.show') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Daftar Verifikasi</p>

                            </a>
                        </li>

                    </ul>
                </li>


                {{-- ==========================================
                     KOMUNIKASI
                =========================================== --}}

                <li class="nav-header">KOMUNIKASI</li>

                {{-- NOTIFIKASI --}}
                <li class="nav-item">
                    <a href="{{ route('user.notifikasi.index') }}"
                        class="nav-link {{ request()->routeIs('user.notifikasi.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-bell"></i>
                        <p>Notifikasi</p>

                    </a>
                </li>


                {{-- TESTIMONI --}}
                <li class="nav-item has-treeview
                    {{ request()->routeIs('user.testimoni.*') ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link {{ request()->routeIs('user.testimoni.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-star"></i>

                        <p>
                            Testimoni
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('user.testimoni.index') }}"
                                class="nav-link {{ request()->routeIs('user.testimoni.index', 'user.testimoni.show', 'user.testimoni.edit') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Daftar Testimoni</p>

                            </a>
                        </li>

                    </ul>
                </li>


                {{-- ==========================================
                     LAPORAN
                =========================================== --}}

                <li class="nav-header">LAPORAN & SISTEM</li>

                {{-- LAPORAN --}}
                <li class="nav-item has-treeview
                    {{ request()->routeIs('user.laporan.*') || request()->routeIs('user.riwayatLogin.*') ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link {{ request()->routeIs('user.laporan.*', 'user.riwayatLogin.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-chart-bar"></i>

                        <p>
                            Laporan
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('user.laporan.masyarakat') }}"
                                class="nav-link {{ request()->routeIs('user.laporan.masyarakat*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Laporan Masyarakat</p>

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('user.laporan.konsultasi') }}"
                                class="nav-link {{ request()->routeIs('user.laporan.konsultasi*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Laporan Konsultasi</p>

                            </a>
                        </li>

                        <li class="nav-item">
                           <a href="{{ route('user.laporan.janjiTemu') }}"
                                class="nav-link {{ request()->routeIs('user.laporan.janjiTemu*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Laporan Janji Temu</p>

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('user.laporan.identitas') }}"
                                class="nav-link {{ request()->routeIs('user.laporan.identitas*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Laporan Identitas</p>

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('user.riwayatLogin.index') }}"
                                class="nav-link {{ request()->routeIs('user.riwayatLogin.*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Riwayat Login</p>

                            </a>
                        </li>

                    </ul>
                </li>


                {{-- PENGATURAN --}}
                <li class="nav-item has-treeview
                    {{ request()->routeIs('user.pengaturan.*') ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link {{ request()->routeIs('user.pengaturan.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-cog"></i>

                        <p>
                            Pengaturan
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('user.pengaturan.index') }}"
                                class="nav-link {{ request()->routeIs('user.pengaturan.index', 'user.pengaturan.show', 'user.pengaturan.edit') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Daftar Pengaturan</p>

                            </a>
                        </li>

                        <<li class="nav-item">
                            <a href="{{ route('user.pengaturan.index') }}"
                                class="nav-link {{ request()->routeIs('user.pengaturan.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-cog"></i>
                                <p>Pengaturan</p>
                            </a>
                </li>

            </ul>
            </li>


            {{-- LOGOUT --}}
            <li class="nav-header">AKUN</li>

            <li class="nav-item">
                <a href="#"
                    class="nav-link kua-admin-logout"
                    onclick="event.preventDefault(); document.getElementById('adminLogoutForm').submit();">

                    <i class="nav-icon fas fa-sign-out-alt"></i>
                    <p>Keluar</p>

                </a>

                <form id="adminLogoutForm"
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
     CUSTOM STYLE SIDEBAR ADMIN
========================================================= --}}

<style>
    /* SIDEBAR UTAMA */
    .kua-admin-sidebar {
        background: #171b22 !important;
        border-right: 1px solid rgba(255, 255, 255, .05);
    }

    /* BRAND */
    .kua-admin-sidebar .kua-admin-brand {
        display: flex !important;
        align-items: center !important;
        min-height: 76px;
        padding: 10px 15px !important;
        background: #171b22 !important;
        border-bottom: 1px solid rgba(255, 255, 255, .08);
        overflow: hidden;
    }

    .kua-admin-sidebar .admin-brand-logo {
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

    .kua-admin-sidebar .admin-brand-text {
        display: flex;
        flex-direction: column;
        min-width: 0;
        color: #fff;
        line-height: 1.3;
        white-space: normal;
    }

    .kua-admin-sidebar .admin-brand-text strong {
        font-size: 14px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .kua-admin-sidebar .admin-brand-text small {
        margin-top: 5px;
        color: #aeb8c3;
        font-size: 9px;
        font-weight: 600;
        letter-spacing: .7px;
    }

    /* PROFIL ADMIN */
    .kua-admin-panel {
        align-items: center;
        border-bottom: 1px solid rgba(255, 255, 255, .09) !important;
    }

    .kua-admin-panel .image img {
        width: 39px;
        height: 39px;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, .15);
    }

    .kua-admin-panel .info {
        min-width: 0;
        padding-left: 9px;
    }

    .kua-admin-sidebar .admin-user-name {
        max-width: 160px;
        overflow: hidden;
        color: #f5f7fa !important;
        font-size: 12px;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .kua-admin-sidebar .admin-user-role {
        display: block;
        margin-top: 5px;
        color: #a8b4c2;
        font-size: 10px;
    }

    .kua-admin-sidebar .admin-user-role i {
        margin-right: 4px;
        color: #32bd83;
        font-size: 7px;
    }

    /* HEADER MENU */
    .kua-admin-sidebar .nav-header {
        padding: 15px 13px 8px;
        color: #8793a1;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.1px;
    }

    .kua-admin-sidebar .nav-sidebar>.nav-item {
        margin-bottom: 3px;
    }

    /* MENU UTAMA */
    .kua-admin-sidebar .nav-sidebar .nav-link {
        margin: 0 9px;
        padding: 10px 12px;
        border-radius: 7px;
        color: #c0c9d3;
        font-size: 12px;
        transition: all .2s ease;
    }

    /* HOVER */
    .kua-admin-sidebar .nav-sidebar .nav-link:hover {
        color: #fff !important;
        background: rgba(21, 150, 108, .18) !important;
    }

    /* AKTIF */
    .kua-admin-sidebar .nav-sidebar .nav-link.active {
        color: #fff !important;
        background: linear-gradient(100deg, #08744f, #15966c) !important;
        box-shadow: 0 4px 10px rgba(0, 0, 0, .15);
    }

    .kua-admin-sidebar .nav-sidebar .nav-icon {
        width: 24px;
        margin-right: 8px;
        color: #9eafc0;
        font-size: 14px;
        text-align: center;
    }

    .kua-admin-sidebar .nav-sidebar .nav-link.active .nav-icon {
        color: #fff !important;
    }

    .kua-admin-sidebar .nav-sidebar .right {
        top: 13px;
        font-size: 11px;
    }

    /* SUBMENU */
    .kua-admin-sidebar .nav-treeview {
        padding: 4px 0 5px;
    }

    .kua-admin-sidebar .nav-treeview>.nav-item>.nav-link {
        margin-left: 17px;
        padding: 9px 10px;
        color: #aebac7;
        font-size: 11px;
    }

    .kua-admin-sidebar .nav-treeview>.nav-item>.nav-link:hover {
        color: #fff !important;
        background: rgba(21, 150, 108, .14) !important;
    }

    .kua-admin-sidebar .nav-treeview>.nav-item>.nav-link.active {
        color: #fff !important;
        background: rgba(21, 150, 108, .22) !important;
    }

    .kua-admin-sidebar .nav-treeview .nav-icon {
        font-size: 7px;
    }

    .kua-admin-sidebar .nav-treeview .nav-link.active .nav-icon {
        color: #42d6a0 !important;
    }

    /* LOGOUT */
    .kua-admin-sidebar .kua-admin-logout {
        color: #f18b8b !important;
    }

    .kua-admin-sidebar .kua-admin-logout .nav-icon {
        color: #f18b8b !important;
    }

    .kua-admin-sidebar .kua-admin-logout:hover {
        color: #ffaaaa !important;
        background: rgba(220, 70, 70, .12) !important;
    }

    /* SCROLLBAR */
    .kua-admin-sidebar .sidebar::-webkit-scrollbar {
        width: 4px;
    }

    .kua-admin-sidebar .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, .16);
        border-radius: 10px;
    }

    /* RESPONSIVE */
    @media (max-width: 767.98px) {
        .kua-admin-sidebar .admin-brand-logo {
            width: 50px !important;
            height: 50px !important;
            min-width: 50px !important;
            max-width: 50px !important;
        }

        .kua-admin-sidebar .admin-brand-text strong {
            font-size: 12px;
        }
    }
</style>