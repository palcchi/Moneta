import {createAvatar} from './avatar.js?v=12';

const originals = [
    ['moneta-neutral','Netral','M31 29 Q31 12 50 12 Q69 12 69 29 L69 74 Q69 89 50 89 Q31 89 31 74Z',0],
    ['moneta-happy','Senang','M12 65 C22 42 33 31 50 31 C67 31 78 42 88 65 Q91 74 82 77 Q76 79 72 73 C59 52 41 52 28 73 Q24 79 18 77 Q9 74 12 65Z',.84],
    ['moneta-surprised','Terkejut','M50 8 C69 8 77 27 76 48 C75 73 64 90 50 90 C36 90 25 73 24 48 C23 27 31 8 50 8Z',.12],
    ['moneta-sad','Sedih','M26 36 Q42 43 67 28 Q75 27 76 36 Q76 61 61 75 C50 85 30 78 25 66 Q20 52 26 36Z',-.88],
    ['moneta-sleepy','Mengantuk','M15 47 C34 63 63 63 84 47 Q92 47 89 58 C71 84 30 84 12 58 Q9 47 15 47Z',-.2],
    ['moneta-focus','Menyipit','M16 43 Q43 34 82 48 Q89 51 87 57 Q85 62 79 61 Q43 50 18 59 Q12 60 10 53 Q9 46 16 43Z',.06],
    ['moneta-calm','Tenang','M24 45 Q32 42 39 46 Q50 53 61 46 Q68 42 76 45 Q82 49 76 56 Q50 79 24 56 Q18 49 24 45Z',.4],
    ['moneta-curious','Mengamati','M50 13 C67 13 75 29 74 49 C73 74 64 87 50 87 C36 87 27 74 26 49 C25 29 33 13 50 13Z',.19,
        'M32 33 Q46 24 59 30 C73 36 75 56 67 68 Q58 84 45 75 Q31 66 27 48 Q25 36 32 33Z'],
    ['moneta-confused','Bingung','M28 36 Q35 29 52 29 Q69 30 70 47 Q72 65 58 69 Q41 76 31 63 Q24 50 28 36Z',-.35,
        'M32 22 Q48 15 62 30 Q73 41 68 62 Q64 81 51 83 Q34 81 29 63 Q23 37 32 22Z']
];
export const legacyFaceNames={
    neutral:'moneta-neutral', happy:'moneta-happy', surprised:'moneta-surprised', sad:'moneta-sad',
    sleepy:'moneta-sleepy', squinted:'moneta-focus', calm:'moneta-calm', inspecting:'moneta-curious', confused:'moneta-confused'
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

const nativeLabels = Object.fromEntries(originals.map(([name,label])=>[name,label]));
const extraLabels = Object.fromEntries(extras.map(([name, label]) => [name, label]));
export const expressionLabels = {...nativeLabels, ...extraLabels};
export const studioFaces = [...originals,...extras].map(([name, , d, smile, right]) => ({
    name, smile, eyes:{left:[{d}], ...(right ? {right:[{d:right}]} : {})}
}));

// Times are in seconds. Positive rise moves up, and negative squash compresses the avatar.
export const expressionMotion = Object.fromEntries(Object.entries({
    'moneta-neutral':[3.9,.055,.008,.025,.035,1], 'moneta-happy':[1.75,.17,.04,.12,.13,1],
    'moneta-surprised':[2.3,.19,0,.21,.24,1], 'moneta-sad':[4.6,-.11,.025,-.11,-.17,1],
    'moneta-sleepy':[5.4,-.16,.038,-.13,-.26,1], 'moneta-focus':[2.8,.025,.045,-.06,-.2,1],
    'moneta-calm':[4.8,.082,.025,.04,.02,1], 'moneta-curious':[3.25,.025,.16,.03,.09,1],
    'moneta-confused':[2.55,.06,.135,-.06,.1,1], spark:[1.65,.17,.055,.13,.32,2],
    love:[2.85,.095,.06,.12,.22,2], laugh:[1.45,.16,.035,-.14,-.12,3],
    worried:[1.15,.032,.09,-.07,.14,3], mischief:[2.45,.065,.115,.07,.16,2],
    wink:[2.1,.08,.085,-.08,.15,1], dizzy:[2.55,.07,.19,-.065,.14,2]
}).map(([name,[cycle,rise,sway,squash,eyes,beats]]) => [name,{cycle,rise,sway,squash,eyes,beats}]));


function expressionPreview(character, name) {
    const preview = document.createElement('span');
    preview.className = 'face-thumbnail';
    preview.setAttribute('aria-hidden','true');
    const controller = createAvatar(preview, {character, size:'100%', paused:true, library:{faces:studioFaces}});
    controller.setFace(name || 'moneta-neutral');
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
    let signature = JSON.stringify(character);
    let avatar = character;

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
            button.append(expressionPreview(avatar, name), label);
            button.addEventListener('click', () => {
                active = name || null;
                buttons.forEach(item => item.button.setAttribute('aria-pressed', String(item.button === button)));
                currentLabel.textContent = label;
                onChoose(active);
            });
            buttons.push({button,name});
            container.append(button);
        }
    }

    addChoices(gallery, [['', 'Otomatis'], ...Object.entries(nativeLabels)]);
    extrasDisclosure.addEventListener('toggle', () => {
        if (extrasDisclosure.open && !extrasGallery.childElementCount) {
            addChoices(extrasGallery, Object.entries(extraLabels));
        }
    });
    return function updatePreview(next) {
        const nextSignature = JSON.stringify(next);
        if (nextSignature === signature) return;
        signature = nextSignature;
        avatar = next;
        for (const {button,name} of buttons) {
            const icon = button.querySelector('.face-thumbnail');
            icon.replaceWith(expressionPreview(avatar,name));
        }
    };
}
