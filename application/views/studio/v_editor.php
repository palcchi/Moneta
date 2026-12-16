<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff">
    <title>Moneta · Avatar Studio</title>
    <link rel="icon" href="<?= base_url('asset/img/moneta-orbit.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= base_url('asset/studio/editor.css') ?>?v=4">
    <script type="module" src="<?= base_url('asset/studio/editor.js') ?>?v=4"></script>
</head>
<body>
    <a class="skip" href="#editor">Langsung ke editor</a>
    <header class="studio-header">
        <a href="<?= site_url() ?>" class="wordmark">moneta<span> studio</span></a>
        <div class="header-actions">
            <a class="subtle-link" href="<?= site_url('dashboard') ?>">Dompet</a>
            <a class="subtle-link" href="<?= site_url('auth') ?>">Akun</a>
            <button type="button" id="koleksi-open">Koleksi</button>
        </div>
    </header>
    <main class="studio-layout" id="editor">
        <section class="stage-workspace" aria-label="Panggung avatar">
            <header class="project-heading">
                <h1>Panggung</h1>
                <button type="button" id="project-new">+ Avatar baru</button>
            </header>
            <div class="stage" id="avatar-stage">
                <span class="stage-tag"><span class="live-dot" aria-hidden="true"></span><span id="stage-mode">Santai</span></span>
                <div class="stage-grid" aria-hidden="true"></div>
                <div id="avatar-preview"><p>Memuat avatar…</p></div>
            </div>
            <div class="timeline-transport" id="timeline-transport" hidden>
                <button type="button" id="clip-play" aria-label="Putar klip">Putar</button>
                <div class="scrubber">
                    <label class="sr-only" for="clip-playhead">Posisi playhead</label>
                    <input id="clip-playhead" type="range" min="0" max="1" step="0.0001" value="0">
                    <div class="scrubber-time"><output id="clip-time" for="clip-playhead">0.00 dtk</output><span id="clip-duration"></span></div>
                </div>
                <button type="button" id="clip-previous" aria-label="Frame sebelumnya">−1f</button>
                <button type="button" id="clip-next" aria-label="Frame berikutnya">+1f</button>
            </div>
            <div class="transport">
                <div class="motion-buttons" role="group" aria-label="Mode animasi">
                    <button type="button" data-state="idle" aria-pressed="true">Santai</button>
                    <button type="button" data-state="thinking" aria-pressed="false">Berpikir</button>
                    <button type="button" data-state="happy" aria-pressed="false">Senang</button>
                    <button type="button" data-state="working" aria-pressed="false">Bekerja</button>
                </div>
                <button type="button" class="action-pause" id="motion-pause" aria-pressed="false">Jeda</button>
                <div class="player-extras">
                    <button type="button" id="face-open" aria-haspopup="dialog">Ekspresi <span id="face-current">Otomatis</span></button>
                    <div class="gesture-row" role="group" aria-label="Gestur">
                        <button type="button" data-gesture="nod">Angguk</button>
                        <button type="button" data-gesture="bounce">Lompat</button>
                        <button type="button" data-gesture="spin">Berputar</button>
                    </div>
                </div>
            </div>
        </section>
        <aside class="inspector" aria-label="Pengaturan avatar">
            <?= form_open('studio/simpan', array('id' => 'avatar-form')) ?>
                <header class="inspector-title">
                    <div><h2>Editor avatar</h2><p id="project-status" role="status">Avatar belum disimpan.</p></div>
                    <button class="primary" type="submit" id="project-save">Simpan</button>
                </header>
                <div class="editor-tabs" role="tablist" aria-label="Panel editor">
                    <?php foreach (array('avatar' => 'Avatar', 'pose' => 'Pose', 'states' => 'State', 'clips' => 'Klip', 'export' => 'Ekspor') as $key => $label): ?>
                        <button type="button" role="tab" id="tab-<?= $key ?>" aria-controls="panel-<?= $key ?>"
                            aria-selected="<?= $key === 'avatar' ? 'true' : 'false' ?>"
                            tabindex="<?= $key === 'avatar' ? '0' : '-1' ?>"><?= $label ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="inspector-body" role="tabpanel" id="panel-avatar" aria-labelledby="tab-avatar">
                    <label for="avatar-name">Nama avatar</label>
                    <input id="avatar-name" name="nama" type="text" maxlength="50" required value="Momo">
                    <fieldset>
                        <legend>Preset</legend>
                        <div class="presets">
                            <button type="button" data-preset="momo" class="preset preset-momo"><span aria-hidden="true"></span>Momo</button>
                            <button type="button" data-preset="kiko" class="preset preset-kiko"><span aria-hidden="true"></span>Kiko</button>
                            <button type="button" data-preset="nox" class="preset preset-nox"><span aria-hidden="true"></span>Nox</button>
                        </div>
                    </fieldset>
                    <div class="control-grid">
                        <label>Bentuk<select data-design="shape"><option value="cube">Kotak</option><option value="sphere">Bulat</option><option value="capsule">Kapsul</option><option value="diamond">Berlian</option></select></label>
                        <label>Mulut<select data-design="mouth"><option value="smile">Senyum</option><option value="dot">Bulat</option><option value="none">Tanpa mulut</option></select></label>
                        <label>Warna badan<input type="color" data-design="body" value="#d8f394"></label>
                        <label>Warna mata<input type="color" data-design="eyes" value="#1a2237"></label>
                    </div>
                    <details class="adjustments" open>
                        <summary>Detail bentuk dan wajah</summary>
                        <label>Sudut membulat<input type="range" min="0" max="100" data-design="roundness" value="58"></label>
                        <label>Tinggi mata<input type="range" min="0" max="100" data-design="eyeHeight" value="64"></label>
                        <label>Jarak mata<input type="range" min="0" max="100" data-design="eyeGap" value="52"></label>
                        <label>Lebar mata<input type="range" min="45" max="155" data-look="eyeWidth" value="96"></label>
                        <label>Posisi mata<input type="range" min="-45" max="45" data-look="eyeShift" value="-6"></label>
                        <label>Perspektif<input type="range" min="10" max="200" data-look="perspective" value="55"></label>
                        <label>Hidung<select data-look="nose"><option value="none">Tanpa hidung</option><option value="ellipse">Bulat</option><option value="inverted-triangle">Segitiga</option><option value="rounded">Kotak membulat</option></select></label>
                        <label>Tebal garis luar<input type="range" min="0" max="24" data-look="outlineWidth" value="0"></label>
                        <label>Warna garis luar<input type="color" data-look="outlineColor" value="#172644"></label>
                    </details>
                    <section class="body-editor" aria-labelledby="body-editor-title">
                        <div class="body-editor-heading">
                            <h3 id="body-editor-title">Bagian tubuh</h3>
                            <span id="part-count" aria-live="polite">0 / 16</span>
                        </div>
                        <div class="part-actions">
                            <label class="sr-only" for="part-shape-new">Bentuk bagian baru</label>
                            <select id="part-shape-new">
                                <option value="sphere">Bulat</option><option value="cube">Kotak</option>
                                <option value="capsule">Kapsul</option><option value="cone">Kerucut</option>
                                <option value="cylinder">Silinder</option><option value="diamond">Berlian</option>
                                <option value="trapezoid">Trapesium</option>
                            </select>
                            <button type="button" id="part-add">+ Tambah</button>
                        </div>
                        <p id="part-empty">Tambahkan bentuk untuk membuat telinga, antena, atau aksesori.</p>
                        <div id="part-panel" hidden>
                            <label for="part-select">Bagian aktif</label>
                            <select id="part-select"></select>
                            <div class="part-actions part-edit-actions">
                                <button type="button" id="part-duplicate">Duplikat</button>
                                <button type="button" id="part-mirror">Cermin</button>
                                <button type="button" id="part-remove">Hapus bagian</button>
                            </div>
                            <div class="control-grid part-basics">
                                <label>Nama bagian<input type="text" data-part="name" maxlength="28"></label>
                                <label>Warna bagian<input type="color" data-part="color"></label>
                                <label>Bentuk bagian<select data-part="shape">
                                    <option value="sphere">Bulat</option><option value="cube">Kotak</option>
                                    <option value="capsule">Kapsul</option><option value="cone">Kerucut</option>
                                    <option value="cylinder">Silinder</option><option value="diamond">Berlian</option>
                                    <option value="trapezoid">Trapesium</option>
                                </select></label>
                                <label>Sudut membulat<input type="range" data-part="roundness" min="0" max="100"></label>
                            </div>
                            <label class="toggle"><input type="checkbox" data-part="followsHead"> Ikut rotasi kepala</label>
                            <div class="part-transforms">
                                <?php foreach (array(
                                    'Posisi' => array('x' => 'X', 'y' => 'Y', 'z' => 'Z'),
                                    'Ukuran' => array('width' => 'Lebar', 'height' => 'Tinggi', 'depth' => 'Dalam'),
                                    'Rotasi' => array('rx' => 'X', 'ry' => 'Y', 'rz' => 'Z')
                                ) as $group => $axes): ?>
                                    <fieldset>
                                        <legend><?= $group ?><?= $group === 'Rotasi' ? ' (°)' : '' ?></legend>
                                        <div class="part-axis-grid">
                                            <?php foreach ($axes as $axis => $label): ?>
                                                <label><span aria-hidden="true"><?= $label ?></span>
                                                    <input type="number" inputmode="<?= $group === 'Ukuran' ? 'numeric' : 'text' ?>"
                                                        step="1" min="<?= $group === 'Ukuran' ? 8 : -180 ?>" max="<?= $group === 'Ukuran' ? 240 : 180 ?>"
                                                        data-part="<?= $axis ?>" aria-label="<?= $group.' '.$label ?>">
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </fieldset>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </section>
                </div>
            <?= form_close() ?>
            <section class="inspector-body" role="tabpanel" id="panel-pose" aria-labelledby="tab-pose" hidden>
                <h3>Arah pandang</h3>
                <p>Geser avatar di panggung untuk mengatur arah kepala.</p>
                <label>Horizontal<input type="range" min="-100" max="100" value="0" data-pose="0"></label>
                <label>Vertikal<input type="range" min="-100" max="100" value="0" data-pose="1"></label>
                <label class="toggle"><input type="checkbox" id="follow-pointer"> Ikuti kursor</label>
                <button type="button" id="pose-reset">Reset arah</button>
            </section>
            <section class="inspector-body" role="tabpanel" id="panel-states" aria-labelledby="tab-states" hidden>
                <label class="stacked">State animasi<select id="state-select"></select></label>
                <p id="state-detail"></p>
                <ul id="state-clips" class="state-clips"></ul>
            </section>
            <section class="inspector-body" role="tabpanel" id="panel-clips" aria-labelledby="tab-clips" hidden>
                <label class="stacked">Klip animasi<select id="clip-select"></select></label>
                <label class="stacked">Track<select id="clip-track"></select></label>
                <div class="clip-actions">
                    <button type="button" id="key-add">+ Keyframe</button>
                    <button type="button" id="clip-download">Unduh klip</button>
                    <button type="button" id="clip-reset" disabled>Reset klip</button>
                </div>
                <h3>Linimasa keyframe</h3>
                <div id="clip-timeline"></div>
                <label class="stacked">Keyframe di track<select id="key-picker"></select></label>
                <fieldset id="key-editor" hidden>
                    <legend>Keyframe</legend>
                    <div class="key-fields">
                        <label class="stacked">Waktu (dtk)<input type="number" min="0" step="any" id="key-time" inputmode="decimal"></label>
                        <div id="key-values"></div>
                    </div>
                    <button type="button" id="key-delete">Hapus keyframe</button>
                </fieldset>
                <p id="clip-status" role="status"></p>
            </section>
            <section class="inspector-body export-area" role="tabpanel" id="panel-export" aria-labelledby="tab-export" hidden>
                <h3>Foto avatar</h3>
                <label class="stacked">Resolusi<select id="export-size"><option value="512">512 × 512</option><option value="1024" selected>1024 × 1024</option><option value="2048">2048 × 2048</option></select></label>
                <label class="stacked">Latar foto<select id="export-background"><option value="transparent">Transparan</option><option value="solid">Warna solid</option><option value="linear">Gradasi linear</option><option value="radial">Gradasi radial</option></select></label>
                <label class="stacked" id="export-color-field" hidden>Warna latar<input type="color" id="export-color" value="#eef4ff"></label>
                <label class="stacked" id="export-color-end-field" hidden>Warna kedua<input type="color" id="export-color-end" value="#a5c3ff"></label>
                <div class="gesture-row">
                    <button type="button" data-export="png">PNG</button>
                    <button type="button" data-export="svg">SVG</button>
                    <button type="button" data-export="json">Avatar JSON</button>
                </div>
                <p id="export-status" role="status"></p>
            </section>
        </aside>
    </main>
    <footer class="studio-footer">
        <a href="https://github.com/smontlouis/bible-strong-avatar-lab">Motion engine · Bible Strong Avatar Lab</a>
    </footer>
    <dialog id="face-dialog" aria-labelledby="face-title">
        <header class="inspector-title">
            <h2 id="face-title">Ekspresi</h2>
            <form method="dialog"><button>Tutup</button></form>
        </header>
        <div class="face-gallery" id="face-gallery"></div>
    </dialog>
    <dialog id="koleksi" aria-labelledby="koleksi-title">
        <header class="inspector-title">
            <h2 id="koleksi-title">Koleksi avatar</h2>
            <form method="dialog"><button>Tutup</button></form>
        </header>
        <p id="koleksi-empty">Belum ada avatar tersimpan.</p>
        <ul id="koleksi-list"></ul>
    </dialog>
    <noscript><p class="noscript">Aktifkan JavaScript untuk mengedit dan mengekspor avatar.</p></noscript>
    <script type="application/json" id="studio-projects"><?= json_encode($proyek, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?></script>
</body>
</html>
