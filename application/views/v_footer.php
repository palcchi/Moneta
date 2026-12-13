    </main>
    <?php if (!empty($scanner)): ?>
        <script defer src="<?= base_url('asset/js/jsqr.min.js') ?>"></script>
        <script defer src="<?= base_url('asset/js/scanner.js') ?>"></script>
    <?php endif; ?>
    <?php if (!empty($qr)): ?>
        <script defer src="<?= base_url('asset/js/qrcode.js') ?>"></script>
    <?php endif; ?>
    <script defer src="<?= base_url('asset/js/moneta.js') ?>?v=5"></script>
    <?php if (!empty($studio_spasial)): ?>
        <script type="module" src="<?= base_url('docs/studio/studio.js') ?>?v=4"></script>
    <?php endif; ?>
</body>
</html>
