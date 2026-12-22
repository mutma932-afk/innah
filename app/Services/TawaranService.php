<?php

namespace App\Services;

use App\Models\Tawaran;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Service pengelola siklus hidup tawaran makanan surplus.
 */
class TawaranService extends BaseService
{
    /**
     * Sinkronkan tawaran berstatus 'aktif' yang sudah melewati batas_waktu
     * agar otomatis berubah menjadi 'kedaluwarsa'.
     */
    public function sinkronkanStatusKedaluwarsa(): int
    {
        return Tawaran::where('status', Tawaran::STATUS_AKTIF)
            ->where('batas_waktu', '<=', Carbon::now())
            ->update(['status' => Tawaran::STATUS_KEDALUWARSA]);
    }

    /**
     * Ambil daftar tawaran terfilter dan terurut (jarak, harga, sisa_waktu, terbaru).
     */
    public function daftarTawaran(array $filter): LengthAwarePaginator
    {
        $this->sinkronkanStatusKedaluwarsa();

        $query = Tawaran::query()
            ->withCount(['pemesanan as jumlah_diambil' => function ($q) {
                $q->where('status', 'diambil');
            }]);

        $status = $filter['status'] ?? 'aktif';
        if ($status === 'aktif') {
            $query->aktifTersedia();
        } elseif (in_array($status, [Tawaran::STATUS_HABIS, Tawaran::STATUS_KEDALUWARSA], true)) {
            $query->where('status', $status);
        }

        if (! empty($filter['q'])) {
            $kataKunci = trim($filter['q']);
            $query->where(function ($sub) use ($kataKunci) {
                $sub->where('nama_makanan', 'like', "%{$kataKunci}%")
                    ->orWhere('nama_penjual', 'like', "%{$kataKunci}%")
                    ->orWhere('lokasi', 'like', "%{$kataKunci}%")
                    ->orWhere('deskripsi', 'like', "%{$kataKunci}%");
            });
        }

        $urut = $filter['urut'] ?? 'sisa_waktu';
        match ($urut) {
            'harga' => $query->orderBy('harga_surplus', 'asc')->orderBy('batas_waktu', 'asc'),
            'jarak' => Tawaran::supportsOptionalJarak()
                ? $query->orderByRaw('CASE WHEN estimasi_jarak_m IS NULL THEN 1 ELSE 0 END ASC')
                    ->orderBy('estimasi_jarak_m', 'asc')
                    ->orderBy('batas_waktu', 'asc')
                : $query->orderBy('lokasi', 'asc')->orderBy('batas_waktu', 'asc'),
            'terbaru' => $query->orderBy('dibuat_pada', 'desc'),
            default => $query->orderBy('batas_waktu', 'asc')->orderBy('harga_surplus', 'asc'),
        };

        return $query->paginate(9)->withQueryString();
    }

    /**
     * Notifikasi pasif (in-app promo): hanya ditampilkan saat pengguna membuka aplikasi,
     * tanpa push notification atau pengiriman otomatis.
     */
    public function promoPasif(): Collection
    {
        return Tawaran::aktifTersedia()
            ->orderByRaw('(harga_asli - harga_surplus) / NULLIF(harga_asli, 0) DESC')
            ->orderBy('batas_waktu', 'asc')
            ->limit(3)
            ->get();
    }

    public function buatTawaran(array $data, ?UploadedFile $foto = null): Tawaran
    {
        return $this->jalankanDalamTransaksi(function () use ($data, $foto) {
            $payload = [
                'nama_penjual' => trim($data['nama_penjual']),
                'lokasi' => trim($data['lokasi']),
                'nama_makanan' => trim($data['nama_makanan']),
                'deskripsi' => isset($data['deskripsi']) ? trim($data['deskripsi']) : null,
                'harga_asli' => $data['harga_asli'],
                'harga_surplus' => $data['harga_surplus'],
                'jumlah_porsi' => (int) $data['jumlah_porsi'],
                'sisa_porsi' => (int) $data['jumlah_porsi'],
                'batas_waktu' => Carbon::parse($data['batas_waktu']),
                'status' => Tawaran::STATUS_AKTIF,
            ];

            if (Tawaran::supportsOptionalJarak() && isset($data['estimasi_jarak_m']) && $data['estimasi_jarak_m'] !== '') {
                $payload['estimasi_jarak_m'] = (int) $data['estimasi_jarak_m'];
            }

            if (Tawaran::supportsOptionalFoto() && $foto) {
                $payload['foto'] = $foto->store('tawaran', 'public');
            }

            return Tawaran::create($payload);
        });
    }

    public function perbaruiTawaran(Tawaran $tawaran, array $data, ?UploadedFile $foto = null): Tawaran
    {
        return $this->jalankanDalamTransaksi(function () use ($tawaran, $data, $foto) {
            $terpakai = $tawaran->jumlah_porsi - $tawaran->sisa_porsi;
            $jumlahBaru = max($terpakai, (int) $data['jumlah_porsi']);
            $sisaBaru = $jumlahBaru - $terpakai;
            $batasBaru = Carbon::parse($data['batas_waktu']);

            $statusBaru = $tawaran->status;
            if ($batasBaru->isPast()) {
                $statusBaru = Tawaran::STATUS_KEDALUWARSA;
            } elseif ($sisaBaru === 0) {
                $statusBaru = Tawaran::STATUS_HABIS;
            } else {
                $statusBaru = Tawaran::STATUS_AKTIF;
            }

            $payload = [
                'nama_penjual' => trim($data['nama_penjual']),
                'lokasi' => trim($data['lokasi']),
                'nama_makanan' => trim($data['nama_makanan']),
                'deskripsi' => isset($data['deskripsi']) ? trim($data['deskripsi']) : null,
                'harga_asli' => $data['harga_asli'],
                'harga_surplus' => $data['harga_surplus'],
                'jumlah_porsi' => $jumlahBaru,
                'sisa_porsi' => $sisaBaru,
                'batas_waktu' => $batasBaru,
                'status' => $statusBaru,
            ];

            if (Tawaran::supportsOptionalJarak()) {
                $payload['estimasi_jarak_m'] = ($data['estimasi_jarak_m'] ?? '') !== '' ? (int) $data['estimasi_jarak_m'] : null;
            }

            if (Tawaran::supportsOptionalFoto() && $foto) {
                if (! empty($tawaran->foto)) {
                    Storage::disk('public')->delete($tawaran->foto);
                }
                $payload['foto'] = $foto->store('tawaran', 'public');
            }

            $tawaran->update($payload);

            return $tawaran->fresh();
        });
    }

    public function tandaiKedaluwarsa(Tawaran $tawaran): Tawaran
    {
        $tawaran->update(['status' => Tawaran::STATUS_KEDALUWARSA]);

        return $tawaran;
    }

    public function hapusTawaran(Tawaran $tawaran): void
    {
        if (Tawaran::supportsOptionalFoto() && ! empty($tawaran->foto)) {
            Storage::disk('public')->delete($tawaran->foto);
        }
        $tawaran->delete();
    }
}
