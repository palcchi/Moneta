<header class="wallet-heading">
    <h1>Dompet</h1>
    <p>Kartu, tiket, dan aktivitas dalam satu tempat.</p>
</header>
<div class="dashboard-grid wallet-home">
    <section class="wallet-panel" aria-labelledby="judul-kartu">
        <div class="section-heading">
            <h2 id="judul-kartu">Kartu saya</h2>
            <?php if ($kartu): ?>
                <a class="wallet-manage" href="<?= site_url('kartu') ?>">Lihat semua <span aria-hidden="true">↗</span></a>
            <?php endif; ?>
        </div>
        <?php if (!$kartu): ?>
            <div class="wallet-empty">
                <div class="wallet-sample" aria-hidden="true">
                    <div class="card-face card-metal card-photo orbital-card moneta-gradient">
                        <div class="card-top">
                            <span class="card-issuer">Moneta</span>
                            <img class="orbit-coin" src="<?= base_url('asset/img/moneta-orbit.svg') ?>" alt="">
                        </div>
                    </div>
                </div>
                <h3>Belum ada kartu</h3>
                <p>Tambahkan kartu bank atau uang elektronik pertamamu.</p>
            </div>
        <?php else: ?>
            <div class="wallet-deck" data-deck aria-label="Kartu di dompet">
                <div class="deck-stage" data-deck-stage>
                    <?php foreach ($kartu as $index => $item): ?>
                        <article class="deck-card" data-card data-pos="<?= $index ?>" style="--position:0;--depth:0" <?= $index ? 'aria-hidden="true"' : '' ?>>
                            <a class="card-open" draggable="false" href="<?= site_url('kartu/detail/'.$item->id_kartu) ?>">
                                <?php $this->load->view('kartu/v_kartu_visual', array('item' => $item)); ?>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php if (count($kartu) > 1): ?>
                    <div class="deck-controls">
                        <button class="icon-button" type="button" data-deck-step="-1" aria-label="Kartu sebelumnya">←</button>
                        <output aria-live="polite" data-deck-count>1 / <?= count($kartu) ?></output>
                        <button class="icon-button" type="button" data-deck-step="1" aria-label="Kartu berikutnya">→</button>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <div class="wallet-actions">
            <a href="<?= site_url('kartu/tambah') ?>">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                Tambah kartu
            </a>
            <a href="<?= site_url('tiket/tambah') ?>">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 8V5a2 2 0 0 1 2-2h3m8 0h3a2 2 0 0 1 2 2v3m0 8v3a2 2 0 0 1-2 2h-3M8 21H5a2 2 0 0 1-2-2v-3m0-4h18"/></svg>
                Pindai tiket
            </a>
        </div>
    </section>

    <aside class="dashboard-side">
        <section class="surface widget">
            <div class="section-heading">
                <h2>Tiket berikutnya</h2>
                <a class="text-link" href="<?= site_url('tiket') ?>">Semua tiket</a>
            </div>
            <?php if ($tiket_berikutnya): ?>
                <h3><?= html_escape($tiket_berikutnya->nama_tiket) ?></h3>
                <p class="muted"><?= html_escape(tanggal_moneta($tiket_berikutnya->tanggal)) ?><?= $tiket_berikutnya->lokasi ? ' · '.html_escape($tiket_berikutnya->lokasi) : '' ?></p>
                <a class="btn btn-primary qr-shortcut" href="<?= site_url('tiket/qr/'.$tiket_berikutnya->id_tiket) ?>">Tampilkan QR</a>
            <?php else: ?>
                <p class="muted">Belum ada tiket mendatang.</p>
            <?php endif; ?>
        </section>
        <section class="surface widget">
            <div class="section-heading">
                <h2>Aktivitas terbaru</h2>
                <?php if ($aktivitas): ?><a class="text-link" href="<?= site_url('transaksi') ?>">Riwayat</a><?php endif; ?>
            </div>
            <?php if (!$aktivitas): ?><p class="muted">Belum ada transaksi tercatat.</p><?php endif; ?>
            <ul class="record-list">
                <?php foreach ($aktivitas as $catatan): ?>
                    <li>
                        <a href="<?= site_url('kartu/detail/'.$catatan->id_kartu) ?>">
                            <strong><?= html_escape($catatan->keterangan ?: ($catatan->arah === 'masuk' ? 'Uang masuk' : 'Pembayaran')) ?></strong>
                            <small><?= html_escape($catatan->nama_kartu) ?> · <?= html_escape(tanggal_moneta($catatan->tanggal)) ?></small>
                        </a>
                        <strong><?= ($catatan->arah === 'masuk' ? '+' : '−').rupiah($catatan->nominal) ?></strong>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </aside>
</div>
