<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Masyarakat extends Authenticatable
{
    use Notifiable;

    protected $table = 'masyarakat';

    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
        'status',
        'noHp',
        'alamat',
        'foto',
        'approvedAt',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'approvedAt' => 'datetime',
        ];
    }
}