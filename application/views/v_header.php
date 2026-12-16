<?php $this->output->set_header('Cache-Control: private, no-store'); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#f5f6f2">
    <title><?= html_escape($title) ?> · Moneta</title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('asset/img/moneta-orbit.svg') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('asset/img/moneta-touch.png') ?>">
    <link rel="stylesheet" href="<?= base_url('asset/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('asset/css/moneta.css') ?>">
    <link rel="stylesheet" href="<?= base_url('asset/css/wallet.css') ?>?v=6">
    <link rel="stylesheet" href="<?= base_url('asset/css/workspace.css') ?>?v=9">
    <link rel="stylesheet" href="<?= base_url('asset/css/finance-core.css') ?>?v=1">
</head>
<body>
    <a class="sr-only sr-only-focusable" href="#konten">Langsung ke konten</a>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" aria-label="Moneta" href="<?= site_url('dashboard') ?>">
                <img src="<?= base_url('asset/img/moneta-orbit.svg') ?>" width="38" height="38" alt=""><span aria-hidden="true">moneta</span>
            </a>
            <nav class="main-nav finance-nav" aria-label="Navigasi utama">
                <span class="dock-indicator" aria-hidden="true"></span>
                <?php
                $controller = strtolower($this->router->class);
                $aktif = array('kartu' => 'dompet', 'tiket' => 'auth')[$controller] ?? $controller;
                if ($controller === 'transaksi' && $this->router->method === 'tambah' && $this->input->get('dompet')) {
                    $aktif = 'dompet';
                }
                $menu_utama = array(
                    'dashboard' => array('Ringkasan', 'wallet'),
                    'transaksi' => array('Aktivitas', 'notes'),
                    'dompet' => array('Dompet', 'card'),
                    'dashboard#anggaran' => array('Anggaran', 'budget'),
                    'auth' => array('Akun', 'account')
                );
                ?>
                <?php foreach ($menu_utama as $route => $menu): ?>
                    <a href="<?= $route === 'dashboard#anggaran' ? site_url('dashboard').'#anggaran' : site_url($route) ?>"
                        <?= $aktif === $route ? 'aria-current="page"' : '' ?>>
                        <span class="nav-icon icon-<?= $menu[1] ?>" aria-hidden="true"></span><?= $menu[0] ?>
                    </a>
                <?php endforeach; ?>
            </nav>
            <a class="workspace-account" href="<?= site_url('auth') ?>">
                <span class="nav-icon icon-account" aria-hidden="true"></span>
                <span><?= $this->session->userdata('google_wallet_owner') ? 'Akun terhubung' : 'Dompet tamu' ?></span>
            </a>
        </div>
    </header>
    <main tabindex="-1" id="konten" class="container main-content">
        <?php foreach (array('sukses' => 'success', 'gagal' => 'danger') as $jenis_pesan => $kelas_pesan): ?>
            <?php $pesan = $this->session->flashdata($jenis_pesan); ?>
            <?php if ($pesan): ?>
                <div class="notice notice-<?= $kelas_pesan ?>" role="<?= $jenis_pesan === 'gagal' ? 'alert' : 'status' ?>"><?= html_escape($pesan) ?></div>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php if (!empty($gagal)): ?>
            <div class="notice notice-danger" role="alert"><?= html_escape($gagal) ?></div>
        <?php endif; ?>
