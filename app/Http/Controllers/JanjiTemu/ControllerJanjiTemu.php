<?php

namespace App\Http\Controllers\JanjiTemu;

use App\Http\Controllers\Controller;
use App\Models\JanjiTemu;
use Illuminate\Http\Request;

class ControllerJanjiTemu extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan seluruh data janji temu untuk Admin.
     */
    public function adminIndex(Request $request)
    {
        $query = JanjiTemu::with([
            'masyarakat',
            'petugas',
            'jadwalPetugas',
        ]);

        // Pencarian
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kodeJanji', 'like', "%{$cari}%")
                    ->orWhere('keperluan', 'like', "%{$cari}%")
                    ->orWhereHas('masyarakat', function ($masyarakat) use ($cari) {
                        $masyarakat->where('nama', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('petugas', function ($petugas) use ($cari) {
                        $petugas->where('nama', 'like', "%{$cari}%");
                    });
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $janjiTemus = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('user.janjitemu.index', compact('janjiTemus'));
    }

    /**
     * Detail janji temu untuk Admin.
     */
    public function adminShow($id)
    {
        $janjiTemu = JanjiTemu::with([
            'masyarakat',
            'petugas',
            'jadwalPetugas',
        ])->findOrFail($id);

        return view('user.janjitemu.show', compact('janjiTemu'));
    }

    /**
     * Menyetujui janji temu oleh Admin.
     */
    public function setujui($id)
    {
        $janjiTemu = JanjiTemu::findOrFail($id);

        if ($janjiTemu->status !== 'menunggu') {
            return back()->with(
                'error',
                'Hanya janji temu yang menunggu yang dapat disetujui.'
            );
        }

        $janjiTemu->update([
            'status' => 'disetujui',
        ]);

        return back()->with('success', 'Janji temu berhasil disetujui.');
    }

    /**
     * Menolak janji temu oleh Admin.
     */
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan' => ['required', 'string', 'max:2000'],
        ], [
            'catatan.required' => 'Catatan penolakan wajib diisi.',
        ]);

        $janjiTemu = JanjiTemu::findOrFail($id);

        if ($janjiTemu->status !== 'menunggu') {
            return back()->with(
                'error',
                'Hanya janji temu yang menunggu yang dapat ditolak.'
            );
        }

        $janjiTemu->update([
            'status' => 'ditolak',
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Pengajuan janji temu berhasil ditolak.');
    }

    /**
     * Menandai janji temu selesai oleh Admin.
     */
    public function selesai($id)
    {
        $janjiTemu = JanjiTemu::findOrFail($id);

        if ($janjiTemu->status !== 'disetujui') {
            return back()->with(
                'error',
                'Hanya janji temu yang disetujui yang dapat diselesaikan.'
            );
        }

        $janjiTemu->update([
            'status' => 'selesai',
        ]);

        return back()->with('success', 'Janji temu berhasil ditandai selesai.');
    }

    /**
     * Membatalkan janji temu oleh Admin atau Masyarakat.
     */
    public function batalkan($id)
    {
        // Jika masyarakat yang membatalkan,
        // pastikan hanya janji miliknya yang dapat dibatalkan.
        if (auth('masyarakat')->check()) {
            $janjiTemu = JanjiTemu::where(
                'masyarakatId',
                auth('masyarakat')->id()
            )->findOrFail($id);
        } else {
            // Admin
            $janjiTemu = JanjiTemu::findOrFail($id);
        }

        if (!in_array($janjiTemu->status, ['menunggu', 'disetujui'])) {
            return back()->with(
                'error',
                'Janji temu ini tidak dapat dibatalkan.'
            );
        }

        $janjiTemu->update([
            'status' => 'dibatalkan',
        ]);

        return back()->with('success', 'Janji temu berhasil dibatalkan.');
    }


    /*
    |--------------------------------------------------------------------------
    | PETUGAS
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan janji temu yang ditugaskan kepada Petugas login.
     */
    public function indexPetugas(Request $request)
    {
        $petugasId = auth('user')->id();

        $query = JanjiTemu::with([
            'masyarakat',
            'petugas',
            'jadwalPetugas',
        ])->where('userId', $petugasId);

        // Pencarian
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kodeJanji', 'like', "%{$cari}%")
                    ->orWhere('keperluan', 'like', "%{$cari}%")
                    ->orWhereHas('masyarakat', function ($masyarakat) use ($cari) {
                        $masyarakat->where('nama', 'like', "%{$cari}%");
                    });
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Urutan status prioritas
        $janjiTemus = $query
            ->orderByRaw("
                CASE status
                    WHEN 'menunggu' THEN 1
                    WHEN 'disetujui' THEN 2
                    WHEN 'ditolak' THEN 3
                    WHEN 'selesai' THEN 4
                    WHEN 'dibatalkan' THEN 5
                    ELSE 6
                END
            ")
            ->orderBy('tanggal')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('user.janjitemu.index', compact('janjiTemus'));
    }

    /**
     * Menampilkan detail janji temu milik Petugas.
     */
    public function showPetugas($id)
    {
        $petugasId = auth('user')->id();

        $janjiTemu = JanjiTemu::with([
            'masyarakat',
            'petugas',
            'jadwalPetugas',
        ])
            ->where('userId', $petugasId)
            ->findOrFail($id);

        return view('user.janjitemu.show', compact('janjiTemu'));
    }

    /**
     * Menyetujui janji temu oleh Petugas yang bertugas.
     */
    public function setujuiPetugas($id)
    {
        $janjiTemu = $this->janjiTemuPetugas($id);

        if (!$janjiTemu) {
            return back()->with(
                'error',
                'Janji temu tidak ditemukan atau bukan tugas Anda.'
            );
        }

        if ($janjiTemu->status !== 'menunggu') {
            return back()->with(
                'error',
                'Hanya janji temu berstatus menunggu yang dapat disetujui.'
            );
        }

        $janjiTemu->update([
            'status' => 'disetujui',
        ]);

        return back()->with('success', 'Janji temu berhasil disetujui.');
    }

    /**
     * Menolak janji temu oleh Petugas yang bertugas.
     */
    public function tolakPetugas(Request $request, $id)
    {
        $request->validate([
            'catatan' => ['required', 'string', 'max:2000'],
        ], [
            'catatan.required' => 'Catatan penolakan wajib diisi.',
        ]);

        $janjiTemu = $this->janjiTemuPetugas($id);

        if (!$janjiTemu) {
            return back()->with(
                'error',
                'Janji temu tidak ditemukan atau bukan tugas Anda.'
            );
        }

        if ($janjiTemu->status !== 'menunggu') {
            return back()->with(
                'error',
                'Hanya janji temu berstatus menunggu yang dapat ditolak.'
            );
        }

        $janjiTemu->update([
            'status' => 'ditolak',
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Pengajuan janji temu berhasil ditolak.');
    }

    /**
     * Menandai janji temu selesai oleh Petugas.
     */
    public function selesaiPetugas($id)
    {
        $janjiTemu = $this->janjiTemuPetugas($id);

        if (!$janjiTemu) {
            return back()->with(
                'error',
                'Janji temu tidak ditemukan atau bukan tugas Anda.'
            );
        }

        if ($janjiTemu->status !== 'disetujui') {
            return back()->with(
                'error',
                'Hanya janji temu yang disetujui yang dapat diselesaikan.'
            );
        }

        $janjiTemu->update([
            'status' => 'selesai',
        ]);

        return back()->with('success', 'Janji temu berhasil ditandai selesai.');
    }

    /**
     * Membatalkan janji temu oleh Petugas.
     */
    public function batalkanPetugas($id)
    {
        $janjiTemu = $this->janjiTemuPetugas($id);

        if (!$janjiTemu) {
            return back()->with(
                'error',
                'Janji temu tidak ditemukan atau bukan tugas Anda.'
            );
        }

        if (!in_array($janjiTemu->status, ['menunggu', 'disetujui'])) {
            return back()->with(
                'error',
                'Janji temu ini tidak dapat dibatalkan.'
            );
        }

        $janjiTemu->update([
            'status' => 'dibatalkan',
        ]);

        return back()->with('success', 'Janji temu berhasil dibatalkan.');
    }

    /**
     * Helper untuk mengambil janji temu yang menjadi tugas Petugas login.
     */
    private function janjiTemuPetugas($id)
    {
        return JanjiTemu::where('userId', auth('user')->id())
            ->find($id);
    }


    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan riwayat janji temu milik masyarakat yang login.
     */
    public function indexMasyarakat()
    {
        $masyarakatId = auth('masyarakat')->id();

        $query = JanjiTemu::with([
            'masyarakat',
            'petugas',
            'jadwalPetugas',
        ])->where('masyarakatId', $masyarakatId);

        // Statistik
        $totalJanji = (clone $query)->count();

        $jumlahMenunggu = (clone $query)
            ->where('status', 'menunggu')
            ->count();

        $jumlahDisetujui = (clone $query)
            ->where('status', 'disetujui')
            ->count();

        $jumlahSelesai = (clone $query)
            ->where('status', 'selesai')
            ->count();

        // Riwayat
        $janjiTemu = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view(
            'zonamasyarakat.janjiTemu.riwayatjanjitemu',
            compact(
                'janjiTemu',
                'totalJanji',
                'jumlahMenunggu',
                'jumlahDisetujui',
                'jumlahSelesai'
            )
        );
    }

    /**
     * Menampilkan form pengajuan janji temu.
     */
    public function create()
    {
        return view('zonamasyarakat.janjiTemu.buat');
    }

    /**
     * Menyimpan pengajuan janji temu.
     */
    public function store(Request $request)
    {
        // Validasi input
        $data = $request->validate([
            'tanggal' => 'required|date|after_or_equal:today',
            'jamMulai' => 'required|date_format:H:i',
            'jamSelesai' => 'required|date_format:H:i',
            'keperluan' => 'required|string|min:10|max:2000',
        ], [
            'tanggal.required' => 'Tanggal janji temu wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.after_or_equal' => 'Tanggal janji temu tidak boleh sebelum hari ini.',
            'jamMulai.required' => 'Jam mulai wajib diisi.',
            'jamMulai.date_format' => 'Format jam mulai tidak valid.',
            'jamSelesai.required' => 'Jam selesai wajib diisi.',
            'jamSelesai.date_format' => 'Format jam selesai tidak valid.',
            'keperluan.required' => 'Keperluan janji temu wajib diisi.',
            'keperluan.min' => 'Keperluan minimal 10 karakter.',
            'keperluan.max' => 'Keperluan maksimal 2000 karakter.',
        ]);

        // Pastikan jam selesai lebih besar dari jam mulai
        if ($data['jamSelesai'] <= $data['jamMulai']) {
            return back()
                ->withInput()
                ->withErrors([
                    'jamSelesai' => 'Jam selesai harus lebih besar dari jam mulai.',
                ]);
        }

        // Buat kode janji unik
        do {
            $kodeJanji = 'JT-' . strtoupper(\Illuminate\Support\Str::random(8));
        } while (JanjiTemu::where('kodeJanji', $kodeJanji)->exists());

        // Simpan data pengajuan
        $janjiTemu = new JanjiTemu();

        $janjiTemu->masyarakatId = auth('masyarakat')->id();
        $janjiTemu->userId = null;
        $janjiTemu->jadwalPetugasId = null;
        $janjiTemu->kodeJanji = $kodeJanji;
        $janjiTemu->tanggal = $data['tanggal'];
        $janjiTemu->jamMulai = $data['jamMulai'];
        $janjiTemu->jamSelesai = $data['jamSelesai'];
        $janjiTemu->keperluan = $data['keperluan'];
        $janjiTemu->status = 'menunggu';
        $janjiTemu->catatan = null;

        $janjiTemu->save();

        return redirect()
            ->route('janjiTemu.masyarakat.index')
            ->with(
                'success',
                'Pengajuan janji temu berhasil dikirim. Kode janji temu Anda: ' . $kodeJanji
            );
    }

    /**
     * Menampilkan detail janji temu milik masyarakat.
     */
    public function showMasyarakat($id)
    {
        $masyarakatId = auth('masyarakat')->id();

        $janjiTemu = JanjiTemu::with([
            'masyarakat',
            'petugas',
            'jadwalPetugas',
        ])
            ->where('masyarakatId', $masyarakatId)
            ->findOrFail($id);

        return view(
            'zonamasyarakat.janjiTemu.detailjanjitemu',
            compact('janjiTemu')
        );
    }
}