<?php

namespace App\Exports;

use App\Models\Konsultasi;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanKonsultasiExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize
{
    protected array $filter;
    protected Carbon $tanggalMulai;
    protected Carbon $tanggalAkhir;

    private int $nomor = 0;

    public function __construct(
        array $filter,
        Carbon $tanggalMulai,
        Carbon $tanggalAkhir
    ) {
        $this->filter = $filter;
        $this->tanggalMulai = $tanggalMulai;
        $this->tanggalAkhir = $tanggalAkhir;
    }

    public function collection(): Collection
    {
        $query = Konsultasi::with(['masyarakat', 'petugas'])
            ->whereBetween('created_at', [
                $this->tanggalMulai,
                $this->tanggalAkhir,
            ]);

        if (!empty($this->filter['status'])) {
            $query->where('status', $this->filter['status']);
        }

        if (!empty($this->filter['kategori'])) {
            $query->where('kategori', $this->filter['kategori']);
        }

        if (!empty($this->filter['cari'])) {
            $cari = $this->filter['cari'];

            $query->where(function (Builder $q) use ($cari) {
                $q->where('kodeKonsultasi', 'like', "%{$cari}%")
                    ->orWhere('judul', 'like', "%{$cari}%")
                    ->orWhereHas('masyarakat', function (Builder $sub) use ($cari) {
                        $sub->where('nama', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('petugas', function (Builder $sub) use ($cari) {
                        $sub->where('nama', 'like', "%{$cari}%");
                    });
            });
        }

        return $query->latest('created_at')->get();
    }

    public function headings(): array
    {
        return [
            'No.',
            'Kode Konsultasi',
            'Tanggal Pengajuan',
            'Nama Masyarakat',
            'Judul Konsultasi',
            'Kategori',
            'Petugas',
            'Status',
            'Tanggal Mulai',
            'Tanggal Selesai',
        ];
    }

    public function map($konsultasi): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $konsultasi->kodeKonsultasi,
            $konsultasi->created_at?->format('d-m-Y H:i') ?? '-',
            $konsultasi->masyarakat?->nama ?? '-',
            $konsultasi->judul,
            ucfirst($konsultasi->kategori),
            $konsultasi->petugas?->nama ?? '-',
            ucfirst($konsultasi->status),
            $konsultasi->tanggalMulai?->format('d-m-Y H:i') ?? '-',
            $konsultasi->tanggalSelesai?->format('d-m-Y H:i') ?? '-',
        ];
    }
}
