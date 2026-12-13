<section class="ticket-stage">
    <a class="back-link" href="<?= site_url('tiket') ?>">← Tiket saya</a>
    <article class="ticket-paper">
        <div class="event-art theme-<?= html_escape($tiket->tema) ?>" aria-hidden="true"><i></i><i></i><i></i></div>
        <div class="ticket-info">
            <span class="status-pill <?= $tiket->dipakai_pada ? '' : 'is-active' ?>"><?= $tiket->dipakai_pada ? 'Sudah dipakai' : 'Siap dipakai' ?></span>
            <h1><?= html_escape($tiket->nama_acara) ?></h1>
            <dl>
                <div><dt>Waktu</dt><dd><?= tanggal_moneta($tiket->waktu, TRUE) ?></dd></div>
                <div><dt>Lokasi</dt><dd><?= html_escape($tiket->lokasi) ?></dd></div>
                <div><dt>Dibayar dengan</dt><dd><?= html_escape($tiket->nama_kartu) ?></dd></div>
                <div><dt>Total</dt><dd><?= rupiah($tiket->nominal) ?></dd></div>
            </dl>
        </div>
        <div class="ticket-stub">
            <div class="ticket-qr" data-ticket-code="<?= html_escape($tiket->kode) ?>"></div>
            <code><?= html_escape($tiket->kode) ?></code>
            <?php if ($tiket->dipakai_pada): ?>
                <p class="muted">Dipakai <?= tanggal_moneta($tiket->dipakai_pada, TRUE) ?></p>
            <?php else: ?>
                <?= form_open('tiket/gunakan/' . $tiket->id_tiket) ?>
                    <input type="hidden" name="kode" value="<?= html_escape($tiket->kode) ?>">
                    <button class="btn btn-light" type="submit">Simulasikan pakai tiket</button>
                <?= form_close() ?>
            <?php endif; ?>
        </div>
    </article>
</section>
