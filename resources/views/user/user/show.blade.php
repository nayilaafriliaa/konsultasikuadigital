
@extends('layouts.appuser')

@section('title', 'Detail User')

@section('content')

{{-- HEADER HALAMAN --}}
<div class="content-header detail-user-header">
    <div class="container-fluid">
        <div class="detail-user-heading">
            <div class="detail-user-heading-icon">
                <i class="fas fa-user-circle"></i>
            </div>

            <div>
                <h1>Detail User</h1>
                <p>Informasi lengkap akun administrator dan petugas KUA Konsultasi.</p>
            </div>
        </div>
    </div>
</div>

<section class="content detail-user-content">
    <div class="container-fluid">

        {{-- BREADCRUMB --}}
        <div class="detail-user-breadcrumb">
            <a href="{{ route('dashboard.admin') }}">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <i class="fas fa-chevron-right"></i>
            <a href="{{ route('user.user.index') }}">Data User</a>
            <i class="fas fa-chevron-right"></i>
            <span>Detail User</span>
        </div>

        <div class="row">

            {{-- KARTU PROFIL --}}
            <div class="col-lg-4">
                <div class="card detail-profile-card">

                    <div class="detail-profile-cover">
                        <div class="detail-profile-cover-pattern"></div>
                    </div>

                    <div class="card-body text-center">

                        <div class="detail-profile-photo">
                            <img
                                src="{{ $user->foto
                                    ? asset('fotoupload/user/' . basename($user->foto))
                                    : asset('dist/img/user2-160x160.jpg') }}"
                                alt="Foto {{ $user->nama }}"
                                onerror="this.src='{{ asset('dist/img/user2-160x160.jpg') }}'">
                        </div>

                        <h3 class="detail-profile-name">
                            {{ $user->nama }}
                        </h3>

                        <p class="detail-profile-username">
                            <i class="fas fa-at"></i>
                            {{ $user->username }}
                        </p>

                        <div class="detail-profile-badges">

                            @if($user->role == 'admin')
                                <span class="detail-badge badge-admin">
                                    <i class="fas fa-user-shield"></i>
                                    Administrator
                                </span>
                            @else
                                <span class="detail-badge badge-petugas">
                                    <i class="fas fa-user-tie"></i>
                                    Petugas
                                </span>
                            @endif

                            @if($user->status == 'aktif')
                                <span class="detail-badge badge-active">
                                    <i class="fas fa-check-circle"></i>
                                    Aktif
                                </span>
                            @else
                                <span class="detail-badge badge-inactive">
                                    <i class="fas fa-times-circle"></i>
                                    Nonaktif
                                </span>
                            @endif

                        </div>

                        <div class="detail-profile-divider"></div>

                        <div class="detail-profile-summary">
                            <div class="summary-icon">
                                <i class="fas fa-id-badge"></i>
                            </div>
                            <div>
                                <span>ID Pengguna</span>
                                <strong>#{{ $user->id }}</strong>
                            </div>
                        </div>

                        <div class="detail-profile-summary">
                            <div class="summary-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div>
                                <span>Bergabung Sejak</span>
                                <strong>
                                    {{ $user->created_at
                                        ? $user->created_at->translatedFormat('d F Y')
                                        : '-' }}
                                </strong>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- INFORMASI STATUS --}}
                <div class="detail-status-card">
                    <div class="detail-status-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>

                    <div>
                        <strong>Keamanan Akun</strong>
                        <p>
                            @if($user->status == 'aktif')
                                Akun ini berstatus aktif dan dapat digunakan sesuai hak aksesnya.
                            @else
                                Akun ini berstatus nonaktif dan tidak seharusnya digunakan untuk login.
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            {{-- DETAIL INFORMASI USER --}}
            <div class="col-lg-8">

                <div class="card detail-information-card">

                    <div class="card-header">
                        <div class="detail-card-title">
                            <div class="detail-card-icon">
                                <i class="fas fa-address-card"></i>
                            </div>

                            <div>
                                <h3>Informasi Pengguna</h3>
                                <p>Rincian identitas akun yang terdaftar dalam sistem.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="detail-section-label">
                            <i class="fas fa-user"></i>
                            IDENTITAS PENGGUNA
                        </div>

                        <div class="detail-information-grid">

                            <div class="detail-information-item">
                                <span>Nama Lengkap</span>
                                <strong>{{ $user->nama ?: '-' }}</strong>
                            </div>

                            <div class="detail-information-item">
                                <span>Username</span>
                                <strong>{{ $user->username ?: '-' }}</strong>
                            </div>

                            <div class="detail-information-item">
                                <span>ID Pengguna</span>
                                <strong>#{{ $user->id }}</strong>
                            </div>

                            <div class="detail-information-item">
                                <span>Jenis Akun</span>
                                <strong>
                                    {{ $user->role == 'admin' ? 'Administrator' : 'Petugas' }}
                                </strong>
                            </div>

                        </div>

                        <div class="detail-information-divider"></div>

                        <div class="detail-section-label">
                            <i class="fas fa-user-cog"></i>
                            HAK AKSES DAN STATUS
                        </div>

                        <div class="detail-information-grid">

                            <div class="detail-information-item">
                                <span>Role Pengguna</span>
                                <div>
                                    @if($user->role == 'admin')
                                        <span class="detail-badge badge-admin">
                                            <i class="fas fa-user-shield"></i>
                                            Administrator
                                        </span>
                                    @else
                                        <span class="detail-badge badge-petugas">
                                            <i class="fas fa-user-tie"></i>
                                            Petugas
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="detail-information-item">
                                <span>Status Akun</span>
                                <div>
                                    @if($user->status == 'aktif')
                                        <span class="detail-badge badge-active">
                                            <i class="fas fa-check-circle"></i>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="detail-badge badge-inactive">
                                            <i class="fas fa-times-circle"></i>
                                            Nonaktif
                                        </span>
                                    @endif
                                </div>
                            </div>

                        </div>

                        <div class="detail-information-divider"></div>

                        <div class="detail-section-label">
                            <i class="fas fa-clock"></i>
                            RIWAYAT AKUN
                        </div>

                        <div class="detail-information-grid">

                            <div class="detail-information-item">
                                <span>Tanggal Dibuat</span>
                                <strong>
                                    {{ $user->created_at
                                        ? $user->created_at->translatedFormat('d F Y, H:i')
                                        : '-' }}
                                </strong>
                            </div>

                            <div class="detail-information-item">
                                <span>Terakhir Diperbarui</span>
                                <strong>
                                    {{ $user->updated_at
                                        ? $user->updated_at->translatedFormat('d F Y, H:i')
                                        : '-' }}
                                </strong>
                            </div>

                        </div>

                    </div>
                </div>

                {{-- INFORMASI HAK AKSES --}}
                <div class="detail-access-card">

                    <div class="detail-access-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>

                    <div>
                        <strong>Informasi Hak Akses</strong>

                        @if($user->role == 'admin')
                            <p>
                                Pengguna ini memiliki peran Administrator yang digunakan
                                untuk mengelola data dan pengaturan sistem KUA Konsultasi.
                            </p>
                        @else
                            <p>
                                Pengguna ini memiliki peran Petugas yang digunakan
                                untuk menangani layanan konsultasi dan janji temu masyarakat.
                            </p>
                        @endif
                    </div>

                </div>

            </div>
        </div>

        {{-- TOMBOL AKSI --}}
        <div class="detail-user-actions">

            <a href="{{ route('user.user.index') }}" class="btn btn-light">
                <i class="fas fa-arrow-left mr-1"></i>
                Kembali
            </a>

            <div class="detail-user-actions-right">

                <form action="{{ route('user.user.destroy', $user->id) }}"
                      method="POST"
                      onsubmit="return confirm('Apakah kamu yakin ingin menghapus akun {{ $user->nama }}?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-outline-danger">
                        <i class="fas fa-trash-alt mr-1"></i>
                        Hapus User
                    </button>
                </form>

                <a href="{{ route('user.user.edit', $user->id) }}"
                   class="btn btn-success">
                    <i class="fas fa-edit mr-1"></i>
                    Edit User
                </a>

            </div>
        </div>

    </div>
</section>

@endsection

@push('styles')
<style>

/* HEADER */
.detail-user-header {
    padding: 23px 28px 16px !important;
}

.detail-user-header .container-fluid,
.detail-user-content .container-fluid {
    padding-left: 0;
    padding-right: 0;
}

.detail-user-heading {
    display: flex;
    align-items: center;
    gap: 13px;
}

.detail-user-heading-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #e4f3ec;
    color: #08744f;
    font-size: 18px;
    flex-shrink: 0;
}

.detail-user-heading h1 {
    margin: 0;
    color: #253b32;
    font-size: 21px;
    font-weight: 700;
}

.detail-user-heading p {
    margin: 5px 0 0;
    color: #89969a;
    font-size: 12px;
}

/* CONTENT */
.detail-user-content {
    padding: 0 28px 30px !important;
}

/* BREADCRUMB */
.detail-user-breadcrumb {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 19px;
    color: #a0aaa4;
    font-size: 11px;
}

.detail-user-breadcrumb a {
    color: #71877a;
    text-decoration: none;
}

.detail-user-breadcrumb a:hover {
    color: #087f58;
}

.detail-user-breadcrumb span {
    color: #087f58;
    font-weight: 600;
}

.detail-user-breadcrumb i {
    font-size: 9px;
}

/* PROFILE CARD */
.detail-profile-card {
    overflow: hidden;
    border: 1px solid #e2ebe4;
    border-radius: 11px;
    box-shadow: 0 3px 13px rgba(35,65,48,.04);
}

.detail-profile-cover {
    position: relative;
    height: 105px;
    overflow: hidden;
    background: linear-gradient(115deg, #08744f, #20a477);
}

.detail-profile-cover-pattern {
    position: absolute;
    width: 180px;
    height: 180px;
    top: -95px;
    right: -35px;
    border: 25px solid rgba(255,255,255,.08);
    border-radius: 50%;
}

.detail-profile-card .card-body {
    padding: 0 20px 22px;
}

.detail-profile-photo {
    width: 112px;
    height: 112px;
    padding: 5px;
    margin: -56px auto 13px;
    position: relative;
    border-radius: 50%;
    background: #fff;
    border: 1px solid #e3ece5;
}

.detail-profile-photo img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

.detail-profile-name {
    margin: 0;
    color: #293d33;
    font-size: 17px;
    font-weight: 700;
}

.detail-profile-username {
    margin: 6px 0 13px;
    color: #899a90;
    font-size: 11px;
}

.detail-profile-badges {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 7px;
}

.detail-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 10px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 700;
}

.badge-admin {
    color: #7851bd;
    background: #f0eaff;
}

.badge-petugas {
    color: #2874bd;
    background: #eaf3ff;
}

.badge-active {
    color: #16845c;
    background: #e5f6ed;
}

.badge-inactive {
    color: #c14b4b;
    background: #fff0f0;
}

.detail-profile-divider {
    height: 1px;
    margin: 20px 0 14px;
    background: #edf1ed;
}

.detail-profile-summary {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 9px 0;
    text-align: left;
}

.summary-icon {
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #eff7f1;
    color: #16845c;
    font-size: 13px;
}

.detail-profile-summary span {
    display: block;
    margin-bottom: 3px;
    color: #9aa59e;
    font-size: 10px;
}

.detail-profile-summary strong {
    color: #405247;
    font-size: 11px;
    font-weight: 700;
}

/* STATUS CARD */
.detail-status-card,
.detail-access-card {
    display: flex;
    gap: 12px;
    padding: 15px;
    margin-bottom: 15px;
    border: 1px solid #dcece2;
    border-radius: 9px;
    background: #f3f9f5;
}

.detail-status-icon,
.detail-access-icon {
    color: #16845c;
    font-size: 17px;
    padding-top: 2px;
}

.detail-status-card strong,
.detail-access-card strong {
    display: block;
    margin-bottom: 5px;
    color: #426451;
    font-size: 11px;
}

.detail-status-card p,
.detail-access-card p {
    margin: 0;
    color: #809489;
    font-size: 10px;
    line-height: 1.7;
}

/* INFORMATION CARD */
.detail-information-card {
    margin-bottom: 15px;
    border: 1px solid #e2ebe4;
    border-radius: 11px;
    box-shadow: 0 3px 13px rgba(35,65,48,.04);
    overflow: hidden;
}

.detail-information-card .card-header {
    padding: 16px 19px;
    background: #fff;
    border-bottom: 1px solid #e8eee9;
}

.detail-card-title {
    display: flex;
    align-items: center;
    gap: 11px;
}

.detail-card-icon {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    color: #13835d;
    background: #eef7f1;
    font-size: 14px;
}

.detail-card-title h3 {
    margin: 0;
    color: #293d33;
    font-size: 14px;
    font-weight: 700;
}

.detail-card-title p {
    margin: 4px 0 0;
    color: #929d9a;
    font-size: 10px;
}

.detail-information-card .card-body {
    padding: 21px;
}

.detail-section-label {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 17px;
    color: #71877a;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .7px;
}

.detail-section-label i {
    color: #15966c;
    font-size: 12px;
}

.detail-information-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px 25px;
}

.detail-information-item span {
    display: block;
    margin-bottom: 7px;
    color: #99a49d;
    font-size: 10px;
}

.detail-information-item strong {
    color: #354a3d;
    font-size: 12px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.detail-information-divider {
    height: 1px;
    margin: 22px 0;
    background: #edf1ed;
}

/* ACTIONS */
.detail-user-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 15px 0 5px;
}

.detail-user-actions-right {
    display: flex;
    align-items: center;
    gap: 8px;
}

.detail-user-actions .btn {
    padding: 9px 15px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
}

.detail-user-actions .btn-success {
    border: none;
    background: #087f58;
}

.detail-user-actions .btn-success:hover {
    background: #066b49;
}

.detail-user-actions .btn-light {
    border: 1px solid #e0e9e2;
    color: #62736a;
    background: #fff;
}

/* RESPONSIVE */
@media (max-width: 991.98px) {
    .detail-profile-card {
        margin-bottom: 15px;
    }
}

@media (max-width: 767.98px) {
    .detail-user-header {
        padding: 18px 16px 14px !important;
    }

    .detail-user-content {
        padding: 0 16px 20px !important;
    }

    .detail-information-grid {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .detail-user-actions {
        align-items: stretch;
        flex-direction: column;
    }

    .detail-user-actions-right {
        justify-content: flex-end;
    }

    .detail-user-actions .btn {
        padding: 9px 11px;
    }
}

</style>
@endpush
