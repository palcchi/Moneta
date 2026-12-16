<section class="page-heading">
    <div><h1>Catatan<span>.</span></h1><p>Riwayat uang masuk dan pengeluaran yang kamu catat sendiri.</p></div>
    <a class="btn btn-primary" href="<?= site_url('transaksi/tambah') ?>">+ Tambah catatan</a>
</section>
<section class="surface data-panel">
    <form class="filter-bar" action="<?= site_url('transaksi/catatan_kartu') ?>" method="get">
        <div>
            <label for="filter-kartu">Kartu</label>
            <select class="form-control" id="filter-kartu" name="kartu">
                <option value="">Semua kartu</option>
                <?php foreach ($kartu as $item): ?>
                    <option value="<?= $item->id_kartu ?>" <?= $id_kartu === (int) $item->id_kartu ? 'selected' : '' ?>><?= html_escape($item->nama_kartu) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="filter-arah">Jenis</label>
            <select class="form-control" id="filter-arah" name="arah">
                <option value="">Semua catatan</option>
                <option value="masuk" <?= $arah === 'masuk' ? 'selected' : '' ?>>Uang masuk</option>
                <option value="keluar" <?= $arah === 'keluar' ? 'selected' : '' ?>>Pengeluaran</option>
            </select>
        </div>
        <button class="btn btn-secondary" type="submit">Filter</button>
    </form>
    <?php if (!$catatan): ?>
        <div class="empty-state"><h2>Belum ada catatan</h2><p><?= $arah || $id_kartu ? 'Coba ubah filter.' : 'Catatan pertama akan muncul di sini.' ?></p></div>
    <?php else: ?>
        <?php foreach ($catatan as $item): ?>
            <?php $this->load->view('transaksi/v_catatan_ringkas', array('item' => $item)); ?>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
