<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlatController extends Controller
{
    /** LIST */
    public function index()
    {
        $alat = DB::table('alat')
            ->join('kategori', 'kategori.id', '=', 'alat.kategoriId')
            ->join('merk', 'merk.id', '=', 'alat.merkId')
            ->join('kondisi', 'kondisi.id', '=', 'alat.kondisiId')
            ->select(
                'alat.*',
                'kategori.namaKategori',
                'merk.namaMerk',
                'kondisi.namaKondisi'
            )
            ->orderBy('alat.created_at', 'desc')
            ->get();

        return view('user.alat.index', compact('alat'));
    }

    /** FORM CREATE */
    public function create()
    {
        return view('user.alat.create', [
            'kategori' => DB::table('kategori')->get(),
            'merk'     => DB::table('merk')->get(),
            'kondisi'  => DB::table('kondisi')->get(),
        ]);
    }

    /** SIMPAN */
    public function store(Request $request)
    {
        $request->validate([
            'namaAlat'   => 'required',
            'kategoriId' => 'required',
            'merkId'     => 'required',
            'kondisiId'  => 'required',
            'hargaSewa'  => 'required|numeric',
            'stok'       => 'required|numeric',
        ]);

        DB::table('alat')->insert([
            'namaAlat'   => $request->namaAlat,
            'kategoriId' => $request->kategoriId,
            'merkId'     => $request->merkId,
            'kondisiId'  => $request->kondisiId,
            'hargaSewa'  => $request->hargaSewa,
            'stok'       => $request->stok,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('user.master.alat.index')
            ->with('success', 'Alat berhasil ditambahkan');
    }

    /** DETAIL */
    public function show($id)
    {
        $alat = DB::table('alat')
            ->join('kategori', 'kategori.id', '=', 'alat.kategoriId')
            ->join('merk', 'merk.id', '=', 'alat.merkId')
            ->join('kondisi', 'kondisi.id', '=', 'alat.kondisiId')
            ->where('alat.id', $id)
            ->select(
                'alat.*',
                'kategori.namaKategori',
                'merk.namaMerk',
                'kondisi.namaKondisi'
            )
            ->first();

        return view('user.alat.show', compact('alat'));
    }

    /** FORM EDIT */
    public function edit($id)
    {
        return view('user.alat.edit', [
            'alat'     => DB::table('alat')->where('id', $id)->first(),
            'kategori' => DB::table('kategori')->get(),
            'merk'     => DB::table('merk')->get(),
            'kondisi'  => DB::table('kondisi')->get(),
        ]);
    }

    /** UPDATE */
    public function update(Request $request, $id)
    {
        DB::table('alat')->where('id', $id)->update([
            'namaAlat'   => $request->namaAlat,
            'kategoriId' => $request->kategoriId,
            'merkId'     => $request->merkId,
            'kondisiId'  => $request->kondisiId,
            'hargaSewa'  => $request->hargaSewa,
            'stok'       => $request->stok,
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('user.master.alat.index')
            ->with('success', 'Alat berhasil diupdate');
    }

    /** HAPUS */
    public function destroy($id)
    {
        DB::table('alat')->where('id', $id)->delete();

        return back()->with('success', 'Alat berhasil dihapus');
    }
}