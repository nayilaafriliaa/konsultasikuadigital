
@extends('layouts.appuser')

@section('title', 'Detail Konsultasi')

@section('content')

@php
    $status = $konsultasi->status;

    $statusLabel = [
        'menunggu' => 'Menunggu',
        'diproses' => 'Sedang Diproses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    $statusClass = [
        'menunggu' => 'status-menunggu',
        'diproses' => 'status-diproses',
        'selesai' => 'status-selesai',
        'dibatalkan' => 'status-dibatalkan',
    ];

    $terkunci = in_array($status, ['selesai', 'dibatalkan']);

    $akunUser = auth('user')->user();
    $isAdmin = $akunUser && $akunUser->role === 'admin';
    $isPetugas = $akunUser && $akunUser->role === 'petugas';

    $petugasList = $petugasList ?? collect();

    $routeKembali = $isPetugas
        ? 'petugas.konsultasi.index'
        : 'user.konsultasi.index';
@endphp

<style>
.detail-konsultasi {
    padding: 20px 22px 35px;
    color: #344b40;
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.detail-title {
    color: #263b35;
    font-size: 23px;
    font-weight: 700;
    margin: 0 0 5px;
}

.detail-subtitle {
    color: #87918d;
    font-size: 12px;
    margin: 0;
}

.btn-back {
    display: inline-block;
    padding: 9px 15px;
    background: #fff;
    color: #426257;
    border: 1px solid #dce7e2;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
}

.btn-back:hover {
    background: #f2f8f5;
    color: #08744f;
}

.detail-card {
    background: #fff;
    border: 1px solid #e8efeb;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(31, 61, 48, .035);
    overflow: hidden;
    margin-bottom: 18px;
}

.detail-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 15px 18px;
    border-bottom: 1px solid #edf1ee;
}

.detail-card-header h5 {
    color: #344c42;
    font-size: 14px;
    font-weight: 700;
    margin: 0;
}

.detail-card-header h5 i {
    color: #12845e;
    margin-right: 7px;
}

.detail-card-body {
    padding: 19px;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.status-menunggu {
    background: #fff5df;
    color: #a66a00;
}

.status-diproses {
    background: #e8f2ff;
    color: #2865a8;
}

.status-selesai {
    background: #e5f6ed;
    color: #16804d;
}

.status-dibatalkan {
    background: #fdebec;
    color: #c03945;
}

.info-item {
    margin-bottom: 16px;
}

.info-item:last-child {
    margin-bottom: 0;
}

.info-label {
    display: block;
    color: #929c97;
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .4px;
    margin-bottom: 5px;
}

.info-value {
    color: #354b41;
    font-size: 12px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.info-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #e7f4ed;
    color: #08744f;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 16px;
    font-weight: 700;
    flex-shrink: 0;
}

.person-info {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 18px;
}

.person-name {
    color: #344b40;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 3px;
}

.person-role {
    color: #929c97;
    font-size: 10px;
}

/* =========================
   AREA CHAT
========================= */

.chat-card {
    display: flex;
    flex-direction: column;
    height: 680px;
}

.chat-header-info {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}

.chat-header-info h5 {
    overflow-wrap: anywhere;
}

.chat-header-info small {
    display: block;
    color: #9aa39f;
    font-size: 10px;
    margin-top: 3px;
}

.chat-header-avatar {
    width: 43px;
    height: 43px;
    border-radius: 50%;
    background: #e5f4eb;
    color: #087a55;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
}

.chat-body {
    flex: 1;
    min-height: 0;
    overflow-y: auto;
    padding: 22px;
    background-color: #f4f8f5;
    background-image: radial-gradient(#dce9e1 0.7px, transparent 0.7px);
    background-size: 17px 17px;
}

.chat-body::-webkit-scrollbar {
    width: 5px;
}

.chat-body::-webkit-scrollbar-thumb {
    background: #cbdcd1;
    border-radius: 10px;
}

.chat-date {
    text-align: center;
    margin: 4px 0 22px;
}

.chat-date span {
    display: inline-block;
    padding: 6px 13px;
    background: #fff;
    color: #84938a;
    border: 1px solid #e7eee9;
    border-radius: 20px;
    font-size: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,.025);
}

.chat-row {
    display: flex;
    margin-bottom: 15px;
    width: 100%;
}

.chat-row.masyarakat {
    justify-content: flex-start;
}

.chat-row.petugas {
    justify-content: flex-end;
}

.chat-bubble {
    max-width: 78%;
    min-width: 155px;
    padding: 11px 13px 8px;
    border-radius: 12px;
    box-shadow: 0 2px 5px rgba(0,0,0,.035);
    overflow: hidden;
}

.chat-row.masyarakat .chat-bubble {
    background: #fff;
    border: 1px solid #e9efeb;
    border-top-left-radius: 3px;
}

.chat-row.petugas .chat-bubble {
    background: #dcf4e5;
    border: 1px solid #d2ebdc;
    border-top-right-radius: 3px;
}

.chat-sender {
    color: #16805b;
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 6px;
}

.chat-message {
    color: #405149;
    font-size: 12px;
    line-height: 1.65;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.chat-time {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 4px;
    color: #91a097;
    font-size: 9px;
    margin-top: 7px;
}

/* VOICE NOTE DALAM CHAT */

.chat-voice-note {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    margin-top: 7px;
    padding: 9px;
    border-radius: 10px;
    background: rgba(255,255,255,.8);
    border: 1px solid rgba(110,145,125,.14);
}

.voice-note-icon {
    width: 36px;
    height: 36px;
    min-width: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e5f3eb;
    color: #087a55;
    border-radius: 50%;
    font-size: 14px;
}

.voice-note-content {
    flex: 1;
    min-width: 0;
}

.voice-note-label {
    display: block;
    color: #587064;
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 4px;
}

.chat-audio {
    display: block;
    width: 100%;
    max-width: 290px;
    height: 36px;
}

.chat-empty {
    text-align: center;
    padding: 90px 15px;
    color: #a0aaa5;
}

.chat-empty i {
    display: block;
    font-size: 35px;
    color: #c8d9d0;
    margin-bottom: 12px;
}

/* =========================
   CHAT COMPOSER
========================= */

.chat-footer {
    padding: 14px 16px;
    background: #fff;
    border-top: 1px solid #e9efeb;
}

.chat-composer {
    display: flex;
    align-items: flex-end;
    gap: 9px;
}

.chat-input-wrap {
    flex: 1;
    min-width: 0;
    position: relative;
}

.chat-input {
    display: block;
    width: 100%;
    min-height: 44px;
    max-height: 120px;
    resize: none;
    padding: 12px 14px;
    border: 1px solid #e1eae4;
    border-radius: 12px;
    outline: none;
    color: #405149;
    font-size: 12px;
    line-height: 1.5;
    background: #f9fbfa;
    transition: .2s;
}

.chat-input:focus {
    border-color: #15966c;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(21,150,108,.06);
}

.chat-input::placeholder {
    color: #a1aaa5;
}

.chat-icon-btn {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    transition: .2s;
}

.btn-microphone {
    color: #087a55;
    background: #e9f5ed;
}

.btn-microphone:hover {
    background: #d9eddf;
}

.btn-microphone.recording {
    color: #fff;
    background: #dc4b4b;
    animation: micPulse 1.2s infinite;
}

.btn-send {
    color: #fff;
    background: #087a55;
}

.btn-send:hover {
    background: #066744;
}

.btn-send:disabled,
.chat-icon-btn:disabled {
    opacity: .55;
    cursor: not-allowed;
}

@keyframes micPulse {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(220,75,75,.25);
    }
    50% {
        box-shadow: 0 0 0 7px rgba(220,75,75,0);
    }
}

/* PANEL STATUS REKAMAN */

.recording-panel {
    display: none;
    padding: 10px 12px;
    margin-bottom: 10px;
    background: #fff6f6;
    border: 1px solid #f3dddd;
    border-radius: 10px;
}

.recording-panel.show {
    display: flex;
    align-items: center;
    gap: 10px;
}

.recording-dot {
    width: 9px;
    height: 9px;
    background: #dc4b4b;
    border-radius: 50%;
    animation: micPulse 1.2s infinite;
    flex-shrink: 0;
}

.recording-text {
    color: #bd4141;
    font-size: 11px;
    font-weight: 700;
}

.recording-time {
    color: #6d7771;
    font-size: 12px;
    font-weight: 700;
    margin-left: auto;
    font-variant-numeric: tabular-nums;
}

.btn-stop-record {
    border: none;
    border-radius: 7px;
    padding: 7px 11px;
    background: #dc4b4b;
    color: #fff;
    font-size: 10px;
    font-weight: 600;
}

.btn-stop-record:hover {
    background: #bd3737;
}

/* PREVIEW AUDIO */

.voice-preview {
    display: none;
    padding: 11px 12px;
    margin-bottom: 10px;
    background: #f1f8f3;
    border: 1px solid #dcece1;
    border-radius: 10px;
}

.voice-preview.show {
    display: block;
}

.voice-preview-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}

.voice-preview-title {
    color: #387455;
    font-size: 10px;
    font-weight: 700;
}

.btn-delete-record {
    border: none;
    background: transparent;
    color: #c34b4b;
    font-size: 11px;
    cursor: pointer;
}

.voice-preview audio {
    display: block;
    width: 100%;
    height: 36px;
}

.voice-error {
    display: none;
    padding: 8px 10px;
    margin-bottom: 9px;
    background: #fff0f0;
    border: 1px solid #f3d4d4;
    border-radius: 7px;
    color: #b83b3b;
    font-size: 10px;
}

.voice-error.show {
    display: block;
}

.chat-help {
    color: #9aa49e;
    font-size: 9px;
    margin-top: 9px;
}

.chat-locked {
    background: #f8f3e9;
    border: 1px solid #f0e5cc;
    color: #94702d;
    padding: 13px;
    border-radius: 8px;
    font-size: 11px;
    text-align: center;
}

.action-button {
    width: 100%;
    border: none;
    border-radius: 7px;
    padding: 10px 12px;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 9px;
}

.action-process {
    background: #e9f2ff;
    color: #2865a8;
}

.action-finish {
    background: #e5f6ed;
    color: #16804d;
}

.action-cancel {
    background: #fdebec;
    color: #c03945;
}

.action-button:hover {
    filter: brightness(.97);
}

.action-note {
    color: #929c97;
    font-size: 10px;
    line-height: 1.6;
    margin: 5px 0 0;
}

.assignment-select {
    width: 100%;
    border: 1px solid #dfe8e3;
    border-radius: 7px;
    padding: 9px 11px;
    font-size: 11px;
    color: #405149;
    background: #fff;
    outline: none;
}

.btn-assignment {
    width: 100%;
    background: #087a55;
    color: #fff;
    border: none;
    border-radius: 7px;
    padding: 10px 12px;
    font-size: 11px;
    font-weight: 600;
}

@media(max-width: 767px) {
    .detail-konsultasi {
        padding: 14px 9px 25px;
    }

    .detail-title {
        font-size: 19px;
    }

    .chat-card {
        height: 620px;
    }

    .chat-body {
        padding: 15px 11px;
    }

    .chat-bubble {
        max-width: 90%;
        min-width: 125px;
    }

    .chat-audio {
        max-width: 100%;
    }

    .chat-footer {
        padding: 12px 10px;
    }

    .chat-composer {
        gap: 6px;
    }

    .chat-icon-btn {
        width: 40px;
        height: 40px;
    }

    .chat-input {
        min-height: 40px;
        padding: 10px 11px;
    }
}
</style>

<div class="detail-konsultasi">

    {{-- HEADER HALAMAN --}}
    <div class="detail-header">
        <div>
            <h3 class="detail-title">
                <i class="fas fa-comments mr-2" style="color:#087a55;"></i>
                Detail Konsultasi
            </h3>
            <p class="detail-subtitle">
                Informasi dan riwayat percakapan konsultasi masyarakat.
            </p>
        </div>

        <a href="{{ route($routeKembali) }}" class="btn-back">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        {{-- KOLOM CHAT --}}
        <div class="col-lg-8">

            <div class="detail-card chat-card">

                {{-- HEADER CHAT --}}
                <div class="detail-card-header">

                    <div class="chat-header-info">
                        <div class="chat-header-avatar">
                            <i class="fas fa-user"></i>
                        </div>

                        <div>
                            <h5>{{ $konsultasi->masyarakat->nama ?? 'Masyarakat' }}</h5>
                            <small>
                                {{ $konsultasi->kodeKonsultasi }}
                                &bull;
                                {{ $konsultasi->judul }}
                            </small>
                        </div>
                    </div>

                    <span class="status-badge {{ $statusClass[$status] ?? '' }}">
                        {{ $statusLabel[$status] ?? ucfirst($status) }}
                    </span>

                </div>

                {{-- ISI PERCAKAPAN --}}
                <div class="chat-body" id="chatBody">

                    <div class="chat-date">
                        <span>
                            {{ optional($konsultasi->created_at)->translatedFormat('d F Y') }}
                        </span>
                    </div>

                    @forelse($konsultasi->pesan as $pesan)

                        @php
                            $pengirim = $pesan->pengirim;

                            if ($pengirim === 'masyarakat') {
                                $namaPengirim = $pesan->masyarakat->nama
                                    ?? $konsultasi->masyarakat->nama
                                    ?? 'Masyarakat';
                            } else {
                                $namaPengirim = 'Petugas KUA';

                                if ($pesan->petugas) {
                                    $namaPengirim = ($pesan->petugas->role ?? '') === 'admin'
                                        ? 'Admin KUA - ' . $pesan->petugas->nama
                                        : 'Petugas - ' . $pesan->petugas->nama;
                                }
                            }
                        @endphp

                        <div class="chat-row {{ $pengirim === 'petugas' ? 'petugas' : 'masyarakat' }}">

                            <div class="chat-bubble">

                                <div class="chat-sender">
                                    {{ $namaPengirim }}
                                </div>

                                @if(filled($pesan->pesan))
                                    <div class="chat-message">{{ $pesan->pesan }}</div>
                                @endif

                                @if(filled($pesan->fileAudio))
                                    <div class="chat-voice-note">

                                        <div class="voice-note-icon">
                                            <i class="fas fa-microphone"></i>
                                        </div>

                                        <div class="voice-note-content">
                                            <span class="voice-note-label">
                                                Voice Note
                                            </span>

                                            <audio
                                                class="chat-audio"
                                                controls
                                                preload="metadata">

                                                <source src="{{ asset('storage/' . $pesan->fileAudio) }}">

                                                Browser tidak mendukung pemutar audio.
                                            </audio>
                                        </div>

                                    </div>
                                @endif

                                <div class="chat-time">
                                    {{ optional($pesan->created_at)->format('H:i') }}
                                    <span>&bull;</span>
                                    {{ optional($pesan->created_at)->format('d/m/Y') }}
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="chat-empty">
                            <i class="far fa-comments"></i>
                            <strong>Belum ada percakapan</strong>
                            <p class="small mb-0 mt-2">
                                Pesan masyarakat akan muncul di sini.
                            </p>
                        </div>

                    @endforelse

                </div>

                {{-- COMPOSER PETUGAS --}}
                @if($isPetugas && !$terkunci)

                    <div class="chat-footer">

                        <form
                            action="{{ route('petugas.konsultasi.pesan.store', $konsultasi->id) }}"
                            method="POST"
                            enctype="multipart/form-data"
                            id="formPesan">

                            @csrf

                            {{-- PANEL SAAT MEREKAM --}}
                            <div class="recording-panel" id="recordingPanel">

                                <span class="recording-dot"></span>

                                <span class="recording-text">
                                    Sedang merekam suara...
                                </span>

                                <span class="recording-time" id="recordingTime">
                                    00:00
                                </span>

                                <button
                                    type="button"
                                    class="btn-stop-record"
                                    id="btnStopRecord">
                                    <i class="fas fa-stop mr-1"></i>
                                    Selesai
                                </button>

                            </div>

                            {{-- PREVIEW AUDIO --}}
                            <div class="voice-preview" id="voicePreview">

                                <div class="voice-preview-top">
                                    <span class="voice-preview-title">
                                        <i class="fas fa-headphones mr-1"></i>
                                        Voice Note siap dikirim
                                    </span>

                                    <button
                                        type="button"
                                        class="btn-delete-record"
                                        id="btnDeleteRecord">
                                        <i class="fas fa-trash-alt mr-1"></i>
                                        Hapus
                                    </button>
                                </div>

                                <audio id="previewAudio" controls preload="metadata"></audio>

                            </div>

                            <div class="voice-error" id="voiceError"></div>

                            {{-- INPUT AUDIO HASIL REKAMAN --}}
                            <input
                                type="file"
                                name="fileAudio"
                                id="fileAudio"
                                accept="audio/webm,audio/ogg"
                                hidden>

                            {{-- KOLOM PESAN DAN TOMBOL --}}
                            <div class="chat-composer">

                                <div class="chat-input-wrap">
                                    <textarea
                                        name="pesan"
                                        id="pesan"
                                        class="chat-input"
                                        rows="1"
                                        placeholder="Ketik pesan...">{{ old('pesan') }}</textarea>
                                </div>

                                {{-- TOMBOL MIKROFON --}}
                                <button
                                    type="button"
                                    class="chat-icon-btn btn-microphone"
                                    id="btnStartRecord"
                                    title="Rekam voice note">

                                    <i class="fas fa-microphone"></i>
                                </button>

                                {{-- TOMBOL KIRIM --}}
                                <button
                                    type="submit"
                                    class="chat-icon-btn btn-send"
                                    id="btnSendMessage"
                                    title="Kirim pesan">

                                    <i class="fas fa-paper-plane"></i>
                                </button>

                            </div>

                            <div class="chat-help">
                                <i class="fas fa-info-circle mr-1"></i>
                                Tekan mikrofon untuk merekam voice note. Kamu dapat mengirim pesan teks atau suara.
                            </div>

                        </form>

                    </div>

                {{-- ADMIN HANYA MEMANTAU --}}
                @elseif($isAdmin)

                    <div class="chat-footer text-center text-muted">
                        <i class="fas fa-eye mr-1"></i>
                        Admin hanya dapat memantau percakapan.
                        Pengiriman pesan dilakukan oleh Petugas dan Masyarakat.
                    </div>

                {{-- CHAT TERKUNCI --}}
                @else

                    <div class="chat-footer">
                        <div class="chat-locked">
                            <i class="fas fa-lock mr-1"></i>
                            Percakapan telah
                            {{ $status === 'selesai' ? 'diselesaikan' : 'dibatalkan' }}.
                            Pengiriman pesan tidak tersedia.
                        </div>
                    </div>

                @endif

            </div>
        </div>

        {{-- KOLOM INFORMASI --}}
        <div class="col-lg-4">

            {{-- INFORMASI KONSULTASI --}}
            <div class="detail-card">

                <div class="detail-card-header">
                    <h5>
                        <i class="fas fa-info-circle"></i>
                        Informasi Konsultasi
                    </h5>
                </div>

                <div class="detail-card-body">

                    <div class="info-item">
                        <span class="info-label">Kode Konsultasi</span>
                        <div class="info-value">{{ $konsultasi->kodeKonsultasi }}</div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Judul Konsultasi</span>
                        <div class="info-value">{{ $konsultasi->judul }}</div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Kategori</span>
                        <div class="info-value">{{ ucfirst($konsultasi->kategori) }}</div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Tanggal Pengajuan</span>
                        <div class="info-value">
                            {{ optional($konsultasi->created_at)->translatedFormat('d F Y, H:i') }}
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Tanggal Mulai</span>
                        <div class="info-value">
                            {{ $konsultasi->tanggalMulai
                                ? \Illuminate\Support\Carbon::parse($konsultasi->tanggalMulai)->translatedFormat('d F Y, H:i')
                                : 'Belum dimulai' }}
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Tanggal Selesai</span>
                        <div class="info-value">
                            {{ $konsultasi->tanggalSelesai
                                ? \Illuminate\Support\Carbon::parse($konsultasi->tanggalSelesai)->translatedFormat('d F Y, H:i')
                                : 'Belum selesai' }}
                        </div>
                    </div>

                </div>
            </div>

            {{-- DATA MASYARAKAT --}}
            <div class="detail-card">

                <div class="detail-card-header">
                    <h5>
                        <i class="fas fa-user"></i>
                        Data Masyarakat
                    </h5>
                </div>

                <div class="detail-card-body">

                    <div class="person-info">
                        <div class="info-avatar">
                            {{ strtoupper(substr($konsultasi->masyarakat->nama ?? 'M', 0, 1)) }}
                        </div>

                        <div>
                            <div class="person-name">
                                {{ $konsultasi->masyarakat->nama ?? 'Data tidak tersedia' }}
                            </div>
                            <div class="person-role">Pemohon Konsultasi</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Username</span>
                        <div class="info-value">
                            {{ $konsultasi->masyarakat->username ?? '-' }}
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Nomor HP</span>
                        <div class="info-value">
                            {{ $konsultasi->masyarakat->noHp ?? '-' }}
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Alamat</span>
                        <div class="info-value">
                            {{ $konsultasi->masyarakat->alamat ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>

            {{-- PETUGAS PENANGANAN --}}
            <div class="detail-card">

                <div class="detail-card-header">
                    <h5>
                        <i class="fas fa-user-tie"></i>
                        Petugas Penanganan
                    </h5>
                </div>

                <div class="detail-card-body">

                    <div class="person-info">
                        <div class="info-avatar">
                            <i class="fas fa-user-tie"></i>
                        </div>

                        <div>
                            <div class="person-name">
                                {{ $konsultasi->petugas->nama ?? 'Belum ditugaskan' }}
                            </div>

                            <div class="person-role">
                                {{ $konsultasi->petugas
                                    ? ucfirst($konsultasi->petugas->role ?? 'Petugas')
                                    : 'Menunggu penugasan Admin KUA' }}
                            </div>
                        </div>
                    </div>

                    @if($isAdmin && !$terkunci)

                        <hr style="border-color:#edf1ee;">

                        <form
                            action="{{ route('user.konsultasi.updateStatus', $konsultasi->id) }}"
                            method="POST">

                            @csrf
                            @method('PUT')

                            <input type="hidden" name="status" value="{{ $status }}">

                            <div class="form-group mb-3">
                                <label class="info-label" for="userId">
                                    Pilih Petugas
                                </label>

                                <select name="userId" id="userId" class="assignment-select">

                                    <option value="">-- Belum Ditugaskan --</option>

                                    @foreach($petugasList as $petugas)
                                        <option
                                            value="{{ $petugas->id }}"
                                            {{ (string) $konsultasi->userId === (string) $petugas->id ? 'selected' : '' }}>
                                            {{ $petugas->nama }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('userId')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <button type="submit" class="btn-assignment">
                                <i class="fas fa-user-check mr-1"></i>
                                Simpan Penugasan
                            </button>

                        </form>

                    @elseif($isPetugas)

                        <div class="chat-locked mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Anda menangani konsultasi ini sebagai petugas.
                        </div>

                    @else

                        <div class="chat-locked mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Penugasan petugas dikelola oleh Admin KUA.
                        </div>

                    @endif

                </div>
            </div>

            {{-- TINDAKAN ADMIN --}}
            @if($isAdmin)

                <div class="detail-card">

                    <div class="detail-card-header">
                        <h5>
                            <i class="fas fa-cog"></i>
                            Tindakan Konsultasi
                        </h5>
                    </div>

                    <div class="detail-card-body">

                        @if($status === 'menunggu')

                            <form
                                action="{{ route('user.konsultasi.proses', $konsultasi->id) }}"
                                method="POST"
                                onsubmit="return confirm('Mulai proses konsultasi ini?')">

                                @csrf

                                <button type="submit" class="action-button action-process">
                                    <i class="fas fa-play-circle mr-1"></i>
                                    Mulai Proses Konsultasi
                                </button>

                            </form>

                        @endif

                        @if($status === 'diproses')

                            <form
                                action="{{ route('user.konsultasi.selesai', $konsultasi->id) }}"
                                method="POST"
                                onsubmit="return confirm('Selesaikan konsultasi ini?')">

                                @csrf

                                <button type="submit" class="action-button action-finish">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Selesaikan Konsultasi
                                </button>

                            </form>

                        @endif

                        @if(in_array($status, ['menunggu', 'diproses']))

                            <form
                                action="{{ route('user.konsultasi.batalkan', $konsultasi->id) }}"
                                method="POST"
                                onsubmit="return confirm('Batalkan konsultasi ini?')">

                                @csrf

                                <button type="submit" class="action-button action-cancel">
                                    <i class="fas fa-times-circle mr-1"></i>
                                    Batalkan Konsultasi
                                </button>

                            </form>

                        @endif

                        @if($terkunci)
                            <div class="chat-locked">
                                <i class="fas fa-lock mr-1"></i>
                                Konsultasi ini sudah ditutup.
                            </div>
                        @endif

                    </div>
                </div>

            @elseif($isPetugas)

                <div class="detail-card">

                    <div class="detail-card-header">
                        <h5>
                            <i class="fas fa-info-circle"></i>
                            Informasi Penanganan
                        </h5>
                    </div>

                    <div class="detail-card-body">
                        <p class="action-note">
                            Gunakan ruang percakapan untuk memberikan jawaban
                            kepada masyarakat. Konsultasi yang sudah selesai
                            atau dibatalkan tidak dapat menerima balasan baru.
                        </p>
                    </div>

                </div>

            @endif

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* SCROLL KE PESAN TERBARU */

    const chatBody = document.getElementById('chatBody');

    if (chatBody) {
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    /* RECORDER HANYA UNTUK PETUGAS */

    const form = document.getElementById('formPesan');

    if (!form) {
        return;
    }

    const btnStart = document.getElementById('btnStartRecord');
    const btnStop = document.getElementById('btnStopRecord');
    const btnDelete = document.getElementById('btnDeleteRecord');

    const recordingPanel = document.getElementById('recordingPanel');
    const recordingTime = document.getElementById('recordingTime');

    const voicePreview = document.getElementById('voicePreview');
    const previewAudio = document.getElementById('previewAudio');

    const voiceError = document.getElementById('voiceError');
    const fileAudio = document.getElementById('fileAudio');
    const btnSend = document.getElementById('btnSendMessage');
    const inputPesan = document.getElementById('pesan');

    let mediaRecorder = null;
    let audioStream = null;
    let audioChunks = [];
    let timerInterval = null;
    let recordingSeconds = 0;
    let previewUrl = null;
    let sedangMerekam = false;
    let sedangMemulai = false;

    function formatDurasi(seconds) {
        const menit = Math.floor(seconds / 60);
        const detik = seconds % 60;

        return String(menit).padStart(2, '0') +
            ':' +
            String(detik).padStart(2, '0');
    }

    function tampilkanError(pesan) {
        voiceError.textContent = pesan;
        voiceError.classList.add('show');
    }

    function hapusError() {
        voiceError.textContent = '';
        voiceError.classList.remove('show');
    }

    function hentikanMikrofon() {
        if (audioStream) {
            audioStream.getTracks().forEach(track => track.stop());
            audioStream = null;
        }
    }

    function resetFileAudio() {
        fileAudio.value = '';
    }

    function hapusPreview() {
        previewAudio.pause();
        previewAudio.removeAttribute('src');
        previewAudio.load();

        voicePreview.classList.remove('show');

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }
    }

    function resetTampilanRekam() {
        sedangMerekam = false;
        sedangMemulai = false;

        clearInterval(timerInterval);

        recordingPanel.classList.remove('show');
        btnStart.classList.remove('recording');
        btnStart.disabled = false;
    }

    /* MULAI REKAMAN */

    btnStart.addEventListener('click', async function () {

        if (sedangMerekam || sedangMemulai) {
            return;
        }

        hapusError();

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            tampilkanError(
                'Browser tidak mendukung akses mikrofon. Gunakan Chrome melalui localhost atau HTTPS.'
            );
            return;
        }

        if (!window.MediaRecorder) {
            tampilkanError(
                'Browser Anda belum mendukung fitur perekaman suara.'
            );
            return;
        }

        sedangMemulai = true;
        btnStart.disabled = true;

        try {

            audioStream = await navigator.mediaDevices.getUserMedia({
                audio: {
                    echoCancellation: true,
                    noiseSuppression: true,
                    autoGainControl: true
                }
            });

            const pilihanFormat = [
                'audio/webm;codecs=opus',
                'audio/webm',
                'audio/ogg;codecs=opus',
                'audio/ogg'
            ];

            let mimeType = '';

            for (const format of pilihanFormat) {
                if (MediaRecorder.isTypeSupported(format)) {
                    mimeType = format;
                    break;
                }
            }

            mediaRecorder = new MediaRecorder(
                audioStream,
                mimeType ? { mimeType: mimeType } : {}
            );

            audioChunks = [];
            resetFileAudio();
            hapusPreview();

            mediaRecorder.addEventListener('dataavailable', function (event) {
                if (event.data && event.data.size > 0) {
                    audioChunks.push(event.data);
                }
            });

            mediaRecorder.addEventListener('error', function () {
                hentikanMikrofon();
                resetTampilanRekam();

                tampilkanError(
                    'Terjadi kesalahan saat merekam. Silakan coba kembali.'
                );
            });

            mediaRecorder.addEventListener('stop', function () {

                hentikanMikrofon();
                resetTampilanRekam();

                if (audioChunks.length === 0) {
                    tampilkanError(
                        'Rekaman kosong. Silakan rekam suara kembali.'
                    );
                    return;
                }

                const jenisAudio = mediaRecorder.mimeType || 'audio/webm';

                const audioBlob = new Blob(audioChunks, {
                    type: jenisAudio
                });

                const batasUkuran = 10 * 1024 * 1024;

                if (audioBlob.size > batasUkuran) {
                    audioChunks = [];
                    resetFileAudio();

                    tampilkanError(
                        'Ukuran rekaman melebihi 10 MB. Silakan rekam lebih singkat.'
                    );
                    return;
                }

                const ekstensi = jenisAudio.includes('ogg')
                    ? 'ogg'
                    : 'webm';

                const audioFile = new File(
                    [audioBlob],
                    'voice-note-' + Date.now() + '.' + ekstensi,
                    {
                        type: jenisAudio,
                        lastModified: Date.now()
                    }
                );

                try {
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(audioFile);
                    fileAudio.files = dataTransfer.files;
                } catch (error) {
                    tampilkanError(
                        'Browser tidak dapat menyiapkan file rekaman. Silakan gunakan browser terbaru.'
                    );
                    return;
                }

                previewUrl = URL.createObjectURL(audioBlob);
                previewAudio.src = previewUrl;

                voicePreview.classList.add('show');

                hapusError();
            });

            mediaRecorder.start(250);

            sedangMemulai = false;
            sedangMerekam = true;
            recordingSeconds = 0;

            recordingTime.textContent = '00:00';

            recordingPanel.classList.add('show');
            btnStart.classList.add('recording');
            btnStart.disabled = false;

            timerInterval = setInterval(function () {
                recordingSeconds++;
                recordingTime.textContent = formatDurasi(recordingSeconds);
            }, 1000);

        } catch (error) {

            hentikanMikrofon();
            resetTampilanRekam();

            if (error.name === 'NotAllowedError') {
                tampilkanError(
                    'Izin mikrofon ditolak. Izinkan akses mikrofon melalui pengaturan browser.'
                );
            } else if (error.name === 'NotFoundError') {
                tampilkanError(
                    'Mikrofon tidak ditemukan. Periksa perangkat mikrofon Anda.'
                );
            } else {
                tampilkanError(
                    'Tidak dapat mengakses mikrofon. Pastikan mikrofon tersedia dan tidak digunakan aplikasi lain.'
                );
            }
        }
    });

    /* BERHENTI REKAMAN */

    btnStop.addEventListener('click', function () {

        if (
            mediaRecorder &&
            mediaRecorder.state === 'recording'
        ) {
            mediaRecorder.stop();
        }
    });

    /* HAPUS PREVIEW */

    btnDelete.addEventListener('click', function () {

        if (sedangMerekam || sedangMemulai) {
            return;
        }

        audioChunks = [];
        resetFileAudio();
        hapusPreview();

        recordingSeconds = 0;
        recordingTime.textContent = '00:00';

        hapusError();
    });

    /* TEXTAREA OTOMATIS MEMANJANG */

    inputPesan.addEventListener('input', function () {
        this.style.height = '44px';
        this.style.height = Math.min(this.scrollHeight, 120) + 'px';
    });

    /* KIRIM PESAN */

    form.addEventListener('submit', function (event) {

        const pesan = inputPesan.value.trim();
        const adaAudio = fileAudio.files && fileAudio.files.length > 0;

        if (sedangMerekam || sedangMemulai) {
            event.preventDefault();

            tampilkanError(
                'Hentikan rekaman terlebih dahulu sebelum mengirim pesan.'
            );
            return;
        }

        if (!pesan && !adaAudio) {
            event.preventDefault();

            tampilkanError(
                'Tuliskan pesan atau rekam voice note terlebih dahulu.'
            );
            return;
        }

        if (adaAudio && fileAudio.files[0].size > 10 * 1024 * 1024) {
            event.preventDefault();

            tampilkanError(
                'Ukuran voice note tidak boleh melebihi 10 MB.'
            );
            return;
        }

        btnSend.disabled = true;
        btnStart.disabled = true;

        btnSend.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    });

    /* BERSIHKAN MIKROFON SAAT KELUAR HALAMAN */

    window.addEventListener('beforeunload', function () {

        clearInterval(timerInterval);

        if (
            mediaRecorder &&
            mediaRecorder.state === 'recording'
        ) {
            mediaRecorder.stop();
        }

        hentikanMikrofon();

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }
    });

});
</script>
@endpush
