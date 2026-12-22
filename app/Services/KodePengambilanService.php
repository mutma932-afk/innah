<?php

namespace App\Services;

use App\Contracts\KodePengambilanGeneratorInterface;
use App\Models\Pemesanan;
use RuntimeException;

/**
 * Menghasilkan kode pengambilan unik berformat SB-XXXX (contoh: SB-4821).
 */
class KodePengambilanService implements KodePengambilanGeneratorInterface
{
    public function generate(): string
    {
        for ($percobaan = 0; $percobaan < 50; $percobaan++) {
            $angka = random_int(1000, 9999);
            $kode = "SB-{$angka}";

            if (! Pemesanan::where('kode_pengambilan', $kode)->exists()) {
                return $kode;
            }
        }

        // Fallback alfanumerik bila kombinasi 4 digit padat (tetap <= 10 karakter)
        $karakter = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $kode = "SB-{$karakter}";

        if (Pemesanan::where('kode_pengambilan', $kode)->exists()) {
            throw new RuntimeException('Gagal membuat kode pengambilan unik. Silakan coba kembali.');
        }

        return $kode;
    }
}
