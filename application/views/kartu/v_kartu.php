<header class="page-heading finance-heading">
    <div><h1>Kartu</h1><p>Kelola kartu bank dan uang elektronik.</p></div>
    <a class="btn btn-primary" href="<?= site_url('kartu/tambah') ?>">Tambah kartu</a>
</header>
<form class="wallet-filters finance-filter" action="<?= site_url('kartu') ?>" method="get">
    <label>Cari kartu<input type="search" class="form-control" name="q" maxlength="80" value="<?= html_escape($cari) ?>"></label>
    <label>Jenis kartu<select class="form-control" name="jenis"><option value="">Semua jenis</option>
        <?php foreach (jenis_kartu() as $jenis => $nama): ?>
            <option value="<?= html_escape($jenis) ?>" <?= $jenis_filter === $jenis ? 'selected' : '' ?>><?= html_escape($nama) ?></option>
        <?php endforeach; ?>
    </select></label>
    <button type="submit" class="btn btn-secondary">Terapkan</button>
</form>
<?php if (!$kartu && ($cari !== '' || $jenis_filter !== '')): ?>
    <section class="surface empty-state"><h2>Kartu tidak ditemukan</h2><a href="<?= site_url('kartu') ?>">Lihat semua kartu</a></section>
<?php elseif (!$kartu): ?>
    <section class="surface empty-state"><h2>Belum ada kartu</h2><p>Tambahkan kartu yang sudah kamu punya untuk memilih desainnya.</p></section>
<?php else: ?>
    <div class="collection-grid">
        <?php foreach ($kartu as $item): ?>
            <article class="surface collection-card">
                <a class="card-open" href="<?= site_url('kartu/detail/'.$item->id_kartu) ?>">
                    <?php $this->load->view('kartu/v_kartu_visual', array('item' => $item)); ?>
                </a>
                <div class="collection-actions">
                    <a class="btn btn-secondary" href="<?= site_url('kartu/edit/' . $item->id_kartu) ?>">Edit<span class="sr-only"> <?= html_escape($item->nama_kartu) ?></span></a>
                    <?php if (!$item->arsip && isset($item->pin)): ?>
                        <?= form_open('kartu/sematkan/' . $item->id_kartu) ?>
                            <button class="text-link" type="submit"><?= $item->pin ? 'Lepas sematan' : 'Sematkan' ?><span class="sr-only"> <?= html_escape($item->nama_kartu) ?></span></button>
                        <?= form_close() ?>
                    <?php endif; ?>
                    <?= form_open('kartu/arsipkan/' . $item->id_kartu) ?>
                        <button class="text-link" type="submit"><?= $item->arsip ? 'Pulihkan' : 'Arsipkan' ?><span class="sr-only"> <?= html_escape($item->nama_kartu) ?></span></button>
                    <?= form_close() ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

