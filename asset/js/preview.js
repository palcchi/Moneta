'use strict';

const cards = [
    { id: 'tide', issuer: 'BCA', name: 'Kartu harian', kind: 'Kartu bank', last: '4218' },
    { id: 'pulse', issuer: 'Mandiri', name: 'Transportasi', kind: 'Uang elektronik', last: '0073' },
    { id: 'bloom', issuer: 'GoPay', name: 'Jajan & kopi', kind: 'Uang elektronik', last: '6910' },
    { id: 'ink', issuer: 'Jenius', name: 'Belanja online', kind: 'Kartu bank', last: '5302' }
];

const tickets = [
    { id: 'senja', name: 'Senja di Kampus', date: '16 Jan 2027', venue: 'Taman Fakultas' },
    { id: 'layar', name: 'Layar Tengah Malam', date: '23 Jan 2027', venue: 'Aula Utama' }
];

const main = document.querySelector('#konten');
const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
let transition;
let routeVersion = 0;

function animate(element, frames, options) {
    return !motion.matches && typeof element.animate === 'function' ? element.animate(frames, options) : null;
}

function rollingNumber(target, next, direction = 1, label = next) {
    const previous = target.dataset.value;
    target.dataset.value = next;
    target.setAttribute('aria-label', label);
    const digits = markup('<span class="roll" aria-hidden="true"></span>');
    Array.from(next).forEach((value, index) => {
        if (!/^[0-9]$/.test(value)) {
            digits.append(value);
            return;
        }
        const slot = markup('<span class="roller"><span></span></span>');
        slot.firstChild.textContent = value;
        const old = previous?.[index];
        if (old !== undefined && old !== value && !motion.matches) {
            const leaving = markup('<span class="leaving"></span>');
            leaving.textContent = old;
            slot.append(leaving);
            const exit = animate(leaving, [{ transform: 'translateY(0)' }, { transform: 'translateY(' + (-100 * direction) + '%)' }], { duration: 245, fill: 'forwards', easing: 'ease-in' });
            animate(slot.firstChild, [{ transform: 'translateY(' + (100 * direction) + '%)' }, { transform: 'translateY(-9%)' }, { transform: 'translateY(0)' }], { duration: 390, easing: 'ease-out' });
            if (exit) exit.finished.then(() => leaving.remove(), () => leaving.remove());
            else leaving.remove();
        }
        digits.append(slot);
    });
    target.replaceChildren(digits);
}

function favoriteButton(card, after) {
    const button = markup('<button class="btn btn-secondary" type="button" data-favorite></button>');
    function label() {
        const selected = favorites.has(card.id);
        button.textContent = selected ? '★ Favorit' : '☆ Favorit';
        button.setAttribute('aria-label', 'Favorit ' + card.name);
        button.setAttribute('aria-pressed', String(selected));
    }
    button.addEventListener('click', () => {
        if (favorites.has(card.id)) favorites.delete(card.id);
        else favorites.add(card.id);
        try { localStorage.setItem('moneta-demo-favorites', JSON.stringify([...favorites])); } catch {}
        label();
        animate(button, [{ borderRadius: '12px', scale: 1 }, { borderRadius: '24px', scale: .9 }, { borderRadius: '18px', scale: 1.07 }, { borderRadius: '12px', scale: 1 }], { duration: 395, easing: 'ease-out' });
        if (after) after();
    });
    label();
    return button;
}

function openCard(card) {
    const link = markup('<a class="card-open"></a>');
    link.href = '#kartu/' + card.id;
    link.setAttribute('aria-label', 'Buka ' + card.name);
    link.append(face(card));
    return link;
}

function exitTile(tile, bounds) {
    if (motion.matches) return;
    const ghost = tile.cloneNode(true);
    ghost.classList.add('search-exit');
    ghost.style.cssText = 'left:' + bounds.left + 'px;top:' + bounds.top + 'px;width:' + bounds.width + 'px';
    ghost.setAttribute('aria-hidden','true');
    ghost.inert = true;
    ghost.querySelector('.card-face').style.viewTransitionName = 'none';
    document.body.append(ghost);
    const effect = animate(ghost, [{ opacity: .95, scale: '1' }, { opacity: 0, scale: '.93', translate: '0 7px' }], { duration: 190, easing: 'ease-in' });
    if (effect) effect.finished.then(() => ghost.remove(), () => ghost.remove());
    else ghost.remove();
}

let favorites = new Set();
try {
    const saved = JSON.parse(localStorage.getItem('moneta-demo-favorites') || '[]');
    if (Array.isArray(saved)) favorites = new Set(saved.filter(id => cards.some(card => card.id === id)));
} catch {}

function markup(html) {
    const template = document.createElement('template');
    template.innerHTML = html.trim();
    return template.content.firstElementChild;
}

function face(card) {
    const element = document.querySelector('#card-template').content.firstElementChild.cloneNode(true);
    element.classList.add('theme-' + card.id);
    element.style.viewTransitionName = 'card-' + card.id;
    element.querySelector('.card-issuer').textContent = card.issuer;
    element.querySelector('.card-kind').textContent = card.kind;
    element.querySelector('.card-name').textContent = card.name;
    element.querySelector('.card-number').textContent = '•• ' + card.last;
    return element;
}

function orderedCards() {
    return [...cards].sort((a, b) => Number(favorites.has(b.id)) - Number(favorites.has(a.id)));
}

function deck() {
    const root = markup('<div class="wallet-deck"><div class="deck-stage"></div><div class="deck-controls"><button class="icon-button" type="button" aria-label="Kartu sebelumnya">←</button><output aria-live="polite"></output><button class="icon-button" type="button" aria-label="Kartu berikutnya">→</button></div></div>');
    const stage = root.querySelector('.deck-stage');
    const order = orderedCards();
    const items = order.map(card => {
        const item = document.createElement('article');
        item.className = 'deck-card';
        item.append(openCard(card));
        stage.append(item);
        return item;
    });
    let active = 0;
    let origin;
    let swiped = false;
    function select(step) {
        active = (active + step + items.length) % items.length;
        if (step) root.classList.add('deck-ready');
        items.forEach((item, index) => {
            const position = (index - active + items.length) % items.length;
            item.dataset.pos = position;
            item.setAttribute('aria-hidden', String(position !== 0));
            item.querySelector('a').tabIndex = position === 0 ? 0 : -1;
            item.querySelector('.card-face').style.viewTransitionName = position ? 'none' : 'card-' + order[index].id;
        });
        const count = (active + 1) + ' / ' + items.length;
        rollingNumber(root.querySelector('output'), count, step || 1, 'Kartu ' + count);
        if (step) animate(items[active].querySelector('.card-face'), [
            { scale: '.95', borderRadius: '24px' }, { scale: '1.028', borderRadius: '17px', offset: .60 }, { scale: '1', borderRadius: '20px' }
        ], { duration: 520, easing: 'cubic-bezier(.2,.7,.3,1)' });
    }
    root.querySelectorAll('button').forEach((button, index) => button.addEventListener('click', () => select(index ? 1 : -1)));
    stage.addEventListener('pointerdown', event => {
        if (!event.isPrimary || event.button !== 0) return;
        origin = { x: event.clientX, y: event.clientY };
        swiped = false;
    });
    stage.addEventListener('pointerup', event => {
        if (!origin) return;
        const x = event.clientX - origin.x;
        const y = event.clientY - origin.y;
        origin = null;
        if (Math.abs(x) > 40 && Math.abs(x) > Math.abs(y) * 1.3) {
            swiped = true;
            select(x < 0 ? 1 : -1);
        }
    });
    stage.addEventListener('click', event => { if (swiped && event.detail) event.preventDefault(); }, true);
    stage.addEventListener('pointercancel', () => { origin = null; });
    select(0);
    return root;
}

function title(name, description) {
    main.append(markup('<section class="page-heading"><div><h1>' + name + '<span>.</span></h1><p>' + description + '</p></div></section>'));
}

function ticketLink(ticket) {
    const row = markup('<a class="list-row ticket-link"><span class="list-icon ticket-icon" aria-hidden="true"><span class="nav-icon icon-ticket"></span></span><span class="list-main"><strong></strong><small></small></span><span aria-hidden="true">↗</span></a>');
    row.href = '#tiket/' + ticket.id;
    row.style.viewTransitionName = 'ticket-' + ticket.id;
    row.querySelector('strong').textContent = ticket.name;
    row.querySelector('small').textContent = ticket.date + ' · ' + ticket.venue;
    return row;
}

function home() {
    title('Dompet', 'Coba kartu, tiket, dan catatan dengan data contoh.');
    const grid = markup('<div class="dashboard-grid"><section class="wallet-panel surface"><div class="section-heading"><h2>Kartu saya</h2><a class="text-link" href="#kartu">Kelola kartu ↗</a></div></section><div class="dashboard-side"><section class="surface widget"><div class="section-heading"><h2>Tiket saya</h2><a class="text-link" href="#tiket">Lihat semua ↗</a></div></section><section class="surface widget"><div class="section-heading"><h2>Catatan terbaru</h2><a class="text-link" href="#catatan">Lihat semua ↗</a></div></section></div></div>');
    grid.querySelector('.wallet-panel').append(deck());
    grid.querySelectorAll('.widget')[0].append(ticketLink(tickets[0]));
    grid.querySelectorAll('.widget')[1].append(noteRow());
    main.append(grid);
}

function collection(id) {
    const current = cards.find(card => card.id === id);
    if (current) {
        const detail = markup('<section class="card-detail"><a class="text-link back-link" href="#kartu">← Semua kartu</a><section class="page-heading"><div><h1></h1></div></section><article class="surface"></article></section>');
        detail.querySelector('h1').textContent = current.name;
        const actions = markup('<div class="collection-actions"></div>');
        actions.append(favoriteButton(current));
        detail.querySelector('article').append(face(current), actions);
        main.append(detail);
        return;
    }

    title('Kartu', 'Cari kartu atau taruh favoritmu di depan tumpukan.');
    const filter = markup('<div class="preview-filter"><label for="cari-kartu">Cari kartu</label><input class="form-control" type="search" id="cari-kartu" placeholder="Nama kartu atau penerbit"><p class="muted" role="status"></p></div>');
    const grid = markup('<div class="collection-grid"></div>');
    const input = filter.querySelector('input');
    const tiles = new Map(cards.map(card => {
        const item = markup('<article class="surface collection-card"></article>');
        const footer = markup('<div class="collection-actions"></div>');
        footer.append(favoriteButton(card, draw));
        item.append(openCard(card), footer);
        return [card.id, item];
    }));
    function draw() {
        const query = input.value.trim().toLocaleLowerCase('id');
        const matches = orderedCards().filter(card => (card.name + ' ' + card.issuer).toLocaleLowerCase('id').includes(query));
        const wanted = new Set(matches.map(card => card.id));
        const before = new Map();
        const focused = grid.contains(document.activeElement) ? document.activeElement : null;
        tiles.forEach((tile, key) => {
            if (!grid.contains(tile)) return;
            before.set(key, tile.getBoundingClientRect());
            if (!wanted.has(key)) {
                exitTile(tile, before.get(key));
                tile.remove();
            }
        });
        matches.forEach((card, index) => {
            const tile = tiles.get(card.id);
            if (grid.children[index] !== tile) grid.insertBefore(tile, grid.children[index] || null);
        });
        if (focused?.isConnected && document.activeElement !== focused) focused.focus({ preventScroll: true });
        filter.querySelector('[role="status"]').textContent = matches.length ? '' : 'Kartu tidak ditemukan.';
        matches.forEach((card, index) => {
            const tile = tiles.get(card.id);
            const old = before.get(card.id);
            if (!old) {
                animate(tile, [{ opacity: 0, translate: '0 10px', scale: '.97' }, { opacity: 1, translate: '0 0', scale: '1' }], { duration: 310, delay: index * 45, fill: 'backwards', easing: 'ease-out' });
                return;
            }
            const now = tile.getBoundingClientRect();
            if (old.left !== now.left || old.top !== now.top) {
                animate(tile, [{ transform: 'translate(' + (old.left - now.left) + 'px,' + (old.top - now.top) + 'px)' }, { transform: 'none' }], { duration: 475, easing: 'cubic-bezier(.2,.75,.25,1.12)' });
            }
        });
    }
    input.addEventListener('input', draw);
    main.append(filter, grid);
    draw();
}

function noteRow() {
    const row = markup('<div class="list-row"><span class="list-icon note-icon" aria-hidden="true">↗</span><span class="list-main"><strong>Makan siang</strong><small>Kartu harian · Catatan contoh</small></span><span class="amount" role="img"></span></div>');
    const amount = row.querySelector('.amount');
    if (!motion.matches) amount.dataset.value = '−Rp00.000';
    rollingNumber(amount, '−Rp28.000', 1, 'Pengeluaran Rp28.000');
    return row;
}

function ticketPage(id) {
    const ticket = tickets.find(item => item.id === id);
    if (!ticket) {
        title('Tiket', 'Buka tiket contoh untuk melihat QR tersimpan.');
        const grid = markup('<div class="ticket-grid"></div>');
        tickets.forEach(sample => {
            const tile = markup('<article class="surface ticket-tile"></article>');
            tile.append(ticketLink(sample));
            grid.append(tile);
        });
        main.append(grid);
        return;
    }
    const detail = markup('<section class="ticket-stage"><a class="text-link back-link" href="#tiket">← Tiket</a><article class="ticket-paper"><div class="ticket-cover"><img src="asset/img/moneta-mark.png" width="40" height="40" alt=""><span>Tiket contoh</span></div><div class="ticket-info"><h1></h1><p class="muted"></p></div><div class="ticket-stub"><div class="ticket-qr"></div><p class="muted">QR contoh untuk preview.</p></div></article></section>');
    detail.querySelector('.ticket-paper').style.viewTransitionName = 'ticket-' + ticket.id;
    detail.querySelector('h1').textContent = ticket.name;
    detail.querySelector('.ticket-info p').textContent = ticket.date + ' · ' + ticket.venue;
    const qr = qrcode(0, 'M');
    qr.addData('MONETA-DEMO-' + ticket.id);
    qr.make();
    const image = new Image();
    image.alt = 'Kode QR tiket contoh';
    image.src = qr.createDataURL(5, 20);
    detail.querySelector('.ticket-qr').append(image);
    main.append(detail);
}

function render() {
    const [page, id] = location.hash.slice(1).split('/');
    const selected = ['kartu', 'tiket', 'catatan'].includes(page) ? page : 'dompet';
    document.querySelectorAll('.main-nav a').forEach(link => {
        if (link.hash === '#' + selected) link.setAttribute('aria-current','page');
        else link.removeAttribute('aria-current');
    });
    main.replaceChildren();
    if (selected === 'kartu') collection(id);
    else if (selected === 'tiket') ticketPage(id);
    else if (selected === 'catatan') {
        title('Catatan', 'Riwayat pengeluaran yang dicatat sendiri.');
        const panel = markup('<section class="surface data-panel"></section>');
        panel.append(noteRow());
        main.append(panel);
    } else home();
    window.scrollTo(0, 0);
}

window.addEventListener('hashchange', async () => {
    if (location.hash === '#konten') return;
    const version = ++routeVersion;
    transition?.skipTransition();
    const update = () => {
        if (version !== routeVersion) return;
        render();
        main.setAttribute('tabindex', '-1');
        main.focus({ preventScroll: true });
    };
    if (!motion.matches && typeof document.startViewTransition === 'function') {
        transition = document.startViewTransition(update);
        transition.finished.catch(() => {});
        return;
    }
    const exit = animate(main, [{ opacity: 1 }, { opacity: 0, translate: '0 -6px' }], { duration: 110, easing: 'ease-in' });
    if (exit) await exit.finished.catch(() => {});
    if (version !== routeVersion) return;
    update();
    animate(main, [{ opacity: 0, translate: '0 8px' }, { opacity: 1, translate: '0 0' }], { duration: 250, easing: 'ease-out' });
});
render();
