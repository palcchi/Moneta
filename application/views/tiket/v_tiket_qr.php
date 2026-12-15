<section class="qr-screen">
    <a class="btn btn-secondary" href="<?= site_url('tiket/detail/'.$tiket->id_tiket) ?>">← Detail tiket</a>
    <h1><?= html_escape($tiket->nama_tiket) ?></h1>
    <div class="ticket-qr" data-ticket-code="<?= html_escape(base64_encode($tiket->kode)) ?>"></div>
    <details><summary>Lihat isi kode</summary><p><?= html_escape($tiket->kode) ?></p></details>
</section>
