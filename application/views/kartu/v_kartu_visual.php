<div class="card-face theme-<?= html_escape($warna) ?>">
    <div class="card-decoration" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="card-top">
        <span class="card-issuer"><?= html_escape($penerbit) ?></span>
        <img src="<?= base_url('asset/img/moneta-mark.png') ?>" width="35" height="35" alt="">
    </div>
    <div class="card-bottom">
        <div>
            <span class="card-kind"><?= html_escape($label_jenis) ?></span>
            <strong class="card-name"><?= html_escape($nama) ?></strong>
        </div>
        <?php if ($digit !== ''): ?>
            <span class="card-number"><span class="sr-only">Berakhir dengan </span><span aria-hidden="true">••</span> <?= html_escape($digit) ?></span>
        <?php endif; ?>
    </div>
</div>
