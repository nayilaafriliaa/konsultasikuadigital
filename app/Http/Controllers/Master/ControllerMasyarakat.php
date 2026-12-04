<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Masyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ControllerMasyarakat extends Controller
{
    /**
     * Menampilkan daftar masyarakat beserta statistik.
     */
   public function index(Request $request)
{
    $query = Masyarakat::query();

    if ($request->filled('cari')) {
        $cari = $request->cari;

        $query->where(function ($q) use ($cari) {
            $q->where('nama', 'like', "%{$cari}%")
                ->orWhere('username', 'like', "%{$cari}%")
                ->orWhere('email', 'like', "%{$cari}%")
                ->orWhere('noHp', 'like', "%{$cari}%");
        });
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $masyarakats = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('user.masyarakat.index', [
        'masyarakats' => $masyarakats,
        'jumlahData' => Masyarakat::count(),
        'jumlahPending' => Masyarakat::where('status', 'pending')->count(),
        'jumlahDisetujui' => Masyarakat::where('status', 'disetujui')->count(),
        'jumlahDitolak' => Masyarakat::where('status', 'ditolak')->count(),
    ]);
}

    /**
     * Menampilkan formulir tambah masyarakat.
     */
    public function create()
    {
        return view('user.masyarakat.create');
    }

    /**
     * Menyimpan masyarakat baru.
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
                'max:255',
                'unique:masyarakat,username',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:masyarakat,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
            ],

            'noHp' => [
                'nullable',
                'string',
                'max:20',
            ],

            'alamat' => [
                'nullable',
                'string',
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.string' => 'Nama lengkap harus berupa teks.',
            'nama.max' => 'Nama lengkap maksimal 255 karakter.',

            'username.required' => 'Username wajib diisi.',
            'username.max' => 'Username maksimal 255 karakter.',
            'username.unique' => 'Username sudah digunakan.',

            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah digunakan.',

            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal harus 8 karakter.',

            'noHp.max' => 'Nomor HP maksimal 20 karakter.',

            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $data = [
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'password' => Hash::make($validated['password']),
            'noHp' => $validated['noHp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,

            // Akun baru menunggu persetujuan admin.
            'status' => 'pending',
            'approvedAt' => null,
        ];

        // Upload foto jika tersedia.
        if ($request->hasFile('foto')) {
            $data['foto'] = $this->uploadFoto(
                $request->file('foto')
            );
        }

        Masyarakat::create($data);

        return redirect()
            ->route('user.masyarakat.index')
            ->with('success', 'Masyarakat berhasil ditambahkan dan menunggu persetujuan.');
    }

    /**
     * Menampilkan detail masyarakat.
     */
    public function show(string $id)
    {
        $masyarakat = Masyarakat::findOrFail($id);

        return view('user.masyarakat.show', compact('masyarakat'));
    }

    /**
     * Menampilkan formulir edit masyarakat.
     */
    public function edit(string $id)
    {
        $masyarakat = Masyarakat::findOrFail($id);

        return view('user.masyarakat.edit', compact('masyarakat'));
    }

    /**
     * Memperbarui data masyarakat.
     */
    public function update(Request $request, string $id)
    {
        $masyarakat = Masyarakat::findOrFail($id);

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
                'max:255',
                Rule::unique('masyarakat', 'username')
                    ->ignore($masyarakat->id),
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('masyarakat', 'email')
                    ->ignore($masyarakat->id),
            ],

            // Password boleh dikosongkan jika tidak diganti.
            'password' => [
                'nullable',
                'string',
                'min:8',
            ],

            'noHp' => [
                'nullable',
                'string',
                'max:20',
            ],

            'alamat' => [
                'nullable',
                'string',
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.string' => 'Nama lengkap harus berupa teks.',
            'nama.max' => 'Nama lengkap maksimal 255 karakter.',

            'username.required' => 'Username wajib diisi.',
            'username.max' => 'Username maksimal 255 karakter.',
            'username.unique' => 'Username sudah digunakan oleh masyarakat lain.',

            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah digunakan oleh masyarakat lain.',

            'password.min' => 'Password baru minimal harus 8 karakter.',

            'noHp.max' => 'Nomor HP maksimal 20 karakter.',

            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Perbarui informasi masyarakat.
        $masyarakat->nama = $validated['nama'];
        $masyarakat->username = $validated['username'];
        $masyarakat->email = $validated['email'] ?? null;
        $masyarakat->noHp = $validated['noHp'] ?? null;
        $masyarakat->alamat = $validated['alamat'] ?? null;

        // Password hanya diperbarui jika diisi.
        if (!empty($validated['password'])) {
            $masyarakat->password = Hash::make($validated['password']);
        }

        // Ganti foto jika ada foto baru.
        if ($request->hasFile('foto')) {
            $namaFotoLama = $masyarakat->foto;

            $namaFotoBaru = $this->uploadFoto(
                $request->file('foto')
            );

            $masyarakat->foto = $namaFotoBaru;
        } else {
            $namaFotoLama = null;
        }

        $masyarakat->save();

        // Hapus foto lama setelah data berhasil disimpan.
        if ($namaFotoLama) {
            $this->hapusFoto($namaFotoLama);
        }

        return redirect()
            ->route('user.masyarakat.index')
            ->with('success', 'Data masyarakat berhasil diperbarui.');
    }

    /**
     * Menyetujui akun masyarakat.
     */
    public function setujui(string $id)
    {
        $masyarakat = Masyarakat::findOrFail($id);

        $masyarakat->status = 'disetujui';
        $masyarakat->approvedAt = now();
        $masyarakat->save();

        return redirect()
            ->back()
            ->with('success', 'Akun masyarakat berhasil disetujui.');
    }

    /**
     * Menolak akun masyarakat.
     */
    public function tolak(string $id)
    {
        $masyarakat = Masyarakat::findOrFail($id);

        $masyarakat->status = 'ditolak';
        $masyarakat->approvedAt = null;
        $masyarakat->save();

        return redirect()
            ->back()
            ->with('success', 'Akun masyarakat berhasil ditolak.');
    }

    /**
     * Mengembalikan akun ke status pending.
     */
    public function pending(string $id)
    {
        $masyarakat = Masyarakat::findOrFail($id);

        $masyarakat->status = 'pending';
        $masyarakat->approvedAt = null;
        $masyarakat->save();

        return redirect()
            ->back()
            ->with('success', 'Status masyarakat dikembalikan menjadi pending.');
    }

    /**
     * Menghapus masyarakat.
     */
    public function destroy(string $id)
    {
        $masyarakat = Masyarakat::findOrFail($id);

        $namaFoto = $masyarakat->foto;

        $masyarakat->delete();

        $this->hapusFoto($namaFoto);

        return redirect()
            ->route('user.masyarakat.index')
            ->with('success', 'Data masyarakat berhasil dihapus.');
    }

    /**
     * Mengunggah foto masyarakat.
     */
    private function uploadFoto($file): string
    {
        $folder = public_path('fotoupload/masyarakat');

        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $namaFile = uniqid('masyarakat_', true)
            . '.'
            . strtolower($file->getClientOriginalExtension());

        $file->move($folder, $namaFile);

        return $namaFile;
    }

    /**
     * Menghapus foto masyarakat jika tersedia.
     */
    private function hapusFoto(?string $namaFoto): void
    {
        if (empty($namaFoto)) {
            return;
        }

        $path = public_path(
            'fotoupload/masyarakat/' . basename($namaFoto)
        );

        if (File::exists($path) && File::isFile($path)) {
            File::delete($path);
        }
    }
}
