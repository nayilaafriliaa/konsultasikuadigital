<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SeederKuaKonsultasi extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | 1. AKUN ADMIN
            |--------------------------------------------------------------------------
            */

            DB::table('user')->updateOrInsert(
                ['username' => 'admin'],
                [
                    'nama' => 'Administrator KUA',
                    'email' => 'admin@kua.test',
                    'password' => Hash::make('password123'),
                    'role' => 'admin',
                    'status' => 'aktif',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | 2. AKUN PETUGAS
            |--------------------------------------------------------------------------
            */

            $petugasData = [
                [
                    'nama' => 'Petugas Satu',
                    'username' => 'petugas1',
                    'email' => 'petugas1@kua.test',
                ],
                [
                    'nama' => 'Petugas Dua',
                    'username' => 'petugas2',
                    'email' => 'petugas2@kua.test',
                ],
                [
                    'nama' => 'Petugas Tiga',
                    'username' => 'petugas3',
                    'email' => 'petugas3@kua.test',
                ],
            ];

            foreach ($petugasData as $petugas) {
                DB::table('user')->updateOrInsert(
                    ['username' => $petugas['username']],
                    [
                        'nama' => $petugas['nama'],
                        'email' => $petugas['email'],
                        'password' => Hash::make('password123'),
                        'role' => 'petugas',
                        'status' => 'aktif',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }

            $adminId = DB::table('user')
                ->where('username', 'admin')
                ->value('id');

            $petugas1 = DB::table('user')
                ->where('username', 'petugas1')
                ->value('id');

            $petugas2 = DB::table('user')
                ->where('username', 'petugas2')
                ->value('id');

            $petugas3 = DB::table('user')
                ->where('username', 'petugas3')
                ->value('id');

            /*
            |--------------------------------------------------------------------------
            | 3. AKUN MASYARAKAT
            |--------------------------------------------------------------------------
            */

            DB::table('masyarakat')->updateOrInsert(
                ['username' => 'masyarakat1'],
                [
                    'nama' => 'Masyarakat Contoh',
                    'email' => 'masyarakat1@kua.test',
                    'password' => Hash::make('password123'),
                    'status' => 'disetujui',
                    'noHp' => null,
                    'alamat' => null,
                    'approvedAt' => now(),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $masyarakatId = DB::table('masyarakat')
                ->where('username', 'masyarakat1')
                ->value('id');

            /*
            |--------------------------------------------------------------------------
            | 4. JADWAL PETUGAS
            |--------------------------------------------------------------------------
            */

            $jadwalData = [
                [$petugas1, 'Senin', '08:00', '16:00'],
                [$petugas2, 'Selasa', '08:00', '16:00'],
                [$petugas3, 'Rabu', '08:00', '16:00'],
                [$petugas1, 'Kamis', '08:00', '16:00'],
                [$petugas2, 'Jumat', '08:00', '16:00'],
            ];

            foreach ($jadwalData as $jadwal) {
                DB::table('jadwalPetugas')->updateOrInsert(
                    [
                        'userId' => $jadwal[0],
                        'hari' => $jadwal[1],
                    ],
                    [
                        'jamMulai' => $jadwal[2],
                        'jamSelesai' => $jadwal[3],
                        'status' => 'aktif',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 5. KATEGORI INFORMASI
            |--------------------------------------------------------------------------
            */

            $kategoriData = [
                ['Profil KUA', 'profil-kua', 'Informasi profil dan identitas KUA.'],
                ['Pernikahan', 'pernikahan', 'Informasi seputar pernikahan.'],
                ['Pra-Nikah', 'pra-nikah', 'Bimbingan dan persiapan sebelum menikah.'],
                ['Keluarga', 'keluarga', 'Informasi kehidupan keluarga.'],
                ['Bimbingan', 'bimbingan', 'Materi bimbingan masyarakat.'],
                ['Keagamaan', 'keagamaan', 'Informasi dan edukasi keagamaan.'],
                ['Pelayanan', 'pelayanan', 'Informasi prosedur pelayanan KUA.'],
                ['Pengumuman', 'pengumuman', 'Pengumuman dan informasi terbaru.'],
            ];

            foreach ($kategoriData as $kategori) {
                DB::table('kategoriInformasi')->updateOrInsert(
                    ['slug' => $kategori[1]],
                    [
                        'namaKategori' => $kategori[0],
                        'deskripsi' => $kategori[2],
                        'status' => 'aktif',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 6. INFORMASI / ARTIKEL LANDING PAGE
            |--------------------------------------------------------------------------
            */

            $artikelData = [
                [
                    'judul' => 'Mengenal Fungsi dan Peran Kantor Urusan Agama',
                    'slug' => 'mengenal-fungsi-dan-peran-kua',
                    'ringkasan' => 'Mengenal tugas dan fungsi Kantor Urusan Agama dalam memberikan pelayanan kepada masyarakat.',
                    'isi' => 'Kantor Urusan Agama merupakan unit pelaksana teknis Kementerian Agama yang memberikan pelayanan kepada masyarakat dalam bidang urusan agama Islam. Informasi mengenai jenis pelayanan dan persyaratannya dapat diperoleh melalui petugas KUA.',
                    'kategori' => 'profil-kua',
                ],
                [
                    'judul' => 'Persiapan Sebelum Melangsungkan Pernikahan',
                    'slug' => 'persiapan-sebelum-menikah',
                    'ringkasan' => 'Hal-hal yang perlu dipersiapkan calon pengantin sebelum melangsungkan pernikahan.',
                    'isi' => 'Persiapan pernikahan meliputi kesiapan administrasi, kesehatan, mental, komunikasi, serta pemahaman mengenai hak dan kewajiban suami istri. Calon pengantin sebaiknya mencari informasi persyaratan terbaru melalui KUA.',
                    'kategori' => 'pra-nikah',
                ],
                [
                    'judul' => 'Pentingnya Bimbingan Perkawinan',
                    'slug' => 'pentingnya-bimbingan-perkawinan',
                    'ringkasan' => 'Mengenal manfaat bimbingan perkawinan untuk membangun keluarga yang harmonis.',
                    'isi' => 'Bimbingan perkawinan membantu calon pengantin memahami kehidupan rumah tangga, komunikasi pasangan, tanggung jawab keluarga, serta cara menghadapi permasalahan dalam kehidupan bersama.',
                    'kategori' => 'bimbingan',
                ],
                [
                    'judul' => 'Membangun Komunikasi yang Baik dalam Keluarga',
                    'slug' => 'komunikasi-baik-dalam-keluarga',
                    'ringkasan' => 'Komunikasi menjadi salah satu dasar penting dalam menjaga keharmonisan keluarga.',
                    'isi' => 'Komunikasi yang baik dapat dibangun melalui sikap saling mendengarkan, menghargai pendapat, terbuka dalam menyampaikan perasaan, dan menyelesaikan perbedaan dengan cara yang bijaksana.',
                    'kategori' => 'keluarga',
                ],
                [
                    'judul' => 'Memahami Hak dan Kewajiban Suami Istri',
                    'slug' => 'hak-dan-kewajiban-suami-istri',
                    'ringkasan' => 'Mengenal tanggung jawab bersama dalam kehidupan rumah tangga.',
                    'isi' => 'Suami dan istri memiliki hak dan kewajiban yang perlu dijalankan dengan saling menghormati, bertanggung jawab, bekerja sama, dan menjaga kepercayaan dalam keluarga.',
                    'kategori' => 'keluarga',
                ],
                [
                    'judul' => 'Dokumen yang Perlu Dipersiapkan untuk Pernikahan',
                    'slug' => 'dokumen-persiapan-pernikahan',
                    'ringkasan' => 'Mengenal dokumen administrasi yang umumnya diperlukan dalam pendaftaran pernikahan.',
                    'isi' => 'Dokumen persyaratan pernikahan dapat meliputi identitas calon pengantin, dokumen administrasi dari desa atau kelurahan, serta dokumen lain sesuai kondisi masing-masing. Persyaratan dapat berubah sehingga masyarakat perlu melakukan konfirmasi kepada KUA.',
                    'kategori' => 'pernikahan',
                ],
                [
                    'judul' => 'Pentingnya Menjaga Keharmonisan Rumah Tangga',
                    'slug' => 'menjaga-keharmonisan-rumah-tangga',
                    'ringkasan' => 'Tips sederhana membangun hubungan keluarga yang harmonis.',
                    'isi' => 'Keharmonisan rumah tangga dapat dijaga dengan saling menghargai, bermusyawarah, membagi tanggung jawab, menjaga kepercayaan, serta menyelesaikan permasalahan tanpa kekerasan.',
                    'kategori' => 'keluarga',
                ],
                [
                    'judul' => 'Mengenal Layanan Konsultasi Keluarga',
                    'slug' => 'layanan-konsultasi-keluarga',
                    'ringkasan' => 'Layanan konsultasi sebagai sarana memperoleh informasi dan bimbingan keluarga.',
                    'isi' => 'Konsultasi keluarga dapat menjadi sarana bagi masyarakat untuk menyampaikan permasalahan dan memperoleh arahan dari petugas sesuai kewenangan serta jenis layanan yang tersedia.',
                    'kategori' => 'pelayanan',
                ],
                [
                    'judul' => 'Etika dalam Kehidupan Berumah Tangga',
                    'slug' => 'etika-kehidupan-rumah-tangga',
                    'ringkasan' => 'Pentingnya sikap saling menghormati dan menghargai dalam keluarga.',
                    'isi' => 'Kehidupan rumah tangga membutuhkan sikap saling menghormati, menjaga tutur kata, bertanggung jawab, serta membangun kebiasaan bermusyawarah dalam mengambil keputusan.',
                    'kategori' => 'keluarga',
                ],
                [
                    'judul' => 'Mempersiapkan Keluarga yang Bertanggung Jawab',
                    'slug' => 'mempersiapkan-keluarga-bertanggung-jawab',
                    'ringkasan' => 'Persiapan membangun keluarga yang saling mendukung.',
                    'isi' => 'Keluarga yang bertanggung jawab dibangun melalui komitmen, perencanaan, kepedulian, serta kerja sama antara anggota keluarga.',
                    'kategori' => 'bimbingan',
                ],
                [
                    'judul' => 'Pentingnya Menjaga Privasi dan Identitas Digital',
                    'slug' => 'menjaga-privasi-identitas-digital',
                    'ringkasan' => 'Tips menjaga keamanan data pribadi saat menggunakan layanan digital.',
                    'isi' => 'Masyarakat perlu menjaga kerahasiaan NIK, kata sandi, dokumen identitas, dan informasi pribadi. Jangan membagikan data sensitif kepada pihak yang tidak berwenang.',
                    'kategori' => 'pelayanan',
                ],
                [
                    'judul' => 'Memanfaatkan Layanan Informasi Digital KUA',
                    'slug' => 'memanfaatkan-informasi-digital-kua',
                    'ringkasan' => 'Kemudahan memperoleh informasi pelayanan melalui sistem digital.',
                    'isi' => 'Layanan informasi digital membantu masyarakat membaca informasi, memahami prosedur, dan mengakses konsultasi tanpa harus selalu datang langsung. Ketersediaan layanan mengikuti kebijakan pengelola.',
                    'kategori' => 'pelayanan',
                ],
                [
                    'judul' => 'Membangun Keluarga dengan Nilai Keagamaan',
                    'slug' => 'membangun-keluarga-nilai-keagamaan',
                    'ringkasan' => 'Peran nilai keagamaan dalam membentuk kehidupan keluarga.',
                    'isi' => 'Nilai keagamaan dapat menjadi pedoman dalam membangun keluarga yang saling menyayangi, menghargai, bertanggung jawab, dan menjaga hubungan baik.',
                    'kategori' => 'keagamaan',
                ],
            ];

            foreach ($artikelData as $artikel) {
                $kategoriId = DB::table('kategoriInformasi')
                    ->where('slug', $artikel['kategori'])
                    ->value('id');

                DB::table('informasi')->updateOrInsert(
                    ['slug' => $artikel['slug']],
                    [
                        'userId' => $adminId,
                        'kategoriInformasiId' => $kategoriId,
                        'judul' => $artikel['judul'],
                        'ringkasan' => $artikel['ringkasan'],
                        'isi' => $artikel['isi'],
                        'status' => 'diterbitkan',
                        'diterbitkanAt' => now(),
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 7. FAQ
            |--------------------------------------------------------------------------
            */

            $faqData = [
                [
                    'Apa itu Konsultasi Digital KUA?',
                    'Konsultasi Digital KUA merupakan sarana informasi dan konsultasi bagi masyarakat terkait pelayanan dan bimbingan KUA.',
                ],
                [
                    'Siapa yang dapat menggunakan layanan ini?',
                    'Masyarakat dapat membaca informasi publik. Untuk menggunakan layanan yang memerlukan akun, masyarakat perlu mendaftar dan mengikuti proses verifikasi.',
                ],
                [
                    'Bagaimana cara membuat akun masyarakat?',
                    'Masyarakat dapat membuka halaman pendaftaran, mengisi data yang diminta, lalu mengikuti proses persetujuan akun.',
                ],
                [
                    'Mengapa akun saya masih menunggu persetujuan?',
                    'Akun baru perlu diperiksa oleh petugas sebelum layanan khusus masyarakat dapat digunakan.',
                ],
                [
                    'Apakah konsultasi dapat dilakukan secara online?',
                    'Konsultasi dapat dilakukan melalui fitur yang tersedia pada sistem sesuai kebijakan dan fasilitas KUA.',
                ],
                [
                    'Bagaimana cara mengajukan konsultasi?',
                    'Masuk menggunakan akun masyarakat, buka menu konsultasi, pilih kategori, kemudian isi judul dan keluhan.',
                ],
                [
                    'Bagaimana cara melihat balasan petugas?',
                    'Buka daftar konsultasi dan pilih konsultasi yang ingin dilihat untuk membaca pesan balasan petugas.',
                ],
                [
                    'Apakah saya dapat mengirim dokumen?',
                    'Dokumen dapat dikirim melalui fitur lampiran apabila jenis dan ukuran file didukung oleh sistem.',
                ],
                [
                    'Apa fungsi scan KTP?',
                    'Fitur scan KTP membantu membaca data identitas secara otomatis. Hasil pembacaan harus diperiksa dan dikoreksi sebelum dikirim.',
                ],
                [
                    'Apakah hasil scan KTP selalu benar?',
                    'Tidak. Hasil OCR dapat mengalami kesalahan pembacaan sehingga pengguna harus memeriksa kembali setiap data.',
                ],
                [
                    'Bagaimana cara membuat janji temu?',
                    'Masyarakat dapat mengisi formulir janji temu melalui akun dan menunggu konfirmasi petugas.',
                ],
                [
                    'Apakah jadwal janji temu langsung disetujui?',
                    'Tidak. Pengajuan janji temu perlu menunggu pemeriksaan dan persetujuan petugas.',
                ],
                [
                    'Bagaimana cara membaca artikel?',
                    'Pilih menu informasi atau artikel, lalu tekan tombol Baca Selengkapnya.',
                ],
                [
                    'Apakah masyarakat dapat memberikan komentar?',
                    'Masyarakat yang telah masuk menggunakan akun dapat mengirim komentar. Komentar akan melalui moderasi sebelum ditampilkan.',
                ],
                [
                    'Bagaimana cara menghubungi KUA?',
                    'Masyarakat dapat menggunakan informasi kontak resmi KUA yang dicantumkan pada halaman Kontak Kami.',
                ],
            ];

            foreach ($faqData as $index => $faq) {
                DB::table('faq')->updateOrInsert(
                    ['pertanyaan' => $faq[0]],
                    [
                        'userId' => $adminId,
                        'jawaban' => $faq[1],
                        'urutan' => $index + 1,
                        'status' => 'aktif',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 8. KNOWLEDGE BASE CHATBOT
            |--------------------------------------------------------------------------
            */

            $knowledgeData = [
                [
                    'judul' => 'Informasi Pendaftaran Pernikahan',
                    'kategori' => 'Pernikahan',
                    'isi' => 'Pendaftaran pernikahan dilakukan melalui prosedur administrasi yang berlaku. Calon pengantin perlu menyiapkan identitas dan dokumen pendukung sesuai ketentuan terbaru. Hubungi KUA untuk memastikan persyaratan.',
                ],
                [
                    'judul' => 'Persiapan Calon Pengantin',
                    'kategori' => 'Pra-Nikah',
                    'isi' => 'Calon pengantin perlu mempersiapkan administrasi, kesehatan, kesiapan mental, komunikasi, dan pemahaman tanggung jawab dalam rumah tangga.',
                ],
                [
                    'judul' => 'Bimbingan Perkawinan',
                    'kategori' => 'Bimbingan',
                    'isi' => 'Bimbingan perkawinan memberikan bekal pengetahuan mengenai kehidupan keluarga, komunikasi, tanggung jawab, dan penyelesaian masalah.',
                ],
                [
                    'judul' => 'Konsultasi Keluarga',
                    'kategori' => 'Keluarga',
                    'isi' => 'Konsultasi keluarga merupakan sarana untuk memperoleh arahan terkait permasalahan keluarga sesuai layanan yang tersedia.',
                ],
                [
                    'judul' => 'Kerahasiaan Data Masyarakat',
                    'kategori' => 'Keamanan',
                    'isi' => 'Data pribadi seperti NIK, foto KTP, kata sandi, dan dokumen identitas harus dijaga kerahasiaannya. Jangan membagikan data tersebut kepada pihak yang tidak berwenang.',
                ],
                [
                    'judul' => 'Penggunaan Akun Masyarakat',
                    'kategori' => 'Akun',
                    'isi' => 'Akun masyarakat digunakan untuk mengakses layanan yang memerlukan autentikasi. Jaga keamanan nama pengguna dan kata sandi.',
                ],
                [
                    'judul' => 'Status Persetujuan Akun',
                    'kategori' => 'Akun',
                    'isi' => 'Akun masyarakat dapat berstatus pending, disetujui, atau ditolak. Hubungi petugas apabila membutuhkan penjelasan mengenai status akun.',
                ],
                [
                    'judul' => 'Penggunaan Fitur Konsultasi',
                    'kategori' => 'Konsultasi',
                    'isi' => 'Pengguna dapat mengirim konsultasi melalui formulir yang tersedia, memilih kategori, dan menuliskan permasalahan dengan jelas.',
                ],
                [
                    'judul' => 'Penggunaan Lampiran',
                    'kategori' => 'Konsultasi',
                    'isi' => 'Lampiran dapat digunakan untuk mendukung penjelasan konsultasi. Pastikan dokumen sesuai kebutuhan dan tidak memuat informasi yang tidak diperlukan.',
                ],
                [
                    'judul' => 'Penggunaan Fitur Janji Temu',
                    'kategori' => 'Pelayanan',
                    'isi' => 'Pengajuan janji temu merupakan permintaan jadwal pelayanan. Pengguna perlu menunggu konfirmasi dari petugas.',
                ],
                [
                    'judul' => 'Penggunaan Scan KTP',
                    'kategori' => 'Identitas',
                    'isi' => 'Scan KTP menggunakan teknologi OCR untuk membantu membaca identitas. Seluruh hasil pembacaan perlu diperiksa secara manual.',
                ],
                [
                    'judul' => 'Komentar Artikel',
                    'kategori' => 'Informasi',
                    'isi' => 'Komentar pada artikel dapat dikirim oleh masyarakat yang masuk ke akun. Komentar akan diperiksa sebelum ditampilkan kepada publik.',
                ],
                [
                    'judul' => 'Notifikasi Konsultasi',
                    'kategori' => 'Notifikasi',
                    'isi' => 'Notifikasi memberikan informasi mengenai aktivitas akun, konsultasi, dan pembaruan layanan.',
                ],
                [
                    'judul' => 'Menghubungi Petugas',
                    'kategori' => 'Pelayanan',
                    'isi' => 'Untuk pertanyaan yang membutuhkan kepastian, masyarakat dapat menghubungi petugas melalui kontak resmi KUA.',
                ],
                [
                    'judul' => 'Batasan Informasi Chatbot',
                    'kategori' => 'Chatbot',
                    'isi' => 'Chatbot memberikan informasi awal berdasarkan basis pengetahuan. Untuk keputusan resmi atau permasalahan khusus, masyarakat perlu berkonsultasi dengan petugas.',
                ],
            ];

            foreach ($knowledgeData as $knowledge) {
                DB::table('knowledgeBase')->updateOrInsert(
                    ['judul' => $knowledge['judul']],
                    [
                        'userId' => $adminId,
                        'kategori' => $knowledge['kategori'],
                        'isi' => $knowledge['isi'],
                        'status' => 'aktif',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 9. TESTIMONI CONTOH
            |--------------------------------------------------------------------------
            */

            $testimoniData = [
                [
                    'rating' => 5,
                    'isi' => 'Informasi pelayanan mudah dipahami dan membantu saya mengetahui prosedur yang diperlukan.',
                ],
                [
                    'rating' => 5,
                    'isi' => 'Fitur konsultasi digital sangat membantu untuk memperoleh informasi awal.',
                ],
                [
                    'rating' => 4,
                    'isi' => 'Tampilan informasi cukup jelas dan mudah digunakan.',
                ],
                [
                    'rating' => 5,
                    'isi' => 'Dengan layanan digital, masyarakat lebih mudah membaca informasi KUA.',
                ],
                [
                    'rating' => 4,
                    'isi' => 'Semoga layanan ini terus dikembangkan agar semakin bermanfaat.',
                ],
            ];

            foreach ($testimoniData as $testimoni) {
                DB::table('testimoni')->updateOrInsert(
                    [
                        'masyarakatId' => $masyarakatId,
                        'isi' => $testimoni['isi'],
                    ],
                    [
                        'rating' => $testimoni['rating'],
                        'status' => 'menunggu',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 10. PENGATURAN WEBSITE
            |--------------------------------------------------------------------------
            */

            $pengaturanData = [
                [
                    'nama' => 'namaKUA',
                    'nilai' => 'Kantor Urusan Agama Kecamatan Karang Baru',
                    'kelompok' => 'identitas',
                ],
                [
                    'nama' => 'namaSistem',
                    'nilai' => 'Konsultasi Digital KUA',
                    'kelompok' => 'identitas',
                ],
                [
                    'nama' => 'alamatKUA',
                    'nilai' => 'Kecamatan Karang Baru, Kabupaten Aceh Tamiang',
                    'kelompok' => 'kontak',
                ],
                [
                    'nama' => 'noTelepon',
                    'nilai' => '',
                    'kelompok' => 'kontak',
                ],
                [
                    'nama' => 'emailKUA',
                    'nilai' => '',
                    'kelompok' => 'kontak',
                ],
                [
                    'nama' => 'logoKUA',
                    'nilai' => 'images/logo kua.png',
                    'kelompok' => 'tampilan',
                ],
                [
                    'nama' => 'jamPelayanan',
                    'nilai' => 'Senin - Jumat',
                    'kelompok' => 'pelayanan',
                ],
                [
                    'nama' => 'mapsKUA',
                    'nilai' => '',
                    'kelompok' => 'kontak',
                ],
                [
                    'nama' => 'deskripsiKUA',
                    'nilai' => 'Layanan informasi dan konsultasi digital KUA Kecamatan Karang Baru.',
                    'kelompok' => 'identitas',
                ],
                [
                    'nama' => 'footer',
                    'nilai' => 'Konsultasi Digital KUA Kecamatan Karang Baru',
                    'kelompok' => 'tampilan',
                ],
            ];

            foreach ($pengaturanData as $pengaturan) {
                DB::table('pengaturan')->updateOrInsert(
                    ['nama' => $pengaturan['nama']],
                    [
                        'nilai' => $pengaturan['nilai'],
                        'kelompok' => $pengaturan['kelompok'],
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }

        });
    }
}
