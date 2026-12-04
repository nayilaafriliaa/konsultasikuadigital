
@extends('layouts.appuser')

@section('title', 'Notifikasi')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | ROUTE NOTIFIKASI ADMIN DAN PETUGAS
    |--------------------------------------------------------------------------
    | Admin   : user.notifikasi
    | Petugas : petugas.notifikasi
    */

    $routeNotifikasi = request()->routeIs('petugas.notifikasi.*')
        ? 'petugas.notifikasi'
        : 'user.notifikasi';

    $jumlahTotal = $notifikasis->total();
    $jumlahBelum = $jumlahBelumDibaca ?? 0;
    $jumlahSudah = max(0, $jumlahTotal - $jumlahBelum);

    /*
    |--------------------------------------------------------------------------
    | ICON NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    $iconNotifikasi = function ($jenis) {
        return match (strtolower($jenis ?? '')) {
            'konsultasi' => 'fas fa-comments',
            'pesan' => 'fas fa-comment-dots',
            'janjitemu', 'janji temu' => 'fas fa-calendar-check',
            'verifikasi', 'identitas' => 'fas fa-id-card',
            'testimoni' => 'fas fa-star',
            'informasi' => 'fas fa-newspaper',
            'akun' => 'fas fa-user-circle',
            default => 'fas fa-bell',
        };
    };

    /*
    |--------------------------------------------------------------------------
    | WARNA NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    $warnaNotifikasi = function ($jenis) {
        return match (strtolower($jenis ?? '')) {
            'konsultasi', 'pesan' => 'notif-green',
            'janjitemu', 'janji temu' => 'notif-blue',
            'verifikasi', 'identitas' => 'notif-orange',
            'testimoni' => 'notif-yellow',
            'informasi' => 'notif-purple',
            default => 'notif-gray',
        };
    };
@endphp

<style>
    .notif-page {
        color: #34423a;
    }

    .notif-heading {
        margin-bottom: 22px;
    }

    .notif-heading h3 {
        font-size: 23px;
        font-weight: 700;
        color: #25382e;
        margin-bottom: 5px;
    }

    .notif-heading p {
        font-size: 13px;
        color: #8a9690;
        margin: 0;
    }

    .notif-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        background: #fff;
        border: 1px solid #edf0ee;
        border-radius: 11px;
        padding: 17px;
        margin-bottom: 16px;
        min-height: 85px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, .025);
    }

    .notif-stat-icon {
        width: 45px;
        height: 45px;
        min-width: 45px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .notif-stat small {
        display: block;
        font-size: 12px;
        color: #8b9690;
        margin-bottom: 3px;
    }

    .notif-stat h4 {
        font-size: 22px;
        font-weight: 700;
        margin: 0;
        color: #35443b;
    }

    .notif-card {
        background: #fff;
        border: 1px solid #edf0ee;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0, 0, 0, .035);
    }

    .notif-toolbar {
        padding: 19px 21px;
        border-bottom: 1px solid #edf0ee;
    }

    .notif-toolbar h5 {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .notif-toolbar small {
        color: #8b9690;
    }

    .notif-search {
        position: relative;
        width: 100%;
        max-width: 330px;
    }

    .notif-search i {
        position: absolute;
        left: 13px;
        top: 12px;
        color: #98a39d;
    }

    .notif-search input {
        height: 39px;
        border-radius: 8px;
        padding-left: 37px;
        font-size: 13px;
        border: 1px solid #e6ece8;
    }

    .notif-search input:focus {
        border-color: #15966c;
        box-shadow: 0 0 0 2px rgba(21, 150, 108, .08);
    }

    .notif-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 17px;
    }

    .notif-tab {
        background: #fff;
        border: 1px solid #e8eeea;
        border-radius: 7px;
        padding: 8px 13px;
        color: #6f7b74;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .notif-tab.active,
    .notif-tab:hover {
        background: #edf8f2;
        border-color: #c5e5d3;
        color: #08744f;
    }

    .notif-tab span {
        margin-left: 4px;
        color: #99a39d;
    }

    .notif-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 19px 21px;
        border-bottom: 1px solid #f0f2f1;
        text-decoration: none !important;
        color: inherit !important;
        transition: background .2s;
        cursor: pointer;
    }

    .notif-item:last-child {
        border-bottom: none;
    }

    .notif-item:hover {
        background: #f4faf6 !important;
    }

    .notif-item.unread {
        background: #f5fbf7;
    }

    .notif-icon {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .notif-green {
        background: #e4f5ec;
        color: #0a875e;
    }

    .notif-blue {
        background: #e7f1fc;
        color: #3478bd;
    }

    .notif-orange {
        background: #fff0dc;
        color: #dd8b26;
    }

    .notif-yellow {
        background: #fff7dc;
        color: #c69a24;
    }

    .notif-purple {
        background: #f1eafd;
        color: #8660bd;
    }

    .notif-gray {
        background: #edf0ee;
        color: #68736d;
    }

    .notif-content {
        flex: 1;
        min-width: 0;
    }

    .notif-title {
        font-size: 14px;
        font-weight: 700;
        color: #35423b;
        margin-bottom: 5px;
    }

    .notif-item.unread .notif-title {
        color: #08744f;
    }

    .notif-message {
        color: #77827c;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 8px;
        overflow-wrap: anywhere;
    }

    .notif-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        color: #9aa39e;
        font-size: 11px;
    }

    .notif-type {
        background: #f0f4f1;
        border-radius: 20px;
        padding: 3px 9px;
        text-transform: capitalize;
        color: #68776e;
    }

    .notif-status {
        display: flex;
        align-items: center;
        gap: 9px;
        padding-top: 5px;
    }

    .notif-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #0a875e;
    }

    .notif-arrow {
        font-size: 12px;
        color: #aab3ad;
    }

    .notif-empty {
        text-align: center;
        padding: 65px 20px;
    }

    .notif-empty-icon {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        background: #edf7f1;
        color: #15966c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 29px;
        margin: 0 auto 17px;
    }

    .notif-empty h5 {
        font-size: 16px;
        font-weight: 700;
    }

    .notif-empty p {
        color: #929b96;
        font-size: 13px;
    }

    .notif-footer {
        padding: 15px 20px;
        border-top: 1px solid #edf0ee;
    }

    .notif-footer .pagination {
        margin-bottom: 0;
    }

    .notif-footer .page-link {
        color: #08744f;
        font-size: 12px;
    }

    .notif-footer .page-item.active .page-link {
        background: #08744f;
        border-color: #08744f;
        color: #fff;
    }

    .notif-btn-all {
        background: #08744f;
        color: #fff;
        border: none;
        border-radius: 7px;
        padding: 9px 13px;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .notif-btn-all:hover {
        color: #fff;
        background: #065d3f;
    }

    .notif-hidden {
        display: none !important;
    }

    @media(max-width: 767px) {
        .notif-heading h3 {
            font-size: 20px;
        }

        .notif-item {
            padding: 15px;
            gap: 11px;
        }

        .notif-icon {
            width: 39px;
            height: 39px;
            min-width: 39px;
        }

        .notif-toolbar {
            padding: 15px;
        }

        .notif-search {
            max-width: 100%;
        }

        .notif-footer > div {
            gap: 10px;
        }
    }
</style>

<div class="notif-page">

    {{-- HEADER --}}
    <section class="content-header">
        <div class="container-fluid">
            <div class="notif-heading">
                <h3>
                    <i class="fas fa-bell text-success mr-2"></i>
                    Notifikasi
                </h3>

                <p>
                    Pantau pemberitahuan dan aktivitas terbaru aplikasi.
                </p>
            </div>
        </div>
    </section>

    <section class="content pb-4">
        <div class="container-fluid">

            {{-- ALERT SUCCESS --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}

                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            {{-- ALERT INFO --}}
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show">
                    <i class="fas fa-info-circle mr-2"></i>
                    {{ session('info') }}

                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            {{-- STATISTIK --}}
            <div class="row">

                <div class="col-lg-4 col-md-4 col-12">
                    <div class="notif-stat">
                        <div class="notif-stat-icon"
                             style="background:#e4f5ec;color:#0a875e;">
                            <i class="fas fa-bell"></i>
                        </div>

                        <div>
                            <small>Total Notifikasi</small>
                            <h4>{{ $jumlahTotal }}</h4>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4 col-12">
                    <div class="notif-stat">
                        <div class="notif-stat-icon"
                             style="background:#fff0dc;color:#dd8b26;">
                            <i class="fas fa-envelope"></i>
                        </div>

                        <div>
                            <small>Belum Dibaca</small>
                            <h4>{{ $jumlahBelum }}</h4>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4 col-12">
                    <div class="notif-stat">
                        <div class="notif-stat-icon"
                             style="background:#e7f1fc;color:#3478bd;">
                            <i class="fas fa-envelope-open"></i>
                        </div>

                        <div>
                            <small>Sudah Dibaca</small>
                            <h4>{{ $jumlahSudah }}</h4>
                        </div>
                    </div>
                </div>

            </div>

            {{-- CARD NOTIFIKASI --}}
            <div class="notif-card">

                {{-- TOOLBAR --}}
                <div class="notif-toolbar">

                    <div class="d-flex justify-content-between align-items-center flex-wrap">

                        <div>
                            <h5>Pusat Pemberitahuan</h5>
                            <small>Semua aktivitas dan informasi akun Anda.</small>
                        </div>

                        {{-- TANDAI SEMUA DIBACA --}}
                        @if($jumlahBelum > 0)
                            <form action="{{ route($routeNotifikasi . '.bacaSemua') }}"
                                  method="POST"
                                  onsubmit="return confirm('Tandai semua notifikasi sebagai sudah dibaca?')">

                                @csrf

                                <button type="submit" class="notif-btn-all">
                                    <i class="fas fa-check-double mr-1"></i>
                                    Tandai Semua Dibaca
                                </button>
                            </form>
                        @endif

                    </div>

                    {{-- PENCARIAN --}}
                    <div class="mt-3">
                        <div class="notif-search">
                            <i class="fas fa-search"></i>

                            <input type="text"
                                   id="searchNotification"
                                   class="form-control"
                                   placeholder="Cari notifikasi...">
                        </div>
                    </div>

                    {{-- FILTER --}}
                    <div class="notif-tabs">

                        <button type="button"
                                class="notif-tab active"
                                data-filter="all">
                            Semua <span>{{ $jumlahTotal }}</span>
                        </button>

                        <button type="button"
                                class="notif-tab"
                                data-filter="unread">
                            Belum Dibaca <span>{{ $jumlahBelum }}</span>
                        </button>

                        <button type="button"
                                class="notif-tab"
                                data-filter="read">
                            Sudah Dibaca <span>{{ $jumlahSudah }}</span>
                        </button>

                    </div>

                </div>

                {{-- DAFTAR NOTIFIKASI --}}
                <div id="notificationList">

                    @forelse($notifikasis as $notifikasi)

                        @php
                            $belumDibaca = is_null($notifikasi->dibacaAt);
                            $jenis = $notifikasi->jenis ?? 'umum';

                            $judul = $notifikasi->judul ?? 'Notifikasi';
                            $pesan = $notifikasi->pesan ?? '';

                            $waktuNotifikasi = $notifikasi->created_at;
                        @endphp

                        {{-- LINK MEMBACA NOTIFIKASI --}}
                        <a href="{{ route($routeNotifikasi . '.show', $notifikasi->id) }}"
                           class="notif-item {{ $belumDibaca ? 'unread' : '' }}"
                           data-status="{{ $belumDibaca ? 'unread' : 'read' }}"
                           data-search="{{ strtolower($judul . ' ' . $pesan . ' ' . $jenis) }}">

                            {{-- ICON --}}
                            <div class="notif-icon {{ $warnaNotifikasi($jenis) }}">
                                <i class="{{ $iconNotifikasi($jenis) }}"></i>
                            </div>

                            {{-- KONTEN --}}
                            <div class="notif-content">

                                <div class="d-flex align-items-center flex-wrap mb-1">

                                    <div class="notif-title mr-2">
                                        {{ $judul }}
                                    </div>

                                    @if($belumDibaca)
                                        <span class="badge badge-success"
                                              style="font-size:9px;">
                                            BARU
                                        </span>
                                    @endif

                                </div>

                                <div class="notif-message">
                                    {{ $pesan }}
                                </div>

                                {{-- INFORMASI --}}
                                <div class="notif-meta">

                                    <span>
                                        <i class="far fa-clock mr-1"></i>

                                        {{ $waktuNotifikasi
                                            ? $waktuNotifikasi->locale('id')->translatedFormat('d F Y, H:i')
                                            : '-' }}
                                    </span>

                                    <span class="notif-type">
                                        {{ $jenis }}
                                    </span>

                                    @if(!$belumDibaca)
                                        <span>
                                            <i class="fas fa-check-double text-success mr-1"></i>
                                            Sudah dibaca
                                        </span>
                                    @endif

                                </div>

                            </div>

                            {{-- STATUS --}}
                            <div class="notif-status">

                                @if($belumDibaca)
                                    <span class="notif-dot"></span>
                                @else
                                    <i class="fas fa-chevron-right notif-arrow"></i>
                                @endif

                            </div>

                        </a>

                    @empty

                        {{-- KOSONG --}}
                        <div class="notif-empty">

                            <div class="notif-empty-icon">
                                <i class="far fa-bell-slash"></i>
                            </div>

                            <h5>Belum Ada Notifikasi</h5>

                            <p>
                                Belum ada pemberitahuan yang masuk.
                                Notifikasi baru akan muncul di sini.
                            </p>

                        </div>

                    @endforelse

                    {{-- HASIL FILTER KOSONG --}}
                    @if($notifikasis->count() > 0)
                        <div id="filterEmpty"
                             class="notif-empty notif-hidden">

                            <div class="notif-empty-icon">
                                <i class="fas fa-search"></i>
                            </div>

                            <h5>Notifikasi Tidak Ditemukan</h5>

                            <p>
                                Tidak ada notifikasi yang sesuai dengan pencarian.
                            </p>

                        </div>
                    @endif

                </div>

                {{-- PAGINATION --}}
                @if($notifikasis->hasPages())

                    <div class="notif-footer">

                        <div class="d-flex justify-content-between align-items-center flex-wrap">

                            <small class="text-muted mb-2">
                                Menampilkan
                                {{ $notifikasis->firstItem() ?? 0 }}
                                -
                                {{ $notifikasis->lastItem() ?? 0 }}
                                dari
                                {{ $notifikasis->total() }}
                                notifikasi
                            </small>

                            {{ $notifikasis->withQueryString()->links() }}

                        </div>

                    </div>

                @endif

            </div>

        </div>
    </section>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchNotification');
    const tabs = document.querySelectorAll('.notif-tab');
    const items = document.querySelectorAll('.notif-item');
    const filterEmpty = document.getElementById('filterEmpty');

    let activeFilter = 'all';

    function filterNotifications() {

        const keyword = searchInput
            ? searchInput.value.toLowerCase().trim()
            : '';

        let visibleCount = 0;

        items.forEach(function (item) {

            const status = item.dataset.status;
            const searchText = item.dataset.search || '';

            const matchStatus =
                activeFilter === 'all' ||
                activeFilter === status;

            const matchSearch =
                searchText.includes(keyword);

            const visible = matchStatus && matchSearch;

            item.classList.toggle('notif-hidden', !visible);

            if (visible) {
                visibleCount++;
            }

        });

        if (filterEmpty) {
            filterEmpty.classList.toggle(
                'notif-hidden',
                visibleCount > 0
            );
        }
    }

    // FILTER TAB
    tabs.forEach(function (tab) {

        tab.addEventListener('click', function () {

            tabs.forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');

            activeFilter = this.dataset.filter;

            filterNotifications();

        });

    });

    // PENCARIAN
    if (searchInput) {
        searchInput.addEventListener('input', filterNotifications);
    }

});
</script>
@endpush
