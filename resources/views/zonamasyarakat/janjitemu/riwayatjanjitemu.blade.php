@extends('layouts.appmasyarakat')

@section('content')
<style>
    .jt-page {
        padding: 8px 5px 24px;
        color: #344b40;
    }

    .jt-header {
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:15px;
        margin-bottom:22px;
    }

    .jt-title {
        margin:0;
        color:#24543f;
        font-size:24px;
        font-weight:700;
    }

    .jt-subtitle {
        color:#83948a;
        margin-top:6px;
        font-size:13px;
    }

    .jt-btn-create {
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:11px 18px;
        border:0;
        border-radius:10px;
        background:#16845a;
        color:white !important;
        font-weight:600;
        text-decoration:none !important;
        transition:.2s;
    }

    .jt-btn-create:hover {
        background:#106b49;
        transform:translateY(-1px);
    }

    .jt-stats {
        display:grid;
        grid-template-columns:repeat(4, minmax(0,1fr));
        gap:15px;
        margin-bottom:22px;
    }

    .jt-stat {
        background:#fff;
        border:1px solid #e8efe9;
        border-radius:13px;
        padding:17px;
        display:flex;
        align-items:center;
        gap:13px;
        box-shadow:0 3px 12px rgba(30,80,50,.035);
    }

    .jt-stat-icon {
        width:43px;
        height:43px;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:12px;
        background:#eaf5ee;
        color:#16845a;
        font-size:17px;
        flex-shrink:0;
    }

    .jt-stat-number {
        font-size:22px;
        font-weight:700;
        color:#294b39;
        line-height:1.2;
    }

    .jt-stat-label {
        font-size:12px;
        color:#85948a;
        margin-top:4px;
    }

    .jt-card {
        background:#fff;
        border:1px solid #e8efe9;
        border-radius:15px;
        overflow:hidden;
        box-shadow:0 3px 15px rgba(30,80,50,.035);
    }

    .jt-card-head {
        padding:19px 22px;
        border-bottom:1px solid #edf1ed;
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:10px;
        flex-wrap:wrap;
    }

    .jt-card-head h5 {
        font-size:15px;
        font-weight:700;
        margin:0;
        color:#345542;
    }

    .jt-card-body {
        padding:20px;
    }

    .jt-item {
        border:1px solid #e9efea;
        border-radius:12px;
        padding:17px 18px;
        margin-bottom:13px;
        transition:.2s;
    }

    .jt-item:last-child {
        margin-bottom:0;
    }

    .jt-item:hover {
        border-color:#c8dfd0;
        box-shadow:0 4px 12px rgba(26,100,60,.05);
    }

    .jt-item-top {
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap:12px;
        flex-wrap:wrap;
    }

    .jt-code {
        font-size:11px;
        color:#8b9a90;
        margin-bottom:6px;
    }

    .jt-item-title {
        color:#315440;
        font-size:15px;
        font-weight:700;
        margin:0;
    }

    .jt-status {
        display:inline-flex;
        align-items:center;
        gap:5px;
        border-radius:20px;
        padding:6px 11px;
        font-size:11px;
        font-weight:600;
        white-space:nowrap;
    }

    .jt-menunggu { background:#fff5dc; color:#a87912; }
    .jt-disetujui { background:#e4f5eb; color:#16784e; }
    .jt-ditolak { background:#fdeaea; color:#c34545; }
    .jt-selesai { background:#eaf0fb; color:#4771b5; }
    .jt-dibatalkan { background:#edf0ef; color:#77827b; }

    .jt-info-grid {
        display:flex;
        gap:22px;
        flex-wrap:wrap;
        margin-top:15px;
    }

    .jt-info {
        display:flex;
        align-items:center;
        gap:8px;
        color:#78877e;
        font-size:12px;
    }

    .jt-info i {
        color:#16845a;
        width:15px;
        text-align:center;
    }

    .jt-item-bottom {
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:12px;
        margin-top:16px;
        padding-top:13px;
        border-top:1px solid #f0f3f0;
    }

    .jt-purpose {
        color:#718078;
        font-size:12px;
        max-width:600px;
        line-height:1.6;
    }

    .jt-btn-detail {
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:8px 13px;
        border:1px solid #d5e8dc;
        background:#f3faf5;
        color:#16845a !important;
        text-decoration:none !important;
        font-size:12px;
        font-weight:600;
        border-radius:8px;
        white-space:nowrap;
    }

    .jt-btn-detail:hover {
        background:#e5f4e9;
    }

    .jt-empty {
        text-align:center;
        padding:50px 20px;
    }

    .jt-empty-icon {
        font-size:40px;
        color:#c8ddd0;
        margin-bottom:15px;
    }

    .jt-empty h5 {
        color:#496352;
        font-weight:700;
        margin-bottom:8px;
    }

    .jt-empty p {
        color:#8a978e;
        font-size:13px;
        margin-bottom:20px;
    }

    @media(max-width:991px) {
        .jt-stats {
            grid-template-columns:repeat(2,minmax(0,1fr));
        }
    }

    @media(max-width:576px) {
        .jt-title { font-size:20px; }
        .jt-stats { gap:9px; }
        .jt-stat { padding:12px; gap:9px; }
        .jt-stat-icon { width:36px;height:36px;font-size:14px; }
        .jt-stat-number { font-size:19px; }
        .jt-stat-label { font-size:10px; }
        .jt-card-body { padding:12px; }
        .jt-item { padding:14px; }
    }
</style>

<div class="jt-page">

    {{-- HEADER --}}
    <div class="jt-header">
        <div>
            <h3 class="jt-title">
                <i class="fas fa-calendar-check mr-2" style="color:#16845a;"></i>
                Janji Temu
            </h3>
            <div class="jt-subtitle">
                Kelola dan pantau pengajuan pertemuan Anda dengan petugas KUA.
            </div>
        </div>

        <a href="{{ route('janjiTemu.masyarakat.create') }}" class="jt-btn-create">
            <i class="fas fa-plus"></i>
            Buat Janji Temu
        </a>
    </div>

    {{-- STATISTIK --}}
    @php
        $daftarJanji = $janjiTemu ?? collect();

        $totalJanji = $daftarJanji->count();
        $jumlahMenunggu = $daftarJanji->where('status', 'menunggu')->count();
        $jumlahDisetujui = $daftarJanji->where('status', 'disetujui')->count();
        $jumlahSelesai = $daftarJanji->where('status', 'selesai')->count();
    @endphp

    <div class="jt-stats">
        <div class="jt-stat">
            <div class="jt-stat-icon">
                <i class="fas fa-calendar"></i>
            </div>
            <div>
                <div class="jt-stat-number">{{ $totalJanji }}</div>
                <div class="jt-stat-label">Total Pengajuan</div>
            </div>
        </div>

        <div class="jt-stat">
            <div class="jt-stat-icon" style="background:#fff5dc;color:#bd8a19;">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div>
                <div class="jt-stat-number">{{ $jumlahMenunggu }}</div>
                <div class="jt-stat-label">Menunggu</div>
            </div>
        </div>

        <div class="jt-stat">
            <div class="jt-stat-icon" style="background:#e4f5eb;color:#16845a;">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div>
                <div class="jt-stat-number">{{ $jumlahDisetujui }}</div>
                <div class="jt-stat-label">Disetujui</div>
            </div>
        </div>

        <div class="jt-stat">
            <div class="jt-stat-icon" style="background:#eaf0fb;color:#4771b5;">
                <i class="fas fa-check-double"></i>
            </div>
            <div>
                <div class="jt-stat-number">{{ $jumlahSelesai }}</div>
                <div class="jt-stat-label">Selesai</div>
            </div>
        </div>
    </div>

    {{-- RIWAYAT --}}
    <div class="jt-card">
        <div class="jt-card-head">
            <h5>
                <i class="fas fa-list-ul mr-2" style="color:#16845a;"></i>
                Riwayat Pengajuan
            </h5>
            <span style="font-size:12px;color:#89968d;">
                {{ $totalJanji }} pengajuan
            </span>
        </div>

        <div class="jt-card-body">

            @forelse($daftarJanji as $janji)

                @php
                    $status = strtolower($janji->status ?? 'menunggu');

                    $statusLabel = [
                        'menunggu' => 'Menunggu Konfirmasi',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ][$status] ?? ucfirst($status);

                    $statusClass = [
                        'menunggu' => 'jt-menunggu',
                        'disetujui' => 'jt-disetujui',
                        'ditolak' => 'jt-ditolak',
                        'selesai' => 'jt-selesai',
                        'dibatalkan' => 'jt-dibatalkan',
                    ][$status] ?? 'jt-dibatalkan';
                @endphp

                <div class="jt-item">
                    <div class="jt-item-top">
                        <div>
                            <div class="jt-code">
                                KODE: {{ $janji->kodeJanji ?? '-' }}
                            </div>
                            <h6 class="jt-item-title">
                                Janji Temu KUA
                            </h6>
                        </div>

                        <span class="jt-status {{ $statusClass }}">
                            <i class="fas fa-circle" style="font-size:7px;"></i>
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <div class="jt-info-grid">
                        <div class="jt-info">
                            <i class="far fa-calendar-alt"></i>
                            {{ $janji->tanggal ? \Carbon\Carbon::parse($janji->tanggal)->translatedFormat('d F Y') : '-' }}
                        </div>

                        <div class="jt-info">
                            <i class="far fa-clock"></i>
                            {{ $janji->jamMulai ? \Carbon\Carbon::parse($janji->jamMulai)->format('H:i') : '-' }}
                            @if($janji->jamSelesai)
                                – {{ \Carbon\Carbon::parse($janji->jamSelesai)->format('H:i') }}
                            @endif
                        </div>

                        <div class="jt-info">
                            <i class="fas fa-user-tie"></i>
                            {{ $janji->user->nama ?? 'Belum ditentukan' }}
                        </div>
                    </div>

                    <div class="jt-item-bottom">
                        <div class="jt-purpose">
                            <strong>Keperluan:</strong>
                            {{ \Illuminate\Support\Str::limit($janji->keperluan ?? '-', 100) }}
                        </div>

                        <a href="{{ route('janjiTemu.masyarakat.show', $janji->id) }}"
                           class="jt-btn-detail">
                            Lihat Detail <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

            @empty

                <div class="jt-empty">
                    <div class="jt-empty-icon">
                        <i class="far fa-calendar-times"></i>
                    </div>

                    <h5>Belum Ada Janji Temu</h5>
                    <p>Anda belum memiliki pengajuan janji temu. Silakan buat pengajuan jika ingin bertemu petugas KUA.</p>

                    <a href="{{ route('janjiTemu.masyarakat.create') }}" class="jt-btn-create">
                        <i class="fas fa-plus"></i>
                        Ajukan Janji Temu
                    </a>
                </div>

            @endforelse

            {{-- PAGINATION --}}
            @if(method_exists($daftarJanji, 'links'))
                <div class="mt-3">
                    {{ $daftarJanji->links() }}
                </div>
            @endif

        </div>
    </div>
</div>
@endsection