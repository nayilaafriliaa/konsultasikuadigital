
@extends('layouts.appuser')

@section('title', 'Tambah Jadwal Petugas')

@section('content')

@php
    $pilihanHari = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
    ];

    // Pilihan jam setiap 30 menit.
    $pilihanJam = [];

    for ($menit = 8 * 60; $menit <= 17 * 60; $menit += 30) {
        $pilihanJam[] = sprintf(
            '%02d:%02d',
            intdiv($menit, 60),
            $menit % 60
        );
    }

    $jamMulaiSaatIni = old('jamMulai', '');
    $jamSelesaiSaatIni = old('jamSelesai', '');

    // Pertahankan pilihan lama jika validasi gagal.
    if ($jamMulaiSaatIni && !in_array($jamMulaiSaatIni, $pilihanJam)) {
        $pilihanJam[] = $jamMulaiSaatIni;
        sort($pilihanJam);
    }

    if ($jamSelesaiSaatIni && !in_array($jamSelesaiSaatIni, $pilihanJam)) {
        $pilihanJam[] = $jamSelesaiSaatIni;
        sort($pilihanJam);
    }
@endphp

<section class="content pt-4">
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="page-header mb-4">
            <div>
                <h1 class="judul-halaman">
                    Tambah Jadwal Petugas
                </h1>
                <p class="deskripsi-halaman">
                    Tambahkan jadwal pelayanan untuk petugas KUA.
                </p>
            </div>
        </div>

        {{-- ERROR SESSION --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}

                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        {{-- VALIDASI --}}
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <strong>
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    Periksa kembali data berikut:
                </strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        {{-- CARD FORM --}}
        <div class="card form-card">

            {{-- HEADER CARD --}}
            <div class="card-header">
                <div class="header-icon">
                    <i class="fas fa-calendar-plus"></i>
                </div>

                <div>
                    <h5>Formulir Tambah Jadwal</h5>
                    <p>Lengkapi informasi jadwal pelayanan berikut.</p>
                </div>
            </div>

            <form action="{{ route('user.jadwalPetugas.store') }}"
                  method="POST">

                @csrf

                {{-- FORM BODY --}}
                <div class="card-body">

                    <div class="row">

                        {{-- NAMA PETUGAS --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="userId">
                                    Nama Petugas
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="userId"
                                        id="userId"
                                        class="form-control @error('userId') is-invalid @enderror"
                                        required>

                                    <option value="">
                                        -- Pilih Petugas --
                                    </option>

                                    @foreach($petugas as $user)
                                        <option value="{{ $user->id }}"
                                            {{ old('userId') == $user->id ? 'selected' : '' }}>
                                            {{ $user->nama }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('userId')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- HARI --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="hari">
                                    Hari Pelayanan
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="hari"
                                        id="hari"
                                        class="form-control @error('hari') is-invalid @enderror"
                                        required>

                                    <option value="">
                                        -- Pilih Hari --
                                    </option>

                                    @foreach($pilihanHari as $hari)
                                        <option value="{{ $hari }}"
                                            {{ old('hari') == $hari ? 'selected' : '' }}>
                                            {{ $hari }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('hari')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <small class="form-hint">
                                    <i class="far fa-calendar-check mr-1"></i>
                                    Pelayanan tersedia Senin sampai Jumat.
                                </small>
                            </div>
                        </div>

                        {{-- JAM MULAI --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jamMulai">
                                    Jam Mulai
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="custom-time" data-time-select>

                                    <input type="hidden"
                                           name="jamMulai"
                                           id="jamMulai"
                                           value="{{ $jamMulaiSaatIni }}"
                                           required>

                                    <button type="button"
                                            class="time-trigger @error('jamMulai') is-invalid @enderror"
                                            aria-expanded="false">

                                        <span class="time-value">
                                            {{ $jamMulaiSaatIni ?: '-- Pilih Jam Mulai --' }}
                                        </span>

                                        <i class="fas fa-chevron-down"></i>
                                    </button>

                                    <div class="time-options">
                                        @foreach($pilihanJam as $jam)
                                            <button type="button"
                                                    class="time-option {{ $jamMulaiSaatIni == $jam ? 'selected' : '' }}"
                                                    data-value="{{ $jam }}">
                                                {{ $jam }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                @error('jamMulai')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- JAM SELESAI --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jamSelesai">
                                    Jam Selesai
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="custom-time" data-time-select>

                                    <input type="hidden"
                                           name="jamSelesai"
                                           id="jamSelesai"
                                           value="{{ $jamSelesaiSaatIni }}"
                                           required>

                                    <button type="button"
                                            class="time-trigger @error('jamSelesai') is-invalid @enderror"
                                            aria-expanded="false">

                                        <span class="time-value">
                                            {{ $jamSelesaiSaatIni ?: '-- Pilih Jam Selesai --' }}
                                        </span>

                                        <i class="fas fa-chevron-down"></i>
                                    </button>

                                    <div class="time-options">
                                        @foreach($pilihanJam as $jam)
                                            <button type="button"
                                                    class="time-option {{ $jamSelesaiSaatIni == $jam ? 'selected' : '' }}"
                                                    data-value="{{ $jam }}">
                                                {{ $jam }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                @error('jamSelesai')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- STATUS --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">
                                    Status Jadwal
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="status"
                                        id="status"
                                        class="form-control @error('status') is-invalid @enderror"
                                        required>

                                    <option value="aktif"
                                        {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                                        Aktif
                                    </option>

                                    <option value="nonaktif"
                                        {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
                                        Nonaktif
                                    </option>

                                </select>

                                @error('status')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                    </div>

                    {{-- INFORMASI --}}
                    <div class="info-jadwal">
                        <i class="fas fa-info-circle"></i>

                        <div>
                            <strong>Informasi Jadwal</strong>
                            <p>
                                Pastikan jam mulai lebih awal daripada jam selesai.
                                Sistem akan memeriksa bentrok jadwal petugas
                                secara otomatis.
                            </p>
                        </div>
                    </div>

                </div>

                {{-- FOOTER --}}
                <div class="form-footer">

                    <a href="{{ route('user.jadwalPetugas.index') }}"
                       class="btn btn-kembali">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-simpan">
                        <i class="fas fa-save"></i>
                        Simpan Jadwal
                    </button>

                </div>

            </form>
        </div>

    </div>
</section>

<style>
    :root {
        --kua-green: #08744F;
        --kua-green-dark: #065C3F;
        --kua-green-soft: #EAF5EF;
        --kua-border: #dce5df;
    }

    /* HEADER */
    .judul-halaman {
        color: #263b32;
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .deskripsi-halaman {
        color: #7b8980;
        font-size: 14px;
        margin: 0;
    }

    /* CARD */
    .form-card {
        border: 1px solid #edf1ee;
        border-top: 3px solid var(--kua-green);
        border-radius: 8px;
        overflow: visible;
        box-shadow: 0 3px 12px rgba(0,0,0,.045);
        background: #fff;
    }

    .form-card .card-header {
        display: flex;
        align-items: center;
        padding: 20px 25px;
        background: #fff;
        border-bottom: 1px solid #edf0ee;
    }

    .header-icon {
        width: 43px;
        height: 43px;
        min-width: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--kua-green-soft);
        color: var(--kua-green);
        border-radius: 8px;
        font-size: 18px;
        margin-right: 13px;
    }

    .card-header h5 {
        color: #304238;
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 4px;
    }

    .card-header p {
        color: #7b8980;
        font-size: 13px;
        margin: 0;
    }

    /* FORM */
    .form-card .card-body {
        padding: 27px 25px;
        overflow: visible;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        color: #34483d;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .form-control,
    .time-trigger {
        width: 100%;
        height: 45px;
        border: 1px solid var(--kua-border);
        border-radius: 6px;
        background: #fff;
        color: #34483d;
        font-size: 14px;
        padding: 8px 13px;
        box-shadow: none;
    }

    .form-control:focus,
    .time-trigger:focus {
        border-color: var(--kua-green);
        outline: none;
        box-shadow: 0 0 0 3px rgba(8,116,79,.09);
    }

    .form-hint {
        display: block;
        margin-top: 8px;
        color: #849188;
        font-size: 12px;
    }

    /* CUSTOM DROPDOWN JAM */
    .custom-time {
        position: relative;
        width: 100%;
    }

    .time-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-align: left;
        cursor: pointer;
    }

    .time-trigger i {
        color: #87958b;
        font-size: 12px;
        transition: transform .2s;
    }

    .custom-time.open .time-trigger {
        border-color: var(--kua-green);
        box-shadow: 0 0 0 3px rgba(8,116,79,.08);
    }

    .custom-time.open .time-trigger i {
        transform: rotate(180deg);
    }

    .time-options {
        display: none;
        position: absolute;
        top: calc(100% + 5px);
        left: 0;
        right: 0;
        z-index: 1050;
        max-height: 210px;
        overflow-y: auto;
        background: #fff;
        border: 1px solid #dce5df;
        border-radius: 7px;
        box-shadow: 0 7px 20px rgba(0,0,0,.12);
        padding: 5px;
    }

    .custom-time.open .time-options {
        display: block;
    }

    .time-option {
        display: block;
        width: 100%;
        padding: 9px 12px;
        text-align: left;
        color: #34483d;
        background: #fff;
        border: none;
        border-radius: 4px;
        font-size: 14px;
        cursor: pointer;
    }

    .time-option:hover {
        background: var(--kua-green-soft);
        color: var(--kua-green);
    }

    .time-option.selected {
        background: var(--kua-green);
        color: #fff;
        font-weight: 600;
    }

    .time-options::-webkit-scrollbar {
        width: 6px;
    }

    .time-options::-webkit-scrollbar-thumb {
        background: #cbd8cf;
        border-radius: 10px;
    }

    /* INFORMASI */
    .info-jadwal {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 17px;
        background: var(--kua-green-soft);
        border: 1px solid #dcece1;
        border-left: 4px solid var(--kua-green);
        border-radius: 6px;
        margin-top: 3px;
        color: var(--kua-green);
    }

    .info-jadwal i {
        font-size: 18px;
        padding-top: 2px;
    }

    .info-jadwal strong {
        display: block;
        color: #315a43;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .info-jadwal p {
        color: #61776a;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
    }

    /* FOOTER */
    .form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 18px 25px;
        background: #fff;
        border-top: 1px solid #edf0ee;
        border-radius: 0 0 8px 8px;
    }

    .form-footer .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-width: 165px;
        height: 43px;
        padding: 0 18px;
        margin: 0;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn-kembali {
        color: #52645a;
        background: #f4f6f5;
        border: 1px solid #dce5df;
    }

    .btn-kembali:hover {
        color: var(--kua-green);
        background: #eaf2ed;
    }

    .btn-simpan {
        color: #fff;
        background: var(--kua-green);
        border: 1px solid var(--kua-green);
    }

    .btn-simpan:hover {
        color: #fff;
        background: var(--kua-green-dark);
        border-color: var(--kua-green-dark);
    }

    @media(max-width: 767px) {
        .judul-halaman {
            font-size: 22px;
        }

        .form-card .card-header {
            padding: 17px;
        }

        .form-card .card-body {
            padding: 20px 17px;
        }

        .form-footer {
            padding: 15px 17px;
        }

        .form-footer .btn {
            min-width: 0;
            flex: 1;
            padding: 0 10px;
            font-size: 12px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const dropdowns = document.querySelectorAll('[data-time-select]');

    dropdowns.forEach(function (dropdown) {

        const trigger = dropdown.querySelector('.time-trigger');
        const hiddenInput = dropdown.querySelector('input[type="hidden"]');
        const valueText = dropdown.querySelector('.time-value');
        const options = dropdown.querySelectorAll('.time-option');

        trigger.addEventListener('click', function () {

            const sedangTerbuka = dropdown.classList.contains('open');

            dropdowns.forEach(function (item) {
                item.classList.remove('open');

                item.querySelector('.time-trigger')
                    .setAttribute('aria-expanded', 'false');
            });

            if (!sedangTerbuka) {
                dropdown.classList.add('open');

                trigger.setAttribute('aria-expanded', 'true');
            }
        });

        options.forEach(function (option) {

            option.addEventListener('click', function () {

                const nilai = this.dataset.value;

                hiddenInput.value = nilai;
                valueText.textContent = nilai;

                options.forEach(function (item) {
                    item.classList.remove('selected');
                });

                this.classList.add('selected');

                dropdown.classList.remove('open');

                trigger.setAttribute('aria-expanded', 'false');
            });

        });

    });

    // Tutup dropdown saat klik di luar.
    document.addEventListener('click', function (event) {

        dropdowns.forEach(function (dropdown) {

            if (!dropdown.contains(event.target)) {

                dropdown.classList.remove('open');

                dropdown.querySelector('.time-trigger')
                    .setAttribute('aria-expanded', 'false');
            }

        });

    });

    // Tutup dropdown dengan tombol Escape.
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            dropdowns.forEach(function (dropdown) {

                dropdown.classList.remove('open');

                dropdown.querySelector('.time-trigger')
                    .setAttribute('aria-expanded', 'false');
            });

        }

    });

});
</script>

@endsection
