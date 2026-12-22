<?php

namespace App\Contracts;

/**
 * Kontrak generator kode pengambilan unik (contoh: SB-4821).
 * Menerapkan prinsip Abstraksi & Polimorfisme dalam PBO.
 */
interface KodePengambilanGeneratorInterface
{
    public function generate(): string;
}
