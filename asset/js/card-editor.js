'use strict';

const editor = document.querySelector('[data-card-studio]');

if (editor) {
    const preview = editor.querySelector('.card-face');
    const form = editor.querySelector('form');
    const notice = editor.querySelector('[data-unsaved]');
    const snapshot = () => JSON.stringify([...new FormData(form)]);
    const initial = snapshot();

    function markChanged() {
        notice.textContent = snapshot() === initial ? '' : 'Perubahan belum disimpan';
    }

    function updatePreview() {
        const silver = form.elements.finish.value === 'silver';
        preview.classList.toggle('finish-silver', silver);
        preview.classList.toggle('finish-black', !silver);
        const motion = Number(form.elements['material[motion]'].value);
        const style = preview.style;
        style.setProperty('--accent', form.elements.accent.value);
        style.setProperty('--accent-secondary', form.elements['material[color]'].value);
        style.setProperty('--light-angle', form.elements['material[direction]'].value + 'deg');
        style.setProperty('--reflect', Number(form.elements['material[reflection]'].value) / 100);
        style.setProperty('--metal-speed', (24 - motion * .18) + 's');
        style.setProperty('--metal-play', motion ? 'running' : 'paused');

        preview.querySelector('[data-card-name]').textContent = form.elements.nama_kartu.value.trim() || 'Kartu baru';
        preview.querySelector('[data-card-issuer]').textContent = form.elements.penerbit.value.trim() || 'Penerbit';
        const digits = form.elements.digit_akhir.value.replace(/[^0-9]/g, '').slice(0, 4);
        preview.querySelector('[data-card-digits]').textContent = digits ? '•• ' + digits : '';
    }

    form.addEventListener('input', () => {
        updatePreview();
        markChanged();
    });
    updatePreview();
    const surface = editor.querySelector('[data-sticker-surface]');
    if (surface) setupStickerStudio(editor, surface, form.elements.stickers, markChanged);
    form.addEventListener('submit', () => { notice.textContent = 'Menyimpan kartu…'; });
}

function setupStickerStudio(editor, surface, field, markChanged) {
    const inspector = editor.querySelector('[data-sticker-inspector]');
    const name = editor.querySelector('[data-selected-label]');
    const scale = editor.querySelector('[data-sticker-scale]');
    const angle = editor.querySelector('[data-sticker-angle]');
    const undo = editor.querySelector('[data-sticker-undo]');
    const redo = editor.querySelector('[data-sticker-redo]');
    const reset = editor.querySelector('[data-sticker-reset]');
    const forward = editor.querySelector('[data-sticker-forward]');
    const backward = editor.querySelector('[data-sticker-back]');
    const status = editor.querySelector('[data-sticker-status]');
    const catalog = [...editor.querySelectorAll('[data-palette]')];
    const options = new Map(catalog.map(option => [option.dataset.palette, option]));
    let items = JSON.parse(field.value);
    const initial = JSON.stringify(items);
    const history = [initial];
    let revision = 0;
    let selection = null;
    let drag = null;
    let suppressClick = false;

    const current = () => items.find(item => item.id === selection);
    const clamp = (value, min, max) => Math.round(Math.max(min, Math.min(max, value)));

    function announce(message) {
        status.textContent = message;
    }

    function applyPose(button, item) {
        button.style.setProperty('--x', item.x + '%');
        button.style.setProperty('--y', item.y + '%');
        button.style.setProperty('--sticker-scale', item.scale + '%');
        button.style.setProperty('--sticker-angle', item.angle + 'deg');
    }

    function render(focusId = null, snapId = null) {
        const fragment = document.createDocumentFragment();
        for (const item of items) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'holo-sticker' + (snapId === item.id ? ' sticker-snap' : '');
            button.dataset.sticker = item.id;
            button.setAttribute('aria-label', options.get(item.id).getAttribute('aria-label'));
            button.append(options.get(item.id).querySelector('img').cloneNode());
            applyPose(button, item);
            fragment.append(button);
        }
        surface.replaceChildren(fragment);
        select(selection);
        if (focusId) surface.querySelector('[data-sticker="' + focusId + '"]')?.focus();
    }

    function select(id) {
        selection = items.some(item => item.id === id) ? id : null;
        const item = current();
        surface.querySelectorAll('[data-sticker]').forEach(button => {
            button.setAttribute('aria-pressed', String(button.dataset.sticker === selection));
        });
        inspector.hidden = !item;
        if (!item) return;
        name.textContent = options.get(selection).getAttribute('aria-label');
        scale.value = item.scale;
        angle.value = item.angle;
        const index = items.indexOf(item);
        forward.disabled = index === items.length - 1;
        backward.disabled = index === 0;
    }

    function sync() {
        field.value = JSON.stringify(items);
        undo.disabled = revision === 0;
        redo.disabled = revision === history.length - 1;
        reset.disabled = field.value === initial;
        markChanged();
    }

    function commit() {
        const json = JSON.stringify(items);
        if (json !== history[revision]) {
            history.splice(revision + 1);
            history.push(json);
            if (history.length > 51) history.shift();
            revision = history.length - 1;
        }
        sync();
    }

    function place(id, x, y) {
        let item = items.find(sticker => sticker.id === id);
        if (!item) {
            item = {id, x: 50, y: 50, scale: 100, angle: 0};
            items.push(item);
        }
        item.x = clamp(x, 9, 91);
        item.y = clamp(y, 15, 85);
        selection = id;
        render(null, id);
        commit();
        announce(options.get(id).getAttribute('aria-label') + ' menempel pada kartu.');
    }

    studioEvents();
    render();
    sync();

    function studioEvents() {
        editor.addEventListener('pointerdown', event => {
            const element = event.target.closest('[data-sticker], [data-palette]');
            if (!element || !event.isPrimary || event.button !== 0) return;
            suppressClick = false;
            drag = {element, pointer: event.pointerId, x: event.clientX, y: event.clientY};
        });

        editor.addEventListener('pointermove', event => {
            if (!drag || drag.pointer !== event.pointerId) return;
            if (!drag.ghost && Math.hypot(event.clientX - drag.x, event.clientY - drag.y) < 6) return;
            if (!drag.ghost) {
                drag.ghost = document.createElement('span');
                drag.ghost.className = 'sticker-option sticker-ghost';
                drag.ghost.append(drag.element.querySelector('img').cloneNode());
                drag.ghost.setAttribute('aria-hidden', 'true');
                document.body.append(drag.ghost);
                drag.element.setPointerCapture(event.pointerId);
            }
            drag.ghost.style.left = event.clientX + 'px';
            drag.ghost.style.top = event.clientY + 'px';
        });

        function finishDrag(event) {
            if (!drag || event.pointerId !== drag.pointer) return;
            const {element, ghost} = drag;
            drag = null;
            if (!ghost) return;
            ghost.remove();
            suppressClick = true;
            if (event.type === 'pointercancel') return;
            const rect = surface.getBoundingClientRect();
            const x = (event.clientX - rect.left) * 100 / rect.width;
            const y = (event.clientY - rect.top) * 100 / rect.height;
            if (x >= 0 && y >= 0 && x <= 100 && y <= 100) {
                place(element.dataset.sticker || element.dataset.palette, x, y);
            }
        }
        editor.addEventListener('pointerup', finishDrag);
        editor.addEventListener('pointercancel', finishDrag);
        editor.addEventListener('click', event => {
            const element = event.target.closest('[data-sticker], [data-palette]');
            if (!element) return;
            if (suppressClick && event.detail) {
                suppressClick = false;
                return;
            }
            if (element.dataset.palette) {
                const index = catalog.indexOf(element);
                place(element.dataset.palette, 22 + (index % 5) * 14, index < 5 ? 42 : 62);
            } else {
                select(element.dataset.sticker);
            }
        });

        surface.addEventListener('keydown', event => {
            const offset = {ArrowLeft: [-2, 0], ArrowRight: [2, 0], ArrowUp: [0, -2], ArrowDown: [0, 2]}[event.key];
            const button = event.target.closest('[data-sticker]');
            if (!button || !offset) return;
            event.preventDefault();
            select(button.dataset.sticker);
            const item = current();
            item.x = clamp(item.x + offset[0], 9, 91);
            item.y = clamp(item.y + offset[1], 15, 85);
            applyPose(button, item);
            commit();
        });

        for (const [control, key] of [[scale, 'scale'], [angle, 'angle']]) {
            control.addEventListener('input', () => {
                const item = current();
                if (!item) return;
                item[key] = Number(control.value);
                applyPose(surface.querySelector('[data-sticker="' + item.id + '"]'), item);
                field.value = JSON.stringify(items);
            });
            control.addEventListener('change', commit);
        }

        function moveLayer(direction) {
            const index = items.indexOf(current());
            if (index < 0 || index + direction < 0 || index + direction >= items.length) return;
            const [item] = items.splice(index, 1);
            items.splice(index + direction, 0, item);
            render();
            commit();
        }

        forward.addEventListener('click', () => moveLayer(1));
        backward.addEventListener('click', () => moveLayer(-1));
        inspector.querySelector('[data-remove-sticker]').addEventListener('click', () => {
            const option = options.get(selection);
            items = items.filter(item => item.id !== selection);
            render();
            commit();
            option?.focus();
            announce('Stiker dilepas.');
        });
        function restore(step) {
            revision += step;
            items = JSON.parse(history[revision]);
            render();
            sync();
            announce(step < 0 ? 'Perubahan diurungkan.' : 'Perubahan diulangi.');
        }
        undo.addEventListener('click', () => restore(-1));
        redo.addEventListener('click', () => restore(1));
        reset.addEventListener('click', () => {
            items = JSON.parse(initial);
            render();
            commit();
            announce('Susunan awal dipulihkan.');
        });
    }
}
