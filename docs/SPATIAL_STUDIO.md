# Audit dan integrasi Orbital Studio

## Dompet dan stiker

GitHub Pages membuka tumpukan kartu. Ketuk kartu, pilih Desain, Stiker, atau Detail, lalu simpan. Data tersimpan di browser dan pilihan dari studio versi lama dimuat ke kartu pertama. PHP menggunakan galeri dan renderer yang sama dengan penyimpanan per pemilik.

Stiker baru memakai tampilan biasa. Ketuk untuk menempel, seret untuk memindahkan, atau buka pengaturan posisi. Koleksi lokal memuat 24 gambar Noto Emoji karya Google Inc. yang dirasterisasi dari koleksi Iconify (Apache 2.0, lihat [lisensi](studio/noto.LICENSE.txt)). Pencarian mengirim kata pencarian ke API Iconify dan hanya memakai hasil Noto. Gambar galeri diproses di browser. Stiker dari versi lama mempertahankan tampilan tersimpan.

## Audit baseline

Audit dilakukan pada `a305928`. Aplikasi PHP CodeIgniter 3 mengikuti alur Controller → Model → View. Rute kartu, tiket, pemindai QR, autentikasi dan sesi tamu sudah terpisah. Dalam baseline, studio PHP dan demo Pages merender kartu dengan CSS dan menyimpan pilihan stiker yang telah ditentukan. Preview juga tidak memulihkan kustomisasi dari penyimpanan lokal. Dua aset GLB kartu memiliki bodi 85,60 × 53,98 × 0,76 mm dengan mesh terpisah untuk muka dan belakang.

Kartu pada daftar tetap ringan. Studio dan detail memuat renderer secara progresif. Foto, arsip, detail, dan riwayat tetap memakai rute dan model kartu yang sudah ada. Data stiker lama tetap diterima untuk rendering kartu lama. Fitur yang memerlukan issuer, pemroses pembayaran, integrasi tiket, atau kemampuan native perlu integrasi tersendiri.

## Tampilan dan aksesibilitas

Orbital Coin digunakan di studio, kartu, dan layar pass. Antarmuka memakai Carbon, Cloud, Silver dan putih. Aksen dapat diubah dari kontrol kartu. Studio memakai dua kolom pada desktop dan urutan pratinjau lalu alat pada layar tablet dan ponsel. Kontrol posisi, ukuran, rotasi, lapisan dan pembalikan kartu tersedia dengan keyboard. Status impor, pengeditan, dan simpan diumumkan lewat live region.

File `asset/studio/` berisi modul sumber. Situs statis dan halaman PHP memuat distribusi yang sama dari `docs/studio/`. Untuk membuat ulang bundel dengan Three.js 0.179.1 dan esbuild 0.25.9, jalankan dari akar repo setelah kedua paket tersedia pada lingkungan build.

```sh
esbuild asset/studio/studio.js asset/studio/scene.js --bundle --splitting \
  --format=esm --minify --legal-comments=inline --target=safari16.4 --outdir=docs/studio
```

## Motion

- Kamera perspektif dan bodi GLB menghasilkan sisi depan, belakang serta ketebalan kartu. Material fisik Silver, Black Titanium, Chrome, dan Iridescent berbagi lingkungan refleksi lokal. Cahaya aksen bergerak perlahan.
- Tilt dan flip memakai pegas teredam. Saat stiker diseret, koordinat pointer diproyeksikan ke bidang kartu, dan posisi yang disimpan dinormalisasi. Stack dan angka index bergulir tetap ditangani oleh komponen dompet.
- Stiker memakai mesh bersegmen 24 × 24 dengan tekstur alfa. Dalam sekitar 740 ms, permukaan melengkung, turun, lalu menempel dari satu sudut ke sudut lainnya. Bayangan kontak dan dorongan kartu berubah selama sentuhan. Mode 2D mempertahankan pengeditan. Reduced motion menerapkan perubahan langsung.
- Renderer dimuat hanya pada studio/detail dan berhenti ketika 2D dipilih atau area kartu di luar viewport. Gambar impor dinormalisasi ke maksimum 256 px per sisi untuk membatasi tekstur dan penyimpanan.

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
| Chromium pada 1440 × 1000, 820 × 1180 dan 390 × 844 | WebGL, flip, import JPG/PNG, hapus/pulihkan latar, ukuran dan rotasi keyboard, finishing, lapisan, undo/redo, simpan-muat ulang, tanpa overflow horizontal |
| Fallback | WebGL dimatikan, reduced motion, PNG transparan, penolakan lebih dari 5 MB dan pemulihan ketika latar tidak dapat dipisahkan |
| PHP 8.4 + MariaDB 11.8 | Buat/edit kartu, foto dan stiker, format PNG dan aturan cache, penolakan akses antar sesi, token CSRF, penolakan URL stiker eksternal, hapus stiker, tiket dan detail |
| Situs PHP publik | Deployment dan Google OAuth perlu siklus verifikasi terpisah |

Pass dapat dicari dan dikategorikan, kartu dapat dicari, difilter dan disematkan, QR dapat diperbesar dalam dialog. Akses kamera perangkat, kecerahan sistem, pembacaan NFC kartu bank, data finansial langsung, QR dinamis penerbit, sinkronisasi akun OAuth di hosting, dan cache offline pass memerlukan verifikasi atau integrasi tambahan. Pencatatan manual lama tetap dapat dibuka di detail kartu. Pengujian responsive memakai Chromium dengan profil ukuran layar, sehingga hasilnya tidak menggantikan uji Safari atau perangkat iOS fisik.
