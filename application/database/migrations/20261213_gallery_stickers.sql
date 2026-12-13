CREATE TABLE IF NOT EXISTS stiker_galeri_wallet (
    id_kartu INT UNSIGNED NOT NULL,
    id_stiker CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    lapisan TINYINT UNSIGNED NOT NULL,
    pengaturan VARCHAR(255) NOT NULL,
    gambar MEDIUMBLOB NOT NULL,
    PRIMARY KEY (id_kartu, id_stiker),
    FOREIGN KEY (id_kartu) REFERENCES kartu_wallet(id_kartu) ON DELETE CASCADE
) ENGINE=InnoDB;
