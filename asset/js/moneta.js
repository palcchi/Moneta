const kartuUtama = document.querySelector('#kartu-utama');

if (kartuUtama) {
    const tombolKartu = document.querySelectorAll('.card-chip');
    const nama = kartuUtama.querySelector('[data-card-name]');
    const saldo = kartuUtama.querySelector('[data-card-balance]');
    const kode = kartuUtama.querySelector('[data-card-code]');

    tombolKartu.forEach((tombol) => {
        tombol.addEventListener('click', () => {
            kartuUtama.className = 'virtual-card theme-' + tombol.dataset.theme;
            nama.textContent = tombol.dataset.name;
            saldo.textContent = tombol.dataset.balance;
            kode.textContent = tombol.dataset.code;
            document.querySelector('#aksi-topup').href = tombol.dataset.topup;
            document.querySelector('#aksi-bayar').href = tombol.dataset.bayar;
            tombolKartu.forEach((pilihan) => pilihan.setAttribute('aria-pressed', String(pilihan === tombol)));
        });
    });
}

const kodeTiket = document.querySelector('[data-ticket-code]');

if (kodeTiket && typeof qrcode === 'function') {
    const qr = qrcode(0, 'M');
    qr.addData(kodeTiket.dataset.ticketCode);
    qr.make();
    kodeTiket.innerHTML = qr.createImgTag(6, 24, 'Kode QR tiket');
}
