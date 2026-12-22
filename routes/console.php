<?php

use Illuminate\Support\Facades\Schedule;

// Penjadwalan opsional agar tawaran melewati batas waktu otomatis menjadi kedaluwarsa.
Schedule::command('sisabagi:update-kedaluwarsa')->everyFiveMinutes();
