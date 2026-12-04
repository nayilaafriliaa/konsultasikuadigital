<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\JanjiTemu;
use Illuminate\Support\Facades\Auth;

class ControllerDashboardPetugas extends Controller
{
    public function index()
    {
        $petugas = Auth::guard('user')->user();

        // =========================================
        // STATISTIK KONSULTASI
        // =========================================

        $totalKonsultasi = Konsultasi::count();

        $konsultasiMenunggu = Konsultasi::where('status', 'menunggu')->count();

        $konsultasiDiproses = Konsultasi::where('status', 'diproses')->count();

        $konsultasiSelesai = Konsultasi::where('status', 'selesai')->count();


        // =========================================
        // STATISTIK JANJI TEMU
        // =========================================

        $totalJanjiTemuHariIni = JanjiTemu::whereDate(
            'tanggal',
            today()
        )->count();

        $janjiTemuMenunggu = JanjiTemu::where('status', 'menunggu')->count();

        $janjiTemuDisetujui = JanjiTemu::where('status', 'disetujui')->count();


        // =========================================
        // KONSULTASI TERBARU
        // =========================================

        $konsultasiTerbaru = Konsultasi::latest()
            ->take(6)
            ->get();


        // =========================================
        // JANJI TEMU HARI INI
        // =========================================

        $janjiTemuHariIni = JanjiTemu::whereDate('tanggal', today())
            ->orderBy('jamMulai')
            ->take(6)
            ->get();


        // =========================================
        // JUMLAH PEKERJAAN YANG PERLU DIPERHATIKAN
        // =========================================

        $perluDitangani = $konsultasiMenunggu + $janjiTemuMenunggu;


        return view('user.dashboard.dashboardpetugas', compact(
            'petugas',
            'totalKonsultasi',
            'konsultasiMenunggu',
            'konsultasiDiproses',
            'konsultasiSelesai',
            'totalJanjiTemuHariIni',
            'janjiTemuMenunggu',
            'janjiTemuDisetujui',
            'konsultasiTerbaru',
            'janjiTemuHariIni',
            'perluDitangani'
        ));
    }
}
