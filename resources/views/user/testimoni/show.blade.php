
@extends('layouts.appuser')

@section('title', 'Detail Testimoni')

@section('content')
<div class="content-header testimoni-show-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h1 class="testimoni-show-title">
                    <i class="fas fa-comments"></i>
                    Detail Testimoni
                </h1>
                <p class="testimoni-show-subtitle">
                    Informasi lengkap testimoni yang diberikan oleh masyarakat.
                </p>
            </div>

            <a href="{{ route('user.testimoni.index') }}" class="btn btn-back-testimoni">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>
</div>

<section class="content testimoni-show-content">
    <div class="container-fluid">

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

        <div class="row">

            {{-- DETAIL TESTIMONI --}}
            <div class="col-lg-8">
                <div class="card testimoni-detail-card">
                    <div class="card-header">
                        <div class="testimoni-card-heading">
                            <div class="testimoni-heading-icon">
                                <i class="fas fa-comment-dots"></i>
                            </div>
                            <div>
                                <h3>Isi Testimoni</h3>
                                <p>Pesan dan penilaian dari masyarakat</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="testimoni-detail-label">
                            Isi Testimoni
                        </div>

                        <div class="testimoni-message">
                            <i class="fas fa-quote-left"></i>
                            <p>{{ $testimoni->isi }}</p>
                        </div>

                        <div class="testimoni-rating-section">
                            <div class="testimoni-detail-label">
                                Rating Kepuasan
                            </div>

                            <div class="testimoni-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $testimoni->rating ? 'active' : '' }}"></i>
                                @endfor

                                <span>{{ $testimoni->rating }}/5</span>
                            </div>
                        </div>

                        <div class="testimoni-divider"></div>

                        <div class="testimoni-detail-label mb-3">
                            Informasi Testimoni
                        </div>

                        <div class="testimoni-info-grid">
                            <div class="testimoni-info-item">
                                <span class="info-label">ID Testimoni</span>
                                <span class="info-value">#{{ $testimoni->id }}</span>
                            </div>

                            <div class="testimoni-info-item">
                                <span class="info-label">Tanggal Dibuat</span>
                                <span class="info-value">
                                    {{ $testimoni->created_at?->format('d F Y') ?? '-' }}
                                </span>
                            </div>

                            <div class="testimoni-info-item">
                                <span class="info-label">Waktu</span>
                                <span class="info-value">
                                    {{ $testimoni->created_at?->format('H:i') ?? '-' }} WIB
                                </span>
                            </div>

                            <div class="testimoni-info-item">
                                <span class="info-label">Terakhir Diperbarui</span>
                                <span class="info-value">
                                    {{ $testimoni->updated_at?->format('d F Y, H:i') ?? '-' }}
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- INFORMASI MASYARAKAT --}}
            <div class="col-lg-4">
                <div class="card testimoni-detail-card">
                    <div class="card-header">
                        <div class="testimoni-card-heading">
                            <div class="testimoni-heading-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h3>Data Masyarakat</h3>
                                <p>Identitas pemberi testimoni</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="testimoni-profile">
                            <div class="testimoni-profile-avatar">
                                <i class="fas fa-user"></i>
                            </div>

                            <h4>{{ $testimoni->masyarakat->nama ?? 'Masyarakat' }}</h4>
                            <span>Pemberi Testimoni</span>
                        </div>

                        <div class="testimoni-profile-info">
                            <div class="profile-info-row">
                                <span>Nama</span>
                                <strong>{{ $testimoni->masyarakat->nama ?? '-' }}</strong>
                            </div>

                            <div class="profile-info-row">
                                <span>Username</span>
                                <strong>{{ $testimoni->masyarakat->username ?? '-' }}</strong>
                            </div>

                            <div class="profile-info-row">
                                <span>No. HP</span>
                                <strong>{{ $testimoni->masyarakat->noHp ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="card testimoni-detail-card">
                    <div class="card-header">
                        <div class="testimoni-card-heading">
                            <div class="testimoni-heading-icon">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <div>
                                <h3>Status Testimoni</h3>
                                <p>Status publikasi testimoni</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="testimoni-status-box">
                            @if($testimoni->status == 'diterbitkan')
                                <span class="testimoni-status-badge status-published">
                                    <i class="fas fa-check-circle"></i>
                                    Diterbitkan
                                </span>
                                <p>Testimoni ini sudah diterbitkan dan dapat ditampilkan kepada masyarakat.</p>

                            @elseif($testimoni->status == 'ditolak')
                                <span class="testimoni-status-badge status-rejected">
                                    <i class="fas fa-times-circle"></i>
                                    Ditolak
                                </span>
                                <p>Testimoni ini tidak diterbitkan.</p>

                            @else
                                <span class="testimoni-status-badge status-pending">
                                    <i class="fas fa-clock"></i>
                                    Menunggu
                                </span>
                                <p>Testimoni ini masih menunggu keputusan admin.</p>
                            @endif
                        </div>

                        <div class="testimoni-action-buttons">

                            @if($testimoni->status != 'diterbitkan')
                                <form action="{{ route('user.testimoni.terbitkan', $testimoni->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menerbitkan testimoni ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-publish-testimoni">
                                        <i class="fas fa-check"></i>
                                        Terbitkan Testimoni
                                    </button>
                                </form>
                            @endif

                            @if($testimoni->status != 'ditolak')
                                <form action="{{ route('user.testimoni.tolak', $testimoni->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menolak testimoni ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-reject-testimoni">
                                        <i class="fas fa-times"></i>
                                        Tolak Testimoni
                                    </button>
                                </form>
                            @endif

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.testimoni-show-header {
    padding: 23px 28px 12px;
}

.testimoni-show-title {
    font-size: 23px;
    font-weight: 700;
    color: #263b32;
    margin-bottom: 5px;
}

.testimoni-show-title i {
    color: #0a875e;
    margin-right: 8px;
}

.testimoni-show-subtitle {
    color: #84918b;
    font-size: 13px;
    margin-bottom: 0;
}

.testimoni-show-content {
    padding: 10px 28px 28px;
}

.btn-back-testimoni {
    background: #fff;
    border: 1px solid #dce8e1;
    color: #47715d;
    border-radius: 7px;
    padding: 9px 16px;
    font-size: 13px;
    font-weight: 600;
}

.btn-back-testimoni:hover {
    background: #f0f8f3;
    color: #08744f;
}

.testimoni-detail-card {
    border: 1px solid #e8eee9;
    border-radius: 11px;
    box-shadow: 0 3px 12px rgba(35, 70, 48, .045);
    margin-bottom: 20px;
    overflow: hidden;
}

.testimoni-detail-card .card-header {
    background: #fff;
    border-bottom: 1px solid #edf1ee;
    padding: 17px 20px;
}

.testimoni-card-heading {
    display: flex;
    align-items: center;
    gap: 12px;
}

.testimoni-heading-icon {
    width: 39px;
    height: 39px;
    border-radius: 9px;
    background: #eaf6ef;
    color: #0a875e;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.testimoni-card-heading h3 {
    color: #34483c;
    font-size: 15px;
    font-weight: 700;
    margin: 0 0 3px;
}

.testimoni-card-heading p {
    color: #929d96;
    font-size: 11px;
    margin: 0;
}

.testimoni-detail-card .card-body {
    padding: 21px;
}

.testimoni-detail-label {
    color: #52665a;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 10px;
}

.testimoni-message {
    background: #f7faf8;
    border: 1px solid #e9f0eb;
    border-radius: 9px;
    padding: 20px;
    position: relative;
}

.testimoni-message i {
    color: #a5cbb3;
    font-size: 19px;
    margin-bottom: 10px;
}

.testimoni-message p {
    color: #43564a;
    font-size: 13px;
    line-height: 1.8;
    margin: 0;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

.testimoni-rating-section {
    margin-top: 22px;
}

.testimoni-stars {
    display: flex;
    align-items: center;
    gap: 5px;
}

.testimoni-stars i {
    color: #e2e8e3;
    font-size: 19px;
}

.testimoni-stars i.active {
    color: #f0b83e;
}

.testimoni-stars span {
    color: #64756a;
    font-size: 12px;
    font-weight: 700;
    margin-left: 7px;
}

.testimoni-divider {
    height: 1px;
    background: #edf1ee;
    margin: 23px 0;
}

.testimoni-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.testimoni-info-item {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.info-label {
    color: #929d96;
    font-size: 11px;
}

.info-value {
    color: #43564a;
    font-size: 12px;
    font-weight: 600;
}

.testimoni-profile {
    text-align: center;
    padding: 5px 0 20px;
    border-bottom: 1px solid #edf1ee;
}

.testimoni-profile-avatar {
    width: 68px;
    height: 68px;
    background: #eaf6ef;
    color: #0a875e;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
    margin: 0 auto 12px;
}

.testimoni-profile h4 {
    color: #34483c;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 4px;
}

.testimoni-profile span {
    color: #929d96;
    font-size: 11px;
}

.testimoni-profile-info {
    padding-top: 15px;
}

.profile-info-row {
    display: flex;
    flex-direction: column;
    gap: 4px;
    padding: 9px 0;
    border-bottom: 1px solid #f0f3f1;
}

.profile-info-row:last-child {
    border-bottom: none;
}

.profile-info-row span {
    color: #929d96;
    font-size: 11px;
}

.profile-info-row strong {
    color: #43564a;
    font-size: 12px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.testimoni-status-box {
    text-align: center;
    background: #f8faf8;
    border-radius: 9px;
    padding: 17px 12px;
}

.testimoni-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border-radius: 20px;
    padding: 7px 13px;
    font-size: 11px;
    font-weight: 700;
}

.status-pending {
    background: #fff5df;
    color: #b47b13;
}

.status-published {
    background: #e5f6ec;
    color: #16834f;
}

.status-rejected {
    background: #fdeaea;
    color: #cf4848;
}

.testimoni-status-box p {
    color: #89958d;
    font-size: 11px;
    line-height: 1.6;
    margin: 10px 0 0;
}

.testimoni-action-buttons {
    display: flex;
    flex-direction: column;
    gap: 9px;
    margin-top: 16px;
}

.testimoni-action-buttons form {
    width: 100%;
}

.testimoni-action-buttons .btn {
    width: 100%;
    border-radius: 7px;
    padding: 10px;
    font-size: 12px;
    font-weight: 600;
}

.btn-publish-testimoni {
    background: #0a875e;
    color: #fff;
}

.btn-publish-testimoni:hover {
    background: #08744f;
    color: #fff;
}

.btn-reject-testimoni {
    background: #fff;
    color: #d65353;
    border: 1px solid #f0d5d5;
}

.btn-reject-testimoni:hover {
    background: #fff2f2;
    color: #c63e3e;
}

@media (max-width: 767px) {
    .testimoni-show-header {
        padding: 18px 15px 10px;
    }

    .testimoni-show-content {
        padding: 10px 15px 20px;
    }

    .testimoni-show-title {
        font-size: 20px;
    }

    .btn-back-testimoni {
        margin-top: 13px;
    }

    .testimoni-info-grid {
        grid-template-columns: 1fr;
        gap: 13px;
    }
}
</style>
@endpush
