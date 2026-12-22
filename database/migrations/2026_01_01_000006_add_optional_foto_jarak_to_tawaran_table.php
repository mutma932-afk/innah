<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration opsional untuk fitur PDF bagian 3.2:
 * upload foto makanan & pengurutan berdasarkan estimasi jarak dari kampus.
 * Aplikasi tetap berjalan aman meskipun hanya mengimpor sisabagi_schema.sql tanpa migration ini.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tawaran', function (Blueprint $table) {
            if (! Schema::hasColumn('tawaran', 'foto')) {
                $table->string('foto', 255)->nullable()->after('deskripsi');
            }
            if (! Schema::hasColumn('tawaran', 'estimasi_jarak_m')) {
                $table->unsignedInteger('estimasi_jarak_m')->nullable()->after('lokasi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tawaran', function (Blueprint $table) {
            if (Schema::hasColumn('tawaran', 'foto')) {
                $table->dropColumn('foto');
            }
            if (Schema::hasColumn('tawaran', 'estimasi_jarak_m')) {
                $table->dropColumn('estimasi_jarak_m');
            }
        });
    }
};
