<?php

namespace App\Http\Controllers\ZonaMasyarakat;

use App\Http\Controllers\Controller;
use App\Models\Informasi;
use App\Models\Konsultasi;
use App\Models\JanjiTemu;
use App\Models\Notifikasi;
use App\Models\PesanKonsultasi;
use App\Models\Testimoni;
use App\Models\VerifikasiIdentitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class ControllerZonaMasyarakat extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    public function dashboard()
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $totalKonsultasi = Konsultasi::where(
            'masyarakatId',
            $masyarakat->id
        )->count();

        $totalJanjiTemu = JanjiTemu::where(
            'masyarakatId',
            $masyarakat->id
        )->count();

        $totalNotifikasi = Notifikasi::where(
            'masyarakatId',
            $masyarakat->id
        )->where('dibaca', false)->count();

        $verifikasiIdentitas = VerifikasiIdentitas::where(
            'masyarakatId',
            $masyarakat->id
        )->latest()->first();

        $informasi = Informasi::latest()->take(6)->get();

        return view(
            'zonamasyarakat.dashboard.dashboardmasyarakat',
            compact(
                'masyarakat',
                'totalKonsultasi',
                'totalJanjiTemu',
                'totalNotifikasi',
                'verifikasiIdentitas',
                'informasi'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT KONSULTASI
    |--------------------------------------------------------------------------
    */
    public function riwayatKonsultasi()
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $konsultasi = Konsultasi::where(
            'masyarakatId',
            $masyarakat->id
        )->latest()->paginate(10);

        return view(
            'zonamasyarakat.konsultasi.index',
            compact('masyarakat', 'konsultasi')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL KONSULTASI
    |--------------------------------------------------------------------------
    */
    public function detailKonsultasi(Konsultasi $konsultasi)
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        abort_unless(
            $konsultasi->masyarakatId == $masyarakat->id,
            403
        );

        $konsultasi->load(['masyarakat', 'petugas']);

        return view(
            'zonamasyarakat.konsultasi.detail',
            compact('masyarakat', 'konsultasi')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PESAN KONSULTASI
    |--------------------------------------------------------------------------
    */
    public function pesanKonsultasi(Konsultasi $konsultasi)
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        abort_unless(
            $konsultasi->masyarakatId == $masyarakat->id,
            403
        );

        $pesan = PesanKonsultasi::where(
            'konsultasiId',
            $konsultasi->id
        )->orderBy('created_at')->get();

        return view(
            'zonamasyarakat.konsultasi.pesan',
            compact('masyarakat', 'konsultasi', 'pesan')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | KIRIM PESAN
    |--------------------------------------------------------------------------
    */
    public function kirimPesan(
        Request $request,
        Konsultasi $konsultasi
    ) {
        $masyarakat = Auth::guard('masyarakat')->user();

        abort_unless(
            $konsultasi->masyarakatId == $masyarakat->id,
            403
        );

        $validated = $request->validate([
            'pesan' => ['required', 'string', 'max:5000'],
        ]);

        PesanKonsultasi::create([
            'konsultasiId' => $konsultasi->id,
            'masyarakatId' => $masyarakat->id,
            'pesan' => $validated['pesan'],
        ]);

        return back()->with('success', 'Pesan berhasil dikirim.');
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT JANJI TEMU
    |--------------------------------------------------------------------------
    */
    public function riwayatJanjiTemu()
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $janjiTemu = JanjiTemu::where(
            'masyarakatId',
            $masyarakat->id
        )->latest()->paginate(10);

        return view(
            'zonamasyarakat.janjitemu.index',
            compact('masyarakat', 'janjiTemu')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM JANJI TEMU
    |--------------------------------------------------------------------------
    */
    public function createJanjiTemu()
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        return view(
            'zonamasyarakat.janjitemu.create',
            compact('masyarakat')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN JANJI TEMU
    |--------------------------------------------------------------------------
    */
    public function storeJanjiTemu(Request $request)
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jam' => ['required'],
            'keperluan' => ['required', 'string', 'max:1000'],
        ]);

        JanjiTemu::create([
            'masyarakatId' => $masyarakat->id,
            'tanggal' => $validated['tanggal'],
            'jam' => $validated['jam'],
            'keperluan' => $validated['keperluan'],
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('masyarakat.janji-temu')
            ->with(
                'success',
                'Janji temu berhasil diajukan dan menunggu konfirmasi petugas.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL JANJI TEMU
    |--------------------------------------------------------------------------
    */
    public function detailJanjiTemu(JanjiTemu $janjiTemu)
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        abort_unless(
            $janjiTemu->masyarakatId == $masyarakat->id,
            403
        );

        return view(
            'zonamasyarakat.janjitemu.detail',
            compact('masyarakat', 'janjiTemu')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFIKASI IDENTITAS
    |--------------------------------------------------------------------------
    */
    public function verifikasiIdentitas()
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $verifikasiIdentitas = VerifikasiIdentitas::where(
            'masyarakatId',
            $masyarakat->id
        )->latest()->first();

        return view(
            'zonamasyarakat.identitas.verifikasiidentitas',
            compact('masyarakat', 'verifikasiIdentitas')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | INFORMASI KUA
    |--------------------------------------------------------------------------
    */
    public function informasi()
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $informasi = Informasi::latest()->paginate(10);

        return view(
            'zonamasyarakat.informasi.index',
            compact('masyarakat', 'informasi')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL INFORMASI
    |--------------------------------------------------------------------------
    */
    public function detailInformasi($id)
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $informasi = Informasi::findOrFail($id);

        return view(
            'zonamasyarakat.informasi.detail',
            compact('masyarakat', 'informasi')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFIKASI
    |--------------------------------------------------------------------------
    */
    public function notifikasi()
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $notifikasi = Notifikasi::where(
            'masyarakatId',
            $masyarakat->id
        )->latest()->paginate(15);

        Notifikasi::where(
            'masyarakatId',
            $masyarakat->id
        )
            ->where('dibaca', false)
            ->update(['dibaca' => true]);

        return view(
            'zonamasyarakat.notifikasi.index',
            compact('masyarakat', 'notifikasi')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TESTIMONI
    |--------------------------------------------------------------------------
    */
    public function createTestimoni()
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        return view(
            'zonamasyarakat.testimoni.create',
            compact('masyarakat')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN TESTIMONI
    |--------------------------------------------------------------------------
    */
    public function storeTestimoni(Request $request)
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'isi' => ['required', 'string', 'max:1000'],
        ]);

        Testimoni::create([
            'masyarakatId' => $masyarakat->id,
            'rating' => $validated['rating'],
            'isi' => $validated['isi'],
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('dashboard.masyarakat')
            ->with(
                'success',
                'Terima kasih. Testimoni Anda berhasil dikirim.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN PROFIL MASYARAKAT
    |--------------------------------------------------------------------------
    */
    public function profile()
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        if (!$masyarakat) {
            return redirect()->route('login.masyarakat');
        }

        return view(
            'zonamasyarakat.profil.index',
            compact('masyarakat')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT PROFIL MASYARAKAT
    |--------------------------------------------------------------------------
    */
    public function editProfile()
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        if (!$masyarakat) {
            return redirect()->route('login.masyarakat');
        }

        return view(
            'zonamasyarakat.profil.editprofil',
            compact('masyarakat')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MEMPERBARUI PROFIL MASYARAKAT
    |--------------------------------------------------------------------------
    */
    public function updateProfile(Request $request)
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        if (!$masyarakat) {
            return redirect()->route('login.masyarakat');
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
                Rule::unique('masyarakat', 'username')
                    ->ignore($masyarakat->id),
            ],

            'noHp' => [
                'nullable',
                'string',
                'max:30',
            ],

            'alamat' => [
                'nullable',
                'string',
                'max:500',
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

            'noHp.max' => 'Nomor HP maksimal 30 karakter.',
            'alamat.max' => 'Alamat maksimal 500 karakter.',

            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',

            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KONFIRMASI PASSWORD
        |--------------------------------------------------------------------------
        | Hanya dijalankan ketika password baru diisi.
        |--------------------------------------------------------------------------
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
        | UPDATE DATA PROFIL
        |--------------------------------------------------------------------------
        */

        $masyarakat->nama = $validated['nama'];
        $masyarakat->username = $validated['username'];
        $masyarakat->noHp = $validated['noHp'] ?? null;
        $masyarakat->alamat = $validated['alamat'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | UPDATE FOTO PROFIL
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('foto')) {
            $folder = public_path('fotoupload/masyarakat');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $file = $request->file('foto');

            $namaFoto = 'masyarakat_' .
                $masyarakat->id . '_' .
                time() . '.' .
                $file->getClientOriginalExtension();

            // Simpan foto baru.
            $file->move($folder, $namaFoto);

            // Hapus foto lama jika tersedia.
            if (!empty($masyarakat->foto)) {
                $fotoLama = $folder . '/' . basename($masyarakat->foto);

                if (
                    File::exists($fotoLama) &&
                    File::isFile($fotoLama)
                ) {
                    File::delete($fotoLama);
                }
            }

            $masyarakat->foto = $namaFoto;
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE PASSWORD
        |--------------------------------------------------------------------------
        | Password lama tidak berubah jika kolom password kosong.
        |--------------------------------------------------------------------------
        */

        if ($request->filled('password')) {
            $masyarakat->password = Hash::make(
                $validated['password']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN PERUBAHAN
        |--------------------------------------------------------------------------
        */

        $masyarakat->save();

        return redirect()
            ->route('profil.masyarakat')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
