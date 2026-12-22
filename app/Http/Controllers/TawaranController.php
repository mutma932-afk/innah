<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTawaranRequest;
use App\Http\Requests\UpdateTawaranRequest;
use App\Models\Penilaian;
use App\Models\Tawaran;
use App\Services\TawaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TawaranController extends Controller
{
    public function __construct(
        private readonly TawaranService $tawaranService
    ) {}

    public function index(Request $request): View
    {
        $filter = $request->only(['q', 'status', 'urut']);
        $tawaranList = $this->tawaranService->daftarTawaran($filter);
        $promoPasif = $this->tawaranService->promoPasif();

        return view('tawaran.index', [
            'tawaranList' => $tawaranList,
            'promoPasif' => $promoPasif,
            'filter' => [
                'q' => $filter['q'] ?? '',
                'status' => $filter['status'] ?? 'aktif',
                'urut' => $filter['urut'] ?? 'sisa_waktu',
            ],
            'supportJarak' => Tawaran::supportsOptionalJarak(),
        ]);
    }

    public function create(): View
    {
        return view('tawaran.create', [
            'supportFoto' => Tawaran::supportsOptionalFoto(),
            'supportJarak' => Tawaran::supportsOptionalJarak(),
        ]);
    }

    public function store(StoreTawaranRequest $request): RedirectResponse
    {
        $tawaran = $this->tawaranService->buatTawaran(
            $request->validated(),
            $request->file('foto')
        );

        return redirect()
            ->route('tawaran.show', $tawaran)
            ->with('success', 'Tawaran makanan surplus berhasil dipublikasikan!');
    }

    public function show(Tawaran $tawaran): View
    {
        $this->tawaranService->sinkronkanStatusKedaluwarsa();
        $tawaran->refresh();

        $ulasan = Penilaian::with('pemesanan')
            ->whereHas('pemesanan', fn ($q) => $q->where('tawaran_id', $tawaran->id))
            ->orderBy('dibuat_pada', 'desc')
            ->get();

        $rataRating = $ulasan->count() > 0 ? round($ulasan->avg('rating'), 1) : null;

        return view('tawaran.show', [
            'tawaran' => $tawaran,
            'ulasan' => $ulasan,
            'rataRating' => $rataRating,
        ]);
    }

    public function edit(Tawaran $tawaran): View
    {
        return view('tawaran.edit', [
            'tawaran' => $tawaran,
            'supportFoto' => Tawaran::supportsOptionalFoto(),
            'supportJarak' => Tawaran::supportsOptionalJarak(),
        ]);
    }

    public function update(UpdateTawaranRequest $request, Tawaran $tawaran): RedirectResponse
    {
        $this->tawaranService->perbaruiTawaran(
            $tawaran,
            $request->validated(),
            $request->file('foto')
        );

        return redirect()
            ->route('tawaran.show', $tawaran)
            ->with('success', 'Data tawaran berhasil diperbarui.');
    }

    public function tandaiKedaluwarsa(Tawaran $tawaran): RedirectResponse
    {
        $this->tawaranService->tandaiKedaluwarsa($tawaran);

        return back()->with('success', 'Tawaran ditandai kedaluwarsa dan tidak lagi dapat dipesan.');
    }

    public function destroy(Tawaran $tawaran): RedirectResponse
    {
        $this->tawaranService->hapusTawaran($tawaran);

        return redirect()
            ->route('dashboard.penjual')
            ->with('success', 'Tawaran berhasil dihapus.');
    }
}
