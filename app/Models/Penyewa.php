<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penyewa extends Authenticatable
{
    use HasFactory;

    protected $table = 'penyewa';

    protected $fillable = [
        'nama',
        'username',
        'password',
        'noHp',
        'alamat'
    ];

    protected $hidden = [
        'password'
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function getAuthIdentifierName()
    {
        return 'username';
    }
}