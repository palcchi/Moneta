<section class="form-panel surface studio-panel" data-card-studio>
    <a class="text-link back-link" href="<?= site_url('kartu') ?>">← Kartu</a>
    <div class="studio-title"><h1><?= html_escape($title) ?></h1><p class="muted">Personalize your card · Orbital Studio</p></div>
    <?= form_open_multipart($kartu ? 'kartu/update/' . $kartu->id_kartu : 'kartu/insert') ?>
    <div class="studio-grid"><div class="studio-fields">
        <div class="form-grid">
            <div class="form-group"><label for="nama_kartu">Nama kartu</label><input class="form-control" id="nama_kartu" name="nama_kartu" maxlength="40" required placeholder="Kartu harian" value="<?= html_escape(set_value('nama_kartu', $kartu->nama_kartu ?? '')) ?>"></div>
            <div class="form-group"><label for="penerbit">Penerbit</label><input class="form-control" id="penerbit" name="penerbit" maxlength="40" required placeholder="BCA" value="<?= html_escape(set_value('penerbit', $kartu->penerbit ?? '')) ?>"></div>
            <div class="form-group"><label for="jenis">Jenis kartu</label><select class="form-control" id="jenis" name="jenis" required><?php foreach (jenis_kartu() as $jenis => $label): ?><option value="<?= html_escape($jenis) ?>" <?= set_select('jenis', $jenis, ($kartu->jenis ?? 'bank') === $jenis) ?>><?= html_escape($label) ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label for="digit_akhir">4 digit terakhir <small>Opsional</small></label><input class="form-control" id="digit_akhir" name="digit_akhir" maxlength="4" pattern="[0-9]{4}" inputmode="numeric" placeholder="1234" value="<?= html_escape(set_value('digit_akhir', $kartu->digit_akhir ?? '')) ?>"></div>
        </div>
        <fieldset class="orbital-settings"><legend>Material kartu</legend>
            <div class="finish-options"><label><input type="radio" name="finish" value="silver" <?= ($kartu->finish ?? 'silver') !== 'black' ? 'checked' : '' ?>> Silver</label><label><input type="radio" name="finish" value="black" <?= ($kartu->finish ?? '') === 'black' ? 'checked' : '' ?>> Black titanium</label></div>
            <label for="accent">Warna pantulan</label><input type="color" id="accent" name="accent" value="<?= html_escape(preg_match('/^#[0-9a-fA-F]{6}$/D', (string)($kartu->accent ?? '')) ? $kartu->accent : '#b4a7f5') ?>">
        </fieldset>
        <fieldset class="orbital-settings"><legend>Holographic stickers <small>· maksimal 10</small></legend><p class="muted">Pilih sticker lalu seret pada kartu. Klik sticker di kartu untuk menghapusnya. Semua desain original Moneta.</p>
            <div class="sticker-tray" data-sticker-tray>
                <?php foreach (array('orbit'=>'Orbit','comet'=>'Comet','nova'=>'Nova','bloom'=>'Bloom','bolt'=>'Bolt','heart'=>'Heart','moon'=>'Moon','wave'=>'Wave','diamond'=>'Diamond','star'=>'Star') as $id => $label): ?>
                <button type="button" class="sticker-choice" data-sticker-add="<?= $id ?>" aria-label="Tambah stiker <?= $label ?>"><span class="foil-sticker foil-<?= $id ?>"><span class="foil-sticker-shape"></span></span><small><?= $label ?></small></button>
                <?php endforeach; ?>
            </div><input type="hidden" name="stickers" data-sticker-input value="<?= html_escape($kartu->stickers ?? '[]') ?>"><p class="muted" role="status" data-sticker-status></p>
        </fieldset>
        <div class="form-group photo-controls"><label for="foto_kartu">Foto kartu <small>Opsional</small></label><input type="file" id="foto_kartu" name="foto_kartu" accept="image/jpeg,image/png,image/webp" aria-describedby="foto_hint"><p class="muted" id="foto_hint">JPG, PNG, atau WebP, maksimal 5 MB.</p><?php if (!empty($kartu->foto_revisi)): ?><label class="photo-remove"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto tersimpan</label><?php endif; ?></div>
    </div>
    <div class="studio-preview"><h2>Pratinjau kartu</h2><?php $this->load->view('kartu/v_kartu_visual', array('item' => $kartu ?? new stdClass(), 'editor_foto' => TRUE)); ?><p class="muted">Sticker bergerak mengikuti kartu dan disimpan sesuai posisinya.</p><p class="muted" role="status" data-photo-status></p></div>
    </div><div class="studio-save"><p role="status" data-unsaved></p><button class="btn btn-primary" type="submit"><?= $kartu ? 'Simpan perubahan' : 'Simpan kartu' ?></button></div>
    <?= form_close() ?>
</section>