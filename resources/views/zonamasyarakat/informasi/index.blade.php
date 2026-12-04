
@extends('layouts.appmasyarakat')

@section('content')

<style>
    /* ==========================================
       INFORMASI MASYARAKAT - ADMINLTE 3
       KUA KONSULTASI KARANG BARU
    ========================================== */

    .informasi-page {
        color: #343a40;
        font-size: 14px;
    }

    /* TITLE */
    .informasi-heading {
        display: flex;
        align-items: center;
        margin-bottom: 18px;
    }

    .informasi-heading-icon {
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

    .informasi-heading-text h4 {
        font-size: 18px;
        font-weight: 600;
        color: #343a40;
        margin: 0 0 4px;
    }

    .informasi-heading-text p {
        font-size: 12px;
        color: #6c757d;
        margin: 0;
    }

    /* CARD ADMINLTE */
    .informasi-page .card {
        border: 1px solid #e5e9ec;
        border-radius: 6px;
        box-shadow: 0 1px 2px rgba(0,0,0,.04);
        margin-bottom: 0;
    }

    .informasi-page .card-success.card-outline {
        border-top: 3px solid #16845d;
    }

    .informasi-page .card-header {
        background: #fff;
        padding: 14px 18px;
        border-bottom: 1px solid #e9ecef;
    }

    .informasi-page .card-title {
        font-size: 14px;
        font-weight: 600;
        color: #343a40;
        margin: 0;
    }

    .informasi-page .card-title i {
        color: #16845d;
    }

    .informasi-page .card-body {
        padding: 0;
    }

    /* TOTAL DATA */
    .informasi-total {
        color: #16845d;
        background: #eaf5ef;
        font-size: 11px;
        font-weight: 600;
        border-radius: 20px;
        padding: 5px 10px;
    }

    /* TABLE */
    .informasi-page .table-responsive {
        width: 100%;
    }

    .informasi-page .table {
        margin-bottom: 0;
        min-width: 850px;
    }

    .informasi-page .table thead th {
        background: #f8f9fa;
        color: #6c757d;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .3px;
        border-top: none;
        border-bottom: 1px solid #e5e9ec;
        padding: 13px 12px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .informasi-page .table tbody td {
        padding: 12px;
        border-top: 1px solid #edf0f2;
        vertical-align: middle;
        font-size: 13px;
    }

    .informasi-page .table tbody tr:hover {
        background: #fbfdfc;
    }

    /* IMAGE */
    .informasi-thumbnail {
        width: 78px;
        height: 58px;
        object-fit: cover;
        border-radius: 5px;
        border: 1px solid #e5e9ec;
        background: #f8f9fa;
    }

    .informasi-no-image {
        width: 78px;
        height: 58px;
        border: 1px solid #e5e9ec;
        border-radius: 5px;
        background: #f4f6f7;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #adb5bd;
        font-size: 20px;
        margin: auto;
    }

    /* CONTENT */
    .informasi-judul {
        color: #343a40;
        font-weight: 600;
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 4px;
        min-width: 190px;
    }

    .informasi-ringkasan {
        color: #86909a;
        font-size: 12px;
        line-height: 1.5;
        max-width: 350px;
    }

    /* CATEGORY */
    .informasi-kategori {
        display: inline-block;
        background: #eaf5ef;
        color: #16845d;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 500;
        padding: 5px 9px;
        white-space: nowrap;
    }

    /* DATE */
    .informasi-tanggal {
        color: #6c757d;
        font-size: 12px;
        white-space: nowrap;
    }

    /* VIEWS */
    .informasi-view {
        color: #6c757d;
        font-size: 12px;
        white-space: nowrap;
    }

    /* DETAIL BUTTON */
    .btn-informasi-detail {
        background: #16845d;
        border: 1px solid #16845d;
        color: #fff;
        font-size: 12px;
        font-weight: 500;
        border-radius: 4px;
        padding: 6px 11px;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-informasi-detail:hover {
        background: #106c4c;
        border-color: #106c4c;
        color: #fff;
    }

    /* EMPTY STATE */
    .informasi-empty {
        text-align: center;
        padding: 50px 20px;
    }

    .informasi-empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #f3f7f5;
        border-radius: 50%;
        color: #a9bdb2;
        font-size: 26px;
        margin: 0 auto 15px;
    }

    .informasi-empty h6 {
        font-size: 14px;
        font-weight: 600;
        color: #495057;
        margin-bottom: 6px;
    }

    .informasi-empty p {
        font-size: 12px;
        color: #868e96;
        margin: 0;
    }

    /* FOOTER */
    .informasi-page .card-footer {
        background: #fff;
        border-top: 1px solid #e9ecef;
        padding: 12px 16px;
    }

    .informasi-page .pagination {
        margin-bottom: 0;
    }

    .informasi-page .pagination .page-link {
        color: #16845d;
        font-size: 12px;
    }

    .informasi-page .pagination .page-item.active .page-link {
        background: #16845d;
        border-color: #16845d;
        color: #fff;
    }

    /* RESPONSIVE */
    @media (max-width: 767.98px) {
        .informasi-heading-text h4 {
            font-size: 16px;
        }

        .informasi-heading-icon {
            width: 38px;
            height: 38px;
            font-size: 16px;
        }

        .informasi-page .card-header {
            padding: 13px 14px;
        }

        .informasi-empty {
            padding: 35px 15px;
        }
    }
</style>


<div class="informasi-page">

    {{-- JUDUL INFORMASI + ICON --}}
    <div class="informasi-heading">

        <div class="informasi-heading-icon">
            <i class="fas fa-newspaper"></i>
        </div>

        <div class="informasi-heading-text">
            <h4>Informasi KUA</h4>
            <p>Informasi dan pengumuman terbaru KUA Karang Baru</p>
        </div>

    </div>


    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif


    {{-- CARD DAFTAR INFORMASI --}}
    <div class="card card-success card-outline">

        {{-- CARD HEADER --}}
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <h3 class="card-title">
                    <i class="fas fa-list mr-2"></i>
                    Daftar Informasi
                </h3>

                <span class="informasi-total mt-1">
                    {{ $informasi->total() }} Informasi
                </span>

            </div>
        </div>


        {{-- CARD BODY --}}
        <div class="card-body">

            @if($informasi->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover">

                        {{-- HEADER TABEL --}}
                        <thead>
                            <tr>
                                <th width="55" class="text-center">No.</th>
                                <th width="110" class="text-center">Gambar</th>
                                <th>Informasi</th>
                                <th width="130">Kategori</th>
                                <th width="145">Tanggal</th>
                                <th width="100" class="text-center">Dilihat</th>
                                <th width="100" class="text-center">Aksi</th>
                            </tr>
                        </thead>


                        {{-- ISI TABEL --}}
                        <tbody>

                            @foreach($informasi as $index => $item)

                                <tr>

                                    {{-- NOMOR --}}
                                    <td class="text-center">
                                        {{ $informasi->firstItem() + $index }}
                                    </td>


                                    {{-- GAMBAR --}}
                                    <td class="text-center">

                                        @if(!empty($item->gambar))

                                            <img
                                                src="{{ asset('storage/' . $item->gambar) }}"
                                                alt="{{ $item->judul }}"
                                                class="informasi-thumbnail"
                                                loading="lazy"
                                            >

                                        @else

                                            <div class="informasi-no-image">
                                                <i class="far fa-image"></i>
                                            </div>

                                        @endif

                                    </td>


                                    {{-- JUDUL DAN RINGKASAN --}}
                                    <td>

                                        <div class="informasi-judul">
                                            {{ $item->judul }}
                                        </div>

                                        @if(!empty($item->ringkasan))
                                            <div class="informasi-ringkasan">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($item->ringkasan), 100) }}
                                            </div>
                                        @endif

                                    </td>


                                    {{-- KATEGORI --}}
                                    <td>
                                        <span class="informasi-kategori">
                                            {{ $item->kategori ?? 'Umum' }}
                                        </span>
                                    </td>


                                    {{-- TANGGAL --}}
                                    <td>
                                        <div class="informasi-tanggal">
                                            <i class="far fa-calendar-alt mr-1"></i>

                                            @if($item->diterbitkanAt)
                                                {{ \Carbon\Carbon::parse($item->diterbitkanAt)->translatedFormat('d M Y') }}
                                            @else
                                                {{ $item->created_at?->translatedFormat('d M Y') ?? '-' }}
                                            @endif
                                        </div>
                                    </td>


                                    {{-- JUMLAH DILIHAT --}}
                                    <td class="text-center">
                                        <span class="informasi-view">
                                            <i class="far fa-eye mr-1"></i>
                                            {{ number_format($item->jumlahDilihat ?? 0, 0, ',', '.') }}
                                        </span>
                                    </td>


                                    {{-- DETAIL --}}
                                    <td class="text-center">
                                       <a href="{{ route('informasi.masyarakat.detail', $item->slug) }}"
   class="btn btn-sm btn-success">
    <i class="fas fa-eye mr-1"></i>
    Detail
</a>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                {{-- JIKA DATA KOSONG --}}
                <div class="informasi-empty">

                    <div class="informasi-empty-icon">
                        <i class="far fa-newspaper"></i>
                    </div>

                    <h6>Belum Ada Informasi</h6>

                    <p>
                        Informasi atau pengumuman dari KUA Karang Baru
                        akan ditampilkan di halaman ini.
                    </p>

                </div>

            @endif

        </div>


        {{-- PAGINATION --}}
        @if($informasi->count() > 0)

            <div class="card-footer">

                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <small class="text-muted mb-2 mb-md-0">
                        Menampilkan
                        {{ $informasi->firstItem() ?? 0 }}
                        –
                        {{ $informasi->lastItem() ?? 0 }}
                        dari {{ $informasi->total() }} data
                    </small>

                    <div>
                        {{ $informasi->links() }}
                    </div>

                </div>

            </div>

        @endif

    </div>
    {{-- END CARD --}}

</div>

@endsection
