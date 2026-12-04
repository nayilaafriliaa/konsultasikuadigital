<?php

namespace App\Http\Controllers\Notifikasi;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControllerNotifikasi extends Controller
{
    /**
     * Mengambil akun yang sedang login.
     */
    private function getPemilikNotifikasi(): array
    {
        if (Auth::guard('masyarakat')->check()) {
            return [
                Auth::guard('masyarakat')->user(),
                'masyarakat'
            ];
        }

        if (Auth::guard('user')->check()) {
            $user = Auth::guard('user')->user();

            if (!in_array($user->role, ['admin', 'petugas'])) {
                abort(403, 'Akses tidak diizinkan.');
            }

            return [
                $user,
                $user->role
            ];
        }

        abort(403, 'Silakan login terlebih dahulu.');
    }

    /**
     * Menentukan route halaman notifikasi.
     */
    private function getRouteIndex(): string
    {
        [, $tipe] = $this->getPemilikNotifikasi();

        return match ($tipe) {
            'masyarakat' => 'masyarakat.notifikasi.index',
            'petugas' => 'petugas.notifikasi.index',
            default => 'user.notifikasi.index',
        };
    }

    /**
     * Query notifikasi berdasarkan akun yang login.
     */
    private function queryNotifikasi()
    {
        [$pemilik, $tipe] = $this->getPemilikNotifikasi();

        return Notifikasi::query()
            ->when(
                $tipe === 'masyarakat',
                function ($query) use ($pemilik) {
                    $query->where('masyarakatId', $pemilik->id);
                },
                function ($query) use ($pemilik) {
                    $query->where('userId', $pemilik->id);
                }
            );
    }

    /**
     * Menentukan halaman berdasarkan jenis akun.
     */
    public function index()
    {
        [, $tipe] = $this->getPemilikNotifikasi();

        $query = $this->queryNotifikasi();

        $jumlahBelumDibaca = (clone $query)
            ->whereNull('dibacaAt')
            ->count();

        $notifikasis = (clone $query)
            ->latest('id')
            ->paginate(10);

        if ($tipe === 'masyarakat') {
            return view(
                'zonamasyarakat.notifikasi.index',
                compact('notifikasis', 'jumlahBelumDibaca')
            );
        }

        if ($tipe === 'petugas') {
            return view(
                'user.notifikasi.index',
                compact('notifikasis', 'jumlahBelumDibaca')
            );
        }

        return view(
            'user.notifikasi.index',
            compact('notifikasis', 'jumlahBelumDibaca')
        );
    }

    /**
     * Polling notifikasi Admin dan Petugas.
     */
    public function pollUser(Request $request)
    {
        return $this->dataPolling($request);
    }

    /**
     * Polling notifikasi Masyarakat.
     */
    public function pollMasyarakat(Request $request)
    {
        return $this->dataPolling($request);
    }

    /**
     * Mengambil notifikasi terbaru melalui AJAX.
     */
    private function dataPolling(Request $request)
    {
        $terakhirId = max(
            0,
            (int) $request->query('terakhirId', 0)
        );

        $query = $this->queryNotifikasi();

        $jumlahBelumDibaca = (clone $query)
            ->whereNull('dibacaAt')
            ->count();

        $notifikasiBaru = (clone $query)
            ->where('id', '>', $terakhirId)
            ->orderBy('id', 'asc')
            ->limit(20)
            ->get();

        $daftarNotifikasi = (clone $query)
            ->latest('id')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'jumlahBelumDibaca' => $jumlahBelumDibaca,
            'notifikasi' => $daftarNotifikasi,
            'notifikasiBaru' => $notifikasiBaru,
            'terakhirId' => max(
                $terakhirId,
                (int) ($notifikasiBaru->max('id') ?? 0)
            ),
        ]);
    }

    /**
     * Membuka notifikasi, menandai sudah dibaca,
     * lalu mengarahkan ke halaman tujuan.
     */
    public function show($notifikasi)
    {
        $data = $this->queryNotifikasi()
            ->where('id', $notifikasi)
            ->firstOrFail();

        // Tandai sudah dibaca.
        if (is_null($data->dibacaAt)) {
            $data->update([
                'dibacaAt' => now()
            ]);
        }

        // Jika tidak ada link tujuan.
        if (empty($data->link)) {
            return redirect()
                ->route($this->getRouteIndex())
                ->with('info', 'Notifikasi sudah dibaca.');
        }

        $link = trim($data->link);

        // Tolak URL eksternal dan protokol selain HTTP(S).
        $url = parse_url($link);

        if (
            isset($url['scheme']) &&
            !in_array(strtolower($url['scheme']), ['http', 'https'], true)
        ) {
            return redirect()
                ->route($this->getRouteIndex())
                ->with('info', 'Tujuan notifikasi tidak valid.');
        }

        if (isset($url['host'])) {
            if (
                strtolower($url['host']) !==
                strtolower(request()->getHost())
            ) {
                return redirect()
                    ->route($this->getRouteIndex())
                    ->with('info', 'Tujuan notifikasi tidak valid.');
            }

            $path = $url['path'] ?? '/';
            $query = isset($url['query']) ? '?' . $url['query'] : '';

            $link = $path . $query;
        }

        if (!str_starts_with($link, '/') || str_starts_with($link, '//')) {
            return redirect()
                ->route($this->getRouteIndex())
                ->with('info', 'Tujuan notifikasi tidak valid.');
        }

        return redirect($link);
    }

    /**
     * Menandai satu notifikasi sudah dibaca.
     */
    public function dibaca($notifikasi)
    {
        $data = $this->queryNotifikasi()
            ->where('id', $notifikasi)
            ->firstOrFail();

        if (is_null($data->dibacaAt)) {
            $data->update([
                'dibacaAt' => now()
            ]);
        }

        return redirect()
            ->route($this->getRouteIndex())
            ->with('success', 'Notifikasi berhasil dibaca.');
    }

    /**
     * Menandai seluruh notifikasi sudah dibaca.
     */
    public function bacaSemua()
    {
        $jumlah = $this->queryNotifikasi()
            ->whereNull('dibacaAt')
            ->update([
                'dibacaAt' => now()
            ]);

        return redirect()
            ->route($this->getRouteIndex())
            ->with(
                'success',
                $jumlah > 0
                    ? "{$jumlah} notifikasi berhasil ditandai sudah dibaca."
                    : 'Tidak ada notifikasi yang perlu dibaca.'
            );
    }
}
