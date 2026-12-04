
@extends('layouts.appmasyarakat')

@section('title', 'Ajukan Janji Temu')

@section('content')

@php
    $daftarJamMulai = [];
    $daftarJamSelesai = [];

    for ($menit = 8 * 60; $menit <= 15 * 60 + 30; $menit += 30) {
        $daftarJamMulai[] = sprintf('%02d:%02d', intdiv($menit, 60), $menit % 60);
    }

    for ($menit = 8 * 60 + 30; $menit <= 16 * 60; $menit += 30) {
        $daftarJamSelesai[] = sprintf('%02d:%02d', intdiv($menit, 60), $menit % 60);
    }

    $oldMulai = old('jamMulai', '');
    $oldSelesai = old('jamSelesai', '');
@endphp

<style>
    .aj-page {
        padding: 8px 5px 30px;
        color: #344b40;
    }

    /* HEADER */
    .aj-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .aj-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 10px 16px;
        background: #fff;
        border: 1px solid #e1eae3;
        border-radius: 9px;
        color: #587261 !important;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        transition: .2s;
        box-shadow: 0 2px 7px rgba(30, 80, 50, .035);
    }

    .aj-back:hover {
        background: #f0f8f2;
        border-color: #a9d1b7;
        color: #16845a !important;
    }

    .aj-header {
        margin-bottom: 22px;
    }

    .aj-title {
        font-size: 24px;
        font-weight: 700;
        color: #28523c;
        margin: 0;
    }

    .aj-subtitle {
        font-size: 13px;
        color: #89978e;
        margin-top: 7px;
    }

    /* CARD */
    .aj-card {
        background: #fff;
        border: 1px solid #e6eee8;
        border-radius: 15px;
        overflow: visible;
        box-shadow: 0 4px 18px rgba(30, 80, 50, .045);
    }

    .aj-card-header {
        padding: 20px 23px;
        border-bottom: 1px solid #edf1ed;
        border-radius: 15px 15px 0 0;
    }

    .aj-card-header h5 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #345440;
    }

    .aj-card-header p {
        margin: 6px 0 0;
        font-size: 12px;
        color: #89968e;
    }

    .aj-card-body {
        padding: 24px;
    }

    /* FORM */
    .aj-label {
        display: block;
        color: #4c6253;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .aj-label .required {
        color: #e06b6b;
    }

    .aj-input,
    .aj-textarea {
        display: block;
        width: 100%;
        border: 1px solid #e0e9e2;
        background: #fbfdfb;
        border-radius: 9px;
        padding: 12px 13px;
        font-size: 13px;
        color: #405448;
        outline: none;
        transition: .2s;
    }

    .aj-input:focus,
    .aj-textarea:focus {
        border-color: #78b895;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(22, 132, 90, .08);
    }

    .aj-textarea {
        resize: vertical;
        min-height: 135px;
    }

    .aj-field {
        margin-bottom: 22px;
    }

    .aj-help {
        font-size: 11px;
        color: #94a097;
        margin-top: 7px;
        line-height: 1.6;
    }

    .aj-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    /* NOTICE */
    .aj-notice {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        background: #f1f8f3;
        border: 1px solid #e0eee3;
        border-radius: 10px;
        padding: 14px 16px;
        color: #587261;
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 24px;
    }

    .aj-notice i {
        color: #16845a;
        margin-top: 2px;
    }

    .aj-section-label {
        font-size: 12px;
        font-weight: 700;
        color: #345440;
        margin: 5px 0 16px;
    }

    /* CUSTOM DROPDOWN */
    .aj-dropdown {
        position: relative;
        width: 100%;
    }

    .aj-dropdown-button {
        width: 100%;
        min-height: 46px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 11px 13px;
        border: 1px solid #e0e9e2;
        border-radius: 9px;
        background: #fbfdfb;
        color: #405448;
        font-size: 13px;
        text-align: left;
        cursor: pointer;
        transition: .2s;
    }

    .aj-dropdown-button:hover,
    .aj-dropdown.open .aj-dropdown-button {
        border-color: #78b895;
        background: #fff;
    }

    .aj-dropdown-button:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(22, 132, 90, .08);
    }

    .aj-dropdown-button .placeholder {
        color: #9aa79e;
    }

    .aj-dropdown-button i {
        color: #16845a;
        transition: transform .2s;
    }

    .aj-dropdown.open .aj-dropdown-button i {
        transform: rotate(180deg);
    }

    .aj-dropdown-menu {
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        bottom: auto;
        left: 0;
        right: 0;
        z-index: 1050;
        background: #fff;
        border: 1px solid #e0e9e2;
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(30, 80, 50, .12);
        padding: 6px;
        max-height: 220px;
        overflow-y: auto;
    }

    .aj-dropdown.open .aj-dropdown-menu {
        display: block;
    }

    .aj-dropdown-option {
        display: block;
        width: 100%;
        padding: 10px 12px;
        border: none;
        border-radius: 7px;
        background: #fff;
        color: #405448;
        text-align: left;
        font-size: 13px;
        cursor: pointer;
        transition: .15s;
    }

    .aj-dropdown-option:hover {
        background: #f0f8f2;
        color: #16845a;
    }

    .aj-dropdown-option.selected {
        background: #eaf5ed;
        color: #16845a;
        font-weight: 700;
    }

    .aj-dropdown-option:disabled {
        color: #c5ccc7;
        background: #fafbfa;
        cursor: not-allowed;
    }

    /* ACTION */
    .aj-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        border-top: 1px solid #edf1ed;
        padding-top: 20px;
        margin-top: 7px;
    }

    .aj-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 11px 19px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        border: 1px solid transparent;
        cursor: pointer;
        transition: .2s;
    }

    .aj-btn-cancel {
        background: #fff;
        border-color: #e1eae3;
        color: #78877e !important;
    }

    .aj-btn-cancel:hover {
        background: #f5f8f5;
        border-color: #b8d5c0;
    }

    .aj-btn-submit {
        background: #16845a;
        color: #fff !important;
    }

    .aj-btn-submit:hover {
        background: #106b49;
    }

    .aj-error {
        color: #d34f4f;
        font-size: 11px;
        margin-top: 6px;
    }

    @media(max-width: 576px) {
        .aj-page {
            padding: 5px 0 25px;
        }

        .aj-title {
            font-size: 20px;
        }

        .aj-card-body {
            padding: 17px;
        }

        .aj-card-header {
            padding: 17px;
        }

        .aj-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .aj-actions {
            flex-direction: column-reverse;
        }

        .aj-actions .aj-btn {
            width: 100%;
        }
    }
</style>

<div class="aj-page">

    {{-- HEADER --}}
    <div class="aj-header">
        <h3 class="aj-title">
            <i class="fas fa-calendar-plus mr-2" style="color:#16845a;"></i>
            Ajukan Janji Temu
        </h3>

        <div class="aj-subtitle">
            Lengkapi formulir berikut untuk mengajukan pertemuan dengan petugas KUA.
        </div>
    </div>

    {{-- ERROR VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger" style="border-radius:10px;font-size:13px;">
            <strong>
                <i class="fas fa-exclamation-circle mr-1"></i>
                Periksa kembali data Anda.
            </strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM CARD --}}
    <div class="aj-card">

        <div class="aj-card-header">
            <h5>
                <i class="fas fa-clipboard-list mr-2" style="color:#16845a;"></i>
                Formulir Pengajuan
            </h5>

            <p>
                Pastikan tanggal, waktu, dan keperluan pertemuan telah diisi dengan benar.
            </p>
        </div>

        <div class="aj-card-body">

            <div class="aj-notice">
                <i class="fas fa-info-circle"></i>
                <div>
                    Pengajuan Anda akan berstatus <strong>Menunggu</strong>
                    sampai petugas KUA melakukan konfirmasi.
                    Jam pelayanan tersedia pukul <strong>08.00–16.00</strong>.
                </div>
            </div>

            <form action="{{ route('janjiTemu.masyarakat.store') }}" method="POST">
                @csrf

                {{-- TANGGAL --}}
                <div class="aj-field">
                    <label class="aj-label">
                        <i class="fas fa-calendar-day mr-1" style="color:#16845a;"></i>
                        Tanggal Pertemuan <span class="required">*</span>
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        class="aj-input"
                        value="{{ old('tanggal') }}"
                        min="{{ date('Y-m-d') }}"
                        required
                    >

                    <div class="aj-help">
                        Pilih tanggal pertemuan yang Anda inginkan.
                    </div>

                    @error('tanggal')
                        <div class="aj-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- WAKTU --}}
                <div class="aj-section-label">
                    <i class="fas fa-clock mr-1" style="color:#16845a;"></i>
                    Pilihan Waktu Pertemuan
                </div>

                <div class="aj-grid">

                    {{-- JAM MULAI --}}
                    <div class="aj-field">
                        <label class="aj-label">
                            Jam Mulai <span class="required">*</span>
                        </label>

                        <input type="hidden" name="jamMulai" id="jamMulaiValue" value="{{ $oldMulai }}" required>

                        <div class="aj-dropdown" id="dropdownMulai">
                            <button type="button"
                                    class="aj-dropdown-button"
                                    aria-expanded="false">
                                <span class="{{ $oldMulai ? '' : 'placeholder' }}">
                                    {{ $oldMulai ?: '-- Pilih Jam Mulai --' }}
                                </span>
                                <i class="fas fa-chevron-down"></i>
                            </button>

                            <div class="aj-dropdown-menu">
                                @foreach ($daftarJamMulai as $jam)
                                    <button type="button"
                                            class="aj-dropdown-option {{ $oldMulai == $jam ? 'selected' : '' }}"
                                            data-value="{{ $jam }}">
                                        <i class="far fa-clock mr-2"></i>{{ $jam }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="aj-help">
                            Pilih waktu mulai pertemuan.
                        </div>

                        @error('jamMulai')
                            <div class="aj-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- JAM SELESAI --}}
                    <div class="aj-field">
                        <label class="aj-label">
                            Jam Selesai <span class="required">*</span>
                        </label>

                        <input type="hidden" name="jamSelesai" id="jamSelesaiValue" value="{{ $oldSelesai }}" required>

                        <div class="aj-dropdown" id="dropdownSelesai">
                            <button type="button"
                                    class="aj-dropdown-button"
                                    aria-expanded="false">
                                <span class="{{ $oldSelesai ? '' : 'placeholder' }}">
                                    {{ $oldSelesai ?: '-- Pilih Jam Selesai --' }}
                                </span>
                                <i class="fas fa-chevron-down"></i>
                            </button>

                            <div class="aj-dropdown-menu">
                                @foreach ($daftarJamSelesai as $jam)
                                    <button type="button"
                                            class="aj-dropdown-option {{ $oldSelesai == $jam ? 'selected' : '' }}"
                                            data-value="{{ $jam }}">
                                        <i class="far fa-clock mr-2"></i>{{ $jam }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="aj-help">
                            Pilih waktu selesai setelah jam mulai.
                        </div>

                        @error('jamSelesai')
                            <div class="aj-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- KEPERLUAN --}}
                <div class="aj-field">
                    <label class="aj-label">
                        <i class="fas fa-comment-alt mr-1" style="color:#16845a;"></i>
                        Keperluan Pertemuan <span class="required">*</span>
                    </label>

                    <textarea
                        name="keperluan"
                        class="aj-textarea"
                        placeholder="Jelaskan tujuan Anda mengajukan janji temu dengan petugas KUA..."
                        maxlength="2000"
                        required>{{ old('keperluan') }}</textarea>

                    <div class="aj-help">
                        Ceritakan secara singkat keperluan Anda agar petugas dapat mempersiapkan pertemuan.
                    </div>

                    @error('keperluan')
                        <div class="aj-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- TOMBOL AKSI --}}
                <div class="aj-actions">

                    <a href="{{ route('janjiTemu.masyarakat.index') }}"
                       class="aj-btn aj-btn-cancel">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>

                    <button type="submit" class="aj-btn aj-btn-submit">
                        <i class="fas fa-paper-plane"></i>
                        Ajukan Janji Temu
                    </button>

                </div>

            </form>
        </div>
    </div>

</div>

{{-- JAVASCRIPT CUSTOM DROPDOWN --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const dropdownMulai = document.getElementById('dropdownMulai');
    const dropdownSelesai = document.getElementById('dropdownSelesai');

    const inputMulai = document.getElementById('jamMulaiValue');
    const inputSelesai = document.getElementById('jamSelesaiValue');

    function tutupSemuaDropdown() {
        document.querySelectorAll('.aj-dropdown.open').forEach(function(dropdown) {
            dropdown.classList.remove('open');
            dropdown.querySelector('.aj-dropdown-button').setAttribute('aria-expanded', 'false');
        });
    }

    function aturPilihanSelesai() {
        const mulai = inputMulai.value;

        dropdownSelesai.querySelectorAll('.aj-dropdown-option').forEach(function(option) {
            const tidakValid = mulai && option.dataset.value <= mulai;

            option.disabled = Boolean(tidakValid);
            option.classList.toggle('selected', option.dataset.value === inputSelesai.value);
        });

        if (mulai && inputSelesai.value && inputSelesai.value <= mulai) {
            inputSelesai.value = '';
            dropdownSelesai.querySelector('.aj-dropdown-button span').textContent = '-- Pilih Jam Selesai --';
            dropdownSelesai.querySelector('.aj-dropdown-button span').classList.add('placeholder');
        }
    }

    function pilihJam(dropdown, input, option) {
        if (option.disabled) return;

        const nilai = option.dataset.value;

        input.value = nilai;

        const tombol = dropdown.querySelector('.aj-dropdown-button');
        const teks = tombol.querySelector('span');

        teks.textContent = nilai;
        teks.classList.remove('placeholder');

        dropdown.querySelectorAll('.aj-dropdown-option').forEach(function(item) {
            item.classList.toggle('selected', item === option);
        });

        dropdown.classList.remove('open');
        tombol.setAttribute('aria-expanded', 'false');

        if (dropdown === dropdownMulai) {
            aturPilihanSelesai();
        }
    }

    [dropdownMulai, dropdownSelesai].forEach(function(dropdown) {

        const tombol = dropdown.querySelector('.aj-dropdown-button');
        const input = dropdown === dropdownMulai ? inputMulai : inputSelesai;

        tombol.addEventListener('click', function(event) {
            event.stopPropagation();

            const sedangTerbuka = dropdown.classList.contains('open');

            tutupSemuaDropdown();

            if (!sedangTerbuka) {
                dropdown.classList.add('open');
                tombol.setAttribute('aria-expanded', 'true');
            }
        });

        dropdown.querySelectorAll('.aj-dropdown-option').forEach(function(option) {
            option.addEventListener('click', function(event) {
                event.stopPropagation();
                pilihJam(dropdown, input, option);
            });
        });
    });

    document.addEventListener('click', function(event) {
        if (!event.target.closest('.aj-dropdown')) {
            tutupSemuaDropdown();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupSemuaDropdown();
        }
    });

    // Pulihkan pilihan lama ketika validasi gagal
    aturPilihanSelesai();

});
</script>

@endsection
