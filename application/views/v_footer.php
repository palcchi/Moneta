    </main>
    <?php if (!empty($scanner)): ?>
        <script defer src="<?= base_url('asset/js/jsqr.min.js') ?>"></script>
        <script defer src="<?= base_url('asset/js/scanner.js') ?>"></script>
    <?php endif; ?>
    <?php if (!empty($qr)): ?>
        <script defer src="<?= base_url('asset/js/qrcode.js') ?>"></script>
    <?php endif; ?>
    <script defer src="<?= base_url('asset/js/moneta.js') ?>?v=4"></script>
    <?php if ($this->router->class === 'kartu' && in_array($this->router->method, array('edit','tambah','insert','update'), TRUE)): ?>
        <script defer src="<?= base_url('asset/js/card-editor.js') ?>?v=2"></script>
    <?php endif; ?>
    <script defer src="<?= base_url('asset/js/card-depth.js') ?>?v=1"></script>
</body>
</html>
