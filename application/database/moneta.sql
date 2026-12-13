CREATE DATABASE IF NOT EXISTS moneta
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE moneta;

CREATE TABLE IF NOT EXISTS kartu_wallet (
    id_kartu INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    pemilik CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    nama_kartu VARCHAR(40) NOT NULL,
    penerbit VARCHAR(40) NOT NULL,
    jenis ENUM('bank', 'emoney', 'lainnya') NOT NULL,
    digit_akhir CHAR(4) NOT NULL DEFAULT '',
    template VARCHAR(12) NOT NULL,
    finish ENUM('black', 'silver') NOT NULL DEFAULT 'black',
    accent CHAR(7) NOT NULL DEFAULT '#8c79ff',
    stickers TEXT DEFAULT NULL,
    material_options VARCHAR(250) DEFAULT NULL,
    pin TINYINT(1) NOT NULL DEFAULT 0,
    arsip TINYINT(1) NOT NULL DEFAULT 0,
    INDEX idx_kartu_wallet (pemilik, arsip, id_kartu)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS catatan_wallet (
    id_catatan INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_kartu INT UNSIGNED NOT NULL,
    arah ENUM('masuk', 'keluar') NOT NULL,
    nominal INT UNSIGNED NOT NULL,
    keterangan VARCHAR(120) NOT NULL,
    tanggal DATE NOT NULL,
    referensi CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL UNIQUE,
    INDEX idx_catatan_wallet (id_kartu, tanggal, id_catatan),
    FOREIGN KEY (id_kartu) REFERENCES kartu_wallet(id_kartu)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tiket_wallet (
    id_tiket INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    pemilik CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    nama_tiket VARCHAR(80) NOT NULL,
    kategori VARCHAR(16) NOT NULL DEFAULT 'event',
    lokasi VARCHAR(80) NOT NULL DEFAULT '',
    tanggal DATE DEFAULT NULL,
    kode TEXT NOT NULL,
    sidik_kode CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    arsip TINYINT(1) NOT NULL DEFAULT 0,
    UNIQUE KEY idx_kode_wallet (pemilik, sidik_kode),
    INDEX idx_tiket_wallet (pemilik, arsip, id_tiket)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS foto_kartu_wallet (
    id_kartu INT UNSIGNED PRIMARY KEY,
    revisi CHAR(16) NOT NULL,
    gambar MEDIUMBLOB NOT NULL,
    FOREIGN KEY (id_kartu) REFERENCES kartu_wallet(id_kartu) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS stiker_galeri_wallet (
    id_kartu INT UNSIGNED NOT NULL,
    id_stiker CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    lapisan TINYINT UNSIGNED NOT NULL,
    pengaturan VARCHAR(255) NOT NULL,
    gambar MEDIUMBLOB NOT NULL,
    PRIMARY KEY (id_kartu, id_stiker),
    FOREIGN KEY (id_kartu) REFERENCES kartu_wallet(id_kartu) ON DELETE CASCADE
) ENGINE=InnoDB;
