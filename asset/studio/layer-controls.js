const views = {
    front:{rotation:[0,0,0], plane:['x','y']},
    side:{rotation:[0,90,0], plane:['z','y']},
    top:{rotation:[-90,0,0], plane:['x','z']}
};

function clampPosition(value) {
    return Math.max(-180, Math.min(180, Math.round(value)));
}

export function setupLayerControls({stage, preview, currentPart, onUpdate, onView}) {
    const tools = document.getElementById('construction-tools');
    const toggle = document.getElementById('layer-move');
    const viewButtons = [...tools.querySelectorAll('[data-layer-view]')];
    const handles = [...tools.querySelectorAll('[data-layer-axis]')];
    let view = 'front';
    let enabled = false;
    let drag = null;

    function sync() {
        const part = currentPart();
        if (!part && enabled) setEnabled(false);
        if (!part) return;
        for (const handle of handles) handle.querySelector('span').textContent = part[handle.dataset.layerAxis];
    }

    function setEnabled(value) {
        const next = Boolean(value && currentPart());
        if (enabled === next) {
            sync();
            return;
        }
        enabled = next;
        drag = null;
        stage.classList.toggle('construction-active', enabled);
        tools.hidden = !enabled;
        toggle.setAttribute('aria-pressed', String(enabled));
        onView(enabled ? views[view].rotation : null);
        sync();
    }

    function begin(event) {
        if (!enabled || drag || !event.isPrimary || event.button !== 0) return;
        const part = currentPart();
        const handle = event.target.closest('[data-layer-axis]');
        if (!handle && event.target.closest('button, input, select, .construction-tools')) return;
        const target = handle || stage;
        const scale = 300 / Math.max(1, preview.getBoundingClientRect().width * 0.86);
        drag = {handle, pointer:event.pointerId, target, x:event.clientX, y:event.clientY, scale,
            initial:{x:part.x, y:part.y, z:part.z}};
        target.setPointerCapture(event.pointerId);
        event.preventDefault();
    }

    function move(event) {
        if (!drag || event.pointerId !== drag.pointer) return;
        const dx = (event.clientX - drag.x) * drag.scale;
        const dy = (event.clientY - drag.y) * drag.scale;
        const [horizontal, vertical] = views[view].plane;
        const axis = drag.handle?.dataset.layerAxis;
        const delta = axis ? {[axis]:axis === 'y' ? dy : dx} : {[horizontal]:dx,[vertical]:dy};
        const part = currentPart();
        const values = Object.entries(delta).map(([key, distance]) =>
            [key,clampPosition(drag.initial[key] + distance)]).filter(([key, value]) => part[key] !== value);
        if (values.length) onUpdate(Object.fromEntries(values));
    }

    function finish(event) {
        if (!drag || drag.pointer !== event.pointerId) return;
        if (event.type === 'pointercancel') onUpdate(drag.initial);
        const {target, pointer} = drag;
        drag = null;
        if (target.hasPointerCapture(pointer)) target.releasePointerCapture(pointer);
    }

    for (const button of viewButtons) {
        button.addEventListener('click', () => {
            view = button.dataset.layerView;
            viewButtons.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
            onView(views[view].rotation);
        });
    }
    for (const handle of handles) {
        handle.addEventListener('keydown', event => {
            const direction = {ArrowLeft:-1, ArrowUp:-1, ArrowDown:1, ArrowRight:1}[event.key];
            if (!direction) return;
            event.preventDefault();
            const axis = handle.dataset.layerAxis;
            onUpdate({[axis]:clampPosition(currentPart()[axis] + direction * (event.shiftKey ? 10 : 1))});
        });
    }
    toggle.addEventListener('click', () => setEnabled(!enabled));
    for (const target of [stage, tools]) {
        target.addEventListener('pointerdown', begin);
        target.addEventListener('pointermove', move);
        target.addEventListener('pointerup', finish);
        target.addEventListener('pointercancel', finish);
    }
    return {setEnabled, sync};
}
