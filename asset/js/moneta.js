const deck = document.querySelector('[data-deck]');

if (deck) {
    const stage = deck.querySelector('[data-deck-stage]');
    const cards = Array.from(deck.querySelectorAll('[data-card]'));
    const counter = deck.querySelector('[data-deck-count]');
    let active = Math.max(0, cards.findIndex(card => card.querySelector('a')?.pathname === history.state?.monetaCard));
    let start = null;
    let swiped = false;

    const total = cards.length;
    const above = Math.min(3, Math.floor((total - 1) / 2));
    const below = Math.min(3, total - 1 - above);
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    stage.style.setProperty('--above', above);
    stage.style.setProperty('--below', below);

    function showCard(step) {
        if (step) deck.classList.add('deck-ready');
        active = (active + step + total) % total;
        if (step) history.replaceState({...history.state, monetaCard: cards[active].querySelector('a').pathname}, '');
        cards.forEach((card, index) => {
            const position = (index - active + total + above) % total - above;
            card.style.setProperty('--position', position);
            card.style.setProperty('--depth', Math.abs(position));
            card.setAttribute('aria-hidden', String(position > below));
            const link = card.querySelector('a');
            if (link) link.tabIndex = position === 0 ? 0 : -1;
        });
        if (counter) {
            rollWalletCount(counter, active + 1, total, step, motion.matches);
        }
    }
    showCard(0);

    deck.querySelectorAll('[data-deck-step]').forEach(button => {
        button.addEventListener('click', () => showCard(Number(button.dataset.deckStep)));
    });
    stage.addEventListener('pointerdown', event => {
        if (!event.isPrimary || event.button !== 0) return;
        swiped = false;
        start = { id: event.pointerId, x: event.clientX, y: event.clientY };
    });
    stage.addEventListener('pointermove', event => {
        if (!start || start.id !== event.pointerId || total < 2 || motion.matches) return;
        const deltaX = event.clientX - start.x;
        if (Math.abs(deltaX) < 8 && !stage.hasPointerCapture(event.pointerId)) return;
        if (Math.abs(deltaX) < Math.abs(event.clientY - start.y)) return;
        swiped = true;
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
            swiped = true;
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
    stage.addEventListener('click', event => {
        const card = event.target.closest('[data-card]');
        if (swiped && event.detail) {
            event.preventDefault();
            swiped = false;
            return;
        }
        if (!card || cards[active] === card) return;
        event.preventDefault();
        showCard(Number(card.style.getPropertyValue('--position')));
    });
}

function rollWalletCount(output, active, total, direction, reducedMotion) {
    const label = String(active).padStart(2, '0') + ' / ' + String(total).padStart(2, '0');
    const previous = output.dataset.value || label;
    output.dataset.value = label;
    output.setAttribute('aria-label', 'Kartu ' + active + ' dari ' + total);
    const digits = document.createElement('span');
    digits.className = 'wallet-roll';
    digits.setAttribute('aria-hidden', 'true');
    [...label].forEach((value, index) => {
        const old = previous[index];
        if (!/[0-9]/.test(value) || !old || old === value || !direction || reducedMotion) {
            digits.append(value);
            return;
        }
        const slot = document.createElement('span');
        slot.className = 'wallet-digit';
        const entering = document.createElement('span');
        entering.textContent = value;
        const leaving = document.createElement('span');
        leaving.textContent = old;
        slot.append(entering, leaving);
        digits.append(slot);
        const sign = Math.sign(direction);
        entering.animate([
            { translate: '0 ' + sign * 100 + '%' }, { translate: '0 -9%', offset: .8 }, { translate: '0 0%' }
        ], { duration: 390, easing: 'ease-out' });
        leaving.animate([
            { translate: '0 0%' }, { translate: '0 ' + -sign * 100 + '%' }
        ], { duration: 245, fill: 'forwards', easing: 'ease-in' });
    });
    output.replaceChildren(digits);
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
        const dialog = document.querySelector('[data-qr-dialog]');
        const expand = document.querySelector('[data-expand-qr]');
        if (typeof dialog?.showModal === 'function' && expand) {
            dialog.querySelector('[data-qr-large]').append(image.cloneNode());
            expand.hidden = false;
            expand.addEventListener('click', () => dialog.showModal());
        }
    } catch (error) {
        ticket.textContent = 'QR tidak bisa ditampilkan. Isi kode tersedia di bawah.';
    }
}

const returnLink = document.querySelector('[data-wallet-back]');
if (returnLink && document.referrer) {
    const previous = new URL(document.referrer);
    const cameFromWallet = previous.origin === location.origin && /\/(dashboard|kartu|index\.php)?\/?$/.test(previous.pathname);
    if (cameFromWallet && history.length > 1) {
        if (/\/(dashboard|index\.php)?\/?$/.test(previous.pathname)) returnLink.textContent = '← Kembali ke dompet';
        returnLink.addEventListener('click', event => {
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            history.back();
        });
    }
}

if ('IntersectionObserver' in window) {
    const visibleCards = new IntersectionObserver(entries => {
        entries.forEach(entry => entry.target.classList.toggle('card-in-view', entry.isIntersecting));
    });
    document.querySelectorAll('.card-metal').forEach(card => visibleCards.observe(card));
}
document.addEventListener('visibilitychange', () => {
    document.documentElement.classList.toggle('page-hidden', document.hidden);
});
