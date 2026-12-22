@extends('layouts.app')

@section('title', 'Unggah Makanan Surplus')

@section('content')
    <div class="section-head">
        <div>
            <h1>Unggah Makanan Surplus</h1>
            <p>Langkah singkat (&lt; 1 menit) agar sisa dagangan tetap bernilai dan tidak terbuang.</p>
        </div>
        <a href="{{ route('tawaran.index') }}" class="btn btn-outline">&larr; Kembali ke Daftar</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('tawaran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="nama_penjual">Nama Kantin / Warung / Kedai *</label>
                        <input type="text" id="nama_penjual" name="nama_penjual" class="form-control" value="{{ old('nama_penjual') }}" placeholder="Contoh: Warung Bu Ani" maxlength="100" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="lokasi">Lokasi Pengambilan *</label>
                        <input type="text" id="lokasi" name="lokasi" class="form-control" value="{{ old('lokasi') }}" placeholder="Contoh: Depan Gerbang Kampus 2 UIN" maxlength="150" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="nama_makanan">Nama Menu Makanan *</label>
                        <input type="text" id="nama_makanan" name="nama_makanan" class="form-control" value="{{ old('nama_makanan') }}" placeholder="Contoh: Nasi Ayam Geprek" maxlength="100" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="jumlah_porsi">Jumlah Porsi Tersedia *</label>
                        <input type="number" id="jumlah_porsi" name="jumlah_porsi" class="form-control" value="{{ old('jumlah_porsi', 5) }}" min="1" max="500" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="harga_asli">Harga Asli per Porsi (Rp) *</label>
                        <input type="number" id="harga_asli" name="harga_asli" class="form-control" value="{{ old('harga_asli') }}" min="500" step="500" placeholder="15000" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="harga_surplus">Harga Surplus / Diskon (Rp) *</label>
                        <input type="number" id="harga_surplus" name="harga_surplus" class="form-control" value="{{ old('harga_surplus') }}" min="0" step="500" placeholder="8000" required>
                        <span class="form-hint">Harus &le; harga asli. Pembayaran dilakukan langsung di lokasi.</span>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="batas_waktu">Batas Waktu Pengambilan (WITA) *</label>
                        <input
                            type="datetime-local"
                            id="batas_waktu"
                            name="batas_waktu"
                            class="form-control"
                            value="{{ old('batas_waktu', now()->addHours(3)->format('Y-m-d\TH:i')) }}"
                            required
                        >
                        <span class="form-hint">Setelah waktu ini, tawaran otomatis menjadi kedaluwarsa.</span>
                    </div>

                    @if ($supportJarak)
                        <div class="form-group">
                            <label class="form-label" for="estimasi_jarak_m">Estimasi Jarak dari Kampus (meter)</label>
                            <input type="number" id="estimasi_jarak_m" name="estimasi_jarak_m" class="form-control" value="{{ old('estimasi_jarak_m') }}" min="1" max="20000" placeholder="Contoh: 150">
                            <span class="form-hint">Opsional, membantu pengurutan jarak terdekat.</span>
                        </div>
                    @endif

                    @if ($supportFoto)
                        <div class="form-group full">
                            <label class="form-label" for="foto">Foto Makanan (Opsional)</label>
                            <input type="file" id="foto" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                            <span class="form-hint">Format JPG/PNG/WebP, maks. 2 MB.</span>
                        </div>
                    @endif

                    <div class="form-group full">
                        <label class="form-label" for="deskripsi">Deskripsi Singkat</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control" placeholder="Contoh: Sisa produksi siang, masih hangat dan layak konsumsi.">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="form-group full">
                        <label class="checkbox-box">
                            <input type="checkbox" name="pernyataan_kelayakan" value="1" @checked(old('pernyataan_kelayakan')) required>
                            <span>
                                <strong>Klausul Tanggung Jawab Penjual:</strong> Saya menyatakan makanan yang diunggah adalah makanan siap saji yang masih layak konsumsi, higienis, dan belum melewati batas aman konsumsi. SisaBagi tidak melakukan sertifikasi/uji laboratorium keamanan pangan; tanggung jawab kelayakan tetap berada pada penjual.
                            </span>
                        </label>
                    </div>
                </div>

                <div class="inline-actions mt-1">
                    <button type="submit" class="btn btn-primary">Publikasikan Tawaran</button>
                    <a href="{{ route('tawaran.index') }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
