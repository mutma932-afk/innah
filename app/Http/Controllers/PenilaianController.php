<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePenilaianRequest;
use App\Models\Pemesanan;
use App\Models\Penilaian;
use Illuminate\Http\RedirectResponse;

class PenilaianController extends Controller
{
    public function store(StorePenilaianRequest $request, Pemesanan $pemesanan): RedirectResponse
    {
        if ($pemesanan->status !== Pemesanan::STATUS_DIAMBIL) {
            return back()->with('error', 'Penilaian hanya dapat diberikan setelah pesanan diambil.');
        }

        if ($pemesanan->penilaian()->exists()) {
            return back()->with('error', 'Pemesanan ini sudah pernah diberi penilaian.');
        }

        Penilaian::create([
            'pemesanan_id' => $pemesanan->id,
            'rating' => (int) $request->validated('rating'),
            'komentar' => $request->validated('komentar'),
        ]);

        return back()->with('success', 'Terima kasih! Penilaian Anda telah tersimpan.');
    }
}
