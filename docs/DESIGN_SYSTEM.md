# Sistem desain Moneta

Lihat [rilis Orbital Studio dan hasil QA terbaru](SPATIAL_STUDIO.md). Bagian di bawah mendokumentasikan iterasi sebelumnya.

Workspace desktop memakai sidebar 224 px, ruang kerja dengan batas lebar, dan grid kartu serta status dompet. Tablet sentuh memakai susunan satu kolom dan navigasi bawah yang menghormati safe area.

| Token | Nilai | Pemakaian |
|---|---|---|
| Latar | `#f5f5f2` | Area kerja |
| Teks | `#1b1c1a`, `#555953` | Judul dan informasi sekunder |
| Aksi | `#23392e` | Tombol utama dan fokus visual |
| Spasi | 8, 12, 16, 24, 32, 48 px | Gutter dan kelompok konten |
| Radius | 10, 16, 18 px | Kontrol, panel, kartu |
| Target | 44 px untuk tombol utama dan katalog | Interaksi sentuh |

Tampilan kartu memakai satu komposisi Black titanium atau Silver brushed. Dua aksen dan arah gradien dapat diubah. Lapisan di tepi kartu menjaga keterbacaan saat warna pantulan berubah. Stiker vektor menggunakan foil warna di dalam siluet terpisah.

Referensi yang diterapkan mencakup [Apple Wallet](https://www.apple.com/wallet/) untuk kartu sebagai fokus, [Linear](https://linear.app/) untuk susunan workspace, dan [WCAG 2.2](https://www.w3.org/TR/WCAG22/) untuk pemeriksaan aksesibilitas.
