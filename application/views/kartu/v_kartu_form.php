<section class="form-panel surface">
    <a class="text-link back-link" href="<?= site_url('kartu') ?>">← Kartu</a>
    <h1><?= html_escape($title) ?></h1>
    <?= form_open($kartu ? 'kartu/update/' . $kartu->id_kartu : 'kartu/insert') ?>
        <div class="form-grid">
            <div class="form-group">
                <label for="nama_kartu">Nama kartu</label>
                <input class="form-control" id="nama_kartu" name="nama_kartu" maxlength="40" required
                       placeholder="Contoh: Kartu harian" value="<?= set_value('nama_kartu', $kartu->nama_kartu ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="penerbit">Penerbit</label>
                <input class="form-control" id="penerbit" name="penerbit" maxlength="40" required
                       placeholder="Contoh: BCA" value="<?= set_value('penerbit', $kartu->penerbit ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="jenis">Jenis kartu</label>
                <select class="form-control" id="jenis" name="jenis" required>
                    <?php foreach (jenis_kartu() as $jenis => $label): ?>
                        <option value="<?= $jenis ?>" <?= set_select('jenis', $jenis, ($kartu->jenis ?? 'bank') === $jenis) ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="digit_akhir">4 digit terakhir <small>Opsional</small></label>
                <input class="form-control" id="digit_akhir" name="digit_akhir" maxlength="4" pattern="[0-9]{4}" inputmode="numeric"
                       placeholder="1234" value="<?= set_value('digit_akhir', $kartu->digit_akhir ?? '') ?>">
            </div>
        </div>
        <fieldset class="form-group">
            <legend>Desain Moneta</legend>
            <div class="template-grid">
                <?php foreach (template_kartu() as $warna => $label): ?>
                    <label class="template-option">
                        <input type="radio" name="template" value="<?= $warna ?>" required
                            <?= set_radio('template', $warna, ($kartu->template ?? 'ink') === $warna) ?>>
                        <span class="template-art theme-<?= $warna ?>" aria-hidden="true"><span class="card-decoration"><i></i><i></i><i></i></span></span>
                        <span><?= $label ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <button class="btn btn-primary" type="submit"><?= $kartu ? 'Simpan perubahan' : 'Simpan kartu' ?></button>
    <?= form_close() ?>
</section>
