CREATE TABLE IF NOT EXISTS foto_kartu_wallet (
    id_kartu INT UNSIGNED PRIMARY KEY,
    revisi CHAR(16) NOT NULL,
    gambar MEDIUMBLOB NOT NULL,
    FOREIGN KEY (id_kartu) REFERENCES kartu_wallet(id_kartu) ON DELETE CASCADE
) ENGINE=InnoDB;
