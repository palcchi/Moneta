const key = 'moneta-wallet-v3';
const tones = {
    '#ed779b': 'Rose', '#78a79c': 'Sage', '#af9eda': 'Lilac', '#8da7d2': 'Blue',
    '#edaa65': 'Peach', '#bdc1c8': 'Silver', '#32343b': 'Titanium',
};
function randomTone(excluded) {
    const choices = Object.keys(tones).filter(color => color !== excluded);
    return choices[Math.floor(Math.random() * choices.length)];
}

function fresh(name, accent, issuer = '', digits = '') {
    return {profile: {name, issuer, digits, accent}, entries: []};
}

export function wallet(studio) {
    const root = studio.root;
    const get = selector => document.querySelector(selector);
    const stack = get('[data-stack]');
    const panels = root.querySelectorAll('[data-pane]');
    const inputs = root.querySelectorAll('[data-pane=info] input');
    const available = Object.keys(tones);
    let cards = ['Kartu harian', 'Transportasi', 'Belanja'].map(name => {
        const [accent] = available.splice(Math.floor(Math.random() * available.length), 1);
        return fresh(name, accent);
    });
    let current = 0;
    try {
        const data = JSON.parse(localStorage.getItem(key));
        if (data?.cards?.length) {
            cards = data.cards;
            current = data.current || 0;
        } else {
            const old = JSON.parse(localStorage.getItem('moneta-orbital-studio-v2'));
            if (old?.profile) cards[0] = old;
        }
    } catch { studio.say('Penyimpanan browser tidak tersedia.'); }

    function save(announce = true) {
        cards[current] = {profile: studio.profile, entries: studio.entries};
        try {
            localStorage.setItem(key, JSON.stringify({cards, current}));
            if (announce) studio.say('Kartu disimpan.');
            return true;
        } catch {
            studio.say('Penyimpanan penuh atau dibatasi. Coba hapus foto sampul.');
            return false;
        }
    }
    function tab(name) {
        for (const button of root.querySelectorAll('[data-tab]')) button.setAttribute('aria-pressed', button.dataset.tab === name);
        for (const panel of panels) panel.hidden = panel.dataset.pane !== name;

    }
    function paintColors() {
        for (const button of root.querySelectorAll('[data-tone]')) {
            button.setAttribute('aria-pressed', button.dataset.tone === studio.profile.accent);
        }
    }
    function display(index) {
        current = index;
        studio.profile = cards[index].profile;
        studio.entries = cards[index].entries;
        studio.selected = studio.entries.at(-1)?.id;
        studio.undo = [];
        studio.redo = [];
        studio.importToken = Symbol();
        studio.beforeInput = null;
        studio.draft = studio.draftImage = null;
        studio.panel.querySelector('[data-draft]').hidden = true;
        studio.refresh();
        studio.syncProfile();
        for (const entry of studio.entries) studio.read(entry);
        for (const input of inputs) input.value = studio.profile[input.name] || '';
        get('[data-clear-cover]').hidden = !studio.profile.photo;
        paintColors();
        stack.replaceChildren();
        const depth = Math.min(3, cards.length - 1);
        for (let position = depth; position > 0; position--) {
            const other = (index + position) % cards.length;
            const profile = cards[other].profile;
            const button = document.createElement('button');
            button.type = 'button';
            button.classList.add('moneta-gradient');
            button.style.setProperty('--card-accent', profile.accent);
            button.style.width = (100 - position * 7) + '%';
            button.textContent = profile.name || 'Kartu baru';
            button.onclick = () => switchCard(other);
            stack.append(button);
        }
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches)
            studio.stage.animate([{transform:'translateY(10px) scale(.97)'},{transform:'none'}], {duration:320,easing:'cubic-bezier(.16,1,.3,1)'});
        get('[data-current]').textContent = (index + 1) + ' / ' + cards.length;
        get('[data-card-total]').textContent = cards.length;
        studio.say('');
    }
    function switchCard(index) {
        if (studio.placing || !save()) return;
        display(index);
        save();
        studio.say('');
    }
    for (const [color,label] of Object.entries(tones)) {
        const button = document.createElement('button');
        button.type = 'button';
        button.dataset.tone = color;
        button.style.setProperty('--tone', color);
        button.title = label;
        button.setAttribute('aria-label', label);
        button.onclick = () => {
            studio.profile.accent = color;
            studio.syncProfile();
            paintColors();
        };
        get('[data-tones]').append(button);
    }
    for (const button of root.querySelectorAll('[data-tab]')) button.onclick = () => tab(button.dataset.tab);
    for (const input of inputs) input.oninput = () => {
        if (input.name === 'digits') input.value = input.value.replace(/\D/g, '');
        studio.profile[input.name] = input.value;
        studio.syncProfile();
    };
    get('[data-cover]').onchange = async event => {
        const file = event.target.files[0];
        if (!file) return;
        const profile = studio.profile;
        event.target.value = '';
        try {
            if (!['image/png','image/jpeg','image/webp'].includes(file.type) || file.size > 5242880) throw Error();
            const bitmap = await createImageBitmap(file);
            const surface = document.createElement('canvas');
            surface.width = 960;
            surface.height = 605;
            const scale = Math.max(960 / bitmap.width, 605 / bitmap.height);
            const width = bitmap.width * scale;
            const height = bitmap.height * scale;
            surface.getContext('2d').drawImage(bitmap, (960-width)/2, (605-height)/2, width, height);
            bitmap.close();
            if (profile !== studio.profile) return;
            profile.photo = surface.toDataURL('image/jpeg', .82);
            get('[data-clear-cover]').hidden = false;
            studio.syncProfile();
        } catch { studio.say('Gunakan JPG, PNG, atau WebP hingga 5 MB.'); }
    };
    get('[data-clear-cover]').onclick = event => {
        studio.profile.photo = '';
        event.target.hidden = true;
        studio.syncProfile();
    };
    const editor = get('[data-wallet-editor]');
    const editButton = get('[data-edit-card]');
    function showEditor(name) {
        editor.hidden = !name;
        studio.stage.classList.toggle("has-editing", Boolean(name));
        editButton.setAttribute('aria-expanded', Boolean(name));
        if (name) {
            tab(name);
            editor.scrollIntoView({block: 'nearest'});
        }
    }
    editButton.onclick = () => {
        showEditor(editor.hidden ? 'design' : null);
        if (!editor.hidden) get('[data-tab=design]').focus();
    };
    get('[data-save]').onclick = () => {
        if (save()) {
            showEditor(null);
            editButton.focus();
        }
    };
    get('[data-shuffle]').onclick = () => {
        studio.profile.accent = randomTone(studio.profile.accent);
        studio.syncProfile();
        paintColors();
    };
    get('[data-next]').onclick = () => switchCard((current+1) % cards.length);
    get('[data-prev]').onclick = () => switchCard((current+cards.length-1) % cards.length);
    get('[data-add]').onclick = () => {
        if (!save()) return;
        cards.push(fresh('', randomTone(studio.profile.accent)));
        display(cards.length-1);
        showEditor('info');
        inputs[0].focus();
    };
    display(current);
    save(false);
}
