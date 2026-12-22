<?php

namespace App\Console\Commands;

use App\Services\TawaranService;
use Illuminate\Console\Command;

class TandaiTawaranKedaluwarsa extends Command
{
    protected $signature = 'sisabagi:update-kedaluwarsa';

    protected $description = 'Mengubah status tawaran aktif yang melewati batas waktu menjadi kedaluwarsa';

    public function handle(TawaranService $tawaranService): int
    {
        $jumlah = $tawaranService->sinkronkanStatusKedaluwarsa();
        $this->info("Selesai. {$jumlah} tawaran ditandai kedaluwarsa.");

        return self::SUCCESS;
    }
}
