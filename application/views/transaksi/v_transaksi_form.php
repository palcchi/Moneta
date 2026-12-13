<section class="form-panel">
    <a class="back-link" href="<?= site_url() ?>">← Dompet</a>
    <h1><?= html_escape($title) ?></h1>
    <?php if (!$kartu): ?>
        <p>Tambah kartu aktif untuk mulai bertransaksi.</p>
        <a class="btn btn-dark" href="<?= site_url('kartu/tambah') ?>">Buat kartu</a>
    <?php else: ?>
        <?= form_open('transaksi/insert/' . $jenis) ?>
            <input type="hidden" name="referensi" value="<?= $referensi ?>">
            <?php $this->load->view('transaksi/v_pilih_kartu'); ?>
            <div class="form-group">
                <label for="nominal">Nominal</label>
                <div class="money-input"><span aria-hidden="true">Rp</span><input class="form-control" id="nominal" name="nominal" type="number"
                    min="1" max="100000000" step="1" inputmode="numeric" value="<?= set_value('nominal') ?>" required></div>
            </div>
            <div class="form-group">
                <label for="keterangan">Keterangan <span class="muted">(opsional)</span></label>
                <input class="form-control" id="keterangan" name="keterangan" maxlength="120" value="<?= set_value('keterangan') ?>">
            </div>
            <button class="btn btn-dark" type="submit"><?= $jenis === 'topup' ? 'Tambah saldo' : 'Bayar sekarang' ?></button>
        <?= form_close() ?>
    <?php endif; ?>
</section>
