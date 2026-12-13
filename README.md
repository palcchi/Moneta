# Moneta

Moneta menyimpan referensi kartu bank dan uang elektronik, catatan transaksi manual, serta tiket yang sudah kamu punya. Tampilan dompet dirancang untuk layar ponsel dan memakai empat desain kartu Moneta, yaitu Ink, Tide, Bloom, dan Pulse.

- **Kartu** menyimpan nama, penerbit, jenis, dan empat digit terakhir opsional. Data seperti nomor lengkap, PIN, atau CVV tidak diminta.
- **Tiket** memindai QR dari kamera atau foto, menyimpan isi QR dan detail tiket, lalu menampilkan kembali QR. Input manual tersedia. Moneta menggunakan QR berbasis teks dan isi QR yang disimpan mungkin perlu diperbarui jika penerbit memakai QR dinamis. Akses kamera memerlukan konteks aman dan izin browser.
- **Catatan** menyimpan pengeluaran atau uang masuk yang dimasukkan manual.

Setiap dompet dihubungkan dengan cookie acak di profil browser. Pakai profil browser yang sama untuk membuka isi dompet kembali. Menghapus cookie membuat dompet tadi tidak dapat dibuka dari profil tersebut. Aplikasi ini dirancang sebagai proyek kelas dan cocok untuk mencatat kartu atau tiket contoh.

## Jalankan secara lokal

Perlu PHP 8 dengan ekstensi `mysqli` dan `mbstring` serta MySQL atau MariaDB dengan InnoDB. Dari folder repo, impor skema dan mulai server.

```sh
mysql -u root -p < application/database/moneta.sql
MONETA_DB_USER=root MONETA_DB_PASSWORD='kata_sandi' MONETA_BASE_URL=http://127.0.0.1:8000/ php -S 127.0.0.1:8000
```

Buka [http://127.0.0.1:8000](http://127.0.0.1:8000). Database default adalah `moneta` di `127.0.0.1:3306`. Alamatnya bisa diubah dengan `MONETA_DB_NAME`, `MONETA_DB_HOST`, atau `MONETA_DB_PORT`.

Untuk memperbarui instalasi demo sebelumnya, impor kembali skema yang baru. Tiga tabel fitur dompet dibuat berdampingan dengan tabel lama. Kartu, transaksi, dan tiket simulasi versi lama tidak dimasukkan ke dompet pribadi. Untuk Endor, gunakan `MONETA_BASE_URL` atau konfigurasi `/app/` seperti instalasi sebelumnya dan pastikan InnoDB aktif.

## Struktur

Aplikasi mengikuti struktur CodeIgniter 3 dari template klinik. File fitur ada di `application/controllers/`, `application/models/`, dan `application/views/`. Logo disimpan di `asset/img/moneta-mark.png` dan dipakai di navigasi, kartu, dan ikon tab.

Pemindai memakai jsQR 1.4.0 (Apache 2.0). Pembuat QR memakai qrcode-generator 1.4.4 (MIT). Lisensi tersedia di `asset/js/`.
