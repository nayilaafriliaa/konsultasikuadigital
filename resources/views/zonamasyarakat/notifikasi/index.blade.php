
@extends('layouts.appmasyarakat')

@section('title', 'Notifikasi')

@section('content')

@php
    $totalNotifikasi = $notifikasis->total();
    $belumDibaca = $jumlahBelumDibaca ?? 0;
    $sudahDibaca = max(0, $totalNotifikasi - $belumDibaca);
@endphp

<style>
    .notif-page {
        padding: 8px 0 30px;
        color: #263b32;
    }

    .notif-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .notif-heading-left {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .notif-heading-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #e5f5ec;
        color: #087b50;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .notif-heading h3 {
        margin: 0;
        font-size: 21px;
        font-weight: 700;
        color: #173c2c;
    }

    .notif-heading p {
        margin: 5px 0 0;
        color: #87958d;
        font-size: 12px;
    }

    .notif-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 13px;
        border: 1px solid #e3ebe6;
        border-radius: 9px;
        color: #52665b;
        background: #fff;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .notif-back:hover {
        color: #087b50;
        border-color: #b9ddc9;
        background: #f5fbf7;
        text-decoration: none;
    }

    .notif-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .notif-summary-card {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 17px;
        background: #fff;
        border: 1px solid #e7eee9;
        border-radius: 13px;
        min-width: 0;
        box-shadow: 0 3px 12px rgba(20, 60, 40, .025);
    }

    .notif-summary-icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .notif-summary-icon.total {
        background: #e8f5ed;
        color: #087b50;
    }

    .notif-summary-icon.unread {
        background: #fff4df;
        color: #d58b21;
    }

    .notif-summary-icon.read {
        background: #edf3ff;
        color: #5481c5;
    }

    .notif-summary-label {
        display: block;
        color: #87958d;
        font-size: 11px;
        margin-bottom: 3px;
    }

    .notif-summary-number {
        display: block;
        color: #183d2d;
        font-size: 21px;
        font-weight: 700;
        line-height: 1.2;
    }

    .notif-panel {
        background: #fff;
        border: 1px solid #e7eee9;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(20, 60, 40, .025);
    }

    .notif-panel-header {
        padding: 17px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid #edf1ee;
    }

    .notif-panel-title {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        color: #244533;
    }

    .notif-panel-subtitle {
        margin: 4px 0 0;
        font-size: 11px;
        color: #98a39c;
    }

    .notif-read-all {
        border: 0;
        background: #eaf6ef;
        color: #087b50;
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .notif-read-all:hover {
        background: #d8eddf;
    }

    .notif-item {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 17px 20px;
        border-bottom: 1px solid #f0f3f1;
        transition: .2s;
    }

    .notif-item:last-child {
        border-bottom: 0;
    }

    .notif-item:hover {
        background: #fbfdfb;
    }

    .notif-item.unread {
        background: #f7fbf8;
        border-left: 3px solid #0a8758;
        padding-left: 17px;
    }

    .notif-item-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .notif-item-icon.konsultasi {
        background: #e9f5ee;
        color: #087b50;
    }

    .notif-item-icon.janji {
        background: #fff4e4;
        color: #d18b29;
    }

    .notif-item-icon.identitas {
        background: #edf2ff;
        color: #617ec2;
    }

    .notif-item-icon.sistem {
        background: #f2edff;
        color: #8668bd;
    }

    .notif-item-icon.lainnya {
        background: #f0f3f1;
        color: #75847a;
    }

    .notif-item-content {
        flex: 1;
        min-width: 0;
    }

    .notif-item-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
    }

    .notif-item-title {
        margin: 0;
        color: #284535;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.5;
    }

    .notif-category {
        display: inline-flex;
        align-items: center;
        padding: 4px 9px;
        border-radius: 20px;
        background: #edf6f0;
        color: #087b50;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .notif-unread-label {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 4px;
        color: #0a8758;
        font-size: 10px;
        font-weight: 600;
    }

    .notif-unread-label span {
        width: 6px;
        height: 6px;
        background: #0a8758;
        border-radius: 50%;
    }

    .notif-message {
        margin: 8px 0;
        color: #75847b;
        font-size: 12px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .notif-time {
        color: #a0aaa3;
        font-size: 10px;
    }

    .notif-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 11px;
    }

    .notif-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 30px;
        padding: 6px 10px;
        border: 1px solid #e3ebe6;
        border-radius: 7px;
        background: #fff;
        color: #63756a;
        font-size: 10px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .notif-action:hover {
        color: #087b50;
        background: #f0f8f3;
        border-color: #c5e2d0;
        text-decoration: none;
    }

    .notif-action.open {
        background: #eaf6ef;
        border-color: #d7ecdf;
        color: #087b50;
    }

    .notif-action.done {
        background: #f0f8f3;
        border-color: #d9eadf;
        color: #32835d;
        cursor: default;
    }

    .notif-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .notif-empty-icon {
        width: 66px;
        height: 66px;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        background: #edf7f0;
        color: #6eaa83;
        font-size: 25px;
    }

    .notif-empty h4 {
        margin: 0 0 7px;
        color: #31523e;
        font-size: 15px;
        font-weight: 700;
    }

    .notif-empty p {
        max-width: 340px;
        margin: 0 auto;
        color: #94a198;
        font-size: 11px;
        line-height: 1.7;
    }

    .notif-pagination {
        display: flex;
        justify-content: center;
        padding: 15px;
    }

    .notif-pagination .pagination {
        margin: 0;
    }

    .notif-alert {
        border-radius: 9px;
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .notif-heading {
            align-items: flex-start;
        }

        .notif-heading h3 {
            font-size: 18px;
        }

        .notif-summary {
            grid-template-columns: 1fr;
            gap: 9px;
        }

        .notif-summary-card {
            padding: 13px;
        }

        .notif-panel-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .notif-item {
            padding: 14px;
            gap: 10px;
        }

        .notif-item.unread {
            padding-left: 11px;
        }

        .notif-item-icon {
            width: 37px;
            height: 37px;
            min-width: 37px;
        }

        .notif-item-top {
            flex-direction: column;
            gap: 5px;
        }
    }

    @media (max-width: 420px) {
        .notif-back {
            padding: 8px 10px;
            font-size: 10px;
        }

        .notif-heading-icon {
            width: 42px;
            height: 42px;
        }

        .notif-heading p {
            max-width: 210px;
            line-height: 1.5;
        }
    }
</style>

<div class="notif-page">

    <div class="notif-heading">
        <div class="notif-heading-left">
            <div class="notif-heading-icon">
                <i class="fas fa-bell"></i>
            </div>

            <div>
                <h3>Notifikasi</h3>
                <p>Informasi terbaru mengenai aktivitas akun Anda.</p>
            </div>
        </div>

        <a href="{{ route('dashboard.masyarakat') }}" class="notif-back">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success notif-alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger notif-alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="notif-summary">
        <div class="notif-summary-card">
            <div class="notif-summary-icon total">
                <i class="fas fa-bell"></i>
            </div>
            <div>
                <span class="notif-summary-label">Total Notifikasi</span>
                <strong class="notif-summary-number">{{ $totalNotifikasi }}</strong>
            </div>
        </div>

        <div class="notif-summary-card">
            <div class="notif-summary-icon unread">
                <i class="fas fa-envelope"></i>
            </div>
            <div>
                <span class="notif-summary-label">Belum Dibaca</span>
                <strong class="notif-summary-number">{{ $belumDibaca }}</strong>
            </div>
        </div>

        <div class="notif-summary-card">
            <div class="notif-summary-icon read">
                <i class="fas fa-envelope-open"></i>
            </div>
            <div>
                <span class="notif-summary-label">Sudah Dibaca</span>
                <strong class="notif-summary-number">{{ $sudahDibaca }}</strong>
            </div>
        </div>
    </div>

    <div class="notif-panel">

        <div class="notif-panel-header">
            <div>
                <h4 class="notif-panel-title">Semua Notifikasi</h4>
                <p class="notif-panel-subtitle">
                    Pemberitahuan dan informasi untuk akun Anda.
                </p>
            </div>

            @if($belumDibaca > 0)
                <form
                    action="{{ route('masyarakat.notifikasi.bacaSemua') }}"
                    method="POST"
                    onsubmit="return confirm('Tandai semua notifikasi sebagai sudah dibaca?')"
                >
                    @csrf
                    <button type="submit" class="notif-read-all">
                        <i class="fas fa-check-double mr-1"></i>
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>

        @forelse($notifikasis as $item)

            @php
                $jenis = strtolower($item->jenis ?? 'lainnya');

                $kategori = match($jenis) {
                    'konsultasi' => [
                        'icon' => 'fa-comments',
                        'label' => 'Konsultasi',
                        'class' => 'konsultasi'
                    ],
                    'janji_temu', 'janjitemu' => [
                        'icon' => 'fa-calendar-check',
                        'label' => 'Janji Temu',
                        'class' => 'janji'
                    ],
                    'identitas', 'verifikasi_identitas' => [
                        'icon' => 'fa-id-card',
                        'label' => 'Identitas',
                        'class' => 'identitas'
                    ],
                    'sistem' => [
                        'icon' => 'fa-cog',
                        'label' => 'Sistem',
                        'class' => 'sistem'
                    ],
                    default => [
                        'icon' => 'fa-bell',
                        'label' => 'Lainnya',
                        'class' => 'lainnya'
                    ]
                };

                $itemSudahDibaca = !is_null($item->dibacaAt);
            @endphp

            <div class="notif-item {{ !$itemSudahDibaca ? 'unread' : '' }}">

                <div class="notif-item-icon {{ $kategori['class'] }}">
                    <i class="fas {{ $kategori['icon'] }}"></i>
                </div>

                <div class="notif-item-content">

                    <div class="notif-item-top">
                        <div>
                            <h5 class="notif-item-title">{{ $item->judul }}</h5>

                            @if(!$itemSudahDibaca)
                                <span class="notif-unread-label">
                                    <span></span>
                                    Belum dibaca
                                </span>
                            @endif
                        </div>

                        <span class="notif-category">
                            {{ $kategori['label'] }}
                        </span>
                    </div>

                    <p class="notif-message">{{ $item->pesan }}</p>

                    <div class="notif-time">
                        <i class="far fa-clock mr-1"></i>
                        @if($item->created_at)
                            {{ $item->created_at->format('d M Y, H:i') }} WIB
                        @endif
                    </div>

                    <div class="notif-actions">

                        <a
                            href="{{ route('masyarakat.notifikasi.show', $item->id) }}"
                            class="notif-action open"
                        >
                            <i class="fas fa-eye"></i>
                            Buka
                        </a>

                        @if(!$itemSudahDibaca)
                            <form
                                action="{{ route('masyarakat.notifikasi.dibaca', $item->id) }}"
                                method="POST"
                            >
                                @csrf
                                <button type="submit" class="notif-action">
                                    <i class="fas fa-check"></i>
                                    Tandai Dibaca
                                </button>
                            </form>
                        @else
                            <span class="notif-action done">
                                <i class="fas fa-check-circle"></i>
                                Sudah Dibaca
                            </span>
                        @endif

                    </div>
                </div>
            </div>

        @empty

            <div class="notif-empty">
                <div class="notif-empty-icon">
                    <i class="far fa-bell-slash"></i>
                </div>

                <h4>Belum Ada Notifikasi</h4>

                <p>
                    Saat ini belum ada pemberitahuan untuk akun Anda.
                    Notifikasi akan muncul di sini ketika tersedia.
                </p>
            </div>

        @endforelse

        @if($notifikasis->hasPages())
            <div class="notif-pagination">
                {{ $notifikasis->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
