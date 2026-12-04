<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\KomentarInformasi;
use Illuminate\Http\Request;

class ControllerKomentarInformasi extends Controller
{
    public function index(Request $request)
    {
        $query = KomentarInformasi::with([
            'masyarakat',
            'informasi'
        ]);

        // Pencarian komentar, nama masyarakat, dan judul informasi
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('komentar', 'like', "%{$cari}%")
                    ->orWhereHas('masyarakat', function ($sub) use ($cari) {
                        $sub->where('nama', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('informasi', function ($sub) use ($cari) {
                        $sub->where('judul', 'like', "%{$cari}%");
                    });
            });
        }

        // Filter status komentar
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $komentars = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('user.komentarInformasi.index', compact('komentars'));
    }

    public function show($id)
    {
        $komentar = KomentarInformasi::with([
            'masyarakat',
            'informasi.kategoriInformasi'
        ])->findOrFail($id);

        return view('user.komentarInformasi.show', compact('komentar'));
    }

    public function terbitkan($id)
    {
        $komentar = KomentarInformasi::findOrFail($id);

        $komentar->update([
            'status' => 'diterbitkan'
        ]);

        return redirect()
            ->route('user.komentarInformasi.show', $id)
            ->with('success', 'Komentar berhasil diterbitkan.');
    }

    public function tolak($id)
    {
        $komentar = KomentarInformasi::findOrFail($id);

        $komentar->update([
            'status' => 'ditolak'
        ]);

        return redirect()
            ->route('user.komentarInformasi.show', $id)
            ->with('success', 'Komentar berhasil ditolak.');
    }

    public function destroy($id)
    {
        $komentar = KomentarInformasi::findOrFail($id);

        $komentar->delete();

        return redirect()
            ->route('user.komentarInformasi.index')
            ->with('success', 'Komentar berhasil dihapus.');
    }
}