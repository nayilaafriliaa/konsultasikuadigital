@extends('layouts.appuser')

@section('title', 'Data Testimoni')

@section('content')

<div class="content-header testimoni-page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-7">
                <div class="testimoni-heading">
                    <div class="testimoni-heading-icon">
                        <i class="fas fa-comments"></i>
                    </div>

                    <div>
                        <h1>Data Testimoni</h1>
                        <p>Kelola dan moderasi testimoni yang disampaikan masyarakat.</p>
                    </div>
                </div>
            </div>

            <div class="col-sm-5 text-sm-right mt-3 mt-sm-0">
                <span class="testimoni-total-info">
                    <i class="fas fa-comment-dots mr-1"></i>
                    {{ $testimonis->total() }} Testimoni
                </span>
            </div>
        </div>
    </div>
</div>

<section class="content testimoni-page-content">
    <div class="container-fluid">

        {{-- ALERT --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show testimoni-alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show testimoni-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
        @endif

        {{-- CARD DATA TESTIMONI --}}
        <div class="card testimoni-data-card">

            {{-- CARD HEADER --}}
            <div class="card-header">
                <div class="testimoni-card-title">
                    <div class="testimoni-card-icon">
                        <i class="fas fa-list-ul"></i>
                    </div>

                    <div>
                        <h3 class="card-title">Daftar Testimoni</h3>
                        <span>Data penilaian dan pengalaman masyarakat terhadap layanan KUA.</span>
                    </div>
                </div>
            </div>



            {{-- FILTER --}}
            <div class="testimoni-filter-area">
                <form action="{{ route('user.testimoni.index') }}" method="GET">

                    <div class="row align-items-center">

                        {{-- PENCARIAN --}}
                        <div class="col-lg-5 col-md-12 mb-2 mb-lg-0">
                            <div class="testimoni-search-box">
                                <i class="fas fa-search"></i>

                                <input
                                    type="text"
                                    name="cari"
                                    value="{{ request('cari') }}"
                                    placeholder="Cari nama masyarakat atau isi testimoni..."
                                    autocomplete="off">
                            </div>
                        </div>

                        {{-- FILTER STATUS --}}
                        <div class="col-lg-3 col-md-5 mb-2 mb-md-0">
                            <select name="status" class="testimoni-select">

                                <option value="" {{ request('status') == '' ? 'selected' : '' }}>
                                    Semua Status
                                </option>

                                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                                    Menunggu
                                </option>

                                <option value="diterbitkan" {{ request('status') == 'diterbitkan' ? 'selected' : '' }}>
                                    Diterbitkan
                                </option>

                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                                    Ditolak
                                </option>

                            </select>
                        </div>

                        {{-- FILTER RATING --}}
                        <div class="col-lg-2 col-md-4 mb-2 mb-md-0">
                            <select name="rating" class="testimoni-select">

                                <option value="" {{ request('rating') == '' ? 'selected' : '' }}>
                                    Semua Rating
                                </option>

                                @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}"
                                    {{ request('rating') == (string) $i ? 'selected' : '' }}>
                                    {{ $i }} Bintang
                                </option>
                                @endfor

                            </select>
                        </div>

                        {{-- TOMBOL --}}
                        <div class="col-lg-2 col-md-3 text-md-right">

                            <button type="submit" class="btn btn-success btn-search-testimoni">
                                <i class="fas fa-search mr-1"></i>
                                Cari
                            </button>

                            @if(request()->hasAny(['cari', 'status', 'rating']))
                            <a href="{{ route('user.testimoni.index') }}"
                                class="btn btn-light btn-reset-testimoni"
                                title="Reset Filter">
                                <i class="fas fa-sync-alt"></i>
                            </a>
                            @endif

                        </div>

                    </div>
                </form>
            </div>



            {{-- TABLE --}}
            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table table-hover testimoni-table mb-0">

                        <thead>
                            <tr>
                                <th width="75" class="text-center">No.</th>
                                <th width="210">Profil Masyarakat</th>
                                <th>Isi Testimoni</th>
                                <th width="130">Rating</th>
                                <th width="130">Status</th>
                                <th width="145">Tanggal</th>
                                <th width="155" class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($testimonis as $testimoni)

                            <tr>

                                {{-- NOMOR --}}
                                <td class="text-center">
                                    <span class="testimoni-number">
                                        {{ $testimonis->firstItem() + $loop->index }}
                                    </span>
                                </td>

                                {{-- PROFIL MASYARAKAT --}}
                                <td>
                                    <div class="testimoni-profile-cell">

                                        <div class="testimoni-avatar">
                                            <i class="fas fa-user"></i>
                                        </div>

                                        <div class="testimoni-profile-info">
                                            <span class="testimoni-profile-name">
                                                {{ $testimoni->masyarakat->nama ?? 'Masyarakat' }}
                                            </span>

                                            <span class="testimoni-profile-label">
                                                <i class="fas fa-user-circle"></i>
                                                Pengguna Masyarakat
                                            </span>
                                        </div>

                                    </div>
                                </td>

                                {{-- ISI TESTIMONI --}}
                                <td>
                                    <div class="testimoni-content">
                                        {{ \Illuminate\Support\Str::limit($testimoni->isi, 100) }}
                                    </div>
                                </td>

                                {{-- RATING --}}
                                <td>
                                    <div class="testimoni-rating">
                                        <div class="rating-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="{{ $i <= $testimoni->rating ? 'fas' : 'far' }} fa-star"></i>
                                                @endfor
                                        </div>

                                        <small>{{ $testimoni->rating }} dari 5</small>
                                    </div>
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if($testimoni->status === 'menunggu')
                                    <span class="testimoni-status status-waiting">
                                        <i class="fas fa-clock"></i>
                                        Menunggu
                                    </span>
                                    @elseif($testimoni->status === 'diterbitkan')
                                    <span class="testimoni-status status-published">
                                        <i class="fas fa-check-circle"></i>
                                        Diterbitkan
                                    </span>
                                    @else
                                    <span class="testimoni-status status-rejected">
                                        <i class="fas fa-times-circle"></i>
                                        Ditolak
                                    </span>
                                    @endif
                                </td>

                                {{-- TANGGAL --}}
                                <td>
                                    <div class="testimoni-date">
                                        <span>
                                            {{ $testimoni->created_at ? $testimoni->created_at->format('d M Y') : '-' }}
                                        </span>

                                        <small>
                                            {{ $testimoni->created_at ? $testimoni->created_at->format('H:i') . ' WIB' : '' }}
                                        </small>
                                    </div>
                                </td>

                                {{-- AKSI --}}
                                <td>
                                    <div class="testimoni-action-group">

                                        {{-- DETAIL --}}
                                        <a href="{{ route('user.testimoni.show', $testimoni->id) }}"
                                            class="btn-testimoni-action action-detail"
                                            title="Detail Testimoni">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        {{-- TERBITKAN --}}
                                        @if($testimoni->status !== 'diterbitkan')
                                        <form action="{{ route('user.testimoni.terbitkan', $testimoni->id) }}"
                                            method="POST"
                                            class="form-testimoni-action"
                                            onsubmit="return confirm('Terbitkan testimoni ini?')">
                                            @csrf

                                            <button type="submit"
                                                class="btn-testimoni-action action-publish"
                                                title="Terbitkan Testimoni">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        @endif

                                        {{-- TOLAK --}}
                                        @if($testimoni->status !== 'ditolak')
                                        <form action="{{ route('user.testimoni.tolak', $testimoni->id) }}"
                                            method="POST"
                                            class="form-testimoni-action"
                                            onsubmit="return confirm('Tolak testimoni ini?')">
                                            @csrf

                                            <button type="submit"
                                                class="btn-testimoni-action action-reject"
                                                title="Tolak Testimoni">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                        @endif

                                        {{-- HAPUS --}}
                                        <form action="{{ route('user.testimoni.destroy', $testimoni->id) }}"
                                            method="POST"
                                            class="form-testimoni-action"
                                            onsubmit="return confirm('Yakin ingin menghapus testimoni ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn-testimoni-action action-delete"
                                                title="Hapus Testimoni">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="7">
                                    <div class="testimoni-empty-state">

                                        <div class="empty-icon">
                                            <i class="fas fa-comments"></i>
                                        </div>

                                        <h5>Data Testimoni Belum Ditemukan</h5>

                                        <p>
                                            Belum ada testimoni yang tersedia
                                            atau pencarian tidak menemukan hasil.
                                        </p>

                                        @if(request()->hasAny(['cari', 'status', 'rating']))
                                        <a href="{{ route('user.testimoni.index') }}"
                                            class="btn btn-sm btn-outline-success">
                                            Tampilkan Semua Testimoni
                                        </a>
                                        @endif

                                    </div>
                                </td>
                            </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

            </div>

            {{-- FOOTER / PAGINATION --}}
            @if($testimonis->count() > 0)
            <div class="card-footer testimoni-table-footer">

                <div class="testimoni-pagination-info">
                    Menampilkan
                    <strong>{{ $testimonis->firstItem() }}</strong>
                    sampai
                    <strong>{{ $testimonis->lastItem() }}</strong>
                    dari
                    <strong>{{ $testimonis->total() }}</strong>
                    testimoni
                </div>

                <div class="testimoni-pagination">
                    {{ $testimonis->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>

            </div>
            @endif

        </div>

    </div>
</section>

@endsection


@push('styles')
<style>
    /* =====================================================
   TESTIMONI MANAGEMENT - ADMINLTE STYLE
===================================================== */

    .testimoni-page-header {
        padding: 23px 28px 18px !important;
    }

    .testimoni-page-content {
        padding: 0 28px 30px !important;
    }

    .testimoni-page-header .container-fluid,
    .testimoni-page-content .container-fluid {
        padding-left: 0;
        padding-right: 0;
    }

    /* HEADING */

    .testimoni-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .testimoni-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #e4f3ec;
        color: #08744f;
        font-size: 18px;
    }

    .testimoni-heading h1 {
        margin: 0;
        color: #253b32;
        font-size: 21px;
        font-weight: 700;
    }

    .testimoni-heading p {
        margin: 5px 0 0;
        color: #89969a;
        font-size: 12px;
    }

    .testimoni-total-info {
        display: inline-block;
        padding: 9px 14px;
        border: 1px solid #dcebe1;
        border-radius: 7px;
        background: #f3f8f4;
        color: #398060;
        font-size: 11px;
        font-weight: 600;
    }

    /* ALERT */

    .testimoni-alert {
        margin-bottom: 17px;
        border: none;
        border-radius: 8px;
        font-size: 12px;
    }

    /* CARD */

    .testimoni-data-card {
        overflow: hidden;
        margin-bottom: 0;
        border: 1px solid #e1eae4;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(35, 65, 48, .035);
    }

    .testimoni-data-card .card-header {
        display: flex;
        align-items: center;
        min-height: 75px;
        padding: 15px 19px;
        border-bottom: 1px solid #e8eee9;
        background: #fff;
    }

    .testimoni-card-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .testimoni-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border-radius: 8px;
        background: #eef7f1;
        color: #13835d;
        font-size: 14px;
    }

    .testimoni-card-title .card-title {
        display: block;
        float: none;
        margin: 0;
        color: #293d33;
        font-size: 14px;
        font-weight: 700;
    }

    .testimoni-card-title span {
        display: block;
        margin-top: 4px;
        color: #929d9a;
        font-size: 11px;
    }

    /* FILTER */

    .testimoni-filter-area {
        padding: 14px 19px;
        border-bottom: 1px solid #e9efeb;
        background: #fcfdfc;
    }

    .testimoni-search-box {
        position: relative;
    }

    .testimoni-search-box>i {
        position: absolute;
        top: 50%;
        left: 13px;
        color: #8ca09a;
        font-size: 12px;
        transform: translateY(-50%);
    }

    .testimoni-search-box input {
        width: 100%;
        height: 38px;
        padding: 8px 13px 8px 36px;
        outline: none;
        border: 1px solid #dce7df;
        border-radius: 7px;
        background: #fff;
        color: #35463e;
        font-size: 11px;
        transition: .2s ease;
    }

    .testimoni-search-box input:focus,
    .testimoni-select:focus {
        border-color: #15966c;
        box-shadow: 0 0 0 3px rgba(21, 150, 108, .09);
    }

    .testimoni-search-box input::placeholder {
        color: #a4afaa;
    }

    .testimoni-select {
        width: 100%;
        height: 38px;
        padding: 0 10px;
        border: 1px solid #dce7df;
        border-radius: 7px;
        background: #fff;
        color: #65766c;
        font-size: 11px;
        outline: none;
    }

    .btn-search-testimoni {
        height: 37px;
        padding: 0 13px;
        border: none;
        border-radius: 6px;
        background: #087f58;
        font-size: 11px;
        font-weight: 600;
    }

    .btn-reset-testimoni {
        height: 37px;
        padding: 9px 12px;
        border: 1px solid #e0e7e2;
        border-radius: 6px;
        color: #66766d;
        font-size: 11px;
    }

    /* TABLE */

    .testimoni-table {
        min-width: 950px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .testimoni-table thead th {
        height: 43px;
        padding: 13px 14px;
        border-top: none;
        border-bottom: 1px solid #dce8df;
        background: #edf5ef;
        color: #61766a;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .65px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .testimoni-table tbody td {
        height: 65px;
        padding: 11px 14px;
        border-top: none;
        border-bottom: 1px solid #edf1ed;
        color: #52635a;
        font-size: 11px;
        vertical-align: middle;
    }

    .testimoni-table tbody tr:last-child td {
        border-bottom: none;
    }

    .testimoni-table tbody tr {
        transition: background .18s ease;
    }

    .testimoni-table tbody tr:hover {
        background: #fbfdfb;
    }

    /* NOMOR */

    .testimoni-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 26px;
        height: 26px;
        padding: 0 7px;
        border: 1px solid #dce8df;
        border-radius: 6px;
        background: #f4f8f5;
        color: #557364;
        font-size: 10px;
        font-weight: 700;
    }

    /* PROFIL MASYARAKAT */

    .testimoni-profile-cell {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 180px;
    }

    .testimoni-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        border: 1px solid #dce9df;
        border-radius: 8px;
        background: #edf6ef;
        color: #12835d;
        font-size: 14px;
    }

    .testimoni-profile-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
        gap: 4px;
    }

    .testimoni-profile-name {
        color: #34473b;
        font-size: 11px;
        font-weight: 700;
    }

    .testimoni-profile-label {
        color: #91a099;
        font-size: 9px;
    }

    /* ISI TESTIMONI */

    .testimoni-content {
        max-width: 380px;
        color: #66766c;
        font-size: 11px;
        line-height: 1.6;
    }

    /* RATING */

    .testimoni-rating {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .rating-stars {
        color: #e8ad39;
        font-size: 10px;
        white-space: nowrap;
    }

    .testimoni-rating small {
        color: #9ba79f;
        font-size: 9px;
    }

    /* STATUS */

    .testimoni-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 5px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-waiting {
        background: #fff5df;
        color: #c18b29;
    }

    .status-published {
        background: #e6f6ed;
        color: #188653;
    }

    .status-rejected {
        background: #fff0ee;
        color: #d36b5d;
    }

    /* TANGGAL */

    .testimoni-date {
        display: flex;
        flex-direction: column;
        gap: 4px;
        color: #5c6d62;
        font-size: 10px;
        font-weight: 600;
    }

    .testimoni-date small {
        color: #a0aaa4;
        font-size: 9px;
        font-weight: 400;
    }

    /* AKSI */

    .testimoni-action-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .form-testimoni-action {
        display: inline-flex;
        margin: 0;
    }

    .btn-testimoni-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 29px;
        height: 29px;
        padding: 0;
        border: 1px solid transparent;
        border-radius: 6px;
        background: transparent;
        font-size: 10px;
        text-decoration: none !important;
        transition: .2s ease;
        cursor: pointer;
    }

    .action-detail {
        border-color: #dce9f5;
        background: #edf5fc;
        color: #4481b9;
    }

    .action-publish {
        border-color: #d7eddf;
        background: #eaf7ef;
        color: #21895b;
    }

    .action-reject {
        border-color: #f1e5c9;
        background: #fff8e9;
        color: #b78a32;
    }

    .action-delete {
        border-color: #f2dede;
        background: #fff0ef;
        color: #d36b62;
    }

    .action-detail:hover {
        background: #4481b9;
        color: #fff;
    }

    .action-publish:hover {
        background: #21895b;
        color: #fff;
    }

    .action-reject:hover {
        background: #b78a32;
        color: #fff;
    }

    .action-delete:hover {
        background: #d36b62;
        color: #fff;
    }

    /* EMPTY STATE */

    .testimoni-empty-state {
        padding: 48px 15px;
        text-align: center;
    }

    .testimoni-empty-state .empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #edf6ef;
        color: #16835e;
        font-size: 23px;
    }

    .testimoni-empty-state h5 {
        margin-bottom: 7px;
        color: #3b5144;
        font-size: 14px;
        font-weight: 700;
    }

    .testimoni-empty-state p {
        margin-bottom: 15px;
        color: #929e96;
        font-size: 11px;
    }

    /* FOOTER */

    .testimoni-table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding: 12px 18px;
        border-top: 1px solid #edf1ed;
        background: #fff;
    }

    .testimoni-pagination-info {
        color: #89978e;
        font-size: 10px;
    }

    .testimoni-pagination-info strong {
        color: #4b6556;
    }

    .testimoni-pagination {
        margin-left: auto;
    }

    .testimoni-pagination nav {
        margin: 0;
    }

    .testimoni-pagination .pagination {
        margin: 0;
    }

    .testimoni-pagination .page-link {
        padding: 6px 10px;
        border-color: #e4ebe5;
        color: #478164;
        font-size: 10px;
    }

    .testimoni-pagination .page-item.active .page-link {
        border-color: #087f58;
        background: #087f58;
        color: #fff;
    }

    /* RESPONSIVE */

    @media (max-width: 767.98px) {
        .testimoni-page-header {
            padding: 18px 16px 14px !important;
        }

        .testimoni-page-content {
            padding: 0 16px 20px !important;
        }

        .testimoni-heading h1 {
            font-size: 18px;
        }

        .testimoni-data-card .card-header {
            padding: 13px;
        }

        .testimoni-filter-area {
            padding: 13px;
        }

        .testimoni-table-footer {
            align-items: flex-start;
            flex-direction: column;
        }

        .testimoni-pagination {
            margin-left: 0;
        }
    }
</style>
@endpush