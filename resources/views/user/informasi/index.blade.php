
@extends('layouts.appuser')

@section('title', 'Informasi KUA')

@section('content')

<style>
    .info-page {
        --info-green: #087a55;
        --info-green-dark: #066443;
        --info-green-soft: #eaf7f0;
        --info-border: #e1e9e4;

        width: 100%;
        padding: 22px 28px 35px;
        color: #24372d;
        box-sizing: border-box;
    }

    .info-page *,
    .info-page *::before,
    .info-page *::after {
        box-sizing: border-box;
    }

    /* HEADER */
    .info-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 26px;
    }

    .info-heading {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .info-heading-icon {
        width: 54px;
        height: 54px;
        display: grid;
        place-items: center;
        border-radius: 16px;
        color: var(--info-green);
        background: var(--info-green-soft);
        font-size: 23px;
        flex-shrink: 0;
    }

    .info-heading h1 {
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 5px;
        color: #173b2a;
    }

    .info-heading p {
        margin: 0;
        font-size: 13px;
        color: #718078;
    }

    /* BUTTON */
    .info-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 10px;
        border: 1px solid transparent;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
        white-space: nowrap;
    }

    .info-btn-primary {
        color: #fff;
        background: var(--info-green);
    }

    .info-btn-primary:hover {
        color: #fff;
        background: var(--info-green-dark);
        transform: translateY(-1px);
    }

    .info-btn-light {
        background: #fff;
        color: #506158;
        border-color: var(--info-border);
    }

    .info-btn-light:hover {
        background: #f5faf7;
        color: var(--info-green);
    }

    /* ALERT */
    .info-alert {
        padding: 13px 16px;
        border-radius: 11px;
        margin-bottom: 18px;
        font-size: 13px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .info-alert-success {
        color: #16663f;
        background: #eaf8ef;
        border: 1px solid #c9ead5;
    }

    .info-alert-error {
        color: #a12d35;
        background: #fff0f0;
        border: 1px solid #f4d0d0;
    }

    /* TOOLBAR */
    .info-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 20px;
    }

    .info-toolbar-title {
        font-size: 16px;
        font-weight: 750;
        color: #244533;
        margin: 0 0 5px;
    }

    .info-toolbar-subtitle {
        font-size: 12px;
        color: #849087;
        margin: 0;
    }

    .info-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        align-items: center;
    }

    .info-input,
    .info-select {
        height: 41px;
        padding: 0 12px;
        border: 1px solid #dce6df;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: #34483b;
        font-size: 12px;
    }

    .info-input {
        width: 220px;
        max-width: 100%;
    }

    .info-select {
        min-width: 145px;
    }

    .info-input:focus,
    .info-select:focus {
        border-color: #55a984;
        box-shadow: 0 0 0 3px rgba(8, 122, 85, .08);
    }

    /* PANEL */
    .info-panel {
        width: 100%;
        background: #fff;
        border: 1px solid var(--info-border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 5px 22px rgba(24, 63, 42, .045);
    }

    .info-panel-top {
        padding: 17px 20px;
        border-bottom: 1px solid var(--info-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .info-panel-top h2 {
        margin: 0;
        font-size: 14px;
        font-weight: 750;
        color: #294a37;
    }

    .info-total {
        font-size: 11px;
        color: #65776b;
        background: #f1f7f3;
        padding: 6px 10px;
        border-radius: 20px;
    }

    /* TABLE */
    .info-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .info-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
        font-size: 12px;
    }

    .info-table th {
        background: #f5f9f6;
        color: #64766b;
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .55px;
        padding: 14px 15px;
        text-align: left;
        white-space: nowrap;
        border: 1px solid #e1e9e4;
    }

    .info-table td {
        padding: 15px;
        vertical-align: middle;
        border: 1px solid #e7ede9;
        color: #53635a;
    }

    .info-table tbody tr {
        transition: background .18s ease;
    }

    .info-table tbody tr:hover {
        background: #f8fcf9;
    }

    .info-number {
        color: #7c8a81;
        font-weight: 700;
        text-align: center;
        width: 45px;
    }

    /* ARTICLE */
    .info-article {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 230px;
    }

    .info-thumbnail {
        width: 58px;
        height: 52px;
        flex-shrink: 0;
        border: 1px solid #e0e9e3;
        border-radius: 8px;
        object-fit: cover;
        background: #f1f7f3;
    }

    .info-thumbnail-placeholder {
        display: grid;
        place-items: center;
        color: #7ba48a;
        font-size: 19px;
    }

    .info-article-title {
        color: #254b35;
        font-size: 12px;
        font-weight: 750;
        line-height: 1.6;
        margin-bottom: 4px;
        overflow-wrap: anywhere;
    }

    .info-article-slug {
        color: #9aa59d;
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .info-summary {
        max-width: 210px;
        line-height: 1.7;
        color: #77847b;
    }

    .info-author {
        font-weight: 650;
        color: #465d4c;
        white-space: nowrap;
    }

    .info-date {
        white-space: nowrap;
        font-size: 11px;
        line-height: 1.7;
    }

    /* CATEGORY */
    .info-category {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 20px;
        background: #edf6f0;
        color: #397454;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .info-category-empty {
        color: #a1aaa4;
        font-size: 11px;
    }

    /* STATUS */
    .info-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 30px;
        padding: 7px 10px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .info-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .info-status-draft {
        color: #95651a;
        background: #fff5dd;
    }

    .info-status-published {
        color: #197348;
        background: #e7f7ed;
    }

    /* ACTION */
    .info-actions {
        display: flex;
        gap: 6px;
        align-items: center;
        white-space: nowrap;
    }

    .info-action {
        width: 32px;
        height: 32px;
        display: inline-grid;
        place-items: center;
        border: 1px solid #e1e9e4;
        border-radius: 8px;
        background: #fff;
        color: #567063;
        text-decoration: none;
        cursor: pointer;
        font-size: 12px;
        transition: .2s ease;
    }

    .info-action:hover {
        color: var(--info-green);
        border-color: #8bc5a6;
        background: #f0faf4;
    }

    .info-action-delete {
        color: #c34c4c;
    }

    .info-action-delete:hover {
        color: #b42323;
        border-color: #edb4b4;
        background: #fff4f4;
    }

    /* EMPTY STATE */
    .info-empty {
        text-align: center;
        padding: 55px 20px !important;
    }

    .info-empty-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 15px;
        border-radius: 20px;
        background: #edf7f0;
        display: grid;
        place-items: center;
        color: #5a9c74;
        font-size: 26px;
    }

    .info-empty h3 {
        font-size: 15px;
        color: #365342;
        margin: 0 0 8px;
    }

    .info-empty p {
        font-size: 12px;
        color: #89958d;
        margin: 0 0 17px;
    }

    /* PAGINATION */
    .info-pagination {
        padding: 16px 20px;
        border-top: 1px solid var(--info-border);
    }

    .info-pagination nav p {
        font-size: 12px;
        color: #75847a;
    }

    .info-pagination nav a,
    .info-pagination nav span {
        font-size: 12px;
    }

    /* TABLET */
    @media (max-width: 992px) {
        .info-page {
            padding-left: 22px;
            padding-right: 22px;
        }

        .info-toolbar {
            align-items: flex-start;
        }
    }

    /* MOBILE */
    @media (max-width: 768px) {
        .info-page {
            padding: 16px 14px 25px;
        }

        .info-heading h1 {
            font-size: 21px;
        }

        .info-heading-icon {
            width: 46px;
            height: 46px;
        }

        .info-header {
            align-items: flex-start;
        }

        .info-header > .info-btn {
            width: 100%;
        }

        .info-filter {
            width: 100%;
        }

        .info-input {
            width: 100%;
            flex: 1 1 100%;
        }

        .info-select {
            flex: 1;
            min-width: 0;
        }

        .info-filter .info-btn {
            flex: 1;
        }

        .info-panel-top {
            padding: 15px;
        }

        .info-pagination {
            overflow-x: auto;
            padding: 14px;
        }
    }
</style>

<div class="info-page">

    {{-- HEADER --}}
    <div class="info-header">
        <div class="info-heading">
            <div class="info-heading-icon">
                <i class="fas fa-newspaper"></i>
            </div>

            <div>
                <h1>Informasi KUA</h1>
                <p>Kelola berita, pengumuman, dan informasi layanan KUA.</p>
            </div>
        </div>

        <a href="{{ route('user.informasi.create') }}"
           class="info-btn info-btn-primary">
            <i class="fas fa-plus"></i>
            Tambah Informasi
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="info-alert info-alert-success">
            <i class="fas fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="info-alert info-alert-error">
            <i class="fas fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="info-alert info-alert-error">
            <i class="fas fa-circle-exclamation"></i>
            <div>
                <strong>Terjadi kesalahan.</strong>
                <ul style="margin:5px 0 0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- PENCARIAN DAN FILTER --}}
    <div class="info-toolbar">
        <div>
            <h2 class="info-toolbar-title">Daftar Informasi</h2>
            <p class="info-toolbar-subtitle">
                Kelola informasi dan pantau status penerbitannya.
            </p>
        </div>

        <form action="{{ route('user.informasi.index') }}"
              method="GET"
              class="info-filter">

            <input
                type="text"
                name="cari"
                class="info-input"
                placeholder="Cari judul informasi..."
                value="{{ request('cari') }}"
            >

            <select name="kategoriInformasiId" class="info-select">
                <option value="">Semua Kategori</option>

                @foreach ($kategoriInformasi as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ request('kategoriInformasiId') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->namaKategori }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="info-select">
                <option value="">Semua Status</option>

                <option value="draft"
                    {{ request('status') === 'draft' ? 'selected' : '' }}>
                    Draft
                </option>

                <option value="diterbitkan"
                    {{ request('status') === 'diterbitkan' ? 'selected' : '' }}>
                    Diterbitkan
                </option>
            </select>

            <button type="submit" class="info-btn info-btn-primary">
                <i class="fas fa-search"></i>
                Cari
            </button>

            @if (request()->filled('cari') || request()->filled('status') || request()->filled('kategoriInformasiId'))
                <a href="{{ route('user.informasi.index') }}"
                   class="info-btn info-btn-light"
                   title="Reset pencarian">
                    <i class="fas fa-rotate-left"></i>
                </a>
            @endif
        </form>
    </div>

    {{-- TABEL INFORMASI --}}
    <div class="info-panel">

        <div class="info-panel-top">
            <h2>
                <i class="fas fa-list-ul"
                   style="color:#16835b;margin-right:7px;"></i>
                Data Informasi KUA
            </h2>

            <span class="info-total">
                {{ $informasis->total() }} informasi
            </span>
        </div>

        <div class="info-table-wrap">
            <table class="info-table">
                <thead>
                    <tr>
                        <th style="width:50px;text-align:center;">No.</th>
                        <th>Informasi</th>
                        <th>Ringkasan</th>
                        <th>Kategori</th>
                        <th>Pembuat</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($informasis as $item)
                        <tr>
                            <td class="info-number">
                                {{ $informasis->firstItem() + $loop->index }}
                            </td>

                            {{-- JUDUL DAN GAMBAR --}}
                            <td>
                                <div class="info-article">

                                    @if ($item->gambar)
                                        <img
                                            src="{{ asset('storage/' . $item->gambar) }}"
                                            alt="Gambar informasi"
                                            class="info-thumbnail"
                                        >
                                    @else
                                        <div class="info-thumbnail info-thumbnail-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <div class="info-article-title">
                                            {{ $item->judul }}
                                        </div>

                                        <div class="info-article-slug">
                                            {{ $item->slug }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- RINGKASAN --}}
                            <td>
                                <div class="info-summary">
                                    {{ \Illuminate\Support\Str::limit(
                                        $item->ringkasan ?: strip_tags($item->isi),
                                        85
                                    ) }}
                                </div>
                            </td>

                            {{-- KATEGORI --}}
                            <td>
                                @if ($item->kategoriInformasi)
                                    <span class="info-category">
                                        <i class="fas fa-folder mr-1"></i>
                                        {{ $item->kategoriInformasi->namaKategori }}
                                    </span>
                                @else
                                    <span class="info-category-empty">
                                        Tanpa kategori
                                    </span>
                                @endif
                            </td>

                            {{-- PEMBUAT --}}
                            <td>
                                <span class="info-author">
                                    {{ $item->user->nama
                                        ?? $item->user->username
                                        ?? 'Pengguna' }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if ($item->status === 'diterbitkan')
                                    <span class="info-status info-status-published">
                                        Diterbitkan
                                    </span>
                                @else
                                    <span class="info-status info-status-draft">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            {{-- TANGGAL --}}
                            <td>
                                <div class="info-date">
                                    {{ $item->created_at?->format('d/m/Y') ?? '-' }}

                                    <br>

                                    <span style="color:#9aa69d;">
                                        @if ($item->status === 'diterbitkan')
                                            Terbit:
                                            {{ $item->diterbitkanAt?->format('d/m/Y') ?? 'Belum diatur' }}
                                        @else
                                            Belum diterbitkan
                                        @endif
                                    </span>
                                </div>
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="info-actions">

                                    <a
                                        href="{{ route('user.informasi.show', $item->id) }}"
                                        class="info-action"
                                        title="Detail informasi"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a
                                        href="{{ route('user.informasi.edit', $item->id) }}"
                                        class="info-action"
                                        title="Edit informasi"
                                    >
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    @if (auth('user')->user()?->role === 'admin')
                                        <form
                                            action="{{ route('user.informasi.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus informasi ini?')"
                                            style="display:inline;"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="info-action info-action-delete"
                                                title="Hapus informasi"
                                            >
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="info-empty">

                                <div class="info-empty-icon">
                                    <i class="fas fa-file-circle-question"></i>
                                </div>

                                <h3>Belum Ada Informasi</h3>

                                <p>
                                    @if (request()->filled('cari') || request()->filled('status') || request()->filled('kategoriInformasiId'))
                                        Tidak ada informasi yang sesuai dengan pencarian atau filter.
                                    @else
                                        Belum ada informasi KUA yang ditambahkan.
                                        Yuk, mulai buat informasi pertama!
                                    @endif
                                </p>

                                @if (request()->filled('cari') || request()->filled('status') || request()->filled('kategoriInformasiId'))
                                    <a
                                        href="{{ route('user.informasi.index') }}"
                                        class="info-btn info-btn-light"
                                    >
                                        <i class="fas fa-rotate-left"></i>
                                        Reset Filter
                                    </a>
                                @else
                                    <a
                                        href="{{ route('user.informasi.create') }}"
                                        class="info-btn info-btn-primary"
                                    >
                                        <i class="fas fa-plus"></i>
                                        Tambah Informasi
                                    </a>
                                @endif

                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($informasis->hasPages())
            <div class="info-pagination">
                {{ $informasis->withQueryString()->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
