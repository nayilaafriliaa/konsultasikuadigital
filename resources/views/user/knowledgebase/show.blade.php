@extends('layouts.appuser')

@section('title', 'Detail Knowledge Base')

@section('content')

<style>
    .kb-page {
        padding: 24px 25px 35px;
        color: #34443d;
    }

    .kb-detail-card {
        background: #fff;
        border: 1px solid #e5ece8;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(30,65,48,.045);
        overflow: hidden;
    }

    .kb-detail-header {
        padding: 21px 24px;
        border-bottom: 1px solid #e9efeb;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .kb-detail-icon {
        width: 48px;
        height: 48px;
        background: #eaf6f0;
        color: #087a55;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .kb-detail-header h4 {
        color: #2e4337;
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 4px;
    }

    .kb-detail-header p {
        color: #89968f;
        font-size: 12px;
        margin: 0;
    }

    .kb-detail-body {
        padding: 25px;
    }

    .kb-section-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 700;
        color: #98a39c;
        margin-bottom: 9px;
    }

    .kb-detail-title {
        font-size: 21px;
        line-height: 1.5;
        font-weight: 700;
        color: #304b3c;
        margin-bottom: 22px;
    }

    .kb-content {
        background: #f9fbf9;
        border: 1px solid #edf1ee;
        border-radius: 9px;
        padding: 20px;
        font-size: 13px;
        line-height: 1.9;
        color: #52635a;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .kb-info-card {
        background: #fff;
        border: 1px solid #e5ece8;
        border-radius: 11px;
        padding: 19px;
        margin-bottom: 16px;
    }

    .kb-info-card h6 {
        font-size: 13px;
        font-weight: 700;
        color: #304b3c;
        margin-bottom: 17px;
    }

    .kb-info-item {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 0;
        border-bottom: 1px solid #edf1ee;
        font-size: 12px;
    }

    .kb-info-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .kb-info-item span {
        color: #89968f;
    }

    .kb-info-item strong {
        color: #42564a;
        text-align: right;
        font-weight: 600;
    }

    .kb-category {
        display: inline-block;
        background: #edf6f1;
        color: #087a55;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .kb-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .kb-status.active {
        background: #e8f7ef;
        color: #16804e;
    }

    .kb-status.inactive {
        background: #fff0ed;
        color: #d45b4d;
    }

    .kb-btn-primary {
        background: #087a55;
        color: #fff;
        border: 1px solid #087a55;
        border-radius: 7px;
        padding: 9px 16px;
        font-size: 12px;
        font-weight: 600;
    }

    .kb-btn-primary:hover {
        background: #056343;
        color: #fff;
    }

    .kb-btn-secondary {
        background: #fff;
        border: 1px solid #dfe7e2;
        color: #68776f;
        border-radius: 7px;
        padding: 9px 16px;
        font-size: 12px;
    }

    @media(max-width:767px) {
        .kb-page {
            padding: 15px 12px;
        }

        .kb-detail-body {
            padding: 17px;
        }

        .kb-detail-title {
            font-size: 18px;
        }
    }
</style>

<div class="kb-page">

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <div>
            <h4 class="font-weight-bold mb-1" style="color:#2e4337;">
                <i class="fas fa-book-open mr-1" style="color:#087a55;"></i>
                Detail Knowledge Base
            </h4>

            <p class="text-muted mb-0" style="font-size:13px;">
                Informasi lengkap mengenai materi pengetahuan.
            </p>
        </div>

        <a href="{{ route('user.knowledgebase.index') }}" class="btn btn-light btn-sm border">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <div class="row">

        {{-- Isi utama --}}
        <div class="col-lg-8">

            <div class="kb-detail-card">

                <div class="kb-detail-header">
                    <div class="kb-detail-icon">
                        <i class="fas fa-brain"></i>
                    </div>

                    <div>
                        <h4>Informasi Pengetahuan</h4>
                        <p>Materi Knowledge Base KUA Konsultasi</p>
                    </div>
                </div>

                <div class="kb-detail-body">

                    <div class="kb-section-label">
                        Judul Pengetahuan
                    </div>

                    <div class="kb-detail-title">
                        {{ $knowledgeBase->judul }}
                    </div>

                    <div class="mb-4">
                        <div class="kb-section-label">
                            Kategori
                        </div>

                        @if($knowledgeBase->kategori)
                            <span class="kb-category">
                                <i class="fas fa-folder mr-1"></i>
                                {{ $knowledgeBase->kategori }}
                            </span>
                        @else
                            <span class="text-muted" style="font-size:12px;">
                                Belum dikategorikan
                            </span>
                        @endif
                    </div>

                    <div class="kb-section-label">
                        Isi Pengetahuan
                    </div>

                    <div class="kb-content">{{ $knowledgeBase->isi }}</div>

                </div>
            </div>

        </div>

        {{-- Informasi tambahan --}}
        <div class="col-lg-4">

            <div class="kb-info-card">
                <h6>
                    <i class="fas fa-info-circle mr-1" style="color:#087a55;"></i>
                    Informasi Data
                </h6>

                <div class="kb-info-item">
                    <span>ID Pengetahuan</span>
                    <strong>#{{ $knowledgeBase->id }}</strong>
                </div>

                <div class="kb-info-item">
                    <span>Pengelola</span>
                    <strong>{{ $knowledgeBase->user->nama ?? 'Tidak diketahui' }}</strong>
                </div>

                <div class="kb-info-item">
                    <span>Status</span>
                    <strong>
                        @if($knowledgeBase->status == 'aktif')
                            <span class="kb-status active">
                                <i class="fas fa-check-circle mr-1"></i> Aktif
                            </span>
                        @else
                            <span class="kb-status inactive">
                                <i class="fas fa-times-circle mr-1"></i> Nonaktif
                            </span>
                        @endif
                    </strong>
                </div>

                <div class="kb-info-item">
                    <span>Dibuat</span>
                    <strong>{{ $knowledgeBase->created_at?->format('d M Y, H:i') ?? '-' }}</strong>
                </div>

                <div class="kb-info-item">
                    <span>Diperbarui</span>
                    <strong>{{ $knowledgeBase->updated_at?->format('d M Y, H:i') ?? '-' }}</strong>
                </div>
            </div>

            <div class="kb-info-card">
                <h6>
                    <i class="fas fa-tools mr-1" style="color:#087a55;"></i>
                    Kelola Pengetahuan
                </h6>

                <p style="font-size:12px;color:#89968f;line-height:1.7;">
                    Perbarui materi jika terdapat perubahan informasi atau ketentuan layanan KUA.
                </p>

                <a
                    href="{{ route('user.knowledgebase.edit', $knowledgeBase->id) }}"
                    class="btn kb-btn-primary btn-block mb-2"
                >
                    <i class="fas fa-edit mr-1"></i>
                    Edit Pengetahuan
                </a>

                <a
                    href="{{ route('user.knowledgebase.index') }}"
                    class="btn kb-btn-secondary btn-block"
                >
                    <i class="fas fa-list mr-1"></i>
                    Daftar Knowledge Base
                </a>
            </div>

        </div>

    </div>

</div>

@endsection