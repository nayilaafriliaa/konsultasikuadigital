<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class ControllerPengaturan extends Controller
{
    /**
     * Daftar konfigurasi tetap aplikasi.
     * Admin hanya mengubah nilai, bukan menambah/menghapus key.
     */
    private function daftarPengaturan(): array
    {
        return [
            'umum' => [
                'judul' => 'Pengaturan Umum',
                'deskripsi' => 'Atur identitas aplikasi dan informasi instansi KUA.',
                'ikon' => 'fas fa-building',
                'pengaturan' => [
                    'namaAplikasi' => [
                        'label' => 'Nama Aplikasi',
                        'default' => 'KUA Konsultasi',
                        'tipe' => 'text',
                    ],
                    'namaInstansi' => [
                        'label' => 'Nama Instansi',
                        'default' => 'KUA Kecamatan Karang Baru',
                        'tipe' => 'text',
                    ],
                    'alamatKantor' => [
                        'label' => 'Alamat Kantor',
                        'default' => '',
                        'tipe' => 'textarea',
                    ],
                    'namaKepalaKUA' => [
                        'label' => 'Nama Kepala KUA',
                        'default' => '',
                        'tipe' => 'text',
                    ],
                    'deskripsiInstansi' => [
                        'label' => 'Deskripsi Instansi',
                        'default' => '',
                        'tipe' => 'textarea',
                    ],
                ],
            ],

            'kontak' => [
                'judul' => 'Pengaturan Kontak',
                'deskripsi' => 'Atur informasi kontak yang dapat dihubungi masyarakat.',
                'ikon' => 'fas fa-address-book',
                'pengaturan' => [
                    'noTelepon' => [
                        'label' => 'Nomor Telepon',
                        'default' => '',
                        'tipe' => 'text',
                    ],
                    'whatsapp' => [
                        'label' => 'Nomor WhatsApp',
                        'default' => '',
                        'tipe' => 'text',
                    ],
                    'email' => [
                        'label' => 'Email Resmi',
                        'default' => '',
                        'tipe' => 'email',
                    ],
                    'linkGoogleMaps' => [
                        'label' => 'Link Google Maps',
                        'default' => '',
                        'tipe' => 'url',
                    ],
                ],
            ],

            'pelayanan' => [
                'judul' => 'Pengaturan Pelayanan',
                'deskripsi' => 'Atur waktu operasional dan ketentuan layanan konsultasi.',
                'ikon' => 'fas fa-calendar-check',
                'pengaturan' => [
                    'hariPelayanan' => [
                        'label' => 'Hari Pelayanan',
                        'default' => 'Senin - Jumat',
                        'tipe' => 'text',
                    ],
                    'jamMulai' => [
                        'label' => 'Jam Mulai Pelayanan',
                        'default' => '08:00',
                        'tipe' => 'time',
                    ],
                    'jamSelesai' => [
                        'label' => 'Jam Selesai Pelayanan',
                        'default' => '16:00',
                        'tipe' => 'time',
                    ],
                    'batasJanjiTemu' => [
                        'label' => 'Batas Janji Temu Per Hari',
                        'default' => '10',
                        'tipe' => 'number',
                    ],
                    'durasiKonsultasi' => [
                        'label' => 'Durasi Konsultasi (Menit)',
                        'default' => '30',
                        'tipe' => 'number',
                    ],
                ],
            ],

            'tampilan' => [
                'judul' => 'Pengaturan Tampilan',
                'deskripsi' => 'Atur teks dan informasi yang ditampilkan pada halaman utama.',
                'ikon' => 'fas fa-desktop',
                'pengaturan' => [
                    'pesanSelamatDatang' => [
                        'label' => 'Pesan Selamat Datang',
                        'default' => 'Selamat datang di KUA Konsultasi',
                        'tipe' => 'textarea',
                    ],
                    'slogan' => [
                        'label' => 'Slogan',
                        'default' => 'Melayani dengan sepenuh hati',
                        'tipe' => 'text',
                    ],
                    'deskripsiBeranda' => [
                        'label' => 'Deskripsi Beranda',
                        'default' => '',
                        'tipe' => 'textarea',
                    ],
                    'teksFooter' => [
                        'label' => 'Teks Footer',
                        'default' => 'KUA Kecamatan Karang Baru',
                        'tipe' => 'text',
                    ],
                ],
            ],

            'sosialMedia' => [
                'judul' => 'Pengaturan Sosial Media',
                'deskripsi' => 'Atur tautan media sosial resmi instansi.',
                'ikon' => 'fas fa-share-alt',
                'pengaturan' => [
                    'instagram' => [
                        'label' => 'Instagram',
                        'default' => '',
                        'tipe' => 'url',
                    ],
                    'facebook' => [
                        'label' => 'Facebook',
                        'default' => '',
                        'tipe' => 'url',
                    ],
                    'youtube' => [
                        'label' => 'YouTube',
                        'default' => '',
                        'tipe' => 'url',
                    ],
                    'tiktok' => [
                        'label' => 'TikTok',
                        'default' => '',
                        'tipe' => 'url',
                    ],
                ],
            ],
        ];
    }

    /**
     * Halaman pusat pengaturan.
     */
    public function index()
    {
        $daftar = $this->daftarPengaturan();
        $dataPengaturan = Pengaturan::all()->keyBy('nama');

        $jumlahPengaturan = collect($daftar)
            ->sum(fn ($kategori) => count($kategori['pengaturan']));

        $jumlahTerisi = collect($daftar)
            ->flatMap(fn ($kategori) => array_keys($kategori['pengaturan']))
            ->filter(fn ($key) =>
                $dataPengaturan->has($key) &&
                filled($dataPengaturan[$key]->nilai)
            )
            ->count();

        return view('user.pengaturan.index', compact(
            'daftar',
            'dataPengaturan',
            'jumlahPengaturan',
            'jumlahTerisi'
        ));
    }

    /**
     * Menampilkan form kategori pengaturan.
     */
    public function editKategori($kategori)
    {
        $daftar = $this->daftarPengaturan();

        abort_unless(isset($daftar[$kategori]), 404);

        $dataKategori = $daftar[$kategori];

        $dataPengaturan = Pengaturan::where('kelompok', $kategori)
            ->get()
            ->keyBy('nama');

        return view('user.pengaturan.edit', compact(
            'kategori',
            'dataKategori',
            'dataPengaturan'
        ));
    }

    /**
     * Menyimpan konfigurasi kategori.
     */
    public function updateKategori(Request $request, $kategori)
    {
        $daftar = $this->daftarPengaturan();

        abort_unless(isset($daftar[$kategori]), 404);

        $fields = $daftar[$kategori]['pengaturan'];

        $rules = [];

        foreach ($fields as $key => $field) {
            $rules[$key] = match ($field['tipe']) {
                'email' => ['nullable', 'email', 'max:255'],
                'url' => ['nullable', 'url', 'max:255'],
                'number' => ['nullable', 'numeric', 'min:0'],
                'time' => ['nullable', 'date_format:H:i'],
                'textarea' => ['nullable', 'string', 'max:5000'],
                default => ['nullable', 'string', 'max:255'],
            };
        }

        $validated = $request->validate($rules);

        foreach ($fields as $key => $field) {
            Pengaturan::updateOrCreate(
                [
                    'nama' => $key,
                ],
                [
                    'nilai' => $validated[$key] ?? null,
                    'kelompok' => $kategori,
                ]
            );
        }

        return redirect()
            ->route('user.pengaturan.edit', $kategori)
            ->with('success', 'Pengaturan berhasil disimpan.');
    }

    /**
     * Mengambil nilai pengaturan dengan nilai default.
     */
    public static function ambil($nama, $default = null)
    {
        $pengaturan = Pengaturan::where('nama', $nama)->first();

        return $pengaturan?->nilai ?? $default;
    }
}
