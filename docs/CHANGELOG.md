# Perubahan Moneta

## Workspace dan studio — 13 Desember 2026

- Sidebar desktop, navigasi bawah pada tablet sentuh dan ponsel, serta status dompet berdasarkan data server.
- Detail kartu memuat status arsip, ID Moneta, serta entri manual yang sudah ada. Riwayat layar asal dan posisi tumpukan dipertahankan.
- Studio memiliki dua warna, arah gradien, pantulan, dan gerakan. Sepuluh aset SVG orisinal menggantikan simbol lama dengan ID yang kompatibel.
- Stiker memiliki skala, rotasi, urutan, urungkan, ulangi, dan reset. Reset mengembalikan susunan terakhir yang tersimpan.
- MariaDB mendapat kolom nullable `material_options`. Migrasi aditif ada di `application/database/migrations/20261213_card_material.sql`. Terapkan sebelum mengganti controller pada instalasi yang sudah ada. Instalasi baru memakai `application/database/moneta.sql`.
- Tidak ada dependensi produksi baru. Editor JavaScript hanya dimuat pada halaman tambah/edit.

## Foto kartu dan logo M

- Studio menerima JPG, PNG, dan WebP. Hosting memvalidasi gambar, membuat JPEG hingga 1.280 piksel, dan menyimpan foto dengan akses berbasis kepemilikan kartu.
- Kartu tanpa foto memakai warna palet yang stabil setelah disimpan, dengan wordmark Moneta dan efek cahaya menyapu yang mengikuti reduced motion.
- UI stiker dilepas. Susunan lama tetap disimpan di database.
- Terapkan `application/database/migrations/20261213_card_photo.sql` sebelum mengganti aplikasi. PHP GD diperlukan untuk unggah foto.

## Aksen pink dan kartu dengan kedalaman

- Kartu memakai rasio 1,6, tepi berlapis, tilt ringan untuk pointer, dan pantulan lembut berbasis CSS. Chip pada visual kartu bank bersifat ilustratif.
- Huruf M simetris dipakai sendiri pada kartu dan digabung dengan `oneta` di navigasi.
- Dashboard menampilkan status total saldo yang belum tersambung dan akses ke kartu serta tiket QR.
- Editor memberi saran penerbit dari daftar internal. Pilihan teks tetap bebas untuk mendukung penerbit lain.
- Rilis ini tidak menambah skema atau koneksi bank. Tampilan jaringan kartu pada GitHub Pages memakai data contoh.
