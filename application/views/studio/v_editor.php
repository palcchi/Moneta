<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff">
    <title>Moneta · Avatar Studio</title>
    <link rel="icon" href="<?= base_url('asset/img/moneta-orbit.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= base_url('asset/studio/editor.css') ?>?v=11">
    <script type="module" src="<?= base_url('asset/studio/editor.js') ?>?v=11"></script>
</head>
<body>
    <a class="skip" href="#editor">Langsung ke editor</a>
    <header class="studio-header">
        <a href="<?= site_url() ?>" class="wordmark"><i aria-hidden="true"></i>moneta<span> studio</span></a>
        <button type="button" id="koleksi-open">Koleksi saya</button>
    </header>
    <main class="studio-layout" id="editor">
        <div class="stage-workspace">
            <section class="stage-pin" aria-label="Panggung avatar">
                <div class="stage" id="avatar-stage">
                    <span class="stage-tag"><span class="live-dot" aria-hidden="true"></span><span id="stage-mode">Santai</span></span>
                    <div id="avatar-preview"><p>Memuat avatar…</p></div>
                    <button type="button" id="photo-open" class="photo-open">Foto avatar</button>
                </div>
                <div class="construction-tools" id="construction-tools" hidden>
                    <div class="construction-views" role="group" aria-label="Sudut pandang layer">
                        <button type="button" data-layer-view="front" aria-pressed="true">Depan</button>
                        <button type="button" data-layer-view="side" aria-pressed="false">Samping</button>
                        <button type="button" data-layer-view="top" aria-pressed="false">Atas</button>
                    </div>
                    <div class="axis-handles" role="group" aria-label="Geser layer per sumbu">
                        <button type="button" data-layer-axis="x" aria-label="Geser sumbu X">X <span></span></button>
                        <button type="button" data-layer-axis="y" aria-label="Geser sumbu Y">Y <span></span></button>
                        <button type="button" data-layer-axis="z" aria-label="Geser sumbu Z">Z <span></span></button>
                    </div>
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
            </section>
        </div>
        <aside class="inspector" aria-label="Pengaturan avatar">
            <div class="inspector-scroll" id="inspector-scroll">
                <section role="tabpanel" id="panel-avatar" aria-labelledby="tab-avatar">
                    <div id="avatar-library" class="inspector-body">
                        <header class="panel-heading">
                            <span class="avatar-context" data-avatar-title>Biru</span>
                            <h1>Avatar</h1>
                        </header>
                        <section class="editor-card" aria-labelledby="templates-title">
                            <h2 id="templates-title">Template bawaan</h2>
                            <div class="presets" id="avatar-templates"></div>
                            <div class="library-actions">
                                <button class="primary" type="button" id="project-edit">Edit avatar</button>
                                <button type="button" id="project-new">+ Avatar baru</button>
                            </div>
                        </section>
                        <section class="editor-card" aria-labelledby="character-sheet-title">
                            <h2 id="character-sheet-title">Sudut karakter</h2>
                            <div class="character-sheet" id="character-sheet"></div>
                        </section>
                        <section class="editor-card" id="koleksi" aria-labelledby="koleksi-title">
                            <h2 id="koleksi-title">Koleksi saya</h2>
                            <p id="koleksi-empty">Belum ada avatar tersimpan.</p>
                            <ul id="koleksi-list"></ul>
                        </section>
                    </div>
                    <?= form_open('studio/simpan', array('id' => 'avatar-form', 'hidden' => 'hidden')) ?>
                        <header class="inspector-body edit-heading">
                            <button type="button" id="project-back" class="back-button">← Avatar</button>
                            <div class="panel-heading">
                                <span class="avatar-context">Editor avatar</span>
                                <h2 data-avatar-title>Biru</h2>
                            </div>
                        </header>
                        <div class="inspector-body edit-fields">
                            <section class="editor-card" aria-labelledby="design-title">
                                <h3 id="design-title">Bentuk utama</h3>
                                <label class="stacked" for="avatar-name">Nama avatar</label>
                                <input id="avatar-name" name="nama" type="text" maxlength="50" required value="Biru">
                                <div class="control-grid">
                                    <label>Bentuk<select data-design="shape"><option value="cube">Kotak</option><option value="sphere" selected>Bulat</option><option value="capsule">Kapsul</option><option value="diamond">Berlian</option></select></label>
                                    <label>Mulut<select data-design="mouth"><option value="smile">Senyum</option><option value="dot">Bulat</option><option value="none" selected>Tanpa mulut</option></select></label>
                                    <label>Warna badan<input type="color" data-design="body" value="#2563eb"></label>
                                    <label>Warna mata<input type="color" data-design="eyes" value="#ffffff"></label>
                                </div>
                            </section>
                            <details class="adjustments editor-card" open>
                                <summary>Detail bentuk dan wajah</summary>
                                <label>Sudut membulat<input type="range" min="0" max="100" data-design="roundness" value="100"></label>
                                <label>Tinggi mata<input type="range" min="0" max="100" data-design="eyeHeight" value="59"></label>
                                <label>Jarak mata<input type="range" min="0" max="100" data-design="eyeGap" value="48"></label>
                                <label>Lebar mata<input type="range" min="45" max="155" data-look="eyeWidth" value="96"></label>
                                <label>Posisi mata<input type="range" min="-45" max="45" data-look="eyeShift" value="-6"></label>
                                <label>Perspektif<input type="range" min="10" max="200" data-look="perspective" value="55"></label>
                                <label>Hidung<select data-look="nose"><option value="none">Tanpa hidung</option><option value="ellipse">Bulat</option><option value="inverted-triangle">Segitiga</option><option value="rounded">Kotak membulat</option></select></label>
                                <label>Tebal garis luar<input type="range" min="0" max="24" data-look="outlineWidth" value="0"></label>
                                <label>Warna garis luar<input type="color" data-look="outlineColor" value="#172644"></label>
                            </details>
                            <section class="body-editor" aria-labelledby="body-editor-title">
                                <div class="body-editor-heading">
                                    <h3 id="body-editor-title">Layer bentuk</h3>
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
                                    <ul class="layer-list" id="layer-list" aria-label="Layer bentuk"></ul>
                                    <div class="part-actions layer-actions" role="group" aria-label="Urutan layer">
                                        <button type="button" id="layer-earlier">Naik</button>
                                        <button type="button" id="layer-later">Turun</button>
                                        <button type="button" id="layer-move" aria-pressed="false">Geser di panggung</button>
                                    </div>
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
                        <footer class="edit-actions">
                            <p id="project-status" role="status">Avatar belum disimpan.</p>
                            <button class="primary" type="submit" id="project-save">Simpan</button>
                        </footer>
                    <?= form_close() ?>
                </section>
                <section class="inspector-body" role="tabpanel" id="panel-pose" aria-labelledby="tab-pose" hidden>
                    <header class="panel-heading"><span class="avatar-context" data-avatar-title>Biru</span><h2>Pose</h2></header>
                    <h3>Arah pandang</h3>
                    <p>Geser avatar di panggung untuk mengatur arah kepala.</p>
                    <label>Horizontal<input type="range" min="-100" max="100" value="0" data-pose="0"></label>
                    <label>Vertikal<input type="range" min="-100" max="100" value="0" data-pose="1"></label>
                    <label class="toggle"><input type="checkbox" id="follow-pointer"> Ikuti kursor</label>
                    <div class="pose-angles" id="pose-angles" role="group" aria-label="Sudut pandang avatar">
                        <button type="button" data-pose-view="front" aria-pressed="false">Depan</button>
                        <button type="button" data-pose-view="quarter" aria-pressed="false">¾ depan</button>
                        <button type="button" data-pose-view="side" aria-pressed="false">Samping</button>
                        <button type="button" data-pose-view="back" aria-pressed="false">Belakang</button>
                        <button type="button" data-pose-view="top" aria-pressed="false">Atas</button>
                        <button type="button" data-pose-view="low" aria-pressed="false">Bawah</button>
                    </div>
                    <button type="button" id="pose-reset">Reset arah</button>
                </section>
                <section class="inspector-body" role="tabpanel" id="panel-states" aria-labelledby="tab-states" hidden>
                    <header class="panel-heading"><span class="avatar-context" data-avatar-title>Biru</span><h2>State</h2></header>
                    <div class="motion-buttons" role="group" aria-label="Mode animasi">
                        <button type="button" data-state="idle" aria-pressed="true">Santai</button>
                        <button type="button" data-state="thinking" aria-pressed="false">Berpikir</button>
                        <button type="button" data-state="happy" aria-pressed="false">Senang</button>
                        <button type="button" data-state="working" aria-pressed="false">Bekerja</button>
                    </div>
                    <label class="stacked">State animasi<select id="state-select"></select></label>
                    <p id="state-detail"></p>
                    <ul id="state-clips" class="state-clips"></ul>
                </section>
                <section class="inspector-body" role="tabpanel" id="panel-clips" aria-labelledby="tab-clips" hidden>
                    <header class="panel-heading"><span class="avatar-context" data-avatar-title>Biru</span><h2>Klip</h2></header>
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
                <section class="inspector-body" role="tabpanel" id="panel-faces" aria-labelledby="tab-faces" hidden>
                    <header class="panel-heading"><span class="avatar-context" data-avatar-title>Biru</span><h2>Ekspresi</h2></header>
                    <label class="toggle"><input type="checkbox" id="expression-idle" checked> Gerak idle ekspresi</label>
                    <div class="face-gallery" id="face-gallery" aria-label="Ekspresi Moneta"></div>
                    <details id="face-extras" class="face-extras">
                        <summary>Ekspresi tambahan Moneta</summary>
                        <div class="face-gallery" id="face-gallery-extras"></div>
                    </details>
                </section>
                <section class="inspector-body export-area" role="tabpanel" id="panel-export" aria-labelledby="tab-export" hidden>
                    <header class="panel-heading"><span class="avatar-context" data-avatar-title>Biru</span><h2>Ekspor</h2></header>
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
            </div>
            <div class="workspace-dock">
                <div class="playback-status">
                    <div class="playback-caption">
                        <span class="player-mode"><span class="live-dot" aria-hidden="true"></span><span id="player-mode">Santai</span></span>
                        <span id="player-clip"></span>
                        <span id="player-time"></span>
                    </div>
                    <progress id="player-progress" aria-label="Progres animasi" value="0" max="1"></progress>
                </div>
                <div class="transport" aria-label="Pemutar animasi">
                    <button type="button" class="action-pause" id="motion-pause" aria-pressed="false">Jeda</button>
                    <button type="button" id="motion-stop" aria-label="Stop animasi" title="Stop animasi">
                        <svg viewBox="0 0 16 16" width="13" height="13" aria-hidden="true"><rect x="3" y="3" width="10" height="10" rx="2" fill="currentColor"/></svg>
                    </button>
                    <button type="button" id="face-open" title="Ekspresi"><span id="face-current">Otomatis</span></button>
                    <div class="gesture-row" role="group" aria-label="Gestur">
                        <button type="button" data-gesture="nod">Angguk</button>
                        <button type="button" data-gesture="bounce">Lompat</button>
                        <button type="button" data-gesture="spin">Putar</button>
                    </div>
                </div>
                <div class="editor-tabs" role="tablist" aria-label="Panel editor">
                    <?php foreach (array(
                        'avatar' => array('Avatar', 'M4 4h16v16H4z M8 10v4 M16 10v4'),
                        'pose' => array('Pose', 'M5 4v15h15 M5 4 2 7 M5 4l3 3 M20 19l-3-3m3 3-3 3'),
                        'states' => array('State', 'M2 12h5l3-7 4 14 3-7h5'),
                        'clips' => array('Klip', 'M4 4h16v16H4z M8 4v16 M16 4v16 M4 10h4 M16 10h4 M4 15h4 M16 15h4'),
                        'faces' => array('Ekspresi', 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z M8 15q4 4 8 0 M8 9h.01 M16 9h.01'),
                        'export' => array('Ekspor', 'M12 3v12m-4-4 4 4 4-4 M4 16v4h16v-4')
                    ) as $key => $tab): ?>
                        <button type="button" role="tab" id="tab-<?= $key ?>" aria-controls="panel-<?= $key ?>"
                            aria-selected="<?= $key === 'avatar' ? 'true' : 'false' ?>"
                            tabindex="<?= $key === 'avatar' ? '0' : '-1' ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?= $tab[1] ?>"/></svg>
                            <?= $tab[0] ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </aside>
    </main>
    <noscript><p class="noscript">Aktifkan JavaScript untuk mengedit dan mengekspor avatar.</p></noscript>
    <script type="application/json" id="studio-projects"><?= json_encode($proyek, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?></script>
</body>
</html>
