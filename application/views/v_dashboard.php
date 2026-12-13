<section class="page-heading">
    <h1>Dompet <span>kamu.</span></h1>
    <a class="btn btn-dark" href="<?= site_url('kartu/tambah') ?>">+ Tambah kartu</a>
</section>

<div class="dashboard-grid">
    <section class="wallet-panel" aria-labelledby="judul-kartu">
        <div class="section-heading">
            <h2 id="judul-kartu">Kartu virtual</h2>
            <span class="muted"><?= count($kartu) ?> kartu aktif</span>
        </div>
        <?php if (!$kartu): ?>
            <div class="empty-wallet">
                <div class="wallet-stack ghost-stack" aria-hidden="true"><span></span><span></span><span></span></div>
                <h3>Buat kartu pertamamu</h3>
                <p>Pilih warna untuk mulai memakai saldo Moneta.</p>
                <a class="btn btn-dark" href="<?= site_url('kartu/tambah') ?>">Buat kartu</a>
            </div>
        <?php else: ?>
            <div class="wallet-stack">
                <?php foreach (array_slice($kartu, 0, 3) as $index => $item): ?>
                    <?php if ($index === 0): ?>
                        <article class="virtual-card theme-<?= html_escape($item->warna) ?>" id="kartu-utama">
                            <div class="card-art" aria-hidden="true"><i></i><i></i><i></i></div>
                            <div class="virtual-card-top"><span data-card-name><?= html_escape($item->nama_kartu) ?></span><span class="card-logo" aria-hidden="true">m.</span></div>
                            <div class="virtual-card-bottom"><strong data-card-balance><?= rupiah($item->saldo) ?></strong><span data-card-code><?= kode_kartu($item->id_kartu) ?></span></div>
                        </article>
                    <?php else: ?>
                        <span class="stack-layer theme-<?= html_escape($item->warna) ?> layer-<?= $index ?>" aria-hidden="true"></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <div class="wallet-controls">
                <div class="card-switcher" aria-label="Pilih kartu virtual">
                    <?php foreach ($kartu as $index => $item): ?>
                        <button class="card-chip" type="button" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"
                                data-name="<?= html_escape($item->nama_kartu) ?>" data-theme="<?= html_escape($item->warna) ?>"
                                data-balance="<?= rupiah($item->saldo) ?>" data-code="<?= kode_kartu($item->id_kartu) ?>"
                                data-topup="<?= site_url('transaksi/topup/' . $item->id_kartu) ?>"
                                data-bayar="<?= site_url('transaksi/bayar/' . $item->id_kartu) ?>">
                            <span class="color-dot theme-<?= html_escape($item->warna) ?>"></span><?= html_escape($item->nama_kartu) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <div class="actions">
                    <a class="btn btn-dark" id="aksi-topup" href="<?= site_url('transaksi/topup/' . $kartu[0]->id_kartu) ?>">+ Top up</a>
                    <a class="btn btn-light" id="aksi-bayar" href="<?= site_url('transaksi/bayar/' . $kartu[0]->id_kartu) ?>">Bayar ↗</a>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <div class="dashboard-side">
        <section class="balance-panel">
            <h2>Saldo total</h2>
            <strong><?= rupiah($saldo_total) ?></strong>
            <span>Saldo simulasi dari semua kartu aktif</span>
        </section>

        <section class="activity-panel">
            <div class="section-heading">
                <h2>Aktivitas terbaru</h2>
                <a href="<?= site_url('transaksi') ?>">Lihat semua ↗</a>
            </div>
            <?php if (!$transaksi): ?>
                <p class="muted activity-empty">Transaksi akan muncul setelah kamu top up atau bayar.</p>
            <?php else: ?>
                <ul class="activity-list">
                    <?php foreach ($transaksi as $item): ?>
                        <li>
                            <span class="activity-icon" aria-hidden="true"><?= $item->jenis === 'topup' ? '↓' : '↗' ?></span>
                            <div>
                                <strong><?= html_escape($item->keterangan ?: ($item->jenis === 'topup' ? 'Top up saldo' : 'Pembayaran')) ?></strong>
                                <small><?= html_escape($item->nama_kartu) ?> · <?= tanggal_moneta($item->dibuat_pada) ?></small>
                            </div>
                            <span class="amount <?= $item->jenis === 'topup' ? 'credit' : '' ?>"><?= $item->jenis === 'topup' ? '+' : '−' ?><?= rupiah($item->nominal) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php if ($acara): ?>
<section class="events-preview">
    <div class="section-heading">
        <h2>Tiket acara</h2>
        <a href="<?= site_url('tiket') ?>">Lihat semua tiket ↗</a>
    </div>
    <?php $this->load->view('tiket/v_daftar_acara', array('acara' => $acara)); ?>
</section>
<?php endif; ?>
