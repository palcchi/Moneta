<?php if (!$entri): ?>
    <p class="muted"><?= html_escape($kosong ?? 'Belum ada transaksi tercatat.') ?></p>
<?php else: ?>
    <ul class="finance-ledger">
        <?php foreach ($entri as $item): ?>
            <?php $keluar = in_array($item->jenis, array('keluar', 'pindah_keluar'), TRUE); ?>
            <li>
                <span class="finance-direction <?= $keluar ? 'direction-out' : 'direction-in' ?>" aria-hidden="true"><?= $keluar ? '↑' : '↓' ?></span>
                <div>
                    <strong><?= html_escape($item->catatan ?: label_entri($item)) ?></strong>
                    <small><?= html_escape(label_entri($item)) ?> · <?= html_escape($item->nama_dompet) ?> · <?= html_escape(tanggal_moneta($item->tanggal)) ?></small>
                </div>
                <strong class="finance-amount"><?= ($keluar ? '−' : '+') . rupiah($item->nominal) ?></strong>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
