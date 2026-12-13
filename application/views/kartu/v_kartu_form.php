<section class="form-panel surface studio-panel" data-card-studio>
    <a class="text-link back-link" href="<?= site_url('kartu') ?>">← Kartu</a>
    <div class="studio-title"><h1><?= html_escape($title) ?></h1><p class="muted">Material, foto, dan stiker untuk kartu kamu.</p></div>
    <?= form_open_multipart($kartu ? 'kartu/update/' . $kartu->id_kartu : 'kartu/insert') ?>
    <div class="spatial-settings"><div class="studio-fields">
        <div class="form-grid">
            <div class="form-group"><label for="nama_kartu">Nama kartu</label><input class="form-control" id="nama_kartu" name="nama_kartu" maxlength="40" required placeholder="Kartu harian" value="<?= html_escape(set_value('nama_kartu', $kartu->nama_kartu ?? '')) ?>"></div>
            <div class="form-group"><label for="penerbit">Penerbit</label><input class="form-control" id="penerbit" name="penerbit" maxlength="40" required placeholder="BCA" value="<?= html_escape(set_value('penerbit', $kartu->penerbit ?? '')) ?>"></div>
            <div class="form-group"><label for="jenis">Jenis kartu</label><select class="form-control" id="jenis" name="jenis" required><?php foreach (jenis_kartu() as $jenis => $label): ?><option value="<?= html_escape($jenis) ?>" <?= set_select('jenis', $jenis, ($kartu->jenis ?? 'bank') === $jenis) ?>><?= html_escape($label) ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label for="digit_akhir">4 digit terakhir <small>Opsional</small></label><input class="form-control" id="digit_akhir" name="digit_akhir" maxlength="4" pattern="[0-9]{4}" inputmode="numeric" placeholder="1234" value="<?= html_escape(set_value('digit_akhir', $kartu->digit_akhir ?? '')) ?>"></div>
        </div>
        <fieldset class="orbital-settings"><legend>Material kartu</legend>
            <div class="form-grid"><div class="form-group"><label for="finish">Finishing</label>
            <select class="form-control" id="finish" name="finish">
                <?php foreach (array('silver' => 'Silver satin', 'black' => 'Black titanium', 'chrome' => 'Chrome', 'iridescent' => 'Iridescent') as $finish => $label): ?>
                    <option value="<?= $finish ?>" <?= material_spasial_kartu($kartu) === $finish ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select></div><div class="form-group"><label for="accent">Warna pantulan</label>
            <input type="color" id="accent" name="accent" value="<?= html_escape(preg_match('/^#[0-9a-fA-F]{6}$/D', (string)($kartu->accent ?? '')) ? $kartu->accent : '#b4a7f5') ?>"></div></div>
        </fieldset>
        <div class="form-group photo-controls"><label for="foto_kartu">Foto kartu <small>Opsional</small></label><input type="file" id="foto_kartu" name="foto_kartu" accept="image/jpeg,image/png,image/webp" aria-describedby="foto_hint"><p class="muted" id="foto_hint">JPG, PNG, atau WebP, maksimal 5 MB.</p><?php if (!empty($kartu->foto_revisi)): ?><label class="photo-remove"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto tersimpan</label><?php endif; ?></div>
    </div>
    </div>
    <input type="hidden" name="galeri_stiker" data-spatial-payload value="">
    <?php $this->load->view('kartu/v_kartu_spatial', array('item' => $kartu, 'galeri' => $galeri, 'spatial_editor' => TRUE)); ?>
    <div class="studio-save"><p role="status" data-save-status></p><button class="btn btn-primary" type="submit"><?= $kartu ? 'Simpan perubahan' : 'Simpan kartu' ?></button></div>
    <?= form_close() ?>
</section>
