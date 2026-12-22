@extends('layouts.app')

@section('title', 'Tiket ' . $pemesanan->kode_pengambilan)

@section('content')
    <div class="mb-2 no-print">
        <a href="{{ route('tawaran.index') }}" class="text-small">&larr; Kembali ke Tawaran</a>
        &nbsp;·&nbsp;
        <a href="{{ route('pemesanan.cek') }}" class="text-small">Cek Kode Lain</a>
    </div>

    <div class="split-grid">
        <div class="card">
            <div class="card-header">
                <h2>Bukti Pemesanan &amp; Kode Pengambilan</h2>
                <span class="badge badge-{{ $pemesanan->status }}">{{ ucfirst($pemesanan->status) }}</span>
            </div>
            <div class="card-body">
                <div class="ticket-code-box">
                    <div class="text-small text-muted">Tunjukkan kode ini saat mengambil makanan (<em>self pickup</em>)</div>
                    <div class="ticket-code">{{ $pemesanan->kode_pengambilan }}</div>
                    <div class="inline-actions" style="justify-content:center; margin-top:0.5rem;">
                        <button type="button" class="btn btn-outline btn-sm no-print" data-copy-code="{{ $pemesanan->kode_pengambilan }}">Salin Kode</button>
                        <button type="button" class="btn btn-outline btn-sm no-print" onclick="window.print()">Cetak Tiket</button>
                    </div>
                </div>

                <table class="data-table">
                    <tbody>
                        <tr><th>Nama Pemesan</th><td><strong>{{ $pemesanan->nama_pemesan }}</strong></td></tr>
                        <tr><th>Menu Makanan</th><td><a href="{{ route('tawaran.show', $pemesanan->tawaran) }}"><strong>{{ $pemesanan->tawaran->nama_makanan }}</strong></a></td></tr>
                        <tr><th>Penjual</th><td>{{ $pemesanan->tawaran->nama_penjual }}</td></tr>
                        <tr><th>Lokasi Pengambilan</th><td>{{ $pemesanan->tawaran->lokasi }}</td></tr>
                        <tr><th>Batas Pengambilan</th><td>{{ $pemesanan->tawaran->batas_waktu->format('d M Y, H:i') }} WITA</td></tr>
                        <tr><th>Jumlah Porsi</th><td>{{ $pemesanan->jumlah_porsi }} porsi</td></tr>
                        <tr><th>Total Bayar di Lokasi</th><td><strong>Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}</strong> <span class="text-muted text-small">(tunai / transfer langsung)</span></td></tr>
                        <tr><th>Estimasi Penghematan</th><td style="color:var(--green-700); font-weight:700;">Rp{{ number_format($pemesanan->total_hemat, 0, ',', '.') }}</td></tr>
                        <tr><th>Waktu Pesan</th><td>{{ $pemesanan->waktu_pesan ? $pemesanan->waktu_pesan->format('d M Y, H:i') : '-' }} WITA</td></tr>
                    </tbody>
                </table>

                @if ($pemesanan->status === 'menunggu')
                    <div class="inline-actions mt-2 no-print">
                        <form action="{{ route('pemesanan.diambil', $pemesanan) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-primary">Tandai Sudah Diambil</button>
                        </form>
                        <form action="{{ route('pemesanan.batalkan', $pemesanan) }}" method="POST" data-confirm="Batalkan pesanan ini? Stok akan dikembalikan ke penjual.">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger-outline">Batalkan Pesanan</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <aside>
            <div class="card mb-2 no-print">
                <div class="card-header">
                    <h3>Penilaian Kualitas &amp; Kebersihan</h3>
                </div>
                <div class="card-body">
                    @if ($pemesanan->penilaian)
                        <div class="stars-static" style="font-size:1.3rem;">
                            {{ str_repeat('★', $pemesanan->penilaian->rating) }}{{ str_repeat('☆', 5 - $pemesanan->penilaian->rating) }}
                            <span class="text-small" style="color:var(--slate-700);">({{ $pemesanan->penilaian->rating }}/5)</span>
                        </div>
                        <p class="text-small mt-1 mb-0">{{ $pemesanan->penilaian->komentar ?: 'Tidak ada komentar.' }}</p>
                        <span class="text-small text-muted">Sudah dinilai (maks. 1 penilaian per pemesanan).</span>
                    @elseif ($pemesanan->bisa_dinilai)
                        <form action="{{ route('pemesanan.penilaian.store', $pemesanan) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Beri Bintang (1–5) *</label>
                                <div class="star-picker">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="star-{{ $i }}" name="rating" value="{{ $i }}" @checked(old('rating', 5) == $i)>
                                        <label for="star-{{ $i }}" title="{{ $i }} bintang">&#9733;</label>
                                    @endfor
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="komentar">Komentar</label>
                                <textarea id="komentar" name="komentar" rows="3" class="form-control" placeholder="Bagaimana rasa, porsi, dan kebersihan makanannya?">{{ old('komentar') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Kirim Penilaian</button>
                        </form>
                    @else
                        <p class="text-small text-muted mb-0">
                            Penilaian dapat diberikan setelah pesanan berstatus <strong>diambil</strong>.
                        </p>
                    @endif
                </div>
            </div>

            <div class="card no-print">
                <div class="card-header">
                    <h3>Laporkan Masalah</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('pemesanan.laporan.store', $pemesanan) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="jenis">Jenis Masalah *</label>
                            <select id="jenis" name="jenis" class="form-select" required>
                                @foreach (\App\Models\LaporanMasalah::DAFTAR_JENIS as $key => $label)
                                    <option value="{{ $key }}" @selected(old('jenis') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="deskripsi">Deskripsi Masalah *</label>
                            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control" placeholder="Jelaskan kendala (mis. bau asam, porsi kurang, dsb.)..." required>{{ old('deskripsi') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-danger btn-block">Kirim Laporan ke Admin</button>
                    </form>

                    @if ($pemesanan->laporanMasalah->isNotEmpty())
                        <hr style="border:none; border-top:1px solid var(--slate-200); margin:1rem 0;">
                        <strong class="text-small">Riwayat Laporan ({{ $pemesanan->laporanMasalah->count() }}):</strong>
                        @foreach ($pemesanan->laporanMasalah as $lap)
                            <div style="margin-top:0.6rem; padding:0.55rem; background:var(--slate-50); border-radius:var(--radius-sm); font-size:0.83rem;">
                                <div class="inline-actions" style="justify-content:space-between;">
                                    <span class="badge badge-{{ $lap->jenis }}">{{ $lap->jenis_label }}</span>
                                    <span class="badge badge-{{ $lap->status }}">{{ $lap->status_label }}</span>
                                </div>
                                <p class="mb-0 mt-1">{{ $lap->deskripsi }}</p>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </aside>
    </div>
@endsection
