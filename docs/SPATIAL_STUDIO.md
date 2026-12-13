# Audit dan integrasi Orbital Studio

## Dompet dan stiker

GitHub Pages membuka tumpukan kartu. Pilih Edit kartu, buka Desain, Stiker, atau Detail, lalu simpan. Data tersimpan di browser dan pilihan dari studio versi lama dimuat ke kartu pertama. PHP menggunakan galeri dan renderer yang sama dengan penyimpanan per pemilik.

Stiker baru memakai tampilan biasa. Ketuk untuk menempel, seret untuk memindahkan, atau buka pengaturan posisi. Koleksi lokal memuat 24 gambar Noto Emoji karya Google Inc. yang dirasterisasi dari koleksi Iconify (Apache 2.0, lihat [lisensi](studio/noto.LICENSE.txt)). Pencarian mengirim kata pencarian ke API Iconify dan hanya memakai hasil Noto. Gambar galeri diproses di browser. Stiker dari versi lama mempertahankan tampilan tersimpan.

## Tampilan dan interaksi

Kartu datar memakai gradient dari warna masing-masing kartu. Kartu baru memperoleh warna acak dan menyimpan pilihan itu. Pengguna juga dapat mengacak warna secara manual, memilih palet, atau memasang foto sampul. Tumpukan kartu bergeser saat pengguna berpindah kartu. Pengguna bisa menggeser stiker secara langsung atau menyesuaikan posisi, ukuran, rotasi, dan urutan dengan keyboard.

Modul sumber berada di `asset/studio/`. GitHub Pages dan aplikasi PHP memuat bundel yang sama dari `docs/studio/`. Jalankan dari akar repo dengan esbuild 0.25.9 tersedia untuk membuat bundel.

```sh
esbuild asset/studio/studio.js --bundle --format=esm --minify --target=safari16.4 --outfile=docs/studio/studio.js
```

## Migrasi database

- Instalasi baru memakai `application/database/moneta.sql`.
- Instalasi lama memakai migrasi material kartu, foto, dan studio dari direktori `application/database/migrations/` sesuai kolom/tabel yang sudah ada. Jalankan `20261213_gallery_stickers.sql` untuk menambahkan tabel stiker. Jalankan `20261213_wallet_organizing.sql` satu kali untuk kolom pin dan kategori pass. Skema instalasi baru sudah mencakup keduanya.
- `kartu_wallet.stickers` sebelumnya tetap tersimpan. Kartu lama menampilkan stiker yang sudah ada lewat panel desain sebelumnya. `material_options` menampung pilihan finishing tambahan. `stiker_galeri_wallet` menyimpan posisi, urutan, dan PNG terenkode ulang per kartu.
- PHP membutuhkan GD untuk mengodekan ulang gambar. Untuk menampung foto kartu dan stiker dalam satu POST, PHP sebaiknya memakai `upload_max_filesize=5M` atau lebih dan `post_max_size=10M` atau lebih. Bila unggahan gagal, periksa juga batas request dari hosting.

## Keamanan

- Maksimum enam stiker, foto sumber 5 MB dan 16 MP, PNG stiker 256 px per sisi. Server menerima PNG data URL terikat pada ukuran tersebut dan mengodekan ulang dengan GD, mempertahankan alpha tanpa metadata sumber. URL eksternal tidak diambil.
- Gambar tersimpan hanya dapat diambil lewat penggabungan kartu dan identitas pemilik aktif. Respons gambar bersifat private/no-store dengan nosniff. Update berjalan dalam transaksi yang mengunci kartu pemilik. Form POST menggunakan token CSRF CodeIgniter.
- Penghapusan stiker menyimpan susunan terbaru dan mencabut akses gambar yang dihapus. Foto atau stiker sesi tamu berbeda mengembalikan 404. Kartu hanya menerima empat digit terakhir yang opsional.
- Penghapusan latar bekerja lokal untuk warna latar tepi yang seragam. Foto dengan latar saling tumpang tindih dapat dipulihkan dan digunakan utuh. Tidak ada pengiriman ke layanan penghapus latar.

## QA dan cakupan

| Pengujian | Hasil lokal |
|---|---|
| PHP 8.4 + MariaDB 11.8 | Buat/edit kartu, foto dan stiker, format PNG dan aturan cache, penolakan akses antar sesi, token CSRF, penolakan URL stiker eksternal, hapus stiker, tiket dan detail |
| Situs PHP publik | Deployment dan Google OAuth perlu siklus verifikasi terpisah |

Pass dapat dicari dan dikategorikan, kartu dapat dicari, difilter dan disematkan, QR dapat diperbesar dalam dialog. Akses kamera perangkat, kecerahan sistem, pembacaan NFC kartu bank, data finansial langsung, QR dinamis penerbit, sinkronisasi akun OAuth di hosting, dan cache offline pass memerlukan verifikasi atau integrasi tambahan. Pencatatan manual lama tetap dapat dibuka di detail kartu. Pengujian responsive memakai Chromium dengan profil ukuran layar, sehingga hasilnya tidak menggantikan uji Safari atau perangkat iOS fisik.
