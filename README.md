# SisaBagi

## Deskripsi
SisaBagi merupakan aplikasi berbasis web yang dibangun menggunakan framework Laravel untuk membantu pengelolaan tawaran, pemesanan, kode pengambilan, penilaian, laporan masalah, serta rekap dampak.

## Fitur Sistem
- Katalog & Pengelolaan Tawaran (tambah, ubah, detail, serta penandaan tawaran kedaluwarsa)
- Pemesanan & Cek Kode Pengambilan
- Dashboard Penjual & Dashboard Dampak
- Penilaian & Laporan Masalah
- Panel Admin

## Teknologi yang Digunakan
- PHP
- Laravel
- HTML
- CSS
- JavaScript
- Database (terdapat migration, seeder, dan skema SQL)

## Cara Menjalankan
1. Clone repository ini.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`.
4. Buat database dan sesuaikan konfigurasi database pada file `.env`.
5. Jalankan `php artisan key:generate`.
6. Jalankan `php artisan migrate` (dan `php artisan db:seed` jika ingin mengisi data awal).
7. Jalankan `php artisan serve`.

## Repository
https://github.com/mutma932-afk/innah
