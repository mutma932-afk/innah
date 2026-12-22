<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_rekap_dampak');

        DB::statement("
            CREATE VIEW v_rekap_dampak AS
            SELECT
                COUNT(DISTINCT t.id) AS total_tawaran,
                COALESCE(SUM(p.jumlah_porsi), 0) AS total_porsi_terselamatkan,
                COALESCE(SUM(p.jumlah_porsi * t.harga_surplus), 0) AS total_nilai_transaksi
            FROM tawaran t
            LEFT JOIN pemesanan p ON p.tawaran_id = t.id AND p.status = 'diambil'
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_rekap_dampak');
    }
};
