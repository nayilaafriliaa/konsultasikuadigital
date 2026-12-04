@extends('layouts.appuser')

@section('title', 'Detail Janji Temu')

@section('content')
@php
    $status = [
        'menunggu' => ['Menunggu', 'warning', 'clock'],
        'disetujui' => ['Disetujui', 'success', 'check-circle'],
        'ditolak' => ['Ditolak', 'danger', 'times-circle'],
        'selesai' => ['Selesai', 'primary', 'check-double'],
        'dibatalkan' => ['Dibatalkan', 'secondary', 'ban'],
    ];

    $statusData = $status[$janjiTemu->status] ?? [
        ucfirst($janjiTemu->status), 'secondary', 'info-circle'
    ];

    $masyarakat = $janjiTemu->masyarakat;
    $petugas = $janjiTemu->petugas;
    $jadwal = $janjiTemu->jadwalPetugas;

    $bolehSetujui = $janjiTemu->status === 'menunggu';
    $bolehTolak = $janjiTemu->status === 'menunggu';
    $bolehSelesai = $janjiTemu->status === 'disetujui';
    $bolehBatalkan = in_array($janjiTemu->status, ['menunggu', 'disetujui']);
@endphp

<style>
    .appointment-detail {
        --green: #087a55;
        --green-dark: #056344;
        --soft-green: #eaf6f0;
        color: #344054;
    }

    .appointment-detail .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .appointment-detail .heading-title {
        font-size: 22px;
        font-weight: 700;
        color: #263b32;
        margin: 0 0 5px;
    }

    .appointment-detail .heading-subtitle {
        font-size: 13px;
        color: #89948e;
        margin: 0;
    }

    .appointment-detail .btn-back {
        background: #fff;
        color: #52645a;
        border: 1px solid #e3eae5;
        border-radius: 8px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 600;
    }

    .appointment-detail .btn-back:hover {
        background: var(--soft-green);
        color: var(--green);
    }

    .appointment-detail .detail-card {
        background: #fff;
        border: 1px solid #e9efeb;
        border-radius: 12px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(28, 55, 40, .035);
        overflow: hidden;
    }

    .appointment-detail .card-heading {
        padding: 17px 20px;
        border-bottom: 1px solid #edf1ee;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .appointment-detail .card-heading i {
        color: var(--green);
        font-size: 16px;
    }

    .appointment-detail .card-heading h5 {
        font-size: 14px;
        font-weight: 700;
        margin: 0;
        color: #34483d;
    }

    .appointment-detail .card-content {
        padding: 20px;
    }

    .appointment-detail .appointment-code {
        font-size: 19px;
        font-weight: 700;
        color: var(--green);
        letter-spacing: .3px;
    }

    .appointment-detail .status-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .appointment-detail .status-warning {
        background: #fff5dc;
        color: #a66b00;
    }

    .appointment-detail .status-success {
        background: #e6f6ed;
        color: #16834b;
    }

    .appointment-detail .status-danger {
        background: #fdeaea;
        color: #c03939;
    }

    .appointment-detail .status-primary {
        background: #e9f1ff;
        color: #3468b5;
    }

    .appointment-detail .status-secondary {
        background: #eef0f2;
        color: #68737d;
    }

    .appointment-detail .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 25px;
    }

    .appointment-detail .info-item small {
        display: block;
        color: #929d96;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .appointment-detail .info-item strong {
        display: block;
        color: #35473d;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .appointment-detail .person-box {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .appointment-detail .person-avatar {
        width: 43px;
        height: 43px;
        min-width: 43px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--soft-green);
        color: var(--green);
        font-size: 17px;
    }

    .appointment-detail .person-name {
        font-size: 13px;
        font-weight: 700;
        color: #35473d;
        margin-bottom: 3px;
    }

    .appointment-detail .person-subtitle {
        color: #929d96;
        font-size: 11px;
    }

    .appointment-detail .purpose-box {
        background: #f8faf8;
        border: 1px solid #edf1ee;
        border-radius: 9px;
        padding: 15px;
        color: #56645b;
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .appointment-detail .note-box {
        background: #fff9e9;
        border: 1px solid #f4e8c8;
        border-radius: 9px;
        padding: 14px 15px;
        color: #82672c;
        font-size: 12px;
        line-height: 1.7;
        white-space: pre-line;
    }

    .appointment-detail .empty-note {
        color: #a0aaa3;
        font-size: 12px;
        font-style: italic;
    }

    .appointment-detail .action-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: 0;
        border-radius: 7px;
        padding: 9px 13px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .appointment-detail .btn-approve {
        background: #e6f6ed;
        color: #16834b;
    }

    .appointment-detail .btn-reject {
        background: #fdeaea;
        color: #c03939;
    }

    .appointment-detail .btn-finish {
        background: #e9f1ff;
        color: #3468b5;
    }

    .appointment-detail .btn-cancel {
        background: #eef0f2;
        color: #68737d;
    }

    .appointment-detail .action-button:hover {
        filter: brightness(.96);
    }

    .appointment-detail .action-list {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    @media(max-width: 767px) {
        .appointment-detail .info-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .appointment-detail .card-content {
            padding: 16px;
        }

        .appointment-detail .page-heading {
            align-items: flex-start;
        }
    }
</style>

<div class="appointment-detail">
    <div class="page-heading">
        <div>
            <h3 class="heading-title">Detail Janji Temu</h3>
            <p class="heading-subtitle">
                Informasi lengkap pengajuan janji temu masyarakat.
            </p>
        </div>

        <a href="{{ route('user.janjitemu.index') }}" class="btn btn-back">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    {{-- INFORMASI UTAMA --}}
    <div class="detail-card">
        <div class="card-content">
            <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 15px;">
                <div>
                    <div class="text-muted mb-1" style="font-size: 11px;">
                        KODE JANJI TEMU
                    </div>
                    <div class="appointment-code">
                        {{ $janjiTemu->kodeJanji }}
                    </div>
                    <div class="text-muted mt-1" style="font-size: 11px;">
                        Dibuat pada
                        {{ $janjiTemu->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                    </div>
                </div>

                <span class="status-label status-{{ $statusData[1] }}">
                    <i class="fas fa-{{ $statusData[2] }}"></i>
                    {{ $statusData[0] }}
                </span>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- KOLOM KIRI --}}
        <div class="col-lg-7">

            {{-- DETAIL JADWAL --}}
            <div class="detail-card">
                <div class="card-heading">
                    <i class="far fa-calendar-alt"></i>
                    <h5>Informasi Jadwal</h5>
                </div>

                <div class="card-content">
                    <div class="info-grid">
                        <div class="info-item">
                            <small>Tanggal Pertemuan</small>
                            <strong>
                                {{ $janjiTemu->tanggal?->translatedFormat('l, d F Y') ?? '-' }}
                            </strong>
                        </div>

                        <div class="info-item">
                            <small>Waktu Pertemuan</small>
                            <strong>
                                {{ $janjiTemu->jamMulai ? \Carbon\Carbon::parse($janjiTemu->jamMulai)->format('H:i') : '-' }}
                                -
                                {{ $janjiTemu->jamSelesai ? \Carbon\Carbon::parse($janjiTemu->jamSelesai)->format('H:i') : '-' }}
                                WIB
                            </strong>
                        </div>

                        <div class="info-item">
                            <small>Jadwal Petugas</small>
                            <strong>
                                {{ $jadwal->namaJadwal ?? ($jadwal->judul ?? 'Tidak terhubung dengan jadwal khusus') }}
                            </strong>
                        </div>

                        <div class="info-item">
                            <small>Petugas Penanggung Jawab</small>
                            <strong>{{ $petugas->nama ?? 'Belum ditentukan' }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KEPERLUAN --}}
            <div class="detail-card">
                <div class="card-heading">
                    <i class="fas fa-align-left"></i>
                    <h5>Keperluan Pertemuan</h5>
                </div>

                <div class="card-content">
                    <div class="purpose-box">{{ $janjiTemu->keperluan ?: 'Tidak ada keterangan keperluan.' }}</div>
                </div>
            </div>

            {{-- CATATAN --}}
            <div class="detail-card">
                <div class="card-heading">
                    <i class="far fa-sticky-note"></i>
                    <h5>Catatan Admin / Petugas</h5>
                </div>

                <div class="card-content">
                    @if($janjiTemu->catatan)
                        <div class="note-box">{{ $janjiTemu->catatan }}</div>
                    @else
                        <span class="empty-note">Belum ada catatan untuk janji temu ini.</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN --}}
        <div class="col-lg-5">

            {{-- DATA MASYARAKAT --}}
            <div class="detail-card">
                <div class="card-heading">
                    <i class="fas fa-user"></i>
                    <h5>Informasi Masyarakat</h5>
                </div>

                <div class="card-content">
                    <div class="person-box mb-4">
                        <div class="person-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <div class="person-name">
                                {{ $masyarakat->nama ?? 'Data masyarakat tidak tersedia' }}
                            </div>
                            <div class="person-subtitle">Pemohon Janji Temu</div>
                        </div>
                    </div>

                    <div class="info-grid">
                        <div class="info-item">
                            <small>Username</small>
                            <strong>{{ $masyarakat->username ?? '-' }}</strong>
                        </div>

                        <div class="info-item">
                            <small>Nomor HP</small>
                            <strong>{{ $masyarakat->noHp ?? '-' }}</strong>
                        </div>

                        <div class="info-item" style="grid-column: 1 / -1;">
                            <small>Alamat</small>
                            <strong>{{ $masyarakat->alamat ?? '-' }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TINDAKAN --}}
            <div class="detail-card">
                <div class="card-heading">
                    <i class="fas fa-tasks"></i>
                    <h5>Tindakan Janji Temu</h5>
                </div>

                <div class="card-content">
                    @if($bolehSetujui || $bolehTolak || $bolehSelesai || $bolehBatalkan)
                        <div class="action-list">

                            @if($bolehSetujui)
                                <form action="{{ route('user.janjitemu.setujui', $janjiTemu->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Setujui pengajuan janji temu ini?')">
                                    @csrf
                                    <button type="submit" class="action-button btn-approve">
                                        <i class="fas fa-check"></i> Setujui
                                    </button>
                                </form>
                            @endif

                            @if($bolehTolak)
                                <button type="button"
                                        class="action-button btn-reject"
                                        data-toggle="modal"
                                        data-target="#modalTolak">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                            @endif

                            @if($bolehSelesai)
                                <form action="{{ route('user.janjitemu.selesai', $janjiTemu->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Tandai janji temu ini sebagai selesai?')">
                                    @csrf
                                    <button type="submit" class="action-button btn-finish">
                                        <i class="fas fa-check-double"></i> Tandai Selesai
                                    </button>
                                </form>
                            @endif

                            @if($bolehBatalkan)
                                <form action="{{ route('user.janjitemu.batalkan', $janjiTemu->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Batalkan janji temu ini?')">
                                    @csrf
                                    <button type="submit" class="action-button btn-cancel">
                                        <i class="fas fa-ban"></i> Batalkan
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        <div class="text-muted" style="font-size: 12px; line-height: 1.7;">
                            <i class="fas fa-info-circle mr-1"></i>
                            Tidak ada tindakan yang dapat dilakukan karena janji temu sudah berstatus
                            <strong>{{ $statusData[0] }}</strong>.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

{{-- MODAL TOLAK --}}
@if($bolehTolak)
<div class="modal fade" id="modalTolak" tabindex="-1" role="dialog" aria-labelledby="modalTolakLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border: 0; border-radius: 12px; overflow: hidden;">
            <form action="{{ route('user.janjitemu.tolak', $janjiTemu->id) }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold" id="modalTolakLabel">
                        Tolak Janji Temu
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p class="text-muted" style="font-size: 12px;">
                        Berikan alasan penolakan agar masyarakat mengetahui alasan pengajuan tidak dapat disetujui.
                    </p>

                    <div class="form-group mb-0">
                        <label for="catatan" style="font-size: 12px;">Alasan Penolakan</label>
                        <textarea name="catatan"
                                  id="catatan"
                                  class="form-control"
                                  rows="4"
                                  maxlength="2000"
                                  placeholder="Tuliskan alasan penolakan..."
                                  required>{{ old('catatan') }}</textarea>

                        @error('catatan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-times mr-1"></i> Tolak Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection
