<header class="page-heading finance-heading">
    <div><h1>Akun</h1><p>Kelola akses ke dompet Moneta.</p></div>
</header>
<section class="form-panel surface account-panel finance-account">
    <div class="account-icon" aria-hidden="true"><span class="nav-icon icon-account"></span></div>
    <h2><?= $this->session->userdata('google_wallet_owner') ? 'Akun Google' : 'Dompet tamu' ?></h2>
    <?php if ($this->session->userdata('google_wallet_owner')): ?>
        <p>Kamu masuk dengan Google. Kartu dan tiket tersambung ke akun Google ini.</p>
        <?php if ($kartu_tamu || $tiket_tamu): ?>
            <h3>Pindahkan isi dompet tamu</h3>
            <p><?= (int) $kartu_tamu ?> kartu dan <?= (int) $tiket_tamu ?> tiket bisa dipindahkan ke akun ini. Foto dan catatan ikut bersama kartu. Tiket dengan QR yang sama tetap ada di dompet tamu.</p>
            <?= form_open('auth/pindahkan_dompet') ?>
                <button class="btn btn-primary" type="submit">Pindahkan ke akun</button>
            <?= form_close() ?>
        <?php endif; ?>
        <?= form_open('auth/keluar') ?>
            <button class="btn btn-secondary" type="submit">Keluar</button>
        <?= form_close() ?>
    <?php elseif ($google_ready): ?>
        <p>Masuk dengan Google untuk membuka dompet akun yang sama di perangkat lain.</p>
        <a class="btn btn-primary" href="<?= site_url('auth/google') ?>">Masuk dengan Google</a>
        <p class="muted">Kartu dan tiket yang disimpan sebagai tamu tetap ada di dompet tamu perangkat ini.</p>
    <?php else: ?>
        <p class="muted">Login Google belum tersedia di alamat ini. Kamu bisa memakai dompet tamu di perangkat ini.</p>
    <?php endif; ?>
</section>
