<header class="finance-hero">
    <h1>Ringkasan</h1>
    <p><?= html_escape($periode) ?></p>
</header>
<section class="finance-metrics" aria-label="Ringkasan saldo dan transaksi">
    <div class="finance-panel finance-balance">
        <span>Saldo tercatat</span><strong><?= rupiah(array_sum(array_column($dompet, 'saldo'))) ?></strong>
    </div>
    <div class="finance-panel finance-metric"><span>Pemasukan bulan ini</span><strong><?= rupiah($arus['masuk']) ?></strong></div>
    <div class="finance-panel finance-metric"><span>Pengeluaran bulan ini</span><strong><?= rupiah($arus['keluar']) ?></strong></div>
</section>
<div class="finance-actions">
    <a class="btn btn-primary" href="<?= site_url($dompet ? 'transaksi/tambah' : 'dompet/tambah') ?>"><?= $dompet ? 'Catat transaksi' : 'Buat dompet pertama' ?></a>
    <?php if ($dompet): ?><a class="btn btn-secondary" href="<?= site_url('dompet/tambah') ?>">Buat dompet</a><?php endif; ?>
</div>
<div class="finance-columns">
    <section class="finance-panel">
        <div class="finance-section-heading">
            <h2>Aktivitas terbaru</h2>
            <?php if ($aktivitas): ?><a class="text-link" href="<?= site_url('transaksi') ?>">Lihat semua</a><?php endif; ?>
        </div>
        <?php $this->load->view('keuangan/v_riwayat', array('entri' => $aktivitas)); ?>
    </section>
    <div class="finance-stack">
        <section class="finance-panel" id="anggaran">
            <h2>Anggaran bulan ini</h2>
            <p class="muted">Belum ada anggaran.</p>
        </section>
        <?php if ($dompet): ?>
            <section class="finance-panel">
                <div class="finance-section-heading"><h2>Dompet saya</h2><a class="text-link" href="<?= site_url('dompet') ?>">Lihat semua</a></div>
                <ul class="finance-wallet-links">
                    <?php foreach (array_slice($dompet, 0, 3) as $item): ?>
                        <li><a href="<?= site_url('dompet/detail/'.$item->id_dompet) ?>"><span><?= html_escape($item->nama) ?></span><strong><?= rupiah($item->saldo) ?></strong></a></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>
    </div>
</div>
