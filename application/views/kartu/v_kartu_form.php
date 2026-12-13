<section class="form-panel surface studio-panel" data-card-studio>
    <a class="text-link back-link" href="<?= site_url('kartu') ?>">← Kartu</a>
    <div class="studio-title">
    <h1><?= html_escape($title) ?></h1>
    <p class="muted">Detail kartu dan tampilan personal</p>
    </div>
    <?= form_open_multipart($kartu ? 'kartu/update/' . $kartu->id_kartu : 'kartu/insert') ?>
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
                <input class="form-control" id="penerbit" name="penerbit" list="daftar_penerbit" maxlength="40" required
                       placeholder="Contoh: BCA" value="<?= set_value('penerbit', $kartu->penerbit ?? '') ?>">
                <datalist id="daftar_penerbit">
                    <?php foreach ($penerbit_kartu as $penerbit): ?>
                        <option value="<?= html_escape($penerbit) ?>"></option>
                    <?php endforeach; ?>
                </datalist>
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
        <div class="form-group photo-controls">
            <label for="foto_kartu">Foto kartu <small>Opsional</small></label>
            <input type="file" id="foto_kartu" name="foto_kartu" accept="image/jpeg,image/png,image/webp" aria-describedby="foto_hint">
            <p class="muted" id="foto_hint">JPG, PNG, atau WebP. Maksimal 5 MB. Foto dipotong mengikuti bidang kartu.</p>
            <?php if (!empty($kartu->foto_revisi)): ?>
                <label class="photo-remove"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto yang tersimpan</label>
            <?php endif; ?>
        </div>
        </div>
        <div class="studio-preview">
            <h2>Pratinjau kartu</h2>
            <?php $this->load->view('kartu/v_kartu_visual', array('item' => $kartu ?? new stdClass(), 'editor_foto' => TRUE)); ?>
            <p class="muted">Tanpa foto, kartu baru mendapat warna bawaan saat disimpan.</p>
            <p class="muted" role="status" data-photo-status></p>
        </div>
        </div>
        <div class="studio-save"><p role="status" data-unsaved></p><button class="btn btn-primary" type="submit"><?= $kartu ? 'Simpan perubahan' : 'Simpan kartu' ?></button></div>
    <?= form_close() ?>
</section>
