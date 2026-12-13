CREATE DATABASE IF NOT EXISTS moneta
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE moneta;

CREATE TABLE IF NOT EXISTS kartu (
    id_kartu INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama_kartu VARCHAR(40) NOT NULL,
    warna VARCHAR(12) NOT NULL,
    status ENUM('aktif', 'arsip') NOT NULL DEFAULT 'aktif',
    dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_kartu INT UNSIGNED NOT NULL,
    jenis ENUM('topup', 'bayar') NOT NULL,
    nominal INT UNSIGNED NOT NULL,
    keterangan VARCHAR(120) NOT NULL,
    referensi CHAR(32) NOT NULL UNIQUE,
    dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_transaksi_kartu (id_kartu, id_transaksi),
    FOREIGN KEY (id_kartu) REFERENCES kartu(id_kartu)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS acara (
    id_acara INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama_acara VARCHAR(80) NOT NULL UNIQUE,
    lokasi VARCHAR(80) NOT NULL,
    waktu DATETIME NOT NULL,
    harga INT UNSIGNED NOT NULL,
    tema VARCHAR(12) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tiket (
    id_tiket INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_acara INT UNSIGNED NOT NULL,
    id_transaksi INT UNSIGNED NOT NULL UNIQUE,
    kode CHAR(20) NOT NULL UNIQUE,
    dipakai_pada DATETIME DEFAULT NULL,
    FOREIGN KEY (id_acara) REFERENCES acara(id_acara),
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi)
) ENGINE=InnoDB;

INSERT IGNORE INTO acara (nama_acara, lokasi, waktu, harga, tema) VALUES
    ('Senja di Kampus', 'Taman Fakultas', '2027-01-16 17:00:00', 25000, 'koral'),
    ('Layar Tengah Malam', 'Aula Utama', '2027-01-23 19:00:00', 18000, 'biru'),
    ('Pasar Kreatif', 'Selasar Kampus', '2027-02-06 10:00:00', 12000, 'hijau');
