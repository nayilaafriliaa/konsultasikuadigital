<?php

namespace App\Http\Controllers\Konsultasi;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\PesanKonsultasi;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ControllerPesanKonsultasi extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | IDENTITAS PENGIRIM
    |--------------------------------------------------------------------------
    */

    private function identitasPengirim(): array
    {
        $masyarakat = auth('masyarakat')->user();
        $user = auth('user')->user();

        if ($masyarakat) {
            return [
                'pengirim' => 'masyarakat',
                'masyarakatId' => $masyarakat->id,
                'userId' => null,
            ];
        }

        if ($user && in_array($user->role, ['admin', 'petugas'])) {
            return [
                'pengirim' => 'petugas',
                'masyarakatId' => null,
                'userId' => $user->id,
            ];
        }

        abort(401, 'Silakan login terlebih dahulu.');
    }

    /*
    |--------------------------------------------------------------------------
    | MEMERIKSA AKSES KONSULTASI
    |--------------------------------------------------------------------------
    */

    private function periksaAksesKonsultasi($konsultasi): void
    {
        $masyarakat = auth('masyarakat')->user();
        $user = auth('user')->user();

        // Akses masyarakat hanya untuk konsultasi miliknya sendiri.
        if ($masyarakat) {
            abort_unless(
                (int) $konsultasi->masyarakatId === (int) $masyarakat->id,
                403,
                'Anda tidak memiliki akses ke konsultasi ini.'
            );

            return;
        }

        // Akses petugas hanya untuk konsultasi yang ditugaskan kepadanya.
        if ($user) {
            abort_unless(
                $user->role === 'petugas',
                403,
                'Hanya petugas yang dapat membalas konsultasi.'
            );

            abort_unless(
                (int) $konsultasi->userId === (int) $user->id,
                403,
                'Konsultasi ini tidak ditugaskan kepada Anda.'
            );

            return;
        }

        abort(401, 'Silakan login terlebih dahulu.');
    }

    /*
    |--------------------------------------------------------------------------
    | MEMERIKSA STATUS KONSULTASI
    |--------------------------------------------------------------------------
    */

    private function periksaStatusKonsultasi($konsultasi): void
    {
        abort_unless(
            in_array($konsultasi->status, ['menunggu', 'diproses']),
            403,
            'Percakapan telah ditutup. Pesan tidak dapat dikirim atau diubah.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MEMERIKSA KEPEMILIKAN PESAN
    |--------------------------------------------------------------------------
    */

    private function periksaKepemilikanPesan($pesan): void
    {
        $masyarakat = auth('masyarakat')->user();
        $user = auth('user')->user();

        if ($masyarakat) {
            abort_unless(
                $pesan->pengirim === 'masyarakat'
                && (int) $pesan->masyarakatId === (int) $masyarakat->id,
                403,
                'Anda tidak dapat mengubah pesan milik orang lain.'
            );

            return;
        }

        if ($user) {
            abort_unless(
                $user->role === 'petugas'
                && $pesan->pengirim === 'petugas'
                && (int) $pesan->userId === (int) $user->id,
                403,
                'Anda hanya dapat mengubah pesan yang Anda kirim sendiri.'
            );

            return;
        }

        abort(401, 'Silakan login terlebih dahulu.');
    }

    /*
    |--------------------------------------------------------------------------
    | MEMBUAT NOTIFIKASI PESAN BARU
    |--------------------------------------------------------------------------
    */

    private function buatNotifikasiPesanBaru(
        $konsultasi,
        array $identitas,
        string $isiPesan
    ): void {
        $isiNotifikasi = $isiPesan !== ''
            ? mb_substr($isiPesan, 0, 250)
            : 'Mengirim voice note.';

        // Masyarakat mengirim pesan.
        // Notifikasi diberikan kepada admin dan petugas.

        if ($identitas['pengirim'] === 'masyarakat') {
            $penerima = User::query()
                ->whereIn('role', ['admin', 'petugas'])
                ->get(['id', 'role']);

            foreach ($penerima as $user) {
                $link = $user->role === 'petugas'
                    ? route('petugas.konsultasi.show', $konsultasi->id)
                    : route('user.konsultasi.show', $konsultasi->id);

                Notifikasi::create([
                    'masyarakatId' => null,
                    'userId' => $user->id,
                    'judul' => 'Pesan Konsultasi Baru',
                    'pesan' => $isiNotifikasi,
                    'link' => $link,
                    'jenis' => 'konsultasi',
                    'dibacaAt' => null,
                ]);
            }

            return;
        }

        // Petugas mengirim pesan.
        // Notifikasi diberikan kepada masyarakat.

        Notifikasi::create([
            'masyarakatId' => $konsultasi->masyarakatId,
            'userId' => null,
            'judul' => 'Balasan Konsultasi Baru',
            'pesan' => $isiNotifikasi,
            'link' => route(
                'konsultasi.masyarakat.show',
                $konsultasi->id
            ),
            'jenis' => 'konsultasi',
            'dibacaAt' => null,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | MENGIRIM PESAN TEKS / VOICE NOTE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, $id)
    {
        $konsultasi = Konsultasi::findOrFail($id);

        $this->periksaAksesKonsultasi($konsultasi);
        $this->periksaStatusKonsultasi($konsultasi);

        $identitas = $this->identitasPengirim();

        $request->validate([
            'pesan' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'fileAudio' => [
                'nullable',
                'file',
                'mimes:webm,ogg,mp3,wav,m4a,aac,mp4',
                'max:10240',
            ],
        ], [
            'pesan.max' => 'Pesan maksimal 10.000 karakter.',
            'fileAudio.file' => 'File voice note tidak valid.',
            'fileAudio.mimes' => 'Format voice note tidak didukung.',
            'fileAudio.max' => 'Ukuran voice note maksimal 10 MB.',
        ]);

        $isiPesan = trim((string) $request->input('pesan'));
        $fileAudio = $request->file('fileAudio');

        if ($isiPesan === '' && !$fileAudio) {
            throw ValidationException::withMessages([
                'pesan' => 'Tuliskan pesan atau rekam voice note terlebih dahulu.',
            ]);
        }

        $pathAudio = null;

        try {
            // Simpan file audio.
            if ($fileAudio) {
                $pathAudio = $fileAudio->store(
                    'konsultasi/audio',
                    'public'
                );

                if (!$pathAudio) {
                    throw new \RuntimeException(
                        'File voice note gagal disimpan.'
                    );
                }
            }

            // Simpan pesan dan notifikasi dalam satu transaksi.
            DB::transaction(function () use (
                $konsultasi,
                $identitas,
                $isiPesan,
                $pathAudio
            ) {
                PesanKonsultasi::create([
                    'konsultasiId' => $konsultasi->id,
                    'userId' => $identitas['userId'],
                    'masyarakatId' => $identitas['masyarakatId'],
                    'pengirim' => $identitas['pengirim'],
                    'pesan' => $isiPesan !== '' ? $isiPesan : null,
                    'fileAudio' => $pathAudio,
                    'dibacaAt' => null,
                ]);

                $this->buatNotifikasiPesanBaru(
                    $konsultasi,
                    $identitas,
                    $isiPesan
                );

                // Status berubah ketika petugas mulai membalas.
                if (
                    $identitas['pengirim'] === 'petugas'
                    && $konsultasi->status === 'menunggu'
                ) {
                    $konsultasi->update([
                        'status' => 'diproses',
                        'tanggalMulai' => now(),
                    ]);
                }
            });

        } catch (\Throwable $e) {
            // Hapus audio jika transaksi gagal.
            if (
                $pathAudio
                && Storage::disk('public')->exists($pathAudio)
            ) {
                Storage::disk('public')->delete($pathAudio);
            }

            throw $e;
        }

        return $this->redirectKeRuangChat($konsultasi->id)
            ->with('success', 'Pesan berhasil dikirim.');
    }

    /*
    |--------------------------------------------------------------------------
    | MENGEDIT PESAN SENDIRI
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id, $pesanId)
    {
        $konsultasi = Konsultasi::findOrFail($id);

        $this->periksaAksesKonsultasi($konsultasi);
        $this->periksaStatusKonsultasi($konsultasi);

        $pesan = PesanKonsultasi::query()
            ->where('konsultasiId', $konsultasi->id)
            ->whereKey($pesanId)
            ->firstOrFail();

        $this->periksaKepemilikanPesan($pesan);

        $request->validate([
            'pesan' => [
                'required',
                'string',
                'max:10000',
            ],
        ], [
            'pesan.required' => 'Isi pesan tidak boleh kosong.',
            'pesan.max' => 'Pesan maksimal 10.000 karakter.',
        ]);

        // Hanya pesan teks yang dapat diedit.
        abort_if(
            !filled($pesan->pesan),
            422,
            'Pesan ini tidak memiliki teks untuk diedit.'
        );

        $pesan->update([
            'pesan' => trim($request->input('pesan')),
        ]);

        return $this->redirectKeRuangChat($konsultasi->id)
            ->with('success', 'Pesan berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | MENGHAPUS PESAN / VOICE NOTE
    |--------------------------------------------------------------------------
    */

    public function destroy($id, $pesanId)
    {
        $konsultasi = Konsultasi::findOrFail($id);

        $this->periksaAksesKonsultasi($konsultasi);
        $this->periksaStatusKonsultasi($konsultasi);

        $pesan = PesanKonsultasi::query()
            ->where('konsultasiId', $konsultasi->id)
            ->whereKey($pesanId)
            ->firstOrFail();

        $this->periksaKepemilikanPesan($pesan);

        $audioLama = $pesan->fileAudio;

        // Hapus pesan dari database.
        DB::transaction(function () use ($pesan) {
            $pesan->delete();
        });

        // Hapus file audio setelah penghapusan database berhasil.
        if (
            $audioLama
            && Storage::disk('public')->exists($audioLama)
        ) {
            Storage::disk('public')->delete($audioLama);
        }

        return $this->redirectKeRuangChat($konsultasi->id)
            ->with('success', 'Pesan berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | REDIRECT SESUAI PENGGUNA
    |--------------------------------------------------------------------------
    */

    private function redirectKeRuangChat($id)
    {
        if (request()->routeIs('konsultasi.masyarakat.*')) {
            return redirect()->route(
                'konsultasi.masyarakat.show',
                $id
            );
        }

        if (request()->routeIs('petugas.konsultasi.*')) {
            return redirect()->route(
                'petugas.konsultasi.show',
                $id
            );
        }

        return redirect()->route(
            'user.konsultasi.show',
            $id
        );
    }
}
