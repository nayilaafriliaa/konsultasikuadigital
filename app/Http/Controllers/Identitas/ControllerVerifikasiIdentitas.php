<?php

namespace App\Http\Controllers\Identitas;

use App\Http\Controllers\Controller;
use App\Models\VerifikasiIdentitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ControllerVerifikasiIdentitas extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT - HALAMAN VERIFIKASI IDENTITAS
    |--------------------------------------------------------------------------
    */

    public function indexMasyarakat()
    {
        $masyarakatId = Auth::guard('masyarakat')->id();

        if (!$masyarakatId) {
            return redirect()->route('login.masyarakat');
        }

        $verifikasi = VerifikasiIdentitas::where(
            'masyarakatId',
            $masyarakatId
        )->latest()->first();

        return view(
            'zonamasyarakat.identitas.verifikasiidentitas',
            compact('verifikasi')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT - HALAMAN PENGAJUAN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $masyarakatId = Auth::guard('masyarakat')->id();

        if (!$masyarakatId) {
            return redirect()->route('login.masyarakat');
        }

        $verifikasiAktif = VerifikasiIdentitas::where(
            'masyarakatId',
            $masyarakatId
        )->whereIn('status', [
            'menunggu',
            'terverifikasi',
        ])->exists();

        if ($verifikasiAktif) {
            return redirect()
                ->route('verifikasi.masyarakat.index')
                ->with(
                    'error',
                    'Pengajuan verifikasi identitas masih aktif atau sudah terverifikasi.'
                );
        }

        $verifikasi = null;

        return view(
            'zonamasyarakat.identitas.verifikasiidentitas',
            compact('verifikasi')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT - SIMPAN PENGAJUAN VERIFIKASI
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $masyarakatId = Auth::guard('masyarakat')->id();

        if (!$masyarakatId) {
            return redirect()->route('login.masyarakat');
        }

        $validated = $request->validate([
            'fotoKtp' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],

            'nik' => [
                'required',
                'digits:16',
            ],

            'namaKtp' => [
                'required',
                'string',
                'max:255',
            ],

            'tempatLahir' => [
                'nullable',
                'string',
                'max:255',
            ],

            'tanggalLahir' => [
                'nullable',
                'date',
            ],

            'jenisKelamin' => [
                'nullable',
                'string',
                'max:50',
            ],

            'golDarah' => [
                'nullable',
                'string',
                'max:5',
            ],

            'alamatKtp' => [
                'required',
                'string',
            ],

            'rtRw' => [
                'nullable',
                'string',
                'max:10',
            ],

            'kelDesa' => [
                'nullable',
                'string',
                'max:255',
            ],

            'kecamatan' => [
                'nullable',
                'string',
                'max:255',
            ],

            'kabupatenKota' => [
                'nullable',
                'string',
                'max:255',
            ],

            'provinsi' => [
                'nullable',
                'string',
                'max:255',
            ],

            'agama' => [
                'nullable',
                'string',
                'max:100',
            ],

            'statusPerkawinan' => [
                'nullable',
                'string',
                'max:100',
            ],

            'pekerjaan' => [
                'nullable',
                'string',
                'max:255',
            ],

            'kewarganegaraan' => [
                'nullable',
                'string',
                'max:10',
            ],

            'berlakuHingga' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        // Cegah pengajuan ganda yang masih aktif.
        $verifikasiAktif = VerifikasiIdentitas::where(
            'masyarakatId',
            $masyarakatId
        )->whereIn('status', [
            'menunggu',
            'terverifikasi',
        ])->exists();

        if ($verifikasiAktif) {
            return redirect()
                ->route('verifikasi.masyarakat.index')
                ->with(
                    'error',
                    'Anda masih memiliki pengajuan yang menunggu verifikasi atau sudah terverifikasi.'
                );
        }

        $fotoKtpPath = null;

        try {
            /*
             * Simpan foto KTP ke:
             * storage/app/public/fotoKtp
             */
            $fotoKtpPath = $request->file('fotoKtp')->store(
                'fotoKtp',
                'public'
            );

            /*
             * Pastikan proses penyimpanan berhasil
             * dan file benar-benar tersedia.
             */
            if (
                !$fotoKtpPath ||
                !Storage::disk('public')->exists($fotoKtpPath)
            ) {
                if ($fotoKtpPath) {
                    Storage::disk('public')->delete($fotoKtpPath);
                }

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Foto KTP gagal disimpan. Silakan coba kembali.'
                    );
            }

            /*
             * Simpan data pengajuan ke database.
             */
            DB::transaction(function () use (
                $validated,
                $masyarakatId,
                $fotoKtpPath
            ) {
                VerifikasiIdentitas::create([
                    'masyarakatId' => $masyarakatId,
                    'fotoKtp' => $fotoKtpPath,

                    'nik' => $validated['nik'],
                    'namaKtp' => $validated['namaKtp'],
                    'tempatLahir' => $validated['tempatLahir'] ?? null,
                    'tanggalLahir' => $validated['tanggalLahir'] ?? null,
                    'jenisKelamin' => $validated['jenisKelamin'] ?? null,
                    'golDarah' => $validated['golDarah'] ?? null,
                    'alamatKtp' => $validated['alamatKtp'],
                    'rtRw' => $validated['rtRw'] ?? null,
                    'kelDesa' => $validated['kelDesa'] ?? null,
                    'kecamatan' => $validated['kecamatan'] ?? null,
                    'kabupatenKota' => $validated['kabupatenKota'] ?? null,
                    'provinsi' => $validated['provinsi'] ?? null,
                    'agama' => $validated['agama'] ?? null,
                    'statusPerkawinan' => $validated['statusPerkawinan'] ?? null,
                    'pekerjaan' => $validated['pekerjaan'] ?? null,
                    'kewarganegaraan' => $validated['kewarganegaraan'] ?? null,
                    'berlakuHingga' => $validated['berlakuHingga'] ?? null,

                    'status' => 'menunggu',
                    'catatan' => null,
                    'diverifikasiAt' => null,
                ]);
            });

            return redirect()
                ->route('verifikasi.masyarakat.index')
                ->with(
                    'success',
                    'Pengajuan verifikasi identitas berhasil dikirim.'
                );

        } catch (Throwable $e) {

            /*
             * Jika penyimpanan database gagal,
             * hapus foto yang sebelumnya sudah diunggah.
             */
            if (
                $fotoKtpPath &&
                Storage::disk('public')->exists($fotoKtpPath)
            ) {
                Storage::disk('public')->delete($fotoKtpPath);
            }

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Pengajuan gagal disimpan. Silakan coba kembali.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN / PETUGAS - DAFTAR VERIFIKASI IDENTITAS
    |--------------------------------------------------------------------------
    */

   public function index(Request $request)
{
    $query = VerifikasiIdentitas::with('masyarakat');

    // Pencarian berdasarkan NIK, nama KTP, atau nama masyarakat.
    if ($request->filled('cari')) {
        $cari = $request->cari;

        $query->where(function ($q) use ($cari) {
            $q->where('nik', 'like', "%{$cari}%")
                ->orWhere('namaKtp', 'like', "%{$cari}%")
                ->orWhereHas('masyarakat', function ($masyarakat) use ($cari) {
                    $masyarakat->where('nama', 'like', "%{$cari}%");
                });
        });
    }

    // Filter berdasarkan status.
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Filter berdasarkan tanggal pengajuan.
    if ($request->filled('tanggal')) {
        $query->whereDate('created_at', $request->tanggal);
    }

    // Pagination.
    $verifikasiIdentitas = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view(
        'user.identitas.index',
        compact('verifikasiIdentitas')
    );
}

    /*
    |--------------------------------------------------------------------------
    | ADMIN / PETUGAS - DETAIL VERIFIKASI IDENTITAS
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $verifikasi = VerifikasiIdentitas::with('masyarakat')
            ->findOrFail($id);

        return view(
            'user.identitas.show',
            compact('verifikasi')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN / PETUGAS - SETUJUI VERIFIKASI
    |--------------------------------------------------------------------------
    */

    public function setujui($id)
    {
        $verifikasi = VerifikasiIdentitas::findOrFail($id);

        if ($verifikasi->status !== 'menunggu') {
            return redirect()
                ->route('user.verifikasi.show', $id)
                ->with(
                    'error',
                    'Pengajuan ini sudah diproses sebelumnya.'
                );
        }

        $verifikasi->update([
            'status' => 'terverifikasi',
            'catatan' => null,
            'diverifikasiAt' => now(),
        ]);

        return redirect()
            ->route('user.verifikasi.show', $id)
            ->with(
                'success',
                'Identitas masyarakat berhasil diverifikasi.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN / PETUGAS - TOLAK VERIFIKASI
    |--------------------------------------------------------------------------
    */

    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        $verifikasi = VerifikasiIdentitas::findOrFail($id);

        if ($verifikasi->status !== 'menunggu') {
            return redirect()
                ->route('user.verifikasi.show', $id)
                ->with(
                    'error',
                    'Pengajuan ini sudah diproses sebelumnya.'
                );
        }

        $verifikasi->update([
            'status' => 'ditolak',
            'catatan' => $request->catatan,
            'diverifikasiAt' => now(),
        ]);

        return redirect()
            ->route('user.verifikasi.show', $id)
            ->with(
                'success',
                'Pengajuan verifikasi identitas berhasil ditolak.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT - DETAIL VERIFIKASI IDENTITAS
    |--------------------------------------------------------------------------
    */

    public function showMasyarakat($id)
    {
        $masyarakatId = Auth::guard('masyarakat')->id();

        if (!$masyarakatId) {
            return redirect()->route('login.masyarakat');
        }

        // Masyarakat hanya dapat melihat pengajuannya sendiri.
        $verifikasi = VerifikasiIdentitas::where(
            'masyarakatId',
            $masyarakatId
        )->findOrFail($id);

        return view(
            'zonamasyarakat.identitas.detailverifikasi',
            compact('verifikasi')
        );
    }
}
