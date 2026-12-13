const deck = document.querySelector('[data-deck]');

if (deck) {
    const stage = deck.querySelector('[data-deck-stage]');
    const cards = Array.from(deck.querySelectorAll('[data-card]'));
    const counter = deck.querySelector('[data-deck-count]');
    let active = 0;
    let start = null;

    const total = cards.length;
    const above = Math.min(3, Math.floor((total - 1) / 2));
    const below = Math.min(3, total - 1 - above);
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    stage.style.setProperty('--above', above);
    stage.style.setProperty('--below', below);

    function showCard(step) {
        if (step) deck.classList.add('deck-ready');
        active = (active + step + total) % total;
        cards.forEach((card, index) => {
            const position = (index - active + total + above) % total - above;
            card.style.setProperty('--position', position);
            card.style.setProperty('--depth', Math.abs(position));
            card.setAttribute('aria-hidden', String(position > below));
        });
        if (counter) {
            const label = String(active + 1).padStart(2, '0') + ' / ' + String(total).padStart(2, '0');
            counter.textContent = label;
            if (step && !motion.matches) {
                counter.animate([{ opacity: .5, translate: '0 4px' }, { opacity: 1, translate: '0 0' }], 260);
            }
        }
    }
    showCard(0);

    deck.querySelectorAll('[data-deck-step]').forEach(button => {
        button.addEventListener('click', () => showCard(Number(button.dataset.deckStep)));
    });
    stage.addEventListener('pointerdown', event => {
        if (!event.isPrimary || event.button !== 0) return;
        start = { id: event.pointerId, x: event.clientX, y: event.clientY };
    });
    stage.addEventListener('pointermove', event => {
        if (!start || start.id !== event.pointerId || total < 2 || motion.matches) return;
        const deltaX = event.clientX - start.x;
        if (Math.abs(deltaX) < 8 && !stage.hasPointerCapture(event.pointerId)) return;
        if (Math.abs(deltaX) < Math.abs(event.clientY - start.y)) return;
        stage.setPointerCapture(event.pointerId);
        cards[active].style.transition = 'none';
        cards[active].style.translate = Math.tanh(deltaX / 220) * 85 + 'px 0';
        cards[active].style.rotate = Math.tanh(deltaX / 220) * 6 + 'deg';
    });
    stage.addEventListener('pointerup', event => {
        if (!start || start.id !== event.pointerId) return;
        const deltaX = event.clientX - start.x;
        const deltaY = event.clientY - start.y;
        resetDrag();
        if (Math.abs(deltaX) > 40 && Math.abs(deltaX) > Math.abs(deltaY) * 1.3) {
            showCard(deltaX < 0 ? 1 : -1);
        }
    });
    function resetDrag() {
        start = null;
        cards[active].style.transition = '';
        cards[active].style.translate = '';
        cards[active].style.rotate = '';
    }
    stage.addEventListener('pointercancel', resetDrag);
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
