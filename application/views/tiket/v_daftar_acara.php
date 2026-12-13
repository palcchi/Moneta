<div class="event-grid">
    <?php foreach ($acara as $item): ?>
        <article class="event-card">
            <div class="event-art theme-<?= html_escape($item->tema) ?>" aria-hidden="true"><i></i><i></i><i></i></div>
            <div class="event-copy">
                <p class="event-date"><?= tanggal_moneta($item->waktu) ?> · <?= html_escape($item->lokasi) ?></p>
                <h3><?= html_escape($item->nama_acara) ?></h3>
                <div class="event-row"><strong><?= rupiah($item->harga) ?></strong><a class="event-link" href="<?= site_url('tiket/beli/' . $item->id_acara) ?>">Beli tiket <span class="sr-only"><?= html_escape($item->nama_acara) ?> </span>↗</a></div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
