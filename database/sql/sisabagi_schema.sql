-- SisaBagi - Skema Basis Data (MySQL)
-- Kelompok 9 - Pemrograman Berorientasi Objek
CREATE DATABASE IF NOT EXISTS sisabagi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sisabagi;

CREATE TABLE tawaran (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    nama_penjual   VARCHAR(100)  NOT NULL,
    lokasi         VARCHAR(150)  NOT NULL,
    nama_makanan   VARCHAR(100)  NOT NULL,
    deskripsi      TEXT,
    harga_asli     DECIMAL(10,2) NOT NULL,
    harga_surplus  DECIMAL(10,2) NOT NULL,
    jumlah_porsi   INT           NOT NULL,
    sisa_porsi     INT           NOT NULL,
    batas_waktu    DATETIME      NOT NULL,
    status         ENUM('aktif','habis','kedaluwarsa') NOT NULL DEFAULT 'aktif',
    dibuat_pada    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (harga_surplus <= harga_asli),
    CHECK (sisa_porsi >= 0 AND sisa_porsi <= jumlah_porsi)
);

CREATE TABLE pemesanan (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    tawaran_id       INT         NOT NULL,
    nama_pemesan     VARCHAR(100) NOT NULL,
    jumlah_porsi     INT         NOT NULL,
    kode_pengambilan VARCHAR(10) NOT NULL UNIQUE,   -- contoh: SB-4821
    status           ENUM('menunggu','diambil','dibatalkan') NOT NULL DEFAULT 'menunggu',
    waktu_pesan      TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (jumlah_porsi > 0),
    FOREIGN KEY (tawaran_id) REFERENCES tawaran(id) ON DELETE CASCADE
);

CREATE TABLE penilaian (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    pemesanan_id  INT NOT NULL UNIQUE,              -- 1 pemesanan maks. 1 penilaian
    rating        TINYINT NOT NULL,
    komentar      TEXT,
    dibuat_pada   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (rating BETWEEN 1 AND 5),
    FOREIGN KEY (pemesanan_id) REFERENCES pemesanan(id) ON DELETE CASCADE
);

CREATE TABLE laporan_masalah (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    pemesanan_id  INT NOT NULL,
    jenis         ENUM('keamanan_pangan','tidak_sesuai','lainnya') NOT NULL,
    deskripsi     TEXT NOT NULL,
    status        ENUM('baru','diproses','selesai') NOT NULL DEFAULT 'baru',
    dibuat_pada   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pemesanan_id) REFERENCES pemesanan(id) ON DELETE CASCADE
);

-- Dasbor dampak: rekap porsi yang berhasil diselamatkan
CREATE VIEW v_rekap_dampak AS
SELECT
    COUNT(DISTINCT t.id)                     AS total_tawaran,
    COALESCE(SUM(p.jumlah_porsi), 0)         AS total_porsi_terselamatkan,
    COALESCE(SUM(p.jumlah_porsi * t.harga_surplus), 0) AS total_nilai_transaksi
FROM tawaran t
LEFT JOIN pemesanan p ON p.tawaran_id = t.id AND p.status = 'diambil';

-- Data contoh (untuk uji dan screenshot)
INSERT INTO tawaran (nama_penjual, lokasi, nama_makanan, deskripsi, harga_asli, harga_surplus, jumlah_porsi, sisa_porsi, batas_waktu)
VALUES ('Warung Bu Ani', 'Depan Gerbang Kampus 2 UIN', 'Nasi Ayam Geprek', 'Sisa produksi siang', 15000, 8000, 10, 10, DATE_ADD(NOW(), INTERVAL 3 HOUR));
