<?php

namespace App\Http\Controllers\Konsultasi;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\PesanKonsultasi;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ControllerKonsultasi extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI KATEGORI DAN STATUS
    |--------------------------------------------------------------------------
    */

    private function kategoriList(): array
    {
        return [
            'pernikahan' => 'Pernikahan',
            'perceraian' => 'Perceraian',
            'keluarga' => 'Keluarga',
            'rujuk' => 'Rujuk',
            'waris' => 'Waris',
            'keagamaan' => 'Keagamaan',
            'lainnya' => 'Lainnya',
        ];
    }

    private function statusList(): array
    {
        return [
            'menunggu' => 'Menunggu',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN - INDEX
    |--------------------------------------------------------------------------
    */

    public function adminIndex(Request $request)
    {
        return $this->index($request);
    }

    public function index(Request $request)
    {
        $query = Konsultasi::with([
            'masyarakat',
            'petugas',
            'pesanTerakhir',
        ]);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('kodeKonsultasi', 'like', "%{$search}%")
                    ->orWhere('judul', 'like', "%{$search}%")
                    ->orWhereHas('masyarakat', function ($mq) use ($search) {
                        $mq->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $konsultasi = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $statistik = [
            'total' => Konsultasi::count(),
            'menunggu' => Konsultasi::where('status', 'menunggu')->count(),
            'diproses' => Konsultasi::where('status', 'diproses')->count(),
            'selesai' => Konsultasi::where('status', 'selesai')->count(),
            'dibatalkan' => Konsultasi::where('status', 'dibatalkan')->count(),
        ];

        $totalKonsultasi = $statistik['total'];
        $totalMenunggu = $statistik['menunggu'];
        $totalDiproses = $statistik['diproses'];
        $totalSelesai = $statistik['selesai'];
        $totalDibatalkan = $statistik['dibatalkan'];

        $kategoriList = $this->kategoriList();
        $statusList = $this->statusList();

        return view('user.konsultasi.index', compact(
            'konsultasi',
            'statistik',
            'totalKonsultasi',
            'totalMenunggu',
            'totalDiproses',
            'totalSelesai',
            'totalDibatalkan',
            'kategoriList',
            'statusList'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN - DETAIL
    |--------------------------------------------------------------------------
    */

    public function adminShow($konsultasi)
    {
        return $this->show($konsultasi);
    }

    public function show($id)
    {
        $konsultasi = Konsultasi::with([
            'masyarakat',
            'petugas',
            'pesan.masyarakat',
            'pesan.petugas',
        ])->findOrFail($id);

        $petugasList = User::where('role', 'petugas')
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        $kategoriList = $this->kategoriList();
        $statusList = $this->statusList();

        return view('user.konsultasi.show', compact(
            'konsultasi',
            'petugasList',
            'kategoriList',
            'statusList'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN - PROSES KONSULTASI
    |--------------------------------------------------------------------------
    */

    public function proses($id)
    {
        $konsultasi = Konsultasi::findOrFail($id);

        abort_unless(
            !in_array($konsultasi->status, ['selesai', 'dibatalkan']),
            403,
            'Konsultasi yang sudah ditutup tidak dapat diproses kembali.'
        );

        $this->ubahStatus($konsultasi, 'diproses');

        return redirect()
            ->route('user.konsultasi.show', $konsultasi->id)
            ->with('success', 'Konsultasi berhasil diproses.');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN - SELESAIKAN KONSULTASI
    |--------------------------------------------------------------------------
    */

    public function selesai($id)
    {
        $konsultasi = Konsultasi::findOrFail($id);

        abort_unless(
            !in_array($konsultasi->status, ['selesai', 'dibatalkan']),
            403,
            'Konsultasi sudah ditutup sebelumnya.'
        );

        $this->ubahStatus($konsultasi, 'selesai');

        return redirect()
            ->route('user.konsultasi.show', $konsultasi->id)
            ->with('success', 'Konsultasi berhasil diselesaikan.');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN - BATALKAN KONSULTASI
    |--------------------------------------------------------------------------
    */

    public function batalkan($id)
    {
        $konsultasi = Konsultasi::findOrFail($id);

        abort_unless(
            !in_array($konsultasi->status, ['selesai', 'dibatalkan']),
            403,
            'Konsultasi sudah ditutup sebelumnya.'
        );

        $this->ubahStatus($konsultasi, 'dibatalkan');

        return redirect()
            ->route('user.konsultasi.show', $konsultasi->id)
            ->with('success', 'Konsultasi berhasil dibatalkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN - UPDATE STATUS DAN PENUGASAN PETUGAS
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, $id)
    {
        $konsultasi = Konsultasi::findOrFail($id);

        abort_unless(
            !in_array($konsultasi->status, ['selesai', 'dibatalkan']),
            403,
            'Konsultasi yang sudah ditutup tidak dapat diubah.'
        );

        $validated = $request->validate([
            'status' => [
                'required',
                'in:menunggu,diproses,selesai,dibatalkan',
            ],

            'userId' => [
                'nullable',
                'integer',
                'exists:user,id',
            ],
        ], [
            'status.required' => 'Status konsultasi wajib dipilih.',
            'status.in' => 'Status konsultasi tidak valid.',
            'userId.exists' => 'Petugas tidak ditemukan.',
        ]);

        $userId = !empty($validated['userId'])
            ? (int) $validated['userId']
            : null;

        // Pastikan akun yang dipilih adalah petugas aktif.
        if ($userId !== null) {
            $petugasValid = User::whereKey($userId)
                ->where('role', 'petugas')
                ->where('status', 'aktif')
                ->exists();

            if (!$petugasValid) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'userId' => 'Petugas harus aktif dan memiliki role petugas.',
                    ]);
            }
        }

        $petugasSebelumnya = $konsultasi->userId;

        DB::transaction(function () use (
            $konsultasi,
            $validated,
            $userId
        ) {
            $status = $validated['status'];

            $data = [
                'status' => $status,
                'userId' => $userId,
            ];

            if ($status === 'diproses') {
                $data['tanggalMulai'] =
                    $konsultasi->tanggalMulai ?? now();

                $data['tanggalSelesai'] = null;
            } elseif (in_array($status, ['selesai', 'dibatalkan'])) {
                $data['tanggalMulai'] =
                    $konsultasi->tanggalMulai ?? now();

                $data['tanggalSelesai'] = now();
            } else {
                $data['tanggalMulai'] = null;
                $data['tanggalSelesai'] = null;
            }

            $konsultasi->update($data);
        });

        // Notifikasi hanya dikirim jika petugas berubah.
        if (
            $userId !== null &&
            (int) $petugasSebelumnya !== $userId
        ) {
            Notifikasi::create([
                'masyarakatId' => null,
                'userId' => $userId,
                'judul' => 'Konsultasi Ditugaskan',
                'pesan' => 'Anda mendapatkan penugasan konsultasi: '
                    . $konsultasi->judul,
                'link' => route(
                    'petugas.konsultasi.show',
                    $konsultasi->id
                ),
                'jenis' => 'konsultasi',
                'dibacaAt' => null,
            ]);
        }

        return redirect()
            ->route('user.konsultasi.show', $konsultasi->id)
            ->with('success', 'Status dan penugasan petugas berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER - UBAH STATUS
    |--------------------------------------------------------------------------
    */

    private function ubahStatus(Konsultasi $konsultasi, string $status): void
    {
        $data = [
            'status' => $status,
        ];

        if ($status === 'diproses') {
            $data['tanggalMulai'] =
                $konsultasi->tanggalMulai ?? now();

            $data['tanggalSelesai'] = null;
        } elseif (in_array($status, ['selesai', 'dibatalkan'])) {
            $data['tanggalMulai'] =
                $konsultasi->tanggalMulai ?? now();

            $data['tanggalSelesai'] = now();
        } elseif ($status === 'menunggu') {
            $data['tanggalMulai'] = null;
            $data['tanggalSelesai'] = null;
        }

        $konsultasi->update($data);
    }

    /*
    |--------------------------------------------------------------------------
    | PETUGAS - INDEX
    |--------------------------------------------------------------------------
    */

    public function indexPetugas(Request $request)
    {
        $petugasId = auth('user')->id();

        abort_unless($petugasId, 401, 'Silakan login sebagai petugas.');

        $query = Konsultasi::with([
            'masyarakat',
            'pesanTerakhir',
        ])->where('userId', $petugasId);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('kodeKonsultasi', 'like', "%{$search}%")
                    ->orWhere('judul', 'like', "%{$search}%")
                    ->orWhereHas('masyarakat', function ($mq) use ($search) {
                        $mq->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $query->orderByRaw("
            CASE
                WHEN status = 'menunggu' THEN 1
                WHEN status = 'diproses' THEN 2
                WHEN status = 'selesai' THEN 3
                WHEN status = 'dibatalkan' THEN 4
                ELSE 5
            END
        ");

        $konsultasi = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $statistik = [
            'total' => Konsultasi::where('userId', $petugasId)->count(),
            'menunggu' => Konsultasi::where('userId', $petugasId)
                ->where('status', 'menunggu')->count(),
            'diproses' => Konsultasi::where('userId', $petugasId)
                ->where('status', 'diproses')->count(),
            'selesai' => Konsultasi::where('userId', $petugasId)
                ->where('status', 'selesai')->count(),
            'dibatalkan' => Konsultasi::where('userId', $petugasId)
                ->where('status', 'dibatalkan')->count(),
        ];

        $totalKonsultasi = $statistik['total'];
        $totalMenunggu = $statistik['menunggu'];
        $totalDiproses = $statistik['diproses'];
        $totalSelesai = $statistik['selesai'];
        $totalDibatalkan = $statistik['dibatalkan'];

        $kategoriList = $this->kategoriList();
        $statusList = $this->statusList();

        return view('user.konsultasi.index', compact(
            'konsultasi',
            'statistik',
            'totalKonsultasi',
            'totalMenunggu',
            'totalDiproses',
            'totalSelesai',
            'totalDibatalkan',
            'kategoriList',
            'statusList'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | PETUGAS - DETAIL
    |--------------------------------------------------------------------------
    */

    public function showPetugas($id)
    {
        $petugasId = auth('user')->id();

        abort_unless($petugasId, 401, 'Silakan login sebagai petugas.');

        $konsultasi = Konsultasi::with([
            'masyarakat',
            'petugas',
            'pesan.masyarakat',
            'pesan.petugas',
        ])
            ->where('userId', $petugasId)
            ->whereKey($id)
            ->firstOrFail();

        if ($konsultasi->status === 'menunggu') {
            $konsultasi->update([
                'status' => 'diproses',
                'tanggalMulai' => $konsultasi->tanggalMulai ?? now(),
            ]);

            $konsultasi->refresh();
        }

        PesanKonsultasi::where('konsultasiId', $konsultasi->id)
            ->where('pengirim', 'masyarakat')
            ->whereNull('dibacaAt')
            ->update([
                'dibacaAt' => now(),
            ]);

        $kategoriList = $this->kategoriList();
        $statusList = $this->statusList();

        // View petugas tidak menggunakan daftar pilihan petugas.
        $petugasList = collect();

        return view('user.konsultasi.show', compact(
            'konsultasi',
            'petugasList',
            'kategoriList',
            'statusList'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT - INDEX
    |--------------------------------------------------------------------------
    */

    public function indexMasyarakat(Request $request)
    {
        $masyarakatId = auth('masyarakat')->id();

        abort_unless($masyarakatId, 401, 'Silakan login sebagai masyarakat.');

        $query = Konsultasi::with([
            'petugas',
            'pesanTerakhir',
        ])->where('masyarakatId', $masyarakatId);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('kodeKonsultasi', 'like', "%{$search}%")
                    ->orWhere('judul', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $konsultasi = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $statistik = [
            'total' => Konsultasi::where('masyarakatId', $masyarakatId)->count(),
            'menunggu' => Konsultasi::where('masyarakatId', $masyarakatId)
                ->where('status', 'menunggu')->count(),
            'diproses' => Konsultasi::where('masyarakatId', $masyarakatId)
                ->where('status', 'diproses')->count(),
            'selesai' => Konsultasi::where('masyarakatId', $masyarakatId)
                ->where('status', 'selesai')->count(),
            'dibatalkan' => Konsultasi::where('masyarakatId', $masyarakatId)
                ->where('status', 'dibatalkan')->count(),
        ];

        $kategoriList = $this->kategoriList();
        $statusList = $this->statusList();

        return view(
            'zonamasyarakat.konsultasi.riwayatkonsultasi',
            compact(
                'konsultasi',
                'statistik',
                'kategoriList',
                'statusList'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT - FORM KONSULTASI
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        abort_unless(
            auth('masyarakat')->check(),
            401,
            'Silakan login sebagai masyarakat.'
        );

        $kategoriList = $this->kategoriList();

        return view(
            'zonamasyarakat.konsultasi.buatkonsultasi',
            compact('kategoriList')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT - STORE KONSULTASI
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $masyarakatId = auth('masyarakat')->id();

        abort_unless($masyarakatId, 401, 'Silakan login sebagai masyarakat.');

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => [
                'required',
                'in:pernikahan,perceraian,keluarga,rujuk,waris,keagamaan,lainnya',
            ],
            'pesan' => ['required', 'string', 'max:10000'],
        ], [
            'judul.required' => 'Judul konsultasi wajib diisi.',
            'judul.max' => 'Judul konsultasi maksimal 255 karakter.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori konsultasi tidak valid.',
            'pesan.required' => 'Pesan konsultasi wajib diisi.',
            'pesan.max' => 'Pesan maksimal 10.000 karakter.',
        ]);

        $kodeKonsultasi = null;

        DB::transaction(function () use (
            $validated,
            $masyarakatId,
            &$kodeKonsultasi
        ) {
            do {
                $kodeKonsultasi = 'KUA-'
                    . now()->format('Ymd')
                    . '-'
                    . strtoupper(Str::random(6));
            } while (
                Konsultasi::where('kodeKonsultasi', $kodeKonsultasi)->exists()
            );

            $dataKonsultasi = Konsultasi::create([
                'masyarakatId' => $masyarakatId,
                'userId' => null,
                'kodeKonsultasi' => $kodeKonsultasi,
                'judul' => trim($validated['judul']),
                'kategori' => $validated['kategori'],
                'status' => 'menunggu',
                'tanggalMulai' => null,
                'tanggalSelesai' => null,
            ]);

            PesanKonsultasi::create([
                'konsultasiId' => $dataKonsultasi->id,
                'masyarakatId' => $masyarakatId,
                'userId' => null,
                'pengirim' => 'masyarakat',
                'pesan' => trim($validated['pesan']),
                'fileAudio' => null,
                'dibacaAt' => null,
            ]);

            $adminList = User::where('role', 'admin')->get();

            foreach ($adminList as $admin) {
                Notifikasi::create([
                    'masyarakatId' => null,
                    'userId' => $admin->id,
                    'judul' => 'Konsultasi Baru',
                    'pesan' => 'Masyarakat mengajukan konsultasi: '
                        . trim($validated['judul']),
                    'link' => route(
                        'user.konsultasi.show',
                        $dataKonsultasi->id
                    ),
                    'jenis' => 'konsultasi',
                    'dibacaAt' => null,
                ]);
            }
        });

        $konsultasiBaru = Konsultasi::where(
            'kodeKonsultasi',
            $kodeKonsultasi
        )
            ->where('masyarakatId', $masyarakatId)
            ->firstOrFail();

        return redirect()
            ->route('konsultasi.masyarakat.show', $konsultasiBaru->id)
            ->with(
                'success',
                'Konsultasi berhasil dibuat. Silakan menunggu penanganan admin.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT - DETAIL / RUANG CHAT
    |--------------------------------------------------------------------------
    */

    public function showMasyarakat($id)
    {
        $masyarakatId = auth('masyarakat')->id();

        abort_unless($masyarakatId, 401, 'Silakan login sebagai masyarakat.');

        $konsultasi = Konsultasi::with([
            'masyarakat',
            'petugas',
            'pesan.masyarakat',
            'pesan.petugas',
        ])
            ->where('masyarakatId', $masyarakatId)
            ->whereKey($id)
            ->firstOrFail();

        PesanKonsultasi::where('konsultasiId', $konsultasi->id)
            ->where('pengirim', 'petugas')
            ->whereNull('dibacaAt')
            ->update([
                'dibacaAt' => now(),
            ]);

        $kategoriList = $this->kategoriList();
        $statusList = $this->statusList();

        return view(
            'zonamasyarakat.konsultasi.detailkonsultasi',
            compact(
                'konsultasi',
                'kategoriList',
                'statusList'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT - BATALKAN KONSULTASI
    |--------------------------------------------------------------------------
    */

    public function batalkanMasyarakat($id)
    {
        $masyarakatId = auth('masyarakat')->id();

        abort_unless($masyarakatId, 401, 'Silakan login sebagai masyarakat.');

        $konsultasi = Konsultasi::where('masyarakatId', $masyarakatId)
            ->whereKey($id)
            ->firstOrFail();

        abort_unless(
            $konsultasi->status === 'menunggu',
            403,
            'Konsultasi tidak dapat dibatalkan karena sudah diproses atau ditutup.'
        );

        $konsultasi->update([
            'status' => 'dibatalkan',
            'tanggalSelesai' => now(),
        ]);

        return redirect()
            ->route('konsultasi.masyarakat.index')
            ->with('success', 'Konsultasi berhasil dibatalkan.');
    }
}
