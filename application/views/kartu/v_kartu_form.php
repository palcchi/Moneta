<section class="form-panel surface studio-panel" data-card-studio>
    <a class="text-link back-link" href="<?= site_url('kartu') ?>">← Kartu</a>
    <h1><?= html_escape($title) ?></h1>
    <?= form_open($kartu ? 'kartu/update/' . $kartu->id_kartu : 'kartu/insert') ?>
        <div class="studio-grid">
        <div class="studio-fields">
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
        <fieldset class="form-group finish-picker">
            <legend>Bahan kartu</legend>
            <label><input type="radio" name="finish" value="black" <?= set_radio('finish', 'black', ($kartu->finish ?? 'black') === 'black') ?> required> Black</label>
            <label><input type="radio" name="finish" value="silver" <?= set_radio('finish', 'silver', ($kartu->finish ?? 'black') === 'silver') ?>> Silver</label>
        </fieldset>
        <div class="form-group accent-picker">
            <label for="accent">Warna gradien</label>
            <input type="color" id="accent" name="accent" value="<?= html_escape(set_value('accent', $kartu->accent ?? '#8c79ff', FALSE)) ?>">
        </div>
        <p class="muted">Masukkan nama, penerbit, dan empat digit terakhir saja.</p>
        </div>
        <div class="studio-preview">
            <h2>Pratinjau kartu</h2>
            <?php
                $preview = $kartu ? clone $kartu : new stdClass();
                unset($preview->id_kartu);
                if ($kartu && is_string($this->input->post('stickers'))) {
                    $preview->stickers = json_encode(stiker_kartu($this->input->post('stickers')));
                }
                $this->load->view('kartu/v_kartu_visual', array('item' => $preview, 'editor_stiker' => (bool) $kartu));
            ?>
            <?php if ($kartu): ?>
                <input type="hidden" name="stickers" value="<?= html_escape(json_encode(stiker_kartu($preview->stickers ?? ''))) ?>">
                <div class="sticker-tools">
                    <h3>Stiker hologram</h3>
                    <p class="muted">Ketuk untuk menempel atau seret ke kartu. Pilih stiker di kartu, lalu gunakan tombol panah untuk menggesernya.</p>
                    <div class="sticker-palette" aria-label="Pilihan stiker">
                        <?php foreach (stiker_moneta() as $id => $stiker): ?>
                            <button class="sticker-option" type="button" data-palette="<?= $id ?>" aria-label="<?= html_escape($stiker[1]) ?>" title="<?= html_escape($stiker[1]) ?>"><?= $stiker[0] ?></button>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn btn-secondary" data-remove-sticker hidden>Lepas stiker terpilih</button>
                    <p class="sr-only" role="status" data-sticker-status></p>
                </div>
            <?php else: ?>
                <p class="muted">Simpan kartu untuk menambahkan stiker.</p>
            <?php endif; ?>
        </div>
        </div>
        <button class="btn btn-primary" type="submit"><?= $kartu ? 'Simpan perubahan' : 'Simpan kartu' ?></button>
    <?= form_close() ?>
</section>
