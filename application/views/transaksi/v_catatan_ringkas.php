<div class="list-row">
    <span class="list-icon note-icon" aria-hidden="true"><?= $item->arah === 'masuk' ? '↓' : '↗' ?></span>
    <span class="list-main">
        <strong><?= html_escape($item->keterangan) ?></strong>
        <small><?= html_escape($item->nama_kartu) ?> · <?= tanggal_moneta($item->tanggal) ?></small>
    </span>
    <span class="amount <?= $item->arah === 'masuk' ? 'credit' : '' ?>"><?= $item->arah === 'masuk' ? '+' : '−' ?><?= rupiah($item->nominal) ?></span>
</div>
