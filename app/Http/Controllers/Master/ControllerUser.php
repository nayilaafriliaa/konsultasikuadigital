<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ControllerUser extends Controller
{
    /**
     * Menampilkan daftar user beserta statistik.
     */
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('cari'), function ($query) use ($request) {
                $cari = $request->cari;

                $query->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', "%{$cari}%")
                        ->orWhere('username', 'like', "%{$cari}%");
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->where('role', $request->role);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistik seluruh user
        $jumlahData = User::count();
        $jumlahAdmin = User::where('role', 'admin')->count();
        $jumlahPetugas = User::where('role', 'petugas')->count();

        // Statistik status akun
        $jumlahAktif = User::where('status', 'aktif')->count();
        $jumlahNonaktif = User::where('status', 'nonaktif')->count();

        return view('user.user.index', compact(
            'users',
            'jumlahData',
            'jumlahAdmin',
            'jumlahPetugas',
            'jumlahAktif',
            'jumlahNonaktif'
        ));
    }

    /**
     * Menampilkan formulir tambah user.
     */
    public function create()
    {
        return view('user.user.create');
    }

    /**
     * Menyimpan user baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            // Username boleh menggunakan spasi.
            'username' => [
                'required',
                'string',
                'max:100',
                'unique:user,username',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
            ],

            'role' => [
                'required',
                Rule::in(['admin', 'petugas']),
            ],

            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.string' => 'Nama lengkap harus berupa teks.',
            'nama.max' => 'Nama lengkap maksimal 255 karakter.',

            'username.required' => 'Username wajib diisi.',
            'username.max' => 'Username maksimal 100 karakter.',
            'username.unique' =>
            'Username sudah digunakan. Silakan pilih username lain.',

            'password.required' => 'Password wajib diisi.',
            'password.min' =>
            'Password harus terdiri dari minimal 8 karakter.',

            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid.',

            'status.required' => 'Status akun wajib dipilih.',
            'status.in' => 'Status akun harus Aktif atau Nonaktif.',

            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $data = [
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'status' => $validated['status'],
        ];

        // Upload foto jika tersedia.
        if ($request->hasFile('foto')) {
            $data['foto'] = $this->uploadFoto(
                $request->file('foto')
            );
        }

        User::create($data);

        return redirect()
            ->route('user.user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail user.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);

        return view('user.user.show', compact('user'));
    }

    /**
     * Menampilkan formulir edit user.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);

        return view('user.user.edit', compact('user'));
    }

    /**
     * Memperbarui data user.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            // Username boleh menggunakan spasi.
            // Username milik user yang sedang diedit tetap diperbolehkan.
            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('user', 'username')->ignore($user->id),
            ],

            // Password boleh dikosongkan jika tidak ingin diganti.
            'password' => [
                'nullable',
                'string',
                'min:8',
            ],

            'role' => [
                'required',
                Rule::in(['admin', 'petugas']),
            ],

            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.string' => 'Nama lengkap harus berupa teks.',
            'nama.max' => 'Nama lengkap maksimal 255 karakter.',

            'username.required' => 'Username wajib diisi.',
            'username.max' => 'Username maksimal 100 karakter.',
            'username.unique' =>
            'Username sudah digunakan oleh user lain.',

            'password.min' =>
            'Password baru harus terdiri dari minimal 8 karakter.',

            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid.',

            'status.required' => 'Status akun wajib dipilih.',
            'status.in' => 'Status akun harus Aktif atau Nonaktif.',

            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Perbarui informasi utama.
        $user->nama = $validated['nama'];
        $user->username = $validated['username'];
        $user->role = $validated['role'];
        $user->status = $validated['status'];

        // Password hanya diperbarui jika diisi.
        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        // Ganti foto jika ada foto baru.
        if ($request->hasFile('foto')) {
            $namaFotoLama = $user->foto;

            $namaFotoBaru = $this->uploadFoto(
                $request->file('foto')
            );

            $user->foto = $namaFotoBaru;

            // Hapus foto sebelumnya.
            $this->hapusFoto($namaFotoLama);
        }

        $user->save();

        return redirect()
            ->route('user.user.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    /**
     * Menghapus user.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        // Cegah user menghapus akun yang sedang digunakan.
        if (
            Auth::guard('user')->check()
            && (int) Auth::guard('user')->id() === (int) $user->id
        ) {
            return redirect()
                ->route('user.user.index')
                ->with(
                    'error',
                    'Anda tidak dapat menghapus akun yang sedang digunakan.'
                );
        }

        $namaFoto = $user->foto;

        $user->delete();

        // Hapus foto profil user.
        $this->hapusFoto($namaFoto);

        return redirect()
            ->route('user.user.index')
            ->with('success', 'User berhasil dihapus.');
    }

    /**
     * Mengunggah foto user.
     */
    private function uploadFoto($file): string
    {
        $folder = public_path('fotoupload/user');

        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $namaFile = uniqid('user_', true)
            . '.'
            . strtolower($file->getClientOriginalExtension());

        $file->move($folder, $namaFile);

        return $namaFile;
    }

    /**
     * Menghapus foto user jika tersedia.
     */
    private function hapusFoto(?string $namaFoto): void
    {
        if (empty($namaFoto)) {
            return;
        }

        $path = public_path(
            'fotoupload/user/' . basename($namaFoto)
        );

        if (File::exists($path) && File::isFile($path)) {
            File::delete($path);
        }
    }
}
