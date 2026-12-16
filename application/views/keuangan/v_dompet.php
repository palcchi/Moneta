<header class="finance-hero finance-section-heading">
    <div><h1>Dompet</h1><p>Saldo per sumber dana</p></div>
    <?php if (!$tambah): ?><a class="btn btn-primary" href="<?= site_url('dompet/tambah') ?>">Buat dompet</a><?php endif; ?>
</header>
<?php if ($tambah): ?>
    <section class="finance-panel finance-form-core" aria-labelledby="buat-dompet">
        <h2 id="buat-dompet">Buat dompet</h2>
        <?= form_open('dompet/insert', array('data-finance-save' => '')) ?>
        <input type="hidden" name="referensi" value="<?= html_escape($referensi) ?>">
        <div class="finance-fields-grid">
            <label>Nama dompet
                <input class="form-control" name="nama" required maxlength="60" placeholder="Contoh: BCA" value="<?= set_value('nama') ?>">
            </label>
            <label>Jenis dompet
                <select class="form-control" name="jenis">
                    <?php foreach (jenis_dompet() as $jenis => $label): ?>
                        <option value="<?= $jenis ?>" <?= set_select('jenis', $jenis, $jenis === 'tunai') ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="finance-span">Saldo awal <small>Opsional</small>
                <input class="form-control" name="saldo_awal" type="number" inputmode="numeric" min="0" max="1000000000000" step="1"
                    placeholder="Rp0" value="<?= set_value('saldo_awal', '', TRUE) ?>">
            </label>
        </div>
        <div class="finance-submit-row">
            <a class="btn btn-secondary" href="<?= site_url('dompet') ?>">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan dompet</button>
        </div>
        <?= form_close() ?>
    </section>
<?php endif; ?>

<?php if ($dompet): ?>
    <ul class="finance-wallet-grid" aria-label="Dompet tersimpan">
        <?php foreach ($dompet as $item): ?>
            <li>
                <a class="finance-panel finance-wallet" href="<?= site_url('dompet/detail/'.$item->id_dompet) ?>">
                    <div><h2><?= html_escape($item->nama) ?></h2><span class="muted"><?= jenis_dompet()[$item->jenis] ?></span></div>
                    <strong><?= rupiah($item->saldo) ?></strong>
                    <span class="finance-wallet-arrow" aria-hidden="true">→</span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php elseif (!$tambah): ?>
    <section class="finance-panel"><h2>Belum ada dompet</h2><p class="muted">Buat dompet Tunai, Bank, atau E-money untuk mulai mencatat saldo.</p></section>
<?php endif; ?>
