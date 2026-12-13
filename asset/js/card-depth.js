'use strict';

const spatialPointer = window.matchMedia('(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)');
const clampTilt = value => Math.max(-1, Math.min(1, value));

const attached = new WeakSet();
function refreshDepth() {
    document.querySelectorAll('.card-open, .card-detail, .studio-preview').forEach(attachDepth);
}

function attachDepth(surface) {
    if (attached.has(surface)) return;
    attached.add(surface);
    const card = surface.querySelector('.card-photo');
    if (!card) return;
    let frame = 0;

    function resetTilt() {
        cancelAnimationFrame(frame);
        frame = 0;
        card.style.removeProperty('--tilt-x');
        card.style.removeProperty('--tilt-y');
        card.classList.remove('is-tilting');
    }

    surface.addEventListener('pointermove', event => {
        if (!spatialPointer.matches || event.buttons || !event.target.closest('.card-photo, .card-open')) return;
        if (frame) return;
        frame = requestAnimationFrame(() => {
            frame = 0;
            const rect = card.getBoundingClientRect();
            const x = clampTilt((event.clientX - rect.left) * 2 / rect.width - 1);
            const y = clampTilt((event.clientY - rect.top) * 2 / rect.height - 1);
            card.style.setProperty('--tilt-x', (-y * 6).toFixed(2) + 'deg');
            card.style.setProperty('--tilt-y', (x * 8).toFixed(2) + 'deg');
            card.classList.add('is-tilting');
        });
    });
    surface.addEventListener('pointerleave', resetTilt);
    surface.addEventListener('pointerdown', resetTilt);
    surface.addEventListener('pointerout', event => {
        if (!card.contains(event.relatedTarget) && !surface.matches('.card-open')) resetTilt();
    });
}
document.addEventListener('moneta:render', refreshDepth);
refreshDepth();
