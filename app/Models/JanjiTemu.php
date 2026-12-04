<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JanjiTemu extends Model
{
    protected $table = 'janjiTemu';

    protected $primaryKey = 'id';

    protected $fillable = [
        'masyarakatId',
        'userId',
        'jadwalPetugasId',
        'kodeJanji',
        'tanggal',
        'jamMulai',
        'jamSelesai',
        'keperluan',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(Masyarakat::class, 'masyarakatId', 'id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }

    public function jadwalPetugas(): BelongsTo
    {
        return $this->belongsTo(JadwalPetugas::class, 'jadwalPetugasId', 'id');
    }
}
