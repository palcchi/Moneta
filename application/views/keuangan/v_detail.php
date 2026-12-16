<a class="text-link finance-back" href="<?= site_url('dompet') ?>">← Semua dompet</a>
<header class="finance-hero"><h1><?= html_escape($dompet->nama) ?></h1><p><?= jenis_dompet()[$dompet->jenis] ?></p></header>
<div class="finance-columns">
    <div class="finance-stack">
        <div class="finance-panel finance-balance">
            <span>Saldo tercatat</span><strong><?= rupiah($dompet->saldo) ?></strong>
        </div>
        <div class="finance-actions finance-detail-actions">
            <a class="btn btn-primary" href="<?= site_url('transaksi/tambah').'?dompet='.(int) $dompet->id_dompet ?>">Catat transaksi</a>
            <?php if ($jumlah_dompet > 1): ?>
                <a class="btn btn-secondary" href="<?= site_url('transaksi/tambah').'?dompet='.(int) $dompet->id_dompet.'&amp;jenis=pindah' ?>">Pindah saldo</a>
            <?php endif; ?>
        </div>
        <section class="finance-panel">
            <h2>Riwayat <?= html_escape($dompet->nama) ?></h2>
            <?php $this->load->view('keuangan/v_riwayat', array('entri' => $riwayat)); ?>
        </section>
    </div>
    <section class="finance-panel">
        <div class="finance-section-heading"><h2>Kartu terkait</h2><a class="text-link" href="<?= site_url('kartu') ?>">Kelola kartu</a></div>
        <?php if (!$kartu_terkait): ?><p class="muted">Belum ada kartu terkait.</p><?php endif; ?>
        <ul class="finance-wallet-links">
            <?php foreach ($kartu_terkait as $item): ?>
                <li><a href="<?= site_url('kartu/detail/'.$item->id_kartu) ?>"><span><?= html_escape($item->nama_kartu) ?></span><strong><?= html_escape($item->penerbit) ?></strong></a></li>
            <?php endforeach; ?>
        </ul>
        <a class="btn btn-secondary" href="<?= site_url('kartu/tambah').'?dompet='.(int) $dompet->id_dompet ?>">Tambah kartu</a>
        <?php if ($pilihan_kartu): ?>
            <?= form_open('dompet/tautkan/'.$dompet->id_dompet, array('class' => 'finance-link-card')) ?>
            <label>Pilih kartu yang sudah ada
                <select class="form-control" name="id_kartu" required>
                    <option value="">Pilih kartu</option>
                    <?php foreach ($pilihan_kartu as $item): ?>
                        <option value="<?= (int) $item->id_kartu ?>"><?= html_escape($item->penerbit.' · '.$item->nama_kartu) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button class="btn btn-secondary" type="submit">Tautkan kartu</button>
            <?= form_close() ?>
        <?php endif; ?>
    </section>
</div>
