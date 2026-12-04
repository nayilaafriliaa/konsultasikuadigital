<?php

namespace App\Services;

use App\Models\FAQ;
use App\Models\KnowledgeBase;
use App\Models\Informasi;

class ChatbotService
{
    /**
     * Memproses pertanyaan masyarakat.
     */
    public function jawab(string $pesan): string
    {
        $pesanBersih = $this->bersihkanTeks($pesan);

        // 1. Mengenali sapaan
        if ($this->adalahSapaan($pesanBersih)) {
            return 'Assalamualaikum! 👋 Selamat datang di KUA Konsultasi. Saya asisten informasi KUA. Ada informasi layanan apa yang ingin Anda ketahui?';
        }

        // 2. Mengambil kata penting
        $kataKunci = $this->ambilKataKunci($pesanBersih);

        if (empty($kataKunci)) {
            return $this->jawabanTidakDitemukan();
        }

        // 3. Memperluas kata kunci dengan sinonim
        $kataKunci = $this->perluasKataKunci($kataKunci);

        // 4. Mengambil seluruh sumber pengetahuan aktif
        $data = collect();

        $faq = FAQ::where('status', 'aktif')->get();

        foreach ($faq as $item) {
            $data->push([
                'judul' => $item->pertanyaan,
                'isi' => $item->jawaban,
                'sumber' => 'FAQ',
                'urutan' => $item->urutan ?? 0,
            ]);
        }

        $knowledgeBase = KnowledgeBase::where('status', 'aktif')->get();

        foreach ($knowledgeBase as $item) {
            $data->push([
                'judul' => $item->judul,
                'isi' => $item->isi,
                'sumber' => 'Knowledge Base',
                'urutan' => 0,
            ]);
        }

        $informasi = Informasi::diterbitkan()->get();

        foreach ($informasi as $item) {
            $data->push([
                'judul' => $item->judul,
                'isi' => $item->ringkasan ?: $item->isi,
                'sumber' => 'Informasi KUA',
                'urutan' => 0,
            ]);
        }

        // 5. Menghitung skor kecocokan
        $hasil = $data->map(function ($item) use ($kataKunci) {

            $judul = $this->bersihkanTeks($item['judul']);
            $isi = $this->bersihkanTeks($item['isi']);

            $teksLengkap = $judul . ' ' . $isi;

            $kataData = $this->ambilKataKunci($teksLengkap);

            $skor = 0;

            foreach ($kataKunci as $kata) {

                // Kata ditemukan di judul
                if (in_array($kata, $this->ambilKataKunci($judul))) {
                    $skor += 5;
                }

                // Kata ditemukan di isi
                if (in_array($kata, $kataData)) {
                    $skor += 2;
                }

                // Kecocokan sebagian untuk kata panjang
                if (mb_strlen($kata) >= 5) {

                    foreach ($kataData as $kataIsi) {

                        if (
                            str_starts_with($kataIsi, $kata) ||
                            str_starts_with($kata, $kataIsi)
                        ) {
                            $skor += 2;
                            break;
                        }
                    }
                }
            }

            // Bonus apabila judul mengandung seluruh kata kunci
            $kataJudul = $this->ambilKataKunci($judul);

            if (!empty($kataJudul)) {
                $jumlahCocok = count(
                    array_intersect($kataKunci, $kataJudul)
                );

                if ($jumlahCocok === count($kataKunci)) {
                    $skor += 5;
                }
            }

            $item['skor'] = $skor;

            return $item;
        });

        // 6. Mengurutkan berdasarkan skor tertinggi
        $hasil = $hasil
            ->filter(fn ($item) => $item['skor'] >= 5)
            ->sortByDesc('skor')
            ->take(3)
            ->values();

        if ($hasil->isEmpty()) {
            return $this->jawabanTidakDitemukan();
        }

        // 7. Menyusun jawaban
        $jawaban = "Berikut informasi yang saya temukan dari database KUA:\n\n";

        foreach ($hasil as $index => $item) {

            $nomor = $index + 1;

            $jawaban .= $nomor . '. ' . $item['judul'] . "\n";
            $jawaban .= $item['isi'] . "\n";
            $jawaban .= 'Sumber: ' . $item['sumber'] . "\n\n";
        }

        $jawaban .= 'Semoga informasi ini membantu. Jika masih ada hal yang ingin ditanyakan atau membutuhkan penjelasan lebih lanjut, silakan ajukan konsultasi kepada petugas KUA.';

        return $jawaban;
    }

    /**
     * Membersihkan teks.
     */
    private function bersihkanTeks(string $teks): string
    {
        $teks = mb_strtolower($teks, 'UTF-8');

        $teks = preg_replace('/[^\pL\pN\s]/u', ' ', $teks);

        return trim(preg_replace('/\s+/', ' ', $teks));
    }

    /**
     * Mengambil kata penting dari pertanyaan.
     */
    private function ambilKataKunci(string $teks): array
    {
        $kata = explode(' ', $teks);

        $kataUmum = [
            'yang', 'dan', 'atau', 'di', 'ke', 'dari',
            'untuk', 'dengan', 'apa', 'bagaimana', 'kapan',
            'dimana', 'berapa', 'siapa', 'apakah', 'saya',
            'anda', 'mau', 'ingin', 'tolong', 'dong',
            'nya', 'ini', 'itu', 'ada', 'cara', 'syarat',
            'tentang', 'mengenai', 'bisa', 'kah', 'adalah',
            'merupakan', 'yaitu', 'jadi', 'kalau', 'jika',
            'bagaimana', 'mengapa', 'kenapa', 'saja',
            'sebuah', 'seorang', 'dalam', 'pada', 'oleh',
            'kak', 'min', 'ya', 'kah',
        ];

        return array_values(array_unique(array_filter(
            $kata,
            fn ($item) =>
                mb_strlen($item, 'UTF-8') >= 3 &&
                !in_array($item, $kataUmum)
        )));
    }

    /**
     * Memperluas kata kunci menggunakan sinonim.
     */
    private function perluasKataKunci(array $kataKunci): array
    {
        $sinonim = [

            'nikah' => [
                'menikah', 'pernikahan', 'perkawinan',
            ],

            'menikah' => [
                'nikah', 'pernikahan', 'perkawinan',
            ],

            'perkawinan' => [
                'nikah', 'menikah', 'pernikahan',
            ],

            'bimbingan' => [
                'membimbing', 'dibimbing', 'bimbing',
                'konseling', 'pendampingan',
            ],

            'konseling' => [
                'bimbingan', 'pendampingan',
            ],

            'cerai' => [
                'perceraian', 'bercerai',
            ],

            'wakaf' => [
                'mewakafkan', 'perwakafan',
            ],

            'zakat' => [
                'berzakat', 'muzakki',
            ],

            'syarat' => [
                'persyaratan', 'ketentuan', 'dokumen',
                'berkas',
            ],

            'biaya' => [
                'tarif', 'pembayaran', 'gratis',
            ],

            'jadwal' => [
                'waktu', 'jam', 'hari',
            ],

            'layanan' => [
                'pelayanan', 'pelayanan',
            ],

            'mualaf' => [
                'muallaf', 'masuk islam',
            ],

        ];

        foreach ($kataKunci as $kata) {

            if (isset($sinonim[$kata])) {
                $kataKunci = array_merge(
                    $kataKunci,
                    $sinonim[$kata]
                );
            }
        }

        return array_values(array_unique($kataKunci));
    }

    /**
     * Mengenali sapaan.
     */
    private function adalahSapaan(string $teks): bool
    {
        $sapaan = [
            'halo',
            'hai',
            'assalamualaikum',
            'assalamu alaikum',
            'selamat pagi',
            'selamat siang',
            'selamat sore',
            'selamat malam',
        ];

        return in_array($teks, $sapaan);
    }

    /**
     * Jawaban ketika informasi tidak ditemukan.
     */
    private function jawabanTidakDitemukan(): string
    {
        return 'Maaf, saya belum menemukan informasi yang sesuai dengan pertanyaan Anda di database KUA. Agar mendapatkan jawaban yang tepat, silakan ajukan konsultasi melalui layanan Konsultasi KUA supaya petugas dapat membantu Anda.';
    }
}
