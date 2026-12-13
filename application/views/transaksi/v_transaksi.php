<section class="page-heading">
    <h1>Riwayat <span>transaksi.</span></h1>
    <div class="actions">
        <a class="btn btn-light" href="<?= site_url('transaksi/bayar') ?>">Bayar ↗</a>
        <a class="btn btn-dark" href="<?= site_url('transaksi/topup') ?>">+ Top up</a>
    </div>
</section>
<section class="data-panel">
    <form class="filter-bar" action="<?= site_url('transaksi') ?>" method="get">
        <div>
            <label for="filter-kartu">Kartu</label>
            <select class="form-control" id="filter-kartu" name="kartu">
                <option value="">Semua kartu</option>
                <?php foreach ($kartu as $item): ?>
                    <option value="<?= $item->id_kartu ?>" <?= $id_kartu === (int) $item->id_kartu ? 'selected' : '' ?>>
                        <?= html_escape($item->nama_kartu) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="filter-jenis">Jenis</label>
            <select class="form-control" id="filter-jenis" name="jenis">
                <option value="">Semua transaksi</option>
                <option value="topup" <?= $jenis === 'topup' ? 'selected' : '' ?>>Top up</option>
                <option value="bayar" <?= $jenis === 'bayar' ? 'selected' : '' ?>>Pembayaran</option>
            </select>
        </div>
        <button class="btn btn-light" type="submit">Filter</button>
    </form>
    <?php if (!$transaksi): ?>
        <div class="empty-state"><h2>Belum ada transaksi</h2><p><?= $jenis || $id_kartu ? 'Coba ubah filter.' : 'Top up atau pembayaran akan muncul di sini.' ?></p></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table moneta-table">
                <thead><tr><th scope="col">Tanggal</th><th scope="col">Kartu</th><th scope="col">Jenis</th><th scope="col">Keterangan</th><th scope="col">Nominal</th></tr></thead>
                <tbody>
                    <?php foreach ($transaksi as $item): ?>
                        <tr>
                            <td><?= tanggal_moneta($item->dibuat_pada, TRUE) ?></td>
                            <td><?= html_escape($item->nama_kartu) ?></td>
                            <td><?= $item->jenis === 'topup' ? 'Top up' : 'Pembayaran' ?></td>
                            <td><?= html_escape($item->keterangan ?: '—') ?></td>
                            <td class="amount <?= $item->jenis === 'topup' ? 'credit' : '' ?>"><?= $item->jenis === 'topup' ? '+' : '−' ?><?= rupiah($item->nominal) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
