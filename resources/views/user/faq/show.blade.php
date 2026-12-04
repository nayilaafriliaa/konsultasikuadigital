
@extends('layouts.appuser')

@section('title', 'Detail FAQ')

@section('content')

<style>
    .faq-detail-page {
        padding: 24px 25px 35px;
        color: #34443d;
    }

    .faq-detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .faq-title-wrap {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .faq-title-icon {
        width: 49px;
        height: 49px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eaf6f0;
        color: #087a55;
        font-size: 21px;
    }

    .faq-title-wrap h3 {
        margin: 0 0 5px;
        font-size: 21px;
        font-weight: 700;
        color: #263b31;
    }

    .faq-title-wrap p {
        margin: 0;
        color: #89968f;
        font-size: 13px;
    }

    .faq-header-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .faq-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        transition: .2s;
    }

    .faq-btn-back {
        background: #fff;
        color: #66766d;
        border: 1px solid #dfe8e2;
    }

    .faq-btn-back:hover {
        background: #f7faf8;
        color: #087a55;
    }

    .faq-btn-edit {
        background: #087a55;
        color: #fff;
        border: 1px solid #087a55;
    }

    .faq-btn-edit:hover {
        background: #056343;
        color: #fff;
    }

    .faq-panel {
        background: #fff;
        border: 1px solid #e5ece8;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(30, 65, 48, .045);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .faq-panel-heading {
        padding: 17px 20px;
        border-bottom: 1px solid #e9efeb;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .faq-panel-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf6f0;
        color: #087a55;
        border-radius: 10px;
        font-size: 16px;
    }

    .faq-panel-heading h5 {
        margin: 0 0 4px;
        font-size: 14px;
        font-weight: 700;
        color: #34483c;
    }

    .faq-panel-heading p {
        margin: 0;
        color: #929e96;
        font-size: 11px;
    }

    .faq-panel-body {
        padding: 23px;
    }

    .faq-section-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .6px;
        font-weight: 700;
        color: #89978e;
        margin-bottom: 11px;
    }

    .faq-question-box {
        background: #f7fbf8;
        border: 1px solid #e8f0eb;
        border-left: 4px solid #087a55;
        padding: 18px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .faq-question-text {
        font-size: 19px;
        line-height: 1.6;
        font-weight: 700;
        color: #2e493a;
        margin: 0;
    }

    .faq-answer-box {
        padding: 18px;
        background: #fff;
        border: 1px solid #e8eeea;
        border-radius: 8px;
        color: #58685e;
        font-size: 13px;
        line-height: 1.9;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .faq-info-row {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid #edf1ee;
    }

    .faq-info-row:last-child {
        border-bottom: none;
    }

    .faq-info-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f7f3;
        color: #087a55;
        border-radius: 8px;
        font-size: 13px;
    }

    .faq-info-label {
        font-size: 11px;
        color: #929e96;
        margin-bottom: 5px;
    }

    .faq-info-value {
        color: #405348;
        font-size: 12px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .faq-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .faq-status-aktif {
        color: #087a55;
        background: #e7f6ee;
    }

    .faq-status-nonaktif {
        color: #a45c45;
        background: #fff0e9;
    }

    .faq-note {
        background: #f5faf7;
        border: 1px solid #e6f0e9;
        border-radius: 9px;
        padding: 13px 15px;
        color: #6e8175;
        font-size: 11px;
        line-height: 1.7;
    }

    @media(max-width:767px) {
        .faq-detail-page {
            padding: 16px 12px 25px;
        }

        .faq-title-wrap h3 {
            font-size: 18px;
        }

        .faq-panel-body {
            padding: 17px;
        }

        .faq-question-text {
            font-size: 16px;
        }
    }
</style>

<div class="faq-detail-page">

    {{-- HEADER --}}
    <div class="faq-detail-header">

        <div class="faq-title-wrap">
            <div class="faq-title-icon">
                <i class="fas fa-question-circle"></i>
            </div>

            <div>
                <h3>Detail FAQ</h3>
                <p>Lihat informasi lengkap pertanyaan dan jawaban FAQ.</p>
            </div>
        </div>

        <div class="faq-header-actions">
            <a href="{{ route('user.faq.index') }}" class="faq-btn faq-btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>

            <a href="{{ route('user.faq.edit', $faq->id) }}" class="faq-btn faq-btn-edit">
                <i class="fas fa-edit"></i>
                Edit FAQ
            </a>
        </div>

    </div>

    <div class="row">

        {{-- KOLOM KIRI --}}
        <div class="col-lg-8">

            <div class="faq-panel">

                <div class="faq-panel-heading">
                    <div class="faq-panel-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>

                    <div>
                        <h5>Informasi Pertanyaan dan Jawaban</h5>
                        <p>Konten FAQ yang akan dibaca oleh masyarakat.</p>
                    </div>
                </div>

                <div class="faq-panel-body">

                    <div class="faq-section-label">
                        <i class="fas fa-question-circle mr-1"></i>
                        Pertanyaan
                    </div>

                    <div class="faq-question-box">
                        <p class="faq-question-text">
                            {{ $faq->pertanyaan }}
                        </p>
                    </div>

                    <div class="faq-section-label">
                        <i class="fas fa-comment-dots mr-1"></i>
                        Jawaban
                    </div>

                    <div class="faq-answer-box">{{ $faq->jawaban }}</div>

                </div>
            </div>

            <div class="faq-note">
                <i class="fas fa-info-circle mr-1"></i>
                FAQ ini merupakan informasi yang dikelola oleh administrator untuk membantu
                masyarakat memperoleh jawaban atas pertanyaan yang sering diajukan.
            </div>

        </div>

        {{-- KOLOM KANAN --}}
        <div class="col-lg-4">

            <div class="faq-panel">

                <div class="faq-panel-heading">
                    <div class="faq-panel-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>

                    <div>
                        <h5>Informasi Pengelolaan</h5>
                        <p>Detail administrasi FAQ.</p>
                    </div>
                </div>

                <div class="faq-panel-body">

                    <div class="faq-info-row">
                        <div class="faq-info-icon">
                            <i class="fas fa-hashtag"></i>
                        </div>

                        <div>
                            <div class="faq-info-label">ID FAQ</div>
                            <div class="faq-info-value">#{{ $faq->id }}</div>
                        </div>
                    </div>

                    <div class="faq-info-row">
                        <div class="faq-info-icon">
                            <i class="fas fa-user"></i>
                        </div>

                        <div>
                            <div class="faq-info-label">Dibuat Oleh</div>
                            <div class="faq-info-value">
                                {{ $faq->user->nama ?? 'Tidak diketahui' }}
                            </div>
                        </div>
                    </div>

                    <div class="faq-info-row">
                        <div class="faq-info-icon">
                            <i class="fas fa-sort-numeric-down"></i>
                        </div>

                        <div>
                            <div class="faq-info-label">Urutan Tampilan</div>
                            <div class="faq-info-value">{{ $faq->urutan ?? 0 }}</div>
                        </div>
                    </div>

                    <div class="faq-info-row">
                        <div class="faq-info-icon">
                            <i class="fas fa-toggle-on"></i>
                        </div>

                        <div>
                            <div class="faq-info-label">Status FAQ</div>

                            <div class="faq-info-value">
                                @if($faq->status === 'aktif')
                                    <span class="faq-status faq-status-aktif">
                                        <i class="fas fa-check-circle"></i>
                                        Aktif
                                    </span>
                                @else
                                    <span class="faq-status faq-status-nonaktif">
                                        <i class="fas fa-ban"></i>
                                        Nonaktif
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="faq-info-row">
                        <div class="faq-info-icon">
                            <i class="fas fa-calendar-plus"></i>
                        </div>

                        <div>
                            <div class="faq-info-label">Tanggal Dibuat</div>
                            <div class="faq-info-value">
                                {{ $faq->created_at ? $faq->created_at->format('d F Y, H:i') : '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="faq-info-row">
                        <div class="faq-info-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>

                        <div>
                            <div class="faq-info-label">Terakhir Diperbarui</div>
                            <div class="faq-info-value">
                                {{ $faq->updated_at ? $faq->updated_at->format('d F Y, H:i') : '-' }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection
