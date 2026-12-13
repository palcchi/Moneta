<?php
$finish = ($item->finish ?? '') === 'silver' ? 'silver' : 'black';
$accent = $item->accent ?? '#8c79ff';
$accent = preg_match('/^#[0-9a-fA-F]{6}$/D', $accent) ? $accent : '#8c79ff';
$stickers = stiker_kartu($item->stickers ?? '');
$studio = !empty($editor_stiker);
$material = material_kartu($item->material_options ?? NULL);
?>
<div class="card-face card-metal finish-<?= $finish ?>" style="--accent:<?= $accent ?>;--accent-secondary:<?= $material['color'] ?>;--light-angle:<?= $material['direction'] ?>deg;--reflect:<?= $material['reflection'] / 100 ?>;--metal-speed:<?= (24 - $material['motion'] * .18) ?>s;--metal-play:<?= $material['motion'] ? 'running' : 'paused' ?>;<?= isset($item->id_kartu) ? 'view-transition-name:wallet-card-'.(int) $item->id_kartu : '' ?>">
    <div class="metal-sheen" aria-hidden="true"></div>
    <div class="card-top">
        <span class="card-issuer" data-card-issuer><?= html_escape($item->penerbit ?? 'Penerbit') ?></span>
        <img src="<?= base_url('asset/img/moneta-mark.png') ?>" width="35" height="35" alt="">
    </div>
    <div class="card-bottom">
        <div>
            <span class="card-kind"><?= html_escape(jenis_kartu()[$item->jenis ?? 'bank'] ?? '') ?></span>
            <strong class="card-name" data-card-name><?= html_escape($item->nama_kartu ?? 'Kartu baru') ?></strong>
        </div>
        <span class="card-number" data-card-digits><?= empty($item->digit_akhir) ? '' : '•• '.html_escape($item->digit_akhir) ?></span>
    </div>
    <div class="card-stickers" <?= $studio ? 'data-sticker-surface' : 'aria-hidden="true"' ?>>
        <?php foreach ($stickers as $stiker): ?>
            <?php
                $id = $stiker['id'];
                $label = stiker_moneta()[$id];
                $style = '--x:'.$stiker['x'].'%;--y:'.$stiker['y'].'%;--sticker-scale:'.$stiker['scale'].'%;--sticker-angle:'.$stiker['angle'].'deg';
                $src = base_url('asset/img/stickers/'.$id.'.svg');
            ?>
            <?php if ($studio): ?>
                <button type="button" class="holo-sticker" data-sticker="<?= $id ?>" aria-label="<?= html_escape($label) ?>" style="<?= $style ?>">
                    <img draggable="false" src="<?= $src ?>" alt="">
                </button>
            <?php else: ?>
                <span class="holo-sticker" style="<?= $style ?>"><img draggable="false" src="<?= $src ?>" alt=""></span>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
