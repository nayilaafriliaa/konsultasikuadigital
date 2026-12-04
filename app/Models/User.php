<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'user';

    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
        'role',
        'status',
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relasi ke jadwal petugas
    public function jadwalPetugas()
    {
        return $this->hasMany(JadwalPetugas::class, 'userId');
    }

    // Relasi ke konsultasi
    public function konsultasi()
    {
        return $this->hasMany(Konsultasi::class, 'userId');
    }

    // Relasi ke pesan konsultasi
    public function pesanKonsultasi()
    {
        return $this->hasMany(PesanKonsultasi::class, 'userId');
    }

    // Relasi ke janji temu
    public function janjiTemu()
    {
        return $this->hasMany(JanjiTemu::class, 'userId');
    }

    // Relasi ke informasi
    public function informasi()
    {
        return $this->hasMany(Informasi::class, 'userId');
    }

    // Relasi ke FAQ
    public function faq()
    {
        return $this->hasMany(Faq::class, 'userId');
    }

    // Relasi ke knowledge base
    public function knowledgeBase()
    {
        return $this->hasMany(KnowledgeBase::class, 'userId');
    }

    // Relasi ke notifikasi
    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'userId');
    }

    // Relasi ke riwayat login
    public function loginHistory()
    {
        return $this->hasMany(LoginHistory::class, 'userId');
    }
}
