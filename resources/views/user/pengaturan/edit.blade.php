
@extends('layouts.appuser')

@section('title', $dataKategori['judul'])

@section('content')
<section class="content-header setting-header">
    <div class="container-fluid">
        <a href="{{ route('user.pengaturan.index') }}" class="setting-back">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Pengaturan
        </a>

        <h1>{{ $dataKategori['judul'] }}</h1>
        <p>{{ $dataKategori['deskripsi'] }}</p>
    </div>
</section>

<section class="content pb-4">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data yang kamu masukkan.</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="setting-form-card">

            <div class="setting-form-heading">
                <div class="setting-heading-icon">
                    <i class="{{ $dataKategori['ikon'] }}"></i>
                </div>
                <div>
                    <h5>{{ $dataKategori['judul'] }}</h5>
                    <p>Ubah konfigurasi di bawah, lalu simpan perubahan.</p>
                </div>
            </div>

            <form action="{{ route('user.pengaturan.update', $kategori) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="setting-fields">
                    @foreach($dataKategori['pengaturan'] as $key => $field)
                        @php
                            $nilaiTersimpan = $dataPengaturan->has($key)
                                ? $dataPengaturan[$key]->nilai
                                : $field['default'];
                        @endphp

                        <div class="form-group setting-field">
                            <label for="{{ $key }}">
                                {{ $field['label'] }}
                            </label>

                            @if($field['tipe'] === 'textarea')
                                <textarea
                                    name="{{ $key }}"
                                    id="{{ $key }}"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Masukkan {{ strtolower($field['label']) }}">{{ old($key, $nilaiTersimpan) }}</textarea>

                            @else
                                <input
                                    type="{{ $field['tipe'] }}"
                                    name="{{ $key }}"
                                    id="{{ $key }}"
                                    class="form-control"
                                    value="{{ old($key, $nilaiTersimpan) }}"
                                    @if($field['tipe'] === 'number') min="0" @endif
                                    placeholder="Masukkan {{ strtolower($field['label']) }}">
                            @endif

                            @error($key)
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    @endforeach
                </div>

                <div class="setting-form-footer">
                    <a href="{{ route('user.pengaturan.index') }}"
                       class="btn-setting-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-setting-save">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Pengaturan
                    </button>
                </div>

            </form>
        </div>

        <div class="setting-information">
            <i class="fas fa-info-circle"></i>
            <span>
                Pengaturan disimpan ke sistem ketika tombol Simpan Pengaturan ditekan.
                Perubahan pada beberapa konfigurasi akan diterapkan pada bagian
                aplikasi yang menggunakan data tersebut.
            </span>
        </div>

    </div>
</section>
@endsection

@push('styles')
<style>
    .setting-header {
        padding: 18px 0;
    }

    .setting-back {
        display: inline-block;
        font-size: 12px;
        color: #16804e;
        margin-bottom: 14px;
    }

    .setting-back:hover {
        color: #0b6139;
        text-decoration: none;
    }

    .setting-header h1 {
        color: #304538;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .setting-header p {
        font-size: 12px;
        color: #86938a;
    }

    .setting-form-card {
        background: #fff;
        border: 1px solid #e7eee8;
        border-radius: 11px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(30,60,45,.04);
    }

    .setting-form-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 21px;
        border-bottom: 1px solid #edf1ee;
    }

    .setting-heading-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 11px;
        background: #edf6ef;
        color: #15804e;
        font-size: 19px;
    }

    .setting-form-heading h5 {
        font-size: 15px;
        font-weight: 700;
        color: #33483a;
        margin-bottom: 4px;
    }

    .setting-form-heading p {
        font-size: 11px;
        color: #87948b;
        margin-bottom: 0;
    }

    .setting-fields {
        padding: 24px 21px 8px;
    }

    .setting-field {
        margin-bottom: 22px;
    }

    .setting-field label {
        display: block;
        color: #43564a;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .setting-field .form-control {
        border: 1px solid #dfe8e1;
        border-radius: 7px;
        font-size: 12px;
        color: #43564a;
        padding: 10px 12px;
        box-shadow: none;
    }

    .setting-field input.form-control {
        height: 41px;
    }

    .setting-field textarea.form-control {
        min-height: 95px;
        resize: vertical;
    }

    .setting-field .form-control:focus {
        border-color: #84bd96;
        box-shadow: 0 0 0 2px rgba(22,128,78,.07);
    }

    .setting-field ::placeholder {
        color: #b0bbb3;
    }

    .setting-form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        border-top: 1px solid #edf1ee;
        padding: 17px 21px;
        background: #fcfdfc;
    }

    .btn-setting-cancel,
    .btn-setting-save {
        border-radius: 7px;
        padding: 10px 17px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-setting-cancel {
        background: #fff;
        color: #718077;
        border: 1px solid #dfe7e1;
    }

    .btn-setting-cancel:hover {
        background: #f5f8f5;
        color: #4f6054;
    }

    .btn-setting-save {
        background: #087b4b;
        color: #fff;
        border: 1px solid #087b4b;
    }

    .btn-setting-save:hover {
        background: #06643d;
        color: #fff;
    }

    .setting-information {
        display: flex;
        gap: 10px;
        padding: 14px 17px;
        border-radius: 8px;
        background: #f2f8f4;
        color: #16804e;
        font-size: 11px;
        line-height: 1.7;
        margin-top: 16px;
    }

    .setting-information i {
        margin-top: 2px;
    }

    @media(max-width:576px) {
        .setting-form-heading,
        .setting-fields,
        .setting-form-footer {
            padding-left: 15px;
            padding-right: 15px;
        }

        .setting-form-footer {
            flex-wrap: wrap;
        }
    }
</style>
@endpush
