
@extends('layouts.appuser')

@section('title', 'Kategori Informasi')

@section('content')

<style>
    .kategori-page {
        padding: 25px 25px 35px;
        color: #344054;
        width: 100%;
    }

    /* HEADER */
    .kategori-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .kategori-title h3 {
        font-size: 23px;
        font-weight: 700;
        color: #263b32;
        margin: 0 0 7px;
        letter-spacing: -.4px;
    }

    .kategori-title h3 i {
        color: #087a55;
        margin-right: 7px;
    }

    .kategori-title p {
        color: #8a9690;
        font-size: 12px;
        margin: 0;
    }

    .btn-tambah-kategori {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        background: #087a55;
        color: #fff !important;
        padding: 11px 18px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        border: none;
        box-shadow: 0 4px 10px rgba(8,122,85,.13);
        transition: all .2s ease;
    }

    .btn-tambah-kategori:hover {
        background: #066544;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(8,122,85,.2);
    }

    /* SUMMARY */
    .kategori-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .summary-card {
        min-height: 90px;
        background: #fff;
        border: 1px solid #edf0ee;
        border-radius: 11px;
        padding: 17px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 3px 12px rgba(20,40,30,.035);
        transition: all .2s ease;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(20,40,30,.07);
    }

    .summary-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .summary-icon.green {
        background: #e8f6ef;
        color: #087a55;
    }

    .summary-icon.orange {
        background: #fff3e5;
        color: #d88728;
    }

    .summary-icon.gray {
        background: #f0f2f4;
        color: #667085;
    }

    .summary-content small {
        display: block;
        color: #8b949e;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .summary-content h4 {
        font-size: 23px;
        font-weight: 700;
        margin: 0;
        color: #263b32;
    }

    /* ALERT */
    .kategori-alert {
        border-radius: 8px;
        font-size: 13px;
        padding: 12px 16px;
        margin-bottom: 18px;
    }

    /* MAIN PANEL */
    .kategori-panel {
        background: #fff;
        border: 1px solid #edf0ee;
        border-radius: 11px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(20,40,30,.04);
    }

    /* PANEL HEADER */
    .kategori-panel-header {
        padding: 17px 20px;
        min-height: 75px;
        display: flex !important;
        justify-content: space-between;
        align-items: center;
        flex-wrap: nowrap;
        gap: 20px;
        border-bottom: 1px solid #edf0ee;
    }

    .panel-heading {
        flex-shrink: 0;
    }

    .panel-heading h5 {
        color: #34483e;
        font-size: 14px;
        font-weight: 700;
        margin: 0;
    }

    .panel-heading h5 i {
        color: #087a55;
        margin-right: 7px;
    }

    .panel-heading p {
        color: #9aa39d;
        font-size: 11px;
        margin: 5px 0 0;
    }

    /* FILTER */
    .kategori-filter {
        display: flex !important;
        align-items: center;
        flex-wrap: nowrap;
        gap: 8px;
        width: 460px;
        max-width: 65%;
        margin: 0;
    }

    .kategori-filter .form-control {
        height: 39px;
        border: 1px solid #e3eae5;
        border-radius: 7px;
        font-size: 12px;
        color: #526158;
        background: #fff;
        box-shadow: none;
        padding: 7px 11px;
    }

    .kategori-filter .form-control:focus {
        border-color: #15966c;
        box-shadow: 0 0 0 3px rgba(21,150,108,.08);
    }

    .kategori-filter input[name="cari"] {
        flex: 1.4;
        min-width: 0;
    }

    .kategori-filter select {
        flex: 1;
        min-width: 0;
    }

    .btn-filter {
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        border: none;
        border-radius: 7px;
        background: #087a55;
        color: #fff;
        font-size: 12px;
        cursor: pointer;
        transition: .2s;
    }

    .btn-filter:hover {
        background: #066544;
    }

    .btn-reset-filter {
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: #f0f3f1;
        color: #77847c;
        font-size: 12px;
        text-decoration: none !important;
    }

    .btn-reset-filter:hover {
        background: #e5ece7;
        color: #087a55;
    }

    /* TABLE */
    .kategori-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .kategori-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
    }

    .kategori-table thead th {
        background: #f7faf8;
        color: #7b8981;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .45px;
        padding: 15px 17px;
        border: none;
        border-bottom: 1px solid #e9efeb;
        white-space: nowrap;
        vertical-align: middle;
    }

    .kategori-table tbody td {
        padding: 16px 17px;
        border-top: 1px solid #edf1ee;
        vertical-align: middle;
        font-size: 12px;
        color: #59675e;
    }

    .kategori-table tbody tr {
        transition: background .2s ease;
    }

    .kategori-table tbody tr:hover {
        background: #fbfdfb;
    }

    .nomor-kategori {
        color: #87948b;
        font-size: 11px;
        font-weight: 600;
    }

    .kategori-name {
        font-size: 13px;
        font-weight: 700;
        color: #34483e;
        margin-bottom: 5px;
    }

    .kategori-slug {
        color: #9aa49d;
        font-size: 11px;
    }

    .kategori-description {
        color: #7d8982;
        max-width: 290px;
        line-height: 1.6;
        font-size: 12px;
    }

    /* BADGE */
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-aktif {
        background: #e6f6ed;
        color: #087a55;
    }

    .badge-nonaktif {
        background: #f0f1f3;
        color: #737d87;
    }

    .jumlah-informasi {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #eef7f2;
        color: #087a55;
        padding: 7px 11px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* ACTION BUTTONS */
    .aksi-kategori {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .aksi-kategori form {
        margin: 0;
    }

    .aksi-kategori a,
    .aksi-kategori button {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 7px;
        font-size: 11px;
        cursor: pointer;
        transition: all .2s ease;
    }

    .aksi-show {
        background: #edf5ff;
        color: #3674b9;
    }

    .aksi-show:hover {
        background: #dcecff;
        color: #245d9d;
    }

    .aksi-edit {
        background: #fff5e8;
        color: #c88727;
    }

    .aksi-edit:hover {
        background: #ffebcc;
        color: #a66c13;
    }

    .aksi-delete {
        background: #fff0ef;
        color: #d34b45;
    }

    .aksi-delete:hover {
        background: #ffe0de;
        color: #b82f29;
    }

    /* EMPTY STATE */
    .kategori-empty {
        text-align: center;
        padding: 55px 15px !important;
        color: #9aa39d;
    }

    .kategori-empty i {
        display: block;
        font-size: 34px;
        margin-bottom: 13px;
        color: #c4d1c9;
    }

    .kategori-empty strong {
        color: #59675e;
        font-size: 13px;
    }

    .kategori-empty div {
        font-size: 11px;
        margin-top: 6px;
    }

    /* PAGINATION */
    .kategori-pagination {
        padding: 16px 20px;
        border-top: 1px solid #edf0ee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .kategori-pagination .pagination {
        margin: 0;
    }

    .kategori-pagination .page-link {
        color: #087a55;
        border-color: #e9efeb;
        font-size: 12px;
    }

    .kategori-pagination .page-item.active .page-link {
        background: #087a55;
        border-color: #087a55;
        color: #fff;
    }

    .pagination-info {
        color: #8b9690;
        font-size: 11px;
    }

    /* RESPONSIVE */
    @media (max-width: 991px) {
        .kategori-panel-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .kategori-filter {
            width: 100%;
            max-width: 100%;
        }
    }

    @media (max-width: 767px) {
        .kategori-page {
            padding: 18px 12px 25px;
        }

        .kategori-header {
            align-items: flex-start;
        }

        .kategori-title h3 {
            font-size: 20px;
        }

        .kategori-summary {
            grid-template-columns: 1fr;
            gap: 11px;
        }

        .kategori-panel-header {
            padding: 16px;
        }

        .kategori-filter {
            display: grid !important;
            grid-template-columns: 1fr 1fr 39px;
            width: 100%;
        }

        .kategori-filter input[name="cari"] {
            grid-column: 1 / -1;
        }

        .kategori-table {
            min-width: 850px;
        }

        .kategori-pagination {
            padding: 14px;
        }
    }
</style>

<div class="kategori-page">

    {{-- HEADER --}}
    <div class="kategori-header">

        <div class="kategori-title">
            <h3>
                <i class="fas fa-layer-group"></i>
                Kategori Informasi
            </h3>

            <p>
                Kelola pengelompokan informasi dan berita KUA Karang Baru.
            </p>
        </div>

        <a href="{{ route('user.kategoriInformasi.create') }}"
           class="btn-tambah-kategori">

            <i class="fas fa-plus"></i>
            Tambah Kategori

        </a>

    </div>

    {{-- SUMMARY --}}
    <div class="kategori-summary">

        <div class="summary-card">
            <div class="summary-icon green">
                <i class="fas fa-layer-group"></i>
            </div>

            <div class="summary-content">
                <small>Total Kategori</small>
                <h4>{{ $kategoriInformasis->total() }}</h4>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon orange">
                <i class="fas fa-check-circle"></i>
            </div>

            <div class="summary-content">
                <small>Kategori Aktif</small>
                <h4>
                    {{ \App\Models\KategoriInformasi::where('status', 'aktif')->count() }}
                </h4>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon gray">
                <i class="fas fa-ban"></i>
            </div>

            <div class="summary-content">
                <small>Kategori Nonaktif</small>
                <h4>
                    {{ \App\Models\KategoriInformasi::where('status', 'nonaktif')->count() }}
                </h4>
            </div>
        </div>

    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show kategori-alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if($errors->any())
        <div class="alert alert-danger kategori-alert">
            <strong><i class="fas fa-exclamation-circle mr-1"></i> Periksa kembali:</strong>

            @foreach($errors->all() as $error)
                <div class="mt-1">{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- MAIN PANEL --}}
    <div class="kategori-panel">

        {{-- PANEL HEADER --}}
        <div class="kategori-panel-header">

            <div class="panel-heading">
                <h5>
                    <i class="fas fa-list-ul"></i>
                    Daftar Kategori
                </h5>

                <p>Daftar seluruh kategori informasi yang tersedia.</p>
            </div>

            {{-- FILTER --}}
            <form action="{{ route('user.kategoriInformasi.index') }}"
                  method="GET"
                  class="kategori-filter">

                <input type="text"
                       name="cari"
                       class="form-control"
                       placeholder="Cari nama kategori..."
                       value="{{ request('cari') }}">

                <select name="status" class="form-control">

                    <option value="">Semua Status</option>

                    <option value="aktif"
                        {{ request('status') == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="nonaktif"
                        {{ request('status') == 'nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>

                </select>

                <button type="submit"
                        class="btn-filter"
                        title="Cari kategori">

                    <i class="fas fa-search"></i>

                </button>

                @if(request()->filled('cari') || request()->filled('status'))
                    <a href="{{ route('user.kategoriInformasi.index') }}"
                       class="btn-reset-filter"
                       title="Reset filter">

                        <i class="fas fa-redo-alt"></i>

                    </a>
                @endif

            </form>

        </div>

        {{-- TABLE --}}
        <div class="kategori-table-wrapper">

            <table class="kategori-table">

                <thead>
                    <tr>
                        <th width="60">No.</th>
                        <th width="210">Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th width="170">Jumlah Informasi</th>
                        <th width="125">Status</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($kategoriInformasis as $index => $kategori)

                        <tr>

                            {{-- NOMOR --}}
                            <td>
                                <span class="nomor-kategori">
                                    {{ $kategoriInformasis->firstItem() + $index }}
                                </span>
                            </td>

                            {{-- NAMA --}}
                            <td>
                                <div class="kategori-name">
                                    {{ $kategori->namaKategori }}
                                </div>

                                <div class="kategori-slug">
                                    {{ $kategori->slug }}
                                </div>
                            </td>

                            {{-- DESKRIPSI --}}
                            <td>
                                <div class="kategori-description">
                                    {{ $kategori->deskripsi ?: 'Belum ada deskripsi kategori.' }}
                                </div>
                            </td>

                            {{-- JUMLAH INFORMASI --}}
                            <td>
                                <span class="jumlah-informasi">
                                    <i class="fas fa-newspaper"></i>

                                    {{ $kategori->informasi_count }}
                                    Informasi
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>

                                @if($kategori->status === 'aktif')

                                    <span class="badge-status badge-aktif">
                                        <i class="fas fa-check-circle"></i>
                                        Aktif
                                    </span>

                                @else

                                    <span class="badge-status badge-nonaktif">
                                        <i class="fas fa-ban"></i>
                                        Nonaktif
                                    </span>

                                @endif

                            </td>

                            {{-- ACTION --}}
                            <td>

                                <div class="aksi-kategori">

                                    <a href="{{ route('user.kategoriInformasi.show', $kategori->id) }}"
                                       class="aksi-show"
                                       title="Lihat detail">

                                        <i class="fas fa-eye"></i>

                                    </a>

                                    <a href="{{ route('user.kategoriInformasi.edit', $kategori->id) }}"
                                       class="aksi-edit"
                                       title="Edit kategori">

                                        <i class="fas fa-edit"></i>

                                    </a>

                                    <form action="{{ route('user.kategoriInformasi.destroy', $kategori->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori {{ addslashes($kategori->namaKategori) }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="aksi-delete"
                                                title="Hapus kategori">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="kategori-empty">

                                <i class="fas fa-folder-open"></i>

                                <strong>Belum ada kategori informasi</strong>

                                <div>
                                    Silakan tambahkan kategori informasi terlebih dahulu.
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="kategori-pagination">

            <div class="pagination-info">
                Menampilkan
                {{ $kategoriInformasis->firstItem() ?? 0 }}
                sampai
                {{ $kategoriInformasis->lastItem() ?? 0 }}
                dari
                {{ $kategoriInformasis->total() }}
                kategori
            </div>

            <div>
                {{ $kategoriInformasis->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
