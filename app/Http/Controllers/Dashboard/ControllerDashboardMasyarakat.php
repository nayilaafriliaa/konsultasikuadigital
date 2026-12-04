<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\JanjiTemu;
use App\Models\Notifikasi;
use App\Models\Informasi;
use App\Models\VerifikasiIdentitas;
use Illuminate\Support\Facades\Auth;

class ControllerDashboardMasyarakat extends Controller
{
    public function index()
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        abort_unless($masyarakat, 403);

        // KONSULTASI
        $konsultasiQuery = Konsultasi::where(
            'masyarakatId',
            $masyarakat->id
        );

        $totalKonsultasi = (clone $konsultasiQuery)->count();

        $konsultasiAktif = (clone $konsultasiQuery)
            ->whereIn('status', ['menunggu', 'diproses'])
            ->count();

        $konsultasiSelesai = (clone $konsultasiQuery)
            ->where('status', 'selesai')
            ->count();

        $konsultasiTerbaru = (clone $konsultasiQuery)
            ->latest()
            ->take(5)
            ->get();

        // JANJI TEMU
        $janjiTemuQuery = JanjiTemu::where(
            'masyarakatId',
            $masyarakat->id
        );

        $totalJanjiTemu = (clone $janjiTemuQuery)->count();

        $janjiTemuTerbaru = (clone $janjiTemuQuery)
            ->latest()
            ->take(5)
            ->get();

        // NOTIFIKASI
        $notifikasiQuery = Notifikasi::where(
            'masyarakatId',
            $masyarakat->id
        );

        $totalNotifikasi = (clone $notifikasiQuery)->count();

        $notifikasiBelumDibaca = (clone $notifikasiQuery)
            ->whereNull('dibacaAt')
            ->count();

        $notifikasiTerbaru = (clone $notifikasiQuery)
            ->latest()
            ->take(5)
            ->get();

        // VERIFIKASI IDENTITAS TERAKHIR
        $verifikasiIdentitas = VerifikasiIdentitas::where(
            'masyarakatId',
            $masyarakat->id
        )
            ->latest()
            ->first();

        // INFORMASI KUA YANG SUDAH DITERBITKAN
        $informasi = Informasi::where('status', 'diterbitkan')
            ->where(function ($query) {
                $query->whereNull('diterbitkanAt')
                    ->orWhere('diterbitkanAt', '<=', now());
            })
            ->orderByDesc('diterbitkanAt')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view(
            'zonamasyarakat.dashboard.dashboardmasyarakat',
            compact(
                'masyarakat',
                'totalKonsultasi',
                'konsultasiAktif',
                'konsultasiSelesai',
                'konsultasiTerbaru',
                'totalJanjiTemu',
                'janjiTemuTerbaru',
                'totalNotifikasi',
                'notifikasiBelumDibaca',
                'notifikasiTerbaru',
                'verifikasiIdentitas',
                'informasi'
            )
        );
    }
}
