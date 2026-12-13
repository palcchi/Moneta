<section class="form-panel">
    <a class="back-link" href="<?= site_url('kartu') ?>">← Data kartu</a>
    <h1><?= html_escape($title) ?></h1>
    <?= form_open($kartu ? 'kartu/update/' . $kartu->id_kartu : 'kartu/insert') ?>
        <div class="form-group">
            <label for="nama_kartu">Nama kartu</label>
            <input class="form-control" id="nama_kartu" name="nama_kartu" maxlength="40" required
                   placeholder="Contoh: Kantin" value="<?= set_value('nama_kartu', $kartu->nama_kartu ?? '') ?>">
        </div>
        <fieldset class="form-group">
            <legend>Warna kartu</legend>
            <div class="swatches">
                <?php foreach (warna_kartu() as $warna => $label): ?>
                    <label class="swatch">
                        <input type="radio" name="warna" value="<?= $warna ?>" required
                            <?= set_radio('warna', $warna, ($kartu->warna ?? 'koral') === $warna) ?>>
                        <span class="theme-<?= $warna ?>" aria-hidden="true"></span><?= $label ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <button class="btn btn-dark" type="submit"><?= $kartu ? 'Simpan perubahan' : 'Buat kartu' ?></button>
    <?= form_close() ?>
</section>
