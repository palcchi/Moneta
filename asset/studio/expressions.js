import {createAvatar} from './vendor/avatar-runtime.js?v=7';

const nativeLabels = {
    neutral:'Netral', happy:'Senang', surprised:'Terkejut', sad:'Sedih',
    sleepy:'Mengantuk', squinted:'Menyipit', calm:'Tenang',
    inspecting:'Mengamati', confused:'Bingung'
};
const extras = [
    ['spark', 'Berbinar', 'M50 3 Q55 35 86 44 Q55 54 50 89 Q44 54 14 44 Q44 35 50 3Z', 1],
    ['love', 'Jatuh hati', 'M50 76 C10 51 15 18 36 22 Q46 23 50 35 Q54 23 64 22 C85 18 90 51 50 76Z', .95],
    ['laugh', 'Tertawa', 'M12 67 Q24 26 50 26 Q76 26 88 67 L78 73 Q50 36 22 73Z', 1],
    ['worried', 'Cemas', 'M35 24 Q50 14 65 33 L65 64 Q58 76 46 71 Q31 66 35 24Z', -.95],
    ['mischief', 'Jahil', 'M18 53 Q43 25 82 36 Q78 52 65 59 Q55 73 42 72 Q28 70 18 53Z', .7],
    ['wink', 'Kedip sebelah', 'M18 62 Q49 25 82 56 L78 68 Q50 46 23 74Z', .68,
        'M33 51 A17 29 0 1 0 67 51 A17 29 0 1 0 33 51Z'],
    ['dizzy', 'Pusing', 'M50 18 C22 18 15 43 24 62 C32 79 60 81 71 62 C80 48 71 29 55 31 C41 32 34 46 42 56 C48 64 60 60 60 52 L50 49 C50 48 51 44 55 44 C62 43 65 53 61 59 C54 70 39 65 36 56 C30 45 37 30 50 30Z', -.26]
];

const extraLabels = Object.fromEntries(extras.map(([name, label]) => [name, label]));
export const expressionLabels = {...nativeLabels, ...extraLabels};
export const studioFaces = extras.map(([name, , d, smile, right]) => ({
    name, smile, eyes:{left:[{d}], ...(right ? {right:[{d:right}]} : {})}
}));

// Times are in seconds. Positive rise moves up, and negative squash compresses the avatar.
export const expressionMotion = Object.fromEntries(Object.entries({
    neutral:[3.9,.055,.008,.025,.035,1], happy:[1.75,.17,.04,.12,.13,1],
    surprised:[2.3,.19,0,.21,.24,1], sad:[4.6,-.11,.025,-.11,-.17,1],
    sleepy:[5.4,-.16,.038,-.13,-.26,1], squinted:[2.8,.025,.045,-.06,-.2,1],
    calm:[4.8,.082,.025,.04,.02,1], inspecting:[3.25,.025,.16,.03,.09,1],
    confused:[2.55,.06,.135,-.06,.1,1], spark:[1.65,.17,.055,.13,.32,2],
    love:[2.85,.095,.06,.12,.22,2], laugh:[1.45,.16,.035,-.14,-.12,3],
    worried:[1.15,.032,.09,-.07,.14,3], mischief:[2.45,.065,.115,.07,.16,2],
    wink:[2.1,.08,.085,-.08,.15,1], dizzy:[2.55,.07,.19,-.065,.14,2]
}).map(([name,[cycle,rise,sway,squash,eyes,beats]]) => [name,{cycle,rise,sway,squash,eyes,beats}]));


function expressionPreview(character, name) {
    const preview = document.createElement('span');
    preview.className = 'face-thumbnail';
    preview.setAttribute('aria-hidden','true');
    const controller = createAvatar(preview, {character, size:'100%', paused:true, library:{faces:studioFaces}});
    controller.setFace(name || 'neutral');
    controller.setConstructionView([0,0,0]);
    const svg = preview.querySelector('svg').cloneNode(true);
    controller.destroy();
    preview.append(svg);
    return preview;
}

export function setupExpressions(character, onChoose) {
    const currentLabel = document.getElementById('face-current');
    const gallery = document.getElementById('face-gallery');
    const extrasGallery = document.getElementById('face-gallery-extras');
    const extrasDisclosure = document.getElementById('face-extras');
    const buttons = [];
    let active = null;

    function addChoices(container, choices) {
        for (const [name, label] of choices) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'face-choice';
            button.setAttribute('aria-pressed', String((name || null) === active));
            const motion = expressionMotion[name];
            if (motion) {
                button.style.setProperty('--face-period', motion.cycle + 's');
                button.style.setProperty('--face-rise', -motion.rise * 25 + 'px');
                button.style.setProperty('--face-sway', motion.sway * 22 + 'px');
                button.style.setProperty('--face-stretch', 1 + motion.squash * 0.52);
            }
            button.append(expressionPreview(character, name), label);
            button.addEventListener('click', () => {
                active = name || null;
                buttons.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
                currentLabel.textContent = label;
                onChoose(active);
            });
            buttons.push(button);
            container.append(button);
        }
    }

    addChoices(gallery, [['', 'Otomatis'], ...Object.entries(nativeLabels)]);
    extrasDisclosure.addEventListener('toggle', () => {
        if (extrasDisclosure.open && !extrasGallery.childElementCount) {
            addChoices(extrasGallery, Object.entries(extraLabels));
        }
    });
}
