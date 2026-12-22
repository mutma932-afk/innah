@extends('layouts.app')

@section('title', 'Daftar Tawaran Surplus')

@section('content')
    <section class="hero">
        <div>
            <h1>Selamatkan Makanan Layak, Hemat Uang Saku Mahasiswa</h1>
            <p>
                Hubungkan kantin, warung, dan kedai sekitar {{ config('app.sisabagi.kampus') }} (radius ±{{ config('app.sisabagi.radius_km') }} km)
                dengan mahasiswa menjelang tutup. Pesan cepat, dapat kode pengambilan, ambil langsung di lokasi.
            </p>
            <div class="hero-actions">
                <a href="#daftar-tawaran" class="btn btn-amber">Lihat Makanan Surplus</a>
                <a href="{{ route('tawaran.create') }}" class="btn btn-outline-light">+ Jual Makanan Surplus</a>
                <a href="{{ route('pemesanan.cek') }}" class="btn btn-outline-light">Cek Kode Pengambilan</a>
            </div>
        </div>
        <div class="hero-note">
            <h3>Ketentuan Tahap Awal SisaBagi</h3>
            <ul>
                <li><strong>Self Pickup:</strong> Ambil langsung di warung/kantin (tanpa kurir).</li>
                <li><strong>Pembayaran Langsung:</strong> Tunai atau transfer di lokasi penjual.</li>
                <li><strong>Akses Cepat:</strong> Tanpa registrasi atau login akun.</li>
                <li><strong>Kelayakan Pangan:</strong> Tanggung jawab kelayakan ada pada penjual.</li>
            </ul>
        </div>
    </section>

    @include('partials.promo-banner', ['promoPasif' => $promoPasif])

    <div class="section-head" id="daftar-tawaran">
        <div>
            <h2>Daftar Tawaran Makanan Surplus</h2>
            <p>Urutkan berdasarkan sisa waktu, harga termurah, atau jarak dari kampus.</p>
        </div>
        <span class="text-small text-muted">Menampilkan {{ $tawaranList->total() }} tawaran</span>
    </div>

    <form action="{{ route('tawaran.index') }}" method="GET" class="filter-bar">
        <input
            type="text"
            name="q"
            class="form-control"
            value="{{ $filter['q'] }}"
            placeholder="Cari menu, nama warung, atau lokasi..."
            aria-label="Kata kunci pencarian"
        >
        <select name="status" class="form-select" aria-label="Filter status">
            <option value="aktif" @selected($filter['status'] === 'aktif')>Tawaran Aktif</option>
            <option value="habis" @selected($filter['status'] === 'habis')>Habis</option>
            <option value="kedaluwarsa" @selected($filter['status'] === 'kedaluwarsa')>Kedaluwarsa</option>
            <option value="semua" @selected($filter['status'] === 'semua')>Semua Status</option>
        </select>
        <select name="urut" class="form-select" aria-label="Urutkan tawaran">
            <option value="sisa_waktu" @selected($filter['urut'] === 'sisa_waktu')>Sisa Waktu Tercepat</option>
            <option value="harga" @selected($filter['urut'] === 'harga')>Harga Termurah</option>
            <option value="jarak" @selected($filter['urut'] === 'jarak')>
                {{ $supportJarak ? 'Jarak Terdekat' : 'Lokasi (A-Z)' }}
            </option>
            <option value="terbaru" @selected($filter['urut'] === 'terbaru')>Terbaru Diunggah</option>
        </select>
        <button type="submit" class="btn btn-primary">Terapkan</button>
    </form>

    @if ($tawaranList->isEmpty())
        <div class="empty-state">
            <h3>Belum ada tawaran yang sesuai filter</h3>
            <p>Coba ubah kata kunci pencarian atau pilih status "Semua Status".</p>
            <a href="{{ route('tawaran.create') }}" class="btn btn-primary mt-1">+ Unggah Tawaran Pertama</a>
        </div>
    @else
        <div class="offer-grid">
            @foreach ($tawaranList as $item)
                @php
                    $persenSisa = $item->jumlah_porsi > 0 ? round(($item->sisa_porsi / $item->jumlah_porsi) * 100) : 0;
                @endphp
                <article class="card offer-card">
                    <div class="offer-media">
                        @if ($item->foto_url)
                            <img src="{{ $item->foto_url }}" alt="Foto {{ $item->nama_makanan }}">
                        @else
                            <div class="offer-placeholder">
                                <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/>
                                    <path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>
                                </svg>
                                <div class="text-small" style="font-weight:700;">{{ $item->nama_makanan }}</div>
                            </div>
                        @endif
                        @if ($item->persentase_diskon > 0)
                            <span class="badge-discount">-{{ $item->persentase_diskon }}%</span>
                        @endif
                        <span class="badge badge-{{ $item->status }} badge-status-top">
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>

                    <div class="offer-content">
                        <div class="offer-vendor">{{ $item->nama_penjual }}</div>
                        <h3 class="offer-title">
                            <a href="{{ route('tawaran.show', $item) }}">{{ $item->nama_makanan }}</a>
                        </h3>
                        <div class="offer-meta">
                            <span>Lokasi: {{ $item->lokasi }}
                                @if (!empty($item->estimasi_jarak_m))
                                    ({{ $item->estimasi_jarak_m }} m)
                                @endif
                            </span>
                            <span>
                                Batas ambil: {{ $item->batas_waktu->format('d M, H:i') }} WITA
                                @if ($item->status === 'aktif')
                                    · <strong data-batas-waktu="{{ $item->batas_waktu->toIso8601String() }}">{{ $item->sisa_waktu_teks }}</strong>
                                @endif
                            </span>
                        </div>

                        <div class="offer-price-row">
                            <span class="price-surplus">Rp{{ number_format($item->harga_surplus, 0, ',', '.') }}</span>
                            @if ($item->harga_asli > $item->harga_surplus)
                                <span class="price-asli">Rp{{ number_format($item->harga_asli, 0, ',', '.') }}</span>
                            @endif
                        </div>

                        <div class="stock-bar" aria-label="Sisa stok">
                            <div class="stock-bar-fill" style="width: {{ $persenSisa }}%"></div>
                        </div>
                        <div class="offer-foot">
                            <span>Sisa <strong>{{ $item->sisa_porsi }}</strong> / {{ $item->jumlah_porsi }} porsi</span>
                            <span>Hemat Rp{{ number_format($item->hemat_per_porsi, 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ route('tawaran.show', $item) }}" class="btn {{ $item->bisa_dipesan ? 'btn-primary' : 'btn-outline' }} btn-block">
                            {{ $item->bisa_dipesan ? 'Pesan & Ambil Kode' : 'Lihat Detail' }}
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        {{ $tawaranList->links('pagination.sisabagi') }}
    @endif
@endsection
