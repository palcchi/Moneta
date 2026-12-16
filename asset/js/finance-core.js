const entryForm = document.querySelector('[data-finance-entry]');
if (entryForm) {
    const source = entryForm.elements.id_dompet;
    const category = entryForm.elements.kategori;
    const destination = entryForm.elements.tujuan;
    const amount = entryForm.elements.nominal;
    const preview = entryForm.querySelector('[data-balance-preview]');
    const rupiah = new Intl.NumberFormat('id-ID', {style:'currency', currency:'IDR', maximumFractionDigits:0});

    function refreshEntry() {
        const type = entryForm.elements.jenis.value;
        const moving = type === 'pindah';
        const selected = category.selectedOptions[0];
        for (const group of category.querySelectorAll('optgroup')) {
            group.disabled = group.hidden = group.dataset.entryKind !== type;
        }
        if (selected?.parentElement.disabled) category.value = '';
        category.closest('label').hidden = category.disabled = moving;
        category.required = !moving;
        if (destination) {
            destination.closest('label').hidden = destination.disabled = !moving;
            destination.required = moving;
            for (const option of destination.options) {
                option.disabled = option.value !== '' && option.value === source.value;
            }
            if (destination.selectedOptions[0]?.disabled) destination.value = '';
        }
        const nominal = amount.valueAsNumber;
        const saldo = Number(source.selectedOptions[0]?.dataset.saldo);
        preview.hidden = !Number.isFinite(saldo) || !Number.isInteger(nominal) || nominal <= 0 || !amount.validity.valid;
        if (!preview.hidden) {
            preview.textContent = 'Saldo setelah transaksi · ' + rupiah.format(saldo + (type === 'masuk' ? nominal : -nominal));
        }
    }
    entryForm.addEventListener('input', refreshEntry);
    entryForm.addEventListener('change', refreshEntry);
    refreshEntry();
}

for (const form of document.querySelectorAll('[data-finance-save]')) {
    const button = form.querySelector('button[type="submit"]');
    const label = button.textContent;
    form.addEventListener('submit', event => {
        if (button.disabled) {
            event.preventDefault();
            return;
        }
        button.disabled = true;
        button.textContent = 'Menyimpan…';
    });
    window.addEventListener('pageshow', () => {
        button.disabled = false;
        button.textContent = label;
    });
}
