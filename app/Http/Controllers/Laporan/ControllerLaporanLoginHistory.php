<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\LoginHistory;
use App\Exports\LaporanLoginHistoryExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ControllerLaporanLoginHistory extends Controller
{
    /**
     * Menampilkan laporan riwayat login.
     */
    public function index(Request $request)
    {
        $filter = $this->ambilFilter($request);

        [$tanggalMulai, $tanggalAkhir] =
            $this->tentukanPeriode($filter);

        $query = $this->queryLaporan(
            $filter,
            $tanggalMulai,
            $tanggalAkhir
        );

        $loginHistories = (clone $query)
            ->with(['user', 'masyarakat'])
            ->orderByDesc('loginAt')
            ->paginate(10)
            ->withQueryString();

        // Statistik berdasarkan periode.
        $queryStatistik = LoginHistory::query()
            ->whereBetween('loginAt', [
                $tanggalMulai->copy()->startOfDay(),
                $tanggalAkhir->copy()->endOfDay(),
            ]);

        $totalData = (clone $queryStatistik)->count();

        $totalInternal = (clone $queryStatistik)
            ->whereNotNull('userId')
            ->count();

        $totalMasyarakat = (clone $queryStatistik)
            ->whereNotNull('masyarakatId')
            ->count();

        $totalAktif = (clone $queryStatistik)
            ->whereNull('logoutAt')
            ->count();

        return view('user.laporan.loginHistory', compact(
            'loginHistories',
            'filter',
            'tanggalMulai',
            'tanggalAkhir',
            'totalData',
            'totalInternal',
            'totalMasyarakat',
            'totalAktif'
        ));
    }

    /**
     * Mencetak laporan riwayat login ke PDF.
     */
    public function cetak(Request $request)
    {
        $filter = $this->ambilFilter($request);

        [$tanggalMulai, $tanggalAkhir] =
            $this->tentukanPeriode($filter);

        $loginHistories = $this->queryLaporan(
            $filter,
            $tanggalMulai,
            $tanggalAkhir
        )
            ->with(['user', 'masyarakat'])
            ->orderByDesc('loginAt')
            ->get();

        $pdf = Pdf::loadView(
            'user.laporan.pdf.loginHistory',
            compact(
                'loginHistories',
                'filter',
                'tanggalMulai',
                'tanggalAkhir'
            )
        )->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Riwayat-Login.pdf');
    }

    /**
     * Mengekspor laporan riwayat login ke Excel.
     */
    public function excel(Request $request)
    {
        $filter = $this->ambilFilter($request);

        [$tanggalMulai, $tanggalAkhir] =
            $this->tentukanPeriode($filter);

        return Excel::download(
            new LaporanLoginHistoryExport(
                $filter,
                $tanggalMulai,
                $tanggalAkhir
            ),
            'Laporan-Riwayat-Login.xlsx'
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

            'jenisAkun' => [
                'nullable',
                'in:internal,masyarakat',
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
            'jenisAkun' => $validated['jenisAkun'] ?? null,
            'cari' => trim($validated['cari'] ?? ''),
        ];
    }

    /**
     * Menentukan rentang tanggal laporan.
     */
    private function tentukanPeriode(array $filter): array
    {
        $tanggalMulai = !empty($filter['tanggalAwal'])
            ? Carbon::parse($filter['tanggalAwal'])->startOfDay()
            : now()->startOfMonth();

        $tanggalAkhir = !empty($filter['tanggalAkhir'])
            ? Carbon::parse($filter['tanggalAkhir'])->endOfDay()
            : now()->endOfDay();

        return [
            $tanggalMulai,
            $tanggalAkhir,
        ];
    }

    /**
     * Query utama laporan riwayat login.
     */
    private function queryLaporan(
        array $filter,
        Carbon $tanggalMulai,
        Carbon $tanggalAkhir
    ): Builder {
        $query = LoginHistory::query()
            ->whereNotNull('loginAt')
            ->whereBetween('loginAt', [
                $tanggalMulai->copy()->startOfDay(),
                $tanggalAkhir->copy()->endOfDay(),
            ]);

        // Filter jenis akun.
        if (($filter['jenisAkun'] ?? null) === 'internal') {
            $query->whereNotNull('userId');
        } elseif (($filter['jenisAkun'] ?? null) === 'masyarakat') {
            $query->whereNotNull('masyarakatId');
        }

        // Pencarian nama, username, dan IP Address.
        if (!empty($filter['cari'])) {
            $cari = $filter['cari'];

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

        return $query;
    }
}
