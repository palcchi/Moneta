export const MAX_STICKERS = 6;
export const FINISHES = ['matte', 'gloss', 'holo', 'chrome', 'clear'];

export function canvas(width, height) {
    const surface = document.createElement('canvas');
    surface.width = width;
    surface.height = height;
    return surface;
}

export async function openSticker(file) {
    if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) {
        throw new Error('Pilih PNG, JPG, atau WebP hingga 5 MB.');
    }
    const bitmap = await createImageBitmap(file);
    try {
        if (bitmap.width * bitmap.height > 16000000) throw new Error('Pilih gambar hingga 16 megapiksel.');
        const scale = Math.min(1, 256 / Math.max(bitmap.width, bitmap.height));
        const surface = canvas(Math.max(1, Math.round(bitmap.width * scale)), Math.max(1, Math.round(bitmap.height * scale)));
        surface.getContext('2d').drawImage(bitmap, 0, 0, surface.width, surface.height);
        return surface;
    } finally {
        bitmap.close();
    }
}

// Color matching only propagates inward from the edges. Interior regions stay intact.
export function removeBackground(source, tolerance) {
    const {width, height} = source;
    const result = canvas(width, height);
    const context = result.getContext('2d');
    context.drawImage(source, 0, 0);
    const pixels = context.getImageData(0, 0, width, height);
    const rgba = pixels.data;
    const corners = [0, width - 1, width * (height - 1), width * height - 1].map(index =>
        Array.from(rgba.subarray(index * 4, index * 4 + 4)));
    const similar = (a, b) => Math.hypot(a[0] - b[0], a[1] - b[1], a[2] - b[2]) <= tolerance;
    const sample = corners.find(candidate => candidate[3] > 230 &&
        corners.filter(other => other[3] > 230 && similar(candidate, other)).length >= 3);
    if (!sample) throw new Error('Warna latar terlalu bervariasi. Pertahankan gambar asli atau pilih PNG transparan.');
    const visited = new Uint8Array(width * height);
    const queue = new Int32Array(width * height);
    let head = 0;
    let tail = 0;
    let removed = 0;
    const visit = index => {
        if (visited[index]) return;
        visited[index] = 1;
        const offset = index * 4;
        if (rgba[offset + 3] && !similar(sample, rgba.subarray(offset, offset + 3))) return;
        if (rgba[offset + 3]) removed++;
        rgba[offset + 3] = 0;
        queue[tail++] = index;
    };
    for (let x = 0; x < width; x++) { visit(x); visit((height - 1) * width + x); }
    for (let y = 0; y < height; y++) { visit(y * width); visit(y * width + width - 1); }
    while (head < tail) {
        const index = queue[head++];
        if (index % width) visit(index - 1);
        if (index % width < width - 1) visit(index + 1);
        if (index >= width) visit(index - width);
        if (index < width * (height - 1)) visit(index + width);
    }
    if (!removed || removed > width * height * .96) throw new Error('Subjek belum bisa dipisahkan. Coba toleransi lain atau pakai foto asli.');
    context.putImageData(pixels, 0, 0);
    return result;
}

export function outlineSticker(image, border) {
    const padding = border ? 8 : 0;
    const surface = canvas(image.width + padding * 2, image.height + padding * 2);
    const context = surface.getContext('2d');
    context.imageSmoothingEnabled = true;
    if (border) {
        const mask = canvas(image.width, image.height);
        const brush = mask.getContext('2d');
        brush.drawImage(image, 0, 0);
        brush.globalCompositeOperation = 'source-in';
        brush.fillStyle = '#fff';
        brush.fillRect(0, 0, mask.width, mask.height);
        for (let step = 0; step < 32; step++) {
            const angle = step / 32 * Math.PI * 2;
            context.drawImage(mask, padding + Math.cos(angle) * 6, padding + Math.sin(angle) * 6);
        }
    }
    context.drawImage(image, padding, padding);
    return surface;
}

export function loadImage(url) {
    return new Promise((resolve, reject) => {
        const image = new Image();
        image.onload = () => resolve(image);
        image.onerror = reject;
        image.src = url;
    });
}
