
@extends('layouts.appmasyarakat')

@section('content')

@php
    $masyarakat = Auth::guard('masyarakat')->user();
@endphp

<style>
    .konsultasi-wrapper {
        padding: 10px 5px 25px;
    }

    .konsultasi-card {
        border: 1px solid #e5ece8;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(20, 60, 40, 0.05);
        overflow: hidden;
        background: #fff;
    }

    .konsultasi-header {
        padding: 22px 25px;
        border-bottom: 1px solid #edf1ef;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .konsultasi-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #e8f5ed;
        color: #15804d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .konsultasi-header h4 {
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 4px;
        color: #263b32;
    }

    .konsultasi-header p {
        margin: 0;
        color: #84918a;
        font-size: 13px;
    }

    .konsultasi-body {
        padding: 25px;
    }

    .section-label {
        font-weight: 700;
        font-size: 14px;
        color: #344b3f;
        padding-bottom: 12px;
        margin-bottom: 18px;
        border-bottom: 1px solid #edf1ef;
    }

    .section-label i {
        color: #22a06b;
        margin-right: 7px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        font-size: 13px;
        color: #45574d;
        margin-bottom: 8px;
    }

    .form-control {
        height: 43px;
        border-radius: 8px;
        border: 1px solid #dce5e0;
        background: #fff;
        padding: 10px 13px;
        font-size: 13px;
        color: #49574f;
        box-shadow: none !important;
    }

    .form-control:focus {
        border-color: #58ad7c;
    }

    .form-control[readonly] {
        background: #f5f8f6;
        color: #66766d;
    }

    textarea.form-control {
        height: auto;
        min-height: 160px;
        resize: vertical;
        line-height: 1.7;
    }

    .form-hint {
        font-size: 12px;
        color: #89958e;
        margin-top: 6px;
    }

    .btn-konsultasi {
        background: #168452;
        color: #fff !important;
        border: 1px solid #168452;
        padding: 11px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        transition: .2s;
    }

    .btn-konsultasi:hover {
        background: #116b42;
        border-color: #116b42;
    }

    .btn-kembali {
        background: #fff;
        border: 1px solid #dce5e0;
        color: #68776e !important;
        padding: 11px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .info-konsultasi {
        background: #f0f8f3;
        border: 1px solid #dcefe3;
        padding: 14px 16px;
        border-radius: 9px;
        font-size: 12px;
        color: #547260;
        line-height: 1.7;
        margin-bottom: 24px;
    }

    .info-konsultasi i {
        color: #198650;
        margin-right: 5px;
    }

    .invalid-feedback-custom {
        color: #dc3545;
        font-size: 12px;
        margin-top: 6px;
        display: block;
    }

    @media(max-width: 767px) {
        .konsultasi-body {
            padding: 18px;
        }

        .konsultasi-header {
            padding: 18px;
        }

        .btn-konsultasi,
        .btn-kembali {
            width: 100%;
        }
    }
</style>

<div class="konsultasi-wrapper">

    {{-- NOTIFIKASI VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong><i class="fas fa-exclamation-circle mr-1"></i> Periksa kembali formulir Anda.</strong>
            <ul class="mb-0 mt-2 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CARD FORM --}}
    <div class="konsultasi-card">

        {{-- HEADER --}}
        <div class="konsultasi-header">
            <div class="konsultasi-icon">
                <i class="fas fa-comments"></i>
            </div>

            <div>
                <h4>Formulir Konsultasi</h4>
                <p>Lengkapi informasi konsultasi Anda dengan benar.</p>
            </div>
        </div>

        <div class="konsultasi-body">

            <div class="info-konsultasi">
                <i class="fas fa-info-circle"></i>
                Sampaikan permasalahan atau pertanyaan Anda secara jelas dan sopan.
                Petugas KUA akan membantu memberikan arahan sesuai kebutuhan konsultasi Anda.
            </div>

            <form action="{{ route('konsultasi.masyarakat.store') }}"
                  method="POST">
                @csrf

                {{-- INFORMASI PEMOHON --}}
                <div class="section-label">
                    <i class="fas fa-user-circle"></i>
                    Informasi Pemohon
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $masyarakat->nama ?? '-' }}"
                                   readonly>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nomor Telepon</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $masyarakat->noHp ?? '-' }}"
                                   readonly>
                        </div>
                    </div>
                </div>

                {{-- DETAIL KONSULTASI --}}
                <div class="section-label mt-3">
                    <i class="fas fa-file-alt"></i>
                    Detail Konsultasi
                </div>

                {{-- KATEGORI --}}
                <div class="form-group">
                    <label for="kategori">
                        Kategori Konsultasi <span class="text-danger">*</span>
                    </label>

                    <select name="kategori"
                            id="kategori"
                            class="form-control @error('kategori') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Kategori Konsultasi --</option>

                        <option value="pernikahan" {{ old('kategori') == 'pernikahan' ? 'selected' : '' }}>
                            Bimbingan Perkawinan
                        </option>

                        <option value="perceraian" {{ old('kategori') == 'perceraian' ? 'selected' : '' }}>
                            Permasalahan Perceraian
                        </option>

                        <option value="keluarga" {{ old('kategori') == 'keluarga' ? 'selected' : '' }}>
                            Konsultasi Keluarga
                        </option>

                        <option value="rujuk" {{ old('kategori') == 'rujuk' ? 'selected' : '' }}>
                            Bimbingan Rujuk
                        </option>

                        <option value="waris" {{ old('kategori') == 'waris' ? 'selected' : '' }}>
                            Konsultasi Waris
                        </option>

                        <option value="keagamaan" {{ old('kategori') == 'keagamaan' ? 'selected' : '' }}>
                            Konsultasi Keagamaan
                        </option>

                        <option value="lainnya" {{ old('kategori') == 'lainnya' ? 'selected' : '' }}>
                            Lainnya
                        </option>
                    </select>

                    @error('kategori')
                        <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror
                </div>

                {{-- JUDUL --}}
                <div class="form-group">
                    <label for="judul">
                        Topik Konsultasi <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="judul"
                           id="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           placeholder="Contoh: Konsultasi mengenai persiapan pernikahan"
                           maxlength="255"
                           value="{{ old('judul') }}"
                           required>

                    <div class="form-hint">
                        Tuliskan topik konsultasi secara singkat dan jelas.
                    </div>

                    @error('judul')
                        <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror
                </div>

                {{-- PESAN AWAL --}}
                <div class="form-group">
                    <label for="pesan">
                        Ceritakan Permasalahan Anda <span class="text-danger">*</span>
                    </label>

                    <textarea name="pesan"
                              id="pesan"
                              class="form-control @error('pesan') is-invalid @enderror"
                              rows="6"
                              placeholder="Tuliskan pertanyaan, permasalahan, atau hal yang ingin Anda konsultasikan secara lengkap..."
                              required>{{ old('pesan') }}</textarea>

                    <div class="form-hint">
                        Minimal 5 karakter. Jelaskan permasalahan agar petugas dapat memahami konteks konsultasi Anda.
                    </div>

                    @error('pesan')
                        <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror
                </div>

                {{-- FOOTER BUTTON --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 pt-3"
                     style="border-top: 1px solid #edf1ef; gap: 10px;">

                    <a href="{{ route('konsultasi.masyarakat.index') }}"
                       class="btn btn-kembali">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-konsultasi">
                        <i class="fas fa-paper-plane mr-1"></i>
                        Kirim Konsultasi
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
