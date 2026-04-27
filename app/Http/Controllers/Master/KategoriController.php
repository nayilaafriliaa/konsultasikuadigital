<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    /** LIST */
    public function index()
    {
        $kategori = DB::table('kategori')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.kategori.index', compact('kategori'));
    }

    /** FORM CREATE */
    public function create()
    {
        return view('user.kategori.create');
    }

    /** SIMPAN */
    public function store(Request $request)
    {
        $request->validate([
            'namaKategori' => 'required'
        ]);

        DB::table('kategori')->insert([
            'namaKategori' => $request->namaKategori,
            'created_at'   => now(),
            'updated_at'   => now()
        ]);

        return redirect()
            ->route('user.master.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    /** FORM EDIT */
    public function edit($id)
    {
        $kategori = DB::table('kategori')->where('id', $id)->first();

        return view('user.kategori.edit', compact('kategori'));
    }

    /** UPDATE */
    public function update(Request $request, $id)
    {
        $request->validate([
            'namaKategori' => 'required'
        ]);

        DB::table('kategori')
            ->where('id', $id)
            ->update([
                'namaKategori' => $request->namaKategori,
                'updated_at'   => now()
            ]);

        return redirect()
            ->route('user.master.kategori.index')
            ->with('success', 'Kategori berhasil diupdate');
    }

    /** DETAIL */
    public function show($id)
    {
        $kategori = DB::table('kategori')->where('id', $id)->first();

        return view('user.kategori.show', compact('kategori'));
    }

    /** HAPUS */
    public function destroy($id)
    {
        DB::table('kategori')->where('id', $id)->delete();

        return redirect()
            ->route('user.master.kategori.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}