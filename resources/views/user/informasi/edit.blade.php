
@extends('layouts.appuser')

@section('title', 'Edit Informasi')

@section('content')

<style>
    .info-edit-page {
        padding: 24px 28px;
        background: #f5f8f6;
        min-height: 100vh;
        color: #34443b;
    }

    .info-edit-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .info-edit-header h3 {
        color: #234b38;
        font-size: 23px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .info-edit-header p {
        color: #89958d;
        font-size: 13px;
        margin: 0;
    }

    .info-edit-breadcrumb {
        font-size: 12px;
        color: #89958d;
        margin-bottom: 7px;
    }

    .info-edit-breadcrumb a {
        color: #16835b;
        text-decoration: none;
    }

    .info-edit-card {
        background: #fff;
        border: 1px solid #e9efeb;
        border-radius: 13px;
        box-shadow: 0 4px 18px rgba(28, 75, 49, .045);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .info-edit-heading {
        padding: 19px 23px;
        border-bottom: 1px solid #edf1ee;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .info-edit-icon {
        width: 39px;
        height: 39px;
        border-radius: 10px;
        background: #e9f7ef;
        color: #16835b;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .info-edit-heading h5 {
        font-size: 15px;
        font-weight: 700;
        color: #31513e;
        margin: 0;
    }

    .info-edit-heading small {
        font-size: 11px;
        color: #9aa69e;
    }

    .info-edit-body {
        padding: 24px;
    }

    .info-edit-page label {
        font-size: 13px;
        font-weight: 600;
        color: #43594a;
        margin-bottom: 8px;
    }

    .info-edit-page .form-control {
        border: 1px solid #e1e9e3;
        border-radius: 8px;
        min-height: 43px;
        font-size: 13px;
        box-shadow: none;
    }

    .info-edit-page .form-control:focus {
        border-color: #36a777;
        box-shadow: 0 0 0 3px rgba(54, 167, 119, .10);
    }

    .info-edit-page textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .info-edit-page .form-group {
        margin-bottom: 21px;
    }

    .info-edit-current-image {
        width: 100%;
        max-height: 230px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e5eee7;
        margin-bottom: 14px;
    }

    .info-edit-no-image {
        border: 1px dashed #cbdcd0;
        background: #f8fbf9;
        border-radius: 10px;
        padding: 30px 15px;
        text-align: center;
        color: #9aa69e;
        margin-bottom: 14px;
    }

    .info-edit-no-image i {
        display: block;
        font-size: 25px;
        margin-bottom: 9px;
        color: #80a990;
    }

    .info-edit-preview {
        width: 100%;
        max-height: 230px;
        object-fit: cover;
        border-radius: 10px;
        display: none;
        margin-top: 14px;
    }

    .info-edit-upload {
        border: 1.5px dashed #c9ded0;
        background: #f9fcfa;
        padding: 19px;
        text-align: center;
        border-radius: 10px;
        cursor: pointer;
    }

    .info-edit-upload i {
        font-size: 24px;
        color: #26976a;
        display: block;
        margin-bottom: 8px;
    }

    .info-edit-upload span {
        font-size: 11px;
        color: #89958d;
    }

    .info-edit-status {
        border: 1px solid #e5ece7;
        border-radius: 9px;
        padding: 13px;
        margin-bottom: 10px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        cursor: pointer;
    }

    .info-edit-status:has(input:checked) {
        border-color: #5ab487;
        background: #eff9f2;
    }

    .info-edit-status input {
        margin-top: 3px;
        accent-color: #16835b;
    }

    .info-edit-status strong {
        font-size: 12px;
        display: block;
    }

    .info-edit-status small {
        color: #9aa69e;
        font-size: 10px;
        font-weight: 400;
    }

    .info-edit-actions {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
        padding-top: 20px;
        border-top: 1px solid #edf1ee;
        margin-top: 15px;
    }

    .btn-edit-save {
        background: #16835b;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 19px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-edit-save:hover {
        background: #106b49;
        color: white;
    }

    .btn-edit-back {
        background: #f1f4f2;
        color: #617067;
        border-radius: 8px;
        padding: 10px 17px;
        font-size: 12px;
        font-weight: 600;
    }

    @media(max-width: 767px) {
        .info-edit-page {
            padding: 18px 12px;
        }

        .info-edit-body {
            padding: 17px;
        }
    }
</style>

<div class="info-edit-page">

    <div class="info-edit-header">
        <div>
            <div class="info-edit-breadcrumb">
                <a href="{{ route('user.informasi.index') }}">Informasi</a>
                / Edit Informasi
            </div>

            <h3>Edit Informasi</h3>
            <p>Perbarui informasi yang telah tersimpan di sistem.</p>
        </div>

        <a href="{{ route('user.informasi.index') }}"
           class="btn btn-edit-back">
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

    <form action="{{ route('user.informasi.update', $informasi->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-lg-8">

                <div class="info-edit-card">

                    <div class="info-edit-heading">
                        <div class="info-edit-icon">
                            <i class="fas fa-edit"></i>
                        </div>

                        <div>
                            <h5>Detail Informasi</h5>
                            <small>Ubah konten informasi KUA.</small>
                        </div>
                    </div>

                    <div class="info-edit-body">

                        <div class="form-group">
                            <label>Judul Informasi <span class="text-danger">*</span></label>

                            <input type="text"
                                   name="judul"
                                   class="form-control"
                                   value="{{ old('judul', $informasi->judul) }}"
                                   required>

                            @error('judul')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Kategori Informasi</label>

                            <select name="kategoriInformasiId" class="form-control">
                                <option value="">-- Pilih Kategori --</option>

                                @foreach ($kategoriInformasi as $kategori)
                                    <option value="{{ $kategori->id }}"
                                        {{ old('kategoriInformasiId', $informasi->kategoriInformasiId) == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->namaKategori }}
                                    </option>
                                @endforeach
                            </select>

                            @error('kategoriInformasiId')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Ringkasan Informasi</label>

                            <textarea name="ringkasan"
                                      class="form-control"
                                      placeholder="Masukkan ringkasan informasi...">{{ old('ringkasan', $informasi->ringkasan) }}</textarea>

                            @error('ringkasan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Isi Informasi <span class="text-danger">*</span></label>

                            <textarea name="isi"
                                      class="form-control"
                                      rows="12"
                                      required>{{ old('isi', $informasi->isi) }}</textarea>

                            @error('isi')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

            </div>

            <div class="col-lg-4">

                <div class="info-edit-card">

                    <div class="info-edit-heading">
                        <div class="info-edit-icon">
                            <i class="fas fa-image"></i>
                        </div>

                        <div>
                            <h5>Gambar Informasi</h5>
                            <small>Kelola gambar informasi.</small>
                        </div>
                    </div>

                    <div class="info-edit-body">

                        <div class="form-group">
                            <label>Gambar Saat Ini</label>

                            @if ($informasi->gambar)
                                <img src="{{ asset('storage/' . $informasi->gambar) }}"
                                     class="info-edit-current-image"
                                     id="gambarLama"
                                     alt="Gambar informasi">
                            @else
                                <div class="info-edit-no-image" id="gambarLama">
                                    <i class="fas fa-image"></i>
                                    Belum ada gambar.
                                </div>
                            @endif

                            <label>Ganti Gambar</label>

                            <label for="gambar" class="info-edit-upload d-block">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Pilih gambar baru dari perangkat</span>
                            </label>

                            <input type="file"
                                   name="gambar"
                                   id="gambar"
                                   class="d-none"
                                   accept="image/jpeg,image/png,image/webp">

                            <img id="previewGambar"
                                 class="info-edit-preview"
                                 alt="Preview gambar baru">

                            <small class="text-muted d-block mt-2">
                                JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                            </small>

                            @error('gambar')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="info-edit-card">

                    <div class="info-edit-heading">
                        <div class="info-edit-icon">
                            <i class="fas fa-globe"></i>
                        </div>

                        <div>
                            <h5>Status Publikasi</h5>
                            <small>Atur status informasi.</small>
                        </div>
                    </div>

                    <div class="info-edit-body">

                        <label class="info-edit-status">
                            <input type="radio"
                                   name="status"
                                   value="draft"
                                   {{ old('status', $informasi->status) == 'draft' ? 'checked' : '' }}>

                            <span>
                                <strong>Draft</strong>
                                <small>Belum ditampilkan kepada masyarakat.</small>
                            </span>
                        </label>

                        <label class="info-edit-status">
                            <input type="radio"
                                   name="status"
                                   value="diterbitkan"
                                   {{ old('status', $informasi->status) == 'diterbitkan' ? 'checked' : '' }}>

                            <span>
                                <strong>Diterbitkan</strong>
                                <small>Dapat dilihat oleh masyarakat.</small>
                            </span>
                        </label>

                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <div class="info-edit-actions">
                            <a href="{{ route('user.informasi.index') }}"
                               class="btn btn-edit-back">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-edit-save">
                                <i class="fas fa-save mr-1"></i>
                                Simpan Perubahan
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
