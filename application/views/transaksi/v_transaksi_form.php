<section class="form-panel surface">
    <a class="text-link back-link" href="<?= site_url('transaksi') ?>">← Catatan</a>
    <h1><?= html_escape($title) ?></h1>
    <?php if (!$kartu): ?>
        <p>Simpan kartu untuk mulai mencatat pengeluaran atau uang masuk.</p>
        <a class="btn btn-primary" href="<?= site_url('kartu/tambah') ?>">Tambah kartu</a>
    <?php else: ?>
        <?= form_open('transaksi/insert') ?>
            <input type="hidden" name="referensi" value="<?= $referensi ?>">
            <?php $this->load->view('transaksi/v_pilih_kartu'); ?>
            <div class="form-grid">
                <div class="form-group">
                    <label for="arah">Jenis catatan</label>
                    <select class="form-control" id="arah" name="arah" required>
                        <option value="keluar" <?= set_select('arah', 'keluar', TRUE) ?>>Pengeluaran</option>
                        <option value="masuk" <?= set_select('arah', 'masuk') ?>>Uang masuk</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input class="form-control" id="tanggal" name="tanggal" type="date" value="<?= set_value('tanggal', date('Y-m-d')) ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label for="nominal">Nominal (Rp)</label>
                <input class="form-control" id="nominal" name="nominal" type="number" min="1" max="100000000" step="1"
                       inputmode="numeric" value="<?= set_value('nominal') ?>" required>
            </div>
            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <input class="form-control" id="keterangan" name="keterangan" maxlength="120" value="<?= set_value('keterangan') ?>" required>
            </div>
            <button class="btn btn-primary" type="submit">Simpan catatan</button>
        <?= form_close() ?>
    <?php endif; ?>
</section>
