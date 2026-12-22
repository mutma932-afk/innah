@extends('layouts.app')

@section('title', 'Panel Admin')

@section('content')
    <div class="section-head">
        <div>
            <h1>Panel Admin &amp; Keamanan Pangan</h1>
            <p>Tindak lanjuti laporan masalah pengguna (prioritas utama: keamanan pangan) dan pantau ulasan.</p>
        </div>
        <a href="{{ route('dashboard.dampak') }}" class="btn btn-outline">Lihat Dasbor Dampak</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card" style="border-left:4px solid var(--red-600);">
            <div class="stat-label">Keamanan Pangan Aktif</div>
            <div class="stat-value" style="color:var(--red-600);">{{ $ringkasan['keamanan_pangan_aktif'] }}</div>
            <div class="stat-sub">Prioritas tindak lanjut segera</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Laporan Baru</div>
            <div class="stat-value">{{ $ringkasan['laporan_baru'] }}</div>
            <div class="stat-sub">Menunggu pemeriksaan</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Sedang Diproses</div>
            <div class="stat-value">{{ $ringkasan['laporan_diproses'] }}</div>
            <div class="stat-sub">Dalam penanganan admin</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Selesai</div>
            <div class="stat-value">{{ $ringkasan['laporan_selesai'] }}</div>
            <div class="stat-sub">Laporan tertangani</div>
        </div>
    </div>

    <div class="card mb-2">
        <div class="card-header">
            <h3>Daftar Laporan Masalah ({{ $laporanList->count() }})</h3>
            <form action="{{ route('admin.index') }}" method="GET" class="inline-actions">
                <select name="jenis" class="form-select" style="width:auto;" onchange="this.form.submit()">
                    <option value="">Semua Jenis</option>
                    @foreach (\App\Models\LaporanMasalah::DAFTAR_JENIS as $k => $v)
                        <option value="{{ $k }}" @selected($filterJenis === $k)>{{ $v }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select" style="width:auto;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\LaporanMasalah::DAFTAR_STATUS as $k => $v)
                        <option value="{{ $k }}" @selected($filterStatus === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kode / Menu / Penjual</th>
                        <th>Jenis</th>
                        <th>Deskripsi Keluhan</th>
                        <th>Status</th>
                        <th>Tindak Lanjut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporanList as $lap)
                        <tr>
                            <td class="mono">#{{ $lap->id }}</td>
                            <td>
                                <a href="{{ route('pemesanan.show', $lap->pemesanan->kode_pengambilan) }}" class="mono"><strong>{{ $lap->pemesanan->kode_pengambilan }}</strong></a>
                                <div class="text-small">{{ $lap->pemesanan->tawaran->nama_makanan ?? '-' }}</div>
                                <div class="text-small text-muted">{{ $lap->pemesanan->tawaran->nama_penjual ?? '-' }}</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $lap->jenis }}">{{ $lap->jenis_label }}</span>
                            </td>
                            <td style="max-width:300px;">
                                {{ $lap->deskripsi }}
                                <div class="text-small text-muted mt-1">{{ $lap->dibuat_pada ? $lap->dibuat_pada->format('d M Y, H:i') : '-' }}</div>
                            </td>
                            <td><span class="badge badge-{{ $lap->status }}">{{ $lap->status_label }}</span></td>
                            <td>
                                <div class="inline-actions">
                                    <form action="{{ route('admin.laporan.status', $lap) }}" method="POST" class="inline-actions">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select" style="width:auto; padding:0.3rem 0.5rem; font-size:0.8rem;">
                                            @foreach (\App\Models\LaporanMasalah::DAFTAR_STATUS as $k => $v)
                                                <option value="{{ $k }}" @selected($lap->status === $k)>{{ $v }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                    </form>
                                    @if ($lap->pemesanan->tawaran && $lap->pemesanan->tawaran->status === 'aktif')
                                        <form action="{{ route('admin.tawaran.nonaktifkan', $lap->pemesanan->tawaran) }}" method="POST" data-confirm="Nonaktifkan tawaran ini agar tidak bisa dipesan lagi?">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-danger-outline btn-sm">Bekukan Tawaran</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">Tidak ada laporan masalah sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="split-grid">
        <div class="card">
            <div class="card-header">
                <h3>Penilaian Terbaru ({{ $penilaianList->count() }})</h3>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Menu</th><th>Rating</th><th>Komentar</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($penilaianList as $r)
                            <tr>
                                <td>
                                    <strong>{{ $r->pemesanan->tawaran->nama_makanan ?? '-' }}</strong>
                                    <div class="text-small text-muted">{{ $r->pemesanan->tawaran->nama_penjual ?? '-' }} · {{ $r->pemesanan->nama_pemesan ?? '-' }}</div>
                                </td>
                                <td><span class="stars-static">{{ str_repeat('★', $r->rating) }}</span> ({{ $r->rating }})</td>
                                <td class="text-small">{{ $r->komentar ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted">Belum ada penilaian.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Moderasi Tawaran</h3>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Menu / Penjual</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($tawaranList as $t)
                            <tr>
                                <td>
                                    <a href="{{ route('tawaran.show', $t) }}"><strong>{{ $t->nama_makanan }}</strong></a>
                                    <div class="text-small text-muted">{{ $t->nama_penjual }} · sisa {{ $t->sisa_porsi }}</div>
                                </td>
                                <td><span class="badge badge-{{ $t->status }}">{{ ucfirst($t->status) }}</span></td>
                                <td>
                                    @if ($t->status === 'aktif')
                                        <form action="{{ route('admin.tawaran.nonaktifkan', $t) }}" method="POST" data-confirm="Tandai tawaran kedaluwarsa?">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-danger-outline btn-sm">Nonaktifkan</button>
                                        </form>
                                    @else
                                        <span class="text-small text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted">Belum ada tawaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
