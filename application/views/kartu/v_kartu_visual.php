<?php
$palet = palet_kartu();
$accent = $item->accent ?? '';
$index = (int) ($item->id_kartu ?? 0);
$warna = preg_match('/^#[0-9a-fA-F]{6}$/D', (string)$accent) ? $accent : $palet[$index % count($palet)];
$foto = empty($item->foto_revisi) ? '' : site_url('kartu/foto/'.$index.'/'.$item->foto_revisi);
$profil = profil_kartu($item);
?>
<div class="card-face card-metal card-photo moneta-gradient <?= $foto ? 'has-photo' : '' ?> orbital-card" style="--card-accent:<?= html_escape($warna) ?>;<?= $index && empty($editor_foto) && empty($tanpa_transisi) ? 'view-transition-name:wallet-card-'.$index : '' ?>" data-orbital-card>
    <?php if ($foto || !empty($editor_foto)): ?>
        <img class="card-photo-image" data-card-photo <?= $foto ? 'src="'.html_escape($foto).'"' : 'hidden' ?> alt="" draggable="false" decoding="async">
    <?php endif; ?>
    <div class="card-top">
        <span class="card-issuer" data-card-issuer><?= html_escape($item->penerbit ?? 'Penerbit') ?></span>
        <img class="orbit-coin" src="<?= base_url('asset/img/moneta-orbit.svg') ?>" alt="">
    </div>
    <div class="card-bottom">
        <div>
            <span class="card-kind"><?= html_escape(($profil['tipe_bank'] ?? '') ?: (jenis_kartu()[$item->jenis ?? 'bank'] ?? '')) ?></span>
            <strong class="card-name" data-card-name><?= html_escape($item->nama_kartu ?? 'Kartu baru') ?></strong>
        </div>
        <div class="card-identifiers">
            <span class="card-number" data-card-digits><?= empty($item->digit_akhir) ? '' : '•• '.html_escape($item->digit_akhir) ?></span>
            <?php if (!empty($profil['jaringan'])): ?><span class="card-network"><?= html_escape($profil['jaringan']) ?></span><?php endif; ?>
        </div>
    </div>
</div>
