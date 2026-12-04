@extends('layouts.appuser')

@section('title', 'FAQ')

@section('content')

<style>
    .faq-page {
        padding: 25px 28px 35px;
        color: #34463c;
    }

    .faq-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 23px;
    }

    .faq-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .faq-heading-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8f5ed;
        color: #087a55;
        border-radius: 12px;
        font-size: 20px;
    }

    .faq-heading h3 {
        font-size: 21px;
        font-weight: 700;
        color: #263b32;
        margin: 0 0 5px;
    }

    .faq-heading p {
        font-size: 12px;
        color: #929e96;
        margin: 0;
    }

    .btn-tambah-faq {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 16px;
        background: #087a55;
        color: #fff;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-tambah-faq:hover {
        background: #066344;
        color: #fff;
    }

    .faq-total {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 10px 14px;
        background: #f0f8f3;
        border: 1px solid #dcefe2;
        border-radius: 8px;
        color: #65746b;
        font-size: 12px;
    }

    .faq-total i {
        color: #087a55;
        font-size: 15px;
    }

    .faq-total strong {
        color: #087a55;
        font-size: 15px;
    }

    .faq-panel {
        background: #fff;
        border: 1px solid #e9eeeb;
        border-radius: 12px;
        box-shadow: 0 3px 14px rgba(30, 60, 45, .04);
        overflow: hidden;
    }

    .faq-toolbar {
        padding: 19px 21px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        border-bottom: 1px solid #edf1ee;
    }

    .faq-toolbar h5 {
        font-size: 14px;
        font-weight: 700;
        color: #34463c;
        margin: 0 0 5px;
    }

    .faq-toolbar p {
        font-size: 11px;
        color: #9aa49d;
        margin: 0;
    }

    .faq-filter {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .faq-filter .form-control {
        height: 38px;
        border: 1px solid #e2e9e4;
        border-radius: 7px;
        font-size: 12px;
        box-shadow: none;
    }

    .faq-filter .form-control:focus {
        border-color: #70b991;
    }

    .faq-search {
        width: 220px;
    }

    .faq-select {
        width: 135px;
    }

    .btn-cari {
        height: 38px;
        padding: 0 14px;
        background: #087a55;
        color: #fff;
        border: none;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-cari:hover {
        background: #066344;
        color: #fff;
    }

    .btn-reset {
        height: 38px;
        display: inline-flex;
        align-items: center;
        padding: 0 12px;
        border: 1px solid #e2e8e4;
        border-radius: 7px;
        color: #68766e;
        font-size: 12px;
        background: #fff;
    }

    .btn-reset:hover {
        color: #087a55;
        background: #f4f8f5;
    }

    .faq-table {
        width: 100%;
        margin: 0;
    }

    .faq-table thead th {
        background: #f8faf9;
        color: #78857d;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .45px;
        border-top: none;
        border-bottom: 1px solid #edf1ee;
        padding: 15px 16px;
        white-space: nowrap;
    }

    .faq-table tbody td {
        padding: 16px;
        border-top: 1px solid #f0f3f1;
        vertical-align: middle;
        font-size: 12px;
        color: #59665e;
    }

    .faq-table tbody tr:hover {
        background: #fbfdfb;
    }

    .faq-number {
        color: #a0aaa3;
        font-weight: 600;
    }

    .faq-question {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        min-width: 210px;
        max-width: 340px;
    }

    .faq-question-icon {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #edf7f0;
        color: #087a55;
        border-radius: 7px;
        font-size: 12px;
    }

    .faq-question-text {
        color: #34463c;
        font-weight: 600;
        font-size: 12px;
        line-height: 1.6;
    }

    .faq-category {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        background: #f3f6f4;
        color: #6d7b72;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .faq-category i {
        color: #91a99a;
    }

    .faq-answer {
        max-width: 230px;
        min-width: 150px;
        color: #7b887f;
        font-size: 11px;
        line-height: 1.7;
    }

    .faq-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .faq-aktif {
        background: #e7f6ec;
        color: #16804a;
    }

    .faq-nonaktif {
        background: #fdecec;
        color: #cb4141;
    }

    .faq-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
    }

    .btn-faq-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        font-size: 12px;
        transition: .2s;
    }

    .btn-faq-show {
        color: #087a55;
        background: #edf7f0;
    }

    .btn-faq-show:hover {
        color: #fff;
        background: #087a55;
    }

    .btn-faq-edit {
        color: #b77912;
        background: #fff5df;
    }

    .btn-faq-edit:hover {
        color: #fff;
        background: #c58b27;
    }

    .btn-faq-delete {
        color: #c74c4c;
        background: #fdecec;
        border: none;
    }

    .btn-faq-delete:hover {
        color: #fff;
        background: #c74c4c;
    }

    .faq-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .faq-empty-icon {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #f0f7f2;
        color: #83a991;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        margin: 0 auto 14px;
    }

    .faq-empty h5 {
        font-size: 14px;
        font-weight: 700;
        color: #46564c;
    }

    .faq-empty p {
        font-size: 12px;
        color: #98a29b;
        margin: 0;
    }

    .faq-footer {
        padding: 15px 20px;
        border-top: 1px solid #edf1ee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .faq-pagination-info {
        font-size: 11px;
        color: #929e96;
    }

    .faq-footer .pagination {
        margin: 0;
    }

    .faq-footer .page-link {
        color: #087a55;
        border-color: #e8eee9;
        font-size: 11px;
    }

    .faq-footer .page-item.active .page-link {
        background: #087a55;
        border-color: #087a55;
        color: #fff;
    }

    .alert {
        border-radius: 8px;
        font-size: 13px;
    }

    @media(max-width: 768px) {
        .faq-page {
            padding: 18px 12px 25px;
        }

        .faq-toolbar {
            align-items: flex-start;
        }

        .faq-filter {
            width: 100%;
        }

        .faq-search {
            width: 100%;
        }

        .faq-select {
            flex: 1;
        }
    }
</style>

<div class="faq-page">

    {{-- HEADER --}}
    <div class="faq-header">

        <div class="faq-heading">
            <div class="faq-heading-icon">
                <i class="fas fa-question-circle"></i>
            </div>

            <div>
                <h3>Frequently Asked Questions</h3>
                <p>Kelola pertanyaan dan jawaban yang sering diajukan masyarakat.</p>
            </div>
        </div>

        <a href="{{ route('user.faq.create') }}" class="btn-tambah-faq">
            <i class="fas fa-plus"></i>
            Tambah FAQ
        </a>

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}

        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ session('error') }}

        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
    @endif

    {{-- PANEL --}}
    <div class="faq-panel">

        <div class="faq-toolbar">

            <div>
                <h5>
                    <i class="fas fa-list-ul mr-2" style="color:#087a55;"></i>
                    Daftar FAQ
                </h5>

                <p>Daftar pertanyaan dan jawaban yang tersedia pada sistem.</p>
            </div>

            {{-- FILTER --}}
            <form action="{{ route('user.faq.index') }}"
                method="GET"
                class="faq-filter">

                <input
                    type="text"
                    name="cari"
                    class="form-control faq-search"
                    placeholder="Cari pertanyaan atau jawaban..."
                    value="{{ request('cari') }}">

                <select name="status" class="form-control faq-select">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>

                <select name="status" class="form-control faq-select">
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

                <button type="submit" class="btn-cari">
                    <i class="fas fa-search mr-1"></i>
                    Cari
                </button>

                @if(request()->filled('cari') ||
                request()->filled('kategori') ||
                request()->filled('status'))

                <a href="{{ route('user.faq.index') }}" class="btn-reset">
                    <i class="fas fa-undo mr-1"></i>
                    Reset
                </a>

                @endif

            </form>

        </div>

        {{-- TABEL --}}
        <div class="table-responsive">

            <table class="table faq-table">

                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th><i class="fas fa-question mr-1"></i> Pertanyaan</th>
                        <th><i class="fas fa-folder mr-1"></i> Kategori</th>
                        <th><i class="fas fa-comment-dots mr-1"></i> Jawaban</th>
                        <th><i class="fas fa-toggle-on mr-1"></i> Status</th>
                        <th width="125" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($faqs as $index => $faq)

                    <tr>

                        <td>
                            <span class="faq-number">
                                {{ $faqs->firstItem() + $index }}
                            </span>
                        </td>

                        {{-- PERTANYAAN --}}
                        <td>
                            <div class="faq-question">

                                <div class="faq-question-icon">
                                    <i class="fas fa-question"></i>
                                </div>

                                <div class="faq-question-text">
                                    {{ $faq->pertanyaan }}
                                </div>

                            </div>
                        </td>

                        {{-- KATEGORI --}}
                        <td>
                            <span class="faq-category">
                                <i class="fas fa-folder-open"></i>
                                {{ $faq->kategori ?: 'Umum' }}
                            </span>
                        </td>

                        {{-- JAWABAN --}}
                        <td>
                            <div class="faq-answer">
                                {{ \Illuminate\Support\Str::limit(strip_tags($faq->jawaban), 85) }}
                            </div>
                        </td>

                        {{-- STATUS --}}
                        <td>
                            @if($faq->status === 'aktif')

                            <span class="faq-status faq-aktif">
                                <i class="fas fa-check-circle"></i>
                                Aktif
                            </span>

                            @else

                            <span class="faq-status faq-nonaktif">
                                <i class="fas fa-times-circle"></i>
                                Nonaktif
                            </span>

                            @endif
                        </td>

                        {{-- AKSI --}}
                        <td>
                            <div class="faq-actions">

                                <a href="{{ route('user.faq.show', $faq->id) }}"
                                    class="btn-faq-action btn-faq-show"
                                    title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('user.faq.edit', $faq->id) }}"
                                    class="btn-faq-action btn-faq-edit"
                                    title="Edit FAQ">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('user.faq.destroy', $faq->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus FAQ ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn-faq-action btn-faq-delete"
                                        title="Hapus FAQ">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6">

                            <div class="faq-empty">

                                <div class="faq-empty-icon">
                                    <i class="far fa-question-circle"></i>
                                </div>

                                <h5>Belum Ada Data FAQ</h5>

                                <p>
                                    Belum ada pertanyaan yang tersedia.
                                    Silakan tambahkan FAQ baru.
                                </p>

                            </div>

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($faqs->hasPages())

        <div class="faq-footer">

            <div class="faq-pagination-info">
                <i class="fas fa-info-circle mr-1"></i>
                Menampilkan {{ $faqs->firstItem() }}
                - {{ $faqs->lastItem() }}
                dari {{ $faqs->total() }} FAQ
            </div>

            {{ $faqs->links() }}

        </div>

        @endif

    </div>

</div>

@endsection