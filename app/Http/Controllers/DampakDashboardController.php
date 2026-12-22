<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DampakDashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {}

    public function index(): View
    {
        $data = $this->dashboardService->dataDasborDampak();

        return view('dashboard.dampak', $data);
    }

    public function exportCsv(): StreamedResponse
    {
        $data = $this->dashboardService->dataDasborDampak();
        $filename = 'laporan-dampak-sisabagi-'.date('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            // BOM UTF-8 agar terbuka rapi di Microsoft Excel
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($out, ['LAPORAN DAMPAK SISABAGI - '.config('app.sisabagi.kampus')]);
            fputcsv($out, ['Tanggal Ekspor', date('Y-m-d H:i:s')]);
            fputcsv($out, []);
            fputcsv($out, ['Total Tawaran', $data['totalTawaran']]);
            fputcsv($out, ['Total Porsi Terselamatkan', $data['totalPorsiTerselamatkan']]);
            fputcsv($out, ['Total Nilai Transaksi (Rp)', $data['totalNilaiTransaksi']]);
            fputcsv($out, ['Estimasi Penghematan Pembeli (Rp)', $data['estimasiPenghematan']]);
            fputcsv($out, ['Estimasi Sampah Organik Dicegah (kg)', $data['estimasiKgSampahDicegah']]);
            fputcsv($out, []);
            fputcsv($out, ['Nama Penjual', 'Lokasi', 'Jumlah Tawaran', 'Porsi Ditawarkan', 'Porsi Terselamatkan', 'Nilai Transaksi (Rp)', 'Penghematan Pembeli (Rp)']);

            foreach ($data['rekapPenjual'] as $row) {
                fputcsv($out, [
                    $row['nama_penjual'],
                    $row['lokasi'],
                    $row['jumlah_tawaran'],
                    $row['porsi_ditawarkan'],
                    $row['porsi_terselamatkan'],
                    $row['nilai_transaksi'],
                    $row['penghematan_pembeli'],
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
