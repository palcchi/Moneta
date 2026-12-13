<a class="list-row ticket-link" href="<?= site_url('tiket/detail/' . $item->id_tiket) ?>">
    <span class="list-icon ticket-icon" aria-hidden="true"><span class="nav-icon icon-ticket"></span></span>
    <span class="list-main">
        <strong><?= html_escape($item->nama_tiket) ?></strong>
        <small><?= $item->tanggal ? tanggal_moneta($item->tanggal) : (kategori_pass()[$item->kategori ?? 'event'] ?? 'Pass QR') ?><?= $item->lokasi ? ' · ' . html_escape($item->lokasi) : '' ?></small>
    </span>
    <span class="muted" aria-hidden="true">›</span>
</a>
