@extends('layouts.appuser')

@section('title', 'Data Masyarakat')

@section('content')

<div class="content-header masyarakat-header">
    <div class="container-fluid">
        <div class="masyarakat-heading">
            <div class="masyarakat-heading-icon">
                <i class="fas fa-users"></i>
            </div>

            <div>
                <h1>Data Masyarakat</h1>
                <p>Kelola data akun masyarakat KUA Konsultasi.</p>
            </div>
        </div>
    </div>
</div>

<section class="content masyarakat-content">
    <div class="container-fluid">

        {{-- STATISTIK --}}
        <div class="row">

            <div class="col-xl-3 col-md-6">
                <div class="masyarakat-stat-card">
                    <div class="stat-icon stat-green">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <span>Total Masyarakat</span>
                        <h3>{{ number_format($jumlahData) }}</h3>
                        <small>Seluruh akun masyarakat</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="masyarakat-stat-card">
                    <div class="stat-icon stat-orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <span>Menunggu Persetujuan</span>
                        <h3>{{ number_format($jumlahPending) }}</h3>
                        <small>Akun belum diverifikasi</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="masyarakat-stat-card">
                    <div class="stat-icon stat-blue">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-info">
                        <span>Disetujui</span>
                        <h3>{{ number_format($jumlahDisetujui) }}</h3>
                        <small>Akun telah disetujui</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="masyarakat-stat-card">
                    <div class="stat-icon stat-red">
                        <i class="fas fa-user-times"></i>
                    </div>
                    <div class="stat-info">
                        <span>Ditolak</span>
                        <h3>{{ number_format($jumlahDitolak) }}</h3>
                        <small>Akun tidak disetujui</small>
                    </div>
                </div>
            </div>

        </div>

        {{-- ALERT --}}
        @if(session('success'))
        <div class="alert alert-success masyarakat-alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger masyarakat-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
        @endif

        {{-- CARD DATA --}}
        <div class="card masyarakat-card">

            <div class="card-header">
                <div class="masyarakat-card-heading">
                    <div>
                        <h3>
                            <i class="fas fa-list-ul mr-2"></i>
                            Daftar Masyarakat
                        </h3>
                        <p>Informasi seluruh akun masyarakat yang terdaftar.</p>
                    </div>

                    <a href="{{ route('user.masyarakat.create') }}"
                        class="btn btn-success btn-tambah-masyarakat">
                        <i class="fas fa-plus mr-1"></i>
                        Tambah Masyarakat
                    </a>
                </div>
            </div>

            <div class="card-body">

                {{-- FILTER DAN PENCARIAN --}}
                <form action="{{ route('user.masyarakat.index') }}"
                    method="GET"
                    class="masyarakat-filter-form">

                    <div class="row align-items-end">

                        <div class="col-lg-5 col-md-6">
                            <div class="form-group">
                                <label for="cari">Pencarian</label>

                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fas fa-search"></i>
                                        </span>
                                    </div>

                                    <input type="text"
                                        name="cari"
                                        id="cari"
                                        class="form-control"
                                        value="{{ request('cari') }}"
                                        placeholder="Nama, username, email, atau nomor HP...">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4">
                            <div class="form-group">
                                <label for="status">Status Akun</label>

                                <select name="status"
                                    id="status"
                                    class="form-control">
                                    <option value="">Semua Status</option>

                                    <option value="pending"
                                        {{ request('status') == 'pending' ? 'selected' : '' }}>
                                        Menunggu Persetujuan
                                    </option>

                                    <option value="disetujui"
                                        {{ request('status') == 'disetujui' ? 'selected' : '' }}>
                                        Disetujui
                                    </option>

                                    <option value="ditolak"
                                        {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                                        Ditolak
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-2">
                            <div class="form-group masyarakat-filter-actions">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-filter mr-1"></i>
                                    Filter
                                </button>

                                <a href="{{ route('user.masyarakat.index') }}"
                                    class="btn btn-light">
                                    <i class="fas fa-sync-alt mr-1"></i>
                                    Reset
                                </a>
                            </div>
                        </div>

                    </div>
                </form>

                {{-- INFORMASI JUMLAH --}}
                <div class="masyarakat-table-info">
                    <span>
                        Menampilkan
                        <strong>{{ $masyarakats->firstItem() ?? 0 }}</strong>
                        -
                        <strong>{{ $masyarakats->lastItem() ?? 0 }}</strong>
                        dari
                        <strong>{{ $masyarakats->total() }}</strong>
                        data masyarakat
                    </span>
                </div>

                {{-- TABEL --}}
                <div class="table-responsive">
                    <table class="table masyarakat-table">

                        <thead>
                            <tr>
                                <th width="55">No.</th>
                                <th width="250">Masyarakat</th>
                                <th>Informasi Kontak</th>
                                <th width="150">Status Akun</th>
                                <th width="145">Terdaftar</th>
                                <th width="230" class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($masyarakats as $index => $masyarakat)

                            <tr>
                                <td class="text-muted">
                                    {{ $masyarakats->firstItem() + $index }}
                                </td>

                                {{-- IDENTITAS --}}
                                <td>
                                    <div class="masyarakat-identity">

                                        <div class="masyarakat-avatar">
                                            @if($masyarakat->foto)
                                            <img
                                                src="{{ asset('fotoupload/masyarakat/' . basename($masyarakat->foto)) }}"
                                                alt="{{ $masyarakat->nama }}"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                            <div class="avatar-fallback" style="display:none;">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            @else
                                            <div class="avatar-fallback">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            @endif
                                        </div>

                                        <div class="masyarakat-identity-info">
                                            <strong>{{ $masyarakat->nama }}</strong>
                                            <span>
                                                <i class="fas fa-at mr-1"></i>
                                                {{ $masyarakat->username }}
                                            </span>
                                        </div>

                                    </div>
                                </td>

                                {{-- KONTAK --}}
                                <td>
                                    <div class="masyarakat-contact">

                                        <span>
                                            <i class="fas fa-envelope"></i>
                                            {{ $masyarakat->email ?: 'Belum diisi' }}
                                        </span>

                                        <span>
                                            <i class="fas fa-phone-alt"></i>
                                            {{ $masyarakat->noHp ?: 'Belum diisi' }}
                                        </span>

                                    </div>
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if($masyarakat->status == 'pending')
                                    <span class="status-badge status-pending">
                                        <i class="fas fa-clock"></i>
                                        Pending
                                    </span>

                                    @elseif($masyarakat->status == 'disetujui')
                                    <span class="status-badge status-approved">
                                        <i class="fas fa-check-circle"></i>
                                        Disetujui
                                    </span>

                                    @elseif($masyarakat->status == 'ditolak')
                                    <span class="status-badge status-rejected">
                                        <i class="fas fa-times-circle"></i>
                                        Ditolak
                                    </span>
                                    @endif
                                </td>

                                {{-- TANGGAL --}}
                                <td>
                                    <div class="masyarakat-date">
                                        <strong>
                                            {{ $masyarakat->created_at
                                                    ? $masyarakat->created_at->format('d M Y')
                                                    : '-' }}
                                        </strong>
                                        <span>
                                            {{ $masyarakat->created_at
                                                    ? $masyarakat->created_at->format('H:i')
                                                    : '' }}
                                        </span>
                                    </div>
                                </td>

                                {{-- AKSI --}}
                                <td>
                                    <div class="masyarakat-actions">

                                        {{-- DETAIL --}}
                                        <a href="{{ route('user.masyarakat.show', $masyarakat->id) }}"
                                            class="action-btn action-detail"
                                            title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        {{-- EDIT --}}
                                        <a href="{{ route('user.masyarakat.edit', $masyarakat->id) }}"
                                            class="action-btn action-edit"
                                            title="Edit Data">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        {{-- SETUJUI --}}
                                        @if($masyarakat->status != 'disetujui')
                                        <form
                                            action="{{ route('user.masyarakat.setujui', $masyarakat->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menyetujui akun masyarakat ini?')">
                                            @csrf

                                            <button
                                                type="submit"
                                                class="action-btn action-approve"
                                                title="Setujui Akun">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        @endif

                                        {{-- TOLAK --}}
                                        @if($masyarakat->status != 'ditolak')
                                        <form
                                            action="{{ route('user.masyarakat.tolak', $masyarakat->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menolak akun masyarakat ini?')">
                                            @csrf

                                            <button
                                                type="submit"
                                                class="action-btn action-reject"
                                                title="Tolak Akun">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                        @endif

                                        {{-- KEMBALIKAN KE PENDING --}}
                                        @if($masyarakat->status != 'pending')
                                        <form
                                            action="{{ route('user.masyarakat.pending', $masyarakat->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Kembalikan status akun menjadi pending?')">
                                            @csrf

                                            <button
                                                type="submit"
                                                class="action-btn action-pending"
                                                title="Kembalikan ke Pending">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        </form>
                                        @endif

                                        {{-- HAPUS --}}
                                        <form action="{{ route('user.masyarakat.destroy', $masyarakat->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus data masyarakat ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="action-btn action-delete"
                                                title="Hapus Data">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                            @empty

                            <tr>
                                <td colspan="6">
                                    <div class="masyarakat-empty">
                                        <div class="empty-icon">
                                            <i class="fas fa-users"></i>
                                        </div>

                                        <h5>Data Masyarakat Belum Tersedia</h5>

                                        <p>
                                            Belum ada data yang sesuai dengan pencarian atau filter kamu.
                                        </p>

                                        <a href="{{ route('user.masyarakat.create') }}"
                                            class="btn btn-success btn-sm">
                                            <i class="fas fa-plus mr-1"></i>
                                            Tambah Masyarakat
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

                {{-- PAGINATION --}}
                @if($masyarakats->hasPages())
                <div class="masyarakat-pagination">
                    {{ $masyarakats->links() }}
                </div>
                @endif

            </div>
        </div>

    </div>
</section>

@endsection

@push('styles')
<style>
    /* HEADER */
    .masyarakat-header {
        padding: 23px 28px 18px !important;
    }

    .masyarakat-content {
        padding: 0 28px 30px !important;
    }

    .masyarakat-header .container-fluid,
    .masyarakat-content .container-fluid {
        padding-left: 0;
        padding-right: 0;
    }

    .masyarakat-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .masyarakat-heading-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #e4f3ec;
        color: #08744f;
        font-size: 18px;
    }

    .masyarakat-heading h1 {
        margin: 0;
        color: #253b32;
        font-size: 21px;
        font-weight: 700;
    }

    .masyarakat-heading p {
        margin: 5px 0 0;
        color: #89969a;
        font-size: 12px;
    }

    /* STATISTIK */
    .masyarakat-stat-card {
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 112px;
        margin-bottom: 18px;
        padding: 18px;
        border: 1px solid #e5ece7;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(35, 65, 48, .035);
        transition: .2s ease;
    }

    .masyarakat-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 18px rgba(35, 65, 48, .07);
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        font-size: 17px;
    }

    .stat-green {
        color: #087f58;
        background: #e5f4eb;
    }

    .stat-orange {
        color: #d58a19;
        background: #fff4df;
    }

    .stat-blue {
        color: #367db7;
        background: #eaf3fb;
    }

    .stat-red {
        color: #cf5a5a;
        background: #fff0ef;
    }

    .stat-info span {
        display: block;
        color: #87948c;
        font-size: 10px;
        font-weight: 600;
    }

    .stat-info h3 {
        margin: 4px 0;
        color: #2b4035;
        font-size: 24px;
        font-weight: 700;
    }

    .stat-info small {
        color: #a0aaa3;
        font-size: 9px;
    }

    /* ALERT */
    .masyarakat-alert {
        border: none;
        border-radius: 8px;
        font-size: 12px;
    }

    /* CARD */
    .masyarakat-card {
        border: 1px solid #e1eae4;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(35, 65, 48, .035);
        overflow: hidden;
    }

    .masyarakat-card>.card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e8eee9;
        background: #fff;
    }

    .masyarakat-card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .masyarakat-card-heading h3 {
        margin: 0;
        color: #2d4236;
        font-size: 14px;
        font-weight: 700;
    }

    .masyarakat-card-heading h3 i {
        color: #13835d;
    }

    .masyarakat-card-heading p {
        margin: 5px 0 0;
        color: #9aa49e;
        font-size: 10px;
    }

    .btn-tambah-masyarakat {
        padding: 9px 14px;
        border: none;
        border-radius: 6px;
        background: #087f58;
        font-size: 11px;
        font-weight: 600;
    }

    .masyarakat-card .card-body {
        padding: 20px;
    }

    /* FILTER */
    .masyarakat-filter-form {
        padding: 15px;
        margin-bottom: 19px;
        border: 1px solid #e8eee9;
        border-radius: 8px;
        background: #f9fbf9;
    }

    .masyarakat-filter-form .form-group {
        margin-bottom: 0;
    }

    .masyarakat-filter-form label {
        display: block;
        margin-bottom: 7px;
        color: #526359;
        font-size: 10px;
        font-weight: 700;
    }

    .masyarakat-filter-form .form-control {
        height: 37px;
        border: 1px solid #dce7df;
        border-radius: 6px;
        color: #45574c;
        font-size: 11px;
        box-shadow: none;
    }

    .masyarakat-filter-form .form-control:focus {
        border-color: #15966c;
        box-shadow: 0 0 0 3px rgba(21, 150, 108, .08);
    }

    .masyarakat-filter-form .input-group-text {
        border-color: #dce7df;
        background: #fff;
        color: #91a197;
        font-size: 11px;
    }

    .masyarakat-filter-actions {
        display: flex;
        gap: 7px;
    }

    .masyarakat-filter-actions .btn {
        height: 37px;
        padding: 0 13px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 600;
    }

    /* INFO TABEL */
    .masyarakat-table-info {
        margin-bottom: 12px;
        color: #929e96;
        font-size: 10px;
    }

    .masyarakat-table-info strong {
        color: #43584b;
    }

    /* TABLE */
    .masyarakat-table {
        margin-bottom: 0;
        min-width: 850px;
    }

    .masyarakat-table thead th {
        padding: 13px 11px;
        border-top: 1px solid #e9efea;
        border-bottom: 1px solid #e9efea;
        background: #f7faf8;
        color: #718078;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
        vertical-align: middle;
    }

    .masyarakat-table tbody td {
        padding: 13px 11px;
        border-top: 1px solid #edf1ed;
        color: #66766d;
        font-size: 10px;
        vertical-align: middle;
    }

    .masyarakat-table tbody tr:hover {
        background: #fbfdfb;
    }

    /* IDENTITAS */
    .masyarakat-identity {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .masyarakat-avatar {
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        overflow: hidden;
        border: 1px solid #e1eae4;
        border-radius: 50%;
        background: #edf5ef;
    }

    .masyarakat-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar-fallback {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #13835d;
        font-size: 15px;
    }

    .masyarakat-identity-info strong {
        display: block;
        max-width: 175px;
        overflow: hidden;
        color: #34483b;
        font-size: 11px;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .masyarakat-identity-info span {
        display: block;
        margin-top: 4px;
        color: #99a49c;
        font-size: 9px;
    }

    /* KONTAK */
    .masyarakat-contact span {
        display: block;
        margin: 4px 0;
        color: #687a6e;
        font-size: 10px;
    }

    .masyarakat-contact i {
        width: 15px;
        color: #9aada0;
    }

    /* STATUS */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 5px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        color: #bd811d;
        background: #fff4df;
    }

    .status-approved {
        color: #12815b;
        background: #e5f5eb;
    }

    .status-rejected {
        color: #c34e4e;
        background: #fff0ef;
    }

    /* TANGGAL */
    .masyarakat-date strong {
        display: block;
        color: #53665a;
        font-size: 10px;
    }

    .masyarakat-date span {
        display: block;
        margin-top: 3px;
        color: #a0aaa3;
        font-size: 9px;
    }

    /* ACTION */
    .masyarakat-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px;
    }

    .action-btn {
        width: 29px;
        height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: none;
        border-radius: 6px;
        font-size: 10px;
        text-decoration: none !important;
        cursor: pointer;
        transition: .2s ease;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        filter: brightness(.95);
    }

    .action-detail {
        color: #397eb7;
        background: #eaf3fb;
    }

    .action-edit {
        color: #bc8b27;
        background: #fff5df;
    }

    .action-approve {
        color: #13835d;
        background: #e5f5eb;
    }

    .action-reject {
        color: #c34e4e;
        background: #fff0ef;
    }

    .action-pending {
        color: #8c79b8;
        background: #f1edfa;
    }

    .action-delete {
        color: #c34e4e;
        background: #fff0ef;
    }

    /* EMPTY */
    .masyarakat-empty {
        padding: 45px 15px;
        text-align: center;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #edf6f0;
        color: #16845e;
        font-size: 24px;
    }

    .masyarakat-empty h5 {
        margin-bottom: 7px;
        color: #3b5043;
        font-size: 13px;
        font-weight: 700;
    }

    .masyarakat-empty p {
        color: #98a49c;
        font-size: 10px;
    }

    .masyarakat-empty .btn {
        padding: 7px 12px;
        border-radius: 6px;
        font-size: 10px;
    }

    /* PAGINATION */
    .masyarakat-pagination {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
    }

    .masyarakat-pagination .pagination {
        margin-bottom: 0;
    }

    .masyarakat-pagination .page-link {
        color: #16835d;
        border-color: #e5ece7;
        font-size: 10px;
    }

    .masyarakat-pagination .page-item.active .page-link {
        border-color: #087f58;
        background: #087f58;
        color: #fff;
    }

    @media (max-width: 767.98px) {
        .masyarakat-header {
            padding: 18px 16px 14px !important;
        }

        .masyarakat-content {
            padding: 0 16px 20px !important;
        }

        .masyarakat-card .card-body {
            padding: 14px;
        }

        .masyarakat-card-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .masyarakat-filter-actions {
            margin-top: 12px;
        }

        .masyarakat-stat-card {
            min-height: 95px;
        }
    }
</style>
@endpush