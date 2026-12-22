<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('laporan_masalah')) {
            return;
        }

        Schema::create('laporan_masalah', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('pemesanan_id');
            $table->enum('jenis', ['keamanan_pangan', 'tidak_sesuai', 'lainnya']);
            $table->text('deskripsi');
            $table->enum('status', ['baru', 'diproses', 'selesai'])->default('baru');
            $table->timestamp('dibuat_pada')->useCurrent();

            $table->foreign('pemesanan_id')
                ->references('id')
                ->on('pemesanan')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_masalah');
    }
};
