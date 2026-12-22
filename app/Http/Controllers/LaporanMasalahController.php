<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaporanMasalahRequest;
use App\Models\LaporanMasalah;
use App\Models\Pemesanan;
use Illuminate\Http\RedirectResponse;

class LaporanMasalahController extends Controller
{
    public function store(StoreLaporanMasalahRequest $request, Pemesanan $pemesanan): RedirectResponse
    {
        LaporanMasalah::create([
            'pemesanan_id' => $pemesanan->id,
            'jenis' => $request->validated('jenis'),
            'deskripsi' => $request->validated('deskripsi'),
            'status' => LaporanMasalah::STATUS_BARU,
        ]);

        return back()->with('success', 'Laporan masalah berhasil dikirim dan akan segera ditindaklanjuti admin.');
    }
}
