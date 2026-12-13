import {canvas, loadImage, MAX_STICKERS, openSticker, outlineSticker, removeBackground} from './images.js';

const limits = (value, low, high) => Math.max(low, Math.min(high, value));
const sceneUrl = new URL('./scene.js', import.meta.url);
const profileFields = ['finish', 'accent', 'name', 'issuer', 'digits'];
const storageKey = 'moneta-orbital-studio-v2';
const reduced = matchMedia('(prefers-reduced-motion: reduce)');

function savedDemo() {
    try { return JSON.parse(localStorage.getItem(storageKey)); }
    catch { return null; }
}

function control(name, label, attrs) {
    return `<label>${label}<input type="range" data-field="${name}" ${attrs}></label>`;
}

class Studio {
    constructor(root) {
        this.root = root;
        this.form = root.closest('form');
        this.payload = this.form?.querySelector('[data-spatial-payload]');
        this.demo = root.hasAttribute('data-demo');
        this.editable = this.demo || Boolean(this.payload);
        this.profile = JSON.parse(root.dataset.profile || '{}');
        const previous = this.demo ? savedDemo() : null;
        Object.assign(this.profile, previous?.profile);
        this.entries = previous?.entries || JSON.parse(root.dataset.stickers || '[]');
        this.entries = this.entries.slice(0, MAX_STICKERS);
        this.undo = [];
        this.redo = [];
        this.assets = new Map();
        this.nextId = 0;
        this.selected = this.editable ? this.entries.at(-1)?.id : null;
        this.draft = null;
        this.flipped = false;
        this.stage = root.querySelector('[data-stage]');
        this.flat = root.querySelector('[data-flat]');
        this.layer = root.querySelector('[data-layer]');
        this.status = root.querySelector('[data-status]');
        this.viewport = root.querySelector('[data-viewport]');
        this.flipButton = root.querySelector('[data-flip]');
        this.flatToggle = root.querySelector('[data-flat-toggle]');
        this.flipButton.disabled = false;
        this.flipButton.addEventListener('click', () => this.flip(!this.flipped));
        this.flatToggle.disabled = true;
        this.flatToggle.addEventListener('click', () => {
            this.flip(false);
            this.setFlat(!this.root.classList.contains('spatial-flat-mode'));
        });
        this.setupPointer();
        if (this.editable) this.setupEditor();
        this.syncProfile();
        this.refresh();
        this.entries.forEach(entry => this.read(entry));
        this.startScene();
    }

    async startScene() {
        try {
            const context = canvas(1, 1).getContext('webgl2');
            if (!context) throw new Error('WebGL 2 unavailable');
            context.getExtension('WEBGL_lose_context')?.loseContext();
            const {mountScene} = await import(sceneUrl);
            this.scene = await mountScene(this.viewport, {
                model: new URL('card.glb', sceneUrl).href,
                mark: new URL('orbit.svg', sceneUrl).href,
            }, reduced, () => this.fallback());
            this.flatToggle.disabled = false;
            this.setFlat(false);
            this.syncProfile();
            this.refresh();
        } catch {
            this.fallback();
        }
    }

    fallback() {
        this.scene = null;
        this.flatToggle.disabled = true;
        this.flip(false);
        this.setFlat(true);
        this.root.querySelector('[data-mode]').textContent = 'Tampilan 2D · WebGL tidak tersedia';
    }

    setFlat(value) {
        this.root.classList.toggle('spatial-flat-mode', value);
        this.scene?.setActive(!value);
        this.root.querySelector('[data-mode]').textContent = value ? 'Tampilan 2D' : 'Tampilan 3D';
        this.flatToggle.setAttribute('aria-pressed', value);
        this.flatToggle.textContent = value ? 'Lihat 3D' : 'Lihat 2D';
        this.refresh();
    }

    flip(value) {
        this.flipped = value;
        this.stage.classList.toggle('spatial-flipped', value);
        this.flipButton.setAttribute('aria-pressed', value);
        this.flipButton.textContent = value ? 'Lihat depan' : 'Lihat belakang';
        this.scene?.flip(value);
        this.refresh();
    }

    syncProfile() {
        this.flat.dataset.finish = this.profile.finish || 'silver';
        this.flat.style.setProperty('--card-accent', this.profile.accent || '#b4a7f5');
        this.flat.querySelector('[data-card-title]').textContent = this.profile.name || 'Kartu baru';
        this.flat.querySelector('[data-card-bank]').textContent = this.profile.issuer || 'Moneta';
        this.flat.querySelector('[data-last-digits]').textContent = this.profile.digits ? '•• ' + this.profile.digits : '';
        const photo = this.flat.querySelector('[data-art-photo]');
        photo.hidden = !this.profile.photo;
        if (this.profile.photo && photo.getAttribute('src') !== this.profile.photo) photo.src = this.profile.photo;
        if (!this.profile.photo) photo.removeAttribute('src');
        this.scene?.setProfile(this.profile);
    }

    setupEditor() {
        const panel = this.root.querySelector('[data-edit-controls]');
        panel.hidden = false;
        panel.innerHTML = `
            <div class="spatial-tools-head"><h2>Stiker galeri</h2><span data-count></span></div>
            <input type="file" class="spatial-file" data-gallery accept="image/png,image/jpeg,image/webp" aria-label="Pilih gambar stiker">
            <div class="spatial-draft" data-draft hidden>
                <img data-draft-image alt="Pratinjau stiker">
                <div><label>Toleransi latar<input type="range" data-tolerance min="12" max="120" value="42"></label>
                <div class="spatial-actions"><button type="button" data-action="remove-bg">Hapus latar</button>
                <button type="button" data-action="restore">Pulihkan</button></div></div>
                <button type="button" class="spatial-primary" data-action="place">Tempel ke kartu</button>
            </div>
            <label class="spatial-select">Lapisan<select data-layer-select></select></label>
            <fieldset class="spatial-transforms" data-transforms disabled><legend>Atur stiker</legend>
                <div class="spatial-grid">
                    ${control('x', 'Posisi horizontal', 'min="5" max="95" step="1"')}
                    ${control('y', 'Posisi vertikal', 'min="5" max="95" step="1"')}
                    ${control('size', 'Ukuran', 'min="8" max="45" step="1"')}
                    ${control('angle', 'Rotasi', 'min="-180" max="180" step="1"')}
                </div>
                <div class="spatial-grid">
                    <label>Finishing<select data-field="finish"><option value="matte">Matte</option><option value="gloss">Gloss</option><option value="holo">Holografik</option><option value="chrome">Chrome</option><option value="clear">Transparan</option></select></label>
                    <label class="spatial-check"><input type="checkbox" data-field="border"> Tepi die-cut</label>
                </div>
                <div class="spatial-actions"><button type="button" data-action="up">Naikkan lapisan</button><button type="button" data-action="down">Turunkan lapisan</button><button type="button" data-action="delete">Hapus stiker</button></div>
            </fieldset>
            <div class="spatial-actions spatial-history"><button type="button" data-action="undo">Urungkan</button><button type="button" data-action="redo">Ulangi</button>
            ${this.demo ? '<button type="button" class="spatial-primary" data-action="save">Simpan di perangkat</button>' : ''}</div>`;
        this.panel = panel;
        panel.querySelector('[data-gallery]').addEventListener('change', event => {
            if (event.target.files[0]) this.import(event.target.files[0]);
            event.target.value = '';
        });
        panel.querySelector('[data-layer-select]').addEventListener('change', event => {
            this.selected = event.target.value || null;
            if (this.selected && this.flipped) this.flip(false);
            this.refresh();
        });
        panel.addEventListener('pointerdown', event => {
            if (event.target.matches('[data-field][type=range]')) this.beforeInput = this.snapshot();
        });
        panel.addEventListener('input', event => {
            const key = event.target.dataset.field;
            const entry = this.entries.find(item => item.id === this.selected);
            if (!key || !entry) return;
            event.stopPropagation();
            if (!this.beforeInput) this.beforeInput = this.snapshot();
            entry[key] = ['x', 'y', 'size'].includes(key) ? Number(event.target.value) / 100 :
                key === 'angle' ? Number(event.target.value) : key === 'border' ? event.target.checked : event.target.value;
            this.refresh(false);
        });
        panel.addEventListener('change', event => {
            if (!event.target.dataset.field || !this.beforeInput) return;
            this.record(this.beforeInput);
            this.beforeInput = null;
            this.refresh();
        });
        panel.addEventListener('click', event => {
            const action = event.target.dataset.action;
            if (action) this.action(action);
        });

        if (this.demo) {
            const fields = this.root.querySelector('[data-demo-fields]');
            fields.addEventListener('input', event => {
                if (profileFields.includes(event.target.name)) {
                    this.profile[event.target.name] = event.target.value;
                    this.syncProfile();
                }
            });
            profileFields.forEach(key => {
                if (fields.elements?.[key]) fields.elements[key].value = this.profile[key] || '';
            });
            this.root.querySelector('[data-example]')?.addEventListener('click', async () => {
                this.draft = canvas(200, 200);
                const draw = this.draft.getContext('2d');
                draw.fillStyle = '#f0e9ff';
                draw.fillRect(0, 0, 200, 200);
                draw.fillStyle = '#33304f';
                draw.beginPath();
                draw.ellipse(100, 100, 57, 76, -.7, 0, Math.PI * 2);
                draw.fill();
                draw.strokeStyle = '#dacaef';
                draw.lineWidth = 8;
                draw.beginPath();
                draw.ellipse(100, 100, 48, 32, .5, 0, Math.PI * 2);
                draw.stroke();
                draw.fillStyle = '#fff';
                draw.beginPath();
                draw.arc(136, 123, 10, 0, Math.PI * 2);
                draw.fill();
                this.previewDraft(this.draft, 'Gambar contoh siap diedit.');
            });
        }
        if (this.form) {
            const form = this.form;
            const file = form.elements.foto_kartu;
            const savedPhoto = this.profile.photo;
            let url = '';
            form.addEventListener('input', event => {
                if (!['nama_kartu', 'penerbit', 'digit_akhir', 'finish', 'accent'].includes(event.target.name)) return;
                this.profile.name = form.elements.nama_kartu.value.trim();
                this.profile.issuer = form.elements.penerbit.value.trim();
                this.profile.digits = form.elements.digit_akhir.value.replace(/\D/g, '').slice(0, 4);
                this.profile.accent = form.elements.accent.value;
                this.profile.finish = form.elements.finish.value;
                this.syncProfile();
            });
            function updatePhoto(studio) {
                if (url) URL.revokeObjectURL(url);
                url = file.files[0] ? URL.createObjectURL(file.files[0]) : '';
                studio.profile.photo = url || (form.elements.hapus_foto?.checked ? '' : savedPhoto);
                studio.syncProfile();
            }
            file.addEventListener('change', () => updatePhoto(this));
            form.elements.hapus_foto?.addEventListener('change', () => updatePhoto(this));
            const saved = JSON.stringify(this.entries);
            const initial = Array.from(new FormData(form).entries()).filter(([, value]) => typeof value === 'string');
            const status = form.querySelector('[data-save-status]');
            let submitting = false;
            const dirty = () => file.files.length || saved !== JSON.stringify(this.entries) ||
                initial.some(([key, value]) => key !== this.payload.name &&
                    String(new FormData(form).get(key) ?? '') !== value) || form.elements.hapus_foto?.checked;
            const updateDirty = () => {
                if (status && !submitting) status.textContent = dirty() ? 'Perubahan belum disimpan.' : '';
            };
            this.updateDirty = updateDirty;
            form.addEventListener('input', updateDirty);
            form.addEventListener('change', updateDirty);
            window.addEventListener('beforeunload', event => {
                if (submitting || !dirty()) return;
                event.preventDefault();
                event.returnValue = true;
            });
            form.addEventListener('submit', () => {
                submitting = true;
                this.payload.value = JSON.stringify(this.entries);
                if (status) status.textContent = 'Menyimpan kartu…';
            });
        }
    }

    async import(file) {
        this.say('Memproses gambar…');
        const token = this.importToken = Symbol();
        try {
            const image = await openSticker(file);
            if (this.importToken !== token) return;
            this.dropPosition = null;
            this.draft = image;
            this.previewDraft(image, 'Gambar siap ditempel. Kamu juga bisa menghapus latarnya.');
        } catch (error) {
            if (this.importToken === token) this.say(error instanceof DOMException ? 'Gambar gagal dibuka.' : error.message);
        }
    }

    previewDraft(image, message) {
        this.draftImage = image;
        this.panel.querySelector('[data-draft]').hidden = false;
        this.panel.querySelector('[data-draft-image]').src = image.toDataURL('image/png');
        this.say(message);
    }

    async place(position = {x: .59, y: .48}) {
        if (!this.draftImage || this.placing) return;
        if (this.entries.length >= MAX_STICKERS) return this.say('Batas enam stiker tercapai.');
        this.placing = true;
        const src = this.draftImage.toDataURL('image/png');
        try {
            const image = await loadImage(src);
            const before = this.snapshot();
            const id = globalThis.crypto?.randomUUID?.() || `draft-${Date.now()}-${++this.nextId}`;
            const entry = {id, src, x: limits(position.x, .05, .95), y: limits(position.y, .05, .95),
                size: .24, angle: 0, finish: 'matte', border: true};
            this.entries.push(entry);
            this.assets.set(src, image);
            this.selected = id;
            this.draft = this.draftImage = null;
            this.panel.querySelector('[data-draft]').hidden = true;
            this.record(before);
            if (this.flipped) this.flip(false);
            this.refresh(true, id);
            this.panel.querySelector('[data-layer-select]').focus({preventScroll: true});
            this.say('Stiker ditempel. Seret pada kartu atau gunakan pengatur posisi.');
        } finally {
            this.placing = false;
        }
    }

    action(action) {
        if (action === 'remove-bg') {
            try {
                const threshold = Number(this.panel.querySelector('[data-tolerance]').value);
                this.previewDraft(removeBackground(this.draft, threshold), 'Latar tepi dihapus.');
            } catch (error) { this.say(error.message); }
            return;
        }
        if (action === 'restore') return this.previewDraft(this.draft, 'Gambar asli dipulihkan.');
        if (action === 'place') {
            const position = this.dropPosition;
            this.dropPosition = null;
            return this.place(position || undefined);
        }
        if (action === 'save') {
            try {
                localStorage.setItem(storageKey, JSON.stringify({entries: this.entries, profile: this.profile}));
                this.say('Kartu disimpan di browser ini.');
            } catch { this.say('Penyimpanan browser penuh atau dibatasi. Kurangi jumlah stiker dan coba lagi.'); }
            return;
        }
        if (action === 'undo' || action === 'redo') {
            const source = action === 'undo' ? this.undo : this.redo;
            const destination = action === 'undo' ? this.redo : this.undo;
            if (!source.length) return;
            destination.push(this.snapshot());
            this.entries = source.pop();
            this.selected = this.entries.some(x => x.id === this.selected) ? this.selected : this.entries.at(-1)?.id;
            this.refresh();
            this.say(action === 'undo' ? 'Perubahan diurungkan.' : 'Perubahan diterapkan lagi.');
            return;
        }
        const index = this.entries.findIndex(entry => entry.id === this.selected);
        if (index < 0) return;
        const before = this.snapshot();
        if (action === 'delete') {
            this.entries.splice(index, 1);
            this.selected = this.entries[Math.max(0, index - 1)]?.id;
            this.panel.querySelector('[data-layer-select]').focus();
        }
        if (action === 'up' && index < this.entries.length - 1)
            this.entries.splice(index + 1, 0, this.entries.splice(index, 1)[0]);
        if (action === 'down' && index > 0)
            this.entries.splice(index - 1, 0, this.entries.splice(index, 1)[0]);
        this.record(before);
        this.refresh();
    }

    setupPointer() {
        let drag = null;
        const stage = this.stage;
        const where = event => {
            if (this.scene && !this.root.classList.contains('spatial-flat-mode'))
                return this.scene.position(event.clientX, event.clientY);
            const box = this.flat.getBoundingClientRect();
            return {x: (event.clientX - box.left) / box.width, y: (event.clientY - box.top) / box.height};
        };
        stage.addEventListener('dragover', event => {
            if (this.editable && event.dataTransfer.types.includes('Files')) event.preventDefault();
        });
        stage.addEventListener('drop', async event => {
            if (!this.editable || !event.dataTransfer.files.length) return;
            event.preventDefault();
            const position = where(event);
            await this.import(event.dataTransfer.files[0]);
            if (position && this.draft) {
                this.dropPosition = position;
                this.say('Gambar siap. Tekan Tempel ke kartu untuk menempatkannya di titik yang dipilih.');
            }
        });
        stage.addEventListener('pointerdown', event => {
            if (!this.editable || this.flipped || event.button !== 0) return;
            const position = where(event);
            if (!position) return;
            const picked = this.entries.findLast(entry => {
                const image = this.assets.get(entry.src);
                if (!image) return false;
                const dx = (position.x - entry.x) * 8.56;
                const dy = (position.y - entry.y) * 5.398;
                const angle = entry.angle * Math.PI / 180;
                const x = Math.cos(angle) * dx + Math.sin(angle) * dy;
                const y = -Math.sin(angle) * dx + Math.cos(angle) * dy;
                const inset = entry.border ? 16 : 0;
                const ratio = (image.height + inset) / (image.width + inset);
                const half = entry.size * 8.56 / (2 * Math.max(1, ratio));
                return Math.abs(x) <= half && Math.abs(y) <= half * ratio;
            });
            if (!picked) return;
            this.selected = picked.id;
            drag = {pointer: event.pointerId, x: position.x - picked.x, y: position.y - picked.y, before: this.snapshot()};
            this.scene?.editFacing(true);
            stage.setPointerCapture(event.pointerId);
            stage.classList.add('spatial-dragging');
            this.refresh();
        });
        stage.addEventListener('pointermove', event => {
            if (!drag) {
                const box = stage.getBoundingClientRect();
                if (event.pointerType === 'mouse' || event.buttons === 1) this.scene?.tilt((event.clientX - box.left) / box.width * 2 - 1,
                    (event.clientY - box.top) / box.height * 2 - 1);
                return;
            }
            if (drag.pointer !== event.pointerId) return;
            const position = where(event);
            const entry = this.entries.find(candidate => candidate.id === this.selected);
            if (!position || !entry) return;
            entry.x = limits(position.x - drag.x, .05, .95);
            entry.y = limits(position.y - drag.y, .05, .95);
            this.refresh(false);
        });
        const finish = event => {
            if (!drag || drag.pointer !== event.pointerId) return;
            const before = drag.before;
            drag = null;
            this.scene?.editFacing(false);
            stage.classList.remove('spatial-dragging');
            if (event.type === 'pointercancel') this.entries = before;
            else this.record(before);
            this.refresh();
        };
        stage.addEventListener('pointerup', finish);
        stage.addEventListener('pointercancel', finish);
        stage.addEventListener('pointerleave', () => this.scene?.tilt(0, 0));
    }

    snapshot() { return this.entries.map(entry => ({...entry})); }

    record(before) {
        if (JSON.stringify(before) === JSON.stringify(this.entries)) return;
        this.undo.push(before);
        if (this.undo.length > 24) this.undo.shift();
        this.redo = [];
    }

    async read(entry) {
        try {
            this.assets.set(entry.src, await loadImage(entry.src));
            this.refresh();
        } catch { this.say('Unsur gambar tidak bisa dimuat.'); }
    }

    refresh(updateControls = true, attach = null) {
        this.scene?.decals(this.entries.map(entry => ({
            ...entry, image: this.assets.get(entry.src), art: entry.src + ':' + entry.border,
        })), attach);
        const flat = this.root.classList.contains('spatial-flat-mode') || !this.scene;
        if (flat) {
            for (const node of [...this.layer.children]) {
                if (!this.entries.some(entry => entry.id === node.dataset.sticker)) node.remove();
            }
            for (const entry of this.entries) {
                const image = this.assets.get(entry.src);
                if (!image) continue;
                let node = [...this.layer.children].find(child => child.dataset.sticker === entry.id);
                if (!node) {
                    node = document.createElement('img');
                    node.dataset.sticker = entry.id;
                    node.alt = '';
                    node.draggable = false;
                }
                if (node.dataset.border !== String(entry.border)) {
                    node.src = outlineSticker(image, entry.border).toDataURL('image/png');
                    node.dataset.border = String(entry.border);
                }
                this.layer.append(node);
                node.dataset.finish = entry.finish;
                node.style.left = entry.x * 100 + '%';
                node.style.top = entry.y * 100 + '%';
                const inset = entry.border ? 16 : 0;
                const ratio = (image.height + inset) / (image.width + inset);
                node.style.width = entry.size * 100 / Math.max(1, ratio) + '%';
                node.style.transform = `translate(-50%, -50%) rotate(${entry.angle}deg)`;
                if (attach === entry.id && !reduced.matches)
                    node.animate([{scale: 1.22, opacity: .45}, {scale: 1, opacity: 1}], {duration: 290, easing: 'ease-out'});
            }
        }
        if (this.panel && updateControls) this.updateControls();
        this.updateDirty?.();
    }

    updateControls() {
        const index = this.entries.findIndex(item => item.id === this.selected);
        const entry = this.entries[index];
        const select = this.panel.querySelector('[data-layer-select]');
        this.panel.querySelector('[data-count]').textContent = this.entries.length + '/' + MAX_STICKERS;
        select.replaceChildren(new Option(this.entries.length ? 'Pilih stiker' : 'Belum ada stiker', ''));
        this.entries.forEach((item, i) => select.add(new Option(`Stiker ${i + 1}`, item.id)));
        select.value = this.selected || '';
        const transforms = this.panel.querySelector('[data-transforms]');
        transforms.hidden = transforms.disabled = !entry;
        this.panel.querySelector('[data-action=undo]').disabled = !this.undo.length;
        this.panel.querySelector('[data-action=redo]').disabled = !this.redo.length;
        if (!entry) return;
        this.panel.querySelector('[data-action=up]').disabled = index === this.entries.length - 1;
        this.panel.querySelector('[data-action=down]').disabled = index === 0;
        for (const input of this.panel.querySelectorAll('[data-field]')) {
            const key = input.dataset.field;
            if (key === 'border') input.checked = entry.border;
            else input.value = ['x', 'y', 'size'].includes(key) ? Math.round(entry[key] * 100) : entry[key];
        }
    }

    say(message) { this.status.textContent = message; }
}

document.querySelectorAll('[data-spatial]').forEach(root => new Studio(root));
