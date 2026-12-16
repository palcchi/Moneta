import {createAvatar, readCharacter, surfacePresets} from './vendor/avatar-runtime.js';

const presets = {
    momo: {name:'Momo', shape:'cube', body:'#d8f394', eyes:'#1a2237', mouth:'smile', roundness:58, eyeHeight:64, eyeGap:52},
    kiko: {name:'Kiko', shape:'sphere', body:'#f6ab99', eyes:'#472d3e', mouth:'smile', roundness:50, eyeHeight:39, eyeGap:65},
    nox: {name:'Nox', shape:'diamond', body:'#bea4fc', eyes:'#241941', mouth:'dot', roundness:53, eyeHeight:70, eyeGap:34}
};

const form = document.getElementById('avatar-form');
const nameField = document.getElementById('avatar-name');
const status = document.getElementById('project-status');
const saveButton = document.getElementById('project-save');
const stage = document.getElementById('avatar-preview');
const stageMode = document.getElementById('stage-mode');
const pauseButton = document.getElementById('motion-pause');
const pointer = document.getElementById('follow-pointer');
const collection = document.getElementById('koleksi');
const list = document.getElementById('koleksi-list');
const projectRows = JSON.parse(document.getElementById('studio-projects').textContent);
const fields = [...form.querySelectorAll('[data-design]')];
const motionButtons = [...document.querySelectorAll('[data-state]')];
const motionPreference = matchMedia('(prefers-reduced-motion: reduce)');
const storageKey = 'moneta.avatar.selected';
let projectId = null;
let saved = null;
let baseline = null;
let rendered = null;
let player = null;
let state = 'idle';
let paused = motionPreference.matches;
let frame;
let locked = false;

function readDesign() {
    return Object.fromEntries(fields.map(field => [
        field.dataset.design, field.type === 'range' ? field.valueAsNumber : field.value
    ]));
}

function characterize(design) {
    const shape = surfacePresets[design.shape];
    const side = design.roundness / 100;
    const primary = {...shape, roundness: shape.type === 'sphere' || shape.type === 'capsule' ? 1 : side};
    return {
        name: nameField.value.trim() || 'Avatar Moneta',
        body: {primary, nodes: []},
        colors: {body: design.body, eyes: design.eyes},
        face: {
            eyes: {width:.96, height:.45 + design.eyeHeight / 100 * 1.2,
                gap:.55 + design.eyeGap / 100 * .9, shiftY:-.06},
            perspective:.55,
            mouth: {enabled:design.mouth !== 'none', shape:design.mouth === 'dot' ? 'ellipse' : 'curve',
                curve:.52, width:design.mouth === 'dot' ? 13 : 37, height:12, x:0, y:39, angle:0}
        }
    };
}

function draftSignature() {
    return JSON.stringify({name:nameField.value.trim(), design:readDesign()});
}

function updateStatus() {
    status.textContent = saved !== null && draftSignature() === saved ? 'Tersimpan.' : 'Perubahan belum disimpan.';
}

function render() {
    const design = readDesign();
    const next = characterize(design);
    const checked = readCharacter(next);
    if (!checked.ok) {
        status.textContent = 'Pengaturan avatar tidak dapat ditampilkan.';
        return;
    }
    player?.destroy();
    stage.replaceChildren();
    player = createAvatar(stage, {character:checked.value, state, paused, size:'100%',
        followPointer:pointer.checked && !motionPreference.matches, ariaLabel:next.name});
    rendered = next;
    pauseButton.textContent = paused ? 'Putar' : 'Jeda';
    pauseButton.setAttribute('aria-pressed', String(paused));
}

function scheduleRender() {
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(render);
}

function loadDesign(name, design, id = null) {
    projectId = id;
    nameField.value = name;
    for (const field of fields) field.value = design[field.dataset.design];
    baseline = draftSignature();
    saved = id ? baseline : null;
    updateStatus();
    scheduleRender();
}

function allowReplace() {
    return !locked && (baseline === draftSignature() ||
        confirm('Ganti avatar yang sedang diedit? Perubahan yang belum disimpan akan hilang.'));
}

function pickState(button) {
    state = button.dataset.state;
    player?.setState(state);
    stageMode.textContent = button.textContent;
    motionButtons.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
}

form.addEventListener('input', event => {
    if (event.target !== nameField && !event.target.hasAttribute('data-design')) return;
    updateStatus();
    scheduleRender();
});

document.querySelectorAll('[data-preset]').forEach(button => {
    button.addEventListener('click', () => {
        const {name, ...design} = presets[button.dataset.preset];
        if (locked) return;
        for (const field of fields) field.value = design[field.dataset.design];
        if (!projectId) nameField.value = name;
        updateStatus();
        scheduleRender();
    });
});

motionButtons.forEach(button => button.addEventListener('click', () => pickState(button)));
document.querySelectorAll('[data-gesture]').forEach(button => {
    button.addEventListener('click', () => {
        if (paused) {
            status.textContent = 'Tekan Putar untuk mencoba gestur.';
            return;
        }
        player?.poke(button.dataset.gesture);
    });
});
pauseButton.addEventListener('click', () => {
    paused = !paused;
    if (paused) player?.pause();
    else player?.resume();
    pauseButton.textContent = paused ? 'Putar' : 'Jeda';
    pauseButton.setAttribute('aria-pressed', String(paused));
});
pointer.addEventListener('change', () => player?.setFollowPointer(pointer.checked && !motionPreference.matches));
motionPreference.addEventListener('change', event => {
    paused = event.matches;
    scheduleRender();
});

function readSelection() {
    try { return Number(localStorage.getItem(storageKey)); }
    catch (error) { return null; }
}

function rememberSelection(id) {
    try { localStorage.setItem(storageKey, id); }
    catch (error) { /* Account storage still works without local storage. */ }
}

function renderCollection() {
    list.replaceChildren();
    document.getElementById('koleksi-empty').hidden = projectRows.length > 0;
    for (const project of projectRows) {
        const row = document.createElement('li');
        const open = document.createElement('button');
        open.type = 'button';
        open.textContent = project.name;
        open.addEventListener('click', () => {
            if (projectId !== project.id && !allowReplace()) return;
            if (projectId !== project.id) loadDesign(project.name, project.design, project.id);
            rememberSelection(project.id);
            collection.close();
        });
        const duplicate = document.createElement('button');
        duplicate.type = 'button';
        duplicate.textContent = 'Duplikat';
        duplicate.setAttribute('aria-label', 'Duplikat ' + project.name);
        duplicate.addEventListener('click', () => {
            if (!allowReplace()) return;
            loadDesign(project.name.slice(0,42) + ' salinan', project.design);
            collection.close();
        });
        row.append(open, duplicate);
        list.append(row);
    }
}

document.getElementById('koleksi-open').addEventListener('click', () => {
    renderCollection();
    collection.showModal();
});
document.getElementById('project-new').addEventListener('click', () => {
    if (!allowReplace()) return;
    const {name, ...design} = presets.momo;
    loadDesign('Avatar baru', design);
    nameField.focus();
});

form.addEventListener('submit', async event => {
    event.preventDefault();
    if (locked) return;
    const body = new FormData(form);
    body.set('id', projectId ?? '');
    body.set('desain', JSON.stringify(readDesign()));
    const signature = draftSignature();
    locked = true;
    saveButton.disabled = true;
    status.textContent = 'Menyimpan…';
    try {
        const response = await fetch(form.action, {method:'POST', body, credentials:'same-origin'});
        const result = await response.json();
        if (!response.ok || !result.project) throw new Error(result.message || 'Simpan gagal.');
        projectId = result.project.id;
        saved = baseline = signature;
        const index = projectRows.findIndex(item => item.id === projectId);
        if (index >= 0) projectRows.splice(index, 1);
        projectRows.unshift(result.project);
        rememberSelection(projectId);
        updateStatus();
    } catch (error) {
        status.textContent = error.message && !error.message.includes('JSON')
            ? error.message : 'Simpan gagal. Coba lagi tanpa menutup halaman ini.';
    } finally {
        locked = false;
        saveButton.disabled = false;
    }
});

function download(blob, filename) {
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    document.body.append(link);
    link.click();
    link.remove();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
}

async function pngFromSvg(svg) {
    const url = URL.createObjectURL(svg);
    try {
        const image = new Image();
        image.src = url;
        await image.decode();
        const canvas = document.createElement('canvas');
        canvas.width = canvas.height = 1024;
        canvas.getContext('2d').drawImage(image, 0, 0, 1024, 1024);
        const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/png'));
        if (!blob) throw new Error('PNG belum bisa dibuat.');
        return blob;
    } finally {
        URL.revokeObjectURL(url);
    }
}

for (const button of document.querySelectorAll('[data-export]')) {
    button.addEventListener('click', async () => {
        const message = document.getElementById('export-status');
        const format = button.dataset.export;
        const filename = nameField.value.trim().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'moneta';
        try {
            const character = characterize(readDesign());
            if (format === 'json') {
                download(new Blob([JSON.stringify(character, null, 2)], {type:'application/json'}), filename + '.avatar.json');
            } else {
                if (JSON.stringify(character) !== JSON.stringify(rendered)) render();
                const svg = stage.querySelector('svg')?.cloneNode(true);
                if (!svg) throw new Error('Avatar belum siap diekspor.');
                svg.setAttribute('width','1024');
                svg.setAttribute('height','1024');
                const blob = new Blob([new XMLSerializer().serializeToString(svg)], {type:'image/svg+xml;charset=utf-8'});
                download(format === 'png' ? await pngFromSvg(blob) : blob, filename + '.' + format);
            }
            message.textContent = 'Ekspor ' + format.toUpperCase() + ' siap.';
        } catch (error) {
            message.textContent = 'Ekspor belum berhasil. Coba lagi.';
        }
    });
}

const start = projectRows.find(project => project.id === readSelection()) || projectRows[0];
if (start) loadDesign(start.name, start.design, start.id);
else {
    const {name, ...design} = presets.momo;
    loadDesign(name, design);
    status.textContent = 'Avatar belum disimpan.';
}
