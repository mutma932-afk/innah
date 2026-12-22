@extends('layouts.app')

@section('title', $tawaran->nama_makanan)

@section('content')
    <div class="mb-2">
        <a href="{{ route('tawaran.index') }}" class="text-small">&larr; Kembali ke Daftar Tawaran</a>
    </div>

    <div class="split-grid">
        <div>
            <div class="card">
                <div class="card-body">
                    <div class="detail-image">
                        @if ($tawaran->foto_url)
                            <img src="{{ $tawaran->foto_url }}" alt="Foto {{ $tawaran->nama_makanan }}">
                        @else
                            <div class="offer-placeholder">
                                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/>
                                    <path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>
                                </svg>
                                <div style="font-weight:700; margin-top:0.35rem;">{{ $tawaran->nama_makanan }}</div>
                            </div>
                        @endif
                        @if ($tawaran->persentase_diskon > 0)
                            <span class="badge-discount">-{{ $tawaran->persentase_diskon }}%</span>
                        @endif
                    </div>

                    <div class="inline-actions mb-2">
                        <span class="badge badge-{{ $tawaran->status }}">{{ ucfirst($tawaran->status) }}</span>
                        <span class="text-small text-muted">Diunggah {{ $tawaran->dibuat_pada ? $tawaran->dibuat_pada->format('d M Y, H:i') : '-' }} WITA</span>
                        @if ($rataRating)
                            <span class="text-small"><strong>&#9733; {{ $rataRating }}</strong> ({{ $ulasan->count() }} penilaian)</span>
                        @endif
                    </div>

                    <div class="offer-vendor">{{ $tawaran->nama_penjual }}</div>
                    <h1 style="margin:0.2rem 0 0.6rem; font-size:1.7rem;">{{ $tawaran->nama_makanan }}</h1>

                    <p style="margin:0 0 1rem; color:var(--slate-700);">
                        {{ $tawaran->deskripsi ?: 'Tidak ada deskripsi tambahan dari penjual.' }}
                    </p>

                    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); margin-bottom:0.5rem;">
                        <div class="stat-card" style="padding:0.8rem;">
                            <div class="stat-label">Lokasi Ambil</div>
                            <div style="font-weight:700; font-size:0.9rem; margin-top:0.2rem;">{{ $tawaran->lokasi }}</div>
                            @if (!empty($tawaran->estimasi_jarak_m))
                                <div class="stat-sub">±{{ $tawaran->estimasi_jarak_m }} m dari kampus</div>
                            @endif
                        </div>
                        <div class="stat-card" style="padding:0.8rem;">
                            <div class="stat-label">Sisa Stok</div>
                            <div class="stat-value" style="font-size:1.25rem;">{{ $tawaran->sisa_porsi }} / {{ $tawaran->jumlah_porsi }}</div>
                            <div class="stat-sub">porsi tersedia</div>
                        </div>
                        <div class="stat-card" style="padding:0.8rem;">
                            <div class="stat-label">Batas Ambil</div>
                            <div style="font-weight:700; font-size:0.9rem; margin-top:0.2rem;">{{ $tawaran->batas_waktu->format('d M, H:i') }} WITA</div>
                            <div class="stat-sub" @if($tawaran->status === 'aktif') data-batas-waktu="{{ $tawaran->batas_waktu->toIso8601String() }}" @endif>
                                {{ $tawaran->sisa_waktu_teks }}
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-warning mt-2 mb-0 text-small">
                        <strong>Catatan Keamanan Pangan:</strong> SisaBagi tidak melakukan pengujian/sertifikasi keamanan pangan. Periksa kondisi makanan saat pengambilan langsung; tanggung jawab kelayakan tetap pada penjual.
                    </div>
                </div>
            </div>

            <div class="card mt-2">
                <div class="card-header">
                    <h3>Penilaian Pembeli ({{ $ulasan->count() }})</h3>
                </div>
                <div class="card-body">
                    @forelse ($ulasan as $review)
                        <div style="padding:0.7rem 0; border-bottom:1px solid var(--slate-200);">
                            <div style="display:flex; justify-content:space-between; gap:0.5rem;">
                                <strong>{{ $review->pemesanan->nama_pemesan ?? 'Mahasiswa' }}</strong>
                                <span class="stars-static" aria-label="{{ $review->rating }} bintang">
                                    {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                </span>
                            </div>
                            <p class="text-small mb-0 mt-1">{{ $review->komentar ?: 'Tidak ada komentar tertulis.' }}</p>
                            <span class="text-small text-muted">{{ $review->dibuat_pada ? $review->dibuat_pada->format('d M Y, H:i') : '' }}</span>
                        </div>
                    @empty
                        <p class="text-muted text-small mb-0">Belum ada penilaian untuk tawaran ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <aside>
            <div class="card">
                <div class="card-header">
                    <h3>Pesan &amp; Ambil di Lokasi</h3>
                </div>
                <div class="card-body">
                    <div style="display:flex; align-items:baseline; gap:0.65rem; margin-bottom:0.85rem;">
                        <span style="font-size:1.85rem; font-weight:900; color:var(--green-800);">
                            Rp{{ number_format($tawaran->harga_surplus, 0, ',', '.') }}
                        </span>
                        @if ($tawaran->harga_asli > $tawaran->harga_surplus)
                            <span class="price-asli" style="font-size:1rem;">Rp{{ number_format($tawaran->harga_asli, 0, ',', '.') }}</span>
                        @endif
                    </div>

                    @if ($tawaran->bisa_dipesan)
                        <form action="{{ route('tawaran.pesan', $tawaran) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="form-label" for="nama_pemesan">Nama Pemesan *</label>
                                <input type="text" id="nama_pemesan" name="nama_pemesan" class="form-control" value="{{ old('nama_pemesan') }}" placeholder="Contoh: Rahmat Hidayat" maxlength="100" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="jumlah_porsi">Jumlah Porsi *</label>
                                <input
                                    type="number"
                                    id="jumlah_porsi"
                                    name="jumlah_porsi"
                                    class="form-control"
                                    value="{{ old('jumlah_porsi', 1) }}"
                                    min="1"
                                    max="{{ $tawaran->sisa_porsi }}"
                                    data-qty-input
                                    data-harga-surplus="{{ (float) $tawaran->harga_surplus }}"
                                    data-harga-asli="{{ (float) $tawaran->harga_asli }}"
                                    required
                                >
                                <span class="form-hint">Maksimal {{ $tawaran->sisa_porsi }} porsi tersisa.</span>
                            </div>

                            <div class="alert alert-info text-small">
                                <div style="display:flex; justify-content:space-between;">
                                    <span>Total Bayar di Lokasi:</span>
                                    <strong data-total-harga>Rp{{ number_format($tawaran->harga_surplus, 0, ',', '.') }}</strong>
                                </div>
                                <div style="display:flex; justify-content:space-between; margin-top:0.2rem;">
                                    <span>Estimasi Hemat:</span>
                                    <strong data-total-hemat>Rp{{ number_format($tawaran->hemat_per_porsi, 0, ',', '.') }}</strong>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">Pesan Sekarang &amp; Buat Kode</button>
                            <p class="text-small text-muted mt-1 mb-0">
                                Pembayaran tunai atau transfer langsung saat pengambilan di lokasi penjual.
                            </p>
                        </form>
                    @else
                        <div class="alert alert-warning mb-0">
                            Maaf, tawaran ini sudah <strong>{{ $tawaran->status }}</strong> dan tidak dapat dipesan lagi.
                        </div>
                        <a href="{{ route('tawaran.index') }}" class="btn btn-outline btn-block mt-2">Cari Tawaran Lain</a>
                    @endif
                </div>
            </div>
        </aside>
    </div>
@endsection
