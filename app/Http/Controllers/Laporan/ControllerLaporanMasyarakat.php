<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Masyarakat;
use App\Exports\LaporanMasyarakatExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ControllerLaporanMasyarakat extends Controller
{
    /**
     * Menampilkan halaman laporan masyarakat.
     */
    public function index(Request $request)
    {
        $filter = $this->ambilFilter($request);

        [$tanggalMulai, $tanggalAkhir] =
            $this->tentukanPeriode($filter);

        // Mengambil data berdasarkan filter.
        $query = $this->queryLaporan(
            $filter,
            $tanggalMulai,
            $tanggalAkhir
        );

        // Data untuk tabel laporan.
        $masyarakats = (clone $query)
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // Statistik berdasarkan rentang tanggal.
        $queryStatistik = Masyarakat::query()
            ->whereBetween('created_at', [
                $tanggalMulai->copy()->startOfDay(),
                $tanggalAkhir->copy()->endOfDay(),
            ]);

        $totalData = (clone $queryStatistik)->count();

        $totalPending = (clone $queryStatistik)
            ->where('status', 'pending')
            ->count();

        $totalDisetujui = (clone $queryStatistik)
            ->where('status', 'disetujui')
            ->count();

        $totalDitolak = (clone $queryStatistik)
            ->where('status', 'ditolak')
            ->count();

        return view('user.laporan.masyarakat', compact(
            'masyarakats',
            'filter',
            'tanggalMulai',
            'tanggalAkhir',
            'totalData',
            'totalPending',
            'totalDisetujui',
            'totalDitolak'
        ));
    }

    /**
     * Mencetak laporan masyarakat ke PDF.
     */
    public function cetak(Request $request)
    {
        $filter = $this->ambilFilter($request);

        [$tanggalMulai, $tanggalAkhir] =
            $this->tentukanPeriode($filter);

        $masyarakats = $this->queryLaporan(
            $filter,
            $tanggalMulai,
            $tanggalAkhir
        )
            ->orderByDesc('created_at')
            ->get();

        $pdf = Pdf::loadView(
            'user.laporan.pdf.masyarakat',
            compact(
                'masyarakats',
                'filter',
                'tanggalMulai',
                'tanggalAkhir'
            )
        )->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Masyarakat.pdf');
    }

    /**
     * Mengekspor laporan masyarakat ke Excel.
     */
    public function excel(Request $request)
    {
        $filter = $this->ambilFilter($request);

        [$tanggalMulai, $tanggalAkhir] =
            $this->tentukanPeriode($filter);

        return Excel::download(
            new LaporanMasyarakatExport(
                $filter,
                $tanggalMulai,
                $tanggalAkhir
            ),
            'Laporan-Masyarakat.xlsx'
        );
    }

    /**
     * Mengambil dan memvalidasi filter.
     */
    private function ambilFilter(Request $request): array
    {
        $validated = $request->validate([
            'tanggalAwal' => [
                'nullable',
                'date',
            ],

            'tanggalAkhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggalAwal',
            ],

            'status' => [
                'nullable',
                'in:pending,disetujui,ditolak',
            ],

            'cari' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        return [
            'tanggalAwal' => $validated['tanggalAwal'] ?? null,
            'tanggalAkhir' => $validated['tanggalAkhir'] ?? null,
            'status' => $validated['status'] ?? null,
            'cari' => trim($validated['cari'] ?? ''),
        ];
    }

    /**
     * Menentukan rentang tanggal laporan.
     */
    private function tentukanPeriode(array $filter): array
    {
        // Tanggal awal default: awal bulan berjalan.
        $tanggalMulai = !empty($filter['tanggalAwal'])
            ? Carbon::parse($filter['tanggalAwal'])->startOfDay()
            : now()->startOfMonth();

        // Tanggal akhir default: hari ini.
        $tanggalAkhir = !empty($filter['tanggalAkhir'])
            ? Carbon::parse($filter['tanggalAkhir'])->endOfDay()
            : now()->endOfDay();

        return [
            $tanggalMulai,
            $tanggalAkhir,
        ];
    }

    /**
     * Query utama laporan masyarakat.
     */
    private function queryLaporan(
        array $filter,
        Carbon $tanggalMulai,
        Carbon $tanggalAkhir
    ): Builder {
        $query = Masyarakat::query()
            ->whereBetween('created_at', [
                $tanggalMulai->copy()->startOfDay(),
                $tanggalAkhir->copy()->endOfDay(),
            ]);

        // Filter status akun.
        if (!empty($filter['status'])) {
            $query->where(
                'status',
                $filter['status']
            );
        }

        // Pencarian data masyarakat.
        if (!empty($filter['cari'])) {
            $cari = $filter['cari'];

            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('username', 'like', "%{$cari}%")
                    ->orWhere('email', 'like', "%{$cari}%")
                    ->orWhere('noHp', 'like', "%{$cari}%")
                    ->orWhere('alamat', 'like', "%{$cari}%");
            });
        }

        return $query;
    }
}
