import {canvas} from './images.js';

const localURL = new URL('./noto.json', import.meta.url);
const api = 'https://api.iconify.design';
const labels = {kucing:'cat', anjing:'dog', bunga:'flower', hati:'heart', cinta:'heart', bintang:'star', musik:'music', senyum:'smile', makanan:'food', buah:'fruit', langit:'sky', kopi:'coffee', merah:'red', bulan:'moon'};

export function picker(panel, insert, say) {
    const input = panel.querySelector('[data-search]');
    const grid = panel.querySelector('[data-picks]');
    const more = panel.querySelector('[data-more]');
    const message = panel.querySelector('[data-results]');
    let collection = [];
    let timer;
    let request;
    let expanded = false;

    function paint(items) {
        grid.replaceChildren();
        message.textContent = '';
        for (const {name, label, src} of items) {
            const button = document.createElement('button');
            button.type = 'button';
            button.title = label;
            const image = new Image();
            image.crossOrigin = 'anonymous';
            image.referrerPolicy = 'no-referrer';
            image.alt = label;
            image.onerror = () => {
                button.remove();
                if (!grid.children.length) message.textContent = 'Gambar belum bisa dimuat. Coba lagi.';
            };
            image.src = src || api + '/noto/' + name + '.svg?width=160&height=160';
            button.append(image);
            button.onclick = async () => {
                try {
                    await image.decode();
                    const art = canvas(160, 160);
                    art.getContext('2d').drawImage(image, 0, 0, 160, 160);
                    await insert(art);
                } catch {
                    say('Stiker gagal dimuat. Pilih stiker lain.');
                }
            };
            grid.append(button);
        }
    }

    function search() {
        clearTimeout(timer);
        request?.abort();
        const query = input.value.trim().toLowerCase();
        const matches = collection.filter(item => (item.label + ' ' + item.name).toLowerCase().includes(query));
        more.hidden = Boolean(query) || collection.length <= 12;
        paint(query || expanded ? matches : matches.slice(0, 12));
        if (query.length < 2) {
            if (query && !matches.length) message.textContent = 'Ketik minimal dua huruf.';
            return;
        }
        if (!matches.length) message.textContent = 'Mencari stiker…';
        const controller = request = new AbortController();
        timer = setTimeout(async () => {
            try {
                const url = new URL(api + '/search');
                url.search = new URLSearchParams({query: labels[query] || query, prefixes: 'noto', limit: 32});
                const response = await fetch(url, {signal: controller.signal, referrerPolicy: 'no-referrer'});
                if (!response.ok) throw Error();
                const data = await response.json();
                if (controller.signal.aborted) return;
                const results = data.icons.filter(key => /^noto:[a-z0-9-]+$/.test(key))
                    .map(key => key.slice(5)).filter(name => !matches.some(item => item.name === name))
                    .map(name => ({name, label: name.replaceAll('-', ' ')}));
                paint([...matches, ...results].slice(0, 32));
                if (!grid.children.length) message.textContent = 'Coba kata lain, misalnya “cat”.';
            } catch {
                if (!controller.signal.aborted && !matches.length) message.textContent = 'Pencarian online belum tersedia. Hapus pencarian untuk melihat koleksi.';
            }
        }, 350);
    }
    more.onclick = () => {
        expanded = !expanded;
        more.textContent = expanded ? 'Ringkas' : 'Lihat semua';
        search();
    };
    input.oninput = search;
    fetch(localURL).then(response => response.json()).then(items => {
        collection = items;
        search();
    }).catch(() => { message.textContent = 'Cari stiker online atau pilih gambar dari galeri.'; });
}
