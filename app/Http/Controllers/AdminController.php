<?php

namespace App\Http\Controllers;

use App\Models\LaporanMasalah;
use App\Models\Tawaran;
use App\Services\AdminService;
use App\Services\TawaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct(
        private readonly AdminService $adminService,
        private readonly TawaranService $tawaranService
    ) {}

    public function index(Request $request): View
    {
        $data = $this->adminService->dataPanelAdmin(
            $request->query('status'),
            $request->query('jenis')
        );

        return view('admin.index', $data);
    }

    public function updateStatusLaporan(Request $request, LaporanMasalah $laporan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(LaporanMasalah::DAFTAR_STATUS))],
        ]);

        $this->adminService->ubahStatusLaporan($laporan, $validated['status']);

        return back()->with('success', "Status laporan #{$laporan->id} diubah menjadi {$laporan->status_label}.");
    }

    public function nonaktifkanTawaran(Tawaran $tawaran): RedirectResponse
    {
        $this->tawaranService->tandaiKedaluwarsa($tawaran);

        return back()->with('success', "Tawaran '{$tawaran->nama_makanan}' telah dinonaktifkan oleh admin.");
    }
}
