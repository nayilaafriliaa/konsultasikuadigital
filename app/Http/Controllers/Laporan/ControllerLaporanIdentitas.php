<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\VerifikasiIdentitas;
use App\Exports\LaporanIdentitasExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ControllerLaporanIdentitas extends Controller
{
    /**
     * Menampilkan halaman laporan verifikasi identitas.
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

        // Statistik berdasarkan hasil filter.
        $totalData = (clone $query)->count();

        $totalBelum = (clone $query)
            ->where('status', 'belum')
            ->count();

        $totalMenunggu = (clone $query)
            ->where('status', 'menunggu')
            ->count();

        $totalTerverifikasi = (clone $query)
            ->where('status', 'terverifikasi')
            ->count();

        $totalDitolak = (clone $query)
            ->where('status', 'ditolak')
            ->count();

        // Data laporan.
        $identitas = $query
            ->with('masyarakat')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('user.laporan.identitas', compact(
            'identitas',
            'filter',
            'tanggalMulai',
            'tanggalAkhir',
            'totalData',
            'totalBelum',
            'totalMenunggu',
            'totalTerverifikasi',
            'totalDitolak'
        ));
    }

    /**
     * Mencetak laporan ke PDF.
     */
    public function cetak(Request $request)
    {
        $filter = $this->ambilFilter($request);

        [$tanggalMulai, $tanggalAkhir] = $this->tentukanPeriode($filter);

        $identitas = $this->queryLaporan(
            $filter,
            $tanggalMulai,
            $tanggalAkhir
        )
            ->with('masyarakat')
            ->orderByDesc('created_at')
            ->get();

        $pdf = Pdf::loadView(
            'user.laporan.pdf.identitas',
            compact(
                'identitas',
                'filter',
                'tanggalMulai',
                'tanggalAkhir'
            )
        )->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Verifikasi-Identitas.pdf');
    }

    /**
     * Mengekspor laporan ke Excel.
     */
    public function excel(Request $request)
    {
        $filter = $this->ambilFilter($request);

        [$tanggalMulai, $tanggalAkhir] = $this->tentukanPeriode($filter);

        return Excel::download(
            new LaporanIdentitasExport(
                $filter,
                $tanggalMulai,
                $tanggalAkhir
            ),
            'Laporan-Verifikasi-Identitas.xlsx'
        );
    }

    /**
     * Mengambil dan memvalidasi filter.
     */
    private function ambilFilter(Request $request): array
    {
        $validated = $request->validate([
            'periode' => 'nullable|in:harian,mingguan,bulanan,tahunan,custom',
            'tanggal' => 'nullable|date',
            'tanggalMulai' => 'nullable|date',
            'tanggalAkhir' => 'nullable|date|after_or_equal:tanggalMulai',
            'status' => 'nullable|in:belum,menunggu,terverifikasi,ditolak',
            'cari' => 'nullable|string|max:255',
        ]);

        return [
            'periode' => $validated['periode'] ?? 'bulanan',
            'tanggal' => $validated['tanggal'] ?? now()->toDateString(),
            'tanggalMulai' => $validated['tanggalMulai'] ?? null,
            'tanggalAkhir' => $validated['tanggalAkhir'] ?? null,
            'status' => $validated['status'] ?? null,
            'cari' => trim($validated['cari'] ?? ''),
        ];
    }

    /**
     * Menentukan batas awal dan akhir periode laporan.
     */
    private function tentukanPeriode(array $filter): array
    {
        $sekarang = Carbon::today();

        switch ($filter['periode']) {
            case 'harian':
                $tanggal = Carbon::parse($filter['tanggal']);

                $mulai = $tanggal->copy()->startOfDay();
                $akhir = $tanggal->copy()->endOfDay();
                break;

            case 'mingguan':
                $mulai = $sekarang->copy()->startOfWeek(Carbon::MONDAY);
                $akhir = $sekarang->copy()->endOfWeek(Carbon::SUNDAY);
                break;

            case 'tahunan':
                $mulai = $sekarang->copy()->startOfYear();
                $akhir = $sekarang->copy()->endOfYear();
                break;

            case 'custom':
                $mulai = !empty($filter['tanggalMulai'])
                    ? Carbon::parse($filter['tanggalMulai'])->startOfDay()
                    : $sekarang->copy()->startOfMonth();

                $akhir = !empty($filter['tanggalAkhir'])
                    ? Carbon::parse($filter['tanggalAkhir'])->endOfDay()
                    : $sekarang->copy()->endOfDay();
                break;

            case 'bulanan':
            default:
                $mulai = $sekarang->copy()->startOfMonth();
                $akhir = $sekarang->copy()->endOfMonth();
                break;
        }

        return [$mulai, $akhir];
    }

    /**
     * Query utama laporan verifikasi identitas.
     */
    private function queryLaporan(
        array $filter,
        Carbon $tanggalMulai,
        Carbon $tanggalAkhir
    ): Builder {
        $query = VerifikasiIdentitas::query()
            ->whereBetween('created_at', [
                $tanggalMulai,
                $tanggalAkhir
            ]);

        // Filter status.
        if (!empty($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        // Pencarian data.
        if (!empty($filter['cari'])) {
            $cari = $filter['cari'];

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

        return $query;
    }
}
