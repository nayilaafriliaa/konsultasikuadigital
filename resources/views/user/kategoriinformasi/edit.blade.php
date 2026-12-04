
@extends('layouts.appuser')

@section('title', 'Edit Kategori Informasi')

@section('content')

<style>
    .kategori-edit-page {
        padding: 25px;
        color: #344054;
    }

    .kategori-edit-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 23px;
    }

    .kategori-edit-header h3 {
        font-size: 23px;
        font-weight: 700;
        color: #263b32;
        margin: 0 0 6px;
    }

    .kategori-edit-header p {
        color: #8a9690;
        font-size: 12px;
        margin: 0;
    }

    .btn-kembali-edit {
        background: #fff;
        border: 1px solid #e5ebe7;
        color: #66756c !important;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-kembali-edit:hover {
        background: #f5f8f6;
        color: #087a55 !important;
    }

    .kategori-edit-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 300px;
        gap: 20px;
        align-items: start;
    }

    .kategori-edit-card {
        background: #fff;
        border: 1px solid #edf0ee;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(20,40,30,.04);
        overflow: hidden;
    }

    .edit-card-heading {
        padding: 19px 22px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #edf0ee;
    }

    .edit-heading-icon {
        width: 43px;
        height: 43px;
        border-radius: 10px;
        background: #fff4e5;
        color: #c88727;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 17px;
    }

    .edit-card-heading h5 {
        font-size: 14px;
        color: #34483e;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .edit-card-heading p {
        font-size: 11px;
        color: #929d96;
        margin: 0;
    }

    .edit-card-body {
        padding: 24px;
    }

    .edit-section-title {
        font-size: 13px;
        font-weight: 700;
        color: #34483e;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf1ee;
        margin-bottom: 20px;
    }

    .edit-form-group {
        margin-bottom: 21px;
    }

    .edit-form-group label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #47574d;
        margin-bottom: 8px;
    }

    .edit-required {
        color: #e05252;
    }

    .edit-control {
        display: block;
        width: 100%;
        min-height: 43px;
        border: 1px solid #e2e9e4;
        border-radius: 8px;
        padding: 10px 13px;
        color: #47574d;
        background: #fff;
        font-size: 12px;
        outline: none;
        transition: .2s;
    }

    .edit-control:focus {
        border-color: #15966c;
        box-shadow: 0 0 0 3px rgba(21,150,108,.08);
    }

    .edit-control::placeholder {
        color: #adb7b0;
    }

    textarea.edit-control {
        min-height: 125px;
        resize: vertical;
        line-height: 1.7;
    }

    .edit-help {
        display: block;
        color: #98a39c;
        font-size: 10px;
        margin-top: 7px;
    }

    /* STATUS OPTIONS */
    .edit-status-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .edit-status-option {
        position: relative;
    }

    .edit-status-option input {
        position: absolute;
        opacity: 0;
    }

    .edit-status-option label {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px;
        border: 1px solid #e5ebe7;
        border-radius: 9px;
        cursor: pointer;
        margin: 0;
        transition: .2s;
    }

    .edit-status-option label:hover {
        border-color: #9bcbb4;
    }

    .edit-status-option input:checked + label {
        border-color: #087a55;
        background: #f0f9f4;
        box-shadow: 0 0 0 2px rgba(8,122,85,.05);
    }

    .edit-status-icon {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .edit-status-icon.aktif {
        background: #e4f5eb;
        color: #087a55;
    }

    .edit-status-icon.nonaktif {
        background: #f0f1f3;
        color: #737d87;
    }

    .edit-status-text strong {
        display: block;
        font-size: 12px;
        color: #34483e;
        margin-bottom: 3px;
    }

    .edit-status-text small {
        color: #929d96;
        font-size: 10px;
        font-weight: 400;
    }

    /* FOOTER */
    .edit-card-footer {
        padding: 16px 24px;
        background: #fafcfb;
        border-top: 1px solid #edf0ee;
        display: flex;
        justify-content: flex-end;
        gap: 9px;
    }

    .btn-edit-cancel {
        padding: 10px 17px;
        border: 1px solid #e1e8e3;
        border-radius: 7px;
        color: #6d7a71 !important;
        background: #fff;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-edit-save {
        padding: 10px 19px;
        border: none;
        border-radius: 7px;
        background: #087a55;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .btn-edit-save:hover {
        background: #066544;
        box-shadow: 0 4px 10px rgba(8,122,85,.15);
    }

    /* SIDE INFORMATION */
    .edit-side-card {
        background: #fff;
        border: 1px solid #edf0ee;
        border-radius: 11px;
        padding: 19px;
        box-shadow: 0 4px 16px rgba(20,40,30,.035);
    }

    .edit-side-card h6 {
        font-size: 13px;
        font-weight: 700;
        color: #34483e;
        margin: 0 0 17px;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf0ee;
    }

    .edit-info-item {
        margin-bottom: 16px;
    }

    .edit-info-item:last-child {
        margin-bottom: 0;
    }

    .edit-info-item small {
        display: block;
        color: #98a39c;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .edit-info-item strong {
        display: block;
        color: #47574d;
        font-size: 12px;
        font-weight: 600;
        word-break: break-word;
    }

    .edit-info-note {
        background: #f0f8f3;
        border: 1px solid #e0efe5;
        border-radius: 8px;
        padding: 13px;
        margin-top: 18px;
        color: #648171;
        font-size: 11px;
        line-height: 1.7;
    }

    .edit-info-note i {
        color: #087a55;
        margin-right: 5px;
    }

    .edit-invalid {
        color: #dc3545;
        font-size: 11px;
        display: block;
        margin-top: 6px;
    }

    @media(max-width: 991px) {
        .kategori-edit-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 767px) {
        .kategori-edit-page {
            padding: 17px 12px 25px;
        }

        .edit-card-body {
            padding: 19px 16px;
        }

        .edit-card-heading {
            padding: 16px;
        }

        .edit-status-options {
            grid-template-columns: 1fr;
        }

        .edit-card-footer {
            padding: 15px;
        }
    }
</style>

<div class="kategori-edit-page">

    {{-- HEADER --}}
    <div class="kategori-edit-header">

        <div>
            <h3>
                <i class="fas fa-edit mr-2" style="color:#087a55;"></i>
                Edit Kategori Informasi
            </h3>

            <p>
                Perbarui informasi kategori yang sudah tersimpan.
            </p>
        </div>

        <a href="{{ route('user.kategoriInformasi.index') }}"
           class="btn-kembali-edit">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali
        </a>

    </div>

    <div class="kategori-edit-grid">

        {{-- FORM EDIT --}}
        <div class="kategori-edit-card">

            <div class="edit-card-heading">

                <div class="edit-heading-icon">
                    <i class="fas fa-pen"></i>
                </div>

                <div>
                    <h5>Formulir Edit Kategori</h5>
                    <p>Ubah data kategori sesuai kebutuhan.</p>
                </div>

            </div>

            <form action="{{ route('user.kategoriInformasi.update', $kategoriInformasi->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="edit-card-body">

                    <div class="edit-section-title">
                        <i class="fas fa-info-circle mr-1"
                           style="color:#087a55;"></i>
                        Informasi Kategori
                    </div>

                    {{-- NAMA KATEGORI --}}
                    <div class="edit-form-group">

                        <label for="namaKategori">
                            Nama Kategori <span class="edit-required">*</span>
                        </label>

                        <input type="text"
                               name="namaKategori"
                               id="namaKategori"
                               class="edit-control @error('namaKategori') is-invalid @enderror"
                               value="{{ old('namaKategori', $kategoriInformasi->namaKategori) }}"
                               placeholder="Masukkan nama kategori"
                               maxlength="255"
                               required>

                        @error('namaKategori')
                            <span class="edit-invalid">{{ $message }}</span>
                        @enderror

                        <small class="edit-help">
                            Nama kategori akan digunakan sebagai identitas pengelompokan informasi.
                        </small>

                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="edit-form-group">

                        <label for="deskripsi">Deskripsi Kategori</label>

                        <textarea name="deskripsi"
                                  id="deskripsi"
                                  class="edit-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Jelaskan kategori informasi ini...">{{ old('deskripsi', $kategoriInformasi->deskripsi) }}</textarea>

                        @error('deskripsi')
                            <span class="edit-invalid">{{ $message }}</span>
                        @enderror

                        <small class="edit-help">
                            Deskripsi dapat dikosongkan jika tidak diperlukan.
                        </small>

                    </div>

                    {{-- STATUS --}}
                    <div class="edit-form-group mb-0">

                        <label>
                            Status Kategori <span class="edit-required">*</span>
                        </label>

                        <div class="edit-status-options">

                            <div class="edit-status-option">

                                <input type="radio"
                                       name="status"
                                       id="editStatusAktif"
                                       value="aktif"
                                       {{ old('status', $kategoriInformasi->status) == 'aktif' ? 'checked' : '' }}>

                                <label for="editStatusAktif">

                                    <div class="edit-status-icon aktif">
                                        <i class="fas fa-check-circle"></i>
                                    </div>

                                    <div class="edit-status-text">
                                        <strong>Aktif</strong>
                                        <small>Kategori dapat digunakan.</small>
                                    </div>

                                </label>

                            </div>

                            <div class="edit-status-option">

                                <input type="radio"
                                       name="status"
                                       id="editStatusNonaktif"
                                       value="nonaktif"
                                       {{ old('status', $kategoriInformasi->status) == 'nonaktif' ? 'checked' : '' }}>

                                <label for="editStatusNonaktif">

                                    <div class="edit-status-icon nonaktif">
                                        <i class="fas fa-ban"></i>
                                    </div>

                                    <div class="edit-status-text">
                                        <strong>Nonaktif</strong>
                                        <small>Kategori tidak digunakan sementara.</small>
                                    </div>

                                </label>

                            </div>

                        </div>

                        @error('status')
                            <span class="edit-invalid">{{ $message }}</span>
                        @enderror

                    </div>

                </div>

                {{-- FORM FOOTER --}}
                <div class="edit-card-footer">

                    <a href="{{ route('user.kategoriInformasi.index') }}"
                       class="btn-edit-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-edit-save">
                        <i class="fas fa-save mr-1"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

        {{-- INFORMASI SAMPING --}}
        <div>

            <div class="edit-side-card">

                <h6>
                    <i class="fas fa-clipboard-list mr-1"
                       style="color:#087a55;"></i>
                    Informasi Data
                </h6>

                <div class="edit-info-item">
                    <small>ID Kategori</small>
                    <strong>#{{ $kategoriInformasi->id }}</strong>
                </div>

                <div class="edit-info-item">
                    <small>Slug Kategori</small>
                    <strong>{{ $kategoriInformasi->slug }}</strong>
                </div>

                <div class="edit-info-item">
                    <small>Jumlah Informasi</small>
                    <strong>
                        {{ $kategoriInformasi->informasi()->count() }}
                        Informasi
                    </strong>
                </div>

                <div class="edit-info-item">
                    <small>Dibuat Pada</small>
                    <strong>
                        {{ $kategoriInformasi->created_at?->format('d M Y, H:i') ?? '-' }}
                    </strong>
                </div>

                <div class="edit-info-item">
                    <small>Terakhir Diperbarui</small>
                    <strong>
                        {{ $kategoriInformasi->updated_at?->format('d M Y, H:i') ?? '-' }}
                    </strong>
                </div>

            </div>

            <div class="edit-info-note">
                <i class="fas fa-lightbulb"></i>
                <strong>Catatan:</strong>
                Perubahan nama kategori akan memperbarui slug secara otomatis.
                Informasi yang menggunakan kategori ini tetap tersimpan.
            </div>

        </div>

    </div>

</div>

@endsection
