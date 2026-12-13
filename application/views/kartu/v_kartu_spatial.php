<?php
$editor = !empty($spatial_editor);
$profile = array(
    'name' => $item->nama_kartu ?? '',
    'issuer' => $item->penerbit ?? '',
    'digits' => $item->digit_akhir ?? '',
    'finish' => material_spasial_kartu($item),
    'accent' => $item->accent ?? '#b4a7f5',
    'photo' => empty($item->foto_revisi) ? '' : site_url('kartu/foto/'.$item->id_kartu.'/'.$item->foto_revisi)
);
?>
<div class="spatial-preview spatial-flat-mode" data-spatial data-profile="<?= html_escape(json_encode($profile)) ?>" data-stickers="<?= html_escape(json_encode($galeri ?? array())) ?>">
    <div class="<?= $editor ? 'spatial-layout' : '' ?>">
        <div>
            <div class="spatial-stage <?= $editor ? 'has-editing' : '' ?>" data-stage <?= !$editor ? 'style="view-transition-name:wallet-card-'.(int) $item->id_kartu.'"' : '' ?>>
                <div class="spatial-viewport" data-viewport></div>
                <div class="spatial-flat" data-flat data-finish="<?= html_escape($profile['finish']) ?>" aria-hidden="true">
                    <img class="spatial-photo" data-art-photo <?= $profile['photo'] ? 'src="'.html_escape($profile['photo']).'"' : 'hidden' ?> alt="">
                    <div class="spatial-glint"></div>
                    <div class="spatial-front"><span class="coin-name"><img src="<?= base_url('asset/img/moneta-orbit.svg') ?>" alt="">moneta</span><b data-card-bank><?= html_escape($profile['issuer'] ?: 'Moneta') ?></b><strong data-card-title><?= html_escape($profile['name'] ?: 'Kartu baru') ?></strong><small data-last-digits><?= $profile['digits'] ? '•• '.html_escape($profile['digits']) : '' ?></small></div>
                    <div class="spatial-back"><span class="coin-name"><img src="<?= base_url('asset/img/moneta-orbit.svg') ?>" alt="">moneta</span></div><div class="spatial-flat-layer" data-layer></div>
                </div>
            </div>
            <div class="spatial-bar">
                <small data-mode>Tampilan 2D</small>
                <div class="spatial-actions"><button type="button" data-flat-toggle aria-pressed="true" disabled>Lihat 3D</button><button type="button" data-flip aria-pressed="false" disabled>Lihat belakang</button></div>
            </div>
            <p class="spatial-status" data-status role="status"></p>
        </div>
        <?php if ($editor): ?>
            <div class="spatial-editor" data-edit-controls hidden></div>
            <noscript>Aktifkan JavaScript untuk mengedit stiker atau memutar kartu.</noscript>
        <?php endif; ?>
    </div>
</div>
