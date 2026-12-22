@extends('layouts.app')

@section('title', 'Edit Tawaran')

@section('content')
    <div class="section-head">
        <div>
            <h1>Edit Tawaran: {{ $tawaran->nama_makanan }}</h1>
            <p>Terpakai saat ini: {{ $tawaran->jumlah_porsi - $tawaran->sisa_porsi }} porsi dari {{ $tawaran->jumlah_porsi }} porsi.</p>
        </div>
        <a href="{{ route('dashboard.penjual') }}" class="btn btn-outline">&larr; Dasbor Penjual</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('tawaran.update', $tawaran) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="nama_penjual">Nama Penjual *</label>
                        <input type="text" id="nama_penjual" name="nama_penjual" class="form-control" value="{{ old('nama_penjual', $tawaran->nama_penjual) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="lokasi">Lokasi *</label>
                        <input type="text" id="lokasi" name="lokasi" class="form-control" value="{{ old('lokasi', $tawaran->lokasi) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="nama_makanan">Nama Makanan *</label>
                        <input type="text" id="nama_makanan" name="nama_makanan" class="form-control" value="{{ old('nama_makanan', $tawaran->nama_makanan) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="jumlah_porsi">Total Jumlah Porsi *</label>
                        <input type="number" id="jumlah_porsi" name="jumlah_porsi" class="form-control" value="{{ old('jumlah_porsi', $tawaran->jumlah_porsi) }}" min="{{ max(1, $tawaran->jumlah_porsi - $tawaran->sisa_porsi) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="harga_asli">Harga Asli (Rp) *</label>
                        <input type="number" id="harga_asli" name="harga_asli" class="form-control" value="{{ old('harga_asli', (int) $tawaran->harga_asli) }}" min="500" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="harga_surplus">Harga Surplus (Rp) *</label>
                        <input type="number" id="harga_surplus" name="harga_surplus" class="form-control" value="{{ old('harga_surplus', (int) $tawaran->harga_surplus) }}" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="batas_waktu">Batas Waktu Pengambilan *</label>
                        <input type="datetime-local" id="batas_waktu" name="batas_waktu" class="form-control" value="{{ old('batas_waktu', $tawaran->batas_waktu->format('Y-m-d\TH:i')) }}" required>
                    </div>
                    @if ($supportJarak)
                        <div class="form-group">
                            <label class="form-label" for="estimasi_jarak_m">Estimasi Jarak (meter)</label>
                            <input type="number" id="estimasi_jarak_m" name="estimasi_jarak_m" class="form-control" value="{{ old('estimasi_jarak_m', $tawaran->estimasi_jarak_m) }}" min="1">
                        </div>
                    @endif
                    @if ($supportFoto)
                        <div class="form-group full">
                            <label class="form-label" for="foto">Ganti Foto (Opsional)</label>
                            <input type="file" id="foto" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                        </div>
                    @endif
                    <div class="form-group full">
                        <label class="form-label" for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $tawaran->deskripsi) }}</textarea>
                    </div>
                </div>

                <div class="inline-actions mt-1">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('tawaran.show', $tawaran) }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
