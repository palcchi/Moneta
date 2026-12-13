<section class="card-detail-shell">
    <div class="card-detail-copy">
        <a class="text-link back-link" data-wallet-back href="<?= site_url('kartu') ?>">← Semua kartu</a>
        <h1><?= html_escape($item->nama_kartu) ?></h1>
        <p class="muted"><?= html_escape($item->penerbit) ?> · <?= html_escape(jenis_kartu()[$item->jenis] ?? '') ?></p>
        <dl class="card-facts">
            <div><dt>ID Moneta</dt><dd><?= (int) $item->id_kartu ?></dd></div>
            <div><dt>Status</dt><dd><?= $item->arsip ? 'Diarsipkan' : 'Tersimpan' ?></dd></div>
            <div><dt>Saldo bank</dt><dd>Belum terhubung</dd></div>
        </dl>
        <a class="btn btn-primary" href="<?= site_url('kartu/edit/'.$item->id_kartu) ?>">Edit kartu</a>
    </div>
    <div>
        <?php $this->load->view('kartu/v_kartu_spatial'); ?>
        <?php if (!empty(json_decode($item->stickers ?? '[]', TRUE))): ?>
            <details><summary>Desain stiker sebelumnya</summary>
                <?php $this->load->view('kartu/v_kartu_visual', array('item' => $item, 'tanpa_transisi' => TRUE)); ?>
            </details>
        <?php endif; ?>
    </div>
</section>
<?php if ($riwayat): ?>
    <section class="card-records">
        <h2>Riwayat tercatat</h2>
        <p class="muted">Entri manual yang pernah disimpan di Moneta.</p>
        <ul class="record-list">
            <?php foreach ($riwayat as $entri): ?>
                <li><span><strong><?= html_escape($entri->keterangan ?: 'Catatan') ?></strong>
                    <small><?= html_escape(tanggal_moneta($entri->tanggal)) ?> · <?= $entri->arah === 'masuk' ? 'Uang masuk' : 'Pengeluaran' ?></small></span>
                    <strong><?= ($entri->arah === 'masuk' ? '+' : '−').rupiah($entri->nominal) ?></strong></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>
