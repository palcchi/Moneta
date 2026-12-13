<section class="page-heading">
    <div><h1>Tiket<span>.</span></h1><p>Buka kembali QR tiket yang sudah kamu simpan.</p></div>
    <a class="btn btn-primary" href="<?= site_url('tiket/tambah') ?>">+ Scan tiket</a>
</section>
<?php if (!$tiket): ?>
    <section class="surface empty-state">
        <div class="list-icon ticket-icon" aria-hidden="true"><span class="nav-icon icon-ticket"></span></div>
        <h2>Belum ada tiket</h2>
        <p>Scan QR tiket atau ambil dari foto di perangkatmu.</p>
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
