@extends('layouts.appuser')

@section('title', 'Knowledge Base')

@section('content')

<style>
    .kb-page {
        padding: 24px 25px 35px;
        color: #34443d;
    }

    .kb-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .kb-heading h4 {
        font-size: 21px;
        font-weight: 700;
        color: #2e4337;
        margin-bottom: 5px;
    }

    .kb-heading p {
        font-size: 13px;
        color: #89968f;
        margin: 0;
    }

    .kb-stat {
        background: #fff;
        border: 1px solid #e7eee9;
        border-radius: 11px;
        padding: 17px;
        display: flex;
        align-items: center;
        gap: 13px;
        box-shadow: 0 3px 12px rgba(30, 65, 48, .035);
        height: 100%;
    }

    .kb-stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .kb-stat small {
        display: block;
        color: #89968f;
        font-size: 11px;
        margin-bottom: 3px;
    }

    .kb-stat h4 {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #34443d;
    }

    .kb-card {
        background: #fff;
        border: 1px solid #e5ece8;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(30, 65, 48, .045);
        overflow: hidden;
    }

    .kb-card-header {
        padding: 18px 21px;
        border-bottom: 1px solid #e9efeb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .kb-card-header h5 {
        color: #2e4337;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .kb-card-body {
        padding: 20px;
    }

    .kb-control {
        min-height: 39px;
        border: 1px solid #e0e9e3;
        border-radius: 7px;
        font-size: 12px;
        box-shadow: none !important;
    }

    .kb-control:focus {
        border-color: #58a988;
    }

    .kb-table {
        margin-bottom: 0;
    }

    .kb-table thead th {
        background: #f7faf8;
        color: #718078;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
        border-top: 0;
        border-bottom: 1px solid #e8eee9;
        padding: 13px 12px;
        white-space: nowrap;
    }

    .kb-table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
        border-top: 1px solid #edf1ee;
        font-size: 12px;
        color: #59675f;
    }

    .kb-title {
        color: #304b3c;
        font-weight: 700;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .kb-description {
        color: #98a29c;
        font-size: 11px;
        line-height: 1.5;
    }

    .kb-category {
        display: inline-block;
        background: #edf6f1;
        color: #087a55;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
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

    .kb-action {
        width: 29px;
        height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        border: 1px solid #e5ece8;
        background: #fff;
        color: #68776f;
        margin: 2px;
        font-size: 11px;
    }

    .kb-action:hover {
        background: #edf6f1;
        color: #087a55;
    }

    .kb-action.delete:hover {
        background: #fff0ed;
        color: #d9534f;
    }

    .kb-btn-primary {
        background: #087a55;
        color: #fff;
        border: 1px solid #087a55;
        border-radius: 7px;
        padding: 9px 15px;
        font-size: 12px;
        font-weight: 600;
    }

    .kb-btn-primary:hover {
        background: #056343;
        color: #fff;
    }

    .kb-empty {
        padding: 45px 15px !important;
        text-align: center;
        color: #9aa59e !important;
    }

    .kb-empty i {
        display: block;
        font-size: 35px;
        color: #c8d8ce;
        margin-bottom: 12px;
    }

    @media(max-width:767px) {
        .kb-page {
            padding: 15px 12px;
        }

        .kb-card-body {
            padding: 14px;
        }

        .kb-heading h4 {
            font-size: 19px;
        }
    }
</style>

<div class="kb-page">

    <div class="kb-heading">
        <div>
            <h4><i class="fas fa-brain mr-2" style="color:#087a55;"></i>Knowledge Base</h4>
            <p>Kelola kumpulan pengetahuan dan informasi sebagai sumber referensi AI Chatbot.</p>
        </div>

        <a href="{{ route('user.knowledgebase.create') }}" class="btn kb-btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Pengetahuan
        </a>
    </div>

    {{-- Statistik --}}
    <div class="row mb-4">

        <div class="col-lg-4 col-md-4 col-sm-6 mb-3">
            <div class="kb-stat">
                <div class="kb-stat-icon" style="background:#eaf3ff;color:#4285c5;">
                    <i class="fas fa-book"></i>
                </div>
                <div>
                    <small>Total Pengetahuan</small>
                    <h4>{{ $totalKnowledge }}</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6 mb-3">
            <div class="kb-stat">
                <div class="kb-stat-icon" style="background:#e8f7ef;color:#16804e;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <small>Pengetahuan Aktif</small>
                    <h4>{{ $totalAktif }}</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6 mb-3">
            <div class="kb-stat">
                <div class="kb-stat-icon" style="background:#fff2e8;color:#d58b42;">
                    <i class="fas fa-pause-circle"></i>
                </div>
                <div>
                    <small>Pengetahuan Nonaktif</small>
                    <h4>{{ $totalNonaktif }}</h4>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Knowledge Base --}}
    <div class="kb-card">

        <div class="kb-card-header">
            <h5><i class="fas fa-list mr-2" style="color:#087a55;"></i>Daftar Knowledge Base</h5>
            <span class="text-muted" style="font-size:11px;">
                <i class="fas fa-database mr-1"></i> Data Pengetahuan KUA
            </span>
        </div>

        <div class="kb-card-body">

            {{-- Filter --}}
            <form action="{{ route('user.knowledgebase.index') }}" method="GET" class="mb-4">
                <div class="row">

                    <div class="col-lg-5 col-md-6 mb-2">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white" style="border-color:#e0e9e3;">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                            </div>
                            <input
                                type="text"
                                name="cari"
                                class="form-control kb-control"
                                placeholder="Cari judul atau isi pengetahuan..."
                                value="{{ request('cari') }}">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-3 mb-2">
                        <select
                            name="kategori"
                            class="form-control kb-control"
                            onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>

                            @foreach($kategoris as $kategori)
                            <option
                                value="{{ $kategori }}"
                                {{ request('kategori') == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-3 mb-2">
                        <select
                            name="status"
                            class="form-control kb-control"
                            onchange="this.form.submit()">
                            <option value="">Semua Status</option>

                            <option value="aktif"
                                {{ request('status') == 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="nonaktif"
                                {{ request('status') == 'nonaktif' ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-12 mb-2">
                        <button type="submit" class="btn kb-btn-primary btn-block">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                    </div>

                </div>
            </form>

            <div class="table-responsive">
                <table class="table kb-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="28%">Judul Pengetahuan</th>
                            <th width="15%">Kategori</th>
                            <th width="16%">Pengelola</th>
                            <th width="12%">Status</th>
                            <th width="12%">Tanggal</th>
                            <th width="12%" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($knowledgeBases as $index => $item)
                        <tr>
                            <td>
                                {{ $knowledgeBases->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="kb-title">{{ $item->judul }}</div>
                                <div class="kb-description">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 85) }}
                                </div>
                            </td>

                            <td>
                                @if($item->kategori)
                                <span class="kb-category">
                                    {{ $item->kategori }}
                                </span>
                                @else
                                <span class="text-muted">Belum dikategorikan</span>
                                @endif
                            </td>

                            <td>
                                <i class="fas fa-user-circle mr-1 text-muted"></i>
                                {{ $item->user->nama ?? 'Tidak diketahui' }}
                            </td>

                            <td>
                                @if($item->status == 'aktif')
                                <span class="kb-status active">
                                    <i class="fas fa-check-circle mr-1"></i> Aktif
                                </span>
                                @else
                                <span class="kb-status inactive">
                                    <i class="fas fa-times-circle mr-1"></i> Nonaktif
                                </span>
                                @endif
                            </td>

                            <td>
                                {{ $item->created_at?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="text-center text-nowrap">
                                <a
                                    href="{{ route('user.knowledgebase.show', $item->id) }}"
                                    class="kb-action"
                                    title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a
                                    href="{{ route('user.knowledgebase.edit', $item->id) }}"
                                    class="kb-action"
                                    title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form
                                    action="{{ route('user.knowledgebase.destroy', $item->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus pengetahuan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="kb-action delete" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="kb-empty">
                                <i class="fas fa-book-open"></i>
                                <strong>Belum Ada Data Knowledge Base</strong>
                                <div class="mt-2">
                                    Silakan tambahkan materi pengetahuan terlebih dahulu.
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                <small class="text-muted mb-2">
                    Menampilkan {{ $knowledgeBases->firstItem() ?? 0 }}
                    sampai {{ $knowledgeBases->lastItem() ?? 0 }}
                    dari {{ $knowledgeBases->total() }} data
                </small>

                <div>
                    {{ $knowledgeBases->links() }}
                </div>
            </div>

        </div>
    </div>

</div>

@endsection