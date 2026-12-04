<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class ControllerProfilUser extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN HALAMAN PROFIL
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $akun = Auth::guard('user')->user();

        if (!$akun) {
            return redirect()->route('login.user');
        }

        return view('user.profil.index', compact('akun'));
    }

    /*
    |--------------------------------------------------------------------------
    | MEMPERBARUI PROFIL USER
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $akun = Auth::guard('user')->user();

        if (!$akun) {
            return redirect()->route('login.user');
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI INFORMASI PROFIL
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
            ],

            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('user', 'username')->ignore($akun->id),
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
            ],

        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama maksimal 100 karakter.',

            'username.required' => 'Username wajib diisi.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username sudah digunakan pengguna lain.',

            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',

            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KONFIRMASI PASSWORD
        |--------------------------------------------------------------------------
        | Hanya dijalankan ketika pengguna mengisi password baru.
        */

        if ($request->filled('password')) {
            $request->validate([
                'password_confirmation' => [
                    'required',
                    'same:password',
                ],
            ], [
                'password_confirmation.required' => 'Konfirmasi password wajib diisi.',
                'password_confirmation.same' => 'Konfirmasi password tidak sama dengan password baru.',
            ]);
        }
        /*
        |--------------------------------------------------------------------------
        | UPDATE NAMA DAN USERNAME
        |--------------------------------------------------------------------------
        */

        $akun->nama = $validated['nama'];
        $akun->username = $validated['username'];

        /*
        |--------------------------------------------------------------------------
        | UPDATE FOTO PROFIL
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('foto')) {

            $folder = public_path('fotoupload/user');

            // Membuat folder jika belum tersedia.
            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $file = $request->file('foto');

            $namaFoto = 'user_' .
                $akun->id . '_' .
                time() . '.' .
                $file->getClientOriginalExtension();

            // Simpan foto baru.
            $file->move($folder, $namaFoto);

            // Hapus foto lama setelah foto baru berhasil disimpan.
            if (!empty($akun->foto)) {

                $fotoLama = $folder . '/' . $akun->foto;

                if (
                    File::exists($fotoLama) &&
                    File::isFile($fotoLama)
                ) {
                    File::delete($fotoLama);
                }
            }

            $akun->foto = $namaFoto;
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE PASSWORD
        |--------------------------------------------------------------------------
        */

        if ($request->filled('password')) {

            $akun->password = Hash::make($validated['password']);
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN PERUBAHAN
        |--------------------------------------------------------------------------
        */

        $akun->save();

        /*
        |--------------------------------------------------------------------------
        | REDIRECT SETELAH BERHASIL
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('profile.user')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
