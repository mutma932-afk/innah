<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Kelas abstrak induk bagi service domain SisaBagi (Inheritance).
 */
abstract class BaseService
{
    protected function jalankanDalamTransaksi(callable $callback): mixed
    {
        return DB::transaction($callback);
    }
}
