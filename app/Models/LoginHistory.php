<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginHistory extends Model
{
    use HasFactory;

    protected $table = 'loginHistory';

    protected $fillable = [
        'userId',
        'masyarakatId',
        'ipAddress',
        'userAgent',
        'loginAt',
        'logoutAt',
    ];

    protected function casts(): array
    {
        return [
            'loginAt' => 'datetime',
            'logoutAt' => 'datetime',
        ];
    }

    // Relasi ke user internal
    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }

    // Relasi ke masyarakat
    public function masyarakat()
    {
        return $this->belongsTo(Masyarakat::class, 'masyarakatId');
    }
}
