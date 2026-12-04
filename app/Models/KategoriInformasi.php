<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriInformasi extends Model
{
    protected $table = 'kategoriInformasi';

    protected $primaryKey = 'id';

    protected $fillable = [
        'namaKategori',
        'slug',
        'deskripsi',
        'status',
    ];

    public function informasi(): HasMany
    {
        return $this->hasMany(
            Informasi::class,
            'kategoriInformasiId',
            'id'
        );
    }
}
