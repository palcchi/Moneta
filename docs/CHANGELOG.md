# Perubahan Moneta

## Workspace dan studio — 13 Desember 2026

- Sidebar desktop, navigasi bawah pada tablet sentuh dan ponsel, serta status dompet berdasarkan data server.
- Detail kartu memuat status arsip, ID Moneta, serta entri manual yang sudah ada. Riwayat layar asal dan posisi tumpukan dipertahankan.
- Studio memiliki dua warna, arah gradien, pantulan, dan gerakan. Sepuluh aset SVG orisinal menggantikan simbol lama dengan ID yang kompatibel.
- Stiker memiliki skala, rotasi, urutan, urungkan, ulangi, dan reset. Reset mengembalikan susunan terakhir yang tersimpan.
- MariaDB mendapat kolom nullable `material_options`. Migrasi aditif ada di `application/database/migrations/20261213_card_material.sql`. Terapkan sebelum mengganti controller pada instalasi yang sudah ada. Instalasi baru memakai `application/database/moneta.sql`.
- Tidak ada dependensi produksi baru. Editor JavaScript hanya dimuat pada halaman tambah/edit.
