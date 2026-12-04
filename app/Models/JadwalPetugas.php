<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPetugas extends Model
{
    use HasFactory;

    protected $table = 'jadwalPetugas';

    protected $fillable = [
        'userId',
        'hari',
        'jamMulai',
        'jamSelesai',
        'status',
    ];

    // Relasi ke petugas
    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }

    // Relasi ke janji temu
    public function janjiTemu()
    {
        return $this->hasMany(JanjiTemu::class, 'jadwalPetugasId');
    }
}
