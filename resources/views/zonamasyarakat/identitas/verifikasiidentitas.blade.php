
@extends('layouts.appmasyarakat')

@section('title', 'Verifikasi Identitas')

@section('content')

@php
    use Illuminate\Support\Facades\Storage;

    $status = $verifikasi->status ?? null;

    $fotoKtp = $verifikasi && $verifikasi->fotoKtp
        ? Storage::disk('public')->url($verifikasi->fotoKtp)
        : null;

    $statusLabel = [
        'menunggu' => 'Menunggu Verifikasi',
        'terverifikasi' => 'Terverifikasi',
        'ditolak' => 'Ditolak',
    ][$status] ?? null;
@endphp

<style>
    .verification-page {
        padding: 24px;
        width: 100%;
        color: #344054;
    }

    .verification-page .page-heading {
        margin-bottom: 25px;
    }

    .verification-page .page-heading h4 {
        font-size: 21px;
        font-weight: 700;
        color: #26352d;
        margin-bottom: 6px;
    }

    .verification-page .page-heading p {
        font-size: 13px;
        color: #87918b;
        margin: 0;
    }

    .verification-section {
        background: #fff;
        border: 1px solid #e8ece9;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .verification-section-header {
        padding: 17px 20px;
        border-bottom: 1px solid #edf0ee;
    }

    .verification-section-header h5 {
        font-size: 14px;
        font-weight: 700;
        color: #34483d;
        margin: 0;
    }

    .verification-section-body {
        padding: 20px;
    }

    .verification-page .form-group {
        margin-bottom: 18px;
    }

    .verification-page label {
        font-size: 12px;
        font-weight: 600;
        color: #59675e;
        margin-bottom: 7px;
    }

    .verification-page label .required {
        color: #d34b4b;
    }

    .verification-page .form-control {
        height: 40px;
        border: 1px solid #dfe6e1;
        border-radius: 6px;
        box-shadow: none;
        font-size: 13px;
        color: #34483d;
    }

    .verification-page textarea.form-control {
        height: auto;
        min-height: 90px;
        resize: vertical;
    }

    .verification-page .form-control:focus {
        border-color: #8aab99;
        box-shadow: 0 0 0 2px rgba(8, 122, 85, .06);
    }

    .verification-page .form-control::placeholder {
        color: #aab3ad;
    }

    .form-note {
        font-size: 11px;
        color: #89948d;
        margin-top: 6px;
    }

    .ktp-upload {
        border: 1px dashed #cbd6ce;
        border-radius: 7px;
        padding: 22px;
        text-align: center;
        background: #fafcfb;
    }

    .ktp-upload i {
        font-size: 28px;
        color: #87958c;
        margin-bottom: 10px;
    }

    .ktp-upload p {
        font-size: 12px;
        color: #7b887f;
        margin-bottom: 12px;
    }

    .ktp-upload input {
        max-width: 100%;
        font-size: 12px;
        margin: auto;
    }

    .ktp-preview {
        display: none;
        margin: 18px auto 0;
        max-width: 450px;
    }

    .ktp-preview img {
        width: 100%;
        max-height: 260px;
        object-fit: contain;
        border: 1px solid #e1e7e2;
        border-radius: 6px;
        background: #fff;
    }

    .verification-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-menunggu {
        color: #9a701d;
        background: #fff5df;
    }

    .status-terverifikasi {
        color: #168052;
        background: #e8f5ed;
    }

    .status-ditolak {
        color: #c43d3d;
        background: #fdecec;
    }

    .status-description {
        font-size: 13px;
        line-height: 1.7;
        color: #69766e;
        margin: 13px 0 0;
    }

    .status-information {
        padding: 18px 20px;
        border: 1px solid #e8ece9;
        border-left: 3px solid #aab8af;
        border-radius: 5px;
        background: #fff;
        margin-bottom: 20px;
    }

    .status-information h6 {
        font-size: 14px;
        font-weight: 700;
        color: #34483d;
        margin-bottom: 7px;
    }

    .status-information p {
        font-size: 12px;
        color: #77847b;
        margin: 0;
        line-height: 1.6;
    }

    .rejection-note {
        padding: 16px;
        border: 1px solid #f0dada;
        border-left: 3px solid #c94b4b;
        border-radius: 5px;
        background: #fffafa;
        margin-top: 18px;
    }

    .rejection-note h6 {
        color: #b83e3e;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .rejection-note p {
        color: #625858;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
        white-space: pre-line;
    }

    .verification-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 20px;
    }

    .btn-verification {
        padding: 9px 17px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-submit-verification {
        background: #087a55;
        border: 1px solid #087a55;
        color: #fff;
    }

    .btn-submit-verification:hover {
        background: #066443;
        color: #fff;
    }

    .btn-reset-verification {
        background: #fff;
        border: 1px solid #dfe5e1;
        color: #647168;
    }

    .btn-reset-verification:hover {
        background: #f6f8f6;
        color: #34483d;
    }

    .alert-verification {
        border-radius: 6px;
        font-size: 12px;
        padding: 12px 15px;
    }

    @media(max-width: 767px) {
        .verification-page {
            padding: 15px;
        }

        .verification-section-body {
            padding: 15px;
        }

        .verification-page .page-heading h4 {
            font-size: 18px;
        }

        .verification-actions {
            justify-content: stretch;
        }

        .verification-actions .btn {
            flex: 1;
        }
    }
</style>

<div class="verification-page">

    {{-- HEADER --}}
    <div class="page-heading">
        <h4>Verifikasi Identitas</h4>
        <p>
            Lengkapi data identitas sesuai KTP untuk proses verifikasi
            oleh petugas KUA Kecamatan Karang Baru.
        </p>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-verification">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-verification">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-verification">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($verifikasi && $status === 'menunggu')

        {{-- STATUS MENUNGGU --}}
        <div class="status-information">
            <h6>
                <i class="fas fa-clock mr-2"></i>
                Pengajuan Sedang Diperiksa
            </h6>

            <span class="verification-status status-menunggu">
                <i class="fas fa-clock"></i>
                Menunggu Verifikasi
            </span>

            <p>
                Pengajuan identitas Anda sudah berhasil dikirim.
                Silakan menunggu pemeriksaan dari petugas KUA.
                Anda tidak perlu mengirimkan pengajuan kembali.
            </p>
        </div>

        <div class="verification-section">
            <div class="verification-section-header">
                <h5>Informasi Pengajuan</h5>
            </div>

            <div class="verification-section-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>NIK</label>
                        <p>{{ $verifikasi->nik ?: '-' }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Nama Sesuai KTP</label>
                        <p>{{ $verifikasi->namaKtp ?: '-' }}</p>
                    </div>

                    <div class="col-md-6">
                        <label>Tanggal Pengajuan</label>
                        <p>
                            {{ $verifikasi->created_at
                                ? $verifikasi->created_at->format('d M Y, H:i') . ' WIB'
                                : '-' }}
                        </p>
                    </div>
                </div>

                <a href="{{ route('verifikasi.masyarakat.show', $verifikasi->id) }}"
                   class="btn btn-verification btn-reset-verification">
                    <i class="fas fa-eye mr-1"></i>
                    Lihat Detail Pengajuan
                </a>
            </div>
        </div>

    @elseif($verifikasi && $status === 'terverifikasi')

        {{-- STATUS TERVERIFIKASI --}}
        <div class="status-information">
            <h6>
                <i class="fas fa-check-circle mr-2"></i>
                Identitas Berhasil Diverifikasi
            </h6>

            <span class="verification-status status-terverifikasi">
                <i class="fas fa-check-circle"></i>
                Terverifikasi
            </span>

            <p>
                Identitas Anda telah diperiksa dan disetujui oleh petugas.
                Anda tidak perlu mengajukan verifikasi kembali.
            </p>
        </div>

        <div class="verification-section">
            <div class="verification-section-header">
                <h5>Informasi Pengajuan</h5>
            </div>

            <div class="verification-section-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>NIK</label>
                        <p>{{ $verifikasi->nik ?: '-' }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Nama Sesuai KTP</label>
                        <p>{{ $verifikasi->namaKtp ?: '-' }}</p>
                    </div>

                    <div class="col-md-6">
                        <label>Tanggal Pengajuan</label>
                        <p>
                            {{ $verifikasi->created_at
                                ? $verifikasi->created_at->format('d M Y, H:i') . ' WIB'
                                : '-' }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <label>Tanggal Pemeriksaan</label>
                        <p>
                            {{ $verifikasi->diverifikasiAt
                                ? $verifikasi->diverifikasiAt->format('d M Y, H:i') . ' WIB'
                                : '-' }}
                        </p>
                    </div>
                </div>

                <a href="{{ route('verifikasi.masyarakat.show', $verifikasi->id) }}"
                   class="btn btn-verification btn-reset-verification">
                    <i class="fas fa-eye mr-1"></i>
                    Lihat Detail Pengajuan
                </a>
            </div>
        </div>

    @else

        {{-- FORM PENGAJUAN BARU / PENGAJUAN ULANG --}}

        @if($verifikasi && $status === 'ditolak')
            <div class="status-information">
                <h6>
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    Pengajuan Sebelumnya Ditolak
                </h6>

                <span class="verification-status status-ditolak">
                    <i class="fas fa-times-circle"></i>
                    Ditolak
                </span>

                <p>
                    Silakan perhatikan catatan dari petugas dan perbaiki
                    data sebelum mengirimkan pengajuan kembali.
                </p>

                <div class="rejection-note">
                    <h6>Catatan dari Petugas</h6>
                    <p>{{ $verifikasi->catatan ?: 'Tidak ada catatan dari petugas.' }}</p>
                </div>
            </div>
        @endif

        <form action="{{ route('verifikasi.masyarakat.store') }}"
              method="POST"
              enctype="multipart/form-data"
              id="formVerifikasi">

            @csrf

            {{-- DATA IDENTITAS --}}
            <div class="verification-section">

                <div class="verification-section-header">
                    <h5>
                        <i class="fas fa-id-card mr-2"></i>
                        Data Identitas Sesuai KTP
                    </h5>
                </div>

                <div class="verification-section-body">

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>NIK <span class="required">*</span></label>
                                <input type="text"
                                       name="nik"
                                       class="form-control"
                                       value="{{ old('nik') }}"
                                       maxlength="16"
                                       inputmode="numeric"
                                       placeholder="Masukkan 16 digit NIK"
                                       required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Lengkap Sesuai KTP <span class="required">*</span></label>
                                <input type="text"
                                       name="namaKtp"
                                       class="form-control"
                                       value="{{ old('namaKtp') }}"
                                       placeholder="Masukkan nama sesuai KTP"
                                       required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tempat Lahir</label>
                                <input type="text"
                                       name="tempatLahir"
                                       class="form-control"
                                       value="{{ old('tempatLahir') }}"
                                       placeholder="Tempat lahir">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Lahir</label>
                                <input type="date"
                                       name="tanggalLahir"
                                       class="form-control"
                                       value="{{ old('tanggalLahir') }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <select name="jenisKelamin" class="form-control">
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="Laki-laki" {{ old('jenisKelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('jenisKelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Golongan Darah</label>
                                <select name="golDarah" class="form-control">
                                    <option value="">Pilih golongan darah</option>
                                    @foreach(['A', 'B', 'AB', 'O'] as $golongan)
                                        <option value="{{ $golongan }}" {{ old('golDarah') == $golongan ? 'selected' : '' }}>
                                            {{ $golongan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Alamat Sesuai KTP <span class="required">*</span></label>
                                <textarea name="alamatKtp"
                                          class="form-control"
                                          rows="3"
                                          placeholder="Masukkan alamat lengkap sesuai KTP"
                                          required>{{ old('alamatKtp') }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>RT / RW</label>
                                <input type="text"
                                       name="rtRw"
                                       class="form-control"
                                       value="{{ old('rtRw') }}"
                                       placeholder="Contoh: 001/002">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kelurahan / Desa</label>
                                <input type="text"
                                       name="kelDesa"
                                       class="form-control"
                                       value="{{ old('kelDesa') }}"
                                       placeholder="Kelurahan atau desa">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kecamatan</label>
                                <input type="text"
                                       name="kecamatan"
                                       class="form-control"
                                       value="{{ old('kecamatan') }}"
                                       placeholder="Kecamatan">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kabupaten / Kota</label>
                                <input type="text"
                                       name="kabupatenKota"
                                       class="form-control"
                                       value="{{ old('kabupatenKota') }}"
                                       placeholder="Kabupaten atau kota">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Provinsi</label>
                                <input type="text"
                                       name="provinsi"
                                       class="form-control"
                                       value="{{ old('provinsi') }}"
                                       placeholder="Provinsi">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Agama</label>
                                <select name="agama" class="form-control">
                                    <option value="">Pilih agama</option>
                                    @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                                        <option value="{{ $agama }}" {{ old('agama') == $agama ? 'selected' : '' }}>
                                            {{ $agama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status Perkawinan</label>
                                <select name="statusPerkawinan" class="form-control">
                                    <option value="">Pilih status perkawinan</option>
                                    @foreach(['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $statusKawin)
                                        <option value="{{ $statusKawin }}" {{ old('statusPerkawinan') == $statusKawin ? 'selected' : '' }}>
                                            {{ $statusKawin }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pekerjaan</label>
                                <input type="text"
                                       name="pekerjaan"
                                       class="form-control"
                                       value="{{ old('pekerjaan') }}"
                                       placeholder="Pekerjaan">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kewarganegaraan</label>
                                <input type="text"
                                       name="kewarganegaraan"
                                       class="form-control"
                                       value="{{ old('kewarganegaraan', 'WNI') }}"
                                       placeholder="Contoh: WNI">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Berlaku Hingga</label>
                                <input type="text"
                                       name="berlakuHingga"
                                       class="form-control"
                                       value="{{ old('berlakuHingga') }}"
                                       placeholder="Contoh: Seumur Hidup">
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- DOKUMEN KTP --}}
            <div class="verification-section">

                <div class="verification-section-header">
                    <h5>
                        <i class="fas fa-image mr-2"></i>
                        Dokumen Foto KTP
                    </h5>
                </div>

                <div class="verification-section-body">

                    <div class="form-group mb-0">
                        <label>Unggah Foto KTP <span class="required">*</span></label>

                        <div class="ktp-upload">
                            <i class="fas fa-cloud-upload-alt d-block"></i>

                            <p>
                                Unggah foto KTP yang jelas dan dapat dibaca oleh petugas.
                            </p>

                            <input type="file"
                                   name="fotoKtp"
                                   id="fotoKtp"
                                   accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                   required>

                            <div class="form-note">
                                Format JPG, JPEG, atau PNG. Maksimal 5 MB.
                            </div>

                            <div class="ktp-preview" id="ktpPreview">
                                <img src=""
                                     id="previewImage"
                                     alt="Preview Foto KTP">
                                <p class="mt-2 mb-0" id="fileName"></p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- TOMBOL --}}
            <div class="verification-actions">

                <button type="reset"
                        class="btn btn-verification btn-reset-verification">
                    <i class="fas fa-undo mr-1"></i>
                    Reset
                </button>

                <button type="submit"
                        class="btn btn-verification btn-submit-verification">
                    <i class="fas fa-paper-plane mr-1"></i>
                    Kirim Pengajuan
                </button>

            </div>

        </form>

    @endif

</div>

{{-- PREVIEW FOTO DAN KONFIRMASI --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputFoto = document.getElementById('fotoKtp');
    const preview = document.getElementById('ktpPreview');
    const previewImage = document.getElementById('previewImage');
    const fileName = document.getElementById('fileName');
    const form = document.getElementById('formVerifikasi');

    if (inputFoto) {
        inputFoto.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                preview.style.display = 'none';
                return;
            }

            const allowedTypes = ['image/jpeg', 'image/png'];

            if (!allowedTypes.includes(file.type)) {
                alert('Format foto harus JPG, JPEG, atau PNG.');
                this.value = '';
                preview.style.display = 'none';
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran foto maksimal 5 MB.');
                this.value = '';
                preview.style.display = 'none';
                return;
            }

            previewImage.src = URL.createObjectURL(file);
            fileName.textContent = file.name;
            preview.style.display = 'block';
        });
    }

    if (form) {
        form.addEventListener('submit', function (event) {

            const yakin = confirm(
                'Apakah Anda yakin data identitas sudah benar dan ingin mengirim pengajuan verifikasi?'
            );

            if (!yakin) {
                event.preventDefault();
            }
        });
    }
});
</script>

@endsection
