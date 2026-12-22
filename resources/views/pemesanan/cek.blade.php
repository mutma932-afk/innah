@extends('layouts.app')

@section('title', 'Cek Pesanan')

@section('content')
    <div class="split-grid">
        <div class="card">
            <div class="card-header">
                <h2>Cek Kode Pengambilan Pesanan</h2>
            </div>
            <div class="card-body">
                <p class="text-muted text-small">
                    Karena SisaBagi tahap awal berjalan tanpa akun/login, masukkan kode pengambilan Anda (contoh: <span class="mono"><strong>SB-4821</strong></span>) untuk melihat bukti pesanan, memberi penilaian, atau melaporkan masalah.
                </p>

                <form action="{{ route('pemesanan.cek.submit') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="kode_pengambilan">Kode Pengambilan *</label>
                        <input
                            type="text"
                            id="kode_pengambilan"
                            name="kode_pengambilan"
                            class="form-control mono"
                            style="font-size:1.25rem; text-transform:uppercase; letter-spacing:0.08em;"
                            value="{{ old('kode_pengambilan') }}"
                            placeholder="SB-4821"
                            maxlength="10"
                            required
                        >
                    </div>
                    <button type="submit" class="btn btn-primary">Cari Pesanan</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Pesanan Terbaru (Demo)</h3>
            </div>
            <div class="card-body">
                @forelse ($pesananTerbaru as $p)
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:0.55rem 0; border-bottom:1px solid var(--slate-200); gap:0.5rem;">
                        <div>
                            <a href="{{ route('pemesanan.show', $p->kode_pengambilan) }}" class="mono"><strong>{{ $p->kode_pengambilan }}</strong></a>
                            <div class="text-small text-muted">{{ $p->nama_pemesan }} · {{ $p->tawaran->nama_makanan ?? '-' }}</div>
                        </div>
                        <span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span>
                    </div>
                @empty
                    <p class="text-muted text-small mb-0">Belum ada data pemesanan.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
