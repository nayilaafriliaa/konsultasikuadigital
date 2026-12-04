
@extends('layouts.appmasyarakat')

@section('title', 'Profil Saya')

@section('content')

@php
    $masyarakat = $masyarakat ?? Auth::guard('masyarakat')->user();

    $fotoDefault = asset('dist/img/user2-160x160.jpg');

    $fotoProfil = !empty($masyarakat->foto)
        ? asset('fotoupload/masyarakat/' . $masyarakat->foto)
        : $fotoDefault;
@endphp

<div class="content-header profile-header">
    <div class="container-fluid">
        <div class="profile-heading">
            <div>
                <h1>Profil Saya</h1>
                <p>Kelola informasi pribadi dan keamanan akun Anda.</p>
            </div>

            <div class="profile-breadcrumb">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
                <i class="fas fa-chevron-right"></i>
                <strong>Profil Saya</strong>
            </div>
        </div>
    </div>
</div>

<section class="content profile-content">
    <div class="container-fluid">

        {{-- PESAN BERHASIL --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show profile-alert">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}

                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        {{-- PESAN ERROR --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show profile-alert">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}

                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show profile-alert">
                <strong>
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    Periksa kembali data yang dimasukkan.
                </strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        <div class="row profile-layout">

            {{-- ==========================================
                 KOLOM KIRI: IDENTITAS MASYARAKAT
            =========================================== --}}
            <div class="col-xl-4 col-lg-4 col-md-5">

                <div class="profile-card profile-identity-card">

                    <div class="profile-cover">
                        <div class="cover-decoration cover-decoration-one"></div>
                        <div class="cover-decoration cover-decoration-two"></div>

                        <span class="cover-label">
                            <i class="fas fa-shield-alt mr-1"></i>
                            Informasi Akun
                        </span>
                    </div>

                    <div class="profile-identity-body">

                        <div class="profile-avatar-container">
                            <img
                                src="{{ $fotoProfil }}"
                                id="fotoProfilPreview"
                                alt="Foto Profil"
                                class="profile-avatar"
                                onerror="this.src='{{ $fotoDefault }}'">

                            <span class="profile-avatar-status"></span>
                        </div>

                        <h3 class="profile-user-name">
                            {{ $masyarakat->nama ?? 'Masyarakat' }}
                        </h3>

                        <p class="profile-user-username">
                            <i class="fas fa-at"></i>
                            {{ $masyarakat->username ?? '-' }}
                        </p>

                        <span class="profile-role-badge">
                            <i class="fas fa-users"></i>
                            Akun Masyarakat
                        </span>

                        <div class="profile-identity-divider"></div>

                        <div class="profile-detail-list">

                            {{-- NAMA --}}
                            <div class="profile-detail-item">
                                <div class="profile-detail-icon">
                                    <i class="fas fa-user"></i>
                                </div>

                                <div class="profile-detail-text">
                                    <small>Nama Lengkap</small>
                                    <strong>{{ $masyarakat->nama ?? '-' }}</strong>
                                </div>
                            </div>

                            {{-- USERNAME --}}
                            <div class="profile-detail-item">
                                <div class="profile-detail-icon">
                                    <i class="fas fa-at"></i>
                                </div>

                                <div class="profile-detail-text">
                                    <small>Username</small>
                                    <strong>{{ $masyarakat->username ?? '-' }}</strong>
                                </div>
                            </div>

                            {{-- NOMOR HP --}}
                            <div class="profile-detail-item">
                                <div class="profile-detail-icon">
                                    <i class="fas fa-phone-alt"></i>
                                </div>

                                <div class="profile-detail-text">
                                    <small>Nomor HP</small>
                                    <strong>{{ $masyarakat->noHp ?? '-' }}</strong>
                                </div>
                            </div>

                            {{-- ALAMAT --}}
                            <div class="profile-detail-item">
                                <div class="profile-detail-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>

                                <div class="profile-detail-text">
                                    <small>Alamat</small>
                                    <strong>{{ $masyarakat->alamat ?? '-' }}</strong>
                                </div>
                            </div>

                            {{-- STATUS --}}
                            <div class="profile-detail-item">
                                <div class="profile-detail-icon">
                                    <i class="fas fa-user-check"></i>
                                </div>

                                <div class="profile-detail-text">
                                    <small>Status Akun</small>
                                    <strong>
                                        {{ ucfirst($masyarakat->status ?? '-') }}
                                    </strong>
                                </div>
                            </div>

                            {{-- TANGGAL BERGABUNG --}}
                            <div class="profile-detail-item">
                                <div class="profile-detail-icon">
                                    <i class="far fa-calendar-alt"></i>
                                </div>

                                <div class="profile-detail-text">
                                    <small>Tanggal Bergabung</small>
                                    <strong>
                                        {{ $masyarakat->created_at
                                            ? $masyarakat->created_at->translatedFormat('d F Y')
                                            : '-' }}
                                    </strong>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- INFORMASI KEAMANAN --}}
                <div class="profile-security-card">
                    <div class="security-card-icon">
                        <i class="fas fa-lock"></i>
                    </div>

                    <div>
                        <strong>Keamanan Akun</strong>
                        <p>
                            Jaga kerahasiaan password Anda dan pastikan
                            informasi akun selalu diperbarui.
                        </p>
                    </div>
                </div>

            </div>


            {{-- ==========================================
                 KOLOM KANAN: FORM PROFIL
            =========================================== --}}
            <div class="col-xl-8 col-lg-8 col-md-7">

                <div class="profile-card profile-form-card">

                    <div class="profile-form-header">
                        <div class="form-header-icon">
                            <i class="far fa-user-circle"></i>
                        </div>

                        <div>
                            <h4>Pengaturan Profil</h4>
                            <p>Perbarui informasi akun masyarakat Anda.</p>
                        </div>
                    </div>

                    <form
                        action="{{ url('/profilemasyarakat') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="profile-form-body">

                            {{-- FOTO PROFIL --}}
                            <div class="form-section">

                                <div class="form-section-heading">
                                    <h5>Foto Profil</h5>
                                    <p>
                                        Gunakan foto yang jelas untuk identitas akun Anda.
                                    </p>
                                </div>

                                <div class="profile-upload-box">

                                    <img
                                        src="{{ $fotoProfil }}"
                                        id="fotoUploadPreview"
                                        alt="Preview Foto"
                                        class="profile-upload-image"
                                        onerror="this.src='{{ $fotoDefault }}'">

                                    <div class="profile-upload-content">

                                        <label for="foto" class="profile-upload-button">
                                            <i class="fas fa-camera mr-2"></i>
                                            Pilih Foto
                                        </label>

                                        <input
                                            type="file"
                                            name="foto"
                                            id="foto"
                                            accept=".jpg,.jpeg,.png,.webp"
                                            class="d-none">

                                        <p>Format JPG, JPEG, PNG atau WEBP.</p>
                                        <small>Maksimal ukuran file 2 MB.</small>

                                        @error('foto')
                                            <span class="text-danger d-block mt-1">
                                                {{ $message }}
                                            </span>
                                        @enderror

                                    </div>
                                </div>
                            </div>

                            <div class="profile-form-divider"></div>

                            {{-- INFORMASI PRIBADI --}}
                            <div class="form-section">

                                <div class="form-section-heading">
                                    <h5>Informasi Pribadi</h5>
                                    <p>
                                        Pastikan informasi pribadi Anda sudah benar.
                                    </p>
                                </div>

                                <div class="row">

                                    {{-- NAMA --}}
                                    <div class="col-md-6">
                                        <div class="form-group profile-input-group">
                                            <label for="nama">Nama Lengkap</label>

                                            <div class="profile-input-wrapper">
                                                <i class="far fa-user"></i>

                                                <input
                                                    type="text"
                                                    name="nama"
                                                    id="nama"
                                                    class="form-control"
                                                    value="{{ old('nama', $masyarakat->nama) }}"
                                                    placeholder="Masukkan nama lengkap"
                                                    required>
                                            </div>

                                            @error('nama')
                                                <small class="text-danger">
                                                    {{ $message }}
                                                </small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- USERNAME --}}
                                    <div class="col-md-6">
                                        <div class="form-group profile-input-group">
                                            <label for="username">Username</label>

                                            <div class="profile-input-wrapper">
                                                <i class="fas fa-at"></i>

                                                <input
                                                    type="text"
                                                    name="username"
                                                    id="username"
                                                    class="form-control"
                                                    value="{{ old('username', $masyarakat->username) }}"
                                                    placeholder="Masukkan username"
                                                    required>
                                            </div>

                                            @error('username')
                                                <small class="text-danger">
                                                    {{ $message }}
                                                </small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- NOMOR HP --}}
                                    <div class="col-md-6">
                                        <div class="form-group profile-input-group">
                                            <label for="noHp">Nomor HP</label>

                                            <div class="profile-input-wrapper">
                                                <i class="fas fa-phone-alt"></i>

                                                <input
                                                    type="text"
                                                    name="noHp"
                                                    id="noHp"
                                                    class="form-control"
                                                    value="{{ old('noHp', $masyarakat->noHp) }}"
                                                    placeholder="Masukkan nomor HP">
                                            </div>

                                            @error('noHp')
                                                <small class="text-danger">
                                                    {{ $message }}
                                                </small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- ALAMAT --}}
                                    <div class="col-md-6">
                                        <div class="form-group profile-input-group">
                                            <label for="alamat">Alamat</label>

                                            <div class="profile-input-wrapper">
                                                <i class="fas fa-map-marker-alt"></i>

                                                <input
                                                    type="text"
                                                    name="alamat"
                                                    id="alamat"
                                                    class="form-control"
                                                    value="{{ old('alamat', $masyarakat->alamat) }}"
                                                    placeholder="Masukkan alamat">
                                            </div>

                                            @error('alamat')
                                                <small class="text-danger">
                                                    {{ $message }}
                                                </small>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="profile-form-divider"></div>

                            {{-- PASSWORD --}}
                            <div class="form-section">

                                <div class="form-section-heading">
                                    <h5>Keamanan Password</h5>
                                    <p>
                                        Isi bagian ini hanya jika ingin mengganti password.
                                        Kosongkan jika tidak ingin mengubahnya.
                                    </p>
                                </div>

                                <div class="row">

                                    {{-- PASSWORD BARU --}}
                                    <div class="col-md-6">
                                        <div class="form-group profile-input-group">
                                            <label for="password">Password Baru</label>

                                            <div class="profile-input-wrapper">
                                                <i class="fas fa-lock"></i>

                                                <input
                                                    type="password"
                                                    name="password"
                                                    id="password"
                                                    class="form-control"
                                                    placeholder="Masukkan password baru">

                                                <button
                                                    type="button"
                                                    class="password-toggle"
                                                    onclick="toggleProfilePassword('password', this)">
                                                    <i class="far fa-eye"></i>
                                                </button>
                                            </div>

                                            @error('password')
                                                <small class="text-danger">
                                                    {{ $message }}
                                                </small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- KONFIRMASI PASSWORD --}}
                                    <div class="col-md-6">
                                        <div class="form-group profile-input-group">
                                            <label for="password_confirmation">
                                                Konfirmasi Password
                                            </label>

                                            <div class="profile-input-wrapper">
                                                <i class="fas fa-lock"></i>

                                                <input
                                                    type="password"
                                                    name="password_confirmation"
                                                    id="password_confirmation"
                                                    class="form-control"
                                                    placeholder="Ulangi password baru">

                                                <button
                                                    type="button"
                                                    class="password-toggle"
                                                    onclick="toggleProfilePassword('password_confirmation', this)">
                                                    <i class="far fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                        {{-- TOMBOL SIMPAN --}}
                        <div class="profile-form-footer">

                            <button type="reset" class="profile-reset-button">
                                <i class="fas fa-undo mr-2"></i>
                                Reset
                            </button>

                            <button type="submit" class="profile-save-button">
                                <i class="fas fa-save mr-2"></i>
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</section>


<style>
/* ==========================================
   PROFIL MASYARAKAT - KUA KONSULTASI
   ADMINLTE 3
========================================== */

.profile-header {
    padding: 23px 24px 12px;
}

.profile-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.profile-heading h1 {
    color: #293e33;
    font-size: 22px;
    font-weight: 700;
    margin: 0;
}

.profile-heading p {
    color: #929e96;
    font-size: 12px;
    margin: 6px 0 0;
}

.profile-breadcrumb {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #9ba69f;
    font-size: 11px;
}

.profile-breadcrumb i:first-child,
.profile-breadcrumb strong {
    color: #08744f;
}

.profile-breadcrumb strong {
    font-weight: 600;
}

.profile-content {
    padding: 12px 24px 35px;
}

.profile-layout {
    align-items: flex-start;
}

.profile-alert {
    border-radius: 9px;
    font-size: 12px;
    margin-bottom: 20px;
}

/* CARD UMUM */
.profile-card {
    background: #fff;
    border: 1px solid #edf1ee;
    border-radius: 13px;
    box-shadow: 0 4px 17px rgba(32, 65, 45, .045);
    overflow: hidden;
    margin-bottom: 20px;
}

/* KARTU IDENTITAS */
.profile-cover {
    height: 125px;
    background: linear-gradient(115deg, #08744f, #15966c);
    position: relative;
    overflow: hidden;
    padding: 17px;
}

.cover-decoration {
    position: absolute;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.13);
}

.cover-decoration-one {
    width: 180px;
    height: 180px;
    top: -95px;
    right: -15px;
}

.cover-decoration-two {
    width: 140px;
    height: 140px;
    bottom: -105px;
    right: 75px;
}

.cover-label {
    position: relative;
    z-index: 1;
    color: rgba(255,255,255,.9);
    font-size: 11px;
    font-weight: 500;
}

.profile-identity-body {
    padding: 0 22px 22px;
    text-align: center;
}

.profile-avatar-container {
    width: 112px;
    height: 112px;
    position: relative;
    margin: -56px auto 13px;
    padding: 5px;
    border-radius: 50%;
    background: #fff;
    z-index: 2;
}

.profile-avatar {
    width: 102px;
    height: 102px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid #e4f0e8;
}

.profile-avatar-status {
    position: absolute;
    width: 16px;
    height: 16px;
    bottom: 10px;
    right: 8px;
    background: #20a56f;
    border: 3px solid #fff;
    border-radius: 50%;
}

.profile-user-name {
    color: #293e33;
    font-size: 18px;
    font-weight: 700;
    margin: 0;
    overflow-wrap: anywhere;
}

.profile-user-username {
    color: #98a39c;
    font-size: 12px;
    margin: 6px 0 12px;
}

.profile-role-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    background: #eaf5ef;
    color: #08744f;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.profile-identity-divider {
    height: 1px;
    background: #edf1ee;
    margin: 22px 0 9px;
}

.profile-detail-list {
    text-align: left;
}

.profile-detail-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 0;
    border-bottom: 1px solid #f0f3f0;
}

.profile-detail-item:last-child {
    border-bottom: 0;
}

.profile-detail-icon {
    width: 36px;
    height: 36px;
    border-radius: 9px;
    background: #eff7f1;
    color: #12835b;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 13px;
}

.profile-detail-text {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.profile-detail-text small {
    color: #9ba69f;
    font-size: 10px;
    margin-bottom: 4px;
}

.profile-detail-text strong {
    color: #425348;
    font-size: 11px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

/* KEAMANAN */
.profile-security-card {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 17px;
    background: #eff7f1;
    border: 1px solid #e2eee5;
    border-radius: 11px;
    margin-bottom: 20px;
}

.security-card-icon {
    width: 37px;
    height: 37px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #dcefe2;
    color: #08744f;
}

.profile-security-card strong {
    color: #315b43;
    font-size: 12px;
}

.profile-security-card p {
    color: #84958a;
    font-size: 11px;
    line-height: 1.6;
    margin: 5px 0 0;
}

/* HEADER FORM */
.profile-form-header {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 20px 23px;
    border-bottom: 1px solid #edf1ee;
}

.form-header-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #eaf5ef;
    color: #08744f;
    font-size: 19px;
}

.profile-form-header h4 {
    color: #2d4235;
    font-size: 15px;
    font-weight: 700;
    margin: 0;
}

.profile-form-header p {
    color: #98a39c;
    font-size: 11px;
    margin: 5px 0 0;
}

.profile-form-body {
    padding: 23px;
}

/* BAGIAN FORM */
.form-section-heading {
    margin-bottom: 17px;
}

.form-section-heading h5 {
    color: #354a3c;
    font-size: 13px;
    font-weight: 700;
    margin: 0;
}

.form-section-heading p {
    color: #9aa49e;
    font-size: 10px;
    margin: 5px 0 0;
}

.profile-form-divider {
    height: 1px;
    background: #edf1ee;
    margin: 23px 0;
}

/* FOTO PROFIL */
.profile-upload-box {
    display: flex;
    align-items: center;
    gap: 17px;
    padding: 17px;
    background: #fafcfb;
    border: 1px dashed #dce8df;
    border-radius: 11px;
}

.profile-upload-image {
    width: 75px;
    height: 75px;
    object-fit: cover;
    border-radius: 12px;
    border: 2px solid #e4eee7;
    flex-shrink: 0;
}

.profile-upload-content {
    min-width: 0;
}

.profile-upload-button {
    display: inline-block;
    padding: 9px 14px;
    margin: 0;
    background: #eaf5ef;
    color: #08744f;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s;
}

.profile-upload-button:hover {
    background: #dcefe3;
}

.profile-upload-content p {
    color: #87958c;
    font-size: 10px;
    margin: 8px 0 3px;
}

.profile-upload-content > small {
    color: #a4aea7;
    font-size: 10px;
}

/* INPUT */
.profile-input-group {
    margin-bottom: 16px;
}

.profile-input-group label {
    display: block;
    color: #536359;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 8px;
}

.profile-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.profile-input-wrapper > i:first-child {
    position: absolute;
    left: 13px;
    color: #9ba89f;
    font-size: 13px;
    z-index: 2;
}

.profile-input-wrapper .form-control {
    height: 43px;
    padding: 9px 40px 9px 38px;
    border: 1px solid #e6ece7;
    border-radius: 8px;
    background: #fcfdfc;
    color: #34483b;
    font-size: 11px;
    box-shadow: none;
}

.profile-input-wrapper .form-control:focus {
    border-color: #76b997;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(8,116,79,.07);
}

.profile-input-wrapper .form-control::placeholder {
    color: #b0bbb3;
}

.password-toggle {
    position: absolute;
    right: 11px;
    border: 0;
    background: transparent;
    color: #9ba69f;
    cursor: pointer;
    z-index: 3;
}

/* FOOTER FORM */
.profile-form-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    padding: 16px 23px;
    border-top: 1px solid #edf1ee;
    background: #fff;
}

.profile-reset-button,
.profile-save-button {
    padding: 10px 16px;
    border: none;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
    transition: .2s;
}

.profile-reset-button {
    background: #f1f4f2;
    color: #718078;
}

.profile-reset-button:hover {
    background: #e6ebe7;
}

.profile-save-button {
    background: #08744f;
    color: #fff;
    box-shadow: 0 3px 8px rgba(8,116,79,.12);
}

.profile-save-button:hover {
    background: #066341;
    color: #fff;
    transform: translateY(-1px);
}

/* RESPONSIVE */
@media(max-width: 767px) {
    .profile-header,
    .profile-content {
        padding-left: 12px;
        padding-right: 12px;
    }

    .profile-breadcrumb {
        margin-top: 5px;
    }

    .profile-form-body {
        padding: 17px;
    }

    .profile-form-header {
        padding: 17px;
    }

    .profile-form-footer {
        padding: 14px 17px;
    }
}

@media(max-width: 420px) {
    .profile-upload-box {
        align-items: flex-start;
        flex-direction: column;
    }

    .profile-form-footer {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .profile-reset-button,
    .profile-save-button {
        width: 100%;
    }
}
</style>


<script>
document.addEventListener('DOMContentLoaded', function () {

    // Preview foto sebelum disimpan
    const inputFoto = document.getElementById('foto');

    if (inputFoto) {
        inputFoto.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) return;

            const formatDiizinkan = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!formatDiizinkan.includes(file.type)) {
                alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                this.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                document.getElementById('fotoProfilPreview').src =
                    event.target.result;

                document.getElementById('fotoUploadPreview').src =
                    event.target.result;
            };

            reader.readAsDataURL(file);
        });
    }

});

function toggleProfilePassword(id, button) {

    const input = document.getElementById(id);
    const icon = button.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>

@endsection
