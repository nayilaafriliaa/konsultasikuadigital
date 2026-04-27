<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    /**
     * LIST DATA PEMESANAN
     */
    public function index()
    {
        $pemesanan = DB::table('pemesanan')
            ->join('penyewa', 'penyewa.id', '=', 'pemesanan.penyewaId')
            ->select(
                'pemesanan.id',
                'penyewa.nama as nama_penyewa',
                'pemesanan.tanggalPesan',
                'pemesanan.tanggalKembali',
                'pemesanan.status',
                'pemesanan.created_at'
            )
            ->orderBy('pemesanan.created_at', 'desc')
            ->get();

        return view('user.pemesanan.index', compact('pemesanan'));
    }
}