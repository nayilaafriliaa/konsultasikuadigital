<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\JanjiTemu;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanJanjiTemuExport;

class ControllerLaporanJanjiTemu extends Controller
{
    /**
     * Menampilkan laporan janji temu.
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

        // Statistik laporan.
        $total = (clone $query)->count();

        $jumlahMenunggu = (clone $query)
            ->where('status', 'menunggu')
            ->count();

        $jumlahDisetujui = (clone $query)
            ->where('status', 'disetujui')
            ->count();

        $jumlahDitolak = (clone $query)
            ->where('status', 'ditolak')
            ->count();

        $jumlahSelesai = (clone $query)
            ->where('status', 'selesai')
            ->count();

        $jumlahDibatalkan = (clone $query)
            ->where('status', 'dibatalkan')
            ->count();

        $jumlahPerStatus = (clone $query)
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        // Data tabel.
        $janjiTemus = (clone $query)
            ->with(['masyarakat', 'petugas', 'jadwalPetugas'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('jamMulai', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('user.laporan.janjitemu', compact(
            'janjiTemus',
            'filter',
            'tanggalMulai',
            'tanggalAkhir',
            'total',
            'jumlahMenunggu',
            'jumlahDisetujui',
            'jumlahDitolak',
            'jumlahSelesai',
            'jumlahDibatalkan',
            'jumlahPerStatus'
        ));
    }

    /**
     * Mencetak laporan janji temu ke PDF.
     */
    public function cetak(Request $request)
    {
        $filter = $this->ambilFilter($request);

        [$tanggalMulai, $tanggalAkhir] =
            $this->tentukanPeriode($filter);

        $janjiTemus = $this->queryLaporan(
            $filter,
            $tanggalMulai,
            $tanggalAkhir
        )
            ->with(['masyarakat', 'petugas', 'jadwalPetugas'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('jamMulai', 'desc')
            ->get();

        $pdf = Pdf::loadView(
            'user.laporan.pdf.janjitemu',
            compact(
                'janjiTemus',
                'filter',
                'tanggalMulai',
                'tanggalAkhir'
            )
        )->setPaper('a4', 'landscape');

        $namaFile = 'laporan-janji-temu-' .
            now()->format('Ymd-His') . '.pdf';

        return $pdf->download($namaFile);
    }

    /**
     * Mengekspor laporan janji temu ke Excel.
     */
    public function excel(Request $request)
    {
        $filter = $this->ambilFilter($request);

        [$tanggalMulai, $tanggalAkhir] =
            $this->tentukanPeriode($filter);

        $namaFile = 'laporan-janji-temu-' .
            now()->format('Ymd-His') . '.xlsx';

        return Excel::download(
            new LaporanJanjiTemuExport(
                $filter,
                $tanggalMulai,
                $tanggalAkhir
            ),
            $namaFile
        );
    }

    /**
     * Mengambil dan memvalidasi filter.
     */
    private function ambilFilter(Request $request): array
    {
        $validated = $request->validate([
            'periode' => [
                'nullable',
                'in:harian,mingguan,bulanan,tahunan,custom'
            ],

            'tanggal' => [
                'nullable',
                'date'
            ],

            'tanggalMulai' => [
                'nullable',
                'date'
            ],

            'tanggalAkhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggalMulai'
            ],

            'status' => [
                'nullable',
                'in:menunggu,disetujui,ditolak,selesai,dibatalkan'
            ],

            'cari' => [
                'nullable',
                'string',
                'max:100'
            ],
        ]);

        $validated['periode'] =
            $validated['periode'] ?? 'bulanan';

        return $validated;
    }

    /**
     * Menentukan periode laporan.
     */
    private function tentukanPeriode(array $filter): array
    {
        $periode = $filter['periode'];

        if ($periode === 'custom') {
            if (
                empty($filter['tanggalMulai']) ||
                empty($filter['tanggalAkhir'])
            ) {
                abort(
                    422,
                    'Tanggal awal dan akhir wajib diisi untuk periode custom.'
                );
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
                $tanggal->copy()
                    ->startOfWeek(Carbon::MONDAY)
                    ->startOfDay(),

                $tanggal->copy()
                    ->endOfWeek(Carbon::SUNDAY)
                    ->endOfDay(),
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
     * Query utama laporan janji temu.
     */
    private function queryLaporan(
        array $filter,
        Carbon $tanggalMulai,
        Carbon $tanggalAkhir
    ): Builder {
        $query = JanjiTemu::query()
            ->whereBetween('tanggal', [
                $tanggalMulai->toDateString(),
                $tanggalAkhir->toDateString(),
            ]);

        // Filter status.
        if (!empty($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        // Pencarian data.
        if (!empty($filter['cari'])) {
            $cari = $filter['cari'];

            $query->where(function (Builder $subQuery) use ($cari) {
                $subQuery
                    ->where('kodeJanji', 'like', "%{$cari}%")
                    ->orWhere('keperluan', 'like', "%{$cari}%")
                    ->orWhere('catatan', 'like', "%{$cari}%")
                    ->orWhereHas(
                        'masyarakat',
                        function (Builder $q) use ($cari) {
                            $q->where('nama', 'like', "%{$cari}%");
                        }
                    )
                    ->orWhereHas(
                        'petugas',
                        function (Builder $q) use ($cari) {
                            $q->where('nama', 'like', "%{$cari}%");
                        }
                    );
            });
        }

        return $query;
    }
}
