<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User; // ✅ PENTING

class Artikel extends Model
{
    use HasFactory;

    protected $table = 'artikel';

    protected $fillable = [
        'judul',
        'isi',
        'gambar',
        'userId',
    ];

    // ✅ RELASI INI WAJIB ADA
    public function user()
    {
        return $this->belongsTo(ModelUser::class, 'userId');
    }
}