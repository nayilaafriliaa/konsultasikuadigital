<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $primaryKey = 'id';

    protected $fillable = [
        'masyarakatId',
        'userId',
        'judul',
        'pesan',
        'link',
        'jenis',
        'dibacaAt',
    ];

    protected $casts = [
        'dibacaAt' => 'datetime',
    ];

    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(
            Masyarakat::class,
            'masyarakatId',
            'id'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'userId',
            'id'
        );
    }

    public function scopeBelumDibaca($query)
    {
        return $query->whereNull('dibacaAt');
    }
}
