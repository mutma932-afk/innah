<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('penilaian')) {
            return;
        }

        Schema::create('penilaian', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('pemesanan_id')->unique();
            $table->tinyInteger('rating');
            $table->text('komentar')->nullable();
            $table->timestamp('dibuat_pada')->useCurrent();

            $table->foreign('pemesanan_id')
                ->references('id')
                ->on('pemesanan')
                ->onDelete('cascade');
        });

        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE penilaian ADD CONSTRAINT chk_penilaian_rating CHECK (rating BETWEEN 1 AND 5)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};
