<?php

namespace App\Exports;

use App\Models\JanjiTemu;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanJanjiTemuExport implements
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

    /**
     * Mengambil data janji temu sesuai filter.
     */
    public function collection(): Collection
    {
        $query = JanjiTemu::with([
            'masyarakat',
            'petugas',
            'jadwalPetugas'
        ])->whereBetween('tanggal', [
            $this->tanggalMulai->toDateString(),
            $this->tanggalAkhir->toDateString(),
        ]);

        if (!empty($this->filter['status'])) {
            $query->where('status', $this->filter['status']);
        }

        if (!empty($this->filter['cari'])) {
            $cari = $this->filter['cari'];

            $query->where(function (Builder $subQuery) use ($cari) {
                $subQuery
                    ->where('kodeJanji', 'like', "%{$cari}%")
                    ->orWhere('keperluan', 'like', "%{$cari}%")
                    ->orWhere('catatan', 'like', "%{$cari}%")
                    ->orWhereHas('masyarakat', function (Builder $q) use ($cari) {
                        $q->where('nama', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('petugas', function (Builder $q) use ($cari) {
                        $q->where('nama', 'like', "%{$cari}%");
                    });
            });
        }

        return $query
            ->orderBy('tanggal', 'desc')
            ->orderBy('jamMulai', 'desc')
            ->get();
    }

    /**
     * Judul kolom Excel.
     */
    public function headings(): array
    {
        return [
            'No.',
            'Kode Janji Temu',
            'Tanggal Pertemuan',
            'Jam Mulai',
            'Jam Selesai',
            'Nama Masyarakat',
            'Nomor HP',
            'Keperluan',
            'Petugas',
            'Status',
            'Catatan',
        ];
    }

    /**
     * Isi setiap baris Excel.
     */
    public function map($janjiTemu): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $janjiTemu->kodeJanji,
            $janjiTemu->tanggal?->format('d-m-Y') ?? '-',
            $janjiTemu->jamMulai ?? '-',
            $janjiTemu->jamSelesai ?? '-',
            $janjiTemu->masyarakat?->nama ?? '-',
            $janjiTemu->masyarakat?->noHp ?? '-',
            $janjiTemu->keperluan,
            $janjiTemu->petugas?->nama ?? '-',
            ucfirst($janjiTemu->status),
            $janjiTemu->catatan ?? '-',
        ];
    }
}
