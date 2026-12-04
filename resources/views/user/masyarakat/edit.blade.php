
@extends('layouts.appuser')

@section('title', 'Edit Masyarakat')

@section('content')
<div class="form-page">

    <div class="form-heading">
        <div>
            <h3>Edit Masyarakat</h3>
            <p>Perbarui informasi akun masyarakat yang telah terdaftar.</p>
        </div>

        <a href="{{ route('user.masyarakat.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('user.masyarakat.update', $masyarakat->id) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-layout">

            <div class="form-main">
                <div class="form-card">

                    <div class="form-card-heading">
                        <div class="heading-icon">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <div>
                            <h5>Informasi Masyarakat</h5>
                            <p>Ubah informasi akun sesuai kebutuhan.</p>
                        </div>
                    </div>

                    <div class="form-card-body">

                        <div class="form-group">
                            <label>Nama Lengkap <span>*</span></label>
                            <input type="text"
                                   name="nama"
                                   value="{{ old('nama', $masyarakat->nama) }}"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Username <span>*</span></label>
                            <input type="text"
                                   name="username"
                                   value="{{ old('username', $masyarakat->username) }}"
                                   class="form-control @error('username') is-invalid @enderror"
                                   required>
                            <small>Username boleh menggunakan huruf dan spasi.</small>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Email</label>
                                <input type="email"
                                       name="email"
                                       value="{{ old('email', $masyarakat->email) }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="nama@email.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label>Nomor HP</label>
                                <input type="text"
                                       name="noHp"
                                       value="{{ old('noHp', $masyarakat->noHp) }}"
                                       class="form-control @error('noHp') is-invalid @enderror"
                                       placeholder="08xxxxxxxxxx">
                                @error('noHp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Password Baru</label>
                            <div class="password-wrapper">
                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Kosongkan jika tidak ingin mengganti password">
                                <button type="button" class="password-toggle" onclick="togglePassword('password', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <small>Password minimal 8 karakter jika ingin diganti.</small>
                        </div>

                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat"
                                      rows="4"
                                      class="form-control @error('alamat') is-invalid @enderror"
                                      placeholder="Masukkan alamat lengkap">{{ old('alamat', $masyarakat->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            <div class="form-side">

                <div class="form-card">
                    <div class="form-card-heading">
                        <div class="heading-icon">
                            <i class="fas fa-camera"></i>
                        </div>
                        <div>
                            <h5>Foto Profil</h5>
                            <p>Ganti foto jika diperlukan.</p>
                        </div>
                    </div>

                    <div class="form-card-body">
                        <div class="photo-upload">

                            @php
                                $fotoPath = $masyarakat->foto
                                    ? public_path('fotoupload/masyarakat/' . basename($masyarakat->foto))
                                    : null;

                                $fotoUrl = $fotoPath && file_exists($fotoPath)
                                    ? asset('fotoupload/masyarakat/' . basename($masyarakat->foto))
                                    : 'https://ui-avatars.com/api/?name=' . urlencode($masyarakat->nama) . '&background=e5f5ed&color=08744f&size=180';
                            @endphp

                            <div class="photo-preview">
                                <img id="previewFoto" src="{{ $fotoUrl }}" alt="Foto Masyarakat">
                            </div>

                            <label for="foto" class="upload-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                Ganti Foto
                            </label>

                            <input type="file"
                                   name="foto"
                                   id="foto"
                                   accept=".jpg,.jpeg,.png,.webp"
                                   hidden>

                            <small>JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>

                            @error('foto')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-card-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div>
                        <h6>Status Akun Saat Ini</h6>
                        <p>Status persetujuan akun dikelola melalui halaman daftar masyarakat.</p>
                    </div>

                    @if($masyarakat->status == 'disetujui')
                        <span class="status-label approved">Disetujui</span>
                    @elseif($masyarakat->status == 'ditolak')
                        <span class="status-label rejected">Ditolak</span>
                    @else
                        <span class="status-label pending">Pending</span>
                    @endif
                </div>

            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('user.masyarakat.index') }}" class="btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection

@push('styles')
<style>
.form-page { padding:12px 18px 30px; color:#34483c; }
.form-heading { display:flex; justify-content:space-between; align-items:center; gap:15px; margin-bottom:23px; }
.form-eyebrow { color:#0a875e; font-size:10px; font-weight:800; letter-spacing:1.5px; }
.form-heading h3 { color:#263d31; font-size:25px; font-weight:750; margin:7px 0 4px; }
.form-heading p { color:#8d9a92; font-size:13px; margin:0; }
.btn-back { display:inline-flex; align-items:center; gap:8px; padding:10px 15px; border:1px solid #e7ede8; border-radius:8px; color:#607166; background:#fff; font-size:12px; font-weight:650; text-decoration:none!important; }
.btn-back:hover { color:#08744f; background:#f5faf6; }
.form-layout { display:grid; grid-template-columns:minmax(0,1fr) 310px; gap:18px; align-items:start; }
.form-card { background:#fff; border:1px solid #edf1ee; border-radius:12px; box-shadow:0 4px 16px rgba(30,60,45,.035); overflow:hidden; margin-bottom:17px; }
.form-card-heading { display:flex; align-items:center; gap:12px; padding:19px 22px; border-bottom:1px solid #eff2ef; }
.heading-icon { width:39px; height:39px; display:flex; align-items:center; justify-content:center; border-radius:10px; background:#e8f6ee; color:#08744f; }
.form-card-heading h5 { margin:0 0 4px; color:#34483c; font-size:14px; font-weight:750; }
.form-card-heading p { margin:0; color:#9aa49e; font-size:10px; }
.form-card-body { padding:22px; }
.form-group { margin-bottom:19px; }
.form-group:last-child { margin-bottom:0; }
.form-group label { display:block; margin-bottom:7px; color:#4a5c50; font-size:11px; font-weight:750; }
.form-group label span { color:#dc6258; }
.form-control { height:40px; border:1px solid #e4ebe5; border-radius:7px; color:#405348; font-size:12px; box-shadow:none!important; }
.form-control:focus { border-color:#68b995; }
textarea.form-control { height:auto; min-height:100px; resize:vertical; padding-top:11px; }
.form-group small { display:block; color:#9aa69e; font-size:10px; margin-top:6px; }
.password-wrapper { position:relative; }
.password-wrapper .form-control { padding-right:45px; }
.password-toggle { position:absolute; right:0; top:0; width:42px; height:40px; border:0; background:transparent; color:#87968c; cursor:pointer; }
.photo-upload { text-align:center; }
.photo-preview { width:130px; height:130px; margin:0 auto 16px; padding:5px; border:1px dashed #cbded1; border-radius:17px; background:#f8fbf8; }
.photo-preview img { width:100%; height:100%; object-fit:cover; border-radius:12px; }
.upload-label { display:inline-flex!important; align-items:center; gap:8px; padding:9px 15px; background:#e9f6ef; color:#08744f!important; border-radius:7px; cursor:pointer; font-size:11px!important; font-weight:750!important; }
.photo-upload small { display:block; margin-top:10px; color:#9aa69e; font-size:10px; }
.info-card { display:flex; flex-direction:column; align-items:flex-start; gap:9px; padding:17px; background:#f6faf7; border:1px solid #e6f0e8; border-radius:11px; }
.info-card-icon { color:#0a875e; font-size:20px; }
.info-card h6 { color:#405348; font-size:12px; font-weight:750; margin:0 0 5px; }
.info-card p { color:#839188; font-size:10px; line-height:1.7; margin:0; }
.status-label { padding:6px 10px; border-radius:6px; font-size:10px; font-weight:750; }
.status-label.approved { color:#08744f; background:#e8f7ef; }
.status-label.pending { color:#b47b2f; background:#fff4e5; }
.status-label.rejected { color:#c34e48; background:#fff0ef; }
.form-footer { display:flex; justify-content:flex-end; gap:9px; padding:17px 0; }
.btn-cancel,.btn-save { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 17px; border:0; border-radius:8px; font-size:11px; font-weight:750; text-decoration:none!important; cursor:pointer; }
.btn-cancel { background:#edf1ee; color:#627268; }
.btn-save { background:#08744f; color:#fff; box-shadow:0 4px 10px rgba(8,116,79,.15); }
.btn-save:hover { background:#065e40; color:#fff; }
@media(max-width:900px) { .form-layout { grid-template-columns:1fr; } .form-side { display:grid; grid-template-columns:1fr 1fr; gap:15px; } }
@media(max-width:600px) { .form-page { padding:10px 5px 25px; } .form-heading { align-items:flex-start; flex-direction:column; } .form-side { display:block; } .form-card-body { padding:16px; } .form-footer { flex-wrap:wrap; } }
</style>
@endpush

@push('scripts')
<script>
function togglePassword(id, button) {
    const input = document.getElementById(id);
    const icon = button.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

document.getElementById('foto')?.addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran foto maksimal 2 MB.');
        this.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('previewFoto').src = e.target.result;
    };
    reader.readAsDataURL(file);
});
</script>
@endpush
