const expressions = [
    ['neutral', 'Netral', 'M36 23 Q50 13 64 23 V77 Q50 87 36 77Z', 0],
    ['happy', 'Senang', 'M20 62 Q50 19 80 62 Q50 38 20 62Z', .75],
    ['surprised', 'Terkejut', 'M30 50 A20 36 0 1 0 70 50 A20 36 0 1 0 30 50Z', .15],
    ['sad', 'Sedih', 'M22 53 L72 36 Q75 74 54 77 Q31 79 22 53Z', -.8],
    ['sleepy', 'Mengantuk', 'M22 46 Q50 65 78 46 L76 63 Q50 82 24 63Z', -.1],
    ['squinted', 'Menyipit', 'M19 50 Q50 39 81 50 L81 60 Q50 52 19 60Z', .1],
    ['calm', 'Tenang', 'M29 47 Q50 58 71 47 L70 58 Q50 70 30 58Z', .25],
    ['inspecting', 'Mengamati', 'M33 50 A17 31 0 1 0 67 50 A17 31 0 1 0 33 50Z', 0],
    ['confused', 'Bingung', 'M27 42 L67 31 Q81 72 51 72 Q31 72 27 42Z', -.25],
    ['spark', 'Berbinar', 'M50 3 Q55 35 86 44 Q55 54 50 89 Q44 54 14 44 Q44 35 50 3Z', 1],
    ['love', 'Jatuh hati', 'M50 76 C10 51 15 18 36 22 Q46 23 50 35 Q54 23 64 22 C85 18 90 51 50 76Z', .95],
    ['laugh', 'Tertawa', 'M12 67 Q24 26 50 26 Q76 26 88 67 L78 73 Q50 36 22 73Z', 1],
    ['worried', 'Cemas', 'M35 24 Q50 14 65 33 L65 64 Q58 76 46 71 Q31 66 35 24Z M23 26 L37 9 Q42 5 44 11 L30 29Z', -.95],
    ['mischief', 'Jahil', 'M15 49 Q40 22 82 39 L79 51 Q48 43 22 64Z M38 59 Q64 48 67 59 Q66 79 53 78 Q40 77 38 59Z', .7]
];

const namespace = 'http://www.w3.org/2000/svg';
export const expressionLabels = Object.fromEntries(expressions.map(([name, label]) => [name, label]));
export const studioFaces = expressions.slice(9).map(([name, , d, smile]) => ({
    name, smile, eyes:{left:[{d}]}
}));

function faceIcon(path, smile) {
    const svg = document.createElementNS(namespace,'svg');
    svg.setAttribute('viewBox','0 0 120 104');
    svg.setAttribute('aria-hidden','true');
    const head = document.createElementNS(namespace,'rect');
    head.setAttribute('x','15'); head.setAttribute('y','10');
    head.setAttribute('width','90'); head.setAttribute('height','84');
    head.setAttribute('rx','30'); head.setAttribute('class','face-preview-head');
    svg.append(head);
    for (const transform of ['translate(29 31) scale(.36)','translate(91 31) scale(-.36 .36)']) {
        const eye = document.createElementNS(namespace,'path');
        eye.setAttribute('d',path);
        eye.setAttribute('transform',transform);
        svg.append(eye);
    }
    const mouth = document.createElementNS(namespace,'path');
    mouth.setAttribute('d','M47 72 Q60 ' + (72 + smile * 23) + ' 73 72');
    mouth.setAttribute('class','face-preview-mouth');
    svg.append(mouth);
    return svg;
}

export function setupExpressions(onChoose) {
    const dialog = document.getElementById('face-dialog');
    const currentLabel = document.getElementById('face-current');
    const gallery = document.getElementById('face-gallery');
    const open = document.getElementById('face-open');
    const [neutral] = expressions;
    const choices = [['', 'Otomatis', neutral[2], 0], ...expressions];
    const buttons = choices.map(([name, label, path, smile]) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'face-choice';
        button.setAttribute('aria-pressed', String(!name));
        button.append(faceIcon(path, smile), label);
        button.addEventListener('click', () => {
            buttons.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
            currentLabel.textContent = label;
            onChoose(name || null);
            dialog.close();
        });
        gallery.append(button);
        return button;
    });
    open.addEventListener('click', () => dialog.showModal());
}
