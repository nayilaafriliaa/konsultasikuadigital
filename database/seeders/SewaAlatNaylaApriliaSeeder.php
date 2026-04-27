<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class SewaAlatNaylaApriliaSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | USER
        |--------------------------------------------------------------------------
        */
        DB::table('user')->insert([
            [
                'nama' => 'Admin',
                'username' => 'admin',
                'password' => Hash::make('123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Petugas',
                'username' => 'petugas',
                'password' => Hash::make('123'),
                'role' => 'petugas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | PENYEWA
        |--------------------------------------------------------------------------
        */
        DB::table('penyewa')->insert([
            [
                'nama' => 'Nayla',
                'username' => 'nayla',
                'password' => Hash::make('123'),
                'noHp' => '081234567890',
                'alamat' => 'Medan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | MASTER DATA
        |--------------------------------------------------------------------------
        */
        DB::table('merk')->insert([
            ['namaMerk' => 'Canon', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('kondisi')->insert([
            ['namaKondisi' => 'Baik', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('kategori')->insert([
            ['namaKategori' => 'Elektronik', 'created_at' => now(), 'updated_at' => now()],
        ]);

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA ID
        |--------------------------------------------------------------------------
        */
        $user     = DB::table('user')->first();
        $penyewa  = DB::table('penyewa')->first();
        $merk     = DB::table('merk')->first();
        $kondisi  = DB::table('kondisi')->first();
        $kategori = DB::table('kategori')->first();

        /*
        |--------------------------------------------------------------------------
        | ALAT
        |--------------------------------------------------------------------------
        */
        DB::table('alat')->insert([
            [
                'namaAlat'   => 'Kamera DSLR',
                'merkId'     => $merk->id,
                'kondisiId'  => $kondisi->id,
                'kategoriId' => $kategori->id,
                'stok'       => 5,
                'hargaSewa'  => 100000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $alat = DB::table('alat')->first();

        /*
        |--------------------------------------------------------------------------
        | DENDA
        |--------------------------------------------------------------------------
        */
        DB::table('denda')->insert([
            [
                'jenisDenda' => 'Terlambat',
                'nominal' => 20000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $denda = DB::table('denda')->first();

        /*
        |--------------------------------------------------------------------------
        | PEMESANAN
        |--------------------------------------------------------------------------
        */
        DB::table('pemesanan')->insert([
            [
                'userId' => $user->id,
                'penyewaId' => $penyewa->id,
                'tanggalPesan' => Carbon::now(),
                'tanggalKembali' => Carbon::now()->addDays(3),
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $pemesanan = DB::table('pemesanan')->first();

        /*
        |--------------------------------------------------------------------------
        | DETAIL PEMESANAN
        |--------------------------------------------------------------------------
        */
        DB::table('detailPemesanan')->insert([
            [
                'pemesananId' => $pemesanan->id,
                'alatId' => $alat->id,
                'dendaId' => $denda->id,
                'jumlah' => 1,
                'subtotal' => 100000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | ARTIKEL
        |--------------------------------------------------------------------------
        */
        DB::table('artikel')->insert([
            [
                'judul' => 'Tips Menyewa Alat',
                'isi' => 'Gunakan alat sesuai kebutuhan dan rawat dengan baik.',
                'gambar' => null,
                'userId' => $user->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $artikel = DB::table('artikel')->first();

        /*
        |--------------------------------------------------------------------------
        | KOMENTAR
        |--------------------------------------------------------------------------
        */
        DB::table('komentar')->insert([
            [
                'artikelId' => $artikel->id,
                'penyewaId' => $penyewa->id,
                'isiKomentar' => 'Artikel ini sangat membantu!',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}