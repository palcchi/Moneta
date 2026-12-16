<?php $kembali = $id_dompet && in_array($id_dompet, array_map('intval', array_column($dompet, 'id_dompet')), TRUE)
    ? 'dompet/detail/'.$id_dompet : 'transaksi'; ?>
<a class="text-link finance-back" href="<?= site_url($kembali) ?>">← Kembali</a>
<section class="finance-panel finance-form-core finance-entry-sheet">
    <h1><?= $jenis_aktif === 'pindah' ? 'Pindah saldo' : 'Catat transaksi' ?></h1>
    <?php if (!$dompet): ?>
        <p class="muted">Buat dompet dulu untuk mencatat transaksi.</p>
        <a class="btn btn-primary" href="<?= site_url('dompet/tambah') ?>">Buat dompet</a>
    <?php else: ?>
        <?= form_open('transaksi/insert', array('data-finance-save' => '', 'data-finance-entry' => '')) ?>
        <input type="hidden" name="referensi" value="<?= html_escape($referensi) ?>">
        <fieldset class="finance-segment">
            <legend>Jenis transaksi</legend>
            <?php foreach (array('keluar' => 'Pengeluaran', 'masuk' => 'Pemasukan', 'pindah' => 'Pindah saldo') as $jenis => $label): ?>
                <?php if ($jenis === 'pindah' && count($dompet) < 2) continue; ?>
                <label><input type="radio" name="jenis" value="<?= $jenis ?>" <?= $jenis_aktif === $jenis ? 'checked' : '' ?> required><span><?= $label ?></span></label>
            <?php endforeach; ?>
        </fieldset>
        <div class="finance-fields-grid">
            <label>Nominal (Rp)
                <input class="form-control" type="number" name="nominal" required inputmode="numeric" min="1" max="1000000000000" step="1"
                    placeholder="0" value="<?= set_value('nominal') ?>">
            </label>
            <label>Dompet
                <select class="form-control" name="id_dompet" required>
                    <option value="">Pilih dompet</option>
                    <?php foreach ($dompet as $item): ?>
                        <option value="<?= (int) $item->id_dompet ?>" data-saldo="<?= html_escape((string) $item->saldo) ?>"
                            <?= $id_dompet === (int) $item->id_dompet ? 'selected' : '' ?>><?= html_escape($item->nama) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label data-entry-category>Kategori
                <select class="form-control" name="kategori">
                    <option value="">Pilih kategori</option>
                    <?php foreach (array('keluar' => 'Pengeluaran', 'masuk' => 'Pemasukan') as $arah => $judul): ?>
                        <optgroup label="<?= $judul ?>" data-entry-kind="<?= $arah ?>">
                            <?php foreach (kategori_entri($arah) as $kode => $label): ?>
                                <option value="<?= $kode ?>" <?= $jenis_aktif === $arah ? set_select('kategori', $kode) : '' ?>><?= $label ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>
            </label>
            <?php if (count($dompet) > 1): ?>
                <label data-entry-destination>Dompet tujuan (untuk pindah saldo)
                    <select class="form-control" name="tujuan">
                        <option value="">Pilih tujuan</option>
                        <?php foreach ($dompet as $item): ?>
                            <option value="<?= (int) $item->id_dompet ?>" <?= set_select('tujuan', (string) $item->id_dompet) ?>><?= html_escape($item->nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php endif; ?>
            <label>Tanggal
                <input class="form-control" type="date" name="tanggal" required value="<?= set_value('tanggal', $tanggal) ?>">
            </label>
            <label class="finance-span">Catatan <small>Opsional</small>
                <input class="form-control" name="catatan" maxlength="120" placeholder="Contoh: Makan siang" value="<?= set_value('catatan') ?>">
            </label>
        </div>
        <output class="finance-balance-preview" data-balance-preview aria-live="polite" hidden></output>
        <div class="finance-submit-row">
            <a class="btn btn-secondary" href="<?= site_url($kembali) ?>">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan transaksi</button>
        </div>
        <?= form_close() ?>
    <?php endif; ?>
</section>
