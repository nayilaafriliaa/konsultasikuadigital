<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomentarInformasi extends Model
{
    protected $table = 'komentarInformasi';

    protected $fillable = [
        'informasiId',
        'masyarakatId',
        'komentar',
        'status',
    ];

    public function informasi()
    {
        return $this->belongsTo(
            Informasi::class,
            'informasiId'
        );
    }

    public function masyarakat()
    {
        return $this->belongsTo(
            Masyarakat::class,
            'masyarakatId'
        );
    }
}
