
@extends('layouts.appuser')

@section('title', 'Detail Masyarakat')

@section('content')
<div class="detail-page">

    {{-- HEADER --}}
    <div class="detail-header">
        <div>
            <span class="detail-eyebrow">
                <i class="fas fa-users"></i> MASTER DATA
            </span>
            <h3>Detail Masyarakat</h3>
            <p>Informasi lengkap akun masyarakat yang terdaftar.</p>
        </div>

        <a href="{{ route('user.masyarakat.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- PROFILE CARD --}}
    <div class="profile-card">
        <div class="profile-cover">
            <div class="cover-decoration"></div>
        </div>

        <div class="profile-content">

            @php
                $fotoPath = $masyarakat->foto
                    ? public_path('fotoupload/masyarakat/' . basename($masyarakat->foto))
                    : null;

                $fotoUrl = $fotoPath && file_exists($fotoPath)
                    ? asset('fotoupload/masyarakat/' . basename($masyarakat->foto))
                    : 'https://ui-avatars.com/api/?name=' . urlencode($masyarakat->nama) . '&background=e5f5ed&color=08744f&size=180';
            @endphp

            <div class="profile-avatar">
                <img src="{{ $fotoUrl }}" alt="Foto {{ $masyarakat->nama }}">
            </div>

            <div class="profile-main-info">
                <div class="profile-name-row">
                    <div>
                        <h4>{{ $masyarakat->nama }}</h4>
                        <p><i class="fas fa-at"></i> {{ $masyarakat->username }}</p>
                    </div>

                    @if($masyarakat->status == 'disetujui')
                        <span class="status-badge approved">
                            <i class="fas fa-check-circle"></i> Disetujui
                        </span>
                    @elseif($masyarakat->status == 'ditolak')
                        <span class="status-badge rejected">
                            <i class="fas fa-times-circle"></i> Ditolak
                        </span>
                    @else
                        <span class="status-badge pending">
                            <i class="fas fa-clock"></i> Pending
                        </span>
                    @endif
                </div>

                <div class="profile-meta">
                    <span><i class="far fa-calendar-alt"></i>
                        Terdaftar {{ $masyarakat->created_at?->format('d M Y') ?? '-' }}
                    </span>
                    <span><i class="fas fa-fingerprint"></i>
                        ID Masyarakat #{{ $masyarakat->id }}
                    </span>
                </div>
            </div>

            <div class="profile-edit-button">
                <a href="{{ route('user.masyarakat.edit', $masyarakat->id) }}">
                    <i class="fas fa-pen"></i> Edit Data
                </a>
            </div>

        </div>
    </div>

    {{-- DETAIL CONTENT --}}
    <div class="detail-grid">

        {{-- INFORMASI PRIBADI --}}
        <div class="detail-card">
            <div class="detail-card-heading">
                <div class="detail-heading-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h5>Informasi Pribadi</h5>
                    <p>Data identitas akun masyarakat.</p>
                </div>
            </div>

            <div class="detail-card-body">

                <div class="detail-item">
                    <span>Nama Lengkap</span>
                    <strong>{{ $masyarakat->nama }}</strong>
                </div>

                <div class="detail-item">
                    <span>Username</span>
                    <strong>{{ $masyarakat->username }}</strong>
                </div>

                <div class="detail-item">
                    <span>Email</span>
                    <strong>{{ $masyarakat->email ?: 'Belum diisi' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Nomor HP</span>
                    <strong>{{ $masyarakat->noHp ?: 'Belum diisi' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Alamat</span>
                    <strong class="address-value">{{ $masyarakat->alamat ?: 'Belum diisi' }}</strong>
                </div>

            </div>
        </div>

        {{-- INFORMASI AKUN --}}
        <div class="detail-card">
            <div class="detail-card-heading">
                <div class="detail-heading-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <h5>Informasi Akun</h5>
                    <p>Status dan riwayat pendaftaran.</p>
                </div>
            </div>

            <div class="detail-card-body">

                <div class="detail-item">
                    <span>ID Akun</span>
                    <strong>#{{ $masyarakat->id }}</strong>
                </div>

                <div class="detail-item">
                    <span>Status Persetujuan</span>
                    <strong>
                        @if($masyarakat->status == 'disetujui')
                            <span class="mini-status approved">Disetujui</span>
                        @elseif($masyarakat->status == 'ditolak')
                            <span class="mini-status rejected">Ditolak</span>
                        @else
                            <span class="mini-status pending">Pending</span>
                        @endif
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Tanggal Pendaftaran</span>
                    <strong>{{ $masyarakat->created_at?->format('d F Y, H:i') ?? '-' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Terakhir Diperbarui</span>
                    <strong>{{ $masyarakat->updated_at?->format('d F Y, H:i') ?? '-' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Tanggal Persetujuan</span>
                    <strong>
                        {{ $masyarakat->approvedAt
                            ? $masyarakat->approvedAt->format('d F Y, H:i')
                            : 'Belum disetujui' }}
                    </strong>
                </div>

            </div>
        </div>

    </div>

    {{-- ACTION STATUS --}}
    <div class="status-action-card">
        <div>
            <h5><i class="fas fa-user-check"></i> Pengelolaan Persetujuan</h5>
            <p>Kelola status persetujuan akun masyarakat melalui tombol berikut.</p>
        </div>

        <div class="status-actions">

            @if($masyarakat->status != 'disetujui')
                <form action="{{ route('user.masyarakat.setujui', $masyarakat->id) }}"
                      method="POST"
                      onsubmit="return confirm('Setujui akun masyarakat ini?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-approve">
                        <i class="fas fa-check"></i> Setujui
                    </button>
                </form>
            @endif

            @if($masyarakat->status != 'ditolak')
                <form action="{{ route('user.masyarakat.tolak', $masyarakat->id) }}"
                      method="POST"
                      onsubmit="return confirm('Tolak akun masyarakat ini?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-reject">
                        <i class="fas fa-times"></i> Tolak
                    </button>
                </form>
            @endif

            @if($masyarakat->status != 'pending')
                <form action="{{ route('user.masyarakat.pending', $masyarakat->id) }}"
                      method="POST"
                      onsubmit="return confirm('Kembalikan status menjadi pending?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-pending">
                        <i class="fas fa-undo"></i> Kembalikan Pending
                    </button>
                </form>
            @endif

        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
.detail-page { padding:12px 18px 30px; color:#34483c; }
.detail-header { display:flex; justify-content:space-between; align-items:center; gap:15px; margin-bottom:23px; }
.detail-eyebrow { color:#0a875e; font-size:10px; font-weight:800; letter-spacing:1.5px; }
.detail-header h3 { color:#263d31; font-size:25px; font-weight:750; margin:7px 0 4px; }
.detail-header p { color:#8d9a92; font-size:13px; margin:0; }
.btn-back { display:inline-flex; align-items:center; gap:8px; padding:10px 15px; border:1px solid #e7ede8; border-radius:8px; color:#607166; background:#fff; font-size:12px; font-weight:650; text-decoration:none!important; }
.btn-back:hover { color:#08744f; background:#f5faf6; }
.profile-card { background:#fff; border:1px solid #edf1ee; border-radius:13px; box-shadow:0 4px 18px rgba(30,60,45,.04); overflow:hidden; margin-bottom:19px; }
.profile-cover { height:105px; background:linear-gradient(110deg,#e2f3e9,#f1f8f2 60%,#e4f3e9); position:relative; overflow:hidden; }
.cover-decoration { position:absolute; width:220px; height:220px; right:12%; top:-130px; border:35px solid rgba(8,116,79,.06); border-radius:50%; }
.profile-content { display:flex; align-items:center; gap:19px; padding:0 25px 22px; }
.profile-avatar { width:105px; height:105px; flex-shrink:0; margin-top:-45px; padding:5px; border-radius:20px; background:#fff; box-shadow:0 3px 14px rgba(30,60,45,.1); }
.profile-avatar img { width:100%; height:100%; object-fit:cover; border-radius:15px; }
.profile-main-info { flex:1; min-width:0; padding-top:12px; }
.profile-name-row { display:flex; align-items:center; justify-content:space-between; gap:12px; }
.profile-name-row h4 { color:#2c4235; font-size:19px; font-weight:800; margin:0 0 5px; }
.profile-name-row p { color:#87968c; font-size:11px; margin:0; }
.profile-meta { display:flex; flex-wrap:wrap; gap:15px; margin-top:12px; color:#9aa69e; font-size:10px; }
.profile-meta i { color:#0a875e; margin-right:5px; }
.status-badge { display:inline-flex; align-items:center; gap:6px; padding:7px 11px; border-radius:7px; font-size:10px; font-weight:750; white-space:nowrap; }
.status-badge.approved,.mini-status.approved { color:#08744f; background:#e8f7ef; }
.status-badge.pending,.mini-status.pending { color:#b47b2f; background:#fff4e5; }
.status-badge.rejected,.mini-status.rejected { color:#c34e48; background:#fff0ef; }
.profile-edit-button { padding-top:12px; }
.profile-edit-button a { display:inline-flex; align-items:center; gap:7px; padding:9px 13px; background:#08744f; color:#fff; border-radius:7px; font-size:10px; font-weight:750; text-decoration:none!important; }
.detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:17px; }
.detail-card { background:#fff; border:1px solid #edf1ee; border-radius:12px; box-shadow:0 4px 16px rgba(30,60,45,.035); overflow:hidden; }
.detail-card-heading { display:flex; align-items:center; gap:11px; padding:18px 20px; border-bottom:1px solid #eff2ef; }
.detail-heading-icon { width:37px; height:37px; display:flex; justify-content:center; align-items:center; background:#e8f6ee; color:#08744f; border-radius:10px; }
.detail-card-heading h5 { color:#34483c; font-size:13px; font-weight:750; margin:0 0 4px; }
.detail-card-heading p { color:#9aa49e; font-size:10px; margin:0; }
.detail-card-body { padding:7px 20px; }
.detail-item { display:flex; justify-content:space-between; align-items:flex-start; gap:15px; padding:13px 0; border-bottom:1px solid #f0f3f0; }
.detail-item:last-child { border-bottom:0; }
.detail-item > span { color:#929f96; font-size:10px; flex-shrink:0; }
.detail-item > strong { color:#475a4d; font-size:11px; font-weight:700; text-align:right; overflow-wrap:anywhere; }
.address-value { max-width:65%; line-height:1.6; }
.mini-status { padding:5px 8px; border-radius:5px; font-size:10px; }
.status-action-card { display:flex; justify-content:space-between; align-items:center; gap:20px; margin-top:18px; padding:19px 21px; background:#fff; border:1px solid #edf1ee; border-radius:12px; box-shadow:0 4px 16px rgba(30,60,45,.035); }
.status-action-card h5 { color:#34483c; font-size:13px; font-weight:750; margin:0 0 5px; }
.status-action-card h5 i { color:#0a875e; margin-right:6px; }
.status-action-card p { color:#9aa49e; font-size:10px; margin:0; }
.status-actions { display:flex; flex-wrap:wrap; justify-content:flex-end; gap:8px; }
.status-actions form { margin:0; }
.status-actions button { padding:9px 12px; border:0; border-radius:7px; font-size:10px; font-weight:750; cursor:pointer; }
.btn-approve { background:#e8f7ef; color:#08744f; }
.btn-reject { background:#fff0ef; color:#c34e48; }
.btn-pending { background:#fff4e5; color:#b47b2f; }
@media(max-width:850px) { .profile-content { flex-wrap:wrap; } .profile-main-info { min-width:calc(100% - 130px); } .profile-edit-button { margin-left:auto; } .detail-grid { grid-template-columns:1fr; } .status-action-card { align-items:flex-start; flex-direction:column; } .status-actions { justify-content:flex-start; } }
@media(max-width:600px) { .detail-page { padding:10px 5px 25px; } .detail-header { align-items:flex-start; flex-direction:column; } .profile-content { padding:0 15px 18px; gap:12px; } .profile-avatar { width:80px; height:80px; margin-top:-35px; } .profile-main-info { min-width:calc(100% - 95px); } .profile-name-row { align-items:flex-start; flex-direction:column; } .profile-name-row h4 { font-size:16px; } .profile-edit-button { margin-left:0; } .detail-card-body { padding:7px 14px; } .detail-item { gap:8px; } .status-action-card { padding:16px; } }
</style>
@endpush
