<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FAQ extends Model
{
    protected $table = 'faq';

    protected $primaryKey = 'id';

    protected $fillable = [
        'userId',
        'pertanyaan',
        'jawaban',
        'urutan',
        'status',
    ];

    /**
     * Relasi FAQ dengan User pembuat FAQ.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }
}
