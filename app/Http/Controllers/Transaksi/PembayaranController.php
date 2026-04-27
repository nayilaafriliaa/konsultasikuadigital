<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = DB::table('pembayaran')
            ->join('pemesanan', 'pemesanan.id', '=', 'pembayaran.pemesanan_id')
            ->join('penyewa', 'penyewa.id', '=', 'pemesanan.penyewaId')
            ->select(
                'pembayaran.*',
                'penyewa.nama as nama_penyewa'
            )
            ->orderBy('pembayaran.created_at', 'desc')
            ->get();

        return view('user.pembayaran.index', compact('pembayaran'));
    }
}