# Audit Moneta

Baseline Git `d651170` dan dashboard InfinityFree, 13 Desember 2026.

- Aplikasi menggunakan CodeIgniter 3, PHP, MySQL/MariaDB, dan aset lokal. Dashboard memuat kartu aktif dan tiket milik pengguna. Model membatasi akses berdasarkan identitas akun Google atau token tamu yang disimpan sebagai hash di database.
- Form menggunakan CSRF CodeIgniter. Google OAuth memakai state, PKCE, dan sesi. Login pada alamat sementara bergantung pada origin callback yang dikonfigurasi.
- Database menyimpan kartu, tiket QR, dan catatan manual lama. Tidak ada sumber saldo bank, konektor pembayaran, atau akun penerbit di skema yang digunakan.
- Tangkapan awal desktop memperlihatkan dock horizontal, judul yang menempel, dan kartu besar di samping dua panel ringkasan yang terpisah. Kartu detail, tambahkan kartu, dan menu akun tersedia. Ikon panah pada beberapa tautan tampil sebagai kotak di browser audit.
- Stiker lama disimpan sebagai ID dengan koordinat persentase. Pertahankan ID tersebut saat mengganti visual agar kartu lama tetap dapat dibuka. Studio juga perlu riwayat perubahan, alternatif keyboard, dan umpan balik saat perubahan belum disimpan.
- Catatan manual lama tetap tersimpan. Riwayat pada detail kartu akan menandai asal catatan dengan jelas dan tidak menghitung saldo.
