const scanner = document.querySelector('[data-scanner]');

if (scanner) {
    const status = scanner.querySelector('[data-scan-status]');
    const fileInput = scanner.querySelector('[data-qr-file]');
    const cameraButton = scanner.querySelector('[data-camera]');
    const viewfinder = scanner.querySelector('[data-viewfinder]');
    const video = viewfinder.querySelector('video');
    const output = document.querySelector('#kode');
    const payload = document.querySelector('[data-scan-payload]');
    const canvas = document.createElement('canvas');
    const context = canvas.getContext('2d', { willReadFrequently: true });
    let stream = null;
    let timer = null;
    let scanVersion = 0;

    function stopCamera() {
        clearTimeout(timer);
        if (stream) stream.getTracks().forEach(track => track.stop());
        video.srcObject = null;
        stream = null;
        viewfinder.hidden = true;
        cameraButton.disabled = false;
        scanVersion += 1;
    }

    function decode(source, width, height, maxSize) {
        const scale = Math.min(1, maxSize / Math.max(width, height));
        canvas.width = Math.max(1, Math.round(width * scale));
        canvas.height = Math.max(1, Math.round(height * scale));
        context.drawImage(source, 0, 0, canvas.width, canvas.height);
        const pixels = context.getImageData(0, 0, canvas.width, canvas.height);
        return jsQR(pixels.data, pixels.width, pixels.height, { inversionAttempts: 'attemptBoth' });
    }

    function fillCode(result) {
        if (!result || !result.data) return false;

        stopCamera();
        const bytes = new TextEncoder().encode(result.data);
        if (bytes.length > 1500) {
            status.textContent = 'Isi QR terlalu panjang untuk disimpan.';
            return true;
        }

        payload.value = btoa(String.fromCharCode(...bytes));
        output.value = result.data;
        status.textContent = 'QR terbaca. Isi nama tiket, lalu simpan.';
        return true;
    }

    output.addEventListener('input', () => { payload.value = ''; });

    fileInput.addEventListener('change', () => {
        const file = fileInput.files[0];
        fileInput.value = '';
        if (!file) return;

        stopCamera();
        const version = scanVersion;
        const image = new Image();
        const url = URL.createObjectURL(file);
        status.textContent = 'Membaca foto…';
        image.onload = () => {
            try {
                if (version !== scanVersion) return;
                const result = decode(image, image.naturalWidth, image.naturalHeight, 1500)
                    || decode(image, image.naturalWidth, image.naturalHeight, 2600);
                if (!fillCode(result)) status.textContent = 'QR belum ditemukan. Coba potong foto lebih dekat ke QR.';
            } catch (error) {
                if (version === scanVersion) status.textContent = 'Foto gagal dibaca. Pilih gambar lain atau masukkan kode secara manual.';
            } finally {
                URL.revokeObjectURL(url);
            }
        };
        image.onerror = () => {
            URL.revokeObjectURL(url);
            if (version === scanVersion) status.textContent = 'Format foto tidak bisa dibaca.';
        };
        image.src = url;
    });

    cameraButton.addEventListener('click', async () => {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            status.textContent = 'Kamera tidak tersedia di halaman ini. Pilih foto QR atau masukkan kode secara manual.';
            return;
        }

        const version = ++scanVersion;
        cameraButton.disabled = true;
        status.textContent = 'Meminta akses kamera…';
        try {
            const camera = await navigator.mediaDevices.getUserMedia({
                audio: false,
                video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 } }
            });
            if (version !== scanVersion) {
                camera.getTracks().forEach(track => track.stop());
                return;
            }

            stream = camera;
            video.srcObject = stream;
            viewfinder.hidden = false;
            await video.play();
            if (version !== scanVersion) return;
            status.textContent = 'Arahkan kamera ke QR tiket.';
            const scanFrame = () => {
                if (version !== scanVersion) return;
                try {
                    if (video.videoWidth && fillCode(decode(video, video.videoWidth, video.videoHeight, 850))) return;
                    timer = setTimeout(scanFrame, 180);
                } catch (error) {
                    stopCamera();
                    status.textContent = 'Pemindaian kamera terhenti. Coba pilih foto QR.';
                }
            };
            scanFrame();
        } catch (error) {
            if (version === scanVersion) {
                stopCamera();
                status.textContent = 'Kamera tidak bisa dibuka. Coba pilih foto QR.';
            }
        }
    });

    scanner.querySelector('[data-stop-camera]').addEventListener('click', () => {
        stopCamera();
        status.textContent = 'Kamera ditutup.';
    });
    window.addEventListener('pagehide', stopCamera);
}
