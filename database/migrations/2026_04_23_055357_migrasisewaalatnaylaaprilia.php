<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // USER
        Schema::create('user', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('username')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'petugas']);
            $table->timestamps();
        });

        // PENYEWA
        Schema::create('penyewa', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('username')->unique();
            $table->string('password');
            $table->string('noHp')->nullable(); // dikurangi underscore
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        // MASTER
        Schema::create('merk', function (Blueprint $table) {
            $table->id();
            $table->string('namaMerk');
            $table->timestamps();
        });

        Schema::create('kondisi', function (Blueprint $table) {
            $table->id();
            $table->string('namaKondisi');
            $table->timestamps();
        });

        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('namaKategori');
            $table->timestamps();
        });

        // ALAT
        Schema::create('alat', function (Blueprint $table) {
            $table->id();
            $table->string('namaAlat');
            $table->foreignId('merkId')->constrained('merk')->cascadeOnDelete();
            $table->foreignId('kondisiId')->constrained('kondisi')->cascadeOnDelete();
            $table->foreignId('kategoriId')->constrained('kategori')->cascadeOnDelete();
            $table->integer('stok')->default(0);
            $table->integer('hargaSewa');
            $table->timestamps();
        });

        // DENDA
        Schema::create('denda', function (Blueprint $table) {
            $table->id();
            $table->string('jenisDenda');
            $table->integer('nominal');
            $table->timestamps();
        });

        // PEMESANAN
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userId')->constrained('user')->cascadeOnDelete();
            $table->foreignId('penyewaId')->constrained('penyewa')->cascadeOnDelete();
            $table->date('tanggalPesan');
            $table->date('tanggalKembali');
            $table->enum('status', ['pending', 'dipinjam', 'selesai']);
            $table->timestamps();
        });

        // DETAIL
        Schema::create('detailPemesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesananId')->constrained('pemesanan')->cascadeOnDelete();
            $table->foreignId('alatId')->constrained('alat')->cascadeOnDelete();
            $table->foreignId('dendaId')->nullable()->constrained('denda')->nullOnDelete();
            $table->integer('jumlah');
            $table->integer('subtotal');
            $table->timestamps();
        });

        // ARTIKEL
        Schema::create('artikel', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('isi');
            $table->string('gambar')->nullable();
            $table->foreignId('userId')->constrained('user')->cascadeOnDelete();
            $table->timestamps();
        });

        // KOMENTAR
        Schema::create('komentar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artikelId')->constrained('artikel')->cascadeOnDelete();
            $table->foreignId('penyewaId')->constrained('penyewa')->cascadeOnDelete();
            $table->text('isiKomentar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('komentar');
        Schema::dropIfExists('artikel');
        Schema::dropIfExists('detailPemesanan');
        Schema::dropIfExists('pemesanan');
        Schema::dropIfExists('denda');
        Schema::dropIfExists('alat');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('kondisi');
        Schema::dropIfExists('merk');
        Schema::dropIfExists('penyewa');
        Schema::dropIfExists('user');
    }
};