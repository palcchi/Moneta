    </main>
    <?php if (!empty($scanner)): ?>
        <script defer src="<?= base_url('asset/js/jsqr.min.js') ?>?v=1"></script>
        <script defer src="<?= base_url('asset/js/scanner.js') ?>?v=1"></script>
    <?php endif; ?>
    <?php if (!empty($qr)): ?>
        <script defer src="<?= base_url('asset/js/qrcode.js') ?>?v=1"></script>
    <?php endif; ?>
    <script defer src="<?= base_url('asset/js/moneta.js') ?>?v=8"></script>
    <script defer src="<?= base_url('asset/js/finance-core.js') ?>?v=1"></script>
</body>
</html>
