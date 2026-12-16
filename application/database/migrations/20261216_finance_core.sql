CREATE TABLE IF NOT EXISTS dompet_keuangan (
    id_dompet INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    pemilik CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    nama VARCHAR(60) NOT NULL,
    jenis ENUM('tunai','bank','emoney') NOT NULL,
    referensi CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    UNIQUE KEY uq_dompet_referensi (referensi),
    KEY idx_dompet_pemilik (pemilik, id_dompet)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS entri_dompet (
    id_entri BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_dompet INT UNSIGNED NOT NULL,
    jenis ENUM('awal','masuk','keluar','pindah_masuk','pindah_keluar') NOT NULL,
    nominal BIGINT NOT NULL,
    kategori VARCHAR(30) NOT NULL DEFAULT '',
    catatan VARCHAR(120) NOT NULL DEFAULT '',
    tanggal DATE NOT NULL,
    referensi CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    UNIQUE KEY uq_entri_referensi (referensi),
    KEY idx_entri_dompet_tanggal (id_dompet, tanggal, id_entri),
    CONSTRAINT fk_entri_dompet FOREIGN KEY (id_dompet) REFERENCES dompet_keuangan (id_dompet)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS kartu_dompet (
    id_kartu INT UNSIGNED NOT NULL PRIMARY KEY,
    id_dompet INT UNSIGNED NOT NULL,
    KEY idx_kartu_dompet (id_dompet),
    CONSTRAINT fk_kartu_dompet_dompet FOREIGN KEY (id_dompet) REFERENCES dompet_keuangan (id_dompet)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
