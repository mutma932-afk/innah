<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model read-only yang memetakan SQL View `v_rekap_dampak` dari sisabagi_schema.sql.
 */
class RekapDampak extends Model
{
    protected $table = 'v_rekap_dampak';

    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = null;

    protected function casts(): array
    {
        return [
            'total_tawaran' => 'integer',
            'total_porsi_terselamatkan' => 'integer',
            'total_nilai_transaksi' => 'decimal:2',
        ];
    }
}
