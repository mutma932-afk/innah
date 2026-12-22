<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePemesananRequest;
use App\Models\Pemesanan;
use App\Models\Tawaran;
use App\Services\PemesananService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class PemesananController extends Controller
{
    public function __construct(
        private readonly PemesananService $pemesananService
    ) {}

    public function store(StorePemesananRequest $request, Tawaran $tawaran): RedirectResponse
    {
        try {
            $pemesanan = $this->pemesananService->buatPemesanan(
                $tawaran->id,
                $request->validated('nama_pemesan'),
                (int) $request->validated('jumlah_porsi')
            );
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('pemesanan.show', $pemesanan->kode_pengambilan)
            ->with('success', "Pesanan berhasil! Simpan kode pengambilan Anda: {$pemesanan->kode_pengambilan}");
    }

    public function show(string $kode): View
    {
        $pemesanan = $this->pemesananService->cariBerdasarkanKode($kode);
        abort_if(! $pemesanan, 404, 'Kode pengambilan tidak ditemukan.');

        return view('pemesanan.show', [
            'pemesanan' => $pemesanan,
        ]);
    }

    public function cekForm(): View
    {
        $recent = Pemesanan::with('tawaran')
            ->orderBy('waktu_pesan', 'desc')
            ->limit(6)
            ->get();

        return view('pemesanan.cek', [
            'pesananTerbaru' => $recent,
        ]);
    }

    public function cekSubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_pengambilan' => ['required', 'string', 'max:10'],
        ]);

        $kode = strtoupper(trim($validated['kode_pengambilan']));
        $pemesanan = $this->pemesananService->cariBerdasarkanKode($kode);

        if (! $pemesanan) {
            return back()->withInput()->with('error', "Kode pengambilan '{$kode}' tidak ditemukan.");
        }

        return redirect()->route('pemesanan.show', $pemesanan->kode_pengambilan);
    }

    public function tandaiDiambil(Pemesanan $pemesanan): RedirectResponse
    {
        try {
            $this->pemesananService->tandaiDiambil($pemesanan);
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Pesanan {$pemesanan->kode_pengambilan} telah ditandai diambil!");
    }

    public function batalkan(Pemesanan $pemesanan): RedirectResponse
    {
        try {
            $this->pemesananService->batalkan($pemesanan);
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Pesanan {$pemesanan->kode_pengambilan} dibatalkan dan stok dikembalikan.");
    }
}
