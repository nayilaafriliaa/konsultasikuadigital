
@extends('layouts.appuser')

@section('title', 'Tambah User')

@section('content')

<div class="content-header user-form-header">
    <div class="container-fluid">
        <div class="user-form-heading">
            <div class="user-form-heading-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <div>
                <h1>Tambah User</h1>
                <p>Tambahkan akun administrator atau petugas KUA Konsultasi.</p>
            </div>
        </div>
    </div>
</div>

<section class="content user-form-content">
    <div class="container-fluid">

        <div class="user-form-breadcrumb">
            <a href="{{ route('dashboard.admin') }}">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <i class="fas fa-chevron-right"></i>
            <a href="{{ route('user.user.index') }}">Data User</a>
            <i class="fas fa-chevron-right"></i>
            <span>Tambah User</span>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="card user-form-card">

                    <div class="card-header">
                        <div class="user-form-card-title">
                            <div class="user-form-card-icon">
                                <i class="fas fa-address-card"></i>
                            </div>
                            <div>
                                <h3>Formulir Pengguna</h3>
                                <p>Lengkapi informasi akun yang akan didaftarkan.</p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('user.user.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="card-body">

                            @if ($errors->any())
                                <div class="alert alert-danger user-form-alert">
                                    <strong>
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        Periksa kembali data yang dimasukkan.
                                    </strong>
                                    <ul class="mb-0 mt-2 pl-4">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="user-form-section">
                                <span class="user-form-section-number">01</span>
                                <div>
                                    <h4>Informasi Pribadi</h4>
                                    <p>Masukkan identitas pengguna.</p>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nama">
                                            Nama Lengkap <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                               name="nama"
                                               id="nama"
                                               value="{{ old('nama') }}"
                                               class="form-control @error('nama') is-invalid @enderror"
                                               placeholder="Masukkan nama lengkap"
                                               required>
                                        @error('nama')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="username">
                                            Username <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                               name="username"
                                               id="username"
                                               value="{{ old('username') }}"
                                               class="form-control @error('username') is-invalid @enderror"
                                               placeholder="Masukkan username"
                                               required>
                                        @error('username')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                        <small class="form-text text-muted">
                                            Gunakan username tanpa spasi.
                                        </small>
                                    </div>
                                </div>

                            </div>

                            <div class="user-form-divider"></div>

                            <div class="user-form-section">
                                <span class="user-form-section-number">02</span>
                                <div>
                                    <h4>Keamanan Akun</h4>
                                    <p>Buat password untuk mengakses sistem.</p>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="password">
                                            Password <span class="text-danger">*</span>
                                        </label>

                                        <div class="input-group password-wrapper">
                                            <input type="password"
                                                   name="password"
                                                   id="password"
                                                   class="form-control @error('password') is-invalid @enderror"
                                                   placeholder="Masukkan password"
                                                   minlength="6"
                                                   required>

                                            <div class="input-group-append">
                                                <button type="button"
                                                        class="btn toggle-password"
                                                        data-target="password"
                                                        aria-label="Tampilkan password">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>

                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                        <small class="form-text text-muted">
                                            Password minimal 6 karakter.
                                        </small>
                                    </div>
                                </div>

                            </div>

                            <div class="user-form-divider"></div>

                            <div class="user-form-section">
                                <span class="user-form-section-number">03</span>
                                <div>
                                    <h4>Pengaturan Akun</h4>
                                    <p>Tentukan hak akses dan status pengguna.</p>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="role">
                                            Role Pengguna <span class="text-danger">*</span>
                                        </label>

                                        <select name="role"
                                                id="role"
                                                class="form-control @error('role') is-invalid @enderror"
                                                required>
                                            <option value="">-- Pilih Role --</option>
                                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                                                Administrator
                                            </option>
                                            <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>
                                                Petugas
                                            </option>
                                        </select>

                                        @error('role')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="status">
                                            Status Akun <span class="text-danger">*</span>
                                        </label>

                                        <select name="status"
                                                id="status"
                                                class="form-control @error('status') is-invalid @enderror"
                                                required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                                                Aktif
                                            </option>
                                            <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
                                                Nonaktif
                                            </option>
                                        </select>

                                        @error('status')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                            </div>

                            <div class="user-form-divider"></div>

                            <div class="user-form-section">
                                <span class="user-form-section-number">04</span>
                                <div>
                                    <h4>Foto Profil</h4>
                                    <p>Unggah foto pengguna jika tersedia.</p>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="foto">Foto Profil</label>

                                <div class="user-photo-upload">
                                    <div class="user-photo-preview">
                                        <img id="previewFoto"
                                             src="{{ asset('dist/img/user2-160x160.jpg') }}"
                                             alt="Preview foto">
                                    </div>

                                    <div class="user-photo-input">
                                        <input type="file"
                                               name="foto"
                                               id="foto"
                                               class="form-control-file"
                                               accept="image/*">

                                        <small class="form-text text-muted">
                                            Format JPG, JPEG, PNG. Maksimal 2 MB.
                                        </small>
                                    </div>
                                </div>

                                @error('foto')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <div class="card-footer user-form-footer">
                            <a href="{{ route('user.user.index') }}"
                               class="btn btn-light">
                                <i class="fas fa-arrow-left mr-1"></i>
                                Kembali
                            </a>

                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="fas fa-redo mr-1"></i>
                                Reset
                            </button>

                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save mr-1"></i>
                                Simpan User
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection

@push('styles')
<style>
.user-form-header {
    padding: 22px 28px 15px !important;
}
.user-form-header .container-fluid,
.user-form-content .container-fluid {
    padding-left: 0;
    padding-right: 0;
}
.user-form-content {
    padding: 0 28px 30px !important;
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
.user-form-breadcrumb {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 19px;
    color: #a0aaa4;
    font-size: 11px;
}
.user-form-breadcrumb a {
    color: #71877a;
    text-decoration: none;
}
.user-form-breadcrumb a:hover,
.user-form-breadcrumb span {
    color: #087f58;
}
.user-form-breadcrumb i {
    font-size: 9px;
}
.user-form-card {
    border: 1px solid #e2ebe4;
    border-radius: 11px;
    box-shadow: 0 3px 13px rgba(35,65,48,.04);
    overflow: hidden;
}
.user-form-card .card-header {
    padding: 17px 21px;
    background: #fff;
    border-bottom: 1px solid #e8eee9;
}
.user-form-card-title {
    display: flex;
    align-items: center;
    gap: 11px;
}
.user-form-card-icon {
    width: 37px;
    height: 37px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #eef7f1;
    color: #13835d;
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
    font-size: 10px;
}
.user-form-card .card-body {
    padding: 24px;
}
.user-form-section {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}
.user-form-section-number {
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #eaf5ee;
    color: #13835d;
    font-size: 11px;
    font-weight: 800;
}
.user-form-section h4 {
    margin: 0;
    color: #354a3d;
    font-size: 13px;
    font-weight: 700;
}
.user-form-section p {
    margin: 4px 0 0;
    color: #99a49d;
    font-size: 10px;
}
.user-form-card label {
    margin-bottom: 7px;
    color: #52675a;
    font-size: 11px;
    font-weight: 700;
}
.user-form-card .form-control {
    height: 40px;
    border: 1px solid #dce7df;
    border-radius: 6px;
    font-size: 12px;
    box-shadow: none;
}
.user-form-card .form-control:focus {
    border-color: #15966c;
}
.user-form-card select.form-control {
    padding-top: 5px;
}
.user-form-divider {
    height: 1px;
    margin: 10px 0 23px;
    background: #edf1ed;
}
.password-wrapper .form-control {
    border-right: 0;
    border-radius: 6px 0 0 6px !important;
}
.password-wrapper .input-group-append .btn {
    width: 43px;
    height: 40px;
    border: 1px solid #dce7df;
    border-left: 0;
    border-radius: 0 6px 6px 0;
    background: #f8fbf9;
    color: #84958c;
    box-shadow: none;
}
.password-wrapper .input-group-append .btn:hover,
.password-wrapper .input-group-append .btn.active {
    color: #087f58;
    background: #e8f5ed;
}
.user-photo-upload {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 15px;
    border: 1px dashed #cbded0;
    border-radius: 8px;
    background: #fbfdfb;
}
.user-photo-preview {
    width: 72px;
    height: 72px;
    flex-shrink: 0;
    overflow: hidden;
    border: 2px solid #e4eee7;
    border-radius: 50%;
    background: #fff;
}
.user-photo-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.user-photo-input {
    min-width: 0;
}
.user-form-footer {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 15px 24px;
    background: #fff;
    border-top: 1px solid #e8eee9;
}
.user-form-footer .btn {
    padding: 9px 15px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
}
.user-form-footer .btn-success {
    border: 0;
    background: #087f58;
}
.user-form-alert {
    font-size: 12px;
}
@media(max-width:767.98px) {
    .user-form-header { padding: 18px 16px 14px !important; }
    .user-form-content { padding: 0 16px 20px !important; }
    .user-form-card .card-body { padding: 17px; }
    .user-form-footer { flex-wrap: wrap; padding: 13px 16px; }
    .user-photo-upload { align-items: flex-start; flex-direction: column; }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');

            if (!input || !icon) return;

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';

            icon.classList.toggle('fa-eye', !show);
            icon.classList.toggle('fa-eye-slash', show);

            this.classList.toggle('active', show);
            this.setAttribute(
                'aria-label',
                show ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    });

    const fotoInput = document.getElementById('foto');
    const previewFoto = document.getElementById('previewFoto');

    if (fotoInput && previewFoto) {
        fotoInput.addEventListener('change', function () {
            const file = this.files[0];

            if (file && file.type.startsWith('image/')) {
                previewFoto.src = URL.createObjectURL(file);
            }
        });
    }

});
</script>
@endpush
