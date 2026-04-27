<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ModelUser;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ======================
    // TAMPIL DATA
    // ======================
    public function index()
    {
        $data = ModelUser::all();
        return view('user.user.index', compact('data'));
    }

    // ======================
    // FORM TAMBAH
    // ======================
    public function create()
    {
        return view('user.user.create');
    }

    // ======================
    // SIMPAN DATA
    // ======================
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required',
            'username' => 'required|unique:user,username',
            'password' => 'required',
            'role'     => 'required'
        ]);

        ModelUser::create([
            'nama'     => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => $request->role
        ]);

        return redirect()->route('user.master.user.index')
            ->with('success', 'Data user berhasil ditambahkan');
    }

    // ======================
    // DETAIL
    // ======================
    public function show($id)
    {
        $user = ModelUser::findOrFail($id);
        return view('user.user.show', compact('user'));
    }

    // ======================
    // FORM EDIT
    // ======================
    public function edit($id)
    {
        $user = ModelUser::findOrFail($id);
        return view('user.user.edit', compact('user'));
    }

    // ======================
    // UPDATE
    // ======================
    public function update(Request $request, $id)
    {
        $user = ModelUser::findOrFail($id);

        $request->validate([
            'nama'     => 'required',
            'username' => 'required|unique:user,username,' . $id,
            'password' => 'nullable',
            'role'     => 'required'
        ]);

        $data = [
            'nama'     => $request->nama,
            'username' => $request->username,
            'role'     => $request->role
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('user.master.user.index')
            ->with('success', 'Data user berhasil diupdate');
    }

    // ======================
    // HAPUS
    // ======================
    public function destroy($id)
    {
        $user = ModelUser::findOrFail($id);
        $user->delete();

        return redirect()->route('user.master.user.index')
            ->with('success', 'Data user berhasil dihapus');
    }
}