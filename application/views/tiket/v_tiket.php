<section class="page-heading"><h1>Tiket <span>digital.</span></h1></section>
<section class="ticket-list">
    <div class="section-heading"><h2>Tiket saya</h2></div>
    <?php if (!$tiket): ?>
        <div class="empty-state data-panel"><h3>Belum ada tiket</h3><p>Pilih acara di bawah dan bayar pakai saldo kartu Moneta.</p></div>
    <?php else: ?>
        <?php foreach ($tiket as $item): ?>
            <a class="ticket-row" href="<?= site_url('tiket/detail/' . $item->id_tiket) ?>">
                <span class="color-dot theme-<?= html_escape($item->tema) ?>"></span>
                <span><strong><?= html_escape($item->nama_acara) ?></strong><small><?= tanggal_moneta($item->waktu) ?></small></span>
                <span class="status-pill <?= $item->dipakai_pada ? '' : 'is-active' ?>"><?= $item->dipakai_pada ? 'Sudah dipakai' : 'Siap dipakai' ?></span>
                <span aria-hidden="true">↗</span>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
<section class="events-preview">
    <div class="section-heading"><h2>Pilih acara</h2></div>
    <?php $this->load->view('tiket/v_daftar_acara'); ?>
</section>
