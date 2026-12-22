<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tawaran')) {
            return;
        }

        Schema::create('tawaran', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama_penjual', 100);
            $table->string('lokasi', 150);
            $table->string('nama_makanan', 100);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_asli', 10, 2);
            $table->decimal('harga_surplus', 10, 2);
            $table->integer('jumlah_porsi');
            $table->integer('sisa_porsi');
            $table->dateTime('batas_waktu');
            $table->enum('status', ['aktif', 'habis', 'kedaluwarsa'])->default('aktif');
            $table->timestamp('dibuat_pada')->useCurrent();
        });

        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE tawaran ADD CONSTRAINT chk_tawaran_harga CHECK (harga_surplus <= harga_asli)');
            DB::statement('ALTER TABLE tawaran ADD CONSTRAINT chk_tawaran_porsi CHECK (sisa_porsi >= 0 AND sisa_porsi <= jumlah_porsi)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tawaran');
    }
};
