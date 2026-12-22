<?php

namespace App\Services;

use App\Models\LaporanMasalah;
use App\Models\Penilaian;
use App\Models\Tawaran;

/**
 * Service admin pengelola proyek / perwakilan kampus untuk memantau
 * laporan keamanan pangan, penilaian pembeli, dan moderasi tawaran.
 */
class AdminService extends BaseService
{
    public function dataPanelAdmin(?string $filterStatus = null, ?string $filterJenis = null): array
    {
        $laporanQuery = LaporanMasalah::with(['pemesanan.tawaran'])
            ->orderByRaw("CASE WHEN jenis = 'keamanan_pangan' THEN 0 ELSE 1 END ASC")
            ->orderByRaw("CASE status WHEN 'baru' THEN 0 WHEN 'diproses' THEN 1 ELSE 2 END ASC")
            ->orderBy('dibuat_pada', 'desc');

        if ($filterStatus && array_key_exists($filterStatus, LaporanMasalah::DAFTAR_STATUS)) {
            $laporanQuery->where('status', $filterStatus);
        }
        if ($filterJenis && array_key_exists($filterJenis, LaporanMasalah::DAFTAR_JENIS)) {
            $laporanQuery->where('jenis', $filterJenis);
        }

        return [
            'laporanList' => $laporanQuery->get(),
            'penilaianList' => Penilaian::with(['pemesanan.tawaran'])->orderBy('dibuat_pada', 'desc')->limit(20)->get(),
            'tawaranList' => Tawaran::orderBy('dibuat_pada', 'desc')->limit(30)->get(),
            'ringkasan' => [
                'laporan_baru' => LaporanMasalah::where('status', LaporanMasalah::STATUS_BARU)->count(),
                'laporan_diproses' => LaporanMasalah::where('status', LaporanMasalah::STATUS_DIPROSES)->count(),
                'laporan_selesai' => LaporanMasalah::where('status', LaporanMasalah::STATUS_SELESAI)->count(),
                'keamanan_pangan_aktif' => LaporanMasalah::where('jenis', LaporanMasalah::JENIS_KEAMANAN_PANGAN)
                    ->where('status', '!=', LaporanMasalah::STATUS_SELESAI)
                    ->count(),
            ],
            'filterStatus' => $filterStatus,
            'filterJenis' => $filterJenis,
        ];
    }

    public function ubahStatusLaporan(LaporanMasalah $laporan, string $status): LaporanMasalah
    {
        $laporan->update(['status' => $status]);

        return $laporan;
    }
}
