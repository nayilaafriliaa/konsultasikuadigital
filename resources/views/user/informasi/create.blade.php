
@extends('layouts.appuser')

@section('title', 'Tambah Informasi')

@section('content')

<style>
    .info-form-page {
        padding: 24px 28px;
        background: #f5f8f6;
        min-height: 100vh;
        color: #34443b;
    }

    .info-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .info-form-header h3 {
        font-weight: 700;
        font-size: 23px;
        margin: 0 0 5px;
        color: #234b38;
    }

    .info-form-header p {
        margin: 0;
        color: #89958d;
        font-size: 13px;
    }

    .info-breadcrumb {
        font-size: 12px;
        color: #89958d;
        margin-bottom: 7px;
    }

    .info-breadcrumb a {
        color: #16835b;
        text-decoration: none;
    }

    .info-form-card {
        background: #fff;
        border: 1px solid #e9efeb;
        border-radius: 13px;
        box-shadow: 0 4px 18px rgba(28, 75, 49, .045);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .info-card-heading {
        padding: 19px 23px;
        border-bottom: 1px solid #edf1ee;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .info-heading-icon {
        width: 39px;
        height: 39px;
        border-radius: 10px;
        background: #e9f7ef;
        color: #16835b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .info-card-heading h5 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #31513e;
    }

    .info-card-heading small {
        color: #9aa69e;
        font-size: 11px;
    }

    .info-card-body {
        padding: 24px;
    }

    .info-form-page label {
        font-size: 13px;
        font-weight: 600;
        color: #43594a;
        margin-bottom: 8px;
    }

    .info-form-page .form-control {
        border: 1px solid #e1e9e3;
        border-radius: 8px;
        min-height: 43px;
        font-size: 13px;
        box-shadow: none;
    }

    .info-form-page .form-control:focus {
        border-color: #36a777;
        box-shadow: 0 0 0 3px rgba(54, 167, 119, .10);
    }

    .info-form-page textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .info-form-page .form-group {
        margin-bottom: 21px;
    }

    .info-required {
        color: #dc5454;
    }

    .info-hint {
        display: block;
        font-size: 11px;
        color: #98a49b;
        margin-top: 6px;
    }

    .info-upload-area {
        border: 1.5px dashed #c9ded0;
        border-radius: 11px;
        background: #f9fcfa;
        padding: 25px 18px;
        text-align: center;
        cursor: pointer;
        transition: .2s;
    }

    .info-upload-area:hover {
        border-color: #16835b;
        background: #f0faf4;
    }

    .info-upload-area i {
        font-size: 28px;
        color: #26976a;
        margin-bottom: 10px;
    }

    .info-upload-area strong {
        display: block;
        color: #45604d;
        font-size: 13px;
    }

    .info-upload-area span {
        font-size: 11px;
        color: #9aa69e;
    }

    .info-image-preview {
        display: none;
        width: 100%;
        max-height: 260px;
        object-fit: cover;
        border-radius: 10px;
        margin-top: 15px;
        border: 1px solid #e5eee7;
    }

    .info-status-option {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .info-status-option label {
        flex: 1;
        min-width: 150px;
        border: 1px solid #e5ece7;
        border-radius: 9px;
        padding: 13px 15px;
        cursor: pointer;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: .2s;
    }

    .info-status-option label:has(input:checked) {
        background: #eff9f2;
        border-color: #5ab487;
    }

    .info-status-option input {
        accent-color: #16835b;
    }

    .info-status-option strong {
        display: block;
        font-size: 12px;
    }

    .info-status-option small {
        display: block;
        color: #9aa69e;
        font-size: 10px;
        font-weight: 400;
    }

    .info-form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 20px;
        border-top: 1px solid #edf1ee;
        margin-top: 10px;
    }

    .btn-info-save {
        background: #16835b;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 19px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-info-save:hover {
        background: #106b49;
        color: #fff;
    }

    .btn-info-back {
        background: #f1f4f2;
        color: #617067;
        border-radius: 8px;
        padding: 10px 17px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-info-back:hover {
        background: #e7ede9;
        color: #34443b;
    }

    @media(max-width: 767px) {
        .info-form-page {
            padding: 18px 12px;
        }

        .info-card-body {
            padding: 17px;
        }
    }
</style>

<div class="info-form-page">

    <div class="info-form-header">
        <div>
            <div class="info-breadcrumb">
                <a href="{{ route('user.informasi.index') }}">Informasi</a>
                / Tambah Informasi
            </div>

            <h3>Tambah Informasi Baru</h3>
            <p>Tambahkan informasi dan pengumuman resmi KUA Karang Baru.</p>
        </div>

        <a href="{{ route('user.informasi.index') }}"
           class="btn btn-info-back">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang kamu masukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('user.informasi.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="row">

            <div class="col-lg-8">

                <div class="info-form-card">

                    <div class="info-card-heading">
                        <div class="info-heading-icon">
                            <i class="fas fa-pen-nib"></i>
                        </div>
                        <div>
                            <h5>Konten Informasi</h5>
                            <small>Masukkan detail informasi yang akan disimpan.</small>
                        </div>
                    </div>

                    <div class="info-card-body">

                        <div class="form-group">
                            <label>Judul Informasi <span class="info-required">*</span></label>
                            <input type="text"
                                   name="judul"
                                   class="form-control @error('judul') is-invalid @enderror"
                                   value="{{ old('judul') }}"
                                   placeholder="Masukkan judul informasi..."
                                   required>

                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Kategori Informasi</label>

                            <select name="kategoriInformasiId"
                                    class="form-control @error('kategoriInformasiId') is-invalid @enderror">

                                <option value="">-- Pilih Kategori --</option>

                                @foreach ($kategoriInformasi as $kategori)
                                    <option value="{{ $kategori->id }}"
                                        {{ old('kategoriInformasiId') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->namaKategori }}
                                    </option>
                                @endforeach

                            </select>

                            @error('kategoriInformasiId')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Ringkasan Informasi</label>

                            <textarea name="ringkasan"
                                      class="form-control @error('ringkasan') is-invalid @enderror"
                                      placeholder="Tuliskan ringkasan singkat informasi...">{{ old('ringkasan') }}</textarea>

                            <small class="info-hint">
                                Ringkasan akan digunakan sebagai pengantar informasi.
                            </small>

                            @error('ringkasan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Isi Informasi <span class="info-required">*</span></label>

                            <textarea name="isi"
                                      class="form-control @error('isi') is-invalid @enderror"
                                      rows="12"
                                      placeholder="Tuliskan isi informasi secara lengkap..."
                                      required>{{ old('isi') }}</textarea>

                            @error('isi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

            </div>

            <div class="col-lg-4">

                <div class="info-form-card">

                    <div class="info-card-heading">
                        <div class="info-heading-icon">
                            <i class="fas fa-image"></i>
                        </div>
                        <div>
                            <h5>Gambar Informasi</h5>
                            <small>Tambahkan gambar pendukung.</small>
                        </div>
                    </div>

                    <div class="info-card-body">

                        <div class="form-group">

                            <label>Upload Gambar</label>

                            <label for="gambar" class="info-upload-area d-block">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <strong>Pilih gambar dari perangkat</strong>
                                <span>JPG, JPEG, PNG, WEBP (Maksimal 2 MB)</span>
                            </label>

                            <input type="file"
                                   name="gambar"
                                   id="gambar"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="d-none">

                            <img id="previewGambar"
                                 class="info-image-preview"
                                 alt="Preview gambar">

                            @error('gambar')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>
                </div>

                <div class="info-form-card">

                    <div class="info-card-heading">
                        <div class="info-heading-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div>
                            <h5>Status Publikasi</h5>
                            <small>Atur status informasi.</small>
                        </div>
                    </div>

                    <div class="info-card-body">

                        <div class="info-status-option">

                            <label>
                                <input type="radio"
                                       name="status"
                                       value="draft"
                                       {{ old('status', 'draft') == 'draft' ? 'checked' : '' }}>

                                <span>
                                    <strong>Draft</strong>
                                    <small>Belum ditampilkan kepada masyarakat.</small>
                                </span>
                            </label>

                            <label>
                                <input type="radio"
                                       name="status"
                                       value="diterbitkan"
                                       {{ old('status') == 'diterbitkan' ? 'checked' : '' }}>

                                <span>
                                    <strong>Diterbitkan</strong>
                                    <small>Informasi dapat dilihat masyarakat.</small>
                                </span>
                            </label>

                        </div>

                        <div class="info-form-actions">
                            <a href="{{ route('user.informasi.index') }}"
                               class="btn btn-info-back">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-info-save">
                                <i class="fas fa-save mr-1"></i>
                                Simpan Informasi
                            </button>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
    document.getElementById('gambar').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewGambar');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.removeAttribute('src');
            preview.style.display = 'none';
        }
    });
</script>
@endpush
