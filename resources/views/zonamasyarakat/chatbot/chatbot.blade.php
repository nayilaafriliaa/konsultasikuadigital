@extends('layouts.appmasyarakat')

@section('title', 'Chatbot KUA')

@section('content')

<style>
    .chatbot-page {
        width: 100%;
        padding: 8px 15px 12px 5px;
        color: #263b32;
    }

    .chatbot-heading {
        margin-bottom: 13px;
    }

    .chatbot-heading h4 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .chatbot-heading p {
        font-size: 12px;
        color: #819087;
        margin: 0;
    }

    /* CARD DENGAN TINGGI TETAP */
    .chatbot-card {
        width: 100%;
        height: calc(100vh - 145px);
        min-height: 430px;
        max-height: 540px;
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid #e5eee8;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(30, 80, 55, .05);
    }

    /* HEADER */
    .chatbot-header {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px 18px;
        background: #f1f8f3;
        border-bottom: 1px solid #e5eee8;
        flex-shrink: 0;
    }

    .chatbot-avatar {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #168653;
        color: white;
        font-size: 19px;
        flex-shrink: 0;
    }

    .chatbot-header h4 {
        margin: 0 0 3px;
        font-size: 14px;
        font-weight: 700;
    }

    .chatbot-status {
        font-size: 11px;
        color: #168653;
    }

    .chatbot-status::before {
        content: "";
        display: inline-block;
        width: 7px;
        height: 7px;
        background: #22a568;
        border-radius: 50%;
        margin-right: 5px;
    }

    /* AREA PERCAKAPAN */
    .chatbot-body {
        flex: 1;
        min-height: 0;
        height: auto;
        overflow-y: auto;
        padding: 18px 22px;
        background: #fcfefd;
        scroll-behavior: smooth;
        overscroll-behavior: contain;
    }

    .chatbot-body::-webkit-scrollbar {
        width: 5px;
    }

    .chatbot-body::-webkit-scrollbar-thumb {
        background: #dce9df;
        border-radius: 10px;
    }

    /* SAMBUTAN */
    .welcome-message {
        max-width: 480px;
        text-align: center;
        margin: 25px auto 15px;
    }

    .welcome-icon {
        width: 53px;
        height: 53px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        border-radius: 16px;
        background: #e7f5ec;
        color: #168653;
        font-size: 24px;
    }

    .welcome-message h4 {
        font-weight: 700;
        font-size: 17px;
        margin-bottom: 7px;
    }

    .welcome-message p {
        color: #819087;
        font-size: 12px;
        line-height: 1.65;
        margin-bottom: 0;
    }

    /* PESAN */
    .chat-message {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-bottom: 17px;
    }

    .chat-message.user {
        justify-content: flex-end;
    }

    .message-avatar {
        width: 31px;
        height: 31px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #e7f5ec;
        color: #168653;
        font-size: 12px;
    }

    .message-content {
        max-width: 76%;
        min-width: 0;
    }

    .message-bubble {
        padding: 10px 14px;
        border-radius: 5px 14px 14px 14px;
        background: #eff5f0;
        color: #34483c;
        font-size: 13px;
        line-height: 1.7;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .chat-message.user .message-bubble {
        background: #168653;
        color: white;
        border-radius: 14px 5px 14px 14px;
    }

    .message-time {
        margin-top: 4px;
        font-size: 10px;
        color: #9aa79f;
    }

    .chat-message.user .message-time {
        text-align: right;
    }

    /* SARAN PERTANYAAN */
    .suggestion-area {
        padding: 0 22px 12px;
        background: #fcfefd;
        flex-shrink: 0;
    }

    .suggestion-title {
        margin-bottom: 8px;
        font-size: 11px;
        color: #87958c;
    }

    .suggestion-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .suggestion-btn {
        padding: 7px 11px;
        border: 1px solid #dcebe1;
        border-radius: 20px;
        background: white;
        color: #168653;
        font-size: 11px;
        transition: .2s;
        cursor: pointer;
    }

    .suggestion-btn:hover {
        background: #eaf6ee;
        border-color: #168653;
    }

    /* INPUT */
    .chatbot-footer {
        padding: 12px 18px 13px;
        background: white;
        border-top: 1px solid #e8eee9;
        flex-shrink: 0;
    }

    .chat-input-wrapper {
        display: flex;
        align-items: flex-end;
        gap: 10px;
        padding: 6px 8px 6px 14px;
        border: 1px solid #dce8df;
        border-radius: 13px;
        background: white;
        transition: .2s;
    }

    .chat-input-wrapper:focus-within {
        border-color: #168653;
        box-shadow: 0 0 0 3px rgba(22, 134, 83, .07);
    }

    #pesanChatbot {
        flex: 1;
        min-width: 0;
        min-height: 38px;
        max-height: 90px;
        resize: none;
        border: none;
        outline: none;
        padding: 9px 0;
        font-size: 13px;
        color: #34483c;
        box-shadow: none;
        background: transparent;
    }

    #pesanChatbot:focus {
        box-shadow: none;
    }

    #btnKirim {
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        border: none;
        border-radius: 11px;
        background: #168653;
        color: white;
        transition: .2s;
        cursor: pointer;
    }

    #btnKirim:hover {
        background: #106d42;
    }

    #btnKirim:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    .chatbot-note {
        margin-top: 8px;
        text-align: center;
        color: #9aa79f;
        font-size: 10px;
    }

    /* LOADING */
    .typing-indicator {
        padding: 10px 13px;
        background: #eff5f0;
        border-radius: 12px;
        color: #819087;
        font-size: 12px;
    }

    /* TABLET DAN HP */
    @media(max-width: 768px) {
        .chatbot-page {
            padding: 8px 8px 12px;
        }

        .chatbot-heading h4 {
            font-size: 18px;
        }

        .chatbot-card {
            height: calc(100dvh - 190px);
            min-height: 400px;
            max-height: none;
        }

        .chatbot-header {
            padding: 12px;
        }

        .chatbot-body {
            flex: 1;
            min-height: 0;
            height: auto;
            padding: 15px 12px;
        }

        .welcome-message {
            margin-top: 25px;
        }

        .message-content {
            max-width: 85%;
        }

        .suggestion-area {
            padding: 0 12px 12px;
        }

        .chatbot-footer {
            padding: 11px 12px;
        }
    }

    /* LAYAR DESKTOP PENDEK */
    @media(max-height: 650px) and (min-width: 769px) {
        .chatbot-card {
            height: calc(100vh - 115px);
            min-height: 400px;
            max-height: 540px;
        }
    }
</style>

<div class="chatbot-page">

    {{-- JUDUL --}}
    <div class="chatbot-heading">
        <h4>Chatbot KUA</h4>
        <p>Asisten informasi untuk membantu Anda mengenal layanan KUA.</p>
    </div>

    <div class="chatbot-card">

        {{-- HEADER --}}
        <div class="chatbot-header">
            <div class="chatbot-avatar">
                <i class="fas fa-robot"></i>
            </div>

            <div>
                <h4>Asisten KUA Konsultasi</h4>
                <div class="chatbot-status">
                    Siap membantu Anda
                </div>
            </div>
        </div>

        {{-- AREA PERCAKAPAN --}}
        <div class="chatbot-body" id="chatbotBody">

            <div class="welcome-message" id="welcomeMessage">

                <div class="welcome-icon">
                    <i class="fas fa-comments"></i>
                </div>

                <h4>Assalamualaikum!</h4>

                <p>
                    Selamat datang di Asisten KUA Konsultasi.
                    Silakan tanyakan informasi mengenai layanan KUA.
                    Saya akan membantu menemukan informasi dari database KUA.
                </p>

            </div>

        </div>

        {{-- SARAN PERTANYAAN --}}
        <div class="suggestion-area" id="suggestionArea">

            <div class="suggestion-title">
                Contoh pertanyaan:
            </div>

            <div class="suggestion-list">

                <button type="button"
                    class="suggestion-btn"
                    onclick="gunakanSaran('Apa saja persyaratan nikah?')">
                    Persyaratan nikah
                </button>

                <button type="button"
                    class="suggestion-btn"
                    onclick="gunakanSaran('Bagaimana cara mengurus wakaf?')">
                    Informasi wakaf
                </button>

                <button type="button"
                    class="suggestion-btn"
                    onclick="gunakanSaran('Apa saja layanan yang tersedia di KUA?')">
                    Layanan KUA
                </button>

            </div>

        </div>

        {{-- INPUT PESAN --}}
        <div class="chatbot-footer">

            <form id="formChatbot">
                @csrf

                <div class="chat-input-wrapper">

                    <textarea
                        id="pesanChatbot"
                        placeholder="Tuliskan pertanyaan Anda..."
                        rows="1"
                        maxlength="2000"
                        required
                    ></textarea>

                    <button type="submit" id="btnKirim">
                        <i class="fas fa-paper-plane"></i>
                    </button>

                </div>
            </form>

            <div class="chatbot-note">
                Informasi bersumber dari database KUA.
                Untuk konsultasi khusus, silakan hubungi petugas.
            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formChatbot');
    const input = document.getElementById('pesanChatbot');
    const body = document.getElementById('chatbotBody');
    const button = document.getElementById('btnKirim');
    const suggestionArea = document.getElementById('suggestionArea');

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.getAttribute('content') ||
    document.querySelector('input[name="_token"]').value;

    function waktuSekarang() {
        return new Date().toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function gulirKePesanTerbaru() {
        requestAnimationFrame(function () {
            body.scrollTop = body.scrollHeight;
        });
    }

    function tambahPesan(teks, pengirim) {

        document.getElementById('welcomeMessage')?.remove();

        const wrapper = document.createElement('div');
        wrapper.className = 'chat-message ' + pengirim;

        const avatar = document.createElement('div');
        avatar.className = 'message-avatar';

        const icon = document.createElement('i');
        icon.className = pengirim === 'user'
            ? 'fas fa-user'
            : 'fas fa-robot';

        avatar.appendChild(icon);

        const content = document.createElement('div');
        content.className = 'message-content';

        const bubble = document.createElement('div');
        bubble.className = 'message-bubble';
        bubble.textContent = teks;

        const time = document.createElement('div');
        time.className = 'message-time';
        time.textContent = waktuSekarang();

        content.appendChild(bubble);
        content.appendChild(time);

        if (pengirim === 'user') {
            wrapper.appendChild(content);
            wrapper.appendChild(avatar);
        } else {
            wrapper.appendChild(avatar);
            wrapper.appendChild(content);
        }

        body.appendChild(wrapper);

        gulirKePesanTerbaru();
    }

    function tampilkanLoading() {

        const loading = document.createElement('div');
        loading.id = 'chatLoading';
        loading.className = 'chat-message';

        const avatar = document.createElement('div');
        avatar.className = 'message-avatar';
        avatar.innerHTML = '<i class="fas fa-robot"></i>';

        const text = document.createElement('div');
        text.className = 'typing-indicator';
        text.textContent = 'Sedang mencari informasi...';

        loading.appendChild(avatar);
        loading.appendChild(text);

        body.appendChild(loading);

        gulirKePesanTerbaru();
    }

    function hapusLoading() {
        document.getElementById('chatLoading')?.remove();
    }

    async function kirimPesan(teks) {

        teks = teks.trim();

        if (!teks || button.disabled) return;

        suggestionArea.style.display = 'none';

        tambahPesan(teks, 'user');

        input.value = '';
        input.style.height = '38px';
        button.disabled = true;

        tampilkanLoading();

        try {

            const response = await fetch(
                @json(route('chatbot.chat')),
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        pesan: teks
                    })
                }
            );

            const data = await response.json();

            hapusLoading();

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || 'Pesan gagal diproses.'
                );
            }

            tambahPesan(data.jawaban, 'bot');

        } catch (error) {

            hapusLoading();

            tambahPesan(
                'Maaf, terjadi gangguan saat memproses pertanyaan Anda. Silakan coba kembali.',
                'bot'
            );

            console.error(error);

        } finally {

            button.disabled = false;
            input.focus();

        }
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        kirimPesan(input.value);
    });

    input.addEventListener('input', function () {
        this.style.height = '38px';
        this.style.height = Math.min(this.scrollHeight, 90) + 'px';
    });

    input.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

    window.gunakanSaran = function (teks) {
        kirimPesan(teks);
    };

});
</script>

@endsection
