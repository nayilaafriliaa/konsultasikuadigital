<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Artikel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;

class ArtikelController extends Controller
{
    // ================= INDEX =================
    public function index()
    {
        $artikels = Artikel::latest()->get();
        return view('user.artikel.index', compact('artikels'));
    }

    // ================= CREATE =================
    public function create()
    {
        return view('user.artikel.create');
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'judul'  => 'required|string|max:255',
            'isi'    => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaFile = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/artikel'), $namaFile);
        }

        Artikel::create([
            'judul'  => $request->judul,
            'isi'    => $request->isi,
            'gambar' => $namaFile,
            'userId' => Auth::id(), // ✅ integer pasti
        ]);

        return redirect()
            ->route('user.artikel.index')
            ->with('success', 'Artikel berhasil ditambahkan');
    }

    // ================= SHOW =================
    public function show($id)
    {
        $artikel = Artikel::with('user')->findOrFail($id);
        return view('user.artikel.show', compact('artikel'));
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('user.artikel.edit', compact('artikel'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $artikel = Artikel::findOrFail($id);

        $request->validate([
            'judul'  => 'required|string|max:255',
            'isi'    => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // jika upload gambar baru
        if ($request->hasFile('gambar')) {
            if (
                $artikel->gambar &&
                File::exists(public_path('uploads/artikel/' . $artikel->gambar))
            ) {
                File::delete(public_path('uploads/artikel/' . $artikel->gambar));
            }

            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/artikel'), $namaFile);

            $artikel->gambar = $namaFile;
        }

        $artikel->update([
            'judul' => $request->judul,
            'isi'   => $request->isi,
        ]);

        return redirect()
            ->route('user.artikel.index')
            ->with('success', 'Artikel berhasil diupdate');
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        $artikel = Artikel::findOrFail($id);

        if (
            $artikel->gambar &&
            File::exists(public_path('uploads/artikel/' . $artikel->gambar))
        ) {
            File::delete(public_path('uploads/artikel/' . $artikel->gambar));
        }

        $artikel->delete();

        return redirect()
            ->route('user.artikel.index')
            ->with('success', 'Artikel berhasil dihapus');
    }
}