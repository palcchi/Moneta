import {clips, clipNames, validClip, sampleClipTrack} from './motion.js?v=11';
import {expressionLabels, studioFaces, legacyFaceNames} from './expressions.js?v=12';

const tracks = {
    position:{label:'Posisi', axes:['X','Y'], limits:[-3,3], rest:[0,0]},
    rotation:{label:'Rotasi', axes:['X','Y','Z'], limits:[-3600,3600], rest:[0,0,0]},
    squash:{label:'Regang', axes:['X','Y'], limits:[.05,4], rest:[1,1]},
    scale:{label:'Skala', axes:['Skala'], limits:[.05,4], rest:[1]},
    lids:{label:'Kelopak', axes:['Kelopak'], limits:[0,1], rest:[0]},
    opacity:{label:'Opasitas', axes:['Opasitas'], limits:[0,1], rest:[1]},
    eyeSize:{label:'Ukuran mata', axes:['Ukuran'], limits:[.2,3], rest:[1]},
    expression:{label:'Ekspresi'}
};
const easings = {
    linear:null, ease:[.25,.1,.25,1], in:[.42,0,1,1], out:[0,0,.58,1], inOut:[.42,0,.58,1]
};
const easingLabels = {linear:'Linear', ease:'Halus', in:'Ease in', out:'Ease out', inOut:'Ease in-out'};
const faceOptions = { ...expressionLabels, blink:'Kedip' };
const precision = 10000;
const step = 1 / 60;
const exportLimit = 100;
const byId = id => document.getElementById(id);
const rounded = (value, digits = 4) => Number(value.toFixed(digits));

function loadClip(name) {
    try {
        const raw = localStorage.getItem('moneta.clip.v1.' + name);
        if (raw) {
            const draft = JSON.parse(raw);
            for (const key of draft.tracks.expression || []) {
                if (Object.hasOwn(legacyFaceNames,key.v)) key.v = legacyFaceNames[key.v];
            }
            if (draft.name === name && validClip(draft,studioFaces)) return draft;
        }
    } catch {
        // Start with the catalogue when storage is unavailable or the draft can't be read.
    }
    return structuredClone(clips[name]);
}

function labeledControl(label, input) {
    const wrapper = document.createElement('label');
    wrapper.className = 'stacked';
    wrapper.append(label, input);
    return wrapper;
}

export function createTimeline({preview, play, pause, download}) {
    const chooser = byId('clip-select');
    const trackField = byId('clip-track');
    const container = byId('clip-timeline');
    const scrubber = byId('clip-playhead');
    const playButton = byId('clip-play');
    const timeField = byId('key-time');
    const keyValues = byId('key-values');
    const keyPicker = byId('key-picker');
    const keyEditor = byId('key-editor');
    const reset = byId('clip-reset');
    const status = byId('clip-status');
    const add = byId('key-add');
    let current;
    let selected = null;
    let playhead = 0;
    let playing = false;
    let markerButtons = new Map();

    function updateTime(seconds) {
        playhead = seconds;
        scrubber.value = seconds;
        scrubber.setAttribute('aria-valuetext', seconds.toFixed(2) + ' detik');
        byId('clip-time').textContent = seconds.toFixed(2) + ' dtk';
        container.style.setProperty('--playhead', (100 * seconds / current.duration) + '%');
    }

    function setPlaying(value) {
        playing = value;
        playButton.textContent = value ? 'Jeda' : 'Putar';
        playButton.setAttribute('aria-label', value ? 'Jeda klip' : 'Putar klip');
    }

    function seek(seconds) {
        setPlaying(false);
        updateTime(Math.min(current.duration, Math.max(0, seconds)));
        preview(current, playhead);
    }

    function persist() {
        reset.disabled = false;
        try {
            localStorage.setItem('moneta.clip.v1.' + current.name, JSON.stringify(current));
            status.textContent = 'Draf klip tersimpan di browser.';
        } catch {
            status.textContent = 'Penyimpanan browser tersedia terbatas. Unduh klip untuk menyimpan draf.';
        }
    }

    function updatePicker() {
        const keys = current.tracks[trackField.value] || [];
        keyPicker.replaceChildren(new Option(keys.length ? 'Pilih waktu' : 'Belum ada keyframe', ''),
            ...keys.map((key, index) => new Option(key.t.toFixed(4) + ' dtk', index)));
        keyPicker.disabled = !keys.length;
        keyPicker.value = selected ? String(keys.indexOf(selected)) : '';
    }

    function drawTracks() {
        markerButtons = new Map();
        container.replaceChildren();
        for (const [track, keys] of Object.entries(current.tracks)) {
            if (!tracks[track] || !keys.length) continue;
            const row = document.createElement('div');
            row.className = 'timeline-row';
            const label = document.createElement('span');
            label.textContent = tracks[track].label;
            const rail = document.createElement('div');
            rail.className = 'timeline-rail';
            for (const key of keys) {
                const marker = document.createElement('button');
                marker.type = 'button';
                marker.className = 'keyframe';
                marker.style.left = (100 * key.t / current.duration) + '%';
                marker.setAttribute('aria-label', tracks[track].label + ' · ' + key.t.toFixed(3) + ' dtk');
                marker.setAttribute('aria-pressed', String(selected === key));
                marker.addEventListener('click', () => {
                    trackField.value = track;
                    select(key);
                    seek(key.t);
                });
                rail.append(marker);
                markerButtons.set(key, marker);
            }
            row.append(label, rail);
            container.append(row);
        }
        if (!container.childElementCount) {
            const empty = document.createElement('p');
            empty.textContent = 'Tambahkan keyframe pada track yang dipilih.';
            container.append(empty);
        }
        updatePicker();
    }

    function changed() {
        persist();
        drawTracks();
        seek(selected?.t ?? playhead);
    }

    function replaceSelected(properties) {
        const keys = current.tracks[trackField.value];
        const edited = {...selected, ...properties};
        current = {...current, tracks:{...current.tracks,
            [trackField.value]:keys.map(key => key === selected ? edited : key).sort((a,b) => a.t - b.t)}};
        selected = edited;
        changed();
    }

    function select(key, focus = false) {
        selected = key;
        for (const [item, marker] of markerButtons) {
            marker.setAttribute('aria-pressed', String(item === selected));
        }
        keyEditor.hidden = !key;
        updatePicker();
        keyValues.replaceChildren();
        if (!key) return;
        timeField.value = key.t;
        const track = trackField.value;
        const config = tracks[track];
        if (track === 'expression') {
            const input = document.createElement('select');
            for (const [name, label] of Object.entries(faceOptions)) input.add(new Option(label, name));
            input.value = key.v;
            input.addEventListener('change', () => replaceSelected({v:input.value}));
            const cut = document.createElement('input');
            cut.type = 'checkbox';
            cut.checked = Boolean(key.cut);
            cut.addEventListener('change', () => replaceSelected({cut:cut.checked}));
            keyValues.append(labeledControl('Ekspresi keyframe', input), labeledControl('Peralihan langsung', cut));
        } else {
            for (const [index, label] of config.axes.entries()) {
                const input = document.createElement('input');
                input.type = 'number';
                input.step = 'any';
                input.min = config.limits[0];
                input.max = config.limits[1];
                input.inputMode = 'decimal';
                input.value = key.v[index];
                input.addEventListener('change', () => {
                    if (!Number.isFinite(input.valueAsNumber) || !input.validity.valid) {
                        input.value = selected.v[index];
                        return;
                    }
                    const value = [...selected.v];
                    value[index] = input.valueAsNumber;
                    replaceSelected({v:value});
                });
                keyValues.append(labeledControl(label, input));
            }
            const easing = document.createElement('select');
            for (const [name, label] of Object.entries(easingLabels)) easing.add(new Option(label, name));
            easing.value = Object.keys(easings).find(name => JSON.stringify(easings[name]) === JSON.stringify(key.ease || null)) || '';
            if (!easing.value) {
                easing.add(new Option('Kurva asli', ''));
                easing.value = '';
            }
            easing.addEventListener('change', () => {
                if (!easing.value) return;
                const original = easing.querySelector('option[value=""]');
                original?.remove();
                replaceSelected({ease:easings[easing.value] || undefined});
            });
            keyValues.append(labeledControl('Easing ke keyframe berikutnya', easing));
        }
        if (focus) timeField.focus({preventScroll:true});
    }

    function load(name) {
        current = loadClip(name);
        chooser.value = name;
        scrubber.max = current.duration;
        timeField.max = current.duration;
        trackField.value = Object.keys(current.tracks)[0] || 'position';
        byId('clip-duration').textContent = current.duration.toFixed(2) + ' dtk';
        status.textContent = '';
        reset.disabled = JSON.stringify(current) === JSON.stringify(clips[name]);
        select(null);
        updateTime(0);
        setPlaying(false);
        drawTracks();
    }

    for (const name of clipNames) chooser.add(new Option(name.replaceAll('_',' '), name));
    for (const [name, config] of Object.entries(tracks)) trackField.add(new Option(config.label, name));
    load(chooser.value);

    chooser.addEventListener('change', () => {
        load(chooser.value);
        seek(0);
    });
    trackField.addEventListener('change', () => select(null));
    keyPicker.addEventListener('change', () => {
        const key = keyPicker.value === '' ? null : current.tracks[trackField.value][Number(keyPicker.value)];
        select(key);
        if (key) seek(key.t);
    });
    scrubber.addEventListener('input', () => seek(scrubber.valueAsNumber));
    scrubber.addEventListener('keydown', event => {
        const times = {ArrowLeft:playhead - step, ArrowDown:playhead - step,
            ArrowRight:playhead + step, ArrowUp:playhead + step, Home:0, End:current.duration};
        if (!Object.hasOwn(times,event.key)) return;
        event.preventDefault();
        seek(times[event.key]);
    });
    byId('clip-previous').addEventListener('click', () => seek(playhead - step));
    byId('clip-next').addEventListener('click', () => seek(playhead + step));
    playButton.addEventListener('click', () => {
        if (playing) {
            pause();
            setPlaying(false);
            return;
        }
        if (playhead >= current.duration) updateTime(0);
        setPlaying(true);
        play(current, playhead);
    });
    timeField.addEventListener('change', () => {
        if (!selected) return;
        const seconds = Math.min(current.duration, rounded(timeField.valueAsNumber));
        const keys = current.tracks[trackField.value];
        if (!Number.isFinite(seconds) || !timeField.validity.valid || keys.some(key => key !== selected && key.t === seconds)) {
            timeField.value = selected.t;
            status.textContent = 'Pilih waktu kosong di dalam durasi klip.';
            return;
        }
        timeField.value = seconds;
        replaceSelected({t:seconds});
    });
    add.addEventListener('click', () => {
        const track = trackField.value;
        const keys = current.tracks[track] || [];
        const time = Math.min(current.duration, rounded(playhead));
        const existing = keys.find(key => Math.abs(key.t - time) < 1 / precision);
        if (existing) {
            select(existing, true);
            return;
        }
        if (keys.length >= exportLimit) {
            status.textContent = 'Track ini sudah berisi 100 keyframe.';
            return;
        }
        const config = tracks[track];
        const value = track === 'expression'
            ? (keys.filter(key => key.t <= time && key.v !== 'blink').at(-1)?.v || 'moneta-neutral')
            : (keys.length ? sampleClipTrack(keys, time).map(value => rounded(value)) : [...config.rest]);
        const key = {t:time, v:value};
        current = {...current, tracks:{...current.tracks,
            [track]:[...keys, key].sort((first,second) => first.t - second.t)}};
        select(key, true);
        changed();
    });
    byId('key-delete').addEventListener('click', () => {
        if (!selected) return;
        const track = trackField.value;
        const keys = current.tracks[track].filter(key => key !== selected);
        const nextTracks = {...current.tracks};
        if (keys.length) nextTracks[track] = keys;
        else delete nextTracks[track];
        current = {...current, tracks:nextTracks};
        select(null);
        changed();
        add.focus();
    });
    reset.addEventListener('click', () => {
        if (!confirm('Kembalikan klip ini ke versi katalog? Draf lokal untuk klip ini akan dihapus.')) return;
        try {
            localStorage.removeItem('moneta.clip.v1.' + current.name);
        } catch {
            status.textContent = 'Draf belum bisa dihapus dari penyimpanan browser.';
            return;
        }
        load(current.name);
        seek(0);
        status.textContent = 'Klip kembali ke versi katalog.';
    });
    byId('clip-download').addEventListener('click', () => {
        const library = {clips:[current], faces:studioFaces};
        download(new Blob([JSON.stringify(library, null, 2)], {type:'application/json'}),
            current.name.toLowerCase().replaceAll('_','-') + '.clip.json');
    });

    return {
        get definition() { return current; },
        get time() { return playhead; },
        updateTime,
        setPlaying,
        open() { seek(playhead); }
    };
}
