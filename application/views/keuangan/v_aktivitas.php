<header class="finance-hero finance-section-heading">
    <div><h1>Aktivitas</h1><p>Riwayat dari semua dompet Moneta</p></div>
    <a class="btn btn-primary" href="<?= site_url('transaksi/tambah') ?>">Catat transaksi</a>
</header>
<section class="finance-panel">
    <form class="finance-filter finance-activity-filter" method="get" action="<?= site_url('transaksi') ?>">
        <label>Cari transaksi<input class="form-control" type="search" name="q" maxlength="80" value="<?= html_escape($cari) ?>"></label>
        <label>Jenis<select class="form-control" name="jenis">
            <option value="">Semua jenis</option>
            <option value="masuk" <?= $jenis === 'masuk' ? 'selected' : '' ?>>Pemasukan</option>
            <option value="keluar" <?= $jenis === 'keluar' ? 'selected' : '' ?>>Pengeluaran</option>
        </select></label>
        <button class="btn btn-secondary" type="submit">Terapkan</button>
    </form>
    <?php $this->load->view('keuangan/v_riwayat', array('entri' => $aktivitas, 'kosong' => 'Belum ada transaksi yang cocok.')); ?>
</section>
<p><a class="text-link finance-back" href="<?= site_url('transaksi/catatan_kartu') ?>">Lihat catatan kartu lama</a></p>
