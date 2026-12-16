import {createAvatar, readCharacter, surfacePresets} from './avatar.js?v=12';
import {states, stateNames} from './motion.js?v=11';
import {setupExpressions, studioFaces, expressionMotion} from './expressions.js?v=12';
import {createTimeline} from './timeline.js?v=12';
import {setupLayerControls} from './layer-controls.js?v=10';

const blue = {
    name:'Biru', shape:'sphere', body:'#2563eb', eyes:'#ffffff',
    mouth:'none', roundness:100, eyeHeight:59, eyeGap:48
};

function templatePart(name, shape, color, position, size, rz = 0) {
    const [x, y, z] = position;
    const [width, height, depth] = size;
    return {name, shape, color, followsHead:true, x, y, z, width, height, depth,
        rx:0, ry:0, rz, roundness:65};
}

const templates = [
    blue,
    {name:'Pompom', shape:'sphere', body:'#f290a6', eyes:'#52243c',
        mouth:'smile', roundness:100, eyeHeight:49, eyeGap:51, parts:[
            templatePart('Jambul', 'sphere', '#ef7696', [-28,-110,6], [67,67,65]),
            templatePart('Jambul kecil', 'sphere', '#ffbcc9', [20,-112,14], [47,47,45])
        ]},
    {name:'Lumi', shape:'diamond', body:'#ad9df8', eyes:'#36256c',
        mouth:'dot', roundness:60, eyeHeight:66, eyeGap:40, parts:[
            templatePart('Antena', 'capsule', '#5946aa', [24,-113,0], [15,53,16], 16),
            templatePart('Lampu', 'sphere', '#ffd978', [34,-140,2], [34,34,32])
        ]},
    {name:'Tunas', shape:'capsule', body:'#8bcf9e', eyes:'#1f4d3d',
        mouth:'smile', roundness:100, eyeHeight:50, eyeGap:46, parts:[
            templatePart('Daun kiri', 'diamond', '#348a57', [-30,-96,11], [44,78,29], -43),
            templatePart('Daun kanan', 'diamond', '#4da95a', [22,-105,15], [48,86,29], 42)
        ]},
    {name:'Biskit', shape:'cube', body:'#ffc773', eyes:'#5d3619',
        mouth:'dot', roundness:63, eyeHeight:46, eyeGap:53,
        look:{eyeWidth:79, eyeShift:-6, perspective:55, nose:'none', outlineWidth:0, outlineColor:'#172644'}}
];

const form = document.getElementById('avatar-form');
const nameField = document.getElementById('avatar-name');
const status = document.getElementById('project-status');
const saveButton = document.getElementById('project-save');
const stage = document.getElementById('avatar-preview');
const stageMode = document.getElementById('stage-mode');
const pauseButton = document.getElementById('motion-pause');
const pointer = document.getElementById('follow-pointer');
const collection = document.getElementById('koleksi');
const libraryPanel = document.getElementById('avatar-library');
const scrollPanel = document.getElementById('inspector-scroll');
const playerMode = document.getElementById('player-mode');
const titleLabels = [...document.querySelectorAll('[data-avatar-title]')];
const list = document.getElementById('koleksi-list');
const projectRows = JSON.parse(document.getElementById('studio-projects').textContent);
const fields = [...form.querySelectorAll('[data-design]')];
const lookFields = [...form.querySelectorAll('[data-look]')];
const defaultLook = {eyeWidth:96, eyeShift:-6, perspective:55, nose:'none', outlineWidth:0, outlineColor:'#172644'};
const partPanel = document.getElementById('part-panel');
const layerList = document.getElementById('layer-list');
const layerEarlier = document.getElementById('layer-earlier');
const layerLater = document.getElementById('layer-later');
const idleToggle = document.getElementById('expression-idle');
let constructionRotation = null;
let inspectionRotation = null;
const previewAngles = {
    front:{label:'Depan',rotation:[0,0,0]}, quarter:{label:'¾ depan',rotation:[-8,37,0]},
    side:{label:'Samping',rotation:[0,90,0]}, back:{label:'Belakang',rotation:[0,180,0]},
    top:{label:'Atas',rotation:[-90,0,0]}, low:{label:'Bawah',rotation:[33,-22,0]}
};
const playbackProgress = document.getElementById('player-progress');
const playbackClip = document.getElementById('player-clip');
const playbackTime = document.getElementById('player-time');
const characterSheet = document.getElementById('character-sheet');
let sheetSignature = '';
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
let face = null;
const stateSelect = document.getElementById('state-select');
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
    layerEarlier.disabled = activePart <= 0;
    layerLater.disabled = activePart >= parts.length - 1;
    layerList.replaceChildren(...parts.map((part, index) => {
        const li = document.createElement('li');
        const button = document.createElement('button');
        button.type = 'button';
        button.setAttribute('aria-pressed', String(index === activePart));
        const swatch = document.createElement('span');
        swatch.className = 'layer-swatch';
        swatch.style.backgroundColor = part.color;
        swatch.setAttribute('aria-hidden', 'true');
        const label = document.createElement('span');
        label.textContent = part.name;
        const number = document.createElement('small');
        number.textContent = index + 1;
        number.setAttribute('aria-hidden', 'true');
        button.append(swatch, label, number);
        button.addEventListener('click', () => {
            activePart = index;
            refreshPartPanel();
            focusActiveLayer();
            layerControls.setEnabled(true);
        });
        li.append(button);
        return li;
    }));
    const current = parts[activePart];
    for (const field of partFields) {
        field.disabled = !current;
        if (!current) continue;
        const value = current[field.dataset.part];
        if (field.type === 'checkbox') field.checked = value;
        else field.value = value;
    }
    layerControls.sync();
}

function focusActiveLayer() {
    layerList.querySelector('button[aria-pressed="true"]')?.focus({preventScroll:true});
}

function moveLayer(distance) {
    const next = activePart + distance;
    if (next < 0 || next >= parts.length) return;
    [parts[activePart], parts[next]] = [parts[next], parts[activePart]];
    activePart = next;
    refreshPartPanel();
    focusActiveLayer();
    partChanged();
}

const layerControls = setupLayerControls({
    stage:stage.parentElement, preview:stage,
    currentPart:() => parts[activePart],
    onUpdate:values => {
        Object.assign(parts[activePart], values);
        for (const field of partFields) {
            if (Object.hasOwn(values, field.dataset.part)) field.value = values[field.dataset.part];
        }
        layerControls.sync();
        partChanged();
    },
    onView:rotation => {
        constructionRotation = rotation;
        player?.setConstructionView(rotation);
    }
});

function partChanged() {
    updateStatus();
    scheduleRender();
}

function appendPart(part) {
    if (parts.length >= maxParts) return;
    parts.push(part);
    activePart = parts.length - 1;
    refreshPartPanel();
    focusActiveLayer();
    layerControls.setEnabled(true);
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

function characterize(design, name = nameField.value.trim() || 'Avatar Moneta') {
    const shape = surfacePresets[design.shape];
    const side = design.roundness / 100;
    const primary = {...shape, roundness: shape.type === 'sphere' || shape.type === 'capsule' ? 1 : side};
    return {
        name,
        body: {primary, nodes: (design.parts || []).map(avatarNode)},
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
    for (const title of titleLabels) title.textContent = nameField.value.trim() || 'Avatar Moneta';
    status.textContent = saved !== null && draftSignature() === saved ? 'Tersimpan.'
        : draftSignature() === baseline ? 'Avatar belum disimpan.' : 'Perubahan belum disimpan.';
}

function render() {
    const design = readDesign();
    const next = characterize(design);
    const checked = readCharacter(next);
    if (!checked.ok) {
        status.textContent = 'Pengaturan avatar tidak dapat ditampilkan.';
        return;
    }
    if (player) {
        player.setCharacter(checked.value, next.name);
        if (clip && paused && !constructionRotation && !inspectionRotation) player.seekClip(timeline.definition, timeline.time);
    } else {
        stage.replaceChildren();
        const clipTime = clip ? timeline.time : 0;
        player = createAvatar(stage, {character:checked.value, ...(clip ? {clip} : {state}), paused:paused || Boolean(clip),
            size:'100%', lookAt:look, face:face || undefined, library:{faces:studioFaces},
            followPointer:pointer.checked && !motionPreference.matches, ariaLabel:next.name,
            onClipFrame: seconds => { if (clip) timeline.updateTime(seconds); },
            onProgress: updatePlaybackStatus,
            onStateChange: next => { if (next && !clip) syncState(next); }});
        syncIdleMotion();
        if (constructionRotation || inspectionRotation) player.setConstructionView(constructionRotation || inspectionRotation);
        if (clip) {
            player.seekClip(timeline.definition, clipTime);
            if (!paused) player.resume(true);
        }
    }
    rendered = next;
    if (!libraryPanel.hidden && document.getElementById('tab-avatar').getAttribute('aria-selected') === 'true') drawCharacterSheet(next);
    updatePauseButton();
}

function scheduleRender() {
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(render);
}

function loadDesign(name, design, id = null) {
    layerControls.setEnabled(false);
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
const labelName = name => stateLabels[name] || name.replaceAll('_', ' ').replace(/^./, letter => letter.toUpperCase());

function syncState(name) {
    state = name;
    stateSelect.value = name;
    stageMode.textContent = playerMode.textContent = labelName(name);
    motionButtons.forEach(item => item.setAttribute('aria-pressed', String(item.dataset.state === name)));
    const definition = states[name];
    syncIdleMotion();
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
    timeline.setPlaying(false);
    syncState(name);
    player?.setState(name);
}

for (const name of stateNames) stateSelect.add(new Option(labelName(name), name));
syncState(state);
stateSelect.addEventListener('change', () => playState(stateSelect.value));
function syncIdleMotion() {
    player?.setIdleMotion(idleToggle.checked ? expressionMotion[face || states[state].face] || null : null);
}

idleToggle.addEventListener('change', syncIdleMotion);
const updateExpressionPreview = setupExpressions(characterize({...blue, look:defaultLook}, blue.name), name => {
    face = name;
    if (name && !clip && state !== 'idle') playState('idle');
    player?.setFace(face);
    syncIdleMotion();
});

function updatePlaybackStatus(name, seconds, duration) {
    const clipTitle = labelName(name);
    const time = seconds.toFixed(1) + ' / ' + duration.toFixed(1) + ' dtk';
    if (playbackClip.textContent !== clipTitle) playbackClip.textContent = clipTitle;
    if (playbackTime.textContent !== time) playbackTime.textContent = time;
    playbackProgress.value = seconds/duration;
}

function inspectAngle(angle) {
    inspectionRotation = angle ? previewAngles[angle].rotation : null;
    for (const button of document.querySelectorAll('[data-pose-view]')) {
        button.setAttribute('aria-pressed',String(button.dataset.poseView === angle));
    }
    player?.setConstructionView(inspectionRotation);
}

function drawCharacterSheet(character) {
    const signature = JSON.stringify(character);
    if (sheetSignature === signature) return;
    sheetSignature = signature;
    characterSheet.replaceChildren(...Object.entries(previewAngles).map(([name, angle]) => {
        const button = document.createElement('button');
        button.className = 'angle-tile';
        button.type = 'button';
        const thumbnail = document.createElement('span');
        thumbnail.setAttribute('aria-hidden','true');
        const sample = createAvatar(thumbnail,{character,paused:true,size:'100%',library:{faces:studioFaces}});
        sample.setConstructionView(angle.rotation);
        const image = thumbnail.querySelector('svg').cloneNode(true);
        sample.destroy();
        thumbnail.append(image);
        button.append(thumbnail,angle.label);
        button.addEventListener('click',() => {
            activateTab(document.getElementById('tab-pose'));
            inspectAngle(name);
        });
        return button;
    }));
}

function updatePauseButton() {
    pauseButton.textContent = paused ? 'Putar' : 'Jeda';
    pauseButton.setAttribute('aria-pressed', String(paused));
}

function showClip(definition, seconds, playing) {
    clip = definition.name;
    paused = !playing;
    player?.pause();
    player?.seekClip(definition, seconds);
    if (playing) player?.resume(true);
    stageMode.textContent = playerMode.textContent = labelName(clip);
    motionButtons.forEach(item => item.setAttribute('aria-pressed', 'false'));
    updatePauseButton();
}

const timeline = createTimeline({
    preview:(definition, seconds) => showClip(definition, seconds, false),
    play:(definition, seconds) => showClip(definition, seconds, true),
    pause:() => {
        paused = true;
        player?.pause();
        updatePauseButton();
    },
    download
});

const tabs = [...document.querySelectorAll('[role=tab]')];
function revealPanel(panel) {
    if (getComputedStyle(scrollPanel).overflowY === 'auto') {
        scrollPanel.scrollTop = panel === collection ? panel.offsetTop : 0;
    } else {
        panel.scrollIntoView({block:'start'});
    }
}

function showAvatarEditor(editing) {
    if (!editing) {
        layerControls.setEnabled(false);
        drawCharacterSheet(characterize(readDesign()));
    }
    form.hidden = !editing;
    libraryPanel.hidden = editing;
    revealPanel(editing ? form : libraryPanel);
    (editing ? document.getElementById('project-back') : document.getElementById('project-edit')).focus({preventScroll:true});
}

function activateTab(selected, moveToPanel = true) {
    for (const tab of tabs) {
        const active = tab === selected;
        tab.setAttribute('aria-selected', String(active));
        tab.tabIndex = active ? 0 : -1;
        document.getElementById(tab.getAttribute('aria-controls')).hidden = !active;
    }
    stage.parentElement.classList.toggle('pose-active', selected.id === 'tab-pose');
    if (selected.id !== 'tab-avatar') layerControls.setEnabled(false);
    if (!['tab-pose','tab-export'].includes(selected.id) && inspectionRotation) inspectAngle(null);
    stage.parentElement.classList.toggle('photo-preview',selected.id === 'tab-export');
    if (selected.id === 'tab-export') syncPhotoPreview();
    if (selected.id === 'tab-faces') updateExpressionPreview(characterize(readDesign()));
    if (selected.id === 'tab-avatar' && !libraryPanel.hidden) drawCharacterSheet(characterize(readDesign()));
    const editingClip = selected.id === 'tab-clips';
    document.getElementById('editor').classList.toggle('clip-workspace', editingClip);
    document.getElementById('timeline-transport').hidden = !editingClip;
    if (editingClip && !clip) timeline.open();
    if (moveToPanel) revealPanel(document.getElementById(selected.getAttribute('aria-controls')));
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

document.getElementById('face-open').addEventListener('click', () => activateTab(document.getElementById('tab-faces')));
document.getElementById('photo-open').addEventListener('click', () => activateTab(document.getElementById('tab-export')));
document.getElementById('project-edit').addEventListener('click', () => showAvatarEditor(true));
document.getElementById('project-back').addEventListener('click', () => showAvatarEditor(false));

function applyPose(point) {
    if (inspectionRotation) inspectAngle(null);
    look = point;
    poseFields.forEach((field, index) => { field.value = point ? Math.round(point[index] * 100) : 0; });
    player?.setLookAt(look);
}

for (const field of poseFields) {
    field.addEventListener('input', () => applyPose(poseFields.map(item => item.valueAsNumber / 100)));
}
document.getElementById('pose-reset').addEventListener('click', () => applyPose(null));
document.getElementById('pose-angles').addEventListener('click', event => {
    const button = event.target.closest('[data-pose-view]');
    if (button) inspectAngle(button.getAttribute('aria-pressed') === 'true' ? null : button.dataset.poseView);
});
const poseStage = stage.parentElement;
function dragPose(event) {
    const {left, top, width, height} = poseStage.getBoundingClientRect();
    const clamp = value => Math.max(-1, Math.min(1, value));
    applyPose([clamp(2 * (event.clientX - left) / width - 1), clamp(1 - 2 * (event.clientY - top) / height)]);
}
poseStage.addEventListener('pointerdown', event => {
    if (!poseStage.classList.contains('pose-active') || event.button !== 0 || !event.isPrimary ||
        event.target.closest('button')) return;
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
layerEarlier.addEventListener('click', () => moveLayer(-1));
layerLater.addEventListener('click', () => moveLayer(1));
partDuplicate.addEventListener('click', () => copyPart(false));
partMirror.addEventListener('click', () => copyPart(true));
partRemove.addEventListener('click', () => {
    if (!parts[activePart]) return;
    parts.splice(activePart, 1);
    activePart = Math.max(0, Math.min(activePart, parts.length - 1));
    refreshPartPanel();
    if (parts.length) focusActiveLayer();
    else partAdd.focus();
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
            layerList.children[activePart].querySelector('span:nth-child(2)').textContent = part.name;
        } else {
            part[key] = field.value;
            if (key === 'color') layerList.children[activePart].querySelector('.layer-swatch').style.backgroundColor = part.color;
        }
        layerControls.sync();
        partChanged();
    });
    field.addEventListener('blur', () => {
        if (field.type !== 'checkbox' && parts[activePart]) field.value = parts[activePart][key];
    });
}
const templateGrid = document.getElementById('avatar-templates');
for (const template of templates) {
    const {name, ...design} = template;
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'preset';
    button.setAttribute('aria-pressed', String(name === blue.name));
    const thumbnail = document.createElement('span');
    thumbnail.className = 'preset-preview';
    thumbnail.setAttribute('aria-hidden', 'true');
    const sample = createAvatar(thumbnail, {
        character:characterize({...design, look:design.look || defaultLook}, name),
        paused:true, size:'100%', face:'moneta-neutral', library:{faces:studioFaces}
    });
    const artwork = thumbnail.querySelector('svg')?.cloneNode(true);
    sample.destroy();
    if (artwork) thumbnail.append(artwork);
    button.append(thumbnail, name);
    button.addEventListener('click', () => {
        if (!allowReplace()) return;
        loadDesign(name, design);
        for (const tile of templateGrid.children) tile.setAttribute('aria-pressed', String(tile === button));
        renderCollection();
    });
    templateGrid.append(button);
}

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
    else player?.resume(Boolean(clip));
    timeline.setPlaying(Boolean(clip) && !paused);
    updatePauseButton();
});
document.getElementById('motion-stop').addEventListener('click', () => {
    if (inspectionRotation) inspectAngle(null);
    paused = true;
    player?.pause();
    if (clip) {
        timeline.setPlaying(false);
        showClip(timeline.definition,0,false);
    } else player?.setState(state);
    updatePauseButton();
});
pointer.addEventListener('change', () => player?.setFollowPointer(pointer.checked && !motionPreference.matches));
motionPreference.addEventListener('change', event => {
    paused = event.matches;
    timeline.setPlaying(Boolean(clip) && !paused);
    player?.setFollowPointer(pointer.checked && !event.matches);
    if (paused) player?.pause();
    else player?.resume(Boolean(clip));
    updatePauseButton();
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
        open.setAttribute('aria-pressed', String(project.id === projectId));
        open.addEventListener('click', () => {
            if (projectId !== project.id && !allowReplace()) return;
            if (projectId !== project.id) loadDesign(project.name, project.design, project.id);
            rememberSelection(project.id);
            for (const tile of templateGrid.children) tile.setAttribute('aria-pressed', 'false');
            renderCollection();
            showAvatarEditor(true);
        });
        const duplicate = document.createElement('button');
        duplicate.type = 'button';
        duplicate.textContent = 'Duplikat';
        duplicate.setAttribute('aria-label', 'Duplikat ' + project.name);
        duplicate.addEventListener('click', () => {
            if (!allowReplace()) return;
            loadDesign(project.name.slice(0,42) + ' salinan', project.design);
            for (const tile of templateGrid.children) tile.setAttribute('aria-pressed', 'false');
            renderCollection();
            showAvatarEditor(true);
        });
        row.append(open, duplicate);
        list.append(row);
    }
}

document.getElementById('koleksi-open').addEventListener('click', () => {
    activateTab(tabs[0], false);
    showAvatarEditor(false);
    revealPanel(collection);
});
document.getElementById('project-new').addEventListener('click', () => {
    if (!allowReplace()) return;
    loadDesign('Avatar baru', blue);
    activateTab(tabs[0], false);
    showAvatarEditor(true);
    nameField.focus({preventScroll:true});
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
        for (const tile of templateGrid.children) tile.setAttribute('aria-pressed', 'false');
        renderCollection();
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
const photoColor = document.getElementById('export-color');
const photoEndColor = document.getElementById('export-color-end');
function syncPhotoPreview() {
    const mode = photoBackground.value;
    document.getElementById('export-color-field').hidden = mode === 'transparent';
    document.getElementById('export-color-end-field').hidden = !['linear','radial'].includes(mode);
    const colors = photoColor.value + ', ' + photoEndColor.value;
    const backgrounds = {solid:photoColor.value, linear:'linear-gradient(to bottom right,' + colors + ')',
        radial:'radial-gradient(circle,' + colors + ')'};
    stage.parentElement.style.setProperty('--photo-backdrop',backgrounds[mode] || '#ffffff');
}
photoBackground.addEventListener('change',syncPhotoPreview);
photoColor.addEventListener('input',syncPhotoPreview);
photoEndColor.addEventListener('input',syncPhotoPreview);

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
if (start) {
    loadDesign(start.name, start.design, start.id);
    for (const tile of templateGrid.children) tile.setAttribute('aria-pressed', 'false');
} else {
    loadDesign(blue.name, blue);
}
renderCollection();
