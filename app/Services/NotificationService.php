<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\Konsultasi;
use App\Models\User;

class NotificationService
{
    /**
     * =========================================================
     * NOTIFIKASI UNTUK MASYARAKAT
     * =========================================================
     */
    public static function untukMasyarakat(
        int $masyarakatId,
        string $judul,
        string $pesan,
        ?string $link = null,
        string $jenis = 'info'
    ): Notifikasi {
        return Notifikasi::create([
            'masyarakatId' => $masyarakatId,
            'userId' => null,
            'judul' => $judul,
            'pesan' => $pesan,
            'link' => $link,
            'jenis' => $jenis,
            'dibacaAt' => null,
        ]);
    }

    /**
     * =========================================================
     * NOTIFIKASI UNTUK USER / ADMIN / PETUGAS
     * =========================================================
     */
    public static function untukUser(
        int $userId,
        string $judul,
        string $pesan,
        ?string $link = null,
        string $jenis = 'info'
    ): Notifikasi {
        return Notifikasi::create([
            'masyarakatId' => null,
            'userId' => $userId,
            'judul' => $judul,
            'pesan' => $pesan,
            'link' => $link,
            'jenis' => $jenis,
            'dibacaAt' => null,
        ]);
    }

    /**
     * =========================================================
     * NOTIFIKASI KE SEMUA ADMIN
     * =========================================================
     */
    public static function keSemuaAdmin(
        string $judul,
        string $pesan,
        ?string $link = null,
        string $jenis = 'info'
    ): void {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            self::untukUser(
                $admin->id,
                $judul,
                $pesan,
                $link,
                $jenis
            );
        }
    }

    /**
     * =========================================================
     * NOTIFIKASI KE SEMUA PETUGAS
     * =========================================================
     */
    public static function keSemuaPetugas(
        string $judul,
        string $pesan,
        ?string $link = null,
        string $jenis = 'info'
    ): void {
        $petugas = User::where('role', 'petugas')->get();

        foreach ($petugas as $user) {
            self::untukUser(
                $user->id,
                $judul,
                $pesan,
                $link,
                $jenis
            );
        }
    }

    /**
     * =========================================================
     * NOTIFIKASI PETUGAS YANG MENANGANI KONSULTASI
     * =========================================================
     */
    public static function kePetugasKonsultasi(
        Konsultasi $konsultasi,
        string $judul,
        string $pesan,
        ?string $link = null,
        string $jenis = 'info'
    ): void {
        if (!$konsultasi->userId) {
            return;
        }

        self::untukUser(
            $konsultasi->userId,
            $judul,
            $pesan,
            $link,
            $jenis
        );
    }

    /**
     * =========================================================
     * NOTIFIKASI PERUBAHAN STATUS KONSULTASI
     * =========================================================
     */
    public static function statusKonsultasi(
        Konsultasi $konsultasi,
        string $status,
        ?string $link = null
    ): void {
        $judul = 'Status Konsultasi Diperbarui';

        $pesan = match ($status) {
            'menunggu' =>
                'Konsultasi Anda sedang menunggu untuk diproses.',

            'diproses' =>
                'Konsultasi Anda sedang diproses oleh petugas.',

            'selesai' =>
                'Konsultasi Anda telah selesai.',

            'dibatalkan' =>
                'Konsultasi Anda telah dibatalkan.',

            default =>
                'Status konsultasi Anda telah diperbarui.',
        };

        self::untukMasyarakat(
            $konsultasi->masyarakatId,
            $judul,
            $pesan,
            $link,
            'konsultasi'
        );
    }

    /**
     * =========================================================
     * TANDAI SATU NOTIFIKASI SUDAH DIBACA
     * =========================================================
     */
    public static function tandaiDibaca(Notifikasi $notifikasi): void
    {
        if (is_null($notifikasi->dibacaAt)) {
            $notifikasi->update([
                'dibacaAt' => now(),
            ]);
        }
    }

    /**
     * =========================================================
     * TANDAI SEMUA NOTIFIKASI MASYARAKAT
     * =========================================================
     */
    public static function tandaiSemuaMasyarakatDibaca(
        int $masyarakatId
    ): void {
        Notifikasi::where('masyarakatId', $masyarakatId)
            ->whereNull('dibacaAt')
            ->update([
                'dibacaAt' => now(),
            ]);
    }

    /**
     * =========================================================
     * TANDAI SEMUA NOTIFIKASI USER
     * =========================================================
     */
    public static function tandaiSemuaUserDibaca(
        int $userId
    ): void {
        Notifikasi::where('userId', $userId)
            ->whereNull('dibacaAt')
            ->update([
                'dibacaAt' => now(),
            ]);
    }

    /**
     * =========================================================
     * JUMLAH NOTIFIKASI BELUM DIBACA MASYARAKAT
     * =========================================================
     */
    public static function jumlahBelumDibacaMasyarakat(
        int $masyarakatId
    ): int {
        return Notifikasi::where('masyarakatId', $masyarakatId)
            ->whereNull('dibacaAt')
            ->count();
    }

    /**
     * =========================================================
     * JUMLAH NOTIFIKASI BELUM DIBACA USER
     * =========================================================
     */
    public static function jumlahBelumDibacaUser(
        int $userId
    ): int {
        return Notifikasi::where('userId', $userId)
            ->whereNull('dibacaAt')
            ->count();
    }
}