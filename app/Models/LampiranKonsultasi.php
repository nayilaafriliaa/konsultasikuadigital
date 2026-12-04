<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LampiranKonsultasi extends Model
{
    use HasFactory;

    protected $table = 'lampiranKonsultasi';

    protected $fillable = [
        'konsultasiId',
        'pesanKonsultasiId',
        'namaFile',
        'pathFile',
        'jenisFile',
        'ukuranFile',
    ];

    // Relasi ke konsultasi
    public function konsultasi()
    {
        return $this->belongsTo(Konsultasi::class, 'konsultasiId');
    }

    // Relasi ke pesan konsultasi
    public function pesanKonsultasi()
    {
        return $this->belongsTo(PesanKonsultasi::class, 'pesanKonsultasiId');
    }
}
