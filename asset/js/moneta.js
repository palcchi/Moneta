const deck = document.querySelector('[data-deck]');

if (deck) {
    const stage = deck.querySelector('[data-deck-stage]');
    const cards = Array.from(deck.querySelectorAll('[data-card]'));
    const counter = deck.querySelector('[data-deck-count]');
    let active = 0;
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
    } catch (error) {
        ticket.textContent = 'QR tidak bisa ditampilkan. Isi kode tersedia di bawah.';
    }
}

const studio = document.querySelector('[data-card-studio]');
if (studio) {
    const preview = studio.querySelector('.card-face');
    const form = studio.querySelector('form');
    function updatePreview() {
        preview.classList.toggle('finish-silver', form.elements.finish.value === 'silver');
        preview.classList.toggle('finish-black', form.elements.finish.value !== 'silver');
        preview.style.setProperty('--accent', form.elements.accent.value);
        preview.querySelector('[data-card-name]').textContent = form.elements.nama_kartu.value.trim() || 'Kartu baru';
        preview.querySelector('[data-card-issuer]').textContent = form.elements.penerbit.value.trim() || 'Penerbit';
        const digits = form.elements.digit_akhir.value.replace(/[^0-9]/g, '').slice(0, 4);
        preview.querySelector('[data-card-digits]').textContent = digits ? '•• ' + digits : '';
    }
    form.addEventListener('input', updatePreview);
    updatePreview();

    const surface = studio.querySelector('[data-sticker-surface]');
    if (surface) setupStickers(studio, surface, form.elements.stickers);
}

function setupStickers(studio, surface, field) {
    const remove = studio.querySelector('[data-remove-sticker]');
    const status = studio.querySelector('[data-sticker-status]');
    const palette = [...studio.querySelectorAll('[data-palette]')];
    let selected;
    let drag;
    let suppressClick = false;

    function select(sticker) {
        if (selected) selected.removeAttribute('aria-pressed');
        selected = sticker;
        if (sticker) sticker.setAttribute('aria-pressed', 'true');
        remove.hidden = !sticker;
    }

    function constrain(value, min, max) {
        return Math.round(Math.max(min, Math.min(max, value)));
    }

    function position(sticker, x, y) {
        sticker.style.setProperty('--x', constrain(x, 9, 91) + '%');
        sticker.style.setProperty('--y', constrain(y, 15, 85) + '%');
    }

    function sync() {
        const stickers = [...surface.querySelectorAll('[data-sticker]')];
        field.value = JSON.stringify(stickers.map(sticker => ({
            id: sticker.dataset.sticker,
            x: parseInt(sticker.style.getPropertyValue('--x'), 10),
            y: parseInt(sticker.style.getPropertyValue('--y'), 10)
        })));
    }

    function announce(sticker) {
        sticker.classList.remove('sticker-snap');
        requestAnimationFrame(() => sticker.classList.add('sticker-snap'));
        status.textContent = sticker.getAttribute('aria-label') + ' menempel pada kartu.';
        sync();
    }

    function place(option, x, y) {
        const id = option.dataset.palette;
        let sticker = surface.querySelector('[data-sticker="' + id + '"]');
        if (!sticker) {
            sticker = document.createElement('button');
            sticker.type = 'button';
            sticker.className = 'holo-sticker';
            sticker.dataset.sticker = id;
            sticker.textContent = option.textContent;
            sticker.setAttribute('aria-label', option.getAttribute('aria-label'));
            surface.append(sticker);
        }
        position(sticker, x, y);
        select(sticker);
        announce(sticker);
    }

    studio.addEventListener('pointerdown', event => {
        const item = event.target.closest('[data-sticker], [data-palette]');
        if (!item || !event.isPrimary || event.button !== 0) return;
        suppressClick = false;
        drag = { item, id: event.pointerId, x: event.clientX, y: event.clientY };
    });

    studio.addEventListener('pointermove', event => {
        if (!drag || event.pointerId !== drag.id) return;
        if (!drag.ghost && Math.hypot(event.clientX - drag.x, event.clientY - drag.y) < 6) return;
        if (!drag.ghost) {
            drag.ghost = document.createElement('span');
            drag.ghost.className = 'sticker-option sticker-ghost';
            drag.ghost.textContent = drag.item.textContent;
            drag.ghost.setAttribute('aria-hidden', 'true');
            document.body.append(drag.ghost);
            drag.item.setPointerCapture(event.pointerId);
        }
        drag.ghost.style.left = event.clientX + 'px';
        drag.ghost.style.top = event.clientY + 'px';
    });

    function endDrag(event) {
        if (!drag || event.pointerId !== drag.id) return;
        const { item, ghost } = drag;
        drag = null;
        if (!ghost) return;
        ghost.remove();
        suppressClick = true;
        if (event.type === 'pointercancel') return;
        const rect = surface.getBoundingClientRect();
        const x = (event.clientX - rect.left) * 100 / rect.width;
        const y = (event.clientY - rect.top) * 100 / rect.height;
        if (x < 0 || y < 0 || x > 100 || y > 100) return;
        if (item.dataset.palette) {
            place(item, x, y);
        } else {
            position(item, x, y);
            select(item);
            announce(item);
        }
    }
    studio.addEventListener('pointerup', endDrag);
    studio.addEventListener('pointercancel', endDrag);
    studio.addEventListener('click', event => {
        const item = event.target.closest('[data-sticker], [data-palette]');
        if (!item) return;
        if (suppressClick && event.detail) {
            suppressClick = false;
            return;
        }
        if (item.dataset.palette) {
            const index = palette.indexOf(item);
            place(item, 22 + (index % 5) * 14, index < 5 ? 42 : 62);
        } else {
            select(item);
        }
    });
    surface.addEventListener('keydown', event => {
        const item = event.target.closest('[data-sticker]');
        const offsets = { ArrowLeft: [-2, 0], ArrowRight: [2, 0], ArrowUp: [0, -2], ArrowDown: [0, 2] };
        const offset = offsets[event.key];
        if (!item || !offset) return;
        event.preventDefault();
        select(item);
        position(item, parseInt(item.style.getPropertyValue('--x'), 10) + offset[0],
            parseInt(item.style.getPropertyValue('--y'), 10) + offset[1]);
        sync();
    });
    remove.addEventListener('click', () => {
        if (!selected) return;
        const original = palette.find(option => option.dataset.palette === selected.dataset.sticker);
        selected.remove();
        select(null);
        sync();
        status.textContent = 'Stiker dilepas.';
        if (original) original.focus();
    });
}
