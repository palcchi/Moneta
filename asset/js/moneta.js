const deck = document.querySelector('[data-deck]');

if (deck) {
    const stage = deck.querySelector('[data-deck-stage]');
    const cards = Array.from(deck.querySelectorAll('[data-card]'));
    const counter = deck.querySelector('[data-deck-count]');
    let active = 0;
    let start = null;

    function showCard(step) {
        if (cards.length < 2) return;

        deck.classList.add('deck-ready');
        active = (active + step + cards.length) % cards.length;
        cards.forEach((card, index) => {
            const position = (index - active + cards.length) % cards.length;
            card.dataset.pos = String(position);
            card.setAttribute('aria-hidden', String(position !== 0));
        });
        counter.textContent = String(active + 1) + ' / ' + cards.length;
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && typeof cards[active].animate === 'function') {
            cards[active].querySelector('.card-face').animate(
                [{ transform: 'scale(.965)', opacity: .75 }, { transform: 'scale(1)', opacity: 1 }],
                { duration: 480, easing: 'cubic-bezier(.22,.78,.28,1)' }
            );
        }
    }

    deck.querySelectorAll('[data-deck-step]').forEach(button => {
        button.addEventListener('click', () => showCard(Number(button.dataset.deckStep)));
    });
    stage.addEventListener('pointerdown', event => {
        if (!event.isPrimary || event.button !== 0) return;
        start = { id: event.pointerId, x: event.clientX, y: event.clientY };
        stage.setPointerCapture(event.pointerId);
    });
    stage.addEventListener('pointerup', event => {
        if (!start || start.id !== event.pointerId) return;
        const deltaX = event.clientX - start.x;
        const deltaY = event.clientY - start.y;
        start = null;
        if (Math.abs(deltaX) > 40 && Math.abs(deltaX) > Math.abs(deltaY) * 1.3) {
            showCard(deltaX < 0 ? 1 : -1);
        }
    });
    stage.addEventListener('pointercancel', () => { start = null; });
}

const ticket = document.querySelector('[data-ticket-code]');

if (ticket && typeof qrcode === 'function') {
    try {
        const bytes = Uint8Array.from(atob(ticket.dataset.ticketCode), char => char.charCodeAt(0));
        const code = new TextDecoder('utf-8', { fatal: true, ignoreBOM: true }).decode(bytes);
        const qr = qrcode(0, 'M');
        qrcode.stringToBytes = qrcode.stringToBytesFuncs['UTF-8'];
        qr.addData(code);
        qr.make();
        const image = document.createElement('img');
        image.src = qr.createDataURL(4, 16);
        image.alt = 'Kode QR tiket';
        ticket.append(image);
    } catch (error) {
        ticket.textContent = 'QR tidak bisa ditampilkan. Isi kode tersedia di bawah.';
    }
}
