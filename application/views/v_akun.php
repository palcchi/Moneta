<?php $masuk_google = (bool) $this->session->userdata('google_wallet_owner'); ?>
<header class="page-heading finance-heading">
    <div><h1>Akun</h1><p>Kelola akses ke dompet Moneta.</p></div>
</header>
<section class="form-panel surface account-panel finance-account">
    <div class="account-identity">
        <div class="account-icon" aria-hidden="true"><span class="nav-icon icon-account"></span></div>
        <div>
            <p class="account-state"><?= $masuk_google ? 'Google terhubung' : 'Mode tamu' ?></p>
            <h2><?= $masuk_google ? html_escape(($profil_google['name'] ?? '') ?: 'Akun Google') : 'Dompet tamu' ?></h2>
            <?php if ($masuk_google && !empty($profil_google['email'])): ?>
                <p><?= html_escape($profil_google['email']) ?></p>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($masuk_google): ?>
        <p>Kartu dan tiket akun ini bisa dibuka dengan Google di perangkat lain.</p>
        <?php if ($kartu_tamu || $tiket_tamu || $dompet_tamu || $avatar_tamu): ?>
            <div class="account-transfer">
            <h3>Data tamu di perangkat ini</h3>
            <p><?= (int) $dompet_tamu ?> dompet, <?= (int) $kartu_tamu ?> kartu, <?= (int) $tiket_tamu ?> tiket, dan <?= (int) $avatar_tamu ?> avatar bisa dipindahkan ke akun ini. Foto dan catatan ikut bersama kartu. Tiket dengan QR yang sama tetap ada di dompet tamu.</p>
            <?= form_open('auth/pindahkan_dompet') ?>
                <button class="btn btn-primary" type="submit">Pindahkan ke akun</button>
            <?= form_close() ?>
            </div>
        <?php endif; ?>
        <?= form_open('auth/keluar') ?>
            <button class="btn btn-secondary" type="submit">Keluar</button>
        <?= form_close() ?>
    <?php elseif ($google_ready): ?>
        <p>Masuk dengan Google untuk membuka dompet akun yang sama di perangkat lain.</p>
        <a class="btn btn-primary" href="<?= site_url('auth/google') ?>">Masuk dengan Google</a>
        <p class="muted">Setelah masuk, kamu bisa memilih untuk memindahkan kartu dan tiket tamu ke akunmu.</p>
    <?php else: ?>
        <p class="muted">Login Google belum tersedia di alamat ini. Kamu bisa memakai dompet tamu di perangkat ini.</p>
    <?php endif; ?>
</section>

<section class="finance-panel finance-account-links" aria-label="Isi Moneta">
    <h2>Kartu dan tiket</h2>
    <div class="finance-actions">
        <a class="btn btn-secondary" href="<?= site_url('kartu') ?>">Kartu tersimpan</a>
        <a class="btn btn-secondary" href="<?= site_url('tiket') ?>">Tiket dan QR</a>
    </div>
</section>
