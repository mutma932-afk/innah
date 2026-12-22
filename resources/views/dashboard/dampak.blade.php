@extends('layouts.app')

@section('title', 'Dasbor Dampak Kampus')

@section('content')
    <div class="section-head">
        <div>
            <h1>Dasbor Dampak SisaBagi</h1>
            <p>Rekap penyelamatan makanan surplus untuk pelaporan program kampus berkelanjutan (sumber: view SQL <span class="mono">v_rekap_dampak</span>).</p>
        </div>
        <div class="inline-actions no-print">
            <a href="{{ route('dashboard.dampak.csv') }}" class="btn btn-primary">Ekspor CSV</a>
            <button type="button" class="btn btn-outline" onclick="window.print()">Cetak Laporan</button>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card highlight">
            <div class="stat-label">Total Porsi Terselamatkan</div>
            <div class="stat-value">{{ number_format($totalPorsiTerselamatkan, 0, ',', '.') }} porsi</div>
            <div class="stat-sub">{{ $persenTerselamatkan }}% dari {{ number_format($totalPorsiDitawarkan, 0, ',', '.') }} porsi ditawarkan</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Estimasi Penghematan Mahasiswa</div>
            <div class="stat-value">Rp{{ number_format($estimasiPenghematan, 0, ',', '.') }}</div>
            <div class="stat-sub">Selisih harga asli &minus; harga surplus</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Nilai Transaksi Penjual</div>
            <div class="stat-value">Rp{{ number_format($totalNilaiTransaksi, 0, ',', '.') }}</div>
            <div class="stat-sub">dari {{ $totalTawaran }} tawaran terdata</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Estimasi Sampah Organik Dicegah</div>
            <div class="stat-value">{{ $estimasiKgSampahDicegah }} kg</div>
            <div class="stat-sub">Asumsi ±{{ $kgPerPorsi }} kg/porsi makanan</div>
        </div>
    </div>

    <div class="split-grid mb-2">
        <div class="card">
            <div class="card-header">
                <h3>Distribusi Status Tawaran</h3>
            </div>
            <div class="card-body">
                @php $maxStatus = max(1, max($statusDistribusi)); @endphp
                <div class="bar-chart">
                    <div class="bar-row">
                        <strong>Aktif</strong>
                        <div class="bar-track"><div class="bar-fill" style="width: {{ max(4, round(($statusDistribusi['aktif'] / $maxStatus) * 100)) }}%"></div></div>
                        <span>{{ $statusDistribusi['aktif'] }} tawaran</span>
                    </div>
                    <div class="bar-row">
                        <strong>Habis</strong>
                        <div class="bar-track"><div class="bar-fill amber" style="width: {{ max(4, round(($statusDistribusi['habis'] / $maxStatus) * 100)) }}%"></div></div>
                        <span>{{ $statusDistribusi['habis'] }} tawaran</span>
                    </div>
                    <div class="bar-row">
                        <strong>Lewat</strong>
                        <div class="bar-track"><div class="bar-fill" style="background:var(--red-600); width: {{ max(4, round(($statusDistribusi['kedaluwarsa'] / $maxStatus) * 100)) }}%"></div></div>
                        <span>{{ $statusDistribusi['kedaluwarsa'] }} tawaran</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Indikator Kualitas &amp; Keamanan</h3>
            </div>
            <div class="card-body">
                <div style="display:flex; justify-content:space-between; padding:0.5rem 0; border-bottom:1px solid var(--slate-200);">
                    <span>Rata-rata Penilaian Pembeli</span>
                    <strong>&#9733; {{ $rataRating > 0 ? $rataRating : '-' }} / 5 ({{ $jumlahPenilaian }} ulasan)</strong>
                </div>
                <div style="display:flex; justify-content:space-between; padding:0.5rem 0; border-bottom:1px solid var(--slate-200);">
                    <span>Laporan Masalah Belum Selesai</span>
                    <strong>{{ $laporanAktif }} laporan</strong>
                </div>
                <div style="display:flex; justify-content:space-between; padding:0.5rem 0;">
                    <span>Cakupan Area Kampus</span>
                    <strong>Radius ±{{ config('app.sisabagi.radius_km') }} km</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Rekap Dampak per Kantin / Warung</h3>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Penjual</th>
                        <th>Lokasi</th>
                        <th>Tawaran</th>
                        <th>Porsi Ditawarkan</th>
                        <th>Terselamatkan</th>
                        <th>Nilai Transaksi</th>
                        <th>Hemat Pembeli</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekapPenjual as $row)
                        <tr>
                            <td><strong>{{ $row['nama_penjual'] }}</strong></td>
                            <td class="text-small">{{ $row['lokasi'] }}</td>
                            <td>{{ $row['jumlah_tawaran'] }}</td>
                            <td>{{ $row['porsi_ditawarkan'] }}</td>
                            <td><strong>{{ $row['porsi_terselamatkan'] }}</strong></td>
                            <td>Rp{{ number_format($row['nilai_transaksi'], 0, ',', '.') }}</td>
                            <td style="color:var(--green-700); font-weight:700;">Rp{{ number_format($row['penghematan_pembeli'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-muted">Belum ada data dampak untuk ditampilkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
