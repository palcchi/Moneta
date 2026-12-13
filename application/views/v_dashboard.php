<header class="workspace-heading">
    <div><h1>Dompet</h1><p><?= $this->session->userdata('google_wallet_owner') ? 'Akun Moneta' : 'Dompet di perangkat ini' ?></p></div>
    <a class="btn btn-primary" href="<?= site_url('kartu/tambah') ?>">Tambah kartu</a>
</header>
<div class="wallet-overview" aria-label="Ringkasan dompet">
    <div>
        <h2>Total saldo</h2>
        <p class="balance-unlinked">Belum terhubung</p>
        <p>Saldo bank dan e-money belum tersinkron.</p>
    </div>
    <div class="wallet-overview-actions">
        <a class="btn btn-secondary" href="<?= site_url('kartu') ?>">Lihat kartu</a>
        <a class="btn btn-secondary" href="<?= site_url('tiket/tambah') ?>">Scan tiket QR</a>
    </div>
</div>
<div class="dashboard-grid">
    <section class="wallet-panel" aria-labelledby="judul-kartu">
        <div class="section-heading">
            <h2 id="judul-kartu">Kartu tersimpan</h2>
            <?php if ($kartu): ?><a class="text-link" href="<?= site_url('kartu') ?>">Lihat semua</a><?php endif; ?>
        </div>
        <?php if (!$kartu): ?>
            <div class="wallet-empty">
                <div class="sample-deck" aria-hidden="true">
                    <div class="sample-card sample-black"></div>
                    <div class="sample-card sample-silver"></div>
                    <div class="sample-card sample-black"></div>
                    <div class="sample-card sample-silver"><img src="<?= base_url('asset/img/moneta-m.svg') ?>?v=2" width="37" height="37" alt=""></div>
                </div>
                <h3>Tambahkan kartu pertamamu</h3>
                <p>Simpan kartu bank atau uang elektronik yang sudah kamu punya, lalu atur tampilannya.</p>
                <a class="btn btn-primary" href="<?= site_url('kartu/tambah') ?>">Tambah kartu</a>
            </div>
        <?php else: ?>
            <div class="wallet-deck" data-deck aria-label="Kartu di dompet">
                <div class="deck-stage" data-deck-stage>
                    <?php foreach ($kartu as $index => $item): ?>
                        <article class="deck-card" data-card data-pos="<?= $index ?>" style="--position:0;--depth:0" <?= $index ? 'aria-hidden="true"' : '' ?>>
                            <a class="card-open" href="<?= site_url('kartu/detail/'.$item->id_kartu) ?>">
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
    </section>

    <div class="dashboard-side">
        <section class="surface widget">
            <div class="section-heading">
                <h2>Tiket saya</h2>
                <a class="text-link" href="<?= site_url('tiket') ?>">Lihat semua</a>
            </div>
            <?php foreach ($tiket as $item): ?>
                <?php $this->load->view('tiket/v_tiket_ringkas', array('item' => $item)); ?>
            <?php endforeach; ?>
            <?php if (!$tiket): ?>
                <p class="muted">Simpan QR tiket dari kamera atau foto.</p>
            <?php endif; ?>
            <a class="btn btn-secondary" href="<?= site_url('tiket/tambah') ?>">Scan tiket</a>
        </section>
    </div>
</div>
