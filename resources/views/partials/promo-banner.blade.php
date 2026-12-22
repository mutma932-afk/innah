@if (isset($promoPasif) && $promoPasif->isNotEmpty())
    <section class="promo-banner" aria-label="Informasi promo pasif">
        <div class="promo-header">
            <div class="promo-title">
                <span>Promo Surplus Hari Ini</span>
                <span class="promo-tag">Notifikasi Pasif In-App</span>
            </div>
            <span class="text-small text-muted">Info ditampilkan saat aplikasi dibuka (tanpa push notification otomatis).</span>
        </div>
        <div class="promo-items">
            @foreach ($promoPasif as $promo)
                <a href="{{ route('tawaran.show', $promo) }}" class="promo-chip">
                    <div>
                        <strong>{{ $promo->nama_makanan }}</strong>
                        <small>{{ $promo->nama_penjual }} · Rp{{ number_format($promo->harga_surplus, 0, ',', '.') }} · {{ $promo->sisa_porsi }} porsi</small>
                    </div>
                    <span class="promo-discount">-{{ $promo->persentase_diskon }}%</span>
                </a>
            @endforeach
        </div>
    </section>
@endif
