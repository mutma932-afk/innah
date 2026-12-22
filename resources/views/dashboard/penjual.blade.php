@extends('layouts.app')

@section('title', 'Dasbor Penjual')

@section('content')
    <div class="section-head">
        <div>
            <h1>Dasbor Penjual</h1>
            <p>Pantau porsi terjual, porsi tersisa, pendapatan tambahan, dan pola jam surplus.</p>
        </div>
        <div class="inline-actions">
            <form action="{{ route('dashboard.penjual') }}" method="GET" class="inline-actions">
                <select name="penjual" class="form-select" style="width:auto; min-width:200px;" onchange="this.form.submit()">
                    <option value="">Semua Penjual</option>
                    @foreach ($daftarPenjual as $nama)
                        <option value="{{ $nama }}" @selected($penjualAktif === $nama)>{{ $nama }}</option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('tawaran.create') }}" class="btn btn-primary">+ Unggah Tawaran</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card highlight">
            <div class="stat-label">Pendapatan Tambahan (Diambil)</div>
            <div class="stat-value">Rp{{ number_format($ringkasan['pendapatan_diambil'], 0, ',', '.') }}</div>
            <div class="stat-sub">Potensi menunggu: Rp{{ number_format($ringkasan['potensi_pendapatan'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Porsi Terjual (Diambil)</div>
            <div class="stat-value">{{ $ringkasan['porsi_terjual'] }}</div>
            <div class="stat-sub">{{ $ringkasan['porsi_menunggu'] }} porsi sedang menunggu diambil</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Porsi Tersisa Saat Ini</div>
            <div class="stat-value">{{ $ringkasan['porsi_tersisa'] }}</div>
            <div class="stat-sub">dari total {{ $ringkasan['total_porsi_ditawarkan'] }} porsi ditawarkan</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Tawaran Aktif</div>
            <div class="stat-value">{{ $ringkasan['tawaran_aktif'] }}</div>
            <div class="stat-sub">dari {{ $ringkasan['total_tawaran'] }} total tawaran</div>
        </div>
    </div>

    <div class="card mb-2">
        <div class="card-header">
            <h3>Jam Surplus yang Sering Terjadi</h3>
            <span class="text-small text-muted">Rekap sederhana berdasarkan jam unggah tawaran (non-AI)</span>
        </div>
        <div class="card-body">
            @if ($jamSurplus->isEmpty())
                <p class="text-muted text-small mb-0">Belum ada data jam surplus untuk ditampilkan.</p>
            @else
                <div class="bar-chart">
                    @foreach ($jamSurplus as $bar)
                        @php $lebar = round(($bar['jumlah_tawaran'] / $maksTawaranJam) * 100); @endphp
                        <div class="bar-row">
                            <strong class="mono">{{ $bar['jam'] }}</strong>
                            <div class="bar-track">
                                <div class="bar-fill amber" style="width: {{ max(6, $lebar) }}%"></div>
                            </div>
                            <span class="text-small">{{ $bar['jumlah_tawaran'] }} tawaran ({{ $bar['total_porsi'] }} porsi)</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="card mb-2">
        <div class="card-header">
            <h3>Pesanan Masuk ({{ $pesananList->count() }})</h3>
            <span class="text-small text-muted">Verifikasi kode pengambilan saat mahasiswa tiba di lokasi</span>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pemesan</th>
                        <th>Menu / Penjual</th>
                        <th>Porsi &amp; Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesananList as $p)
                        <tr>
                            <td><a href="{{ route('pemesanan.show', $p->kode_pengambilan) }}" class="mono"><strong>{{ $p->kode_pengambilan }}</strong></a></td>
                            <td>
                                {{ $p->nama_pemesan }}
                                <div class="text-small text-muted">{{ $p->waktu_pesan ? $p->waktu_pesan->format('d M, H:i') : '-' }}</div>
                            </td>
                            <td>
                                <strong>{{ $p->tawaran->nama_makanan }}</strong>
                                <div class="text-small text-muted">{{ $p->tawaran->nama_penjual }}</div>
                            </td>
                            <td>
                                {{ $p->jumlah_porsi }} porsi
                                <div class="text-small text-muted">Rp{{ number_format($p->total_harga, 0, ',', '.') }}</div>
                            </td>
                            <td><span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                            <td>
                                <div class="inline-actions">
                                    @if ($p->status === 'menunggu')
                                        <form action="{{ route('pemesanan.diambil', $p) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-primary btn-sm">Diambil</button>
                                        </form>
                                        <form action="{{ route('pemesanan.batalkan', $p) }}" method="POST" data-confirm="Batalkan pesanan {{ $p->kode_pengambilan }}?">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-danger-outline btn-sm">Batal</button>
                                        </form>
                                    @else
                                        <a href="{{ route('pemesanan.show', $p->kode_pengambilan) }}" class="btn btn-outline btn-sm">Detail</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">Belum ada pesanan masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Daftar Tawaran Makanan ({{ $tawaranList->count() }})</h3>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Menu &amp; Penjual</th>
                        <th>Harga Surplus</th>
                        <th>Stok</th>
                        <th>Batas Ambil</th>
                        <th>Status</th>
                        <th>Kelola</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tawaranList as $t)
                        <tr>
                            <td>
                                <a href="{{ route('tawaran.show', $t) }}"><strong>{{ $t->nama_makanan }}</strong></a>
                                <div class="text-small text-muted">{{ $t->nama_penjual }} · {{ $t->lokasi }}</div>
                            </td>
                            <td>
                                <strong>Rp{{ number_format($t->harga_surplus, 0, ',', '.') }}</strong>
                                <div class="text-small text-muted">Asli Rp{{ number_format($t->harga_asli, 0, ',', '.') }}</div>
                            </td>
                            <td>{{ $t->sisa_porsi }} / {{ $t->jumlah_porsi }}</td>
                            <td class="text-small">{{ $t->batas_waktu->format('d M Y, H:i') }}</td>
                            <td><span class="badge badge-{{ $t->status }}">{{ ucfirst($t->status) }}</span></td>
                            <td>
                                <div class="inline-actions">
                                    <a href="{{ route('tawaran.edit', $t) }}" class="btn btn-outline btn-sm">Edit</a>
                                    @if ($t->status === 'aktif')
                                        <form action="{{ route('tawaran.kedaluwarsa', $t) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline btn-sm">Tutup</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('tawaran.destroy', $t) }}" method="POST" data-confirm="Hapus tawaran {{ $t->nama_makanan }} beserta data pesanannya?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger-outline btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">Belum ada tawaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
