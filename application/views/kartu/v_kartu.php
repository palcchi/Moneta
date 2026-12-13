<section class="page-heading">
    <h1>Data <span>kartu.</span></h1>
    <a class="btn btn-dark" href="<?= site_url('kartu/tambah') ?>">+ Tambah kartu</a>
</section>

<section class="data-panel">
    <?php if (!$kartu): ?>
        <div class="empty-state"><h2>Belum ada kartu</h2><p>Tambah kartu virtual untuk mulai top up dan bayar.</p></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table moneta-table">
                <thead><tr><th scope="col">Kartu</th><th scope="col">Kode</th><th scope="col">Saldo</th><th scope="col">Status</th><th scope="col">Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($kartu as $item): ?>
                        <tr>
                            <th scope="row"><span class="color-dot theme-<?= html_escape($item->warna) ?>"></span><?= html_escape($item->nama_kartu) ?></th>
                            <td><?= kode_kartu($item->id_kartu) ?></td>
                            <td><?= rupiah($item->saldo) ?></td>
                            <td><span class="status-pill <?= $item->status === 'aktif' ? 'is-active' : '' ?>"><?= $item->status === 'aktif' ? 'Aktif' : 'Arsip' ?></span></td>
                            <td>
                                <div class="row-actions">
                                    <a href="<?= site_url('kartu/edit/' . $item->id_kartu) ?>">Edit<span class="sr-only"> <?= html_escape($item->nama_kartu) ?></span></a>
                                    <?php if ($item->status === 'aktif' && (int) $item->saldo === 0): ?>
                                        <?= form_open('kartu/arsipkan/' . $item->id_kartu) ?>
                                            <button class="link-button" type="submit">Arsipkan<span class="sr-only"> <?= html_escape($item->nama_kartu) ?></span></button>
                                        <?= form_close() ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
