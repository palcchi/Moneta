<?php
$palet = palet_kartu();
$accent = $item->accent ?? '';
$index = (int) ($item->id_kartu ?? 0);
$warna = in_array($accent, $palet, TRUE) ? $accent : $palet[$index % count($palet)];
$foto = empty($item->foto_revisi) ? '' : site_url('kartu/foto/'.$index.'/'.$item->foto_revisi);
?>
<div class="card-face card-metal card-photo <?= $foto ? 'has-photo' : '' ?>" style="--accent:<?= $warna ?>;<?= $index && empty($editor_foto) ? 'view-transition-name:wallet-card-'.$index : '' ?>">
    <?php if ($foto || !empty($editor_foto)): ?>
        <img class="card-photo-image" data-card-photo <?= $foto ? 'src="'.html_escape($foto).'"' : 'hidden' ?> alt="" draggable="false" decoding="async">
    <?php endif; ?>
    <div class="metal-sheen" aria-hidden="true"></div>
    <?php if (($item->jenis ?? 'bank') === 'bank'): ?>
        <span class="card-chip" aria-hidden="true"></span>
    <?php endif; ?>
    <div class="card-top">
        <span class="card-issuer" data-card-issuer><?= html_escape($item->penerbit ?? 'Penerbit') ?></span>
        <img class="card-mark" src="<?= base_url('asset/img/moneta-m.svg') ?>?v=2" width="35" height="35" alt="">
    </div>
    <div class="card-wordmark" aria-hidden="true">Moneta</div>
    <div class="card-bottom">
        <div>
            <span class="card-kind"><?= html_escape(jenis_kartu()[$item->jenis ?? 'bank'] ?? '') ?></span>
            <strong class="card-name" data-card-name><?= html_escape($item->nama_kartu ?? 'Kartu baru') ?></strong>
        </div>
        <span class="card-number" data-card-digits><?php if (!empty($item->digit_akhir)): ?><span class="sr-only">Berakhir dengan </span><span aria-hidden="true">•• </span><?= html_escape($item->digit_akhir) ?><?php endif; ?></span>
    </div>
</div>
