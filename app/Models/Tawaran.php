<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

/**
 * Model Tawaran merepresentasikan makanan surplus yang diunggah penjual.
 * Memenuhi enkapsulasi aturan stok dan harga sesuai skema SQL SisaBagi.
 */
class Tawaran extends Model
{
    protected $table = 'tawaran';

    public $timestamps = false;

    public const STATUS_AKTIF = 'aktif';

    public const STATUS_HABIS = 'habis';

    public const STATUS_KEDALUWARSA = 'kedaluwarsa';

    protected $fillable = [
        'nama_penjual',
        'lokasi',
        'nama_makanan',
        'deskripsi',
        'harga_asli',
        'harga_surplus',
        'jumlah_porsi',
        'sisa_porsi',
        'batas_waktu',
        'status',
        'foto',
        'estimasi_jarak_m',
    ];

    protected function casts(): array
    {
        return [
            'harga_asli' => 'decimal:2',
            'harga_surplus' => 'decimal:2',
            'jumlah_porsi' => 'integer',
            'sisa_porsi' => 'integer',
            'batas_waktu' => 'datetime',
            'dibuat_pada' => 'datetime',
            'estimasi_jarak_m' => 'integer',
        ];
    }

    public static function supportsOptionalFoto(): bool
    {
        return Schema::hasColumn('tawaran', 'foto');
    }

    public static function supportsOptionalJarak(): bool
    {
        return Schema::hasColumn('tawaran', 'estimasi_jarak_m');
    }

    // Relasi Eloquent
    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'tawaran_id');
    }

    // Query Scopes
    public function scopeAktifTersedia(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AKTIF)
            ->where('sisa_porsi', '>', 0)
            ->where('batas_waktu', '>', Carbon::now());
    }

    // Accessors / Properti Terhitung
    public function getHematPerPorsiAttribute(): float
    {
        return max(0, (float) $this->harga_asli - (float) $this->harga_surplus);
    }

    public function getPersentaseDiskonAttribute(): int
    {
        $asli = (float) $this->harga_asli;
        if ($asli <= 0) {
            return 0;
        }

        return (int) round((($asli - (float) $this->harga_surplus) / $asli) * 100);
    }

    public function getIsKedaluwarsaAttribute(): bool
    {
        return $this->status === self::STATUS_KEDALUWARSA
            || ($this->batas_waktu && $this->batas_waktu->isPast());
    }

    public function getBisaDipesanAttribute(): bool
    {
        return $this->status === self::STATUS_AKTIF
            && $this->sisa_porsi > 0
            && $this->batas_waktu
            && $this->batas_waktu->isFuture();
    }

    public function getSisaWaktuMenitAttribute(): int
    {
        if (! $this->batas_waktu || $this->batas_waktu->isPast()) {
            return 0;
        }

        return (int) Carbon::now()->diffInMinutes($this->batas_waktu, false);
    }

    public function getSisaWaktuTeksAttribute(): string
    {
        $menit = $this->sisa_waktu_menit;
        if ($menit <= 0) {
            return 'Waktu habis';
        }
        $jam = intdiv($menit, 60);
        $sisaMenit = $menit % 60;

        if ($jam > 0) {
            return $sisaMenit > 0 ? "{$jam} jam {$sisaMenit} mnt lagi" : "{$jam} jam lagi";
        }

        return "{$sisaMenit} menit lagi";
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (! isset($this->attributes['foto']) || empty($this->attributes['foto'])) {
            return null;
        }

        return asset('storage/'.$this->attributes['foto']);
    }

    // Perilaku domain (enkapsulasi mutasi stok)
    public function kurangiStok(int $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah porsi pesanan harus lebih dari 0.');
        }
        if ($jumlah > $this->sisa_porsi) {
            throw new InvalidArgumentException("Stok tidak mencukupi. Tersisa {$this->sisa_porsi} porsi.");
        }

        $this->sisa_porsi -= $jumlah;
        if ($this->sisa_porsi === 0) {
            $this->status = self::STATUS_HABIS;
        }
        $this->save();
    }

    public function kembalikanStok(int $jumlah): void
    {
        if ($jumlah <= 0) {
            return;
        }

        $this->sisa_porsi = min($this->jumlah_porsi, $this->sisa_porsi + $jumlah);
        if ($this->status === self::STATUS_HABIS && $this->sisa_porsi > 0 && $this->batas_waktu->isFuture()) {
            $this->status = self::STATUS_AKTIF;
        }
        $this->save();
    }
}
