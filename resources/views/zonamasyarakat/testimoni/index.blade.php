
@extends('layouts.appmasyarakat')

@section('title', 'Testimoni Saya')

@section('content')
<style>
    .testimoni-page {
        width: 100%;
        padding: 28px 30px;
        color: #34443b;
    }

    .testimoni-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .testimoni-header h3 {
        font-size: 25px;
        font-weight: 700;
        color: #26372e;
        margin-bottom: 7px;
    }

    .testimoni-header p {
        font-size: 13px;
        color: #89948d;
        margin: 0;
    }

    .btn-tambah {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 7px;
        background: #16845e;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-tambah:hover {
        background: #106b4b;
        color: #fff;
    }

    .testimoni-summary {
        display: flex;
        align-items: center;
        gap: 25px;
        padding: 18px 0;
        margin-bottom: 22px;
        border-top: 1px solid #e9eeeb;
        border-bottom: 1px solid #e9eeeb;
    }

    .summary-item {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .summary-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #f2f5f2;
        color: #16845e;
    }

    .summary-text small {
        display: block;
        font-size: 11px;
        color: #929b95;
        margin-bottom: 3px;
    }

    .summary-text strong {
        font-size: 17px;
        color: #34443b;
    }

    .testimoni-list {
        width: 100%;
        background: #fff;
        border: 1px solid #e8ede9;
        border-radius: 10px;
        overflow: hidden;
    }

    .list-heading {
        padding: 19px 23px;
        border-bottom: 1px solid #edf0ed;
    }

    .list-heading h5 {
        font-size: 15px;
        font-weight: 700;
        color: #34443b;
        margin: 0;
    }

    .testimoni-item {
        padding: 22px 23px;
        border-bottom: 1px solid #edf0ed;
    }

    .testimoni-item:last-child {
        border-bottom: none;
    }

    .item-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .rating-stars {
        color: #e9ad43;
        font-size: 13px;
        letter-spacing: 2px;
    }

    .rating-empty {
        color: #dce2de;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-menunggu {
        color: #9a6b13;
        background: #fff6df;
    }

    .status-diterbitkan {
        color: #16845e;
        background: #eaf5ee;
    }

    .status-ditolak {
        color: #c0392b;
        background: #fcebea;
    }

    .testimoni-content {
        font-size: 13px;
        line-height: 1.8;
        color: #59665e;
        margin-bottom: 12px;
        white-space: pre-line;
    }

    .testimoni-date {
        font-size: 11px;
        color: #9aa39d;
    }

    .empty-state {
        text-align: center;
        padding: 65px 20px;
    }

    .empty-icon {
        font-size: 38px;
        color: #cbd5ce;
        margin-bottom: 15px;
    }

    .empty-state h5 {
        font-size: 16px;
        font-weight: 700;
        color: #45554b;
        margin-bottom: 8px;
    }

    .empty-state p {
        font-size: 12px;
        color: #929b95;
        margin-bottom: 20px;
    }

    .testimoni-alert {
        border-radius: 8px;
        font-size: 13px;
    }

    .pagination {
        margin: 0;
    }

    .pagination-wrapper {
        padding: 15px 20px;
        border-top: 1px solid #edf0ed;
    }

    @media(max-width: 767px) {
        .testimoni-page {
            padding: 18px 12px;
        }

        .testimoni-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .testimoni-header h3 {
            font-size: 21px;
        }

        .testimoni-summary {
            gap: 15px;
            flex-wrap: wrap;
        }

        .testimoni-item {
            padding: 18px 15px;
        }

        .item-top {
            align-items: flex-start;
        }
    }
</style>

<div class="testimoni-page">

    <div class="testimoni-header">
        <div>
            <h3>Testimoni Saya</h3>
            <p>
                Lihat dan pantau testimoni yang telah Anda kirimkan.
            </p>
        </div>

        <a href="{{ route('testimoni.masyarakat.create') }}"
           class="btn-tambah">
            <i class="fas fa-plus"></i>
            Buat Testimoni
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success testimoni-alert">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger testimoni-alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="testimoni-summary">
        <div class="summary-item">
            <div class="summary-icon">
                <i class="fas fa-comment-alt"></i>
            </div>
            <div class="summary-text">
                <small>Total Testimoni</small>
                <strong>{{ $testimonis->total() }}</strong>
            </div>
        </div>

        <div class="summary-item">
            <div class="summary-icon">
                <i class="fas fa-star"></i>
            </div>
            <div class="summary-text">
                <small>Penilaian</small>
                <strong>1–5 Bintang</strong>
            </div>
        </div>
    </div>

    <div class="testimoni-list">

        <div class="list-heading">
            <h5>Riwayat Testimoni</h5>
        </div>

        @forelse($testimonis as $testimoni)
            <div class="testimoni-item">

                <div class="item-top">
                    <div class="rating-stars">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $testimoni->rating ? '' : 'rating-empty' }}"></i>
                        @endfor
                    </div>

                    <span class="status-badge
                        {{ $testimoni->status === 'diterbitkan' ? 'status-diterbitkan' : '' }}
                        {{ $testimoni->status === 'menunggu' ? 'status-menunggu' : '' }}
                        {{ $testimoni->status === 'ditolak' ? 'status-ditolak' : '' }}">
                        @if($testimoni->status === 'menunggu')
                            <i class="fas fa-clock mr-1"></i> Menunggu
                        @elseif($testimoni->status === 'diterbitkan')
                            <i class="fas fa-check-circle mr-1"></i> Diterbitkan
                        @elseif($testimoni->status === 'ditolak')
                            <i class="fas fa-times-circle mr-1"></i> Ditolak
                        @else
                            {{ ucfirst($testimoni->status) }}
                        @endif
                    </span>
                </div>

                <div class="testimoni-content">
                    {{ $testimoni->isi }}
                </div>

                <div class="testimoni-date">
                    <i class="far fa-calendar-alt mr-1"></i>
                    {{ $testimoni->created_at->format('d M Y, H:i') }}
                </div>

            </div>
        @empty
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="far fa-comment-dots"></i>
                </div>

                <h5>Belum Ada Testimoni</h5>

                <p>
                    Anda belum mengirimkan testimoni.
                    Bagikan pengalaman Anda menggunakan layanan kami.
                </p>

                <a href="{{ route('testimoni.masyarakat.create') }}"
                   class="btn-tambah">
                    <i class="fas fa-plus"></i>
                    Tulis Testimoni
                </a>
            </div>
        @endforelse

        @if($testimonis->hasPages())
            <div class="pagination-wrapper">
                {{ $testimonis->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
