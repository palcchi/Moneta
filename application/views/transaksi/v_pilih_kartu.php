<div class="form-group">
    <label for="id_kartu">Pilih kartu</label>
    <select class="form-control" id="id_kartu" name="id_kartu" required>
        <option value="">Pilih kartu aktif</option>
        <?php foreach ($kartu as $item): ?>
            <option value="<?= $item->id_kartu ?>" <?= (int) $id_kartu === (int) $item->id_kartu ? 'selected' : '' ?>>
                <?= html_escape($item->nama_kartu) ?> · <?= rupiah($item->saldo) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
