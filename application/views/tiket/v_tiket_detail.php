<section class="ticket-stage">
    <a class="text-link back-link" href="<?= site_url('tiket') ?>">← Tiket</a>
    <article class="ticket-paper ticket-kind-<?= html_escape($tiket->kategori ?? 'event') ?>">
        <div class="ticket-cover">
            <img src="<?= base_url('asset/img/moneta-orbit.svg') ?>" width="40" height="40" alt="">
            <span><?= html_escape(kategori_pass()[$tiket->kategori ?? 'event'] ?? 'Pass QR') ?></span>
        </div>
        <div class="ticket-info">
            <?php if ($tiket->arsip): ?><span class="status-pill">Arsip</span><?php endif; ?>
            <h1><?= html_escape($tiket->nama_tiket) ?></h1>
            <dl>
                <?php if ($tiket->tanggal): ?><div><dt>Tanggal</dt><dd><?= tanggal_moneta($tiket->tanggal) ?></dd></div><?php endif; ?>
                <?php if ($tiket->lokasi): ?><div><dt>Lokasi</dt><dd><?= html_escape($tiket->lokasi) ?></dd></div><?php endif; ?>
            </dl>
        </div>
        <div class="ticket-stub">
            <div class="ticket-qr" data-ticket-code="<?= html_escape(base64_encode($tiket->kode)) ?>"></div>
            <button class="btn btn-secondary" type="button" data-expand-qr hidden>Perbesar QR</button>
            <p class="muted ticket-code-hint">QR dari kode tersimpan. Untuk QR yang berubah, buka aplikasi penerbit.</p>
            <dialog class="ticket-qr-dialog" data-qr-dialog aria-labelledby="qr-dialog-title">
                <h2 id="qr-dialog-title">Kode QR</h2>
                <div data-qr-large></div>
                <form method="dialog"><button class="btn btn-secondary" autofocus>Tutup</button></form>
            </dialog>
            <details><summary>Lihat isi kode</summary><code><?= html_escape($tiket->kode) ?></code></details>
        </div>
        <div class="ticket-actions">
            <a class="btn btn-secondary" href="<?= site_url('tiket/edit/' . $tiket->id_tiket) ?>">Edit tiket</a>
            <?= form_open('tiket/arsipkan/' . $tiket->id_tiket) ?>
                <button class="text-link" type="submit"><?= $tiket->arsip ? 'Pulihkan' : 'Arsipkan' ?></button>
            <?= form_close() ?>
        </div>
    </article>
</section>
