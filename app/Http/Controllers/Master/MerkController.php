<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MerkController extends Controller
{
    /** LIST */
    public function index()
    {
        $merk = DB::table('merk')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.merk.index', compact('merk'));
    }

    /** FORM CREATE */
    public function create()
    {
        return view('user.merk.create');
    }

    /** SIMPAN */
    public function store(Request $request)
    {
        $request->validate([
            'namaMerk' => 'required'
        ]);

        DB::table('merk')->insert([
            'namaMerk'  => $request->namaMerk,
            'created_at'=> now(),
            'updated_at'=> now()
        ]);

        return redirect()
            ->route('user.master.merk.index')
            ->with('success', 'Merk berhasil ditambahkan');
    }

    /** FORM EDIT */
    public function edit($id)
    {
        $merk = DB::table('merk')->where('id', $id)->first();

        return view('user.merk.edit', compact('merk'));
    }

    /** UPDATE */
    public function update(Request $request, $id)
    {
        $request->validate([
            'namaMerk' => 'required'
        ]);

        DB::table('merk')
            ->where('id', $id)
            ->update([
                'namaMerk'  => $request->namaMerk,
                'updated_at'=> now()
            ]);

        return redirect()
            ->route('user.master.merk.index')
            ->with('success', 'Merk berhasil diupdate');
    }

    /** DETAIL */
    public function show($id)
    {
        $merk = DB::table('merk')->where('id', $id)->first();

        return view('user.merk.show', compact('merk'));
    }

    /** HAPUS */
    public function destroy($id)
    {
        DB::table('merk')->where('id', $id)->delete();

        return redirect()
            ->route('user.master.merk.index')
            ->with('success', 'Merk berhasil dihapus');
    }
}