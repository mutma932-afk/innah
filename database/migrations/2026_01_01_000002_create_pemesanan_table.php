<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pemesanan')) {
            return;
        }

        Schema::create('pemesanan', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('tawaran_id');
            $table->string('nama_pemesan', 100);
            $table->integer('jumlah_porsi');
            $table->string('kode_pengambilan', 10)->unique();
            $table->enum('status', ['menunggu', 'diambil', 'dibatalkan'])->default('menunggu');
            $table->timestamp('waktu_pesan')->useCurrent();

            $table->foreign('tawaran_id')
                ->references('id')
                ->on('tawaran')
                ->onDelete('cascade');
        });

        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE pemesanan ADD CONSTRAINT chk_pemesanan_porsi CHECK (jumlah_porsi > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
