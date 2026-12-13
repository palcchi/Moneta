import * as T from 'three';
import {GLTFLoader} from 'three/addons/loaders/GLTFLoader.js';
import {RoomEnvironment} from 'three/addons/environments/RoomEnvironment.js';
import {canvas, loadImage, outlineSticker} from './images.js';

const W = 8.56;
const H = 5.398;
const faceZ = .039;
const clamp = T.MathUtils.clamp;
const MATERIALS = {
    silver: [0xbcc1c8, .39, .84],
    black: [0x31343a, .35, .78],
    chrome: [0xd7e0e8, .15, 1],
    iridescent: [0xb4b9c9, .29, .78],
};
const FILMS = {
    matte: [.72, 0, 0, 1],
    gloss: [.26, 0, 0, 1],
    holo: [.32, .14, 1, 1],
    chrome: [.23, .48, 0, 1],
    clear: [.21, 0, 0, .69],
};

export async function mountScene(target, urls, reduced, onFallback) {
    const gltf = await new GLTFLoader().loadAsync(urls.model);
    const body = gltf.scene.getObjectByName('CardBody');
    if (!body?.isMesh) throw new Error('Card mesh missing');
    const renderer = new T.WebGLRenderer({alpha: true, antialias: true});
    renderer.setPixelRatio(Math.min(devicePixelRatio, 1.65));
    renderer.setClearColor(0, 0);
    renderer.toneMapping = T.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.35;
    renderer.domElement.setAttribute('aria-hidden', 'true');
    target.append(renderer.domElement);
    renderer.domElement.addEventListener('webglcontextlost', event => {
        event.preventDefault();
        onFallback();
    });

    const scene = new T.Scene();
    const room = new RoomEnvironment();
    const pmrem = new T.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(room, .03).texture;
    room.dispose();
    pmrem.dispose();
    scene.environmentIntensity = 1.22;
    scene.add(new T.HemisphereLight(0xffffff, 0x5e6370, 1.5));
    const key = new T.DirectionalLight(0xffffff, 1.8);
    key.position.set(-4, 5, 8);
    scene.add(key);
    const camera = new T.PerspectiveCamera(35, 1, .1, 80);
    const card = new T.Group();
    scene.add(card);

    body.geometry.scale(100, 100, 100);
    if (!body.geometry.hasAttribute('normal')) body.geometry.computeVertexNormals();
    const metal = new T.MeshPhysicalMaterial({clearcoat: .36, clearcoatRoughness: .32});
    body.material = metal;
    card.add(body);

    const accentLight = new T.PointLight(0xb4a7f5, 16, 16, 2);
    accentLight.position.set(2, 2, 3);
    scene.add(accentLight);
    const front = canvas(1024, 646);
    const back = canvas(1024, 646);
    function artwork(surface, z, rotation) {
        const texture = new T.CanvasTexture(surface);
        texture.colorSpace = T.SRGBColorSpace;
        const face = new T.Mesh(new T.PlaneGeometry(W * .998, H * .998),
            new T.MeshBasicMaterial({map: texture, transparent: true, depthWrite: false}));
        face.position.z = z;
        face.rotation.y = rotation;
        face.renderOrder = 2;
        card.add(face);
        return texture;
    }
    const frontTexture = artwork(front, faceZ + .002, 0);
    const backTexture = artwork(back, -faceZ - .002, Math.PI);
    const mark = await loadImage(urls.mark).catch(() => null);
    let photoRequest = '';
    let photo = null;
    let profile = {};
    let visible = false;
    let active = true;
    let frame = 0;
    let last = 0;
    let flipped = false;
    let tiltX = .11;
    let tiltY = -.15;
    let vx = 0;
    let vy = 0;
    let attachment = null;
    let editing = false;
    let failed = false;
    const decals = new Map();
    const pointer = new T.Vector2();
    const ray = new T.Raycaster();
    const point = new T.Vector3();
    const plane = new T.Plane(new T.Vector3(0, 0, 1), -faceZ);
    const inverse = new T.Matrix4();

    function paint() {
        const dark = profile.finish === 'black' || photo;
        const ink = dark ? '#f4f4f6' : '#17191d';
        const context = front.getContext('2d');
        context.clearRect(0, 0, front.width, front.height);
        context.save();
        context.beginPath();
        context.roundRect(2, 2, 1020, 642, 38);
        context.clip();
        if (photo) {
            const scale = Math.max(front.width / photo.width, front.height / photo.height);
            const width = photo.width * scale;
            const height = photo.height * scale;
            context.drawImage(photo, (front.width - width) / 2, (front.height - height) / 2, width, height);
            const fade = context.createLinearGradient(0, 0, 0, front.height);
            fade.addColorStop(0, '#0009');
            fade.addColorStop(.4, '#0001');
            fade.addColorStop(1, '#000b');
            context.fillStyle = fade;
            context.fillRect(0, 0, front.width, front.height);
        }
        if (!photo && profile.accent && !dark) {
            const wash = context.createLinearGradient(0, 0, 950, 646);
            wash.addColorStop(0, profile.accent + 'e5');
            wash.addColorStop(.52, profile.accent + '73');
            wash.addColorStop(1, profile.accent + 'd0');
            context.fillStyle = wash;
            context.fillRect(0, 0, front.width, front.height);
        }
        if (mark) context.drawImage(mark, 53, 46, 85, 85);
        context.fillStyle = ink;
        context.font = '650 54px system-ui';
        context.fillText('moneta', 148, 105);
        context.font = '500 31px system-ui';
        context.textAlign = 'right';
        context.fillText(profile.issuer || '', 959, 100, 440);
        context.textAlign = 'left';
        context.font = '650 47px system-ui';
        context.fillText(profile.name || 'Kartu baru', 62, 558, 660);
        context.textAlign = 'right';
        context.font = '500 28px system-ui';
        if (profile.digits) context.fillText('•• ' + profile.digits, 963, 558);
        context.restore();
        const reverse = back.getContext('2d');
        reverse.clearRect(0, 0, back.width, back.height);
        reverse.fillStyle = '#202228';
        reverse.fillRect(0, 112, back.width, 110);
        reverse.fillStyle = profile.finish === 'black' ? '#e0e0e5' : '#17191d';
        reverse.font = '550 34px system-ui';
        reverse.fillText('moneta', 150, 560);
        if (mark) reverse.drawImage(mark, 54, 503, 80, 80);
        frontTexture.needsUpdate = backTexture.needsUpdate = true;
        request();
    }

    function resize() {
        const width = target.clientWidth;
        const height = target.clientHeight;
        if (!width || !height) return;
        camera.aspect = width / height;
        camera.position.z = Math.max(10.8, (W + 1.6) / (2 * Math.tan(T.MathUtils.degToRad(35) / 2) * camera.aspect));
        camera.updateProjectionMatrix();
        renderer.setSize(width, height, false);
        request();
    }

    function request() {
        if (active && visible && !failed && !frame && !document.hidden) frame = requestAnimationFrame(draw);
    }

    function draw(now) {
        frame = 0;
        const dt = Math.min(.032, (now - last) / 1000 || .016);
        last = now;
        const tx = reduced.matches ? 0 : tiltX;
        const ty = (flipped ? Math.PI : 0) + (reduced.matches ? 0 : tiltY);
        if (editing && !reduced.matches) {
            vx = vy = 0;
        } else if (reduced.matches) {
            card.rotation.set(tx, ty, 0);
            vx = vy = 0;
        } else {
            vx += (tx - card.rotation.x) * 112 * dt;
            vy += (ty - card.rotation.y) * 112 * dt;
            vx *= Math.exp(-16 * dt);
            vy *= Math.exp(-16 * dt);
            card.rotation.x += vx * dt;
            card.rotation.y += vy * dt;
        }
        if (!reduced.matches) {
            const phase = now / 10800;
            accentLight.position.set(Math.sin(phase) * 5, Math.cos(phase * .81) * 3, 3.3);
            scene.environmentRotation.y = Math.sin(phase * .55) * .45;
        }
        if (attachment) {
            const progress = reduced.matches ? 1 : clamp((now - attachment.start) / 740, 0, 1);
            bend(attachment.mesh, progress);
            const touch = Math.max(0, (progress - .29) / .71);
            card.position.z = -.22 * Math.exp(-touch * 6) * Math.sin(touch * 15);
            if (progress === 1) {
                card.position.z = 0;
                attachment = null;
            }
        }
        try {
            renderer.render(scene, camera);
        } catch {
            failed = true;
            onFallback();
        }
        if (!reduced.matches || attachment) request();
    }

    function bend(mesh, time) {
        const attr = mesh.geometry.attributes.position;
        const pos = mesh.userData.rest;
        const descent = 1 - T.MathUtils.smoothstep(time, 0, .35);
        for (let i = 0; i < attr.count; i++) {
            const x = pos[i * 3];
            const y = pos[i * 3 + 1];
            const across = x / mesh.geometry.parameters.width + .5;
            const down = .5 - y / mesh.geometry.parameters.height;
            const corner = .63 * across + .37 * down;
            const unpressed = 1 - T.MathUtils.smoothstep(time, .16 + .5 * corner, .36 + .57 * corner);
            const lift = 1.25 * descent + (.07 + .93 * corner ** 2) * unpressed;
            attr.setXYZ(i, x - .19 * unpressed * across, y + .14 * unpressed * down, lift);
        }
        attr.needsUpdate = true;
        mesh.geometry.computeVertexNormals();
    }

    function updateDecals(stickers, attachId) {
        for (const [id, mesh] of decals) {
            if (!stickers.some(sticker => id === sticker.id && mesh.userData.art === sticker.art)) {
                card.remove(mesh);
                mesh.geometry.dispose();
                mesh.material.map.dispose();
                mesh.material.dispose();
                mesh.userData.shadow.material.dispose();
                mesh.userData.shadow.geometry.dispose();
                mesh.userData.shadow.material.map.dispose();
                decals.delete(id);
                if (attachment?.mesh === mesh) attachment = null;
            }
        }
        stickers.forEach((sticker, index) => {
            let mesh = decals.get(sticker.id);
            if (!mesh && sticker.image) {
                const surface = outlineSticker(sticker.image, sticker.border);
                const map = new T.CanvasTexture(surface);
                map.colorSpace = T.SRGBColorSpace;
                const geometry = new T.PlaneGeometry(1, surface.height / surface.width, 24, 24);
                const material = new T.MeshPhysicalMaterial({map, transparent: true, alphaTest: .03, depthWrite: false, side: T.DoubleSide});
                mesh = new T.Mesh(geometry, material);
                const shadowCanvas = canvas(64, 64);
                const context = shadowCanvas.getContext('2d');
                const gradient = context.createRadialGradient(32, 32, 7, 32, 32, 32);
                gradient.addColorStop(0, '#0007');
                gradient.addColorStop(1, '#0000');
                context.fillStyle = gradient;
                context.fillRect(0, 0, 64, 64);
                const shadow = new T.Mesh(new T.PlaneGeometry(1.15, surface.height / surface.width * 1.15),
                    new T.MeshBasicMaterial({map: new T.CanvasTexture(shadowCanvas), transparent: true, depthWrite: false}));
                mesh.userData = {art: sticker.art, rest: geometry.attributes.position.array.slice(), shadow};
                shadow.position.z = -.022;
                mesh.add(shadow);
                card.add(mesh);
                decals.set(sticker.id, mesh);
            }
            if (!mesh) return;
            const [roughness, metalness, iridescence, opacity] = FILMS[sticker.finish] || FILMS.matte;
            Object.assign(mesh.material, {roughness, metalness, iridescence, opacity, clearcoat: sticker.finish === 'matte' ? 0 : .7});
            mesh.position.set((sticker.x - .5) * W, (.5 - sticker.y) * H, faceZ + .025 + index * .001);
            const size = sticker.size * W / Math.max(1, mesh.geometry.parameters.height);
            mesh.scale.set(size, size, Math.min(1, .35 + size * .4));
            mesh.rotation.z = -T.MathUtils.degToRad(sticker.angle);
            mesh.renderOrder = 5 + index * 2;
            mesh.userData.shadow.renderOrder = mesh.renderOrder - 1;
            if (attachId === sticker.id && !reduced.matches) {
                if (attachment) bend(attachment.mesh, 1);
                attachment = {mesh, start: performance.now()};
                bend(mesh, 0);
            }
        });
        request();
    }

    new ResizeObserver(resize).observe(target);
    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        request();
    }).observe(target);
    document.addEventListener('visibilitychange', request);
    reduced.addEventListener('change', request);
    resize();
    return {
        setProfile(next) {
            profile = next;
            const [color, roughness, metalness] = MATERIALS[next.finish] || MATERIALS.silver;
            metal.color.setHex(color);
            Object.assign(metal, {roughness, metalness, iridescence: next.finish === 'iridescent' ? .87 : 0});
            accentLight.color.set(next.accent || '#b4a7f5');
            if (photoRequest !== (next.photo || '')) {
                const url = photoRequest = next.photo || '';
                photo = null;
                if (url) loadImage(url).then(image => {
                    if (photoRequest === url) { photo = image; paint(); }
                }).catch(() => {});
            }
            paint();
        },
        setActive(value) {
            active = value;
            if (!value && frame) {
                cancelAnimationFrame(frame);
                frame = 0;
            }
            request();
        },
        flip(value) { flipped = value; request(); },
        editFacing(value) { editing = value; request(); },
        tilt(x, y) { tiltX = -.16 * y + .09; tiltY = .23 * x - .10; request(); },
        decals: updateDecals,
        position(clientX, clientY) {
            const rect = renderer.domElement.getBoundingClientRect();
            pointer.set((clientX - rect.left) / rect.width * 2 - 1, 1 - (clientY - rect.top) / rect.height * 2);
            ray.setFromCamera(pointer, camera);
            card.updateMatrixWorld();
            ray.ray.applyMatrix4(inverse.copy(card.matrixWorld).invert());
            if (!ray.ray.intersectPlane(plane, point)) return null;
            return {x: point.x / W + .5, y: .5 - point.y / H};
        },
    };
}
