<?php

namespace App\Exports;

use App\Models\VerifikasiIdentitas;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanIdentitasExport implements
    FromQuery,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles
{
    protected array $filter;
    protected Carbon $tanggalMulai;
    protected Carbon $tanggalAkhir;

    protected int $nomor = 0;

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
     * Mengambil data berdasarkan filter laporan.
     */
    public function query(): Builder
    {
        $query = VerifikasiIdentitas::query()
            ->with('masyarakat')
            ->whereBetween('created_at', [
                $this->tanggalMulai,
                $this->tanggalAkhir
            ]);

        if (!empty($this->filter['status'])) {
            $query->where('status', $this->filter['status']);
        }

        if (!empty($this->filter['cari'])) {
            $cari = $this->filter['cari'];

            $query->where(function ($q) use ($cari) {
                $q->where('nik', 'like', "%{$cari}%")
                    ->orWhere('namaKtp', 'like', "%{$cari}%")
                    ->orWhere('kecamatan', 'like', "%{$cari}%")
                    ->orWhere('kabupatenKota', 'like', "%{$cari}%")
                    ->orWhereHas('masyarakat', function ($masyarakat) use ($cari) {
                        $masyarakat->where('nama', 'like', "%{$cari}%")
                            ->orWhere('username', 'like', "%{$cari}%");
                    });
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
            'NIK',
            'Nama Sesuai KTP',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Golongan Darah',
            'Alamat KTP',
            'RT/RW',
            'Kelurahan/Desa',
            'Kecamatan',
            'Kabupaten/Kota',
            'Provinsi',
            'Agama',
            'Status Perkawinan',
            'Pekerjaan',
            'Kewarganegaraan',
            'Berlaku Hingga',
            'Tanggal Pengajuan',
            'Tanggal Verifikasi',
            'Status',
            'Catatan',
        ];
    }

    /**
     * Mengatur isi setiap baris Excel.
     */
    public function map($item): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $item->masyarakat?->nama ?? '-',
            $item->nik ?? '-',
            $item->namaKtp ?? '-',
            $item->tempatLahir ?? '-',
            $item->tanggalLahir
                ? Carbon::parse($item->tanggalLahir)->format('d-m-Y')
                : '-',
            $item->jenisKelamin ?? '-',
            $item->golDarah ?? '-',
            $item->alamatKtp ?? '-',
            $item->rtRw ?? '-',
            $item->kelDesa ?? '-',
            $item->kecamatan ?? '-',
            $item->kabupatenKota ?? '-',
            $item->provinsi ?? '-',
            $item->agama ?? '-',
            $item->statusPerkawinan ?? '-',
            $item->pekerjaan ?? '-',
            $item->kewarganegaraan ?? '-',
            $item->berlakuHingga ?? '-',
            $item->created_at
                ? $item->created_at->format('d-m-Y H:i')
                : '-',
            $item->diverifikasiAt
                ? $item->diverifikasiAt->format('d-m-Y H:i')
                : '-',
            ucfirst($item->status ?? '-'),
            $item->catatan ?? '-',
        ];
    }

    /**
     * Mengatur tampilan heading Excel.
     */
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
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
            ],
        ];
    }
}
