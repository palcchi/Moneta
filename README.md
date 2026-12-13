# Moneta

Moneta adalah simulasi e-wallet kampus berbasis CodeIgniter 3.1.13, Bootstrap 4.6, dan MySQL/MariaDB. Satu kartu punya satu saldo. Demo ini memakai satu ruang data lokal untuk presentasi kelas.

- **Dompet** menampilkan kartu virtual bertumpuk, saldo total kartu aktif, dan transaksi terbaru.
- **Kartu** mendukung tambah, lihat, edit nama atau warna, serta arsip kartu bersaldo nol. Kode kartu berasal dari ID database.
- **Riwayat** mencatat top up dan pembayaran. Filter tersedia untuk kartu dan jenis transaksi.
- **Tiket** memungkinkan pembelian tiket acara dengan saldo kartu. Pembayaran dan tiket disimpan dalam satu transaksi database. QR berisi kode tiket, dan tombol simulasi mengubah status tiket menjadi sudah dipakai satu kali.

## Jalankan secara lokal

Perlu PHP 8 dengan ekstensi `mysqli` dan `mbstring`, serta MySQL atau MariaDB. Jalankan dari folder repo.

1. Impor skema dan tiga acara contoh.

   ```sh
   mysql -u root -p < application/database/moneta.sql
   ```

2. Mulai server lokal. Sesuaikan nama pengguna dan kata sandi dengan akun database kamu.

   ```sh
   MONETA_DB_USER=root MONETA_DB_PASSWORD='kata_sandi' php -S 127.0.0.1:8000
   ```

3. Buka [http://127.0.0.1:8000](http://127.0.0.1:8000).

Default database adalah `moneta` di `127.0.0.1:3306`. Ubah melalui `MONETA_DB_NAME`, `MONETA_DB_HOST`, atau `MONETA_DB_PORT` bila perlu. Untuk XAMPP, taruh repo di `htdocs/Moneta`, impor skema dari phpMyAdmin, lalu buka `http://localhost/Moneta/`. Atur `MONETA_BASE_URL` bila proyek memakai alamat atau port khusus.

## Struktur

```text
application/
  config/          Konfigurasi routes, database, dan autoload
  controllers/    Dashboard, Kartu, Transaksi, Tiket
  models/         M_kartu, M_transaksi, M_tiket
  views/          Header, footer, dashboard, serta view tiap fitur
  helpers/        Format Rupiah, tanggal, dan kode kartu
  database/       Skema dan data acara contoh
asset/            Bootstrap, CSS Moneta, JavaScript, dan generator QR lokal
system/           CodeIgniter bawaan template klinik
```

## Alur demo

1. Buat kartu **Kantin**, lalu top up **Rp50.000**.
2. Bayar **Rp15.000**. Saldo menjadi **Rp35.000**.
3. Beli tiket **Senja di Kampus** seharga **Rp25.000**. Saldo menjadi **Rp10.000**.
4. Buka tiket dari **Tiket saya** untuk melihat jadwal, lokasi, dan QR. Pilih **Simulasikan pakai tiket** untuk mengubah statusnya.
5. Uji pembayaran **Rp11.000**. Pesan **Saldo tidak cukup** muncul dan saldo tetap **Rp10.000**.
6. Filter riwayat untuk melihat dua pembayaran kartu **Kantin**.

Generator QR lokal menggunakan qrcode-generator 1.4.4 oleh Kazuhiko Arase (MIT). Lihat `asset/js/qrcode.LICENSE.txt`.
