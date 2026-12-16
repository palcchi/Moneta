import {createAvatar, readCharacter, surfacePresets, states, stateNames, clips, clipNames, faceNames} from './vendor/avatar-runtime.js?v=3';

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
const lookFields = [...form.querySelectorAll('[data-look]')];
const defaultLook = {eyeWidth:96, eyeShift:-6, perspective:55, nose:'none', outlineWidth:0, outlineColor:'#172644'};
const partPanel = document.getElementById('part-panel');
const partSelect = document.getElementById('part-select');
const partFields = [...partPanel.querySelectorAll('[data-part]')];
const partAdd = document.getElementById('part-add');
const partDuplicate = document.getElementById('part-duplicate');
const partMirror = document.getElementById('part-mirror');
const partRemove = document.getElementById('part-remove');
const maxParts = 16;
const motionButtons = [...document.querySelectorAll('[data-state]')];
const motionPreference = matchMedia('(prefers-reduced-motion: reduce)');
const storageKey = 'moneta.avatar.selected';
let projectId = null;
let parts = [];
let activePart = 0;
let saved = null;
let baseline = null;
let rendered = null;
let player = null;
let state = 'idle';
let clip = null;
let look = null;
const face = document.getElementById('motion-face');
const stateSelect = document.getElementById('state-select');
const clipSelect = document.getElementById('clip-select');
const poseFields = [...document.querySelectorAll('[data-pose]')];
let paused = motionPreference.matches;
let frame;
let locked = false;

function readDesign() {
    const design = Object.fromEntries(fields.map(field => [
        field.dataset.design, field.type === 'range' ? field.valueAsNumber : field.value
    ]));
    design.parts = parts.map(part => ({...part}));
    design.look = Object.fromEntries(lookFields.map(field => [
        field.dataset.look, field.type === 'range' ? field.valueAsNumber : field.value
    ]));
    return design;
}

function avatarNode(part) {
    const surface = surfacePresets[part.shape];
    return {
        surface: {...surface, width:part.width, height:part.height, depth:part.depth,
            roundness:part.roundness / 100},
        color:part.color,
        followsHead:part.followsHead,
        position:[part.x, part.y, part.z],
        rotation:[part.rx, part.ry, part.rz]
    };
}

function refreshPartPanel() {
    document.getElementById('part-count').textContent = parts.length + ' / ' + maxParts;
    document.getElementById('part-empty').hidden = Boolean(parts.length);
    partPanel.hidden = !parts.length;
    partAdd.disabled = partDuplicate.disabled = partMirror.disabled = parts.length >= maxParts;
    partSelect.replaceChildren(...parts.map((part, index) => new Option(part.name, index)));
    partSelect.value = activePart;
    const current = parts[activePart];
    for (const field of partFields) {
        field.disabled = !current;
        if (!current) continue;
        const value = current[field.dataset.part];
        if (field.type === 'checkbox') field.checked = value;
        else field.value = value;
    }
}

function partChanged() {
    updateStatus();
    scheduleRender();
}

function appendPart(part) {
    if (parts.length >= maxParts) return;
    parts.push(part);
    activePart = parts.length - 1;
    refreshPartPanel();
    partSelect.focus();
    partChanged();
}

function copyPart(mirror) {
    const current = parts[activePart];
    if (!current) return;
    const copy = {...current, name:Array.from(current.name).slice(0,20).join('') + (mirror ? ' cermin' : ' kopi')};
    if (mirror) {
        copy.x = -copy.x;
        copy.ry = -copy.ry;
        copy.rz = -copy.rz;
    } else {
        copy.x = Math.min(180, copy.x + 18);
    }
    appendPart(copy);
}

function characterize(design) {
    const shape = surfacePresets[design.shape];
    const side = design.roundness / 100;
    const primary = {...shape, roundness: shape.type === 'sphere' || shape.type === 'capsule' ? 1 : side};
    return {
        name: nameField.value.trim() || 'Avatar Moneta',
        body: {primary, nodes: design.parts.map(avatarNode)},
        colors: {body: design.body, eyes: design.eyes},
        style: {outline:{enabled:design.look.outlineWidth > 0, color:design.look.outlineColor,
            width:design.look.outlineWidth, opacity:1}},
        face: {
            eyes: {width:design.look.eyeWidth / 100, height:.45 + design.eyeHeight / 100 * 1.2,
                gap:.55 + design.eyeGap / 100 * .9, shiftY:design.look.eyeShift / 100},
            perspective:design.look.perspective / 100,
            ...(design.look.nose === 'none' ? {} : {nose:{
                enabled:true, shape:design.look.nose, width:17, height:13, x:0, y:16, angle:0
            }}),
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
    player = createAvatar(stage, {character:checked.value, ...(clip ? {clip} : {state}), paused,
        size:'100%', lookAt:look, face:face.value || undefined,
        followPointer:pointer.checked && !motionPreference.matches, ariaLabel:next.name,
        onStateChange: next => { if (next && !clip) syncState(next); }});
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
    for (const field of lookFields) field.value = (design.look || defaultLook)[field.dataset.look];
    parts = Array.isArray(design.parts) ? design.parts.map(part => ({...part})) : [];
    activePart = 0;
    refreshPartPanel();
    baseline = draftSignature();
    saved = id ? baseline : null;
    updateStatus();
    scheduleRender();
}

function allowReplace() {
    return !locked && (baseline === draftSignature() ||
        confirm('Ganti avatar yang sedang diedit? Perubahan yang belum disimpan akan hilang.'));
}

const stateLabels = {idle:'Santai', thinking:'Berpikir', happy:'Senang', working:'Bekerja'};
const faceLabels = {neutral:'Netral', happy:'Senang', surprised:'Terkejut', sad:'Sedih',
    sleepy:'Mengantuk', squinted:'Menyipit', calm:'Tenang', inspecting:'Mengamati', confused:'Bingung'};
const labelName = name => stateLabels[name] || name.replaceAll('_', ' ').replace(/^./, letter => letter.toUpperCase());

function syncState(name) {
    state = name;
    stateSelect.value = name;
    stageMode.textContent = labelName(name);
    motionButtons.forEach(item => item.setAttribute('aria-pressed', String(item.dataset.state === name)));
    const definition = states[name];
    document.getElementById('state-detail').textContent = definition.next
        ? 'Berlanjut ke ' + labelName(definition.next) + '.' : 'Memutar klip dalam siklus.';
    document.getElementById('state-clips').replaceChildren(...definition.clips.map(name => {
        const item = document.createElement('li');
        item.textContent = labelName(name);
        return item;
    }));
}

function playState(name) {
    clip = null;
    syncState(name);
    player?.setState(name);
}

for (const name of stateNames) stateSelect.add(new Option(labelName(name), name));
for (const name of clipNames) clipSelect.add(new Option(labelName(name), name));
for (const name of faceNames) face.add(new Option(faceLabels[name], name));
syncState(state);
stateSelect.addEventListener('change', () => playState(stateSelect.value));
face.addEventListener('change', () => player?.setFace(face.value || null));

function showTimeline() {
    const definition = clips[clipSelect.value];
    const timeline = document.getElementById('clip-timeline');
    const duration = document.createElement('p');
    duration.textContent = 'Durasi ' + definition.duration.toFixed(2) + ' dtk';
    const trackLabels = {position:'Posisi', rotation:'Rotasi', squash:'Regang', scale:'Skala',
        lids:'Kelopak', opacity:'Opasitas', eyeSize:'Ukuran mata', expression:'Ekspresi'};
    timeline.replaceChildren(duration);
    for (const [track, keys] of Object.entries(definition.tracks)) {
        if (!keys.length) continue;
        const row = document.createElement('div');
        row.className = 'timeline-row';
        const label = document.createElement('span');
        label.textContent = trackLabels[track] || track;
        const rail = document.createElement('div');
        rail.className = 'timeline-rail';
        for (const key of keys) {
            const marker = document.createElement('span');
            marker.className = 'keyframe';
            marker.style.left = Math.min(100, key.t / definition.duration * 100) + '%';
            marker.title = key.t.toFixed(2) + ' dtk · ' + key.v;
            rail.append(marker);
        }
        row.append(label, rail);
        timeline.append(row);
    }
}

showTimeline();
clipSelect.addEventListener('change', showTimeline);
document.getElementById('clip-play').addEventListener('click', () => {
    clip = clipSelect.value;
    player?.playClip(clip);
    if (paused) pauseButton.click();
    stageMode.textContent = labelName(clip);
    motionButtons.forEach(item => item.setAttribute('aria-pressed', 'false'));
});

const tabs = [...document.querySelectorAll('[role=tab]')];
function activateTab(selected) {
    for (const tab of tabs) {
        const active = tab === selected;
        tab.setAttribute('aria-selected', String(active));
        tab.tabIndex = active ? 0 : -1;
        document.getElementById(tab.getAttribute('aria-controls')).hidden = !active;
    }
    stage.parentElement.classList.toggle('pose-active', selected.id === 'tab-pose');
}

for (const [index, tab] of tabs.entries()) {
    tab.addEventListener('click', () => activateTab(tab));
    tab.addEventListener('keydown', event => {
        const next = {ArrowRight:(index + 1) % tabs.length,
            ArrowLeft:(index + tabs.length - 1) % tabs.length, Home:0, End:tabs.length - 1}[event.key];
        if (next === undefined) return;
        event.preventDefault();
        activateTab(tabs[next]);
        tabs[next].focus();
    });
}

function applyPose(point) {
    look = point;
    poseFields.forEach((field, index) => { field.value = point ? Math.round(point[index] * 100) : 0; });
    player?.setLookAt(look);
}

for (const field of poseFields) {
    field.addEventListener('input', () => applyPose(poseFields.map(item => item.valueAsNumber / 100)));
}
document.getElementById('pose-reset').addEventListener('click', () => applyPose(null));
const poseStage = stage.parentElement;
function dragPose(event) {
    const {left, top, width, height} = poseStage.getBoundingClientRect();
    const clamp = value => Math.max(-1, Math.min(1, value));
    applyPose([clamp(2 * (event.clientX - left) / width - 1), clamp(1 - 2 * (event.clientY - top) / height)]);
}
poseStage.addEventListener('pointerdown', event => {
    if (!poseStage.classList.contains('pose-active') || event.button !== 0 || !event.isPrimary) return;
    poseStage.setPointerCapture(event.pointerId);
    dragPose(event);
});
poseStage.addEventListener('pointermove', event => {
    if (poseStage.hasPointerCapture(event.pointerId)) dragPose(event);
});

form.addEventListener('input', event => {
    if (event.target !== nameField && !event.target.matches('[data-design], [data-look]')) return;
    updateStatus();
    scheduleRender();
});

partAdd.addEventListener('click', () => {
    const shape = document.getElementById('part-shape-new').value;
    appendPart({
        name:'Bagian ' + (parts.length + 1), shape, color:'#bea4fc', followsHead:true,
        width:68, height:68, depth:62, x:78, y:-98, z:14,
        rx:0, ry:0, rz:0, roundness:56
    });
});
partSelect.addEventListener('change', () => {
    activePart = Number(partSelect.value);
    refreshPartPanel();
});
partDuplicate.addEventListener('click', () => copyPart(false));
partMirror.addEventListener('click', () => copyPart(true));
partRemove.addEventListener('click', () => {
    if (!parts[activePart]) return;
    parts.splice(activePart, 1);
    activePart = Math.max(0, Math.min(activePart, parts.length - 1));
    refreshPartPanel();
    (parts.length ? partSelect : partAdd).focus();
    partChanged();
});
for (const field of partFields) {
    const key = field.dataset.part;
    const numeric = field.type === 'number' || field.type === 'range';
    field.addEventListener('input', () => {
        const part = parts[activePart];
        if (!part) return;
        if (numeric) {
            if (!Number.isInteger(field.valueAsNumber) || !field.validity.valid) return;
            part[key] = field.valueAsNumber;
        } else if (field.type === 'checkbox') {
            part[key] = field.checked;
        } else if (key === 'name') {
            if (!field.value.trim()) return;
            part.name = field.value.trim();
            partSelect.selectedOptions[0].textContent = part.name;
        } else {
            part[key] = field.value;
        }
        partChanged();
    });
    field.addEventListener('blur', () => {
        if (field.type !== 'checkbox' && parts[activePart]) field.value = parts[activePart][key];
    });
}
document.querySelectorAll('[data-preset]').forEach(button => {
    button.addEventListener('click', () => {
        const {name, ...design} = presets[button.dataset.preset];
        if (locked) return;
        for (const field of fields) field.value = design[field.dataset.design];
        for (const field of lookFields) field.value = defaultLook[field.dataset.look];
        if (!projectId) nameField.value = name;
        updateStatus();
        scheduleRender();
    });
});

motionButtons.forEach(button => button.addEventListener('click', () => playState(button.dataset.state)));
document.querySelectorAll('[data-gesture]').forEach(button => {
    button.addEventListener('click', () => {
        if (paused) pauseButton.click();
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
    activateTab(tabs[0]);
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

async function pngFromSvg(svg, size) {
    const url = URL.createObjectURL(svg);
    try {
        const image = new Image();
        image.src = url;
        await image.decode();
        const canvas = document.createElement('canvas');
        canvas.width = canvas.height = size;
        canvas.getContext('2d').drawImage(image, 0, 0, size, size);
        const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/png'));
        if (!blob) throw new Error('PNG belum bisa dibuat.');
        return blob;
    } finally {
        URL.revokeObjectURL(url);
    }
}

const photoBackground = document.getElementById('export-background');
photoBackground.addEventListener('change', () => {
    document.getElementById('export-color-field').hidden = photoBackground.value === 'transparent';
    document.getElementById('export-color-end-field').hidden = !['linear','radial'].includes(photoBackground.value);
});

function addPhotoBackground(svg) {
    const background = photoBackground.value;
    if (background === 'transparent') return;
    const {x, y, width, height} = svg.viewBox.baseVal;
    const createElement = (tag, attributes) => {
        const element = document.createElementNS(svg.namespaceURI, tag);
        for (const [key, value] of Object.entries(attributes)) element.setAttribute(key, value);
        return element;
    };
    let fill = document.getElementById('export-color').value;
    if (background !== 'solid') {
        const gradient = createElement(background === 'radial' ? 'radialGradient' : 'linearGradient',
            {id:'moneta-photo-background'});
        if (background === 'linear') {
            gradient.setAttribute('x2', '100%');
            gradient.setAttribute('y2', '100%');
        }
        gradient.append(createElement('stop', {offset:'0%', 'stop-color':fill}),
            createElement('stop', {offset:'100%', 'stop-color':document.getElementById('export-color-end').value}));
        const defs = createElement('defs', {});
        defs.append(gradient);
        svg.prepend(defs);
        fill = 'url(#moneta-photo-background)';
    }
    svg.prepend(createElement('rect', {x, y, width, height, fill}));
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
                const size = Number(document.getElementById('export-size').value);
                svg.setAttribute('width', size);
                svg.setAttribute('height', size);
                addPhotoBackground(svg);
                const blob = new Blob([new XMLSerializer().serializeToString(svg)], {type:'image/svg+xml;charset=utf-8'});
                download(format === 'png' ? await pngFromSvg(blob, size) : blob, filename + '.' + format);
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
