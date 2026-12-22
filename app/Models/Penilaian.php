<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Penilaian kualitas & kebersihan (maksimal 1 penilaian per pemesanan).
 */
class Penilaian extends Model
{
    protected $table = 'penilaian';

    public $timestamps = false;

    protected $fillable = [
        'pemesanan_id',
        'rating',
        'komentar',
    ];

    protected function casts(): array
    {
        return [
            'pemesanan_id' => 'integer',
            'rating' => 'integer',
            'dibuat_pada' => 'datetime',
        ];
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id');
    }
}
