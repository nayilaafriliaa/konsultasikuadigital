
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. USER
        Schema::create('user', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('username')->unique();
            $table->string('email')->nullable()->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'petugas']);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->string('foto')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. MASYARAKAT
        Schema::create('masyarakat', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('username')->unique();
            $table->string('email')->nullable()->unique();
            $table->string('password');
            $table->enum('status', [
                'pending',
                'disetujui',
                'ditolak'
            ])->default('pending');
            $table->string('noHp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('foto')->nullable();
            $table->timestamp('approvedAt')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // 3. JADWAL PETUGAS
        Schema::create('jadwalPetugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userId')->constrained('user')->cascadeOnDelete();
            $table->string('hari');
            $table->time('jamMulai');
            $table->time('jamSelesai');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        // 4. KONSULTASI
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masyarakatId')->constrained('masyarakat')->cascadeOnDelete();
            $table->foreignId('userId')->nullable()->constrained('user')->nullOnDelete();
            $table->string('kodeKonsultasi')->unique();
            $table->string('judul');
            $table->enum('kategori', [
                'pernikahan',
                'perceraian',
                'keluarga',
                'rujuk',
                'waris',
                'keagamaan',
                'lainnya'
            ]);
            $table->enum('status', [
                'menunggu',
                'diproses',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');
            $table->timestamp('tanggalMulai')->nullable();
            $table->timestamp('tanggalSelesai')->nullable();
            $table->timestamps();
        });

        // 5. PESAN KONSULTASI
        Schema::create('pesanKonsultasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konsultasiId')->constrained('konsultasi')->cascadeOnDelete();
            $table->foreignId('userId')->nullable()->constrained('user')->nullOnDelete();
            $table->foreignId('masyarakatId')->nullable()->constrained('masyarakat')->nullOnDelete();
            $table->enum('pengirim', ['masyarakat', 'petugas']);
            $table->text('pesan')->nullable();
            $table->string('fileAudio')->nullable();
            $table->timestamp('dibacaAt')->nullable();
            $table->timestamps();
        });

        // 6. JANJI TEMU
        Schema::create('janjiTemu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masyarakatId')->constrained('masyarakat')->cascadeOnDelete();
            $table->foreignId('userId')->nullable()->constrained('user')->nullOnDelete();
            $table->foreignId('jadwalPetugasId')->nullable()->constrained('jadwalPetugas')->nullOnDelete();
            $table->string('kodeJanji')->unique();
            $table->date('tanggal');
            $table->time('jamMulai');
            $table->time('jamSelesai');
            $table->text('keperluan');
            $table->enum('status', [
                'menunggu',
                'disetujui',
                'ditolak',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // 7. VERIFIKASI IDENTITAS / KTP
        Schema::create('verifikasiIdentitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masyarakatId')->constrained('masyarakat')->cascadeOnDelete();
            $table->string('fotoKtp')->nullable();
            $table->string('nik', 16)->nullable()->unique();
            $table->string('namaKtp')->nullable();
            $table->string('tempatLahir')->nullable();
            $table->date('tanggalLahir')->nullable();
            $table->string('jenisKelamin')->nullable();
            $table->string('golDarah', 5)->nullable();
            $table->text('alamatKtp')->nullable();
            $table->string('rtRw', 10)->nullable();
            $table->string('kelDesa')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kabupatenKota')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('agama')->nullable();
            $table->string('statusPerkawinan')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->string('kewarganegaraan', 10)->nullable();
            $table->string('berlakuHingga')->nullable();
            $table->enum('status', [
                'menunggu',
                'terverifikasi',
                'ditolak'
            ])->default('menunggu');
            $table->text('catatan')->nullable();
            $table->timestamp('diverifikasiAt')->nullable();
            $table->timestamps();
        });

        // 8. KATEGORI INFORMASI
        Schema::create('kategoriInformasi', function (Blueprint $table) {
            $table->id();
            $table->string('namaKategori');
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        // 9. INFORMASI
        Schema::create('informasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userId')->nullable()->constrained('user')->nullOnDelete();
            $table->foreignId('kategoriInformasiId')->nullable()->constrained('kategoriInformasi')->nullOnDelete();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('ringkasan')->nullable();
            $table->longText('isi');
            $table->string('gambar')->nullable();
            $table->enum('status', ['draft', 'diterbitkan'])->default('draft');
            $table->timestamp('diterbitkanAt')->nullable();
            $table->timestamps();
        });

        // 10. KOMENTAR INFORMASI
        Schema::create('komentarInformasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('informasiId')->constrained('informasi')->cascadeOnDelete();
            $table->foreignId('masyarakatId')->constrained('masyarakat')->cascadeOnDelete();
            $table->text('komentar');
            $table->enum('status', [
                'menunggu',
                'diterbitkan',
                'ditolak'
            ])->default('menunggu');
            $table->timestamps();
        });

        // 11. FAQ
        Schema::create('faq', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userId')->nullable()->constrained('user')->nullOnDelete();
            $table->string('pertanyaan');
            $table->text('jawaban');
            $table->integer('urutan')->default(0);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        // 12. KNOWLEDGE BASE
        Schema::create('knowledgeBase', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userId')->nullable()->constrained('user')->nullOnDelete();
            $table->string('judul');
            $table->string('kategori')->nullable();
            $table->longText('isi');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        // 13. TESTIMONI
        Schema::create('testimoni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masyarakatId')->constrained('masyarakat')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('isi');
            $table->enum('status', [
                'menunggu',
                'diterbitkan',
                'ditolak'
            ])->default('menunggu');
            $table->timestamps();
        });

        // 14. NOTIFIKASI
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masyarakatId')->nullable()->constrained('masyarakat')->nullOnDelete();
            $table->foreignId('userId')->nullable()->constrained('user')->nullOnDelete();
            $table->string('judul');
            $table->text('pesan');
            $table->string('link')->nullable();
            $table->string('jenis')->nullable();
            $table->timestamp('dibacaAt')->nullable();
            $table->timestamps();
        });

        // 15. LOGIN HISTORY
        Schema::create('loginHistory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userId')->nullable()->constrained('user')->nullOnDelete();
            $table->foreignId('masyarakatId')->nullable()->constrained('masyarakat')->nullOnDelete();
            $table->string('ipAddress')->nullable();
            $table->text('userAgent')->nullable();
            $table->timestamp('loginAt')->nullable();
            $table->timestamp('logoutAt')->nullable();
            $table->timestamps();
        });

        // 16. LAMPIRAN KONSULTASI
        Schema::create('lampiranKonsultasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konsultasiId')->constrained('konsultasi')->cascadeOnDelete();
            $table->foreignId('pesanKonsultasiId')->nullable()->constrained('pesanKonsultasi')->nullOnDelete();
            $table->string('namaFile');
            $table->string('pathFile');
            $table->string('jenisFile')->nullable();
            $table->unsignedBigInteger('ukuranFile')->nullable();
            $table->timestamps();
        });

        // 17. PENGATURAN
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('nilai')->nullable();
            $table->string('kelompok')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lampiranKonsultasi');
        Schema::dropIfExists('loginHistory');
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('testimoni');
        Schema::dropIfExists('knowledgeBase');
        Schema::dropIfExists('faq');
        Schema::dropIfExists('komentarInformasi');
        Schema::dropIfExists('informasi');
        Schema::dropIfExists('kategoriInformasi');
        Schema::dropIfExists('verifikasiIdentitas');
        Schema::dropIfExists('janjiTemu');
        Schema::dropIfExists('pesanKonsultasi');
        Schema::dropIfExists('konsultasi');
        Schema::dropIfExists('jadwalPetugas');
        Schema::dropIfExists('masyarakat');
        Schema::dropIfExists('user');
        Schema::dropIfExists('pengaturan');
    }
};
