<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Informasi extends Model
{
    protected $table = 'informasi';

    protected $primaryKey = 'id';

    protected $fillable = [
        'userId',
        'kategoriInformasiId',
        'judul',
        'slug',
        'ringkasan',
        'isi',
        'gambar',
        'status',
        'diterbitkanAt',
    ];

    protected $casts = [
        'diterbitkanAt' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi ke User (Admin/Petugas)
    |--------------------------------------------------------------------------
    */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi ke Kategori Informasi
    |--------------------------------------------------------------------------
    */
    public function kategoriInformasi(): BelongsTo
    {
        return $this->belongsTo(
            KategoriInformasi::class,
            'kategoriInformasiId',
            'id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi ke Komentar Informasi
    |--------------------------------------------------------------------------
    */
    public function komentarInformasi(): HasMany
    {
        return $this->hasMany(
            KomentarInformasi::class,
            'informasiId',
            'id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Komentar yang Sudah Diterbitkan
    |--------------------------------------------------------------------------
    */
    public function komentarDiterbitkan(): HasMany
    {
        return $this->hasMany(
            KomentarInformasi::class,
            'informasiId',
            'id'
        )->where('status', 'diterbitkan');
    }

    /*
    |--------------------------------------------------------------------------
    | Scope Informasi yang Sudah Diterbitkan
    |--------------------------------------------------------------------------
    */
    public function scopeDiterbitkan($query)
    {
        return $query->where('status', 'diterbitkan')
            ->where(function ($q) {
                $q->whereNull('diterbitkanAt')
                    ->orWhere('diterbitkanAt', '<=', now());
            });
    }

    /*
    |--------------------------------------------------------------------------
    | Scope Pencarian Informasi
    |--------------------------------------------------------------------------
    */
    public function scopeCari($query, $keyword)
    {
        if (!$keyword) {
            return $query;
        }

        return $query->where(function ($q) use ($keyword) {
            $q->where('judul', 'like', "%{$keyword}%")
                ->orWhere('ringkasan', 'like', "%{$keyword}%")
                ->orWhere('isi', 'like', "%{$keyword}%");
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Accessor URL Gambar
    |--------------------------------------------------------------------------
    */
    public function getUrlGambarAttribute(): ?string
    {
        return $this->gambar
            ? asset('storage/' . $this->gambar)
            : null;
    }

    /*
    |--------------------------------------------------------------------------
    | Accessor Status Publikasi
    |--------------------------------------------------------------------------
    */
    public function getLabelStatusAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'diterbitkan' => 'Diterbitkan',
            default => 'Tidak diketahui',
        };
    }
}
