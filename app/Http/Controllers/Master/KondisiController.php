<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KondisiController extends Controller
{
    /** LIST */
    public function index()
    {
        $kondisi = DB::table('kondisi')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.kondisi.index', compact('kondisi'));
    }

    /** FORM CREATE */
    public function create()
    {
        return view('user.kondisi.create');
    }

    /** SIMPAN */
    public function store(Request $request)
    {
        $request->validate([
            'namaKondisi' => 'required'
        ]);

        DB::table('kondisi')->insert([
            'namaKondisi' => $request->namaKondisi,
            'created_at'  => now(),
            'updated_at'  => now()
        ]);

        return redirect()
            ->route('user.master.kondisi.index')
            ->with('success', 'Kondisi berhasil ditambahkan');
    }

    /** FORM EDIT */
    public function edit($id)
    {
        $kondisi = DB::table('kondisi')->where('id', $id)->first();

        return view('user.kondisi.edit', compact('kondisi'));
    }

    /** UPDATE */
    public function update(Request $request, $id)
    {
        $request->validate([
            'namaKondisi' => 'required'
        ]);

        DB::table('kondisi')
            ->where('id', $id)
            ->update([
                'namaKondisi' => $request->namaKondisi,
                'updated_at'  => now()
            ]);

        return redirect()
            ->route('user.master.kondisi.index')
            ->with('success', 'Kondisi berhasil diupdate');
    }

    /** DETAIL */
    public function show($id)
    {
        $kondisi = DB::table('kondisi')->where('id', $id)->first();

        return view('user.kondisi.show', compact('kondisi'));
    }

    /** HAPUS */
    public function destroy($id)
    {
        DB::table('kondisi')->where('id', $id)->delete();

        return redirect()
            ->route('user.master.kondisi.index')
            ->with('success', 'Kondisi berhasil dihapus');
    }
}