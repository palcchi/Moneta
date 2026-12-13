<?php $this->output->set_header('Cache-Control: private, no-store'); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#efefed">
    <title><?= html_escape($title) ?> · Moneta</title>
    <link rel="icon" type="image/png" href="<?= base_url('asset/img/moneta-mark.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('asset/img/moneta-mark.png') ?>">
    <link rel="stylesheet" href="<?= base_url('asset/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('asset/css/moneta.css') ?>">
    <link rel="stylesheet" href="<?= base_url('asset/css/wallet.css') ?>?v=2">
</head>
<body>
    <a class="sr-only sr-only-focusable" href="#konten">Langsung ke konten</a>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="<?= site_url() ?>">
                <img src="<?= base_url('asset/img/moneta-mark.png') ?>" width="38" height="38" alt="">Moneta
            </a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <span class="dock-indicator" aria-hidden="true"></span>
                <?php foreach (array('dashboard' => array('Dompet', 'wallet'), 'kartu' => array('Kartu', 'card'), 'tiket' => array('Tiket', 'ticket'), 'transaksi' => array('Catatan', 'notes')) as $route => $menu): ?>
                    <a href="<?= site_url($route) ?>" <?= strtolower($this->router->class) === $route ? 'aria-current="page"' : '' ?>>
                        <span class="nav-icon icon-<?= $menu[1] ?>" aria-hidden="true"></span><?= $menu[0] ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>
    <main id="konten" class="container main-content">
        <?php if ($this->session->userdata('google_wallet_owner')): ?>
            <?= form_open('auth/keluar') ?>
                <button class="btn btn-secondary" type="submit">Keluar akun Google</button>
            <?= form_close() ?>
        <?php elseif (is_https() && parse_url(MONETA_SETTINGS['GOOGLE_REDIRECT_URI'] ?? '', PHP_URL_HOST) === $this->input->server('HTTP_HOST') && !empty(MONETA_SETTINGS['GOOGLE_CLIENT_ID'])): ?>
            <a class="btn btn-secondary" href="<?= site_url('auth/google') ?>">Masuk dengan Google</a>
        <?php endif; ?>
        <?php foreach (array('sukses' => 'success', 'gagal' => 'danger') as $jenis_pesan => $kelas_pesan): ?>
            <?php $pesan = $this->session->flashdata($jenis_pesan); ?>
            <?php if ($pesan): ?>
                <div class="notice notice-<?= $kelas_pesan ?>" role="<?= $jenis_pesan === 'gagal' ? 'alert' : 'status' ?>"><?= html_escape($pesan) ?></div>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php if (!empty($gagal)): ?>
            <div class="notice notice-danger" role="alert"><?= html_escape($gagal) ?></div>
        <?php endif; ?>
