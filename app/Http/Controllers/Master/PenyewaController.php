<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Penyewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PenyewaController extends Controller
{
    /**
     * Tampilkan daftar penyewa
     */
    public function index()
    {
        $penyewa = Penyewa::orderBy('id', 'desc')->get();
        return view('user.penyewa.index', compact('penyewa'));
    }

    /**
     * Form tambah penyewa
     */
    public function create()
    {
        return view('user.penyewa.create');
    }

    /**
     * Simpan data penyewa
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required',
            'username' => 'required|unique:penyewa,username',
            'noHp'     => 'required',
            'password' => 'required|min:4',
        ]);

        Penyewa::create([
            'nama'     => $request->nama,
            'username' => $request->username,
            'noHp'     => $request->noHp,
            'alamat'   => $request->alamat,
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('user.master.penyewa.index')
            ->with('success', 'Penyewa berhasil ditambahkan');
    }

    /**
     * Detail penyewa
     */
    public function show($id)
    {
        $penyewa = Penyewa::findOrFail($id);
        return view('user.penyewa.show', compact('penyewa'));
    }

    /**
     * Form edit penyewa
     */
    public function edit($id)
    {
        $penyewa = Penyewa::findOrFail($id);
        return view('user.penyewa.edit', compact('penyewa'));
    }

    /**
     * Update data penyewa
     */
    public function update(Request $request, $id)
    {
        $penyewa = Penyewa::findOrFail($id);

        $request->validate([
            'nama'     => 'required',
            'username' => 'required|unique:penyewa,username,' . $penyewa->id,
            'noHp'     => 'required',
        ]);

        $data = [
            'nama'     => $request->nama,
            'username' => $request->username,
            'noHp'     => $request->noHp,
            'alamat'   => $request->alamat,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $penyewa->update($data);

        return redirect()
            ->route('user.master.penyewa.index')
            ->with('success', 'Data penyewa berhasil diupdate');
    }

    /**
     * Hapus penyewa
     */
    public function destroy($id)
    {
        Penyewa::findOrFail($id)->delete();

        return redirect()
            ->route('user.master.penyewa.index')
            ->with('success', 'Penyewa berhasil dihapus');
    }
}