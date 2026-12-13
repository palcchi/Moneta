<section class="form-panel">
    <a class="back-link" href="<?= site_url('tiket') ?>">← Tiket</a>
    <h1><?= html_escape($acara->nama_acara) ?></h1>
    <p class="muted"><?= tanggal_moneta($acara->waktu, TRUE) ?> · <?= html_escape($acara->lokasi) ?></p>
    <p class="checkout-price"><?= rupiah($acara->harga) ?></p>
    <?php if (!$kartu): ?>
        <p>Buat dan isi saldo kartu untuk membeli tiket.</p>
        <a class="btn btn-dark" href="<?= site_url('kartu/tambah') ?>">Buat kartu</a>
    <?php else: ?>
        <?= form_open('tiket/insert/' . $acara->id_acara) ?>
            <input type="hidden" name="referensi" value="<?= $referensi ?>">
            <?php $this->load->view('transaksi/v_pilih_kartu', array('id_kartu' => (int) set_value('id_kartu'))); ?>
            <button class="btn btn-dark" type="submit">Bayar <?= rupiah($acara->harga) ?></button>
        <?= form_close() ?>
    <?php endif; ?>
</section>
