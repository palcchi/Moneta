<header class="page-heading finance-heading">
    <div><h1>Tiket</h1><p>Simpan dan buka kode QR dari dompetmu.</p></div>
    <a class="btn btn-primary" href="<?= site_url('tiket/tambah') ?>">Pindai tiket</a>
</header>
<form class="wallet-filters finance-filter" action="<?= site_url('tiket') ?>" method="get">
    <label>Cari tiket<input type="search" class="form-control" name="q" maxlength="80" value="<?= html_escape($cari) ?>"></label>
    <button type="submit" class="btn btn-secondary">Cari</button>
</form>
<?php if (!$tiket && $cari !== ''): ?>
    <section class="surface empty-state"><h2>Tiket tidak ditemukan</h2><a href="<?= site_url('tiket') ?>">Lihat semua tiket</a></section>
<?php elseif (!$tiket): ?>
    <section class="surface empty-state">
        <div class="list-icon ticket-icon" aria-hidden="true"><span class="nav-icon icon-ticket"></span></div>
        <h2>Belum ada tiket</h2>
        <p>Pindai QR dengan kamera atau pilih gambar dari galeri.</p>
    </section>
<?php else: ?>
    <div class="ticket-grid">
        <?php foreach ($tiket as $item): ?>
            <article class="surface ticket-tile">
                <?php if ($item->arsip): ?><span class="status-pill">Arsip</span><?php endif; ?>
                <?php $this->load->view('tiket/v_tiket_ringkas', array('item' => $item)); ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

