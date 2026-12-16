<?php $profil = profil_kartu($item); ?>
<section class="card-detail-shell">
    <div class="card-detail-copy">
        <a class="text-link back-link" data-wallet-back href="<?= site_url('kartu') ?>">← Semua kartu</a>
        <h1><?= html_escape($item->nama_kartu) ?></h1>
        <p class="muted"><?= html_escape($item->penerbit) ?> · <?= html_escape(jenis_kartu()[$item->jenis] ?? '') ?></p>
        <?php if ($item->arsip): ?><p>Diarsipkan</p><?php endif; ?>
        <?php if (!empty($profil['pemegang']) || !empty($profil['tipe_bank']) || !empty($profil['jaringan']) || !empty($profil['berlaku'])): ?>
            <dl class="card-facts">
                <?php foreach (array('pemegang' => 'Pemegang', 'tipe_bank' => 'Tipe', 'jaringan' => 'Jaringan', 'berlaku' => 'Berlaku hingga') as $field => $label): ?>
                    <?php if (!empty($profil[$field])): ?><div><dt><?= $label ?></dt><dd><?= html_escape($profil[$field]) ?></dd></div><?php endif; ?>
                <?php endforeach; ?>
            </dl>
        <?php endif; ?>
        <a class="btn btn-primary" href="<?= site_url('kartu/edit/'.$item->id_kartu) ?>">Edit kartu</a>
    </div>
    <div><?php $this->load->view('kartu/v_kartu_visual'); ?></div>
</section>
    <section class="card-records">
        <div class="section-heading">
            <h2>Riwayat kartu</h2>
            <?php if (!$item->arsip): ?>
                <a class="btn btn-primary" href="<?= site_url('transaksi/tambah/'.$item->id_kartu) ?>">Catat transaksi</a>
            <?php endif; ?>
        </div>
        <?php if (!$riwayat): ?><p class="muted">Belum ada catatan untuk kartu ini.</p><?php endif; ?>
        <ul class="record-list">
            <?php foreach ($riwayat as $entri): ?>
                <li><span><strong><?= html_escape($entri->keterangan ?: 'Catatan') ?></strong>
                    <small><?= html_escape(tanggal_moneta($entri->tanggal)) ?> · <?= $entri->arah === 'masuk' ? 'Uang masuk' : 'Pengeluaran' ?></small></span>
                    <strong><?= ($entri->arah === 'masuk' ? '+' : '−').rupiah($entri->nominal) ?></strong></li>
            <?php endforeach; ?>
        </ul>
    </section>
