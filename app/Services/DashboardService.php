<?php

namespace App\Services;

use App\Models\LaporanMasalah;
use App\Models\Pemesanan;
use App\Models\Penilaian;
use App\Models\RekapDampak;
use App\Models\Tawaran;
use Illuminate\Support\Collection;

/**
 * Service agregasi Dasbor Penjual (porsi terjual, sisa, pendapatan, jam surplus)
 * dan Dasbor Dampak Kampus (membaca SQL View `v_rekap_dampak`).
 */
class DashboardService extends BaseService
{
    public function __construct(
        private readonly TawaranService $tawaranService
    ) {}

    public function dataDasborPenjual(?string $namaPenjual = null): array
    {
        $this->tawaranService->sinkronkanStatusKedaluwarsa();

        $daftarPenjual = Tawaran::query()
            ->select('nama_penjual')
            ->distinct()
            ->orderBy('nama_penjual')
            ->pluck('nama_penjual');

        $tawaranQuery = Tawaran::query()
            ->with(['pemesanan' => fn ($q) => $q->orderBy('waktu_pesan', 'desc')])
            ->orderBy('dibuat_pada', 'desc');

        if ($namaPenjual) {
            $tawaranQuery->where('nama_penjual', $namaPenjual);
        }

        $tawaranList = $tawaranQuery->get();

        $totalPorsiDitawarkan = (int) $tawaranList->sum('jumlah_porsi');
        $totalPorsiSisa = (int) $tawaranList->sum('sisa_porsi');

        $semuaPesanan = $tawaranList->flatMap(function (Tawaran $t) {
            return $t->pemesanan->map(function (Pemesanan $p) use ($t) {
                $p->setRelation('tawaran', $t);

                return $p;
            });
        })->sortByDesc('waktu_pesan')->values();

        $pesananDiambil = $semuaPesanan->where('status', Pemesanan::STATUS_DIAMBIL);
        $pesananMenunggu = $semuaPesanan->where('status', Pemesanan::STATUS_MENUNGGU);

        $porsiTerjual = (int) $pesananDiambil->sum('jumlah_porsi');
        $porsiMenunggu = (int) $pesananMenunggu->sum('jumlah_porsi');
        $pendapatanDiambil = (float) $pesananDiambil->sum(fn (Pemesanan $p) => $p->total_harga);
        $potensiPendapatan = (float) $pesananMenunggu->sum(fn (Pemesanan $p) => $p->total_harga);

        // Rekap sederhana jam surplus yang sering terjadi (non-AI, murni pengelompokan jam)
        $jamSurplus = $tawaranList
            ->filter(fn (Tawaran $t) => $t->dibuat_pada !== null)
            ->groupBy(fn (Tawaran $t) => $t->dibuat_pada->format('H'))
            ->map(function (Collection $group, string $jam) {
                return [
                    'jam' => sprintf('%02d:00', (int) $jam),
                    'jumlah_tawaran' => $group->count(),
                    'total_porsi' => (int) $group->sum('jumlah_porsi'),
                ];
            })
            ->sortKeys()
            ->values();

        $maksTawaranJam = max(1, (int) $jamSurplus->max('jumlah_tawaran'));

        return [
            'daftarPenjual' => $daftarPenjual,
            'penjualAktif' => $namaPenjual,
            'tawaranList' => $tawaranList,
            'pesananList' => $semuaPesanan,
            'ringkasan' => [
                'tawaran_aktif' => $tawaranList->where('status', Tawaran::STATUS_AKTIF)->count(),
                'total_tawaran' => $tawaranList->count(),
                'total_porsi_ditawarkan' => $totalPorsiDitawarkan,
                'porsi_terjual' => $porsiTerjual,
                'porsi_menunggu' => $porsiMenunggu,
                'porsi_tersisa' => $totalPorsiSisa,
                'pendapatan_diambil' => $pendapatanDiambil,
                'potensi_pendapatan' => $potensiPendapatan,
            ],
            'jamSurplus' => $jamSurplus,
            'maksTawaranJam' => $maksTawaranJam,
        ];
    }

    public function dataDasborDampak(): array
    {
        $this->tawaranService->sinkronkanStatusKedaluwarsa();

        // Membaca langsung dari SQL View v_rekap_dampak
        $view = RekapDampak::first();
        $totalTawaran = (int) ($view->total_tawaran ?? 0);
        $totalPorsiTerselamatkan = (int) ($view->total_porsi_terselamatkan ?? 0);
        $totalNilaiTransaksi = (float) ($view->total_nilai_transaksi ?? 0);

        // Estimasi penghematan pengguna (selisih harga asli - harga surplus utk pesanan diambil)
        $pesananDiambil = Pemesanan::with('tawaran')
            ->where('status', Pemesanan::STATUS_DIAMBIL)
            ->get();

        $estimasiPenghematan = (float) $pesananDiambil->sum(fn (Pemesanan $p) => $p->total_hemat);
        $totalPorsiDitawarkan = (int) Tawaran::sum('jumlah_porsi');
        $persenTerselamatkan = $totalPorsiDitawarkan > 0
            ? round(($totalPorsiTerselamatkan / $totalPorsiDitawarkan) * 100, 1)
            : 0.0;

        $kgPerPorsi = (float) config('app.sisabagi.estimasi_kg_per_porsi', 0.35);
        $estimasiKgSampahDicegah = round($totalPorsiTerselamatkan * $kgPerPorsi, 1);

        $rataRating = (float) (Penilaian::avg('rating') ?? 0);
        $jumlahPenilaian = Penilaian::count();
        $laporanBaru = LaporanMasalah::where('status', '!=', LaporanMasalah::STATUS_SELESAI)->count();

        // Rekap per penjual untuk pelaporan program kampus berkelanjutan
        $rekapPenjual = Tawaran::with(['pemesanan' => fn ($q) => $q->where('status', Pemesanan::STATUS_DIAMBIL)])
            ->get()
            ->groupBy('nama_penjual')
            ->map(function (Collection $items, string $nama) {
                $terjual = 0;
                $nilai = 0.0;
                $hemat = 0.0;
                foreach ($items as $t) {
                    foreach ($t->pemesanan as $p) {
                        $terjual += $p->jumlah_porsi;
                        $nilai += $p->jumlah_porsi * (float) $t->harga_surplus;
                        $hemat += $p->jumlah_porsi * $t->hemat_per_porsi;
                    }
                }

                return [
                    'nama_penjual' => $nama,
                    'lokasi' => $items->first()->lokasi,
                    'jumlah_tawaran' => $items->count(),
                    'porsi_ditawarkan' => (int) $items->sum('jumlah_porsi'),
                    'porsi_terselamatkan' => $terjual,
                    'nilai_transaksi' => $nilai,
                    'penghematan_pembeli' => $hemat,
                ];
            })
            ->sortByDesc('porsi_terselamatkan')
            ->values();

        return [
            'totalTawaran' => $totalTawaran,
            'totalPorsiDitawarkan' => $totalPorsiDitawarkan,
            'totalPorsiTerselamatkan' => $totalPorsiTerselamatkan,
            'totalNilaiTransaksi' => $totalNilaiTransaksi,
            'estimasiPenghematan' => $estimasiPenghematan,
            'persenTerselamatkan' => $persenTerselamatkan,
            'estimasiKgSampahDicegah' => $estimasiKgSampahDicegah,
            'kgPerPorsi' => $kgPerPorsi,
            'rataRating' => round($rataRating, 2),
            'jumlahPenilaian' => $jumlahPenilaian,
            'laporanAktif' => $laporanBaru,
            'rekapPenjual' => $rekapPenjual,
            'statusDistribusi' => [
                'aktif' => Tawaran::where('status', Tawaran::STATUS_AKTIF)->count(),
                'habis' => Tawaran::where('status', Tawaran::STATUS_HABIS)->count(),
                'kedaluwarsa' => Tawaran::where('status', Tawaran::STATUS_KEDALUWARSA)->count(),
            ],
        ];
    }
}
