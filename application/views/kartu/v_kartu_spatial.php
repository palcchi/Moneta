<?php
$editor = !empty($spatial_editor);
$profile = array(
    'name' => $item->nama_kartu ?? '',
    'issuer' => $item->penerbit ?? '',
    'digits' => $item->digit_akhir ?? '',
    'accent' => $warna_kartu ?? $item->accent ?? '#8c79b7',
    'photo' => empty($item->foto_revisi) ? '' : site_url('kartu/foto/'.$item->id_kartu.'/'.$item->foto_revisi)
);
?>
<div class="spatial-preview" data-spatial data-profile="<?= html_escape(json_encode($profile)) ?>" data-stickers="<?= html_escape(json_encode($galeri ?? array())) ?>">
    <div class="<?= $editor ? 'spatial-layout' : '' ?>">
        <div>
            <div class="spatial-stage <?= $editor ? 'has-editing' : '' ?>" data-stage <?= !$editor ? 'style="view-transition-name:wallet-card-'.(int) $item->id_kartu.'"' : '' ?>>
                <div class="spatial-flat moneta-gradient" data-flat style="--card-accent:<?= html_escape($profile['accent']) ?>">
                    <img class="spatial-photo" data-art-photo <?= $profile['photo'] ? 'src="'.html_escape($profile['photo']).'"' : 'hidden' ?> alt="">
                    <div class="spatial-front">
                        <b data-card-bank><?= html_escape($profile['issuer']) ?></b>
                        <img class="orbit-coin" src="<?= base_url('asset/img/moneta-orbit.svg') ?>" alt="">
                        <span class="card-center-brand" aria-hidden="true">Moneta</span>
                        <strong data-card-title><?= html_escape($profile['name'] ?: 'Kartu baru') ?></strong>
                        <small data-last-digits><?= $profile['digits'] ? '•• '.html_escape($profile['digits']) : '' ?></small>
                    </div>
                    <div class="spatial-flat-layer" data-layer></div>
                </div>
            </div>
            <p class="spatial-status" data-status role="status"></p>
        </div>
        <?php if ($editor): ?>
            <div class="spatial-editor" data-edit-controls hidden></div>
            <noscript>Aktifkan JavaScript untuk mengedit stiker.</noscript>
        <?php endif; ?>
    </div>
</div>
