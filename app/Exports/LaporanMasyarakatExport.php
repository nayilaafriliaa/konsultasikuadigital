<?php

namespace App\Exports;

use App\Models\Masyarakat;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanMasyarakatExport implements
    FromQuery,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles,
    WithTitle
{
    protected array $filter;
    protected Carbon $tanggalMulai;
    protected Carbon $tanggalAkhir;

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
     * Query data masyarakat sesuai filter laporan.
     */
    public function query(): Builder
    {
        $query = Masyarakat::query()
            ->whereBetween('created_at', [
                $this->tanggalMulai->copy()->startOfDay(),
                $this->tanggalAkhir->copy()->endOfDay(),
            ]);

        if (!empty($this->filter['status'])) {
            $query->where('status', $this->filter['status']);
        }

        if (!empty($this->filter['cari'])) {
            $cari = $this->filter['cari'];

            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('username', 'like', "%{$cari}%")
                    ->orWhere('email', 'like', "%{$cari}%")
                    ->orWhere('noHp', 'like', "%{$cari}%")
                    ->orWhere('alamat', 'like', "%{$cari}%");
            });
        }

        return $query->orderByDesc('created_at');
    }

    /**
     * Judul kolom Excel.
     */
    public function headings(): array
    {
        return [
            'No.',
            'Nama Masyarakat',
            'Username',
            'Email',
            'Nomor HP',
            'Alamat',
            'Status Akun',
            'Tanggal Pendaftaran',
            'Tanggal Persetujuan',
        ];
    }

    /**
     * Mengatur data setiap baris.
     */
    public function map($masyarakat): array
    {
        static $nomor = 0;
        $nomor++;

        $status = [
            'pending' => 'Menunggu Persetujuan',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
        ];

        return [
            $nomor,
            $masyarakat->nama ?? '-',
            $masyarakat->username ?? '-',
            $masyarakat->email ?? '-',
            $masyarakat->noHp ?? '-',
            $masyarakat->alamat ?? '-',
            $status[$masyarakat->status] ?? ucfirst($masyarakat->status ?? '-'),
            $masyarakat->created_at
                ? $masyarakat->created_at->format('d-m-Y H:i')
                : '-',
            $masyarakat->approvedAt
                ? $masyarakat->approvedAt->format('d-m-Y H:i')
                : '-',
        ];
    }

    /**
     * Mengatur tampilan heading Excel.
     */
    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => [
                    'rgb' => 'FFFFFF',
                ],
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'rgb' => '08744F',
                ],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
            ],
        ]);

        $sheet->getStyle('A:I')->getAlignment()
            ->setVertical('center');

        $sheet->freezePane('A2');
        $sheet->setAutoFilter('A1:I1');

        return [];
    }

    /**
     * Nama sheet Excel.
     */
    public function title(): string
    {
        return 'Laporan Masyarakat';
    }
}
