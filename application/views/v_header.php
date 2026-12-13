<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($title) ?> · Moneta</title>
    <link rel="stylesheet" href="<?= base_url('asset/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('asset/css/moneta.css') ?>">
</head>
<body>
    <a class="sr-only sr-only-focusable" href="#konten">Langsung ke konten</a>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="<?= site_url() ?>"><span class="brand-mark" aria-hidden="true">m</span> Moneta</a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <?php foreach (array('dashboard' => 'Dompet', 'kartu' => 'Kartu', 'transaksi' => 'Riwayat', 'tiket' => 'Tiket') as $route => $label): ?>
                    <a href="<?= site_url($route) ?>" <?= strtolower($this->router->class) === $route ? 'aria-current="page"' : '' ?>>
                        <?= $label ?>
                    </a>
                <?php endforeach; ?>
            </nav>
            <span class="demo-label"><span aria-hidden="true"></span> Mode demo</span>
        </div>
    </header>
    <main id="konten" class="container main-content">
        <?php foreach (array('sukses' => 'success', 'gagal' => 'danger') as $jenis_pesan => $kelas_pesan): ?>
            <?php $pesan = $this->session->flashdata($jenis_pesan); ?>
            <?php if ($pesan): ?>
                <div class="alert alert-<?= $kelas_pesan ?>" role="<?= $jenis_pesan === 'gagal' ? 'alert' : 'status' ?>"><?= html_escape($pesan) ?></div>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php if (!empty($gagal)): ?>
            <div class="alert alert-danger" role="alert"><?= html_escape($gagal) ?></div>
        <?php endif; ?>
