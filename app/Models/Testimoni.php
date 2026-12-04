<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimoni extends Model
{
    protected $table = 'testimoni';

    protected $fillable = [
        'masyarakatId',
        'rating',
        'isi',
        'status',
    ];

    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(
            Masyarakat::class,
            'masyarakatId',
            'id'
        );
    }
}
