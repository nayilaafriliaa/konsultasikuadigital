```blade
@extends('layouts.appmasyarakat')

@section('content')

@php
    $status = $janjiTemu->status ?? 'menunggu';

    $statusList = [
        'menunggu' => ['label' => 'Menunggu', 'color' => '#b7791f', 'bg' => '#fff7e8'],
        'disetujui' => ['label' => 'Disetujui', 'color' => '#16804a', 'bg' => '#eaf7ef'],
        'ditolak' => ['label' => 'Ditolak', 'color' => '#cf4545', 'bg' => '#fff0f0'],
        'selesai' => ['label' => 'Selesai', 'color' => '#278b85', 'bg' => '#eaf8f7'],
        'dibatalkan' => ['label' => 'Dibatalkan', 'color' => '#77818a', 'bg' => '#f1f3f5'],
    ];

    $statusInfo = $statusList[$status] ?? $statusList['menunggu'];

    $tanggal = $janjiTemu->tanggal
        ? \Carbon\Carbon::parse($janjiTemu->tanggal)->translatedFormat('d F Y')
        : '-';

    $jamMulai = $janjiTemu->jamMulai
        ? substr($janjiTemu->jamMulai, 0, 5)
        : '-';

    $jamSelesai = $janjiTemu->jamSelesai
        ? substr($janjiTemu->jamSelesai, 0, 5)
        : '-';

    $petugas = $janjiTemu->petugas->nama ?? 'Belum ditentukan';

    $bolehBatalkan = in_array($status, ['menunggu', 'disetujui']);
@endphp

<style>
    .detail-janji {
        font-family: 'Poppins', sans-serif;
        color: #34483b;
        padding-bottom: 25px;
    }

    .detail-janji * {
        box-sizing: border-box;
    }

    .detail-janji .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: #6c8978;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .detail-janji .back-link:hover {
        color: #16804a;
    }

    .detail-janji .page-heading {
        margin-bottom: 22px;
    }

    .detail-janji .page-heading h3 {
        font-size: 22px;
        font-weight: 700;
        color: #28543b;
        margin-bottom: 5px;
    }

    .detail-janji .page-heading p {
        font-size: 12px;
        color: #89968d;
        margin: 0;
    }

    .detail-janji .detail-card {
        background: #fff;
        border: 1px solid #e9efeb;
        border-radius: 15px;
        padding: 22px;
        margin-bottom: 17px;
    }

    /* STATUS */
    .detail-janji .status-card {
        background: #fff;
        border: 1px solid #e9efeb;
        border-radius: 15px;
        padding: 22px;
        margin-bottom: 17px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .detail-janji .status-left {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .detail-janji .status-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 17px;
        flex-shrink: 0;
    }

    .detail-janji .status-left small {
        display: block;
        font-size: 11px;
        color: #929e95;
        margin-bottom: 4px;
    }

    .detail-janji .status-left strong {
        font-size: 14px;
        font-weight: 700;
    }

    .detail-janji .status-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
    }

    /* KODE */
    .detail-janji .code-section {
        background: #f5faf6;
        border: 1px dashed #cfe3d4;
        padding: 16px 18px;
        border-radius: 12px;
        margin-bottom: 17px;
    }

    .detail-janji .code-section small {
        color: #8b9b90;
        display: block;
        font-size: 10px;
        margin-bottom: 6px;
    }

    .detail-janji .code-section strong {
        color: #217348;
        font-size: 19px;
        letter-spacing: 1px;
        font-weight: 700;
        word-break: break-word;
    }

    /* JADWAL */
    .detail-janji .section-title {
        font-size: 14px;
        font-weight: 700;
        color: #31523d;
        margin: 0 0 18px;
    }

    .detail-janji .schedule-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 12px;
    }

    .detail-janji .schedule-item {
        padding: 15px;
        background: #f8faf9;
        border: 1px solid #eff3f0;
        border-radius: 12px;
    }

    .detail-janji .schedule-item i {
        color: #619274;
        font-size: 13px;
        margin-bottom: 11px;
        display: block;
    }

    .detail-janji .schedule-item small {
        display: block;
        color: #8c9990;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .detail-janji .schedule-item strong {
        display: block;
        color: #355341;
        font-size: 12px;
        font-weight: 600;
    }

    /* DETAIL */
    .detail-janji .detail-row {
        display: flex;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #f0f3f1;
    }

    .detail-janji .detail-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .detail-janji .detail-row:first-of-type {
        padding-top: 0;
    }

    .detail-janji .row-icon {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        background: #f1f7f3;
        color: #578267;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    .detail-janji .row-info {
        min-width: 0;
        flex: 1;
    }

    .detail-janji .row-info small {
        display: block;
        font-size: 10px;
        color: #929e96;
        margin-bottom: 5px;
    }

    .detail-janji .row-info strong {
        display: block;
        font-size: 12px;
        color: #42574a;
        font-weight: 600;
        line-height: 1.8;
        word-break: break-word;
    }

    .detail-janji .purpose-text {
        font-size: 12px;
        line-height: 1.9;
        color: #65736a;
        background: #f8faf9;
        border-radius: 11px;
        padding: 15px;
        white-space: pre-line;
        word-break: break-word;
    }

    /* CATATAN */
    .detail-janji .note-box {
        font-size: 12px;
        color: #64736a;
        line-height: 1.8;
        white-space: pre-line;
        padding: 14px 16px;
        background: #fff8ed;
        border: 1px solid #f4e6d0;
        border-radius: 11px;
    }

    /* FOOTER */
    .detail-janji .detail-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 5px;
    }

    .detail-janji .btn-back {
        padding: 10px 17px;
        background: #f0f6f2;
        color: #427152;
        border: 1px solid #e4eee7;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
    }

    .detail-janji .btn-cancel {
        padding: 10px 17px;
        background: #fff;
        color: #cb5555;
        border: 1px solid #f0dada;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
    }

    .detail-janji .btn-back:hover {
        background: #e7f1e9;
        color: #28633c;
    }

    .detail-janji .btn-cancel:hover {
        background: #fff5f5;
    }

    @media(max-width: 650px) {
        .detail-janji .detail-card,
        .detail-janji .status-card {
            padding: 16px;
        }

        .detail-janji .schedule-grid {
            grid-template-columns: 1fr;
            gap: 9px;
        }

        .detail-janji .schedule-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .detail-janji .schedule-item i {
            margin: 0;
            width: 20px;
            text-align: center;
        }

        .detail-janji .schedule-item small {
            margin-bottom: 3px;
        }

        .detail-janji .page-heading h3 {
            font-size: 19px;
        }

        .detail-janji .detail-footer {
            flex-direction: column;
            align-items: stretch;
        }

        .detail-janji .btn-back,
        .detail-janji .btn-cancel {
            width: 100%;
            text-align: center;
            justify-content: center;
        }

        .detail-janji .detail-footer form {
            width: 100%;
        }
    }
</style>

<div class="detail-janji">

    {{-- KEMBALI --}}
    <a href="{{ route('janjiTemu.masyarakat.index') }}" class="back-link">
        <i class="fas fa-arrow-left"></i>
        Riwayat Janji Temu
    </a>

    {{-- HEADER --}}
    <div class="page-heading">
        <h3>Detail Janji Temu</h3>
        <p>Informasi pengajuan janji temu Anda.</p>
    </div>

    {{-- STATUS --}}
    <div class="status-card">

        <div class="status-left">
            <div class="status-icon"
                 style="color:{{ $statusInfo['color'] }}; background:{{ $statusInfo['bg'] }};">
                <i class="fas fa-calendar-check"></i>
            </div>

            <div>
                <small>Status Pengajuan</small>
                <strong style="color:{{ $statusInfo['color'] }};">
                    {{ $statusInfo['label'] }}
                </strong>
            </div>
        </div>

        <span class="status-badge"
              style="color:{{ $statusInfo['color'] }}; background:{{ $statusInfo['bg'] }};">
            {{ ucfirst($status) }}
        </span>

    </div>

    {{-- KODE JANJI --}}
    <div class="code-section">
        <small>KODE JANJI TEMU</small>
        <strong>{{ $janjiTemu->kodeJanji }}</strong>
    </div>

    {{-- JADWAL --}}
    <div class="detail-card">

        <h4 class="section-title">
            <i class="fas fa-calendar-alt mr-2" style="color:#57906a;"></i>
            Jadwal Pertemuan
        </h4>

        <div class="schedule-grid">

            <div class="schedule-item">
                <i class="fas fa-calendar-day"></i>
                <div>
                    <small>Tanggal</small>
                    <strong>{{ $tanggal }}</strong>
                </div>
            </div>

            <div class="schedule-item">
                <i class="fas fa-clock"></i>
                <div>
                    <small>Jam Mulai</small>
                    <strong>{{ $jamMulai }}</strong>
                </div>
            </div>

            <div class="schedule-item">
                <i class="fas fa-clock"></i>
                <div>
                    <small>Jam Selesai</small>
                    <strong>{{ $jamSelesai }}</strong>
                </div>
            </div>

        </div>
    </div>

    {{-- KEPERLUAN --}}
    <div class="detail-card">

        <h4 class="section-title">
            <i class="fas fa-file-alt mr-2" style="color:#57906a;"></i>
            Keperluan
        </h4>

        <div class="purpose-text">
            {{ $janjiTemu->keperluan }}
        </div>

    </div>

    {{-- PETUGAS --}}
    <div class="detail-card">

        <h4 class="section-title">
            <i class="fas fa-user-tie mr-2" style="color:#57906a;"></i>
            Petugas
        </h4>

        <div class="detail-row">
            <div class="row-icon">
                <i class="fas fa-user"></i>
            </div>

            <div class="row-info">
                <small>Petugas yang menangani</small>
                <strong>{{ $petugas }}</strong>
            </div>
        </div>

    </div>

    {{-- CATATAN --}}
    @if($janjiTemu->catatan)
        <div class="detail-card">

            <h4 class="section-title">
                <i class="fas fa-comment-alt mr-2" style="color:#c18a40;"></i>
                Catatan
            </h4>

            <div class="note-box">
                {{ $janjiTemu->catatan }}
            </div>

        </div>
    @endif

    {{-- TANGGAL PENGAJUAN --}}
    <div class="detail-card">

        <div class="detail-row">
            <div class="row-icon">
                <i class="fas fa-history"></i>
            </div>

            <div class="row-info">
                <small>Tanggal pengajuan dibuat</small>
                <strong>
                    {{ $janjiTemu->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                </strong>
            </div>
        </div>

    </div>

    {{-- ACTION --}}
    <div class="detail-footer">

        <a href="{{ route('janjiTemu.masyarakat.index') }}" class="btn-back">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali
        </a>

        @if($bolehBatalkan)
            <form action="{{ route('janjiTemu.masyarakat.batalkan', $janjiTemu->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin membatalkan janji temu ini?')">
                @csrf

                <button type="submit" class="btn-cancel">
                    <i class="fas fa-times mr-1"></i>
                    Batalkan Janji
                </button>
            </form>
        @endif

    </div>

</div>

@endsection
