
@extends('layouts.appuser')

@section('title', 'Detail Verifikasi Identitas')

@section('content')

<style>
    .identity-show {
        --green: #087a55;
        --green-dark: #075d42;
        --green-light: #eaf6f0;
        --border: #e6ede8;

        width: 100%;
        padding: 22px 25px 30px;
        box-sizing: border-box;
        color: #34483d;
    }

    .identity-show *,
    .identity-show *::before,
    .identity-show *::after {
        box-sizing: border-box;
    }

    /* HEADER */

    .identity-show-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .identity-show-header h4 {
        font-size: 22px;
        font-weight: 700;
        color: #263b32;
        margin: 0 0 6px;
    }

    .identity-show-header p {
        color: #89958e;
        font-size: 13px;
        margin: 0;
    }

    .identity-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border: 1px solid var(--border);
        border-radius: 7px;
        color: #64746a;
        background: white;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
    }

    .identity-back:hover {
        background: var(--green-light);
        color: var(--green);
    }

    /* CARD */

    .identity-detail-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        margin-bottom: 20px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(30, 60, 45, .035);
    }

    .identity-card-heading {
        padding: 17px 20px;
        border-bottom: 1px solid #edf1ee;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .identity-card-heading i {
        color: var(--green);
        font-size: 16px;
    }

    .identity-card-heading h5 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #35483d;
    }

    .identity-card-body {
        padding: 20px;
    }

    /* STATUS */

    .identity-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-menunggu {
        background: #fff5df;
        color: #a87514;
    }

    .status-terverifikasi {
        background: #e5f5ed;
        color: #087a55;
    }

    .status-ditolak {
        background: #fdeaea;
        color: #c33d3d;
    }

    /* PHOTO */

    .identity-photo-wrapper {
        background: #f7faf8;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 12px;
        text-align: center;
    }

    .identity-photo-large {
        display: block;
        width: 100%;
        max-height: 420px;
        object-fit: contain;
        border-radius: 6px;
        background: #f1f4f2;
    }

    .identity-photo-caption {
        margin-top: 10px;
        font-size: 11px;
        color: #89958e;
    }

    /* DATA */

    .identity-data-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px 25px;
    }

    .identity-data-item {
        min-width: 0;
    }

    .identity-data-label {
        display: block;
        margin-bottom: 6px;
        color: #929e96;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .35px;
    }

    .identity-data-value {
        color: #35483d;
        font-size: 13px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .identity-data-item.full {
        grid-column: 1 / -1;
    }

    .identity-divider {
        border-top: 1px solid #edf1ee;
        margin: 20px 0;
    }

    /* PENGAJU */

    .identity-person {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .identity-person-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 50%;
        background: var(--green-light);
        color: var(--green);
        font-size: 17px;
    }

    .identity-person-name {
        font-size: 14px;
        font-weight: 700;
        color: #35483d;
        margin-bottom: 3px;
    }

    .identity-person-sub {
        font-size: 12px;
        color: #929e96;
    }

    /* CATATAN */

    .identity-note {
        padding: 13px 15px;
        border-radius: 8px;
        background: #fff8e9;
        border: 1px solid #f4e7c9;
        color: #80652f;
        font-size: 13px;
        line-height: 1.6;
    }

    .identity-note-danger {
        background: #fff1f1;
        border-color: #f4dddd;
        color: #a94444;
    }

    /* ACTION */

    .identity-action {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding: 18px 20px;
        border-top: 1px solid #edf1ee;
    }

    .identity-action .btn {
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 16px;
    }

    .identity-btn-approve {
        background: var(--green);
        border-color: var(--green);
        color: #fff;
    }

    .identity-btn-approve:hover {
        background: var(--green-dark);
        border-color: var(--green-dark);
        color: #fff;
    }

    .identity-btn-reject {
        background: #fff;
        border: 1px solid #e5baba;
        color: #c33d3d;
    }

    .identity-btn-reject:hover {
        background: #fdeaea;
        color: #a52f2f;
    }

    .identity-btn-disabled {
        background: #f2f5f3;
        color: #87948b;
        border: 1px solid #e4ebe6;
        cursor: not-allowed;
    }

    /* MODAL */

    .identity-modal .modal-content {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
    }

    .identity-modal .modal-header {
        background: #fff;
        border-bottom: 1px solid var(--border);
    }

    .identity-modal .modal-title {
        font-size: 16px;
        font-weight: 700;
        color: #35483d;
    }

    .identity-modal label {
        font-size: 13px;
        font-weight: 600;
        color: #536359;
    }

    .identity-modal textarea {
        border-radius: 7px;
        font-size: 13px;
    }

    @media (max-width: 767.98px) {
        .identity-show {
            padding: 15px;
        }

        .identity-data-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .identity-card-body {
            padding: 16px;
        }

        .identity-photo-large {
            max-height: 300px;
        }
    }
</style>

@php
    $statusClass = [
        'menunggu' => 'status-menunggu',
        'terverifikasi' => 'status-terverifikasi',
        'ditolak' => 'status-ditolak',
    ][$verifikasi->status] ?? 'status-menunggu';

    $statusIcon = [
        'menunggu' => 'fa-clock',
        'terverifikasi' => 'fa-check-circle',
        'ditolak' => 'fa-times-circle',
    ][$verifikasi->status] ?? 'fa-info-circle';
@endphp

<div class="identity-show">

    {{-- HEADER --}}
    <div class="identity-show-header">
        <div>
            <h4>Detail Verifikasi Identitas</h4>
            <p>Periksa dokumen dan informasi identitas masyarakat.</p>
        </div>

        <a href="{{ route('user.verifikasi.index') }}" class="identity-back">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="row">

        {{-- KOLOM KIRI --}}
        <div class="col-lg-5">

            {{-- FOTO KTP --}}
            <div class="identity-detail-card">

                <div class="identity-card-heading">
                    <i class="fas fa-image"></i>
                    <h5>Dokumen KTP</h5>
                </div>

                <div class="identity-card-body">

                    <div class="identity-photo-wrapper">

                        @if($verifikasi->fotoKtp)
                            <a href="{{ asset('storage/' . $verifikasi->fotoKtp) }}"
                               target="_blank">
                                <img
                                    src="{{ asset('storage/' . $verifikasi->fotoKtp) }}"
                                    alt="Foto KTP"
                                    class="identity-photo-large"
                                >
                            </a>
                        @else
                            <div class="py-5 text-muted">
                                <i class="fas fa-image fa-3x mb-3"></i>
                                <p>Foto KTP tidak tersedia.</p>
                            </div>
                        @endif

                        <div class="identity-photo-caption">
                            Klik foto untuk melihat ukuran penuh.
                        </div>

                    </div>

                    <div class="identity-divider"></div>

                    <div class="identity-data-item">
                        <span class="identity-data-label">Status Verifikasi</span>

                        <span class="identity-status {{ $statusClass }}">
                            <i class="fas {{ $statusIcon }}"></i>
                            {{ ucfirst($verifikasi->status) }}
                        </span>
                    </div>

                    <div class="identity-divider"></div>

                    <div class="identity-data-grid">

                        <div class="identity-data-item">
                            <span class="identity-data-label">Tanggal Pengajuan</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->created_at?->format('d M Y, H:i') ?? '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">Tanggal Verifikasi</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->diverifikasiAt
                                    ? \Carbon\Carbon::parse($verifikasi->diverifikasiAt)->format('d M Y, H:i')
                                    : '-' }}
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- INFORMASI PENGAJU --}}
            <div class="identity-detail-card">

                <div class="identity-card-heading">
                    <i class="fas fa-user"></i>
                    <h5>Informasi Pemohon</h5>
                </div>

                <div class="identity-card-body">

                    <div class="identity-person">

                        <div class="identity-person-icon">
                            <i class="fas fa-user"></i>
                        </div>

                        <div>
                            <div class="identity-person-name">
                                {{ $verifikasi->masyarakat->nama ?? '-' }}
                            </div>

                            <div class="identity-person-sub">
                                {{ $verifikasi->masyarakat->username ?? 'Akun masyarakat' }}
                            </div>
                        </div>

                    </div>

                    <div class="identity-divider"></div>

                    <div class="identity-data-grid">

                        <div class="identity-data-item">
                            <span class="identity-data-label">Nomor HP</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->masyarakat->noHp ?? '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">Alamat Akun</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->masyarakat->alamat ?? '-' }}
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </div>

        {{-- KOLOM KANAN --}}
        <div class="col-lg-7">

            {{-- DATA IDENTITAS --}}
            <div class="identity-detail-card">

                <div class="identity-card-heading">
                    <i class="fas fa-id-card"></i>
                    <h5>Data Identitas KTP</h5>
                </div>

                <div class="identity-card-body">

                    <div class="identity-data-grid">

                        <div class="identity-data-item full">
                            <span class="identity-data-label">Nomor Induk Kependudukan</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->nik ?: 'Belum terbaca' }}
                            </div>
                        </div>

                        <div class="identity-data-item full">
                            <span class="identity-data-label">Nama Lengkap</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->namaKtp ?: 'Belum terbaca' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">Tempat Lahir</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->tempatLahir ?: '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">Tanggal Lahir</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->tanggalLahir
                                    ? \Carbon\Carbon::parse($verifikasi->tanggalLahir)->format('d M Y')
                                    : '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">Jenis Kelamin</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->jenisKelamin ?: '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">Golongan Darah</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->golDarah ?: '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item full">
                            <span class="identity-data-label">Alamat</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->alamatKtp ?: '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">RT / RW</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->rtRw ?: '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">Kelurahan / Desa</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->kelDesa ?: '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">Kecamatan</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->kecamatan ?: '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">Kabupaten / Kota</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->kabupatenKota ?: '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">Provinsi</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->provinsi ?: '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">Agama</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->agama ?: '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">Status Perkawinan</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->statusPerkawinan ?: '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">Pekerjaan</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->pekerjaan ?: '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item">
                            <span class="identity-data-label">Kewarganegaraan</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->kewarganegaraan ?: '-' }}
                            </div>
                        </div>

                        <div class="identity-data-item full">
                            <span class="identity-data-label">Berlaku Hingga</span>
                            <div class="identity-data-value">
                                {{ $verifikasi->berlakuHingga ?: '-' }}
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- CATATAN --}}
            @if($verifikasi->catatan)
                <div class="identity-detail-card">

                    <div class="identity-card-heading">
                        <i class="fas fa-comment-alt"></i>
                        <h5>Catatan Verifikasi</h5>
                    </div>

                    <div class="identity-card-body">
                        <div class="identity-note {{ $verifikasi->status === 'ditolak' ? 'identity-note-danger' : '' }}">
                            {{ $verifikasi->catatan }}
                        </div>
                    </div>

                </div>
            @endif

        </div>
    </div>

    {{-- AKSI VERIFIKASI --}}
    <div class="identity-detail-card">

        <div class="identity-card-heading">
            <i class="fas fa-tasks"></i>
            <h5>Tindakan Verifikasi</h5>
        </div>

        @if($verifikasi->status === 'menunggu')

            <div class="identity-action">

                <form action="{{ route('user.verifikasi.setujui', $verifikasi->id) }}"
                      method="POST"
                      onsubmit="return confirm('Apakah Anda yakin ingin menyetujui verifikasi identitas ini?')">
                    @csrf

                    <button type="submit" class="btn identity-btn-approve">
                        <i class="fas fa-check-circle mr-1"></i>
                        Setujui Verifikasi
                    </button>
                </form>

                <button type="button"
                        class="btn identity-btn-reject"
                        data-toggle="modal"
                        data-target="#modalTolak">
                    <i class="fas fa-times-circle mr-1"></i>
                    Tolak Verifikasi
                </button>

            </div>

        @elseif($verifikasi->status === 'terverifikasi')

            <div class="identity-action">
                <button type="button" class="btn identity-btn-disabled" disabled>
                    <i class="fas fa-check-circle mr-1"></i>
                    Identitas Telah Terverifikasi
                </button>
            </div>

        @elseif($verifikasi->status === 'ditolak')

            <div class="identity-action">
                <button type="button" class="btn identity-btn-disabled" disabled>
                    <i class="fas fa-times-circle mr-1"></i>
                    Pengajuan Telah Ditolak
                </button>
            </div>

        @endif

    </div>

</div>

{{-- MODAL TOLAK --}}
@if($verifikasi->status === 'menunggu')
<div class="modal fade identity-modal" id="modalTolak" tabindex="-1" role="dialog">

    <div class="modal-dialog modal-dialog-centered" role="document">

        <div class="modal-content">

            <form action="{{ route('user.verifikasi.tolak', $verifikasi->id) }}"
                  method="POST">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-circle text-danger mr-2"></i>
                        Tolak Verifikasi Identitas
                    </h5>

                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <p class="text-muted" style="font-size:13px;">
                        Berikan alasan penolakan agar masyarakat mengetahui bagian
                        identitas yang perlu diperbaiki.
                    </p>

                    <div class="form-group mb-0">
                        <label for="catatan">Alasan Penolakan</label>

                        <textarea
                            name="catatan"
                            id="catatan"
                            rows="4"
                            class="form-control @error('catatan') is-invalid @enderror"
                            placeholder="Tuliskan alasan penolakan..."
                            required
                        >{{ old('catatan') }}</textarea>

                        @error('catatan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light"
                            data-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times-circle mr-1"></i>
                        Konfirmasi Penolakan
                    </button>
                </div>

            </form>

        </div>

    </div>
</div>
@endif

@endsection

@if($verifikasi->status === 'menunggu' && $errors->has('catatan'))
    @push('scripts')
        <script>
            $(function () {
                $('#modalTolak').modal('show');
            });
        </script>
    @endpush
@endif
