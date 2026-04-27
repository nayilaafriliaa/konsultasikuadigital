<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Komentar;
use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KomentarController extends Controller
{
    /**
     * Simpan komentar dari penyewa
     */
    public function store(Request $request, $artikelId)
    {
        $request->validate([
            'isi' => 'required|min:3'
        ]);

        Komentar::create([
            'artikel_id' => $artikelId,
            'penyewa_id' => Auth::guard('penyewa')->id(),
            'isi'        => $request->isi,
        ]);

        return back()->with('success', 'Komentar berhasil dikirim');
    }

    /**
     * Komentar milik penyewa (dashboard penyewa)
     */
    public function index()
    {
        $komentar = Komentar::with('artikel')
            ->where('penyewa_id', Auth::guard('penyewa')->id())
            ->latest()
            ->get();

        return view('user.komentar.index', compact('komentar'));
    }
}