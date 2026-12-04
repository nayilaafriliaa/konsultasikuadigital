
@extends('layouts.appuser')

@section('title', 'Data User')

@section('content')

<div class="content-header user-page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-7">
                <div class="user-heading">
                    <div class="user-heading-icon">
                        <i class="fas fa-users-cog"></i>
                    </div>

                    <div>
                        <h1>Data User</h1>
                        <p>Kelola akun administrator dan petugas KUA Konsultasi.</p>
                    </div>
                </div>
            </div>

            <div class="col-sm-5 text-sm-right mt-3 mt-sm-0">
                <a href="{{ route('user.user.create') }}"
                   class="btn btn-success btn-add-user">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah User
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content user-page-content">
    <div class="container-fluid">

        {{-- ALERT --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show user-alert">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show user-alert">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        {{-- CARD DATA USER --}}
        <div class="card user-data-card">

            {{-- CARD HEADER --}}
            <div class="card-header">
                <div class="user-card-title">
                    <div class="user-card-icon">
                        <i class="fas fa-list-ul"></i>
                    </div>

                    <div>
                        <h3 class="card-title">Daftar User</h3>
                        <span>Data akun administrator dan petugas yang terdaftar.</span>
                    </div>
                </div>
            </div>

            {{-- SEARCH --}}
            <div class="user-filter-area">
                <form action="{{ route('user.user.index') }}"
                      method="GET">

                    <div class="row align-items-center">

                        <div class="col-lg-6 col-md-8">
                            <div class="user-search-box">
                                <i class="fas fa-search"></i>

                                <input
                                    type="text"
                                    name="cari"
                                    value="{{ request('cari') }}"
                                    placeholder="Cari nama atau username..."
                                    autocomplete="off">
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-4 mt-2 mt-md-0 text-md-right">

                            <button type="submit"
                                    class="btn btn-success btn-search-user">
                                <i class="fas fa-search mr-1"></i>
                                Cari
                            </button>

                            @if(request()->filled('cari'))
                                <a href="{{ route('user.user.index') }}"
                                   class="btn btn-light btn-reset-user">
                                    <i class="fas fa-sync-alt mr-1"></i>
                                    Reset
                                </a>
                            @endif

                        </div>

                    </div>
                </form>
            </div>

            {{-- TABLE --}}
            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table table-hover user-table mb-0">

                        <thead>
                            <tr>
                                <th width="75" class="text-center">No.</th>
                                <th>Profil User</th>
                                <th width="150">Role</th>
                                <th width="130">Status</th>
                                <th width="155">Tanggal Daftar</th>
                                <th width="145" class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($users as $user)

                                <tr>

                                    {{-- NOMOR --}}
                                    <td class="text-center">
                                        <span class="user-number">
                                            {{ $users->firstItem() + $loop->index }}
                                        </span>
                                    </td>

                                    {{-- PROFIL --}}
                                    <td>
                                        <div class="user-profile-cell">

                                            @if($user->foto)
                                                <img
                                                    src="{{ asset('fotoupload/user/' . basename($user->foto)) }}"
                                                    alt="Foto {{ $user->nama }}"
                                                    class="user-avatar"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                                <div class="user-avatar-placeholder" style="display:none;">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                            @else
                                                <div class="user-avatar-placeholder">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                            @endif

                                            <div class="user-profile-info">
                                                <span class="user-profile-name">
                                                    {{ $user->nama }}
                                                </span>

                                                <span class="user-profile-username">
                                                    <i class="fas fa-at"></i>
                                                    {{ $user->username }}
                                                </span>
                                            </div>

                                        </div>
                                    </td>

                                    {{-- ROLE --}}
                                    <td>
                                        @if($user->role === 'admin')
                                            <span class="user-role-badge role-admin">
                                                <i class="fas fa-user-shield"></i>
                                                Administrator
                                            </span>
                                        @else
                                            <span class="user-role-badge role-petugas">
                                                <i class="fas fa-user-tie"></i>
                                                Petugas
                                            </span>
                                        @endif
                                    </td>

                                    {{-- STATUS --}}
                                    <td>
                                        @if($user->status === 'aktif')
                                            <span class="user-status-badge status-active">
                                                <i class="fas fa-circle"></i>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="user-status-badge status-inactive">
                                                <i class="fas fa-circle"></i>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    {{-- TANGGAL --}}
                                    <td>
                                        <div class="user-date">
                                            <span>
                                                {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                                            </span>

                                            <small>
                                                {{ $user->created_at ? $user->created_at->format('H:i') . ' WIB' : '' }}
                                            </small>
                                        </div>
                                    </td>

                                    {{-- AKSI --}}
                                    <td>
                                        <div class="user-action-group">

                                            <a href="{{ route('user.user.show', $user->id) }}"
                                               class="btn-user-action action-detail"
                                               title="Detail User">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('user.user.edit', $user->id) }}"
                                               class="btn-user-action action-edit"
                                               title="Edit User">
                                                <i class="fas fa-pen"></i>
                                            </a>

                                            <form action="{{ route('user.user.destroy', $user->id) }}"
                                                  method="POST"
                                                  class="form-delete-user"
                                                  onsubmit="return confirm('Apakah kamu yakin ingin menghapus user {{ addslashes($user->nama) }}?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn-user-action action-delete"
                                                        title="Hapus User">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6">
                                        <div class="user-empty-state">
                                            <div class="empty-icon">
                                                <i class="fas fa-users"></i>
                                            </div>

                                            <h5>Data User Belum Ditemukan</h5>

                                            <p>
                                                Belum ada data user yang tersedia
                                                atau pencarian tidak menemukan hasil.
                                            </p>

                                            @if(request()->filled('cari'))
                                                <a href="{{ route('user.user.index') }}"
                                                   class="btn btn-sm btn-outline-success">
                                                    Tampilkan Semua User
                                                </a>
                                            @else
                                                <a href="{{ route('user.user.create') }}"
                                                   class="btn btn-sm btn-success">
                                                    <i class="fas fa-plus mr-1"></i>
                                                    Tambah User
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
            @if($users->count() > 0)
                <div class="card-footer user-table-footer">

                    <div class="user-pagination-info">
                        Menampilkan
                        <strong>{{ $users->firstItem() }}</strong>
                        sampai
                        <strong>{{ $users->lastItem() }}</strong>
                        dari
                        <strong>{{ $users->total() }}</strong>
                        user
                    </div>

                    <div class="user-pagination">
                        {{ $users->appends(request()->query())->links('pagination::bootstrap-4') }}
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
   USER MANAGEMENT - ADMINLTE STYLE
===================================================== */

.user-page-header {
    padding: 23px 28px 18px !important;
}

.user-page-content {
    padding: 0 28px 30px !important;
}

.user-page-header .container-fluid,
.user-page-content .container-fluid {
    padding-left: 0;
    padding-right: 0;
}

/* HEADING */

.user-heading {
    display: flex;
    align-items: center;
    gap: 13px;
}

.user-heading-icon {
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

.user-heading h1 {
    margin: 0;
    color: #253b32;
    font-size: 21px;
    font-weight: 700;
}

.user-heading p {
    margin: 5px 0 0;
    color: #89969a;
    font-size: 12px;
}

/* BUTTON TAMBAH */

.btn-add-user {
    padding: 10px 17px;
    border: none;
    border-radius: 7px;
    background: #087f58;
    box-shadow: 0 3px 8px rgba(8, 127, 88, .16);
    font-size: 12px;
    font-weight: 600;
    transition: .2s ease;
}

.btn-add-user:hover {
    background: #066b49;
    transform: translateY(-1px);
}

/* ALERT */

.user-alert {
    margin-bottom: 17px;
    border: none;
    border-radius: 8px;
    font-size: 12px;
}

/* CARD */

.user-data-card {
    overflow: hidden;
    margin-bottom: 0;
    border: 1px solid #e1eae4;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 3px 12px rgba(35, 65, 48, .035);
}

.user-data-card .card-header {
    display: flex;
    align-items: center;
    min-height: 75px;
    padding: 15px 19px;
    border-bottom: 1px solid #e8eee9;
    background: #fff;
}

.user-card-title {
    display: flex;
    align-items: center;
    gap: 11px;
}

.user-card-icon {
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

.user-card-title .card-title {
    display: block;
    float: none;
    margin: 0;
    color: #293d33;
    font-size: 14px;
    font-weight: 700;
}

.user-card-title span {
    display: block;
    margin-top: 4px;
    color: #929d9a;
    font-size: 11px;
}

/* FILTER */

.user-filter-area {
    padding: 14px 19px;
    border-bottom: 1px solid #e9efeb;
    background: #fcfdfc;
}

.user-search-box {
    position: relative;
}

.user-search-box > i {
    position: absolute;
    top: 50%;
    left: 13px;
    color: #8ca09a;
    font-size: 12px;
    transform: translateY(-50%);
}

.user-search-box input {
    width: 100%;
    height: 38px;
    padding: 8px 13px 8px 36px;
    outline: none;
    border: 1px solid #dce7df;
    border-radius: 7px;
    background: #fff;
    color: #35463e;
    font-size: 12px;
    transition: .2s ease;
}

.user-search-box input:focus {
    border-color: #15966c;
    box-shadow: 0 0 0 3px rgba(21, 150, 108, .09);
}

.user-search-box input::placeholder {
    color: #a4afaa;
}

.btn-search-user {
    height: 37px;
    padding: 0 16px;
    border: none;
    border-radius: 6px;
    background: #087f58;
    font-size: 11px;
    font-weight: 600;
}

.btn-reset-user {
    height: 37px;
    padding: 9px 13px;
    border: 1px solid #e0e7e2;
    border-radius: 6px;
    color: #66766d;
    font-size: 11px;
}

/* TABLE */

.user-table {
    min-width: 850px;
    border-collapse: separate;
    border-spacing: 0;
}

.user-table thead th {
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

.user-table tbody td {
    height: 65px;
    padding: 11px 14px;
    border-top: none;
    border-bottom: 1px solid #edf1ed;
    color: #52635a;
    font-size: 11px;
    vertical-align: middle;
}

.user-table tbody tr:last-child td {
    border-bottom: none;
}

.user-table tbody tr {
    transition: background .18s ease;
}

.user-table tbody tr:hover {
    background: #fbfdfb;
}

/* NOMOR */

.user-number {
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

/* PROFIL */

.user-profile-cell {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 180px;
}

.user-avatar,
.user-avatar-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 37px;
    height: 37px;
    flex-shrink: 0;
    border: 1px solid #dce9df;
    border-radius: 8px;
    object-fit: cover;
    background: #edf6ef;
    color: #12835d;
    font-size: 14px;
}

.user-profile-info {
    display: flex;
    flex-direction: column;
    min-width: 0;
    gap: 4px;
}

.user-profile-name {
    color: #34473b;
    font-size: 11px;
    font-weight: 700;
}

.user-profile-username {
    color: #91a099;
    font-size: 10px;
}

/* ROLE */

.user-role-badge,
.user-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 9px;
    border-radius: 5px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

.role-admin {
    background: #f0eaff;
    color: #7951bd;
}

.role-petugas {
    background: #eaf2ff;
    color: #3974bd;
}

/* STATUS */

.status-active {
    background: #e6f6ed;
    color: #188653;
}

.status-inactive {
    background: #fff0ee;
    color: #d36b5d;
}

.user-status-badge i {
    font-size: 6px;
}

/* TANGGAL */

.user-date {
    display: flex;
    flex-direction: column;
    gap: 4px;
    color: #5c6d62;
    font-size: 10px;
    font-weight: 600;
}

.user-date small {
    color: #a0aaa4;
    font-size: 9px;
    font-weight: 400;
}

/* AKSI */

.user-action-group {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.form-delete-user {
    display: inline-flex;
    margin: 0;
}

.btn-user-action {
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

.action-edit {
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

.action-edit:hover {
    background: #b78a32;
    color: #fff;
}

.action-delete:hover {
    background: #d36b62;
    color: #fff;
}

/* EMPTY STATE */

.user-empty-state {
    padding: 48px 15px;
    text-align: center;
}

.empty-icon {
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

.user-empty-state h5 {
    margin-bottom: 7px;
    color: #3b5144;
    font-size: 14px;
    font-weight: 700;
}

.user-empty-state p {
    margin-bottom: 15px;
    color: #929e96;
    font-size: 11px;
}

/* FOOTER */

.user-table-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 12px 18px;
    border-top: 1px solid #edf1ed;
    background: #fff;
}

.user-pagination-info {
    color: #89978e;
    font-size: 10px;
}

.user-pagination-info strong {
    color: #4b6556;
}

.user-pagination {
    margin-left: auto;
}

.user-pagination nav {
    margin: 0;
}

.user-pagination .pagination {
    margin: 0;
}

.user-pagination .page-link {
    padding: 6px 10px;
    border-color: #e4ebe5;
    color: #478164;
    font-size: 10px;
}

.user-pagination .page-item.active .page-link {
    border-color: #087f58;
    background: #087f58;
    color: #fff;
}

/* RESPONSIVE */

@media (max-width: 767.98px) {

    .user-page-header {
        padding: 18px 16px 14px !important;
    }

    .user-page-content {
        padding: 0 16px 20px !important;
    }

    .user-heading h1 {
        font-size: 18px;
    }

    .user-data-card .card-header {
        padding: 13px;
    }

    .user-filter-area {
        padding: 13px;
    }

    .user-table-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .user-pagination {
        margin-left: 0;
    }
}

</style>
@endpush
