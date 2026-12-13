# Laporan QA Moneta

Lihat [rilis Orbital Studio dan hasil QA terbaru](SPATIAL_STUDIO.md). Bagian di bawah mendokumentasikan iterasi sebelumnya.

## Ringkasan

Rilis diterapkan di [InfinityFree](https://moneta.ct.ws/index.php/dashboard). Tampilan lama berupa kartu bertumpuk dan dock horizontal. Rilis menambahkan workspace desktop, informasi status yang jujur, serta kontrol personalisasi yang dapat disimpan. Screenshot sebelum, sesudah, dan studio diperoleh langsung dari situs live, dengan rekaman uji terpisah dari dompet pengguna.

| Pemeriksaan | Hasil |
|---|---|
| Dashboard desktop live | Sidebar fixed, dua kartu yang sudah tersimpan tampil, tab aktif terlihat |
| Detail dan kembali | Kartu detail muncul dengan nama View Transition yang sama. Kembali memulihkan posisi 02 / 02 |
| Angka bergulir | Digit berubah saat kartu aktif berpindah |
| Kartu lama | Stiker Nova dan Love dari ID lama tetap muncul setelah migrasi |
| Editor studio | Sepuluh SVG termuat. Drag dan snap diuji, termasuk posisi 74% × 52%. Keyboard, ukuran, rotasi, urutan lapisan, urungkan, ulangi, dan reset diuji |
| Persistensi live | Warna kedua, arah 207°, pantulan 58%, gerakan dimatikan, skala 125%, rotasi 30°, dan urutan lapisan tetap setelah simpan dan refresh |
| Tiket | Tiket uji yang tersimpan tetap dapat membuka kembali gambar QR |
| Data finansial | Detail membaca riwayat manual yang terkait dengan kartu. Saldo bank berstatus belum terhubung |
| Validasi kode | Parser PHP untuk file yang diubah, pemeriksaan sintaks JS, dan `git diff --check` |
| Reflow | Dashboard dan studio pada 320, 375, 390, 430, 768, 1024, 1280, 1440, 1920 px. Semua lulus pemeriksaan overflow dengan Chrome lokal memakai salinan markup live yang disanitasi |
| Aksesibilitas otomatis | axe WCAG A/AA tidak menemukan pelanggaran pada dashboard dan studio di 390 dan 1440 px pada sampel yang diuji. Ini bukan audit aksesibilitas menyeluruh |
| Reduced motion | Uji lokal memastikan pantulan dan animasi digit dinonaktifkan |
| Performa lokal | Sampel desktop 1440 px pada loopback dengan reduced motion mencatat LCP 68 ms, CLS 0, transfer aset sekitar 228 KB tanpa kompresi jaringan. INP dan angka lapangan hosting belum diukur |

## Batasan

- Menu Akun tampil. Masuk dan keluar Google belum diuji ujung ke ujung karena URL callback di domain sendiri belum aktif.
- Saldo bank, top-up, transfer, dan transaksi eksternal memerlukan penyedia data dan pembayaran. Catatan lama bukan sumber saldo.
- Dukungan motion diuji dengan Chromium. Safari dan Firefox pada perangkat fisik belum diuji. Klik yang dikirim saat pergantian dokumen yang sangat cepat terkadang perlu diulang di Chrome cloud.
- Pengujian otomatis memakai Chrome dan axe dalam lingkungan uji, tanpa mengubah dependensi produksi. Kontras pada semua kemungkinan warna kartu pilihan pengguna dan semua kombinasi pembaca layar belum diuji.

## Permukaan kode yang berubah

Controller kartu, helper validasi, schema dan migrasi, shell dashboard, form serta detail kartu, gaya workspace, skrip gerakan dan editor, dan sepuluh SVG pada `asset/img/stickers/`.
