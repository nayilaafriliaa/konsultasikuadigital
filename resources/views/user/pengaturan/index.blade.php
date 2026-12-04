
@extends('layouts.appuser')

@section('title', 'Pengaturan Aplikasi')

@section('content')
<section class="content-header pengaturan-header">
    <div class="container-fluid">
        <h1>Pengaturan Aplikasi</h1>
        <p>Kelola konfigurasi dan informasi sistem KUA Konsultasi.</p>
    </div>
</section>

<section class="content pb-4">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        {{-- RINGKASAN --}}
        <div class="pengaturan-summary">
            <div class="summary-icon">
                <i class="fas fa-cog"></i>
            </div>
            <div>
                <h5>Konfigurasi Sistem</h5>
                <p>
                    Seluruh pengaturan utama aplikasi dapat dikelola
                    melalui halaman ini.
                </p>
                <span class="summary-progress">
                    {{ $jumlahTerisi }} dari {{ $jumlahPengaturan }} pengaturan telah memiliki nilai
                </span>
                <div class="progress mt-2">
                    <div class="progress-bar"
                         style="width: {{ $jumlahPengaturan > 0 ? ($jumlahTerisi / $jumlahPengaturan * 100) : 0 }}%">
                    </div>
                </div>
            </div>
        </div>

        {{-- KATEGORI --}}
        <div class="pengaturan-section-heading">
            <h5>Kategori Pengaturan</h5>
            <p>Pilih kategori untuk mengelola konfigurasi aplikasi.</p>
        </div>

        <div class="row">
            @foreach($daftar as $key => $kategori)
                @php
                    $total = count($kategori['pengaturan']);
                    $terisi = collect(array_keys($kategori['pengaturan']))
                        ->filter(fn($nama) =>
                            $dataPengaturan->has($nama) &&
                            filled($dataPengaturan[$nama]->nilai)
                        )->count();

                    $persen = $total > 0 ? ($terisi / $total) * 100 : 0;
                @endphp

                <div class="col-xl-4 col-md-6 mb-4">
                    <a href="{{ route('user.pengaturan.edit', $key) }}"
                       class="pengaturan-category">

                        <div class="category-top">
                            <div class="category-icon">
                                <i class="{{ $kategori['ikon'] }}"></i>
                            </div>
                            <span class="category-arrow">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>

                        <h5>{{ $kategori['judul'] }}</h5>

                        <p class="category-description">
                            {{ $kategori['deskripsi'] }}
                        </p>

                        <div class="category-meta">
                            <span>{{ $terisi }} dari {{ $total }} terisi</span>
                            <span>{{ round($persen) }}%</span>
                        </div>

                        <div class="progress category-progress">
                            <div class="progress-bar"
                                 style="width: {{ $persen }}%">
                            </div>
                        </div>

                        <div class="category-footer">
                            <span>
                                <i class="fas fa-sliders-h mr-1"></i>
                                {{ $total }} konfigurasi
                            </span>
                            <span class="category-manage">
                                Kelola Pengaturan
                            </span>
                        </div>

                    </a>
                </div>
            @endforeach
        </div>

        <div class="pengaturan-note">
            <i class="fas fa-info-circle"></i>
            <div>
                <strong>Informasi</strong>
                <p>
                    Perubahan konfigurasi akan disimpan setelah kamu menekan
                    tombol simpan pada masing-masing kategori. Beberapa pengaturan
                    akan memengaruhi informasi yang ditampilkan pada halaman
                    aplikasi.
                </p>
            </div>
        </div>

    </div>
</section>
@endsection

@push('styles')
<style>
    .pengaturan-header {
        padding: 20px 0 15px;
    }

    .pengaturan-header h1 {
        font-size: 25px;
        font-weight: 700;
        color: #2d4035;
        margin-bottom: 5px;
    }

    .pengaturan-header p {
        color: #87948c;
        font-size: 13px;
        margin: 0;
    }

    .pengaturan-summary {
        display: flex;
        align-items: center;
        gap: 18px;
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 12px;
        padding: 23px;
        margin-bottom: 28px;
        box-shadow: 0 3px 15px rgba(30,60,45,.035);
    }

    .summary-icon {
        width: 60px;
        height: 60px;
        min-width: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #eaf5ed;
        color: #128151;
        font-size: 24px;
    }

    .pengaturan-summary h5 {
        color: #304638;
        font-weight: 700;
        margin-bottom: 5px;
        font-size: 16px;
    }

    .pengaturan-summary p {
        color: #829087;
        font-size: 12px;
        margin-bottom: 9px;
    }

    .summary-progress {
        color: #168050;
        font-size: 11px;
        font-weight: 600;
    }

    .pengaturan-summary .progress {
        height: 5px;
        max-width: 320px;
        background: #edf2ee;
        border-radius: 10px;
    }

    .pengaturan-summary .progress-bar {
        background: #198454;
        border-radius: 10px;
    }

    .pengaturan-section-heading {
        margin-bottom: 17px;
    }

    .pengaturan-section-heading h5 {
        color: #33483a;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .pengaturan-section-heading p {
        color: #87938b;
        font-size: 12px;
        margin: 0;
    }

    .pengaturan-category {
        display: block;
        height: 100%;
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 11px;
        padding: 21px;
        color: inherit !important;
        transition: all .2s ease;
        box-shadow: 0 3px 12px rgba(30,60,45,.025);
    }

    .pengaturan-category:hover {
        border-color: #a6d0b4;
        box-shadow: 0 7px 20px rgba(30,60,45,.07);
        transform: translateY(-2px);
        text-decoration: none;
    }

    .category-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 17px;
    }

    .category-icon {
        width: 47px;
        height: 47px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #edf6ef;
        color: #16804e;
        font-size: 19px;
    }

    .category-arrow {
        color: #b2beb5;
        font-size: 12px;
        transition: .2s;
    }

    .pengaturan-category:hover .category-arrow {
        color: #16804e;
        transform: translateX(3px);
    }

    .pengaturan-category h5 {
        color: #33483a;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .category-description {
        color: #87938b;
        font-size: 12px;
        line-height: 1.7;
        min-height: 40px;
        margin-bottom: 18px;
    }

    .category-meta {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        color: #7e8c83;
        margin-bottom: 7px;
    }

    .category-meta span:last-child {
        color: #17804f;
        font-weight: 600;
    }

    .category-progress {
        height: 5px;
        border-radius: 10px;
        background: #edf2ee;
        margin-bottom: 17px;
    }

    .category-progress .progress-bar {
        background: #24915c;
        border-radius: 10px;
    }

    .category-footer {
        border-top: 1px solid #f0f3f1;
        padding-top: 13px;
        display: flex;
        justify-content: space-between;
        gap: 8px;
        font-size: 10px;
        color: #8b978f;
    }

    .category-manage {
        color: #14804e;
        font-weight: 600;
    }

    .pengaturan-note {
        display: flex;
        gap: 12px;
        padding: 16px 18px;
        background: #f2f8f4;
        border: 1px solid #e4eee6;
        border-radius: 9px;
        color: #16804e;
        font-size: 13px;
        margin-top: 5px;
    }

    .pengaturan-note > i {
        margin-top: 2px;
    }

    .pengaturan-note strong {
        display: block;
        color: #355b43;
        margin-bottom: 4px;
    }

    .pengaturan-note p {
        color: #75877a;
        font-size: 11px;
        margin: 0;
        line-height: 1.7;
    }

    @media(max-width:576px) {
        .pengaturan-summary {
            align-items: flex-start;
            padding: 17px;
        }

        .summary-icon {
            width: 45px;
            height: 45px;
            min-width: 45px;
            font-size: 19px;
        }
    }
</style>
@endpush
