<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanKonsultasiExport;

class ControllerLaporanKonsultasi extends Controller
{
    /**
     * Menampilkan laporan konsultasi.
     */
    public function index(Request $request)
    {
        $filter = $this->ambilFilter($request);
        [$tanggalMulai, $tanggalAkhir] = $this->tentukanPeriode($filter);

        $query = $this->queryLaporan(
            $filter,
            $tanggalMulai,
            $tanggalAkhir
        );

        // Statistik berdasarkan filter yang sedang digunakan.
        $total = (clone $query)->count();

        $jumlahMenunggu = (clone $query)
            ->where('status', 'menunggu')
            ->count();

        $jumlahDiproses = (clone $query)
            ->where('status', 'diproses')
            ->count();

        $jumlahSelesai = (clone $query)
            ->where('status', 'selesai')
            ->count();

        $jumlahDibatalkan = (clone $query)
            ->where('status', 'dibatalkan')
            ->count();

        $jumlahPerKategori = (clone $query)
            ->selectRaw('kategori, COUNT(*) as jumlah')
            ->groupBy('kategori')
            ->orderBy('kategori')
            ->get();

        $jumlahPerStatus = (clone $query)
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        // Data tabel laporan.
        $konsultasis = (clone $query)
            ->with(['masyarakat', 'petugas'])
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('user.laporan.konsultasi', compact(
            'konsultasis',
            'filter',
            'tanggalMulai',
            'tanggalAkhir',
            'total',
            'jumlahMenunggu',
            'jumlahDiproses',
            'jumlahSelesai',
            'jumlahDibatalkan',
            'jumlahPerKategori',
            'jumlahPerStatus'
        ));
    }

    /**
     * Mencetak laporan konsultasi ke PDF.
     */
    public function cetak(Request $request)
    {
        $filter = $this->ambilFilter($request);
        [$tanggalMulai, $tanggalAkhir] = $this->tentukanPeriode($filter);

        $konsultasis = $this->queryLaporan(
            $filter,
            $tanggalMulai,
            $tanggalAkhir
        )
            ->with(['masyarakat', 'petugas'])
            ->latest('created_at')
            ->get();

        $pdf = Pdf::loadView(
            'user.laporan.pdf.konsultasi',
            compact(
                'konsultasis',
                'filter',
                'tanggalMulai',
                'tanggalAkhir'
            )
        )->setPaper('a4', 'landscape');

        $namaFile = 'laporan-konsultasi-' .
            now()->format('Ymd-His') . '.pdf';

        return $pdf->download($namaFile);
    }

    /**
     * Mengekspor laporan konsultasi ke Excel.
     */
    public function excel(Request $request)
    {
        $filter = $this->ambilFilter($request);
        [$tanggalMulai, $tanggalAkhir] = $this->tentukanPeriode($filter);

        $namaFile = 'laporan-konsultasi-' .
            now()->format('Ymd-His') . '.xlsx';

        return Excel::download(
            new LaporanKonsultasiExport(
                $filter,
                $tanggalMulai,
                $tanggalAkhir
            ),
            $namaFile
        );
    }

    /**
     * Mengambil dan memvalidasi filter laporan.
     */
    private function ambilFilter(Request $request): array
    {
        $validated = $request->validate([
            'periode' => [
                'nullable',
                'in:harian,mingguan,bulanan,tahunan,custom'
            ],
            'tanggal' => ['nullable', 'date'],
            'tanggalMulai' => ['nullable', 'date'],
            'tanggalAkhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggalMulai'
            ],
            'status' => [
                'nullable',
                'in:menunggu,diproses,selesai,dibatalkan'
            ],
            'kategori' => [
                'nullable',
                'in:pernikahan,perceraian,keluarga,rujuk,waris,keagamaan,lainnya'
            ],
            'cari' => ['nullable', 'string', 'max:100'],
        ]);

        $validated['periode'] = $validated['periode'] ?? 'bulanan';

        return $validated;
    }

    /**
     * Menentukan tanggal awal dan akhir berdasarkan periode.
     */
    private function tentukanPeriode(array $filter): array
    {
        $periode = $filter['periode'];

        if ($periode === 'custom') {
            if (
                empty($filter['tanggalMulai']) ||
                empty($filter['tanggalAkhir'])
            ) {
                abort(422, 'Tanggal awal dan akhir wajib diisi untuk periode custom.');
            }

            return [
                Carbon::parse($filter['tanggalMulai'])->startOfDay(),
                Carbon::parse($filter['tanggalAkhir'])->endOfDay(),
            ];
        }

        $tanggal = Carbon::parse(
            $filter['tanggal'] ?? now()->toDateString()
        );

        return match ($periode) {
            'harian' => [
                $tanggal->copy()->startOfDay(),
                $tanggal->copy()->endOfDay(),
            ],

            'mingguan' => [
                $tanggal->copy()->startOfWeek(Carbon::MONDAY)->startOfDay(),
                $tanggal->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay(),
            ],

            'tahunan' => [
                $tanggal->copy()->startOfYear(),
                $tanggal->copy()->endOfYear(),
            ],

            default => [
                $tanggal->copy()->startOfMonth(),
                $tanggal->copy()->endOfMonth(),
            ],
        };
    }

    /**
     * Query utama laporan konsultasi.
     */
    private function queryLaporan(
        array $filter,
        Carbon $tanggalMulai,
        Carbon $tanggalAkhir
    ): Builder {
        $query = Konsultasi::query()
            ->whereBetween('created_at', [
                $tanggalMulai,
                $tanggalAkhir
            ]);

        // Filter status.
        if (!empty($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        // Filter kategori.
        if (!empty($filter['kategori'])) {
            $query->where('kategori', $filter['kategori']);
        }

        // Pencarian kode, judul, masyarakat, dan petugas.
        if (!empty($filter['cari'])) {
            $cari = $filter['cari'];

            $query->where(function (Builder $subQuery) use ($cari) {
                $subQuery
                    ->where('kodeKonsultasi', 'like', "%{$cari}%")
                    ->orWhere('judul', 'like', "%{$cari}%")
                    ->orWhereHas('masyarakat', function (Builder $q) use ($cari) {
                        $q->where('nama', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('petugas', function (Builder $q) use ($cari) {
                        $q->where('nama', 'like', "%{$cari}%");
                    });
            });
        }

        return $query;
    }
}
