<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PenyewaDashboardController extends Controller
{
    public function index()
    {
        // 🔐 ambil ID penyewa dari session
        $penyewaId = Session::get('id_user');

        if (!$penyewaId) {
            return redirect()->route('auth.penyewa.login')
                ->with('error', 'Silakan login terlebih dahulu');
        }

        // 📊 total pemesanan
        $totalPemesanan = DB::table('pemesanan')
            ->where('penyewaId', $penyewaId)
            ->count();

        // 📦 pemesanan aktif
        $pemesananAktif = DB::table('pemesanan')
            ->where('penyewaId', $penyewaId)
            ->where('status', 'dipinjam')
            ->count();

        // 📋 5 pemesanan terakhir
        $pemesananTerakhir = DB::table('pemesanan')
            ->where('penyewaId', $penyewaId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // 💰 total denda
        $totalDenda = DB::table('detailPemesanan')
            ->join('denda', 'detailPemesanan.dendaId', '=', 'denda.id')
            ->join('pemesanan', 'detailPemesanan.pemesananId', '=', 'pemesanan.id')
            ->where('pemesanan.penyewaId', $penyewaId)
            ->sum('denda.nominal');

        // ✅ FINAL FIX (WAJIB LOWERCASE SEMUA)
        return view('zonapenyewa.dashboard.penyewa', compact(
            'totalPemesanan',
            'pemesananAktif',
            'pemesananTerakhir',
            'totalDenda'
        ));
    }
}