<?php
$palet = palet_kartu();
$accent = $item->accent ?? '';
$index = (int) ($item->id_kartu ?? 0);
$warna = preg_match('/^#[0-9a-fA-F]{6}$/D', (string)$accent) ? $accent : $palet[$index % count($palet)];
$foto = empty($item->foto_revisi) ? '' : site_url('kartu/foto/'.$index.'/'.$item->foto_revisi);
$finish = ($item->finish ?? 'silver') === 'black' ? 'black' : 'silver';
$pilihan = array('orbit','comet','nova','bloom','bolt','heart','moon','wave','diamond','star');
$sticker_data = json_decode($item->stickers ?? '[]', TRUE);
$sticker_data = is_array($sticker_data) ? array_slice($sticker_data, 0, 10) : array();
?>
<div class="card-face card-metal card-photo finish-<?= $finish ?> <?= $foto ? 'has-photo' : '' ?> orbital-card" style="--accent:<?= html_escape($warna) ?>;<?= $index && empty($editor_foto) && empty($tanpa_transisi) ? 'view-transition-name:wallet-card-'.$index : '' ?>" data-orbital-card>
    <?php if ($foto || !empty($editor_foto)): ?>
        <img class="card-photo-image" data-card-photo <?= $foto ? 'src="'.html_escape($foto).'"' : 'hidden' ?> alt="" draggable="false" decoding="async">
    <?php endif; ?>
    <div class="orbital-light" aria-hidden="true"></div>
    <div class="metal-sheen" aria-hidden="true"></div>
    <div class="card-top">
        <span class="card-issuer" data-card-issuer><?= html_escape($item->penerbit ?? 'Penerbit') ?></span>
        <img class="card-mark" src="<?= base_url('asset/img/moneta-orbit.svg') ?>" width="35" height="35" alt="">
    </div>
    <div class="card-wordmark" aria-hidden="true">moneta</div>
    <div class="card-sticker-layer" data-sticker-layer aria-label="Stiker holografik">
        <?php foreach ($sticker_data as $sticker): ?>
            <?php if (!is_array($sticker) || !in_array($sticker['id'] ?? '', $pilihan, TRUE)) continue; ?>
            <?php $x = max(4, min(96, (float) ($sticker['x'] ?? 50))); $y = max(5, min(95, (float) ($sticker['y'] ?? 50))); ?>
            <span class="foil-sticker foil-<?= html_escape($sticker['id']) ?>" style="left:<?= $x ?>%;top:<?= $y ?>%;" aria-hidden="true"><span class="foil-sticker-shape"></span></span>
        <?php endforeach; ?>
    </div>
    <div class="card-bottom">
        <div>
            <span class="card-kind"><?= html_escape(jenis_kartu()[$item->jenis ?? 'bank'] ?? '') ?></span>
            <strong class="card-name" data-card-name><?= html_escape($item->nama_kartu ?? 'Kartu baru') ?></strong>
        </div>
        <span class="card-number" data-card-digits><?= empty($item->digit_akhir) ? '' : '•• '.html_escape($item->digit_akhir) ?></span>
    </div>
</div>