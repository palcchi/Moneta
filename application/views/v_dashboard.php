<section class="page-heading">
    <div>
        <h1>Dompet<span>.</span></h1>
        <p>Kartu dan tiketmu dalam satu tempat.</p>
    </div>
    <a class="btn btn-primary" href="<?= site_url('kartu/tambah') ?>"><span aria-hidden="true">+</span> Tambah kartu</a>
</section>
<div class="dashboard-grid">
    <section class="wallet-panel surface" aria-labelledby="judul-kartu">
        <div class="section-heading">
            <h2 id="judul-kartu">Kartu saya</h2>
            <a class="text-link" href="<?= site_url('kartu') ?>">Kelola kartu <span aria-hidden="true">↗</span></a>
        </div>
        <?php if (!$kartu): ?>
            <div class="wallet-empty">
                <div class="sample-deck" aria-hidden="true">
                    <div class="sample-card theme-ink"></div>
                    <div class="sample-card theme-tide"></div>
                    <div class="sample-card theme-bloom"></div>
                    <div class="sample-card theme-pulse"><div class="card-decoration"><i></i><i></i><i></i></div><img src="<?= base_url('asset/img/moneta-mark.png') ?>" width="37" height="37" alt=""></div>
                </div>
                <h3>Tambahkan kartu pertamamu</h3>
                <p>Pakai salah satu dari empat desain Moneta untuk kartu bank atau uang elektronik yang sudah kamu punya.</p>
            </div>
        <?php else: ?>
            <div class="wallet-deck" data-deck aria-label="Kartu di dompet">
                <div class="deck-stage" data-deck-stage>
                    <?php foreach ($kartu as $index => $item): ?>
                        <article class="deck-card" data-card data-pos="<?= $index ?>" <?= $index ? 'aria-hidden="true"' : '' ?>>
                            <?php $this->load->view('kartu/v_kartu_visual', array(
                                'warna' => $item->template, 'penerbit' => $item->penerbit,
                                'label_jenis' => jenis_kartu()[$item->jenis], 'nama' => $item->nama_kartu, 'digit' => $item->digit_akhir
                            )); ?>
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
                <a class="text-link" href="<?= site_url('tiket') ?>">Lihat semua <span aria-hidden="true">↗</span></a>
            </div>
            <?php foreach ($tiket as $item): ?>
                <?php $this->load->view('tiket/v_tiket_ringkas', array('item' => $item)); ?>
            <?php endforeach; ?>
            <?php if (!$tiket): ?>
                <p class="muted">Simpan QR tiket dari kamera atau foto.</p>
            <?php endif; ?>
            <a class="btn btn-secondary" href="<?= site_url('tiket/tambah') ?>">Scan tiket <span aria-hidden="true">↗</span></a>
        </section>
        <section class="surface widget">
            <div class="section-heading">
                <h2>Catatan terbaru</h2>
                <a class="text-link" href="<?= site_url('transaksi') ?>">Lihat semua <span aria-hidden="true">↗</span></a>
            </div>
            <?php foreach ($catatan as $item): ?>
                <?php $this->load->view('transaksi/v_catatan_ringkas', array('item' => $item)); ?>
            <?php endforeach; ?>
            <?php if (!$catatan): ?>
                <p class="muted">Catat pengeluaran atau uang masuk dari kartumu.</p>
            <?php endif; ?>
            <a class="btn btn-secondary" href="<?= site_url('transaksi/tambah') ?>">Tambah catatan</a>
        </section>
    </div>
</div>
