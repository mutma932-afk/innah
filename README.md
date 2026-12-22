# SisaBagi — Platform Penyelamatan Makanan Surplus Kampus (Laravel 11)

Aplikasi web responsif berbasis **Laravel 11** untuk **Laporan Tugas Akhir Pemrograman Berorientasi Objek (PBO) — Kelompok 9**, Program Studi Teknik Informatika, Fakultas Sains dan Teknologi, UIN Alauddin Makassar (2026).

**Anggota Kelompok 9:**
- Mutmainnah (60200125115)
- Muhammad Taufiq (60200125042)
- Muhammad Fadhil Saharuddin (60200125080)

---

## Fitur Utama Sesuai Laporan PBO

1. **Unggah Makanan Surplus (`/tawaran/buat`)**
   - Formulir singkat (< 1 menit): nama penjual, lokasi, nama menu, deskripsi, foto (opsional bila migration tambahan dijalankan), harga asli, harga surplus, jumlah porsi, batas waktu pengambilan, dan **klausul tanggung jawab kelayakan makanan**.
2. **Pencarian, Pengurutan & Notifikasi Pasif (`/`)**
   - Cari berdasarkan menu, penjual, atau lokasi.
   - Filter status (`aktif`, `habis`, `kedaluwarsa`, `semua`).
   - Urutkan berdasarkan **sisa waktu tercepat**, **harga termurah**, **jarak terdekat/lokasi**, atau **terbaru**.
   - **Notifikasi pasif** (banner promo dalam aplikasi, tanpa push notification otomatis).
   - Sinkronisasi otomatis tawaran yang melewati `batas_waktu` menjadi `kedaluwarsa`.
3. **Pemesanan & Kode Pengambilan (`/tawaran/{id}` & `/pesanan/{kode}`)**
   - Pengurangan stok (`sisa_porsi`) otomatis dalam **database transaction + `lockForUpdate()`**.
   - Menghasilkan kode pengambilan unik berformat `SB-XXXX` (contoh: `SB-4821`).
   - Halaman tiket/bukti pesanan untuk *self pickup* (pembayaran tunai/transfer langsung di lokasi).
   - Fitur **Cek Pesanan (`/pesanan/cek`)** tanpa login.
   - Pembatalan pesanan otomatis mengembalikan stok `sisa_porsi`.
4. **Penilaian & Laporan Masalah (`/pesanan/{kode}`)**
   - Penilaian kualitas & kebersihan (rating 1–5 + komentar), maksimal **1 penilaian per pemesanan** setelah status `diambil`.
   - Laporan masalah (`keamanan_pangan`, `tidak_sesuai`, `lainnya`).
5. **Dasbor Penjual (`/dasbor/penjual`)**
   - Filter per penjual, ringkasan porsi terjual, porsi tersisa, pendapatan tambahan, potensi menunggu.
   - Rekap **jam surplus yang sering terjadi** (pengelompokan jam sederhana, non-AI).
   - Kelola pesanan (tandai diambil / batalkan) dan kelola tawaran (edit / tutup / hapus).
6. **Dasbor Dampak Kampus (`/dasbor/dampak`)**
   - Membaca langsung dari SQL View **`v_rekap_dampak`**.
   - Menampilkan total porsi terselamatkan, estimasi penghematan mahasiswa, nilai transaksi penjual, estimasi sampah organik dicegah, distribusi status, rekap per penjual, **ekspor CSV**, dan tombol **cetak laporan**.
7. **Panel Admin (`/admin`)**
   - Tindak lanjut laporan masalah (`baru` -> `diproses` -> `selesai`), prioritas `keamanan_pangan`, lihat ulasan terbaru, dan bekukan/nonaktifkan tawaran bila diperlukan.

### Batasan Tahap Awal (Sesuai Out of Scope Laporan)
- Tanpa login, registrasi akun, atau verifikasi penjual.
- Tanpa kurir / ojek daring (*self pickup*).
- Tanpa pembayaran digital terintegrasi.
- Tanpa push notification / pengingat otomatis (hanya notifikasi pasif in-app).
- Tanpa AI prediksi permintaan (hanya rekap data sederhana).

---

## Penerapan Konsep PBO dalam Proyek

- **Enkapsulasi**: Aturan mutasi stok (`kurangiStok()`, `kembalikanStok()`), validasi Form Request, serta accessor domain (`persentase_diskon`, `hemat_per_porsi`, `sisa_waktu_teks`) di dalam class `Tawaran` dan `Pemesanan`.
- **Abstraksi & Polimorfisme**: Interface `App\Contracts\KodePengambilanGeneratorInterface` diimplementasikan oleh `App\Services\KodePengambilanService` dan di-bind melalui Service Container (`AppServiceProvider`).
- **Inheritance (Pewarisan)**: Seluruh service domain mewarisi `App\Services\BaseService` untuk pengelolaan transaksi database bersama; seluruh model mewarisi `Illuminate\Database\Eloquent\Model`.
- **Separation of Concerns**: Pemisahan jelas antara `Models`, `Services`, `Contracts`, `Http/Requests`, `Http/Controllers`, dan `resources/views`.

---

## Struktur Basis Data

Proyek ini **100% kompatibel** dengan `sisabagi_schema.sql` (`database/sql/sisabagi_schema.sql`):
- Tabel: `tawaran`, `pemesanan`, `penilaian`, `laporan_masalah`
- View: `v_rekap_dampak`

Tersedia pula migration opsional `2026_01_01_000006_add_optional_foto_jarak_to_tawaran_table.php` untuk mengaktifkan kolom nullable `foto` dan `estimasi_jarak_m`. Aplikasi mendeteksi keberadaan kolom tersebut secara otomatis (`Schema::hasColumn`), sehingga **tidak akan error** baik memakai skema SQL asli maupun memakai Laravel Migration.

---

## Cara Menjalankan di Komputer Lokal (XAMPP / Laragon / Terminal)

### Prasyarat
- PHP >= 8.2 (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- Composer
- MySQL / MariaDB (XAMPP / Laragon)

### Langkah 1 — Install Dependency Laravel
Masuk ke folder `sisabagi`, lalu jalankan:
```bash
composer install
cp .env.example .env
php artisan key:generate
```
*(Pengguna Windows PowerShell/CMD: gunakan `copy .env.example .env`)*

### Langkah 2 — Atur Koneksi Database di `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sisabagi
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 3 — Pilih Salah Satu Cara Setup Database

**Opsi A — Impor langsung `sisabagi_schema.sql` (Sesuai Tugas):**
1. Buka phpMyAdmin atau MySQL CLI, lalu impor file `database/sql/sisabagi_schema.sql`.
2. Langsung lanjut ke Langkah 4 (default `SESSION_DRIVER=file` dan `CACHE_STORE=file` sudah disetel sehingga tidak butuh tabel tambahan!).

**Opsi B — Pakai Migration + Seeder Laravel (Mengaktifkan Upload Foto & Estimasi Jarak):**
1. Buat database kosong bernama `sisabagi` di phpMyAdmin/MySQL.
2. Jalankan:
```bash
php artisan migrate --seed
php artisan storage:link
```

### Langkah 4 — Jalankan Server Lokal
```bash
php artisan serve
```
Buka browser ke `http://127.0.0.1:8000`.

### Opsional: Scheduler Kedaluwarsa
Status kedaluwarsa otomatis diperbarui setiap kali halaman tawaran/dasbor dibuka. Anda juga bisa menjalankannya lewat CLI:
```bash
php artisan sisabagi:update-kedaluwarsa
```

### Menjalankan Pengujian Otomatis (PHPUnit)
```bash
php artisan test
```
