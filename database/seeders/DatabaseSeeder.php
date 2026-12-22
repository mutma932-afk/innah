<?php

namespace Database\Seeders;

use App\Models\LaporanMasalah;
use App\Models\Pemesanan;
use App\Models\Penilaian;
use App\Models\Tawaran;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $hasJarak = Tawaran::supportsOptionalJarak();

        $tambah = function (array $atribut) use ($hasJarak): Tawaran {
            if (! $hasJarak) {
                unset($atribut['estimasi_jarak_m']);
            }

            return Tawaran::create($atribut);
        };

        // 1. Data contoh asli dari sisabagi_schema.sql
        $t1 = $tambah([
            'nama_penjual' => 'Warung Bu Ani',
            'lokasi' => 'Depan Gerbang Kampus 2 UIN',
            'estimasi_jarak_m' => 150,
            'nama_makanan' => 'Nasi Ayam Geprek',
            'deskripsi' => 'Sisa produksi siang, ayam masih hangat & sambal terpisah.',
            'harga_asli' => 15000,
            'harga_surplus' => 8000,
            'jumlah_porsi' => 10,
            'sisa_porsi' => 7,
            'batas_waktu' => Carbon::now()->addHours(3),
            'status' => Tawaran::STATUS_AKTIF,
        ]);

        // 2. Data tambahan realistis sekitar Kampus 2 UIN Alauddin Makassar (Samata)
        $t2 = $tambah([
            'nama_penjual' => 'Kantin FST Lantai 1',
            'lokasi' => 'Gedung Fakultas Sains & Teknologi',
            'estimasi_jarak_m' => 80,
            'nama_makanan' => 'Nasi Kuning Cakalang',
            'deskripsi' => 'Porsi lengkap dengan telur dan kering tempe, dibuat pagi tadi.',
            'harga_asli' => 14000,
            'harga_surplus' => 7000,
            'jumlah_porsi' => 8,
            'sisa_porsi' => 4,
            'batas_waktu' => Carbon::now()->addMinutes(95),
            'status' => Tawaran::STATUS_AKTIF,
        ]);

        $t3 = $tambah([
            'nama_penjual' => 'Kedai Kopi & Roti Samata',
            'lokasi' => 'Jl. H. M. Yasin Limpo No. 38',
            'estimasi_jarak_m' => 420,
            'nama_makanan' => 'Paket Roti Bakar & Es Kopi Susu',
            'deskripsi' => 'Sisa stok etalase sore, roti masih empuk dan kopi segar.',
            'harga_asli' => 18000,
            'harga_surplus' => 9500,
            'jumlah_porsi' => 6,
            'sisa_porsi' => 6,
            'batas_waktu' => Carbon::now()->addHours(2)->addMinutes(20),
            'status' => Tawaran::STATUS_AKTIF,
        ]);

        $t4 = $tambah([
            'nama_penjual' => 'Warung Barokah Anak Kos',
            'lokasi' => 'Lorong Kos Putra Romangpolong',
            'estimasi_jarak_m' => 650,
            'nama_makanan' => 'Nasi Campur Ikan Bakar',
            'deskripsi' => 'Sisa makan siang, dikemas rapi pakai kotak kertas.',
            'harga_asli' => 16000,
            'harga_surplus' => 8500,
            'jumlah_porsi' => 5,
            'sisa_porsi' => 0,
            'batas_waktu' => Carbon::now()->addHours(1),
            'status' => Tawaran::STATUS_HABIS,
        ]);

        $t5 = $tambah([
            'nama_penjual' => 'Warung Mbak Sari',
            'lokasi' => 'Samping Masjid Kampus 2',
            'estimasi_jarak_m' => 230,
            'nama_makanan' => 'Mie Goreng Telur Ceplok',
            'deskripsi' => 'Sisa batch makan siang, sudah lewat batas waktu pengambilan.',
            'harga_asli' => 12000,
            'harga_surplus' => 6000,
            'jumlah_porsi' => 6,
            'sisa_porsi' => 2,
            'batas_waktu' => Carbon::now()->subMinutes(45),
            'status' => Tawaran::STATUS_KEDALUWARSA,
        ]);

        // Contoh pemesanan
        $p1 = Pemesanan::create([
            'tawaran_id' => $t1->id,
            'nama_pemesan' => 'Rahmat Hidayat',
            'jumlah_porsi' => 2,
            'kode_pengambilan' => 'SB-4821',
            'status' => Pemesanan::STATUS_DIAMBIL,
        ]);

        $p2 = Pemesanan::create([
            'tawaran_id' => $t1->id,
            'nama_pemesan' => 'Nurul Aisyah',
            'jumlah_porsi' => 1,
            'kode_pengambilan' => 'SB-5109',
            'status' => Pemesanan::STATUS_MENUNGGU,
        ]);

        $p3 = Pemesanan::create([
            'tawaran_id' => $t2->id,
            'nama_pemesan' => 'Andi Pratama',
            'jumlah_porsi' => 4,
            'kode_pengambilan' => 'SB-2934',
            'status' => Pemesanan::STATUS_DIAMBIL,
        ]);

        $p4 = Pemesanan::create([
            'tawaran_id' => $t4->id,
            'nama_pemesan' => 'Siti Fatimah',
            'jumlah_porsi' => 5,
            'kode_pengambilan' => 'SB-7742',
            'status' => Pemesanan::STATUS_DIAMBIL,
        ]);

        $p5 = Pemesanan::create([
            'tawaran_id' => $t5->id,
            'nama_pemesan' => 'Fajar Ramadhan',
            'jumlah_porsi' => 4,
            'kode_pengambilan' => 'SB-6615',
            'status' => Pemesanan::STATUS_DIAMBIL,
        ]);

        // Contoh penilaian (1 penilaian per pemesanan)
        Penilaian::create([
            'pemesanan_id' => $p1->id,
            'rating' => 5,
            'komentar' => 'Ayamnya masih hangat dan porsinya banyak. Sangat hemat buat anak kos!',
        ]);

        Penilaian::create([
            'pemesanan_id' => $p3->id,
            'rating' => 4,
            'komentar' => 'Enak dan bersih, pengambilan di Kantin FST juga cepat.',
        ]);

        // Contoh laporan masalah untuk uji panel admin
        LaporanMasalah::create([
            'pemesanan_id' => $p4->id,
            'jenis' => LaporanMasalah::JENIS_TIDAK_SESUAI,
            'deskripsi' => 'Isi lauk ikan sedikit lebih kecil dibanding deskripsi yang tertera.',
            'status' => LaporanMasalah::STATUS_DIPROSES,
        ]);

        LaporanMasalah::create([
            'pemesanan_id' => $p5->id,
            'jenis' => LaporanMasalah::JENIS_KEAMANAN_PANGAN,
            'deskripsi' => 'Sambal terasa agak asam menjelang akhir batas waktu pengambilan.',
            'status' => LaporanMasalah::STATUS_BARU,
        ]);
    }
}
