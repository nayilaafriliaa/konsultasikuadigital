{{-- =========================================================
     DATA JADWAL PETUGAS
     KUA KONSULTASI KARANG BARU
     Path: resources/views/user/jadwalpetugas/index.blade.php
========================================================= --}}

@extends('layouts.appuser')

@section('title', 'Jadwal Petugas')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | Penyesuaian data
    |--------------------------------------------------------------------------
    | Controller diharapkan mengirim $jadwalPetugas.
    | $data disediakan sebagai fallback untuk controller versi sebelumnya.
    */
    $daftarJadwal = $jadwalPetugas ?? $data ?? collect();

    $jumlahJadwal = method_exists($daftarJadwal, 'total')
        ? $daftarJadwal->total()
        : $daftarJadwal->count();

    $jumlahAktif = $daftarJadwal->where('status', 'aktif')->count();
    $jumlahNonaktif = $daftarJadwal->where('status', 'nonaktif')->count();

    $hariUrut = [
        'Senin' => 1,
        'Selasa' => 2,
        'Rabu' => 3,
        'Kamis' => 4,
        'Jumat' => 5,
        'Sabtu' => 6,
        'Minggu' => 7,
    ];

    $routeDasar = 'user.jadwalPetugas';
@endphp

<style>
    .jadwal-page {
        padding: 10px 8px 30px;
        color: #344054;
    }

    .jadwal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .jadwal-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .jadwal-heading-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #e8f5ef;
        color: #087a55;
        font-size: 20px;
    }

    .jadwal-heading h3 {
        margin: 0 0 5px;
        color: #25352f;
        font-size: 21px;
        font-weight: 700;
    }

    .jadwal-heading p {
        margin: 0;
        color: #87918c;
        font-size: 12px;
    }

    .btn-jadwal-tambah {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 39px;
        padding: 0 15px;
        border: 0;
        border-radius: 8px;
        background: #087a55;
        color: #fff !important;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        transition: .2s;
    }

    .btn-jadwal-tambah:hover {
        background: #066443;
    }

    .jadwal-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 21px;
    }

    .jadwal-stat {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-height: 91px;
        padding: 16px 18px;
        background: #fff;
        border: 1px solid #edf0ee;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(28, 53, 40, .035);
    }

    .jadwal-stat-label {
        display: block;
        margin-bottom: 8px;
        color: #87918c;
        font-size: 11px;
        font-weight: 600;
    }

    .jadwal-stat-number {
        color: #263b31;
        font-size: 24px;
        font-weight: 700;
        line-height: 1;
    }

    .jadwal-stat-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #e8f5ef;
        color: #087a55;
        font-size: 15px;
    }

    .jadwal-stat.orange .jadwal-stat-icon {
        background: #fff4df;
        color: #d18a22;
    }

    .jadwal-stat.red .jadwal-stat-icon {
        background: #fff0f0;
        color: #d35b5b;
    }

    .jadwal-panel {
        overflow: hidden;
        background: #fff;
        border: 1px solid #edf0ee;
        border-radius: 13px;
        box-shadow: 0 3px 14px rgba(28, 53, 40, .035);
    }

    .jadwal-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 17px 20px;
        border-bottom: 1px solid #eef1ef;
    }

    .jadwal-panel-title {
        margin: 0;
        color: #34463c;
        font-size: 14px;
        font-weight: 700;
    }

    .jadwal-panel-title i {
        margin-right: 7px;
        color: #0a875e;
    }

    .jadwal-panel-body {
        padding: 18px 20px;
    }

    .jadwal-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .jadwal-table {
        width: 100%;
        min-width: 760px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .jadwal-table thead th {
        padding: 12px 13px;
        background: #f7f9f7;
        border-top: 1px solid #edf0ee;
        border-bottom: 1px solid #edf0ee;
        color: #78847d;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .35px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .jadwal-table tbody td {
        padding: 14px 13px;
        border-bottom: 1px solid #f0f2f0;
        color: #56635b;
        font-size: 12px;
        vertical-align: middle;
    }

    .jadwal-table tbody tr:hover {
        background: #fbfdfb;
    }

    .jadwal-petugas {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 155px;
    }

    .jadwal-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #e8f5ef;
        color: #087a55;
        font-size: 12px;
        font-weight: 700;
    }

    .jadwal-petugas-name {
        display: block;
        color: #34463c;
        font-size: 12px;
        font-weight: 600;
    }

    .jadwal-petugas-caption {
        display: block;
        margin-top: 3px;
        color: #9aa49e;
        font-size: 10px;
    }

    .jadwal-hari {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 7px;
        background: #f0f5f1;
        color: #52705e;
        font-size: 11px;
        font-weight: 700;
    }

    .jadwal-jam {
        color: #46534b;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .jadwal-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .jadwal-status.aktif {
        background: #e8f6ef;
        color: #16845b;
    }

    .jadwal-status.nonaktif {
        background: #fff0f0;
        color: #c65353;
    }

    .jadwal-status i {
        font-size: 6px;
    }

    .jadwal-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .btn-jadwal-aksi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border: 1px solid #dcebe2;
        border-radius: 7px;
        background: #f2f8f4;
        color: #087a55;
        font-size: 11px;
        text-decoration: none !important;
        cursor: pointer;
    }

    .btn-jadwal-aksi:hover {
        background: #087a55;
        border-color: #087a55;
        color: #fff;
    }

    .btn-jadwal-hapus {
        border-color: #f2dddd;
        background: #fff6f6;
        color: #c65353;
    }

    .btn-jadwal-hapus:hover {
        border-color: #c65353;
        background: #c65353;
        color: #fff;
    }

    .jadwal-empty {
        padding: 48px 20px !important;
        color: #9aa49e !important;
        text-align: center;
    }

    .jadwal-empty i {
        display: block;
        margin-bottom: 11px;
        color: #cbd8ce;
        font-size: 32px;
    }

    .jadwal-empty strong {
        display: block;
        margin-bottom: 5px;
        color: #53645a;
        font-size: 13px;
    }

    .jadwal-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 16px;
    }

    .jadwal-pagination-info {
        color: #8b968f;
        font-size: 11px;
    }

    .jadwal-pagination .pagination {
        margin-bottom: 0;
    }

    .jadwal-pagination .page-link {
        border-color: #e7eee9;
        color: #087a55;
        font-size: 11px;
    }

    .jadwal-pagination .page-item.active .page-link {
        border-color: #087a55;
        background: #087a55;
        color: #fff;
    }

    .jadwal-alert {
        padding: 11px 14px;
        margin-bottom: 16px;
        border: 1px solid #d8eee1;
        border-radius: 8px;
        background: #f0faf4;
        color: #26734e;
        font-size: 12px;
    }

    .jadwal-alert-error {
        border-color: #f1dada;
        background: #fff5f5;
        color: #b54747;
    }

    @media (max-width: 760px) {
        .jadwal-stats {
            grid-template-columns: 1fr;
            gap: 9px;
        }

        .jadwal-stat {
            min-height: 78px;
        }

        .jadwal-heading h3 {
            font-size: 18px;
        }

        .jadwal-panel-body {
            padding: 13px;
        }

        .jadwal-panel-header {
            padding: 15px;
        }
    }
</style>

<div class="jadwal-page">

    {{-- HEADER --}}
    <div class="jadwal-header">
        <div class="jadwal-heading">
            <div class="jadwal-heading-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>

            <div>
                <h3>Jadwal Petugas</h3>
                <p>Kelola hari dan jam pelayanan petugas KUA.</p>
            </div>
        </div>

        @if(\Illuminate\Support\Facades\Route::has($routeDasar . '.create'))
            <a href="{{ route($routeDasar . '.create') }}" class="btn-jadwal-tambah">
                <i class="fas fa-plus"></i>
                Tambah Jadwal
            </a>
        @endif
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="jadwal-alert">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="jadwal-alert jadwal-alert-error">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="jadwal-alert jadwal-alert-error">
            <strong>Terjadi kesalahan:</strong>
            {{ $errors->first() }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="jadwal-stats">
        <div class="jadwal-stat">
            <div>
                <span class="jadwal-stat-label">Total Jadwal</span>
                <div class="jadwal-stat-number">{{ number_format($jumlahJadwal) }}</div>
            </div>
            <div class="jadwal-stat-icon">
                <i class="fas fa-calendar-week"></i>
            </div>
        </div>

        <div class="jadwal-stat">
            <div>
                <span class="jadwal-stat-label">Jadwal Aktif</span>
                <div class="jadwal-stat-number">{{ number_format($jumlahAktif) }}</div>
            </div>
            <div class="jadwal-stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

        <div class="jadwal-stat red">
            <div>
                <span class="jadwal-stat-label">Jadwal Nonaktif</span>
                <div class="jadwal-stat-number">{{ number_format($jumlahNonaktif) }}</div>
            </div>
            <div class="jadwal-stat-icon">
                <i class="fas fa-pause-circle"></i>
            </div>
        </div>
    </div>

    {{-- TABEL JADWAL --}}
    <div class="jadwal-panel">
        <div class="jadwal-panel-header">
            <h5 class="jadwal-panel-title">
                <i class="fas fa-list-ul"></i>
                Daftar Jadwal Pelayanan
            </h5>

            <span class="text-muted" style="font-size:11px;">
                <i class="fas fa-clock mr-1"></i>
                Hari dan jam kerja petugas
            </span>
        </div>

        <div class="jadwal-panel-body">
            <div class="jadwal-table-wrap">
                <table class="jadwal-table">
                    <thead>
                        <tr>
                            <th width="55">No.</th>
                            <th>Nama Petugas</th>
                            <th>Hari</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Status</th>
                            <th width="105" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($daftarJadwal as $index => $jadwal)
                            @php
                                $namaPetugas = $jadwal->petugas->nama
                                    ?? $jadwal->petugas->name
                                    ?? 'Petugas';

                                $status = strtolower($jadwal->status ?? 'nonaktif');

                                $nomor = method_exists($daftarJadwal, 'firstItem')
                                    ? $daftarJadwal->firstItem() + $index
                                    : $index + 1;
                            @endphp

                            <tr>
                                <td>{{ $nomor }}</td>

                                <td>
                                    <div class="jadwal-petugas">
                                        <div class="jadwal-avatar">
                                            {{ strtoupper(substr($namaPetugas, 0, 1)) }}
                                        </div>

                                        <div>
                                            <span class="jadwal-petugas-name">
                                                {{ $namaPetugas }}
                                            </span>
                                            <span class="jadwal-petugas-caption">
                                                Petugas KUA
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="jadwal-hari">
                                        {{ ucfirst($jadwal->hari ?? '-') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="jadwal-jam">
                                        {{ $jadwal->jamMulai ? \Illuminate\Support\Str::substr($jadwal->jamMulai, 0, 5) : '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="jadwal-jam">
                                        {{ $jadwal->jamSelesai ? \Illuminate\Support\Str::substr($jadwal->jamSelesai, 0, 5) : '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="jadwal-status {{ $status === 'aktif' ? 'aktif' : 'nonaktif' }}">
                                        <i class="fas fa-circle"></i>
                                        {{ $status === 'aktif' ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="jadwal-actions">
                                        @if(\Illuminate\Support\Facades\Route::has($routeDasar . '.show'))
                                            <a href="{{ route($routeDasar . '.show', $jadwal->id) }}"
                                               class="btn-jadwal-aksi"
                                               title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        @endif

                                        @if(\Illuminate\Support\Facades\Route::has($routeDasar . '.edit'))
                                            <a href="{{ route($routeDasar . '.edit', $jadwal->id) }}"
                                               class="btn-jadwal-aksi"
                                               title="Edit">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                        @endif

                                        @if(\Illuminate\Support\Facades\Route::has($routeDasar . '.destroy'))
                                            <form action="{{ route($routeDasar . '.destroy', $jadwal->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus jadwal petugas ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn-jadwal-aksi btn-jadwal-hapus"
                                                        title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="jadwal-empty">
                                    <i class="fas fa-calendar-times"></i>
                                    <strong>Belum Ada Jadwal Petugas</strong>
                                    Data jadwal pelayanan petugas belum tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if(method_exists($daftarJadwal, 'links'))
                <div class="jadwal-pagination">
                    <div class="jadwal-pagination-info">
                        @if($daftarJadwal->total() > 0)
                            Menampilkan
                            <strong>{{ $daftarJadwal->firstItem() }}</strong>
                            sampai
                            <strong>{{ $daftarJadwal->lastItem() }}</strong>
                            dari
                            <strong>{{ $daftarJadwal->total() }}</strong>
                            jadwal
                        @else
                            Tidak ada data jadwal
                        @endif
                    </div>

                    <div>
                        {{ $daftarJadwal->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

</div>

@endsection
