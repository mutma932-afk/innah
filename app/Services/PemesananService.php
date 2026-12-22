<?php

namespace App\Services;

use App\Contracts\KodePengambilanGeneratorInterface;
use App\Models\Pemesanan;
use App\Models\Tawaran;
use InvalidArgumentException;

/**
 * Service pemesanan dengan transaksi database & penguncian baris (row locking)
 * agar pengurangan stok sisa_porsi selalu konsisten.
 */
class PemesananService extends BaseService
{
    public function __construct(
        private readonly KodePengambilanGeneratorInterface $kodeGenerator
    ) {}

    public function buatPemesanan(int $tawaranId, string $namaPemesan, int $jumlahPorsi): Pemesanan
    {
        return $this->jalankanDalamTransaksi(function () use ($tawaranId, $namaPemesan, $jumlahPorsi) {
            /** @var Tawaran $tawaran */
            $tawaran = Tawaran::whereKey($tawaranId)->lockForUpdate()->firstOrFail();

            if ($tawaran->batas_waktu->isPast() && $tawaran->status === Tawaran::STATUS_AKTIF) {
                $tawaran->update(['status' => Tawaran::STATUS_KEDALUWARSA]);
                throw new InvalidArgumentException('Maaf, batas waktu pengambilan tawaran ini sudah berakhir.');
            }

            if ($tawaran->status !== Tawaran::STATUS_AKTIF) {
                throw new InvalidArgumentException('Maaf, tawaran ini sudah tidak aktif atau habis.');
            }

            if ($jumlahPorsi <= 0) {
                throw new InvalidArgumentException('Jumlah porsi minimal 1.');
            }

            if ($jumlahPorsi > $tawaran->sisa_porsi) {
                throw new InvalidArgumentException("Stok tidak cukup. Tersisa {$tawaran->sisa_porsi} porsi.");
            }

            $tawaran->kurangiStok($jumlahPorsi);

            return Pemesanan::create([
                'tawaran_id' => $tawaran->id,
                'nama_pemesan' => trim($namaPemesan),
                'jumlah_porsi' => $jumlahPorsi,
                'kode_pengambilan' => $this->kodeGenerator->generate(),
                'status' => Pemesanan::STATUS_MENUNGGU,
            ]);
        });
    }

    public function tandaiDiambil(Pemesanan $pemesanan): Pemesanan
    {
        return $this->jalankanDalamTransaksi(function () use ($pemesanan) {
            $locked = Pemesanan::whereKey($pemesanan->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== Pemesanan::STATUS_MENUNGGU) {
                throw new InvalidArgumentException('Hanya pesanan berstatus menunggu yang dapat ditandai diambil.');
            }

            $locked->update(['status' => Pemesanan::STATUS_DIAMBIL]);

            return $locked->fresh(['tawaran', 'penilaian', 'laporanMasalah']);
        });
    }

    public function batalkan(Pemesanan $pemesanan): Pemesanan
    {
        return $this->jalankanDalamTransaksi(function () use ($pemesanan) {
            $locked = Pemesanan::with('tawaran')->whereKey($pemesanan->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== Pemesanan::STATUS_MENUNGGU) {
                throw new InvalidArgumentException('Hanya pesanan berstatus menunggu yang dapat dibatalkan.');
            }

            $locked->update(['status' => Pemesanan::STATUS_DIBATALKAN]);

            if ($locked->tawaran) {
                $tawaranLocked = Tawaran::whereKey($locked->tawaran_id)->lockForUpdate()->first();
                if ($tawaranLocked) {
                    $tawaranLocked->kembalikanStok($locked->jumlah_porsi);
                }
            }

            return $locked->fresh(['tawaran']);
        });
    }

    public function cariBerdasarkanKode(string $kode): ?Pemesanan
    {
        $normalKode = strtoupper(trim($kode));

        return Pemesanan::with(['tawaran', 'penilaian', 'laporanMasalah'])
            ->where('kode_pengambilan', $normalKode)
            ->first();
    }
}
