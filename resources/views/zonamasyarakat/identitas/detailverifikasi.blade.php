
@extends('layouts.appmasyarakat')

@section('title', 'Detail Verifikasi Identitas')

@section('content')

@php
    use Illuminate\Support\Facades\Storage;

    $fotoKtp = $verifikasi->fotoKtp
        ? Storage::disk('public')->url($verifikasi->fotoKtp)
        : null;

    $status = $verifikasi->status ?? 'menunggu';

    $statusLabel = [
        'menunggu' => 'Menunggu Verifikasi',
        'terverifikasi' => 'Terverifikasi',
        'ditolak' => 'Ditolak',
    ][$status] ?? ucfirst($status);

    $statusClass = [
        'menunggu' => 'status-menunggu',
        'terverifikasi' => 'status-terverifikasi',
        'ditolak' => 'status-ditolak',
    ][$status] ?? 'status-menunggu';
@endphp

<style>
    .detail-verifikasi {
        padding: 24px;
        color: #344054;
        width: 100%;
    }

    .detail-verifikasi .page-heading {
        margin-bottom: 24px;
    }

    .detail-verifikasi .page-heading h4 {
        font-size: 21px;
        font-weight: 700;
        color: #26352d;
        margin-bottom: 6px;
    }

    .detail-verifikasi .page-heading p {
        font-size: 13px;
        color: #87918b;
        margin: 0;
    }

    .detail-verifikasi .back-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #68766e;
        font-size: 13px;
        text-decoration: none;
        margin-bottom: 18px;
    }

    .detail-verifikasi .back-link:hover {
        color: #087a55;
    }

    .detail-section {
        background: #fff;
        border: 1px solid #e8ece9;
        border-radius: 9px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .detail-section-header {
        padding: 17px 20px;
        border-bottom: 1px solid #edf0ee;
    }

    .detail-section-header h5 {
        margin: 0;
        color: #34483d;
        font-size: 14px;
        font-weight: 700;
    }

    .detail-section-body {
        padding: 20px;
    }

    .status-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .status-label {
        font-size: 13px;
        color: #78847c;
        margin-bottom: 5px;
    }

    .status-value {
        font-size: 16px;
        font-weight: 700;
        color: #34483d;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-menunggu {
        background: #fff5df;
        color: #a87514;
    }

    .status-terverifikasi {
        background: #e8f5ed;
        color: #168052;
    }

    .status-ditolak {
        background: #fdecec;
        color: #c43d3d;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        column-gap: 35px;
    }

    .detail-item {
        padding: 13px 0;
        border-bottom: 1px solid #f0f2f0;
        min-width: 0;
    }

    .detail-item.full {
        grid-column: 1 / -1;
    }

    .detail-item:last-child {
        border-bottom: 0;
    }

    .detail-item label {
        display: block;
        color: #89948d;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .detail-item p {
        margin: 0;
        color: #34483d;
        font-size: 13px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .ktp-preview {
        width: 100%;
        max-width: 520px;
        border: 1px solid #e5eae6;
        border-radius: 7px;
        padding: 5px;
        background: #fff;
    }

    .ktp-preview img {
        width: 100%;
        max-height: 330px;
        object-fit: contain;
        display: block;
        border-radius: 4px;
    }

    .ktp-link {
        display: inline-block;
        margin-top: 10px;
        font-size: 12px;
        color: #087a55;
        text-decoration: none;
    }

    .ktp-link:hover {
        text-decoration: underline;
    }

    .ktp-empty {
        padding: 35px;
        text-align: center;
        color: #98a39b;
        background: #f8faf8;
        border: 1px dashed #dce4de;
        border-radius: 7px;
        max-width: 520px;
    }

    .catatan-penolakan {
        padding: 15px 17px;
        border: 1px solid #f1d4d4;
        border-left: 3px solid #cf4545;
        border-radius: 5px;
        background: #fffafa;
    }

    .catatan-penolakan h6 {
        color: #b83e3e;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .catatan-penolakan p {
        color: #5e5555;
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
        white-space: pre-line;
    }

    .detail-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
    }

    .btn-kembali {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border: 1px solid #dfe5e1;
        border-radius: 6px;
        color: #526158;
        background: #fff;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-kembali:hover {
        background: #f5f7f5;
        color: #34483d;
    }

    @media(max-width: 767px) {
        .detail-verifikasi {
            padding: 15px;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-item.full {
            grid-column: auto;
        }

        .detail-section-body {
            padding: 15px;
        }

        .detail-verifikasi .page-heading h4 {
            font-size: 18px;
        }
    }
</style>

<div class="detail-verifikasi">

    <a href="{{ route('verifikasi.masyarakat.index') }}" class="back-link">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Riwayat Verifikasi
    </a>

    {{-- HEADER --}}
    <div class="page-heading">
        <h4>Detail Verifikasi Identitas</h4>
        <p>Informasi lengkap pengajuan verifikasi identitas Anda.</p>
    </div>

    {{-- STATUS VERIFIKASI --}}
    <div class="detail-section">

        <div class="detail-section-header">
            <h5>
                <i class="fas fa-clipboard-check mr-2"></i>
                Status Pengajuan
            </h5>
        </div>

        <div class="detail-section-body">

            <div class="status-row">

                <div>
                    <div class="status-label">Status verifikasi identitas</div>
                    <div class="status-value">{{ $statusLabel }}</div>
                </div>

                <span class="status-badge {{ $statusClass }}">
                    @if($status === 'terverifikasi')
                        <i class="fas fa-check-circle"></i>
                    @elseif($status === 'ditolak')
                        <i class="fas fa-times-circle"></i>
                    @else
                        <i class="fas fa-clock"></i>
                    @endif

                    {{ $statusLabel }}
                </span>

            </div>

            <div class="detail-grid mt-3">

                <div class="detail-item">
                    <label>Tanggal Pengajuan</label>
                    <p>
                        {{ $verifikasi->created_at
                            ? $verifikasi->created_at->format('d M Y, H:i') . ' WIB'
                            : '-' }}
                    </p>
                </div>

                <div class="detail-item">
                    <label>Tanggal Pemeriksaan</label>
                    <p>
                        {{ $verifikasi->diverifikasiAt
                            ? $verifikasi->diverifikasiAt->format('d M Y, H:i') . ' WIB'
                            : 'Belum diperiksa' }}
                    </p>
                </div>

            </div>

        </div>
    </div>

    {{-- CATATAN ADMIN JIKA DITOLAK --}}
    @if($status === 'ditolak')
        <div class="detail-section">

            <div class="detail-section-header">
                <h5>
                    <i class="fas fa-comment-alt mr-2"></i>
                    Catatan dari Petugas
                </h5>
            </div>

            <div class="detail-section-body">

                <div class="catatan-penolakan">
                    <h6>
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        Pengajuan Belum Dapat Disetujui
                    </h6>

                    <p>{{ $verifikasi->catatan ?: 'Tidak ada catatan dari petugas.' }}</p>
                </div>

            </div>
        </div>
    @endif

    {{-- DATA IDENTITAS --}}
    <div class="detail-section">

        <div class="detail-section-header">
            <h5>
                <i class="fas fa-id-card mr-2"></i>
                Data Identitas Sesuai KTP
            </h5>
        </div>

        <div class="detail-section-body">

            <div class="detail-grid">

                <div class="detail-item">
                    <label>NIK</label>
                    <p>{{ $verifikasi->nik ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Nama Lengkap</label>
                    <p>{{ $verifikasi->namaKtp ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Tempat Lahir</label>
                    <p>{{ $verifikasi->tempatLahir ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Tanggal Lahir</label>
                    <p>
                        {{ $verifikasi->tanggalLahir
                            ? $verifikasi->tanggalLahir->format('d M Y')
                            : '-' }}
                    </p>
                </div>

                <div class="detail-item">
                    <label>Jenis Kelamin</label>
                    <p>{{ $verifikasi->jenisKelamin ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Golongan Darah</label>
                    <p>{{ $verifikasi->golDarah ?: '-' }}</p>
                </div>

                <div class="detail-item full">
                    <label>Alamat KTP</label>
                    <p>{{ $verifikasi->alamatKtp ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>RT / RW</label>
                    <p>{{ $verifikasi->rtRw ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Kelurahan / Desa</label>
                    <p>{{ $verifikasi->kelDesa ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Kecamatan</label>
                    <p>{{ $verifikasi->kecamatan ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Kabupaten / Kota</label>
                    <p>{{ $verifikasi->kabupatenKota ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Provinsi</label>
                    <p>{{ $verifikasi->provinsi ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Agama</label>
                    <p>{{ $verifikasi->agama ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Status Perkawinan</label>
                    <p>{{ $verifikasi->statusPerkawinan ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Pekerjaan</label>
                    <p>{{ $verifikasi->pekerjaan ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Kewarganegaraan</label>
                    <p>{{ $verifikasi->kewarganegaraan ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Berlaku Hingga</label>
                    <p>{{ $verifikasi->berlakuHingga ?: '-' }}</p>
                </div>

            </div>

        </div>
    </div>

   {{-- FOTO KTP --}}
<div class="form-group">
    <label>Foto KTP</label>

    @if(
        $verifikasi->fotoKtp &&
        \Illuminate\Support\Facades\Storage::disk('public')
            ->exists($verifikasi->fotoKtp)
    )

        @php
            $fotoKtpUrl = '/storage/' . ltrim($verifikasi->fotoKtp, '/');
        @endphp

        <div class="mt-2">
            <img
                src="{{ $fotoKtpUrl }}"
                alt="Foto KTP"
                style="
                    width: 100%;
                    max-width: 500px;
                    max-height: 350px;
                    object-fit: contain;
                    border: 1px solid #ddd;
                    border-radius: 6px;
                    padding: 5px;
                    background: #fff;
                "
            >

            <div class="mt-2">
                <a href="{{ $fotoKtpUrl }}"
                   target="_blank"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-search-plus mr-1"></i>
                    Lihat Foto Ukuran Penuh
                </a>
            </div>
        </div>

    @else

        <div class="text-muted">
            <i class="fas fa-image mr-1"></i>
            Foto KTP tidak ditemukan.
        </div>

    @endif
</div>

    {{-- FOOTER --}}
    <div class="detail-footer">
        <a href="{{ route('verifikasi.masyarakat.index') }}" class="btn-kembali">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

</div>

@endsection
