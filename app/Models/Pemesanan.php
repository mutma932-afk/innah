<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Model Pemesanan merepresentasikan reservasi makanan surplus oleh mahasiswa
 * menggunakan kode pengambilan unik (contoh: SB-4821) untuk self pickup.
 */
class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    public $timestamps = false;

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DIAMBIL = 'diambil';

    public const STATUS_DIBATALKAN = 'dibatalkan';

    protected $fillable = [
        'tawaran_id',
        'nama_pemesan',
        'jumlah_porsi',
        'kode_pengambilan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tawaran_id' => 'integer',
            'jumlah_porsi' => 'integer',
            'waktu_pesan' => 'datetime',
        ];
    }

    public function tawaran(): BelongsTo
    {
        return $this->belongsTo(Tawaran::class, 'tawaran_id');
    }

    public function penilaian(): HasOne
    {
        return $this->hasOne(Penilaian::class, 'pemesanan_id');
    }

    public function laporanMasalah(): HasMany
    {
        return $this->hasMany(LaporanMasalah::class, 'pemesanan_id');
    }

    public function getTotalHargaAttribute(): float
    {
        if (! $this->tawaran) {
            return 0;
        }

        return $this->jumlah_porsi * (float) $this->tawaran->harga_surplus;
    }

    public function getTotalHematAttribute(): float
    {
        if (! $this->tawaran) {
            return 0;
        }

        return $this->jumlah_porsi * $this->tawaran->hemat_per_porsi;
    }

    public function getBisaDinilaiAttribute(): bool
    {
        return $this->status === self::STATUS_DIAMBIL && ! $this->penilaian()->exists();
    }

    public function getBisaDibatalkanAttribute(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    public function getBisaDitandaiDiambilAttribute(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }
}
