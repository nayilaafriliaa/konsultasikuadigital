<?php

namespace App\Exports;

use App\Models\LoginHistory;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanLoginHistoryExport implements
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
     * Query data riwayat login.
     */
    public function query(): Builder
    {
        $query = LoginHistory::query()
            ->with(['user', 'masyarakat'])
            ->whereNotNull('loginAt')
            ->whereBetween('loginAt', [
                $this->tanggalMulai->copy()->startOfDay(),
                $this->tanggalAkhir->copy()->endOfDay(),
            ]);

        // Filter jenis akun.
        if (($this->filter['jenisAkun'] ?? null) === 'internal') {
            $query->whereNotNull('userId');
        } elseif (($this->filter['jenisAkun'] ?? null) === 'masyarakat') {
            $query->whereNotNull('masyarakatId');
        }

        // Pencarian.
        if (!empty($this->filter['cari'])) {
            $cari = $this->filter['cari'];

            $query->where(function ($q) use ($cari) {
                $q->where('ipAddress', 'like', "%{$cari}%")
                    ->orWhere('userAgent', 'like', "%{$cari}%")
                    ->orWhereHas('user', function ($userQuery) use ($cari) {
                        $userQuery->where('nama', 'like', "%{$cari}%")
                            ->orWhere('username', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('masyarakat', function ($masyarakatQuery) use ($cari) {
                        $masyarakatQuery->where('nama', 'like', "%{$cari}%")
                            ->orWhere('username', 'like', "%{$cari}%");
                    });
            });
        }

        return $query->orderByDesc('loginAt');
    }

    /**
     * Judul kolom Excel.
     */
    public function headings(): array
    {
        return [
            'No.',
            'Nama Pengguna',
            'Username',
            'Jenis Akun',
            'IP Address',
            'Perangkat / Browser',
            'Waktu Login',
            'Waktu Logout',
            'Durasi Sesi',
        ];
    }

    /**
     * Mapping setiap baris Excel.
     */
    public function map($loginHistory): array
    {
        $this->nomor++;

        $akun = $loginHistory->user ?? $loginHistory->masyarakat;

        $jenisAkun = $loginHistory->userId
            ? 'Admin / Petugas'
            : 'Masyarakat';

        $login = $loginHistory->loginAt;
        $logout = $loginHistory->logoutAt;

        $durasi = '-';

        if ($login && $logout) {
            $detik = max(0, $login->diffInSeconds($logout));

            $jam = intdiv($detik, 3600);
            $menit = intdiv($detik % 3600, 60);
            $sisaDetik = $detik % 60;

            $durasi = sprintf(
                '%02d:%02d:%02d',
                $jam,
                $menit,
                $sisaDetik
            );
        } elseif ($login && !$logout) {
            $durasi = 'Belum logout';
        }

        return [
            $this->nomor,
            $akun->nama ?? '-',
            $akun->username ?? '-',
            $jenisAkun,
            $loginHistory->ipAddress ?? '-',
            $loginHistory->userAgent ?? '-',
            $login ? $login->format('d-m-Y H:i:s') : '-',
            $logout ? $logout->format('d-m-Y H:i:s') : '-',
            $durasi,
        ];
    }

    /**
     * Styling header Excel.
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
                'wrapText' => true,
            ],
        ]);

        $sheet->getStyle('A:I')->getAlignment()
            ->setVertical('center');

        $sheet->freezePane('A2');

        $sheet->getRowDimension(1)->setRowHeight(25);

        return [];
    }

    /**
     * Nama sheet Excel.
     */
    public function title(): string
    {
        return 'Riwayat Login';
    }
}
