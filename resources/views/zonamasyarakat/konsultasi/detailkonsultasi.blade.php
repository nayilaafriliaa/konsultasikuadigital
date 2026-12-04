
@extends('layouts.appmasyarakat')

@section('content')

@php
    $status = strtolower($konsultasi->status ?? 'menunggu');

    $statusLabel = [
        'menunggu' => 'Menunggu petugas',
        'diproses' => 'Sedang berlangsung',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ][$status] ?? ucfirst($status);

    $kategoriLabel = [
        'pernikahan' => 'Bimbingan Perkawinan',
        'perceraian' => 'Permasalahan Perceraian',
        'keluarga' => 'Konsultasi Keluarga',
        'rujuk' => 'Bimbingan Rujuk',
        'waris' => 'Konsultasi Waris',
        'keagamaan' => 'Konsultasi Keagamaan',
        'lainnya' => 'Lainnya',
    ][$konsultasi->kategori] ?? ucfirst($konsultasi->kategori ?? '-');

    $chatAktif = in_array($status, ['menunggu', 'diproses']);
@endphp

<style>
/* =========================================================
   KONSULTASI CHAT
========================================================= */

.kua-chat-page {
    height: calc(100dvh - 145px);
    min-height: 540px;
    padding: 12px 18px 15px;
    color: #344b40;
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
}

.kua-chat-page * {
    box-sizing: border-box;
}

.kua-chat-wrap {
    width: 100%;
    max-width: none;
    margin: 0;
    display: flex;
    flex-direction: column;
    flex: 1;
    min-height: 0;
}

.kua-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #64796b;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none !important;
    margin-top: 12px;
    flex-shrink: 0;
}

.kua-back:hover {
    color: #12804e;
}

/* Informasi konsultasi */

.kua-info-card {
    background: #fff;
    border: 1px solid #e5ece7;
    border-radius: 13px;
    padding: 15px 20px;
    margin-bottom: 12px;
    flex-shrink: 0;
}

.kua-info-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    flex-wrap: wrap;
}

.kua-info-code {
    color: #13814f;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .6px;
}

.kua-info-card h4 {
    color: #304c3b;
    font-size: 17px;
    font-weight: 700;
    margin: 5px 0 12px;
}

.kua-info-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px 18px;
    font-size: 12px;
    color: #84938a;
}

.kua-info-meta i {
    color: #6eaa85;
    margin-right: 5px;
}

.kua-status {
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.kua-status-menunggu {
    background: #fff4d8;
    color: #9c7308;
}

.kua-status-diproses {
    background: #e4f1ff;
    color: #3479b5;
}

.kua-status-selesai {
    background: #e1f4e8;
    color: #198452;
}

.kua-status-dibatalkan {
    background: #fde8e8;
    color: #ba4d4d;
}

/* =========================================================
   CHAT PANEL
========================================================= */

.kua-chat-card {
    background: #fff;
    border: 1px solid #e1eae4;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(36, 75, 50, .035);

    flex: 1;
    min-height: 0;
    display: flex;
    flex-direction: column;
}

.kua-chat-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 18px;
    background: #fff;
    border-bottom: 1px solid #e9efeb;
    flex-shrink: 0;
}

.kua-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #e3f2e8;
    color: #168250;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 18px;
}

.kua-chat-header h5 {
    margin: 0;
    font-size: 14px;
    font-weight: 700;
    color: #344b3d;
}

.kua-chat-header small {
    color: #8a9a90;
    font-size: 11px;
}

.kua-online-dot {
    width: 7px;
    height: 7px;
    background: #27ae68;
    display: inline-block;
    border-radius: 50%;
    margin-right: 4px;
}

/* Area pesan */

.kua-chat-body {
    flex: 1;
    min-height: 0;
    height: auto;
    overflow-y: auto;
    padding: 22px 25px;
    background-color: #edf2ee;
    background-image: radial-gradient(
        rgba(125, 159, 136, .09) .8px,
        transparent .8px
    );
    background-size: 18px 18px;
    scroll-behavior: smooth;
    overscroll-behavior: contain;
}

.kua-chat-body::-webkit-scrollbar {
    width: 6px;
}

.kua-chat-body::-webkit-scrollbar-thumb {
    background: #c6d7cc;
    border-radius: 10px;
}

/* Tanggal */

.kua-chat-date {
    text-align: center;
    margin: 5px 0 20px;
}

.kua-chat-date span {
    display: inline-block;
    background: #fff;
    color: #829087;
    font-size: 10px;
    border-radius: 8px;
    padding: 6px 12px;
    box-shadow: 0 1px 2px rgba(0,0,0,.04);
}

/* Bubble */

.kua-message-row {
    display: flex;
    width: 100%;
    margin-bottom: 12px;
}

.kua-message-row.mine {
    justify-content: flex-end;
}

.kua-message-row.other {
    justify-content: flex-start;
}

.kua-message-bubble {
    position: relative;
    max-width: 72%;
    min-width: 100px;
    border-radius: 12px;
    padding: 9px 12px 7px;
    font-size: 13px;
    line-height: 1.6;
    box-shadow: 0 1px 1px rgba(0,0,0,.04);
    overflow-wrap: anywhere;
}

.kua-message-bubble.mine {
    background: #d9f4df;
    color: #344b3d;
    border-top-right-radius: 3px;
}

.kua-message-bubble.other {
    background: #fff;
    color: #3d4c43;
    border-top-left-radius: 3px;
}

.kua-message-sender {
    color: #178050;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 3px;
}

.kua-message-text {
    white-space: pre-wrap;
    word-break: break-word;
}

.kua-message-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 5px;
    margin-top: 4px;
    color: #829087;
    font-size: 9px;
}

.kua-message-footer .read-icon {
    color: #53a6a2;
}

/* Audio */

.kua-audio {
    width: 270px;
    max-width: 100%;
    height: 42px;
    display: block;
    margin-top: 5px;
}

.kua-audio-label {
    font-size: 11px;
    color: #718176;
    margin-bottom: 2px;
}

/* Empty chat */

.kua-chat-empty {
    text-align: center;
    padding: 70px 15px;
    color: #83948a;
}

.kua-chat-empty i {
    font-size: 35px;
    color: #a5c3af;
    margin-bottom: 12px;
}

.kua-chat-empty h6 {
    font-weight: 700;
    color: #66796c;
}

/* =========================================================
   COMPOSER - TETAP DI BAWAH
========================================================= */

.kua-composer {
    padding: 12px 15px;
    background: #f9fbfa;
    border-top: 1px solid #e6ede8;
    flex-shrink: 0;
    position: relative;
    z-index: 5;
}

.kua-composer-form {
    display: flex;
    align-items: flex-end;
    gap: 9px;
}

.kua-text-wrap {
    flex: 1;
    min-width: 0;
    background: #fff;
    border: 1px solid #dce8e0;
    border-radius: 13px;
    padding: 5px 12px;
    transition: border .2s;
}

.kua-text-wrap:focus-within {
    border-color: #7eb794;
}

.kua-text-wrap textarea {
    width: 100%;
    border: none !important;
    outline: none !important;
    resize: none;
    max-height: 130px;
    min-height: 38px;
    padding: 7px 0;
    font-size: 13px;
    background: transparent;
    box-shadow: none !important;
}

.kua-chat-btn {
    border: none;
    outline: none !important;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    cursor: pointer;
    transition: .2s;
}

.kua-chat-btn:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.kua-mic-btn {
    background: #e5f1e9;
    color: #168250;
}

.kua-mic-btn:hover {
    background: #d4e9db;
}

.kua-send-btn {
    background: #168454;
    color: white;
}

.kua-send-btn:hover {
    background: #106b43;
    color: white;
}

.kua-mic-btn.recording {
    background: #ffe2e2;
    color: #d83232;
    animation: kuaPulse 1s infinite;
}

@keyframes kuaPulse {
    0% {
        box-shadow: 0 0 0 0 rgba(216, 50, 50, .25);
    }
    70% {
        box-shadow: 0 0 0 8px rgba(216, 50, 50, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(216, 50, 50, 0);
    }
}

/* Recording */

.kua-recording-bar {
    display: none;
    align-items: center;
    justify-content: space-between;
    background: #fff1f1;
    border: 1px solid #f5d6d6;
    padding: 9px 12px;
    border-radius: 10px;
    margin-bottom: 10px;
}

.kua-recording-bar.active {
    display: flex;
}

.kua-recording-info {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #cf3535;
    font-size: 12px;
    font-weight: 600;
}

.kua-recording-dot {
    width: 8px;
    height: 8px;
    background: #e53939;
    border-radius: 50%;
    animation: kuaBlink 1s infinite;
}

@keyframes kuaBlink {
    50% {
        opacity: .25;
    }
}

.kua-recording-time {
    font-size: 12px;
    color: #c93636;
    font-weight: 700;
}

/* Preview */

.kua-audio-preview {
    display: none;
    background: white;
    border: 1px solid #dce8e0;
    border-radius: 11px;
    padding: 10px 12px;
    margin-bottom: 10px;
}

.kua-audio-preview.active {
    display: block;
}

.kua-preview-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 7px;
}

.kua-preview-top strong {
    color: #168250;
    font-size: 12px;
}

.kua-preview-remove {
    border: none;
    background: transparent;
    color: #dc4545;
    cursor: pointer;
}

.kua-audio-preview audio {
    width: 100%;
    height: 38px;
}

.kua-file-note {
    color: #819087;
    font-size: 10px;
    padding: 5px 2px 0;
}

.kua-closed {
    text-align: center;
    padding: 15px;
    background: #f6f3e9;
    color: #897744;
    font-size: 12px;
    flex-shrink: 0;
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width:768px) {
    .kua-chat-page {
        height: calc(100dvh - 110px);
        min-height: 520px;
        padding: 8px 10px 12px;
    }

    .kua-info-card {
        padding: 12px;
    }

    .kua-info-card h4 {
        font-size: 15px;
    }

    .kua-chat-body {
        padding: 15px 10px;
    }

    .kua-message-bubble {
        max-width: 88%;
    }

    .kua-chat-header {
        padding: 10px 12px;
    }

    .kua-composer {
        padding: 10px;
    }

    .kua-audio {
        width: 230px;
    }

    .kua-info-meta {
        gap: 7px 12px;
    }
}
</style>

<div class="kua-chat-page">
<div class="kua-chat-wrap">

    {{-- RINGKASAN KONSULTASI --}}

    <div class="kua-info-card">
        <div class="kua-info-top">
            <div>
                <div class="kua-info-code">
                    {{ $konsultasi->kodeKonsultasi }}
                </div>

                <h4>{{ $konsultasi->judul }}</h4>
            </div>

            <span class="kua-status kua-status-{{ $status }}">
                {{ $statusLabel }}
            </span>
        </div>

        <div class="kua-info-meta">
            <span>
                <i class="fas fa-folder-open"></i>
                {{ $kategoriLabel }}
            </span>

            <span>
                <i class="fas fa-user-tie"></i>
                {{ $konsultasi->petugas->nama ?? 'Petugas belum ditugaskan' }}
            </span>

            <span>
                <i class="far fa-calendar"></i>
                {{ $konsultasi->created_at?->format('d M Y') ?? '-' }}
            </span>
        </div>
    </div>

    {{-- CHAT PANEL --}}

    <div class="kua-chat-card">

        {{-- HEADER --}}

        <div class="kua-chat-header">
            <div class="kua-avatar">
                <i class="fas fa-user-tie"></i>
            </div>

            <div>
                <h5>
                    {{ $konsultasi->petugas->nama ?? 'Petugas KUA' }}
                </h5>

                <small>
                    <span class="kua-online-dot"></span>
                    KUA Konsultasi · {{ $statusLabel }}
                </small>
            </div>
        </div>

        {{-- AREA PESAN --}}

        <div class="kua-chat-body" id="kuaChatBody">

            @forelse($konsultasi->pesan as $pesan)

                @php
                    $pesanSaya = $pesan->pengirim === 'masyarakat'
                        && (int) $pesan->masyarakatId === (int) auth('masyarakat')->id();
                @endphp

                <div class="kua-message-row {{ $pesanSaya ? 'mine' : 'other' }}">

                    <div class="kua-message-bubble {{ $pesanSaya ? 'mine' : 'other' }}">

                        @if(!$pesanSaya)
                            <div class="kua-message-sender">
                                {{ $pesan->petugas->nama ?? 'Petugas KUA' }}
                            </div>
                        @else
                            <div class="kua-message-sender">
                                Anda
                            </div>
                        @endif

                        @if($pesan->pesan)
                            <div class="kua-message-text">{{ $pesan->pesan }}</div>
                        @endif

                        {{-- VOICE NOTE --}}

                        @if($pesan->fileAudio)
                            <div class="kua-audio-label">
                                <i class="fas fa-microphone mr-1"></i>
                                Voice note
                            </div>

                            <audio class="kua-audio" controls preload="metadata">
                                <source
                                    src="{{ asset('storage/'.$pesan->fileAudio) }}"
                                    type="audio/wav"
                                >
                                Browser Anda tidak mendukung audio.
                            </audio>
                        @endif

                        <div class="kua-message-footer">
                            {{ $pesan->created_at?->format('H:i') ?? '' }}

                            @if($pesanSaya)
                                <i class="fas fa-check-double read-icon"></i>
                            @endif
                        </div>

                    </div>
                </div>

            @empty

                <div class="kua-chat-empty">
                    <i class="far fa-comments d-block"></i>
                    <h6>Belum ada percakapan</h6>
                    <p class="mb-0">
                        Kirim pesan pertama untuk memulai konsultasi.
                    </p>
                </div>

            @endforelse

        </div>

        {{-- COMPOSER --}}

        @if($chatAktif)

            <div class="kua-composer">

                {{-- ERROR VALIDASI --}}

                @if($errors->any())
                    <div class="alert alert-danger py-2 small">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                {{-- RECORDING INDICATOR --}}

                <div class="kua-recording-bar" id="kuaRecordingBar">
                    <div class="kua-recording-info">
                        <span class="kua-recording-dot"></span>
                        <span>Sedang merekam voice note</span>
                    </div>

                    <span class="kua-recording-time" id="kuaRecordingTime">
                        00:00
                    </span>
                </div>

                {{-- AUDIO PREVIEW --}}

                <div class="kua-audio-preview" id="kuaAudioPreview">

                    <div class="kua-preview-top">
                        <strong>
                            <i class="fas fa-check-circle mr-1"></i>
                            Voice note siap dikirim
                        </strong>

                        <button
                            type="button"
                            class="kua-preview-remove"
                            id="kuaRemoveAudio"
                            title="Hapus rekaman"
                        >
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>

                    <audio id="kuaPreviewPlayer" controls></audio>

                    <div class="kua-file-note" id="kuaAudioFileInfo"></div>
                </div>

                {{-- FORM PESAN --}}

                <form
                    id="kuaChatForm"
                    action="{{ route('konsultasi.masyarakat.pesan.store', $konsultasi->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf

                    <div class="kua-composer-form">

                        <div class="kua-text-wrap">

                            <textarea
                                name="pesan"
                                id="kuaMessageInput"
                                rows="1"
                                maxlength="10000"
                                placeholder="Ketik pesan konsultasi..."
                            >{{ old('pesan') }}</textarea>

                            <input
                                type="file"
                                name="fileAudio"
                                id="kuaAudioFile"
                                accept="audio/wav,.wav"
                                hidden
                            >

                        </div>

                        {{-- MICROPHONE --}}

                        <button
                            type="button"
                            class="kua-chat-btn kua-mic-btn"
                            id="kuaMicButton"
                            title="Rekam voice note"
                        >
                            <i class="fas fa-microphone" id="kuaMicIcon"></i>
                        </button>

                        {{-- SEND --}}

                        <button
                            type="submit"
                            class="kua-chat-btn kua-send-btn"
                            id="kuaSendButton"
                            title="Kirim pesan"
                        >
                            <i class="fas fa-paper-plane"></i>
                        </button>

                    </div>
                </form>

                <div class="text-right mt-1">
                    <small class="text-muted" style="font-size:10px">
                        <i class="fas fa-info-circle mr-1"></i>
                        Tekan mikrofon untuk merekam VN, tekan kembali untuk berhenti.
                    </small>
                </div>

            </div>

        @else

            <div class="kua-closed">
                <i class="fas fa-lock mr-1"></i>

                Konsultasi ini telah
                {{ $status === 'selesai' ? 'diselesaikan' : 'ditutup' }}.

                Pengiriman pesan sudah tidak tersedia.
            </div>

        @endif

    </div>

    {{-- KEMBALI --}}

    <div class="text-right">
        <a
            href="{{ route('konsultasi.masyarakat.index') }}"
            class="kua-back"
        >
            <i class="fas fa-arrow-left"></i>
            Kembali ke Riwayat Konsultasi
        </a>
    </div>

</div>
</div>

{{-- =========================================================
     JAVASCRIPT CHAT DAN VOICE NOTE
========================================================= --}}

@if($chatAktif)

<script>
document.addEventListener('DOMContentLoaded', function () {

    const chatBody = document.getElementById('kuaChatBody');
    const chatForm = document.getElementById('kuaChatForm');
    const messageInput = document.getElementById('kuaMessageInput');

    const micButton = document.getElementById('kuaMicButton');
    const micIcon = document.getElementById('kuaMicIcon');

    const recordingBar = document.getElementById('kuaRecordingBar');
    const recordingTime = document.getElementById('kuaRecordingTime');

    const audioPreview = document.getElementById('kuaAudioPreview');
    const previewPlayer = document.getElementById('kuaPreviewPlayer');

    const removeAudioButton = document.getElementById('kuaRemoveAudio');
    const audioFileInput = document.getElementById('kuaAudioFile');
    const audioFileInfo = document.getElementById('kuaAudioFileInfo');

    let audioContext = null;
    let audioStream = null;

    let sourceNode = null;
    let processorNode = null;
    let muteNode = null;

    let audioChunks = [];

    let recordedBlob = null;
    let previewUrl = null;

    let timerInterval = null;
    let recordingStart = null;

    let isRecording = false;
    let isStarting = false;

    let sampleRate = 44100;

    // =====================================================
    // SCROLL CHAT
    // =====================================================

    function scrollChatToBottom() {
        if (chatBody) {
            chatBody.scrollTop = chatBody.scrollHeight;
        }
    }

    scrollChatToBottom();

    // =====================================================
    // TEXTAREA
    // =====================================================

    if (messageInput) {
        messageInput.addEventListener('input', function () {
            this.style.height = 'auto';

            this.style.height =
                Math.min(this.scrollHeight, 130) + 'px';
        });
    }

    // =====================================================
    // TIMER
    // =====================================================

    function formatDuration(seconds) {
        return String(Math.floor(seconds / 60)).padStart(2, '0')
            + ':' +
            String(seconds % 60).padStart(2, '0');
    }

    function startTimer() {
        recordingStart = Date.now();

        recordingTime.textContent = '00:00';

        timerInterval = setInterval(function () {
            const seconds = Math.floor(
                (Date.now() - recordingStart) / 1000
            );

            recordingTime.textContent = formatDuration(seconds);

        }, 500);
    }

    function stopTimer() {
        if (timerInterval) {
            clearInterval(timerInterval);
            timerInterval = null;
        }
    }

    // =====================================================
    // RESET UI
    // =====================================================

    function resetRecorderUI() {
        isRecording = false;
        isStarting = false;

        micButton.disabled = false;

        micButton.classList.remove('recording');

        micIcon.className = 'fas fa-microphone';

        recordingBar.classList.remove('active');

        stopTimer();
    }

    // =====================================================
    // RELEASE MICROPHONE
    // =====================================================

    function releaseMicrophone() {
        if (audioStream) {

            audioStream.getTracks().forEach(function (track) {
                track.stop();
            });

            audioStream = null;
        }
    }

    async function closeAudioContext() {
        if (audioContext) {

            const context = audioContext;

            audioContext = null;

            try {
                if (context.state !== 'closed') {
                    await context.close();
                }
            } catch (error) {
                console.warn('AudioContext:', error);
            }
        }
    }

    // =====================================================
    // MERGE AUDIO CHUNKS
    // =====================================================

    function mergeAudioChunks(chunks) {

        let totalLength = 0;

        chunks.forEach(function (chunk) {
            totalLength += chunk.length;
        });

        const result = new Float32Array(totalLength);

        let offset = 0;

        chunks.forEach(function (chunk) {

            result.set(chunk, offset);

            offset += chunk.length;
        });

        return result;
    }

    // =====================================================
    // WAV ENCODER
    // =====================================================

    function encodeWav(samples, rate) {

        const bytesPerSample = 2;

        const dataLength = samples.length * bytesPerSample;

        const buffer = new ArrayBuffer(44 + dataLength);

        const view = new DataView(buffer);

        function writeString(offset, value) {

            for (let i = 0; i < value.length; i++) {

                view.setUint8(
                    offset + i,
                    value.charCodeAt(i)
                );
            }
        }

        writeString(0, 'RIFF');

        view.setUint32(4, 36 + dataLength, true);

        writeString(8, 'WAVE');

        writeString(12, 'fmt ');

        view.setUint32(16, 16, true);

        view.setUint16(20, 1, true);

        view.setUint16(22, 1, true);

        view.setUint32(24, rate, true);

        view.setUint32(28, rate * bytesPerSample, true);

        view.setUint16(32, bytesPerSample, true);

        view.setUint16(34, 16, true);

        writeString(36, 'data');

        view.setUint32(40, dataLength, true);

        let offset = 44;

        for (let i = 0; i < samples.length; i++) {

            let value = Math.max(
                -1,
                Math.min(1, samples[i])
            );

            value = value < 0
                ? value * 0x8000
                : value * 0x7FFF;

            view.setInt16(offset, value, true);

            offset += 2;
        }

        return new Blob([buffer], {
            type: 'audio/wav'
        });
    }

    // =====================================================
    // START RECORDING
    // =====================================================

    async function startRecording() {

        if (isStarting || isRecording) return;

        if (
            !navigator.mediaDevices ||
            !navigator.mediaDevices.getUserMedia
        ) {
            alert(
                'Browser tidak mendukung mikrofon. Gunakan Chrome terbaru melalui localhost.'
            );

            return;
        }

        const AudioContextClass =
            window.AudioContext || window.webkitAudioContext;

        if (!AudioContextClass) {

            alert('Browser tidak mendukung perekaman audio.');

            return;
        }

        isStarting = true;

        micButton.disabled = true;

        try {

            audioChunks = [];

            audioStream = await navigator.mediaDevices.getUserMedia({

                audio: {
                    channelCount: { ideal: 1 },
                    echoCancellation: true,
                    noiseSuppression: true,
                    autoGainControl: true
                }

            });

            const tracks = audioStream.getAudioTracks();

            if (
                !tracks.length ||
                tracks[0].readyState !== 'live' ||
                !tracks[0].enabled
            ) {
                throw new Error('Track mikrofon tidak aktif.');
            }

            console.log('Mikrofon:', tracks[0].label);

            console.log(
                'Pengaturan:',
                tracks[0].getSettings()
            );

            audioContext = new AudioContextClass();

            if (audioContext.state === 'suspended') {
                await audioContext.resume();
            }

            sampleRate = audioContext.sampleRate;

            sourceNode = audioContext.createMediaStreamSource(
                audioStream
            );

            processorNode = audioContext.createScriptProcessor(
                4096,
                1,
                1
            );

            muteNode = audioContext.createGain();

            muteNode.gain.value = 0;

            processorNode.onaudioprocess = function (event) {

                if (!isRecording) return;

                const input =
                    event.inputBuffer.getChannelData(0);

                const copy = new Float32Array(input.length);

                copy.set(input);

                audioChunks.push(copy);
            };

            sourceNode.connect(processorNode);

            processorNode.connect(muteNode);

            muteNode.connect(audioContext.destination);

            isRecording = true;
            isStarting = false;

            micButton.disabled = false;

            micButton.classList.add('recording');

            micIcon.className = 'fas fa-stop';

            recordingBar.classList.add('active');

            startTimer();

            console.log('Perekaman dimulai.');

            console.log('Sample rate:', sampleRate);

        } catch (error) {

            console.error(
                'Gagal memulai perekaman:',
                error
            );

            resetRecorderUI();

            releaseMicrophone();

            await closeAudioContext();

            alert(
                'Mikrofon gagal digunakan. Periksa izin mikrofon Chrome dan perangkat input audio.'
            );
        }
    }

    // =====================================================
    // STOP RECORDING
    // =====================================================

    async function stopRecording() {

        if (!isRecording) return;

        isRecording = false;

        resetRecorderUI();

        if (processorNode) {

            processorNode.onaudioprocess = null;

            try {
                processorNode.disconnect();
            } catch (error) {}

            processorNode = null;
        }

        if (sourceNode) {

            try {
                sourceNode.disconnect();
            } catch (error) {}

            sourceNode = null;
        }

        if (muteNode) {

            try {
                muteNode.disconnect();
            } catch (error) {}

            muteNode = null;
        }

        releaseMicrophone();

        await closeAudioContext();

        if (!audioChunks.length) {

            alert(
                'Tidak ada sampel suara yang berhasil direkam.'
            );

            return;
        }

        const samples = mergeAudioChunks(audioChunks);

        audioChunks = [];

        if (samples.length < sampleRate * 0.25) {

            alert(
                'Rekaman terlalu singkat. Coba rekam minimal satu detik.'
            );

            return;
        }

        // ANALISIS SUARA

        let peak = 0;
        let total = 0;

        for (let i = 0; i < samples.length; i++) {

            const value = Math.abs(samples[i]);

            if (value > peak) {
                peak = value;
            }

            total += samples[i] * samples[i];
        }

        const rms = Math.sqrt(total / samples.length);

        console.log('===== PEMERIKSAAN AUDIO =====');

        console.log('Jumlah sampel:', samples.length);

        console.log('Sample rate:', sampleRate);

        console.log('Peak:', peak);

        console.log('RMS:', rms);

        console.log('=============================');

        if (!Number.isFinite(peak) || peak < 0.001) {

            alert(
                'Mikrofon belum menangkap suara. Periksa izin dan perangkat input mikrofon.'
            );

            return;
        }

        const wavBlob = encodeWav(
            samples,
            sampleRate
        );

        if (
            !wavBlob.size ||
            wavBlob.size > 10 * 1024 * 1024
        ) {

            alert(
                'Ukuran rekaman kosong atau melebihi 10 MB.'
            );

            return;
        }

        recordedBlob = wavBlob;

        showAudioPreview(wavBlob);
    }

    // =====================================================
    // SHOW PREVIEW
    // =====================================================

    function showAudioPreview(blob) {

        removeAudioPreview();

        recordedBlob = blob;

        previewUrl = URL.createObjectURL(blob);

        previewPlayer.src = previewUrl;

        previewPlayer.preload = 'auto';

        previewPlayer.onerror = function () {

            console.error(
                'Preview error:',
                previewPlayer.error
            );

            alert(
                'Preview audio gagal dibuka oleh browser.'
            );
        };

        previewPlayer.load();

        audioPreview.classList.add('active');

        audioFileInfo.textContent =
            'Format WAV · ' +
            (blob.size / 1024).toFixed(1) +
            ' KB';

        const audioFile = new File(

            [blob],

            'voice-note-' + Date.now() + '.wav',

            {
                type: 'audio/wav',
                lastModified: Date.now()
            }

        );

        const transfer = new DataTransfer();

        transfer.items.add(audioFile);

        audioFileInput.files = transfer.files;

        console.log(
            'File audio siap dikirim:',
            blob.size,
            'bytes'
        );
    }

    // =====================================================
    // REMOVE AUDIO PREVIEW
    // =====================================================

    function removeAudioPreview() {

        if (previewPlayer) {

            previewPlayer.pause();

            previewPlayer.removeAttribute('src');

            previewPlayer.load();
        }

        if (previewUrl) {

            URL.revokeObjectURL(previewUrl);

            previewUrl = null;
        }

        audioFileInput.value = '';

        audioPreview.classList.remove('active');

        audioFileInfo.textContent = '';

        recordedBlob = null;
    }

    // =====================================================
    // MICROPHONE BUTTON
    // =====================================================

    micButton.addEventListener('click', async function () {

        if (isStarting) return;

        if (isRecording) {

            await stopRecording();

            return;
        }

        if (recordedBlob) {

            const lanjut = confirm(
                'Rekaman sebelumnya akan diganti. Lanjut merekam?'
            );

            if (!lanjut) return;

            removeAudioPreview();
        }

        await startRecording();
    });

    // =====================================================
    // REMOVE BUTTON
    // =====================================================

    removeAudioButton.addEventListener(
        'click',
        removeAudioPreview
    );

    // =====================================================
    // SUBMIT CHAT
    // =====================================================

    chatForm.addEventListener('submit', function (event) {

        const text = messageInput.value.trim();

        const hasAudio =
            audioFileInput.files &&
            audioFileInput.files.length > 0;

        if (isRecording || isStarting) {

            event.preventDefault();

            alert(
                'Tunggu dan hentikan proses rekaman terlebih dahulu.'
            );

            return;
        }

        if (!text && !hasAudio) {

            event.preventDefault();

            alert(
                'Silakan tulis pesan atau rekam voice note terlebih dahulu.'
            );

            messageInput.focus();

            return;
        }

        const sendButton =
            document.getElementById('kuaSendButton');

        sendButton.disabled = true;

        sendButton.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i>';
    });

    // =====================================================
    // CLEANUP
    // =====================================================

    window.addEventListener('beforeunload', function () {

        stopTimer();

        if (processorNode) {

            try {
                processorNode.disconnect();
            } catch (error) {}
        }

        if (sourceNode) {

            try {
                sourceNode.disconnect();
            } catch (error) {}
        }

        releaseMicrophone();

        if (
            audioContext &&
            audioContext.state !== 'closed'
        ) {
            audioContext.close();
        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }
    });

});
</script>

@endif

@endsection
