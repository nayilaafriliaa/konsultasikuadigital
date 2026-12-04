<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesanKonsultasi extends Model
{
    protected $table = 'pesanKonsultasi';

    protected $primaryKey = 'id';

    protected $fillable = [
        'konsultasiId',
        'userId',
        'masyarakatId',
        'pengirim',
        'pesan',
        'fileAudio',
        'dibacaAt',
    ];

    protected $casts = [
        'dibacaAt' => 'datetime',
    ];

    // Konsultasi tempat pesan dikirim
    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(Konsultasi::class, 'konsultasiId', 'id');
    }

    // Petugas pengirim pesan
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }

    // Masyarakat pengirim pesan
    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(Masyarakat::class, 'masyarakatId', 'id');
    }
}
