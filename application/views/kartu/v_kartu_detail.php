<section class="card-detail-shell">
    <div class="card-detail-copy">
        <a class="text-link back-link" href="<?= site_url('kartu') ?>">← Semua kartu</a>
        <h1><?= html_escape($item->nama_kartu) ?></h1>
        <p class="muted"><?= html_escape($item->penerbit) ?> · <?= html_escape(jenis_kartu()[$item->jenis] ?? '') ?></p>
        <a class="btn btn-primary" href="<?= site_url('kartu/edit/'.$item->id_kartu) ?>">Edit kartu &amp; stiker</a>
    </div>
    <?php $this->load->view('kartu/v_kartu_visual', array('item' => $item)); ?>
</section>
