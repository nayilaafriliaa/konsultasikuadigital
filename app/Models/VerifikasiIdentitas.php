<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerifikasiIdentitas extends Model
{
    protected $table = 'verifikasiIdentitas';

    protected $primaryKey = 'id';

    protected $fillable = [
        'masyarakatId',
        'fotoKtp',
        'nik',
        'namaKtp',
        'tempatLahir',
        'tanggalLahir',
        'jenisKelamin',
        'golDarah',
        'alamatKtp',
        'rtRw',
        'kelDesa',
        'kecamatan',
        'kabupatenKota',
        'provinsi',
        'agama',
        'statusPerkawinan',
        'pekerjaan',
        'kewarganegaraan',
        'berlakuHingga',
        'status',
        'catatan',
        'diverifikasiAt',
    ];

    protected function casts(): array
    {
        return [
            'masyarakatId' => 'integer',
            'tanggalLahir' => 'date',
            'diverifikasiAt' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE MASYARAKAT
    |--------------------------------------------------------------------------
    */

    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(
            Masyarakat::class,
            'masyarakatId',
            'id'
        );
    }
}
