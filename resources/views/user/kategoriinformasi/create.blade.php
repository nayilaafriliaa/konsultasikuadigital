
@extends('layouts.appuser')

@section('title', 'Tambah Kategori Informasi')

@section('content')

<style>
    .kategori-form-page {
        padding: 25px;
        color: #344054;
    }

    .kategori-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 23px;
    }

    .kategori-form-header h3 {
        font-size: 23px;
        font-weight: 700;
        color: #263b32;
        margin: 0 0 6px;
    }

    .kategori-form-header p {
        font-size: 12px;
        color: #8a9690;
        margin: 0;
    }

    .btn-kembali {
        background: #fff;
        border: 1px solid #e5ebe7;
        color: #66756c !important;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-kembali:hover {
        background: #f5f8f6;
        color: #087a55 !important;
    }

    .kategori-form-card {
        background: #fff;
        border: 1px solid #edf0ee;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(20,40,30,.04);
        overflow: hidden;
        max-width: 100%;
    }

    .kategori-card-heading {
        padding: 20px 23px;
        border-bottom: 1px solid #edf0ee;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .kategori-heading-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8f6ef;
        color: #087a55;
        border-radius: 10px;
        font-size: 17px;
    }

    .kategori-card-heading h5 {
        font-size: 15px;
        font-weight: 700;
        color: #34483e;
        margin: 0 0 5px;
    }

    .kategori-card-heading p {
        font-size: 11px;
        color: #929d96;
        margin: 0;
    }

    .kategori-form-body {
        padding: 25px 26px;
    }

    .form-section-title {
        color: #34483e;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf1ee;
    }

    .form-group {
        margin-bottom: 21px;
    }

    .form-group label {
        display: block;
        color: #47574d;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .required-mark {
        color: #e05252;
    }

    .kategori-form-control {
        width: 100%;
        min-height: 43px;
        border: 1px solid #e2e9e4;
        border-radius: 8px;
        padding: 10px 13px;
        color: #47574d;
        font-size: 12px;
        background: #fff;
        outline: none;
        transition: .2s;
    }

    .kategori-form-control:focus {
        border-color: #15966c;
        box-shadow: 0 0 0 3px rgba(21,150,108,.08);
    }

    .kategori-form-control::placeholder {
        color: #adb7b0;
    }

    textarea.kategori-form-control {
        min-height: 125px;
        resize: vertical;
        line-height: 1.7;
    }

    .form-help {
        display: block;
        font-size: 10px;
        color: #98a39c;
        margin-top: 7px;
    }

    .status-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .status-option {
        position: relative;
    }

    .status-option input {
        position: absolute;
        opacity: 0;
    }

    .status-option label {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 14px;
        border: 1px solid #e5ebe7;
        border-radius: 9px;
        cursor: pointer;
        margin: 0;
        transition: .2s;
    }

    .status-option label:hover {
        border-color: #9bcbb4;
        background: #fbfefc;
    }

    .status-option input:checked + label {
        border-color: #087a55;
        background: #f0f9f4;
        box-shadow: 0 0 0 2px rgba(8,122,85,.05);
    }

    .status-option-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .status-option-icon.aktif {
        background: #e4f5eb;
        color: #087a55;
    }

    .status-option-icon.nonaktif {
        background: #f0f1f3;
        color: #737d87;
    }

    .status-option-text strong {
        display: block;
        color: #34483e;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .status-option-text small {
        display: block;
        color: #939d96;
        font-size: 10px;
        font-weight: 400;
    }

    .kategori-form-footer {
        padding: 17px 26px;
        background: #fafcfb;
        border-top: 1px solid #edf0ee;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 9px;
    }

    .btn-batal {
        padding: 10px 17px;
        border: 1px solid #e1e8e3;
        border-radius: 7px;
        color: #6d7a71 !important;
        font-size: 12px;
        font-weight: 600;
        background: #fff;
    }

    .btn-simpan {
        padding: 10px 19px;
        border: none;
        border-radius: 7px;
        color: #fff !important;
        background: #087a55;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .btn-simpan:hover {
        background: #066544;
        box-shadow: 0 4px 10px rgba(8,122,85,.15);
    }

    .invalid-feedback-custom {
        color: #dc3545;
        font-size: 11px;
        margin-top: 6px;
        display: block;
    }

    @media(max-width: 767px) {
        .kategori-form-page {
            padding: 17px 12px 25px;
        }

        .kategori-form-body {
            padding: 20px 16px;
        }

        .kategori-card-heading {
            padding: 17px;
        }

        .status-options {
            grid-template-columns: 1fr;
        }

        .kategori-form-footer {
            padding: 15px;
        }
    }
</style>

<div class="kategori-form-page">

    {{-- HEADER --}}
    <div class="kategori-form-header">
        <div>
            <h3>
                <i class="fas fa-folder-plus mr-2" style="color:#087a55;"></i>
                Tambah Kategori
            </h3>
            <p>Tambahkan kategori baru untuk mengelompokkan informasi KUA.</p>
        </div>

        <a href="{{ route('user.kategoriInformasi.index') }}"
           class="btn-kembali">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali
        </a>
    </div>

    {{-- FORM CARD --}}
    <div class="kategori-form-card">

        <div class="kategori-card-heading">
            <div class="kategori-heading-icon">
                <i class="fas fa-layer-group"></i>
            </div>

            <div>
                <h5>Formulir Kategori Informasi</h5>
                <p>Lengkapi informasi kategori di bawah ini.</p>
            </div>
        </div>

        <form action="{{ route('user.kategoriInformasi.store') }}"
              method="POST">

            @csrf

            <div class="kategori-form-body">

                <div class="form-section-title">
                    <i class="fas fa-info-circle mr-1" style="color:#087a55;"></i>
                    Informasi Kategori
                </div>

                {{-- NAMA KATEGORI --}}
                <div class="form-group">
                    <label for="namaKategori">
                        Nama Kategori <span class="required-mark">*</span>
                    </label>

                    <input type="text"
                           name="namaKategori"
                           id="namaKategori"
                           class="kategori-form-control @error('namaKategori') is-invalid @enderror"
                           placeholder="Contoh: Profil KUA"
                           value="{{ old('namaKategori') }}"
                           maxlength="255"
                           required
                           autofocus>

                    @error('namaKategori')
                        <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror

                    <small class="form-help">
                        Masukkan nama kategori yang mudah dipahami masyarakat.
                    </small>
                </div>

                {{-- DESKRIPSI --}}
                <div class="form-group">
                    <label for="deskripsi">Deskripsi Kategori</label>

                    <textarea name="deskripsi"
                              id="deskripsi"
                              class="kategori-form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Jelaskan informasi yang termasuk dalam kategori ini...">{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror

                    <small class="form-help">
                        Deskripsi bersifat opsional dan membantu menjelaskan isi kategori.
                    </small>
                </div>

                {{-- STATUS --}}
                <div class="form-group mb-0">

                    <label>
                        Status Kategori <span class="required-mark">*</span>
                    </label>

                    <div class="status-options">

                        <div class="status-option">
                            <input type="radio"
                                   name="status"
                                   id="statusAktif"
                                   value="aktif"
                                   {{ old('status', 'aktif') == 'aktif' ? 'checked' : '' }}>

                            <label for="statusAktif">
                                <div class="status-option-icon aktif">
                                    <i class="fas fa-check-circle"></i>
                                </div>

                                <div class="status-option-text">
                                    <strong>Aktif</strong>
                                    <small>Kategori dapat digunakan.</small>
                                </div>
                            </label>
                        </div>

                        <div class="status-option">
                            <input type="radio"
                                   name="status"
                                   id="statusNonaktif"
                                   value="nonaktif"
                                   {{ old('status') == 'nonaktif' ? 'checked' : '' }}>

                            <label for="statusNonaktif">
                                <div class="status-option-icon nonaktif">
                                    <i class="fas fa-ban"></i>
                                </div>

                                <div class="status-option-text">
                                    <strong>Nonaktif</strong>
                                    <small>Kategori tidak digunakan sementara.</small>
                                </div>
                            </label>
                        </div>

                    </div>

                    @error('status')
                        <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror

                </div>

            </div>

            {{-- FOOTER --}}
            <div class="kategori-form-footer">

                <a href="{{ route('user.kategoriInformasi.index') }}"
                   class="btn-batal">
                    Batal
                </a>

                <button type="submit" class="btn-simpan">
                    <i class="fas fa-save mr-1"></i>
                    Simpan Kategori
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
