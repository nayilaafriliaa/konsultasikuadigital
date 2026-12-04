<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';

    protected $primaryKey = 'id';

    protected $fillable = [
        'masyarakatId',
        'userId',
        'kodeKonsultasi',
        'judul',
        'kategori',
        'status',
        'tanggalMulai',
        'tanggalSelesai',
    ];

    protected $casts = [
        'tanggalMulai' => 'datetime',
        'tanggalSelesai' => 'datetime',
    ];

    // Pemilik konsultasi
    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(Masyarakat::class, 'masyarakatId', 'id');
    }

    // Petugas yang menangani konsultasi
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }

    // Seluruh pesan dalam konsultasi
    public function pesan(): HasMany
    {
        return $this->hasMany(PesanKonsultasi::class, 'konsultasiId', 'id')
            ->orderBy('created_at', 'asc');
    }

    // Pesan terakhir
    public function pesanTerakhir(): HasMany
    {
        return $this->hasMany(PesanKonsultasi::class, 'konsultasiId', 'id')
            ->latest();
    }
}
