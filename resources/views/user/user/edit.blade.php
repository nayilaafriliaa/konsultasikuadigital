
@extends('layouts.appuser')

@section('title', 'Edit User')

@section('content')

<div class="content-header user-form-header">
    <div class="container-fluid">
        <div class="user-form-heading">
            <div class="user-form-heading-icon">
                <i class="fas fa-user-edit"></i>
            </div>
            <div>
                <h1>Edit User</h1>
                <p>Perbarui informasi akun administrator atau petugas KUA Konsultasi.</p>
            </div>
        </div>
    </div>
</div>

<section class="content user-form-content">
    <div class="container-fluid">

        <form action="{{ route('user.user.update', $user->id) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">

                {{-- FORM INFORMASI --}}
                <div class="col-lg-8">
                    <div class="card user-form-card">

                        <div class="card-header">
                            <div class="user-form-card-title">
                                <i class="fas fa-address-card"></i>
                                <div>
                                    <h3>Informasi Akun</h3>
                                    <p>Perbarui informasi akun user.</p>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">

                            {{-- NAMA --}}
                            <div class="form-group">
                                <label for="nama">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="nama"
                                       id="nama"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       value="{{ old('nama', $user->nama) }}"
                                       placeholder="Masukkan nama lengkap"
                                       required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- USERNAME --}}
                            <div class="form-group">
                                <label for="username">Username <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-at"></i></span>
                                    </div>
                                    <input type="text"
                                           name="username"
                                           id="username"
                                           class="form-control @error('username') is-invalid @enderror"
                                           value="{{ old('username', $user->username) }}"
                                           placeholder="Masukkan username"
                                           required>
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- PASSWORD BARU --}}
                            <div class="form-group">
                                <label for="password">Password Baru</label>

                                <div class="input-group">
                                    <input type="password"
                                           name="password"
                                           id="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Masukkan password baru"
                                           autocomplete="new-password">

                                    <div class="input-group-append">
                                        <button type="button"
                                                class="btn btn-outline-secondary password-toggle"
                                                id="togglePassword"
                                                aria-label="Tampilkan password">
                                            <i class="fas fa-eye" id="iconPassword"></i>
                                        </button>
                                    </div>

                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <small class="form-text text-muted">
                                    Kosongkan jika tidak ingin mengubah password. Minimal 6 karakter.
                                </small>
                            </div>

                            <div class="row">

                                {{-- ROLE --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="role">Role User <span class="text-danger">*</span></label>
                                        <select name="role"
                                                id="role"
                                                class="form-control @error('role') is-invalid @enderror"
                                                required>
                                            <option value="">-- Pilih Role --</option>
                                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                                Administrator
                                            </option>
                                            <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>
                                                Petugas
                                            </option>
                                        </select>
                                        @error('role')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- STATUS --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="status">Status Akun <span class="text-danger">*</span></label>
                                        <select name="status"
                                                id="status"
                                                class="form-control @error('status') is-invalid @enderror"
                                                required>
                                            <option value="aktif" {{ old('status', $user->status) == 'aktif' ? 'selected' : '' }}>
                                                Aktif
                                            </option>
                                            <option value="nonaktif" {{ old('status', $user->status) == 'nonaktif' ? 'selected' : '' }}>
                                                Nonaktif
                                            </option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

                {{-- FOTO PROFIL --}}
                <div class="col-lg-4">
                    <div class="card user-form-card">

                        <div class="card-header">
                            <div class="user-form-card-title">
                                <i class="fas fa-camera"></i>
                                <div>
                                    <h3>Foto Profil</h3>
                                    <p>Perbarui foto akun user.</p>
                                </div>
                            </div>
                        </div>

                        <div class="card-body text-center">

                            <div class="user-photo-preview">
                                <img id="previewFoto"
                                     src="{{ $user->foto
                                        ? asset('fotoupload/user/' . basename($user->foto))
                                        : asset('dist/img/user2-160x160.jpg') }}"
                                     alt="Foto {{ $user->nama }}"
                                     onerror="this.src='{{ asset('dist/img/user2-160x160.jpg') }}'">
                            </div>

                            <label for="foto" class="btn btn-outline-success btn-upload-photo">
                                <i class="fas fa-cloud-upload-alt mr-2"></i>
                                Ganti Foto
                            </label>

                            <input type="file"
                                   name="foto"
                                   id="foto"
                                   class="d-none @error('foto') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/jpg,image/webp">

                            @error('foto')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror

                            <p class="photo-help">
                                Format JPG, JPEG, PNG, atau WEBP.
                                Maksimal ukuran 2 MB.
                            </p>

                        </div>
                    </div>

                    <div class="user-form-note">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <strong>Informasi</strong>
                            <p>Jika tidak memilih foto baru, foto profil sebelumnya akan tetap digunakan.</p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- TOMBOL --}}
            <div class="user-form-actions">
                <a href="{{ route('user.user.index') }}" class="btn btn-light">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Kembali
                </a>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save mr-1"></i>
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</section>

@endsection

@push('styles')
<style>
.user-form-header {
    padding: 23px 28px 18px !important;
}
.user-form-content {
    padding: 0 28px 30px !important;
}
.user-form-header .container-fluid,
.user-form-content .container-fluid {
    padding-left: 0;
    padding-right: 0;
}
.user-form-heading {
    display: flex;
    align-items: center;
    gap: 13px;
}
.user-form-heading-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 11px;
    background: #e4f3ec;
    color: #08744f;
    font-size: 18px;
}
.user-form-heading h1 {
    margin: 0;
    color: #253b32;
    font-size: 21px;
    font-weight: 700;
}
.user-form-heading p {
    margin: 5px 0 0;
    color: #89969a;
    font-size: 12px;
}
.user-form-card {
    border: 1px solid #e1eae4;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(35,65,48,.035);
    overflow: hidden;
}
.user-form-card .card-header {
    padding: 16px 19px;
    background: #fff;
    border-bottom: 1px solid #e8eee9;
}
.user-form-card-title {
    display: flex;
    align-items: center;
    gap: 11px;
}
.user-form-card-title > i {
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #eef7f1;
    color: #13835d;
    font-size: 14px;
}
.user-form-card-title h3 {
    margin: 0;
    color: #293d33;
    font-size: 14px;
    font-weight: 700;
}
.user-form-card-title p {
    margin: 4px 0 0;
    color: #929d9a;
    font-size: 11px;
}
.user-form-card .card-body {
    padding: 21px;
}
.user-form-card label {
    margin-bottom: 7px;
    color: #45584c;
    font-size: 11px;
    font-weight: 700;
}
.user-form-card .form-control {
    height: 39px;
    border: 1px solid #dce7df;
    border-radius: 6px;
    color: #35463e;
    font-size: 12px;
    box-shadow: none;
}
.user-form-card .form-control:focus {
    border-color: #15966c;
    box-shadow: 0 0 0 3px rgba(21,150,108,.08);
}
.user-form-card .input-group-text {
    border-color: #dce7df;
    background: #f7faf8;
    color: #82978b;
    font-size: 12px;
}
.user-form-card .form-group {
    margin-bottom: 19px;
}

/* PASSWORD EYE */
.user-form-card .input-group .password-toggle {
    height: 39px;
    min-width: 42px;
    border: 1px solid #dce7df;
    border-left: 0;
    background: #f7faf8;
    color: #71877a;
    font-size: 12px;
    box-shadow: none;
}
.user-form-card .input-group .password-toggle:hover {
    background: #eaf5ee;
    color: #087f58;
}
.user-form-card .input-group #password {
    border-radius: 6px 0 0 6px;
}
.user-form-card .input-group-append .password-toggle {
    border-radius: 0 6px 6px 0;
}
.user-photo-preview {
    width: 125px;
    height: 125px;
    margin: 8px auto 17px;
    padding: 5px;
    border: 1px solid #dce9df;
    border-radius: 50%;
    background: #f5faf6;
}
.user-photo-preview img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}
.btn-upload-photo {
    padding: 8px 13px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
}
.photo-help {
    margin: 13px 0 0;
    color: #98a39c;
    font-size: 10px;
    line-height: 1.6;
}
.user-form-note {
    display: flex;
    gap: 11px;
    padding: 14px;
    border: 1px solid #dcece2;
    border-radius: 8px;
    background: #f2f8f4;
    color: #16835e;
}
.user-form-note > i {
    margin-top: 2px;
}
.user-form-note strong {
    display: block;
    color: #416451;
    font-size: 11px;
}
.user-form-note p {
    margin: 4px 0 0;
    color: #81968a;
    font-size: 10px;
    line-height: 1.5;
}
.user-form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 15px 0 5px;
}
.user-form-actions .btn {
    padding: 9px 16px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
}
.user-form-actions .btn-success {
    border: none;
    background: #087f58;
}
@media (max-width: 767.98px) {
    .user-form-header { padding: 18px 16px 14px !important; }
    .user-form-content { padding: 0 16px 20px !important; }
    .user-form-card .card-body { padding: 16px; }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Tampilkan / sembunyikan password
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const iconPassword = document.getElementById('iconPassword');

    if (passwordInput && togglePassword && iconPassword) {
        togglePassword.addEventListener('click', function () {

            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            iconPassword.classList.toggle('fa-eye', !isPassword);
            iconPassword.classList.toggle('fa-eye-slash', isPassword);

            togglePassword.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    }

    // Preview foto profil
    const inputFoto = document.getElementById('foto');
    const previewFoto = document.getElementById('previewFoto');

    if (inputFoto && previewFoto) {
        inputFoto.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (file && file.type.startsWith('image/')) {
                previewFoto.src = URL.createObjectURL(file);
            }
        });
    }

});
</script>
@endpush
