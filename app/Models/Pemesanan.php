<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    // Menentukan kolom yang bisa diisi (fillable)
    protected $fillable = [
        'penyewa_id',
        'alat_id',
        'tanggal_pesan',
        'tanggal_kembali',
        'status',   // Tambahkan kolom status jika diperlukan
        'total_harga',  // Jika ada kolom total_harga
    ];

    /**
     * Relasi antara Pemesanan dan Penyewa
     */
    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class, 'penyewa_id');  // Menghubungkan dengan model Penyewa
    }

    /**
     * Relasi antara Pemesanan dan Alat
     */
    public function alat()
    {
        return $this->belongsTo(Alat::class, 'alat_id');  // Menghubungkan dengan model Alat
    }
}