
@extends('layouts.appmasyarakat')

@section('content')

<style>
    /* ==========================================
       DETAIL INFORMASI MASYARAKAT
       ADMINLTE 3 - KUA KONSULTASI
    ========================================== */

    .detail-informasi-page {
        color: #343a40;
        font-size: 14px;
    }

    /* HEADER */
    .detail-informasi-heading {
        display: flex;
        align-items: center;
        margin-bottom: 18px;
    }

    .detail-informasi-heading .heading-icon {
        width: 42px;
        height: 42px;
        background: #eaf5ef;
        color: #16845d;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        margin-right: 12px;
        font-size: 18px;
        flex-shrink: 0;
    }

    .detail-informasi-heading h4 {
        font-size: 18px;
        font-weight: 600;
        color: #343a40;
        margin: 0 0 4px;
    }

    .detail-informasi-heading p {
        font-size: 12px;
        color: #6c757d;
        margin: 0;
    }

    /* CARD */
    .detail-informasi-page .card {
        border: 1px solid #e5e9ec;
        border-radius: 6px;
        box-shadow: 0 1px 2px rgba(0,0,0,.04);
        margin-bottom: 0;
    }

    .detail-informasi-page .card-success.card-outline {
        border-top: 3px solid #16845d;
    }

    .detail-informasi-page .card-header {
        background: #fff;
        border-bottom: 1px solid #e9ecef;
        padding: 14px 18px;
    }

    .detail-informasi-page .card-header .card-title {
        color: #343a40;
        font-size: 14px;
        font-weight: 600;
        margin: 0;
    }

    .detail-informasi-page .card-header .card-title i {
        color: #16845d;
    }

    /* BACK BUTTON */
    .btn-kembali-informasi {
        color: #16845d;
        background: #fff;
        border: 1px solid #16845d;
        border-radius: 4px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 500;
        transition: .2s;
    }

    .btn-kembali-informasi:hover {
        background: #16845d;
        color: #fff;
    }

    /* ARTICLE HEADER */
    .detail-artikel-header {
        padding: 22px 24px 18px;
        border-bottom: 1px solid #edf0f2;
    }

    .detail-artikel-kategori {
        display: inline-block;
        color: #16845d;
        background: #eaf5ef;
        font-size: 11px;
        font-weight: 600;
        border-radius: 4px;
        padding: 5px 10px;
        margin-bottom: 12px;
    }

    .detail-artikel-judul {
        color: #343a40;
        font-size: 22px;
        font-weight: 700;
        line-height: 1.5;
        margin-bottom: 15px;
        word-break: break-word;
    }

    .detail-artikel-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 17px;
    }

    .detail-artikel-meta span {
        color: #7b858d;
        font-size: 12px;
    }

    .detail-artikel-meta i {
        color: #16845d;
        margin-right: 5px;
    }

    /* ARTICLE BODY */
    .detail-artikel-body {
        padding: 24px;
    }

    /* MAIN IMAGE */
    .detail-artikel-gambar {
        width: 100%;
        max-height: 430px;
        object-fit: contain;
        object-position: center;
        display: block;
        margin: 0 auto 24px;
        border-radius: 6px;
        background: #f8f9fa;
        border: 1px solid #edf0f2;
    }

    /* SUMMARY */
    .detail-artikel-ringkasan {
        background: #f6faf8;
        border: 1px solid #e5f0e9;
        border-left: 4px solid #16845d;
        border-radius: 4px;
        padding: 16px 18px;
        margin-bottom: 24px;
        color: #59675f;
        font-size: 13px;
        line-height: 1.8;
    }

    .detail-artikel-ringkasan .ringkasan-label {
        font-weight: 600;
        color: #16845d;
        margin-bottom: 7px;
        display: block;
    }

    /* ARTICLE CONTENT */
    .detail-artikel-isi {
        color: #495057;
        font-size: 14px;
        line-height: 1.9;
        word-break: break-word;
        overflow-wrap: anywhere;
    }

    .detail-artikel-isi p {
        margin-bottom: 15px;
    }

    .detail-artikel-isi h1,
    .detail-artikel-isi h2,
    .detail-artikel-isi h3,
    .detail-artikel-isi h4,
    .detail-artikel-isi h5 {
        color: #343a40;
        font-weight: 600;
        margin-top: 22px;
        margin-bottom: 12px;
    }

    .detail-artikel-isi h1 {
        font-size: 22px;
    }

    .detail-artikel-isi h2 {
        font-size: 20px;
    }

    .detail-artikel-isi h3 {
        font-size: 18px;
    }

    .detail-artikel-isi ul,
    .detail-artikel-isi ol {
        padding-left: 25px;
        margin-bottom: 18px;
    }

    .detail-artikel-isi li {
        margin-bottom: 6px;
    }

    .detail-artikel-isi img {
        max-width: 100%;
        height: auto;
        border-radius: 5px;
    }

    .detail-artikel-isi blockquote {
        border-left: 3px solid #16845d;
        padding: 10px 15px;
        background: #f8f9fa;
        color: #6c757d;
        margin: 18px 0;
    }

    .detail-artikel-isi table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 18px;
    }

    .detail-artikel-isi table th,
    .detail-artikel-isi table td {
        border: 1px solid #e5e9ec;
        padding: 9px 12px;
    }

    .detail-artikel-isi table th {
        background: #f8f9fa;
    }

    .detail-artikel-isi a {
        color: #16845d;
    }

    .detail-artikel-isi hr {
        border-top: 1px solid #e9ecef;
        margin: 22px 0;
    }

    /* FOOTER */
    .detail-informasi-page .card-footer {
        background: #fff;
        border-top: 1px solid #e9ecef;
        padding: 14px 18px;
    }

    .detail-artikel-footer-note {
        color: #98a1a8;
        font-size: 11px;
    }

    /* RESPONSIVE */
    @media (max-width: 767.98px) {
        .detail-informasi-heading h4 {
            font-size: 16px;
        }

        .detail-informasi-heading .heading-icon {
            width: 38px;
            height: 38px;
            font-size: 16px;
        }

        .detail-artikel-header {
            padding: 18px;
        }

        .detail-artikel-judul {
            font-size: 19px;
        }

        .detail-artikel-body {
            padding: 18px;
        }

        .detail-artikel-meta {
            gap: 10px;
        }

        .detail-artikel-gambar {
            max-height: 300px;
        }
    }
</style>


<div class="detail-informasi-page">

    {{-- HEADER HALAMAN --}}
    <div class="detail-informasi-heading">

        <div class="heading-icon">
            <i class="fas fa-newspaper"></i>
        </div>

        <div>
            <h4>Detail Informasi</h4>
            <p>Informasi lengkap KUA Karang Baru</p>
        </div>

    </div>


    {{-- CARD DETAIL --}}
    <div class="card card-success card-outline">

        {{-- CARD HEADER --}}
        <div class="card-header">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <h3 class="card-title">
                    <i class="fas fa-file-alt mr-2"></i>
                    Detail Informasi
                </h3>

                <a href="{{ route('informasi.masyarakat.index') }}"
                   class="btn btn-kembali-informasi mt-1">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Kembali
                </a>

            </div>

        </div>


        {{-- JUDUL ARTIKEL --}}
        <div class="detail-artikel-header">

            {{-- KATEGORI --}}
            <div>
                <span class="detail-artikel-kategori">
                    <i class="fas fa-tag mr-1"></i>
                    {{ $item->kategori ?? 'Informasi Umum' }}
                </span>
            </div>

            {{-- JUDUL --}}
            <h2 class="detail-artikel-judul">
                {{ $item->judul }}
            </h2>

            {{-- META INFORMASI --}}
            <div class="detail-artikel-meta">

                <span>
                    <i class="far fa-calendar-alt"></i>

                    @if($item->diterbitkanAt)
                        {{ \Carbon\Carbon::parse($item->diterbitkanAt)->translatedFormat('d F Y') }}
                    @else
                        {{ $item->created_at?->translatedFormat('d F Y') ?? '-' }}
                    @endif
                </span>

                <span>
                    <i class="far fa-eye"></i>
                    {{ number_format($item->jumlahDilihat ?? 0, 0, ',', '.') }} kali dilihat
                </span>

            </div>

        </div>


        {{-- ISI ARTIKEL --}}
        <div class="card-body">

            <div class="detail-artikel-body">

                {{-- GAMBAR UTAMA --}}
                @if(!empty($item->gambar))

                    <img
                        src="{{ asset('storage/' . $item->gambar) }}"
                        alt="{{ $item->judul }}"
                        class="detail-artikel-gambar"
                    >

                @endif


                {{-- RINGKASAN --}}
                @if(!empty($item->ringkasan))

                    <div class="detail-artikel-ringkasan">

                        <span class="ringkasan-label">
                            <i class="fas fa-info-circle mr-1"></i>
                            Ringkasan Informasi
                        </span>

                        {{ $item->ringkasan }}

                    </div>

                @endif


                {{-- ISI INFORMASI --}}
                <div class="detail-artikel-isi">

                    {!! $item->isi !!}

                </div>

            </div>

        </div>


        {{-- FOOTER --}}
        <div class="card-footer">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <small class="detail-artikel-footer-note mb-2 mb-md-0">
                    <i class="fas fa-info-circle mr-1"></i>
                    Informasi resmi KUA Karang Baru
                </small>

                <a href="{{ route('informasi.masyarakat.index') }}"
                   class="btn btn-kembali-informasi">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Kembali ke Daftar Informasi
                </a>

            </div>

        </div>

    </div>
    {{-- END CARD --}}

</div>

@endsection
