<section class="page-heading">
    <div><h1>Kartu<span>.</span></h1><p>Kartu bank dan uang elektronik yang kamu simpan.</p></div>
    <a class="btn btn-primary" href="<?= site_url('kartu/tambah') ?>">+ Tambah kartu</a>
</section>
<?php if (!$kartu): ?>
    <section class="surface empty-state"><h2>Belum ada kartu</h2><p>Tambahkan kartu yang sudah kamu punya untuk memilih desainnya.</p></section>
<?php else: ?>
    <div class="collection-grid">
        <?php foreach ($kartu as $item): ?>
            <article class="surface collection-card">
                <?php $this->load->view('kartu/v_kartu_visual', array(
                    'warna' => $item->template, 'penerbit' => $item->penerbit,
                    'label_jenis' => jenis_kartu()[$item->jenis], 'nama' => $item->nama_kartu, 'digit' => $item->digit_akhir
                )); ?>
                <div class="collection-actions">
                    <a class="btn btn-secondary" href="<?= site_url('kartu/edit/' . $item->id_kartu) ?>">Edit<span class="sr-only"> <?= html_escape($item->nama_kartu) ?></span></a>
                    <?php if (!$item->arsip): ?>
                        <a class="btn btn-secondary" href="<?= site_url('transaksi/tambah/' . $item->id_kartu) ?>">Catat</a>
                    <?php endif; ?>
                    <?= form_open('kartu/arsipkan/' . $item->id_kartu) ?>
                        <button class="text-link" type="submit"><?= $item->arsip ? 'Pulihkan' : 'Arsipkan' ?><span class="sr-only"> <?= html_escape($item->nama_kartu) ?></span></button>
                    <?= form_close() ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
