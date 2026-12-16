<?php
$profil = profil_kartu($kartu);
$jenis_aktif = set_value('jenis', $kartu->jenis ?? 'bank', FALSE);
$penerbit_aktif = set_value('penerbit', $kartu->penerbit ?? '', FALSE);
?>
<section class="form-panel surface finance-form">
    <a class="text-link back-link" href="<?= site_url($id_dompet ? 'dompet/detail/'.$id_dompet : 'kartu') ?>"><?= $id_dompet ? '← Dompet' : '← Kartu' ?></a>
    <header class="form-heading">
        <h1><?= html_escape($title) ?></h1>
        <p>Pilih penerbit, lalu beri nama yang mudah kamu kenali.</p>
    </header>
    <div class="card-form-preview" data-card-preview aria-hidden="true">
        <?php $this->load->view('kartu/v_kartu_visual', array(
            'item' => (object) array('id_kartu' => $kartu->id_kartu ?? 0,
                'jenis' => $jenis_aktif, 'accent' => $warna_kartu, 'foto_revisi' => $kartu->foto_revisi ?? '',
                'digit_akhir' => set_value('digit_akhir', $kartu->digit_akhir ?? '', FALSE),
                'penerbit' => $penerbit_aktif ?: 'Penerbit',
                'nama_kartu' => set_value('nama_kartu', $kartu->nama_kartu ?? '', FALSE) ?: 'Kartu baru'),
            'tanpa_transisi' => TRUE
        )); ?>
    </div>
    <?= form_open_multipart($kartu ? 'kartu/update/' . $kartu->id_kartu : 'kartu/insert') ?>
        <?php if ($id_dompet): ?><input type="hidden" name="id_dompet" value="<?= (int) $id_dompet ?>"><?php endif; ?>
        <fieldset class="finance-fields">
            <legend>Identitas kartu</legend>
            <div class="form-grid">
                <div class="form-group">
                    <label for="jenis">Jenis kartu</label>
                    <select class="form-control" id="jenis" name="jenis" required>
                        <?php foreach (jenis_kartu() as $jenis => $label): ?>
                            <option value="<?= html_escape($jenis) ?>" <?= $jenis_aktif === $jenis ? 'selected' : '' ?>><?= html_escape($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" data-issuer-presets hidden>
                    <label for="penerbit_preset">Pilih penerbit Indonesia</label>
                    <select class="form-control" id="penerbit_preset">
                        <option value="">Pilih atau ketik sendiri</option>
                        <?php foreach (penerbit_indonesia() as $kelompok => $penerbit): ?>
                            <?php foreach ($penerbit as $nama => $warna): ?>
                                <option value="<?= html_escape($nama) ?>" data-kind="<?= html_escape($kelompok) ?>" data-color="<?= html_escape($warna) ?>"
                                    <?= $penerbit_aktif === $nama && $jenis_aktif === $kelompok ? 'selected' : '' ?>><?= html_escape($nama) ?></option>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="penerbit">Nama penerbit</label>
                    <input class="form-control" id="penerbit" name="penerbit" maxlength="40" required placeholder="Contoh: BCA" value="<?= html_escape($penerbit_aktif) ?>">
                </div>
                <div class="form-group">
                    <label for="nama_kartu">Nama kartu</label>
                    <input class="form-control" id="nama_kartu" name="nama_kartu" maxlength="40" required placeholder="Contoh: Kartu harian" value="<?= set_value('nama_kartu', $kartu->nama_kartu ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="digit_akhir">4 digit terakhir <small>Opsional</small></label>
                    <input class="form-control" id="digit_akhir" name="digit_akhir" maxlength="4" pattern="[0-9]{4}" inputmode="numeric" placeholder="1234" value="<?= set_value('digit_akhir', $kartu->digit_akhir ?? '') ?>">
                </div>
            </div>
        </fieldset>
        <?php if ($profil_tersedia): ?>
            <fieldset class="finance-fields" data-bank-fields>
                <legend>Detail kartu bank <small>Opsional</small></legend>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="pemegang">Nama pemegang</label>
                        <input class="form-control" id="pemegang" name="pemegang" maxlength="40" value="<?= set_value('pemegang', $profil['pemegang'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="tipe_bank">Tipe kartu</label>
                        <select class="form-control" id="tipe_bank" name="tipe_bank">
                            <option value="">Pilih tipe</option>
                            <?php foreach (array('Debit', 'Kredit', 'Prabayar') as $tipe): ?>
                                <option value="<?= $tipe ?>" <?= set_value('tipe_bank', $profil['tipe_bank'] ?? '', FALSE) === $tipe ? 'selected' : '' ?>><?= $tipe ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jaringan">Jaringan</label>
                        <select class="form-control" id="jaringan" name="jaringan">
                            <option value="">Pilih jaringan</option>
                            <?php foreach (jaringan_kartu() as $jaringan): ?>
                                <option value="<?= html_escape($jaringan) ?>" <?= set_value('jaringan', $profil['jaringan'] ?? '', FALSE) === $jaringan ? 'selected' : '' ?>><?= html_escape($jaringan) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="berlaku">Berlaku hingga</label>
                        <input class="form-control" type="month" id="berlaku" name="berlaku" min="2000-01" max="2099-12" value="<?= set_value('berlaku', $profil['berlaku'] ?? '') ?>">
                    </div>
                </div>
            </fieldset>
        <?php endif; ?>
        <details class="finance-fields card-appearance">
            <summary>Tampilan kartu</summary>
            <div class="form-group">
                <label for="accent">Warna kartu</label>
                <input type="color" id="accent" name="accent" value="<?= html_escape($warna_kartu) ?>">
            </div>
            <div class="form-group photo-controls">
                <label for="foto_kartu">Foto sampul <small>Opsional</small></label>
                <input type="file" id="foto_kartu" name="foto_kartu" accept="image/jpeg,image/png,image/webp" aria-describedby="foto_hint">
                <p class="muted" id="foto_hint">JPG, PNG, atau WebP, maksimal 5 MB. Gunakan gambar sampul tanpa detail pembayaran.</p>
                <?php if (!empty($kartu->foto_revisi)): ?>
                    <label class="photo-remove"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto tersimpan</label>
                <?php endif; ?>
            </div>
        </details>
        <div class="finance-submit">
            <button class="btn btn-primary" type="submit"><?= $kartu ? 'Simpan perubahan' : 'Simpan kartu' ?></button>
        </div>
    <?= form_close() ?>
</section>
