<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model LaporanMasalah untuk keluhan keamanan pangan, ketidaksesuaian, dll.
 */
class LaporanMasalah extends Model
{
    protected $table = 'laporan_masalah';

    public $timestamps = false;

    public const JENIS_KEAMANAN_PANGAN = 'keamanan_pangan';

    public const JENIS_TIDAK_SESUAI = 'tidak_sesuai';

    public const JENIS_LAINNYA = 'lainnya';

    public const STATUS_BARU = 'baru';

    public const STATUS_DIPROSES = 'diproses';

    public const STATUS_SELESAI = 'selesai';

    public const DAFTAR_JENIS = [
        self::JENIS_KEAMANAN_PANGAN => 'Keamanan Pangan',
        self::JENIS_TIDAK_SESUAI => 'Tidak Sesuai Deskripsi',
        self::JENIS_LAINNYA => 'Lainnya',
    ];

    public const DAFTAR_STATUS = [
        self::STATUS_BARU => 'Baru',
        self::STATUS_DIPROSES => 'Diproses',
        self::STATUS_SELESAI => 'Selesai',
    ];

    protected $fillable = [
        'pemesanan_id',
        'jenis',
        'deskripsi',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'pemesanan_id' => 'integer',
            'dibuat_pada' => 'datetime',
        ];
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id');
    }

    public function getJenisLabelAttribute(): string
    {
        return self::DAFTAR_JENIS[$this->jenis] ?? ucfirst(str_replace('_', ' ', $this->jenis));
    }

    public function getStatusLabelAttribute(): string
    {
        return self::DAFTAR_STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function getIsPrioritasKeamananPanganAttribute(): bool
    {
        return $this->jenis === self::JENIS_KEAMANAN_PANGAN;
    }
}
