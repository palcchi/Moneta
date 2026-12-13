'use strict';

const editor = document.querySelector('[data-card-studio]');

if (editor) {
    const preview = editor.querySelector('.card-photo');
    const form = editor.querySelector('form');
    const picture = preview.querySelector('[data-card-photo]');
    const fileInput = form.elements.foto_kartu;
    const remove = form.elements.hapus_foto;
    const savedPhoto = picture.getAttribute('src');
    const photoStatus = editor.querySelector('[data-photo-status]');
    const notice = editor.querySelector('[data-unsaved]');
    const snapshot = () => JSON.stringify([...new FormData(form)].map(([key, value]) => [
        key, value instanceof File ? [value.name, value.size] : value
    ]));
    const initial = snapshot();
    let photoUrl;

    function setPhoto(src) {
        picture.hidden = !src;
        preview.classList.toggle('has-photo', Boolean(src));
        if (src) picture.src = src;
        else picture.removeAttribute('src');
    }

    fileInput.addEventListener('change', () => {
        if (photoUrl) URL.revokeObjectURL(photoUrl);
        photoUrl = null;
        const file = fileInput.files[0];
        photoStatus.textContent = '';
        if (file && (file.size > 5 * 1024 * 1024 || !['image/jpeg','image/png','image/webp'].includes(file.type))) {
            fileInput.value = '';
            photoStatus.textContent = 'Pilih foto JPG, PNG, atau WebP maksimal 5 MB.';
        } else if (file) {
            if (remove) remove.checked = false;
            photoUrl = URL.createObjectURL(file);
        }
        setPhoto(photoUrl || (remove?.checked ? null : savedPhoto));
        updatePreview();
    });

    remove?.addEventListener('change', () => {
        if (remove.checked && photoUrl) {
            URL.revokeObjectURL(photoUrl);
            photoUrl = null;
            fileInput.value = '';
        }
        setPhoto(remove.checked ? null : savedPhoto);
        updatePreview();
    });

    function updatePreview() {
        preview.querySelector('[data-card-name]').textContent = form.elements.nama_kartu.value.trim() || 'Kartu baru';
        preview.querySelector('[data-card-issuer]').textContent = form.elements.penerbit.value.trim() || 'Penerbit';
        const digits = form.elements.digit_akhir.value.replace(/[^0-9]/g, '').slice(0, 4);
        preview.querySelector('[data-card-digits]').textContent = digits ? '•• ' + digits : '';
        notice.textContent = snapshot() === initial ? '' : 'Perubahan belum disimpan';
    }
    form.addEventListener('input', updatePreview);
    form.addEventListener('submit', () => { notice.textContent = 'Menyimpan kartu…'; });
    updatePreview();
}
