
@extends('layouts.appuser')

@section('title', 'Verifikasi Identitas')

@section('content')

<style>
    /* =====================================================
       VERIFIKASI IDENTITAS - ADMIN
    ===================================================== */

    .identity-page {
        --identity-green: #087a55;
        --identity-dark: #075d42;
        --identity-light: #eaf6f0;
        --identity-border: #e5ece8;

        width: 100%;
        box-sizing: border-box;
        padding: 22px 25px 30px;
        color: #34483d;
    }

    .identity-page *,
    .identity-page *::before,
    .identity-page *::after {
        box-sizing: border-box;
    }

    /* HEADER */

    .identity-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .identity-heading h4 {
        margin: 0 0 6px;
        font-size: 22px;
        font-weight: 700;
        color: #263b32;
    }

    .identity-heading p {
        margin: 0;
        font-size: 13px;
        color: #89958e;
    }

    .identity-heading .heading-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        margin-right: 9px;
        border-radius: 11px;
        color: var(--identity-green);
        background: var(--identity-light);
    }

    /* FILTER CARD */

    .identity-filter {
        background: #fff;
        border: 1px solid var(--identity-border);
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(30, 60, 45, .035);
    }

    .identity-filter-title {
        font-size: 14px;
        font-weight: 700;
        color: #35483d;
        margin-bottom: 15px;
    }

    .identity-filter .form-control {
        height: 40px;
        border: 1px solid #dfe7e2;
        border-radius: 7px;
        font-size: 13px;
        box-shadow: none;
    }

    .identity-filter .form-control:focus {
        border-color: var(--identity-green);
    }

    .identity-filter label {
        font-size: 12px;
        font-weight: 600;
        color: #66766c;
        margin-bottom: 7px;
    }

    .identity-btn {
        height: 40px;
        padding: 0 17px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
    }

    .identity-btn-primary {
        background: var(--identity-green);
        color: #fff;
        border: 1px solid var(--identity-green);
    }

    .identity-btn-primary:hover {
        background: var(--identity-dark);
        color: #fff;
    }

    .identity-btn-reset {
        background: #f3f6f4;
        border: 1px solid #e1e8e3;
        color: #607067;
    }

    /* TABLE CARD */

    .identity-table-card {
        background: #fff;
        border: 1px solid var(--identity-border);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(30, 60, 45, .035);
    }

    .identity-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 17px 20px;
        border-bottom: 1px solid #edf1ee;
    }

    .identity-table-header h5 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #34483d;
    }

    .identity-table-header span {
        font-size: 12px;
        color: #8a968e;
    }

    .identity-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .identity-table thead th {
        background: #f7faf8;
        color: #738178;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 16px;
        border-top: 0;
        border-bottom: 1px solid #e9efeb;
        white-space: nowrap;
    }

    .identity-table tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        border-top: 1px solid #f0f3f1;
        font-size: 13px;
        color: #526158;
    }

    .identity-table tbody tr:hover {
        background: #fbfdfb;
    }

    .identity-photo {
        width: 58px;
        height: 42px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #e2e9e4;
        background: #f4f7f5;
    }

    .identity-photo-empty {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 42px;
        border-radius: 6px;
        background: #f1f5f2;
        color: #a2aea6;
        font-size: 18px;
    }

    .identity-name {
        font-weight: 700;
        color: #35483d;
        margin-bottom: 4px;
    }

    .identity-sub {
        font-size: 11px;
        color: #929e96;
    }

    /* STATUS */

    .identity-status {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-menunggu {
        color: #a87514;
        background: #fff5df;
    }

    .status-terverifikasi {
        color: #087a55;
        background: #e5f5ed;
    }

    .status-ditolak {
        color: #c33d3d;
        background: #fdeaea;
    }

    /* DETAIL BUTTON */

    .identity-detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 6px;
        background: #eaf6f0;
        color: var(--identity-green);
        border: 1px solid #d6ebe0;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        white-space: nowrap;
    }

    .identity-detail-btn:hover {
        background: var(--identity-green);
        color: #fff;
    }

    /* EMPTY STATE */

    .identity-empty {
        padding: 45px 20px !important;
        text-align: center;
    }

    .identity-empty i {
        font-size: 34px;
        color: #bdc9c1;
        margin-bottom: 12px;
    }

    .identity-empty h6 {
        font-weight: 700;
        color: #526158;
        margin-bottom: 5px;
    }

    .identity-empty p {
        color: #929e96;
        font-size: 12px;
        margin: 0;
    }

    /* PAGINATION */

    .identity-pagination {
        padding: 15px 20px;
        border-top: 1px solid #edf1ee;
    }

    .identity-pagination .pagination {
        margin-bottom: 0;
    }

    /* ALERT */

    .identity-alert {
        border: 0;
        border-radius: 8px;
        font-size: 13px;
        padding: 13px 16px;
    }

    /* RESPONSIVE */

    @media (max-width: 767.98px) {
        .identity-page {
            padding: 15px;
        }

        .identity-heading h4 {
            font-size: 19px;
        }

        .identity-filter {
            padding: 15px;
        }

        .identity-table-header {
            padding: 15px;
        }

        .identity-table thead th,
        .identity-table tbody td {
            padding: 12px;
        }

        .identity-pagination {
            padding: 12px;
        }
    }
</style>

<div class="identity-page">

    {{-- HEADER --}}
    <div class="identity-header">
        <div class="identity-heading">
            <h4>
                <span class="heading-icon">
                    <i class="fas fa-id-card"></i>
                </span>
                Verifikasi Identitas
            </h4>
            <p>Kelola dan periksa dokumen identitas masyarakat.</p>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success identity-alert">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger identity-alert">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- FILTER --}}
    <div class="identity-filter">

        <div class="identity-filter-title">
            <i class="fas fa-filter mr-1"></i>
            Filter Data Verifikasi
        </div>

        <form action="{{ route('user.verifikasi.index') }}" method="GET">

            <div class="row align-items-end">

                <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
                    <label for="cari">Cari Data</label>
                    <input
                        type="text"
                        name="cari"
                        id="cari"
                        class="form-control"
                        placeholder="Cari nama atau NIK..."
                        value="{{ request('cari') }}"
                    >
                </div>

                <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                    <label for="status">Status Verifikasi</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>
                        <option value="terverifikasi" {{ request('status') == 'terverifikasi' ? 'selected' : '' }}>
                            Terverifikasi
                        </option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                    </select>
                </div>

                <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                    <label for="tanggal">Tanggal Pengajuan</label>
                    <input
                        type="date"
                        name="tanggal"
                        id="tanggal"
                        class="form-control"
                        value="{{ request('tanggal') }}"
                    >
                </div>

                <div class="col-lg-2 col-md-6">
                    <button type="submit" class="btn identity-btn identity-btn-primary btn-block mb-2">
                        <i class="fas fa-search mr-1"></i>
                        Cari
                    </button>

                    <a href="{{ route('user.verifikasi.index') }}"
                       class="btn identity-btn identity-btn-reset btn-block">
                        <i class="fas fa-undo mr-1"></i>
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- TABEL --}}
    <div class="identity-table-card">

        <div class="identity-table-header">
            <h5>
                <i class="fas fa-list-ul mr-2" style="color:#087a55;"></i>
                Daftar Pengajuan Identitas
            </h5>

            <span>
                Total data:
                <strong>{{ $verifikasiIdentitas->total() }}</strong>
            </span>
        </div>

        <div class="table-responsive">
            <table class="table identity-table">

                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th width="100">Foto KTP</th>
                        <th>Identitas KTP</th>
                        <th>Pengaju</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th width="110" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($verifikasiIdentitas as $index => $item)

                        <tr>
                            <td>
                                {{ $verifikasiIdentitas->firstItem() + $index }}
                            </td>

                            <td>
                                @if($item->fotoKtp)
                                    <a href="{{ asset('storage/' . $item->fotoKtp) }}"
                                       target="_blank"
                                       title="Lihat foto KTP">
                                        <img
                                            src="{{ asset('storage/' . $item->fotoKtp) }}"
                                            alt="Foto KTP"
                                            class="identity-photo"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';"
                                        >
                                        <span class="identity-photo-empty" style="display:none;">
                                            <i class="fas fa-image"></i>
                                        </span>
                                    </a>
                                @else
                                    <span class="identity-photo-empty">
                                        <i class="fas fa-image"></i>
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="identity-name">
                                    {{ $item->namaKtp ?: 'Belum terbaca' }}
                                </div>
                                <div class="identity-sub">
                                    NIK: {{ $item->nik ?: '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="identity-name">
                                    {{ $item->masyarakat->nama ?? '-' }}
                                </div>
                                <div class="identity-sub">
                                    {{ $item->masyarakat->noHp ?? 'Masyarakat' }}
                                </div>
                            </td>

                            <td>
                                {{ $item->created_at
                                    ? $item->created_at->format('d M Y')
                                    : '-' }}
                                <div class="identity-sub">
                                    {{ $item->created_at
                                        ? $item->created_at->format('H:i') . ' WIB'
                                        : '' }}
                                </div>
                            </td>

                            <td>
                                @if($item->status === 'menunggu')
                                    <span class="identity-status status-menunggu">
                                        <i class="fas fa-clock mr-1"></i>
                                        Menunggu
                                    </span>
                                @elseif($item->status === 'terverifikasi')
                                    <span class="identity-status status-terverifikasi">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Terverifikasi
                                    </span>
                                @elseif($item->status === 'ditolak')
                                    <span class="identity-status status-ditolak">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Ditolak
                                    </span>
                                @else
                                    <span class="identity-status status-menunggu">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('user.verifikasi.show', $item->id) }}"
                                   class="identity-detail-btn">
                                    <i class="fas fa-eye"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="identity-empty">
                                <i class="fas fa-folder-open d-block"></i>
                                <h6>Belum Ada Data Verifikasi</h6>
                                <p>Data pengajuan verifikasi identitas akan muncul di sini.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($verifikasiIdentitas->hasPages())
            <div class="identity-pagination">
                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <small class="text-muted mb-2 mb-md-0">
                        Menampilkan
                        {{ $verifikasiIdentitas->firstItem() ?? 0 }}
                        sampai
                        {{ $verifikasiIdentitas->lastItem() ?? 0 }}
                        dari
                        {{ $verifikasiIdentitas->total() }} data
                    </small>

                    {{ $verifikasiIdentitas->appends(request()->query())->links() }}

                </div>
            </div>
        @endif

    </div>

</div>

@endsection
