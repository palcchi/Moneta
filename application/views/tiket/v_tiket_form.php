<section class="form-panel surface finance-form">
    <a class="text-link back-link" href="<?= site_url('tiket') ?>">← Tiket</a>
    <header class="form-heading">
        <h1><?= html_escape($title) ?></h1>
        <p>Simpan QR agar mudah dibuka saat kamu membutuhkannya.</p>
    </header>
    <?= form_open($tiket ? 'tiket/update/' . $tiket->id_tiket : 'tiket/insert') ?>
        <div class="scan-panel" data-scanner>
            <div class="list-icon ticket-icon" aria-hidden="true"><span class="nav-icon icon-ticket"></span></div>
            <div><h2>Baca QR tiket</h2><p>Pakai kamera atau pilih gambar dari galeri.</p></div>
            <div class="scan-actions">
                <button class="btn btn-secondary" type="button" data-camera>Gunakan kamera</button>
                <label class="btn btn-secondary scan-upload">Pilih foto
                    <input type="file" accept="image/*" data-qr-file aria-label="Pilih foto QR tiket">
                </label>
            </div>
            <div class="scan-video" data-viewfinder hidden>
                <video playsinline muted></video>
                <button class="btn btn-secondary" type="button" data-stop-camera>Tutup kamera</button>
            </div>
            <p class="scan-status" role="status" data-scan-status></p>
        </div>
        <input type="hidden" name="kode_pindai" data-scan-payload>
        <div class="form-group">
            <label for="kode">Isi QR atau kode tiket</label>
            <textarea class="form-control" id="kode" name="kode" maxlength="1500" required rows="2"
                      spellcheck="false" autocapitalize="off" placeholder="Terisi saat QR terbaca, atau masukkan kode sendiri"><?= set_value('kode', $tiket->kode ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label for="nama_tiket">Nama tiket</label>
            <input class="form-control" id="nama_tiket" name="nama_tiket" maxlength="80" required
                   placeholder="Contoh: Konser Sabtu" value="<?= set_value('nama_tiket', $tiket->nama_tiket ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="kategori">Jenis pass</label>
            <select class="form-control" id="kategori" name="kategori">
                <?php foreach (kategori_pass() as $jenis => $label): ?>
                    <option value="<?= html_escape($jenis) ?>" <?= set_select('kategori', $jenis, ($tiket->kategori ?? 'event') === $jenis) ?>><?= html_escape($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label for="lokasi">Lokasi <small>Opsional</small></label>
                <input class="form-control" id="lokasi" name="lokasi" maxlength="80" value="<?= set_value('lokasi', $tiket->lokasi ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="tanggal">Tanggal <small>Opsional</small></label>
                <input class="form-control" id="tanggal" name="tanggal" type="date" value="<?= set_value('tanggal', $tiket->tanggal ?? '') ?>">
            </div>
        </div>
        <div class="finance-submit"><button class="btn btn-primary" type="submit">Simpan tiket</button></div>
    <?= form_close() ?>
</section>

