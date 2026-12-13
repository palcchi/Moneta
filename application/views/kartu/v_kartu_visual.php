<?php
$finish = ($item->finish ?? '') === 'silver' ? 'silver' : 'black';
$accent = $item->accent ?? '#8c79ff';
$accent = preg_match('/^#[0-9a-fA-F]{6}$/D', $accent) ? $accent : '#8c79ff';
$stickers = stiker_kartu($item->stickers ?? '');
$studio = !empty($editor_stiker);
?>
<div class="card-face card-metal finish-<?= $finish ?>" style="--accent:<?= $accent ?>;<?= isset($item->id_kartu) ? 'view-transition-name:wallet-card-'.(int) $item->id_kartu : '' ?>">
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
            <?php $symbol = stiker_moneta()[$stiker['id']]; ?>
            <?php if ($studio): ?>
                <button type="button" class="holo-sticker" data-sticker="<?= $stiker['id'] ?>" aria-label="<?= html_escape($symbol[1]) ?>" style="--x:<?= $stiker['x'] ?>%;--y:<?= $stiker['y'] ?>%"><?= $symbol[0] ?></button>
            <?php else: ?>
                <span class="holo-sticker" style="--x:<?= $stiker['x'] ?>%;--y:<?= $stiker['y'] ?>%"><?= $symbol[0] ?></span>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
