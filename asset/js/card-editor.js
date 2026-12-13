'use strict';
const editor = document.querySelector('[data-card-studio]');
if (editor) {
    const form = editor.querySelector('form');
    const preview = editor.querySelector('.card-photo');
    const picture = preview.querySelector('[data-card-photo]');
    const fileInput = form.elements.foto_kartu;
    const remove = form.elements.hapus_foto;
    const savedPhoto = picture?.getAttribute('src') || '';
    const notice = editor.querySelector('[data-unsaved]');
    const photoStatus = editor.querySelector('[data-photo-status]');
    const stickerStatus = editor.querySelector('[data-sticker-status]');
    const stickerInput = editor.querySelector('[data-sticker-input]');
    const layer = preview.querySelector('[data-sticker-layer]');
    const ids = ['orbit','comet','nova','bloom','bolt','heart','moon','wave','diamond','star'];
    let photoUrl = null;
    let stickers = [];
    try {
        const parsed = JSON.parse(stickerInput.value || '[]');
        if (Array.isArray(parsed)) stickers = parsed.filter(s => s && ids.includes(s.id) && Number.isFinite(Number(s.x)) && Number.isFinite(Number(s.y))).slice(0,10);
    } catch (_) { stickers = []; }
    const initial = snapshot();
    function snapshot() {
        return JSON.stringify([...new FormData(form)].map(([key,value]) =>
            [key, value instanceof File ? [value.name,value.size] : value]));
    }
    function setPhoto(src) {
        if (!picture) return;
        picture.hidden = !src;
        preview.classList.toggle('has-photo',Boolean(src));
        if (src) picture.src = src;
        else picture.removeAttribute('src');
    }
    function updatePreview() {
        preview.querySelector('[data-card-name]').textContent = form.elements.nama_kartu.value.trim() || 'Kartu baru';
        preview.querySelector('[data-card-issuer]').textContent = form.elements.penerbit.value.trim() || 'Penerbit';
        const digits = form.elements.digit_akhir.value.replace(/[^0-9]/g,'').slice(0,4);
        preview.querySelector('[data-card-digits]').textContent = digits ? '•• '+digits : '';
        preview.classList.toggle('finish-black',form.elements.finish.value==='black');
        preview.classList.toggle('finish-silver',form.elements.finish.value!=='black');
        preview.style.setProperty('--accent',form.elements.accent.value);
        notice.textContent = snapshot() === initial ? '' : 'Perubahan belum disimpan';
    }
    function syncStickers() {
        stickerInput.value = JSON.stringify(stickers.map(s=>({
            id:s.id,x:Math.round(s.x*100)/100,y:Math.round(s.y*100)/100
        })));
        stickerStatus.textContent = stickers.length + ' / 10 sticker terpasang. Seret untuk pindah, klik untuk hapus.';
        layer.replaceChildren();
        stickers.forEach((s,index) => {
            const el = document.createElement('button');
            el.type='button';
            el.className='foil-sticker foil-'+s.id+' sticker-placed';
            el.style.left=s.x+'%';
            el.style.top=s.y+'%';
            el.setAttribute('aria-label','Pindahkan atau hapus stiker '+s.id);
            el.title='Seret untuk pindah, klik untuk hapus';
            const shape=document.createElement('span');
            shape.className='foil-sticker-shape';
            el.append(shape);
            let start=null;
            el.addEventListener('pointerdown',e => {
                if(e.button!==0) return;
                e.preventDefault();
                start={x:e.clientX,y:e.clientY,moved:false};
                el.setPointerCapture(e.pointerId);
                el.classList.add('sticker-lifting');
            });
            el.addEventListener('pointermove',e => {
                if(!start) return;
                if(Math.hypot(e.clientX-start.x,e.clientY-start.y)>5) start.moved=true;
                if(!start.moved) return;
                const bounds=layer.getBoundingClientRect();
                s.x=Math.max(4,Math.min(96,(e.clientX-bounds.left)/bounds.width*100));
                s.y=Math.max(5,Math.min(95,(e.clientY-bounds.top)/bounds.height*100));
                el.style.left=s.x+'%';
                el.style.top=s.y+'%';
            });
            function end() {
                if(!start) return;
                const moved=start.moved;
                start=null;
                el.classList.remove('sticker-lifting');
                if(!moved) stickers.splice(index,1);
                syncStickers();
                updatePreview();
            }
            el.addEventListener('pointerup',end);
            el.addEventListener('pointercancel',()=>{start=null;el.classList.remove('sticker-lifting');syncStickers();});
            el.addEventListener('keydown',e=>{
                if(e.key==='Delete'||e.key==='Backspace'){e.preventDefault();stickers.splice(index,1);syncStickers();updatePreview();}
                else if(['ArrowUp','ArrowDown','ArrowLeft','ArrowRight'].includes(e.key)){
                    e.preventDefault();
                    const delta=e.shiftKey?5:1;
                    s.x=Math.max(4,Math.min(96,s.x+(e.key==='ArrowLeft'?-delta:e.key==='ArrowRight'?delta:0)));
                    s.y=Math.max(5,Math.min(95,s.y+(e.key==='ArrowUp'?-delta:e.key==='ArrowDown'?delta:0)));
                    syncStickers();updatePreview();
                }
            });
            layer.append(el);
        });
    }
    editor.querySelectorAll('[data-sticker-add]').forEach(button => {
        button.addEventListener('click',()=>{
            if(stickers.length>=10){stickerStatus.textContent='Maksimal 10 sticker per kartu.';return;}
            stickers.push({id:button.dataset.stickerAdd,x:50+Math.random()*16-8,y:49+Math.random()*16-8});
            syncStickers();updatePreview();
            layer.lastElementChild?.classList.add('sticker-new');
        });
    });
    fileInput?.addEventListener('change',()=>{
        if(photoUrl) URL.revokeObjectURL(photoUrl);
        photoUrl=null;
        const file=fileInput.files[0];
        photoStatus.textContent='';
        if(file&&(file.size>5*1024*1024||!['image/jpeg','image/png','image/webp'].includes(file.type))){
            fileInput.value='';photoStatus.textContent='Pilih foto JPG, PNG, atau WebP maksimal 5 MB.';
        }else if(file){if(remove)remove.checked=false;photoUrl=URL.createObjectURL(file);}
        setPhoto(photoUrl||(remove?.checked?null:savedPhoto));updatePreview();
    });
    remove?.addEventListener('change',()=>{
        if(remove.checked&&photoUrl){URL.revokeObjectURL(photoUrl);photoUrl=null;fileInput.value='';}
        setPhoto(remove.checked?null:savedPhoto);updatePreview();
    });
    form.addEventListener('input',updatePreview);
    form.addEventListener('change',updatePreview);
    form.addEventListener('submit',()=>{notice.textContent='Menyimpan kartu…';});
    window.addEventListener('beforeunload',()=>{if(photoUrl)URL.revokeObjectURL(photoUrl);});
    syncStickers();updatePreview();
}