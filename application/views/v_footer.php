    </main>
    <?php if (!empty($scanner)): ?>
        <script defer src="<?= base_url('asset/js/jsqr.min.js') ?>"></script>
        <script defer src="<?= base_url('asset/js/scanner.js') ?>"></script>
    <?php endif; ?>
    <?php if (!empty($qr)): ?>
        <script defer src="<?= base_url('asset/js/qrcode.js') ?>"></script>
    <?php endif; ?>
    <script defer src="<?= base_url('asset/js/moneta.js') ?>?v=3"></script>
</body>
</html>
