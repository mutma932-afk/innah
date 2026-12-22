<?php

namespace Tests\Feature;

use App\Models\Pemesanan;
use App\Models\Tawaran;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SisaBagiTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_dan_dasbor_dapat_diakses_tanpa_login(): void
    {
        $this->seed();

        $this->get('/')->assertOk()->assertSee('SisaBagi');
        $this->get('/tawaran/buat')->assertOk();
        $this->get('/pesanan/cek')->assertOk();
        $this->get('/dasbor/penjual')->assertOk();
        $this->get('/dasbor/dampak')->assertOk();
        $this->get('/admin')->assertOk();
    }

    public function test_alur_unggah_pesan_stok_berkurang_dan_penilaian(): void
    {
        $response = $this->post('/tawaran', [
            'nama_penjual' => 'Warung Uji',
            'lokasi' => 'Depan Kampus 2',
            'nama_makanan' => 'Nasi Goreng Surplus',
            'harga_asli' => 15000,
            'harga_surplus' => 7500,
            'jumlah_porsi' => 3,
            'batas_waktu' => Carbon::now()->addHours(2)->format('Y-m-d H:i:s'),
            'pernyataan_kelayakan' => '1',
        ]);

        $tawaran = Tawaran::firstOrFail();
        $response->assertRedirect(route('tawaran.show', $tawaran));

        $pesanResp = $this->post(route('tawaran.pesan', $tawaran), [
            'nama_pemesan' => 'Budi',
            'jumlah_porsi' => 3,
        ]);

        $pemesanan = Pemesanan::firstOrFail();
        $pesanResp->assertRedirect(route('pemesanan.show', $pemesanan->kode_pengambilan));
        $this->assertStringStartsWith('SB-', $pemesanan->kode_pengambilan);

        $tawaran->refresh();
        $this->assertSame(0, $tawaran->sisa_porsi);
        $this->assertSame(Tawaran::STATUS_HABIS, $tawaran->status);

        $this->patch(route('pemesanan.diambil', $pemesanan))->assertRedirect();
        $this->post(route('pemesanan.penilaian.store', $pemesanan), [
            'rating' => 5,
            'komentar' => 'Mantap dan hemat!',
        ])->assertRedirect();

        $this->assertDatabaseHas('penilaian', ['pemesanan_id' => $pemesanan->id, 'rating' => 5]);
    }
}
