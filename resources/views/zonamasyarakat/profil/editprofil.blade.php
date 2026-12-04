@extends('layouts.appmasyarakat')

@section('title', 'Edit Profil')

@section('content')
<style>
    .edit-profile-page {
        padding: 8px 4px 30px;
        color: #34443d;
    }

    .edit-heading {
        margin-bottom: 22px;
    }

    .edit-heading h3 {
        color: #174d39;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .edit-heading p {
        color: #87958e;
        font-size: 13px;
        margin: 0;
    }

    .edit-card {
        background: #fff;
        border: 1px solid #e9f0ec;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(31,78,55,.045);
        overflow: hidden;
    }

    .edit-card-header {
        padding: 20px 25px;
        border-bottom: 1px solid #edf1ee;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .header-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #08744f;
        background: #e9f6ef;
        font-size: 17px;
    }

    .edit-card-header h5 {
        font-size: 15px;
        font-weight: 700;
        color: #214c39;
        margin: 0 0 4px;
    }

    .edit-card-header p {
        font-size: 12px;
        color: #929e97;
        margin: 0;
    }

    .edit-card-body {
        padding: 25px;
    }

    .photo-section {
        display: flex;
        align-items: center;
        gap: 22px;
        padding: 20px;
        background: #f7fbf8;
        border: 1px solid #edf4ef;
        border-radius: 11px;
        margin-bottom: 28px;
    }

    .photo-preview-wrap {
        width: 105px;
        height: 105px;
        flex-shrink: 0;
        padding: 4px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid #dceee3;
    }

    .photo-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        background: #e7f4ed;
    }

    .photo-initial {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e7f4ed;
        color: #08744f;
        font-size: 35px;
        font-weight: 700;
    }

    .photo-description h6 {
        color: #28543f;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .photo-description p {
        color: #87958e;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .photo-input {
        display: block;
        max-width: 100%;
        font-size: 12px;
        color: #6d7d73;
    }

    .form-section-title {
        font-size: 14px;
        font-weight: 700;
        color: #28543f;
        margin: 0 0 18px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #52665a;
        margin-bottom: 8px;
    }

    .form-control {
        height: 43px;
        border: 1px solid #e2eae5;
        border-radius: 8px;
        padding: 10px 13px;
        font-size: 13px;
        color: #34443d;
        box-shadow: none !important;
    }

    textarea.form-control {
        height: 95px;
        resize: vertical;
    }

    .form-control:focus {
        border-color: #15966c;
    }

    .form-control::placeholder {
        color: #b1bcb5;
    }

    .input-note {
        font-size: 11px;
        color: #9aa69e;
        margin-top: 6px;
    }

    .password-note {
        background: #f5faf6;
        border: 1px solid #e6f1e9;
        border-radius: 8px;
        padding: 12px 14px;
        color: #71847a;
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .password-note i {
        color: #15966c;
        margin-right: 6px;
    }

    .edit-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 22px;
        border-top: 1px solid #edf1ee;
        margin-top: 10px;
    }

    .btn-cancel {
        background: #f2f5f3;
        color: #63736a !important;
        padding: 10px 19px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
    }

    .btn-save {
        border: 0;
        background: #08744f;
        color: #fff;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .btn-save:hover {
        background: #065c3e;
    }

    .invalid-feedback {
        display: block;
        font-size: 11px;
    }

    @media(max-width: 600px) {
        .edit-card-body {
            padding: 18px;
        }

        .edit-card-header {
            padding: 17px 18px;
        }

        .photo-section {
            align-items: flex-start;
            gap: 14px;
            padding: 14px;
        }

        .photo-preview-wrap {
            width: 82px;
            height: 82px;
        }

        .photo-initial {
            font-size: 28px;
        }

        .edit-actions {
            flex-direction: column-reverse;
        }

        .edit-actions a,
        .edit-actions button {
            width: 100%;
            text-align: center;
            justify-content: center;
        }
    }
</style>

<div class="edit-profile-page">

    <div class="edit-heading">
        <h3>Edit Profil</h3>
        <p>Perbarui informasi pribadi dan keamanan akun Anda.</p>
    </div>

    <div class="edit-card">

        <div class="edit-card-header">
            <div class="header-icon">
                <i class="fas fa-user-edit"></i>
            </div>
            <div>
                <h5>Pengaturan Profil</h5>
                <p>Pastikan informasi akun Anda sudah benar.</p>
            </div>
        </div>

        <div class="edit-card-body">

            <form action="{{ route('profil.masyarakat.update') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="photo-section">

                    <div class="photo-preview-wrap">
                        @if($masyarakat->foto && file_exists(public_path('fotoupload/masyarakat/' . $masyarakat->foto)))
                            <img
                                id="previewFoto"
                                class="photo-preview"
                                src="{{ asset('fotoupload/masyarakat/' . $masyarakat->foto) }}"
                                alt="Foto Profil"
                            >
                        @else
                            <div id="fotoAwal" class="photo-initial">
                                {{ strtoupper(substr($masyarakat->nama ?? 'M', 0, 1)) }}
                            </div>

                            <img
                                id="previewFoto"
                                class="photo-preview"
                                src=""
                                alt="Preview Foto"
                                style="display:none;"
                            >
                        @endif
                    </div>

                    <div class="photo-description">
                        <h6>Foto Profil</h6>
                        <p>Gunakan foto yang jelas agar profil Anda lebih mudah dikenali.</p>

                        <input
                            type="file"
                            name="foto"
                            id="foto"
                            class="photo-input"
                            accept="image/jpeg,image/png,image/jpg,image/webp"
                        >

                        <div class="input-note">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </div>

                        @error('foto')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <h6 class="form-section-title">
                    <i class="fas fa-id-card mr-2" style="color:#15966c;"></i>
                    Informasi Pribadi
                </h6>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input
                                type="text"
                                name="nama"
                                class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $masyarakat->nama) }}"
                                placeholder="Masukkan nama lengkap"
                                required
                            >
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Username</label>
                            <input
                                type="text"
                                name="username"
                                class="form-control @error('username') is-invalid @enderror"
                                value="{{ old('username', $masyarakat->username) }}"
                                placeholder="Masukkan username"
                                required
                            >
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nomor Handphone</label>
                            <input
                                type="text"
                                name="noHp"
                                class="form-control @error('noHp') is-invalid @enderror"
                                value="{{ old('noHp', $masyarakat->noHp) }}"
                                placeholder="Contoh: 081234567890"
                            >
                            @error('noHp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status Akun</label>
                            <input
                                type="text"
                                class="form-control"
                                value="{{ $masyarakat->status ?: 'Belum diketahui' }}"
                                readonly
                                style="background:#f7faf8;"
                            >
                            <div class="input-note">Status akun hanya dapat diubah oleh admin.</div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea
                                name="alamat"
                                class="form-control @error('alamat') is-invalid @enderror"
                                placeholder="Masukkan alamat lengkap"
                            >{{ old('alamat', $masyarakat->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                <hr style="border-color:#edf1ee; margin:25px 0;">

                <h6 class="form-section-title">
                    <i class="fas fa-lock mr-2" style="color:#15966c;"></i>
                    Keamanan Akun
                </h6>

                <div class="password-note">
                    <i class="fas fa-info-circle"></i>
                    Kosongkan kedua kolom password jika Anda tidak ingin mengganti password.
                </div>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Password Baru</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan password baru"
                                autocomplete="new-password"
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Konfirmasi Password Baru</label>
                            <input
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password baru"
                                autocomplete="new-password"
                            >
                        </div>
                    </div>

                </div>

                <div class="edit-actions">
                    <a href="{{ route('profil.masyarakat') }}" class="btn-cancel">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn-save">
                        <i class="fas fa-save mr-1"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputFoto = document.getElementById('foto');
        const previewFoto = document.getElementById('previewFoto');
        const fotoAwal = document.getElementById('fotoAwal');

        if (inputFoto) {
            inputFoto.addEventListener('change', function (event) {
                const file = event.target.files[0];

                if (!file) return;

                if (!file.type.startsWith('image/')) {
                    alert('Silakan pilih file gambar.');
                    inputFoto.value = '';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (e) {
                    previewFoto.src = e.target.result;
                    previewFoto.style.display = 'block';

                    if (fotoAwal) {
                        fotoAwal.style.display = 'none';
                    }
                };

                reader.readAsDataURL(file);
            });
        }
    });
</script>
@endsection
