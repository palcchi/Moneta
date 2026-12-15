<div class="dashboard-grid wallet-home">
    <section class="wallet-panel" aria-labelledby="judul-kartu">
        <div class="section-heading">
            <h1 id="judul-kartu">Kartu <span>saya</span></h1>
            <?php if ($kartu): ?>
                <a class="wallet-manage" href="<?= site_url('kartu') ?>">Kelola <span aria-hidden="true">↗</span></a>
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
                        <span class="card-center-brand">Moneta</span>
                    </div>
                </div>
                <h2>Belum ada kartu</h2>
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

    <div class="dashboard-side">
        <section class="surface widget">
            <div class="section-heading">
                <h2>Tiket saya</h2>
                <?php if ($tiket): ?>
                    <a class="text-link" href="<?= site_url('tiket') ?>" aria-label="Lihat semua tiket">Lihat semua</a>
                <?php endif; ?>
            </div>
            <?php foreach ($tiket as $item): ?>
                <?php $this->load->view('tiket/v_tiket_ringkas', array('item' => $item)); ?>
            <?php endforeach; ?>
            <?php if (!$tiket): ?>
                <p class="muted">Tiket yang kamu pindai akan muncul di sini.</p>
            <?php endif; ?>
        </section>
    </div>
</div>
