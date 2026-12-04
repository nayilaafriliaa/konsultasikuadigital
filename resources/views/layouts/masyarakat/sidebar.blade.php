{{-- =========================================================
    SIDEBAR MASYARAKAT
    KUA KONSULTASI KARANG BARU
    ADMINLTE 3
========================================================= --}}

@php
/*
|--------------------------------------------------------------------------
| DATA AKUN MASYARAKAT
|--------------------------------------------------------------------------
*/

$masyarakat = Auth::guard('masyarakat')->user();

$namaMasyarakat = $masyarakat?->nama ?? 'Masyarakat';
$fotoMasyarakat = $masyarakat?->foto ?? null;

$fotoDefault = asset('dist/img/user2-160x160.jpg');

$fotoProfil = $fotoMasyarakat
? asset('fotoupload/masyarakat/' . $fotoMasyarakat)
: $fotoDefault;

/*
|--------------------------------------------------------------------------
| STATUS VERIFIKASI IDENTITAS
|--------------------------------------------------------------------------
*/

$verifikasiTerakhir = $masyarakat
? \App\Models\VerifikasiIdentitas::where(
'masyarakatId',
$masyarakat->id
)->latest()->first()
: null;

$statusVerifikasi = $verifikasiTerakhir?->status;

// Pengajuan hanya tersedia jika belum pernah mengajukan
// atau pengajuan sebelumnya ditolak.
$bolehAjukanVerifikasi = !$verifikasiTerakhir
|| $statusVerifikasi === 'ditolak';

/*
|--------------------------------------------------------------------------
| DETEKSI MENU AKTIF
|--------------------------------------------------------------------------
*/

$menuDashboard = request()->routeIs('dashboard.masyarakat');

$menuKonsultasi = request()->routeIs('konsultasi.masyarakat.*');

$menuJanjiTemu = request()->routeIs('janjiTemu.masyarakat.*');

$menuVerifikasi = request()->routeIs('verifikasi.masyarakat.*');

$menuInformasi = request()->routeIs('informasi.masyarakat.*');

$menuNotifikasi = request()->is('notifikasi*');

$menuProfil = request()->routeIs('profil.masyarakat*');

$menuTestimoni = request()->routeIs('testimoni.create');

/*
|--------------------------------------------------------------------------
| LABEL STATUS
|--------------------------------------------------------------------------
*/

$labelStatusVerifikasi = [
'menunggu' => 'Menunggu',
'terverifikasi' => 'Terverifikasi',
'ditolak' => 'Ditolak',
][$statusVerifikasi] ?? null;
@endphp

<aside class="main-sidebar sidebar-dark-primary elevation-4 kua-sidebar">

    {{-- BRAND --}}
    <a href="{{ route('dashboard.masyarakat') }}" class="brand-link kua-brand">

        <img
            src="{{ asset('images/logo/logo-kua.png') }}"
            alt="Logo KUA"
            class="brand-logo"
            onerror="this.style.display='none'">

        <span class="brand-text">
            <strong>KUA KONSULTASI</strong>
            <small>KECAMATAN KARANG BARU</small>
        </span>

    </a>

    <div class="sidebar">

        {{-- PROFIL MASYARAKAT --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex kua-user-panel">

            <div class="image">
                <img
                    src="{{ $fotoProfil }}"
                    class="img-circle elevation-1"
                    alt="Foto Profil"
                    onerror="this.onerror=null; this.src='{{ $fotoDefault }}'">
            </div>

            <div class="info">

                <a href="{{ route('profil.masyarakat') }}" class="kua-user-name">
                    {{ $namaMasyarakat }}
                </a>

                <span class="kua-user-role">
                    <i class="fas fa-circle"></i>
                    Masyarakat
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

                    <a href="{{ route('dashboard.masyarakat') }}"
                        class="nav-link {{ $menuDashboard ? 'active' : '' }}">

                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>

                    </a>

                </li>

                <li class="nav-header">LAYANAN MASYARAKAT</li>

                {{-- =================================================
                    KONSULTASI
                ================================================== --}}
                <li class="nav-item has-treeview {{ $menuKonsultasi ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link {{ $menuKonsultasi ? 'active' : '' }}">

                        <i class="nav-icon fas fa-comments"></i>

                        <p>
                            Konsultasi
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">

                            <a href="{{ route('konsultasi.masyarakat.create') }}"
                                class="nav-link {{ request()->routeIs('konsultasi.masyarakat.create') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Buat Konsultasi</p>

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="{{ route('konsultasi.masyarakat.index') }}"
                                class="nav-link {{ request()->routeIs('konsultasi.masyarakat.index', 'konsultasi.masyarakat.show') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Riwayat Konsultasi</p>

                            </a>

                        </li>

                    </ul>

                </li>

                {{-- =================================================
                    JANJI TEMU
                ================================================== --}}
                <li class="nav-item has-treeview {{ $menuJanjiTemu ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link {{ $menuJanjiTemu ? 'active' : '' }}">

                        <i class="nav-icon fas fa-calendar-check"></i>

                        <p>
                            Janji Temu
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">

                            <a href="{{ route('janjiTemu.masyarakat.create') }}"
                                class="nav-link {{ request()->routeIs('janjiTemu.masyarakat.create') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Ajukan Janji Temu</p>

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="{{ route('janjiTemu.masyarakat.index') }}"
                                class="nav-link {{ request()->routeIs('janjiTemu.masyarakat.index', 'janjiTemu.masyarakat.show') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Riwayat Janji Temu</p>

                            </a>

                        </li>

                    </ul>

                </li>
                {{-- VERIFIKASI IDENTITAS --}}
                <li class="nav-item has-treeview {{ $menuVerifikasi ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link {{ $menuVerifikasi ? 'active' : '' }}">

                        <i class="nav-icon fas fa-id-card"></i>

                        <p>
                            Verifikasi Identitas
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('verifikasi.masyarakat.create') }}"
                                class="nav-link {{ request()->routeIs('verifikasi.masyarakat.create') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Ajukan Verifikasi</p>

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('verifikasi.masyarakat.index') }}"
                                class="nav-link {{ request()->routeIs('verifikasi.masyarakat.index', 'verifikasi.masyarakat.show') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Riwayat Verifikasi</p>

                            </a>
                        </li>

                    </ul>
                </li>


                <li class="nav-header">INFORMASI & AKUN</li>

                {{-- INFORMASI KUA --}}
                <li class="nav-item">

                    <a href="{{ route('informasi.masyarakat.index') }}"
                        class="nav-link {{ $menuInformasi ? 'active' : '' }}">

                        <i class="nav-icon fas fa-newspaper"></i>
                        <p>Informasi KUA</p>

                    </a>

                </li>

                {{-- NOTIFIKASI --}}
                <li class="nav-item">

                    <a href="{{ url('/notifikasi') }}"
                        class="nav-link {{ $menuNotifikasi ? 'active' : '' }}">

                        <i class="nav-icon fas fa-bell"></i>
                        <p>Notifikasi</p>

                    </a>

                </li>

                {{-- PROFIL --}}
                <li class="nav-item">
    <a href="{{ url('/profilemasyarakat') }}"
       class="nav-link">
        <i class="nav-icon fas fa-user"></i>
        <p>Profil Saya</p>
    </a>
</li>

                {{-- TESTIMONI MASYARAKAT --}}
                <li class="nav-item">
                    <a href="{{ route('testimoni.masyarakat.create') }}"
                        class="nav-link {{ request()->routeIs('testimoni.masyarakat.create') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-star"></i>
                        <p>Berikan Testimoni</p>
                    </a>
                </li>

            </ul>

        </nav>

    </div>

</aside>


{{-- =========================================================
    SIDEBAR CUSTOM STYLE
========================================================= --}}

<style>
    /* SIDEBAR */
    .kua-sidebar {
        background: #171b22 !important;
        border-right: 1px solid rgba(255, 255, 255, .05);
    }

    /* BRAND */
    .kua-sidebar .kua-brand {
        display: flex !important;
        align-items: center !important;
        min-height: 76px;
        padding: 10px 15px !important;
        background: #171b22 !important;
        border-bottom: 1px solid rgba(255, 255, 255, .08);
        overflow: hidden;
    }

    .kua-sidebar .brand-logo {
        width: 52px !important;
        height: 52px !important;
        min-width: 52px !important;
        max-width: 52px !important;
        object-fit: contain !important;
        object-position: center !important;
        flex-shrink: 0;
        margin: 0 11px 0 0 !important;
        background: transparent !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }

    .kua-sidebar .brand-text {
        display: flex;
        flex-direction: column;
        min-width: 0;
        line-height: 1.3;
        color: #fff;
    }

    .kua-sidebar .brand-text strong {
        font-size: 13px;
        font-weight: 800;
        letter-spacing: .4px;
    }

    .kua-sidebar .brand-text small {
        font-size: 9px;
        color: #aeb8c3;
        font-weight: 600;
        letter-spacing: .6px;
        margin-top: 4px;
    }

    /* USER PROFILE */
    .kua-sidebar .kua-user-panel {
        align-items: center;
        border-bottom: 1px solid rgba(255, 255, 255, .08) !important;
        margin-left: 10px;
        margin-right: 10px;
    }

    .kua-sidebar .kua-user-panel .image img {
        width: 39px;
        height: 39px;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, .12);
    }

    .kua-sidebar .kua-user-panel .info {
        min-width: 0;
        padding-left: 9px;
    }

    .kua-sidebar .kua-user-name {
        display: block;
        max-width: 165px;
        color: #f5f7fa !important;
        font-size: 12px;
        font-weight: 700;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .kua-sidebar .kua-user-role {
        display: block;
        margin-top: 5px;
        color: #a8b4c2;
        font-size: 10px;
    }

    .kua-sidebar .kua-user-role i {
        color: #32bd83;
        font-size: 7px;
        margin-right: 4px;
    }

    /* MENU HEADER */
    .kua-sidebar .nav-header {
        padding: 15px 13px 8px;
        color: #8793a1;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.1px;
    }

    .kua-sidebar .nav-sidebar>.nav-item {
        margin-bottom: 3px;
    }

    /* MENU LINK */
    .kua-sidebar .nav-sidebar .nav-link {
        margin: 0 9px;
        padding: 10px 12px;
        border-radius: 7px;
        color: #c0c9d3;
        font-size: 12px;
        transition: all .2s ease;
    }

    .kua-sidebar .nav-sidebar .nav-link p {
        margin: 0;
    }

    .kua-sidebar .nav-sidebar .nav-icon {
        width: 24px;
        margin-right: 8px;
        color: #9eafc0;
        font-size: 14px;
        text-align: center;
    }

    /* HOVER */
    .kua-sidebar .nav-sidebar .nav-link:hover {
        color: #fff !important;
        background: rgba(21, 150, 108, .15) !important;
    }

    .kua-sidebar .nav-sidebar .nav-link:hover .nav-icon {
        color: #48c997;
    }

    /* ACTIVE */
    .kua-sidebar .nav-sidebar .nav-link.active {
        color: #fff !important;
        background: linear-gradient(100deg, #08744f, #15966c) !important;
        box-shadow: 0 3px 8px rgba(0, 0, 0, .12);
    }

    .kua-sidebar .nav-sidebar .nav-link.active .nav-icon {
        color: #fff !important;
    }

    /* STATUS BADGE */
    .kua-sidebar .nav-sidebar .badge {
        font-size: 9px;
        font-weight: 700;
        padding: 4px 6px;
        margin-left: 3px;
    }

    /* TREEVIEW ARROW */
    .kua-sidebar .nav-sidebar .right {
        top: 13px;
        font-size: 11px;
    }

    /* SUBMENU */
    .kua-sidebar .nav-treeview {
        padding: 4px 0;
    }

    .kua-sidebar .nav-treeview>.nav-item>.nav-link {
        margin: 1px 8px 1px 19px;
        padding: 9px 10px;
        color: #aebac7;
        font-size: 11px;
        border-radius: 6px;
    }

    .kua-sidebar .nav-treeview .nav-icon {
        font-size: 7px;
        width: 19px;
    }

    .kua-sidebar .nav-treeview .nav-link:hover {
        background: rgba(21, 150, 108, .13) !important;
        color: #fff !important;
    }

    .kua-sidebar .nav-treeview .nav-link.active {
        background: rgba(21, 150, 108, .22) !important;
        color: #fff !important;
    }

    .kua-sidebar .nav-treeview .nav-link.active .nav-icon {
        color: #42d6a0 !important;
    }

    /* SCROLLBAR */
    .kua-sidebar .sidebar::-webkit-scrollbar {
        width: 4px;
    }

    .kua-sidebar .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, .15);
        border-radius: 10px;
    }

    /* MOBILE */
    @media(max-width:767.98px) {
        .kua-sidebar .brand-logo {
            width: 45px !important;
            height: 45px !important;
            min-width: 45px !important;
            max-width: 45px !important;
        }

        .kua-sidebar .brand-text strong {
            font-size: 12px;
        }
    }
</style>