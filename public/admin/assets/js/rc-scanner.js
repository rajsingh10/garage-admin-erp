(() => {
    'use strict';
    const dialog = document.querySelector('#rcReview');
    if (!dialog) return;
    if (!dialog.showModal) {
        dialog.hidden = true;
        Object.assign(dialog.style, {position: 'fixed', top: '5vh', left: '3vw', zIndex: 10000,
            background: 'white', overflow: 'auto', boxShadow: '0 0 0 100vmax #0008'});
        dialog.showModal = () => { dialog.open = true; dialog.hidden = false; };
        dialog.close = () => { dialog.open = false; dialog.hidden = true; dialog.onclose(); };
    }
    const ui = name => dialog.querySelector('[data-rc="' + name + '"]');
    const video = dialog.querySelector('video'), preview = dialog.querySelector('img');
    const status = text => ui('status').textContent = text;
    const fields = {};
    for (const [name, title] of Object.entries({
        reg: 'Vehicle No', model: 'Model/Make', chassis: 'Chassis No', engine: 'Engine No',
        owner: 'Owner name', address: 'Address'
    })) {
        const label = document.createElement('label');
        label.className = 'col-sm-6 small';
        label.textContent = title;
        const input = fields[name] = document.createElement(name === 'address' ? 'textarea' : 'input');
        input.className = 'form-control';
        input.autocomplete = 'off';
        input.placeholder = 'Check or enter manually';
        label.append(input);
        ui('fields').append(label);
    }

    const compact = s => s.toUpperCase().replace(/[\s-]/g, '');
    const plate = /\b(?:[A-Z]{2}[\s-]*\d{1,2}[\s-]*[A-Z]{0,3}[\s-]*\d{4}|\d{2}[\s-]*BH[\s-]*\d{4}[\s-]*[A-Z]{1,2})\b/i;
    let stream, version = 0;
    function stopCamera() {
        if (stream) stream.getTracks().forEach(t => t.stop());
        stream = video.srcObject = null;
        video.hidden = ui('snap').hidden = true;
    }
    function busy(active) {
        for (const key of ['apply', 'upload', 'camera']) ui(key).disabled = active;
    }
    async function camera() {
        stopCamera();
        const id = ++version;
        // Launch native rear-camera capture during the tap, before opening review.
        if (('capture' in ui('capture') && navigator.maxTouchPoints > 0)
            || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            return ui('capture').click();
        }
        if (!dialog.open) dialog.showModal();
        status('Allow camera access, then place the whole RC in the frame.');
        try {
            const source = await navigator.mediaDevices.getUserMedia({video: {
                facingMode: {ideal: 'environment'}, width: {ideal: 1920}, height: {ideal: 1080}
            }});
            if (id !== version || !dialog.open) return source.getTracks().forEach(t => t.stop());
            stream = video.srcObject = source;
            preview.hidden = true;
            video.hidden = ui('snap').hidden = false;
            await video.play();
        } catch (error) {
            if (id !== version) return;
            stopCamera();
            status('Camera unavailable. Allow camera access or choose Add photo.');
        }
    }
    const notice = ui('notice');
    async function readPhoto(canvas, id) {
        const body = new FormData();
        body.append('photo', await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', 0.88)), 'rc.jpg');
        if (id !== version) return;
        const response = await fetch(notice.dataset.url, {
            method: 'POST', body, headers: {'X-CSRF-TOKEN': notice.dataset.token, Accept: 'application/json'}
        });
        if (!response.ok) throw new Error('Scan failed');
        const found = await response.json();
        found.reg = compact(found.reg);
        return {found, text: Object.entries(found).map(([k, v]) => k + ': ' + v).join('\n')};
    }
    async function decodePhoto(file) {
        if (window.createImageBitmap) {
            try { return await createImageBitmap(file); } catch { /* Try the browser image decoder. */ }
        }
        const url = URL.createObjectURL(file);
        try {
            return await new Promise((resolve, reject) => {
                const image = new Image();
                image.onload = () => resolve(image);
                image.onerror = reject;
                image.src = url;
            });
        } finally {
            URL.revokeObjectURL(url);
        }
    }
    async function scan(file) {
        const id = ++version;
        busy(true);
        status('Reading RC…');
        let bitmap;
        try {
            if (file && file.size > 20 * 1024 * 1024) return status('Choose an image under 20 MB.');
            const source = file ? (bitmap = await decodePhoto(file)) : video;
            if (id !== version) return;
            const w = source.videoWidth || source.width, h = source.videoHeight || source.height;
            if (!w || !h) throw new Error('No frame');
            const canvas = document.createElement('canvas');
            const scale = Math.min(2, 2200 / Math.max(w, h));
            canvas.width = w * scale;
            canvas.height = h * scale;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(source, 0, 0, canvas.width, canvas.height);
            stopCamera();
            preview.src = canvas.toDataURL('image/jpeg', 0.88);
            preview.hidden = false;
            const result = await readPhoto(canvas, id);
            if (id !== version) return;
            const {found, text} = result;
            if (fields.reg.value && found.reg && compact(fields.reg.value) !== found.reg) {
                return status('Different registration detected. Check the photo or start a new scan.');
            }
            dialog.querySelector('pre').textContent += text + '\n';
            let count = 0;
            for (const [key, value] of Object.entries(found)) {
                if (value && !fields[key].value) { fields[key].value = value; count++; }
            }
            status(count ? 'Review the details below. Add the other side for missing fields.' :
                'No new fields found. Try a closer, well-lit photo or review the recognized text.');
        } catch {
            if (id === version) status('Could not read the RC. Try a clearer photo or enter the details manually.');
        } finally {
            if (bitmap && bitmap.close) bitmap.close();
            if (id === version) busy(false);
        }
    }

    function select(id, text) {
        const el = document.getElementById(id);
        const match = [...el.options].find(o => o.value && o.text.trim().toUpperCase() === text.toUpperCase()
            && (id !== 'customer' || o.value === text));
        if (!match) el.add(new Option(text, text));
        el.value = match ? match.value : text;
        if (window.jQuery) window.jQuery(el).trigger('change.select2');
    }
    ui('apply').onclick = () => {
        const values = Object.fromEntries(Object.entries(fields).map(([key, input]) => [key, input.value.trim()]));
        const vehicle = document.getElementById('vehicle_number');
        const current = vehicle.value;
        const reg = compact(values.reg || current);
        if (!reg || (reg.match(plate) || [])[0] !== reg) return status('Check the vehicle registration number before applying.');
        if (current && compact(current) !== reg) return status('Vehicle number differs from this Job Card. Select the correct vehicle first.');
        for (const key of ['chassis', 'engine']) {
            if (values[key] && (!/^[A-Z0-9-]{6,25}$/i.test(values[key]) || /XXX/i.test(values[key]))) {
                return status('Check the ' + key + ' number or clear it if masked.');
            }
        }
        const owner = ui('owner').checked;
        if (owner && (!values.owner || /^\d+$/.test(values.owner))) return status('Check the owner name.');
        if (owner && document.getElementById('customer').value) return status('A customer is already selected. Uncheck the owner option to keep them.');
        if (values.model && /^\d+$/.test(values.model)) return status('Include the make with a numeric model.');
        if (!current) select('vehicle_number', reg);
        if (values.model && !document.getElementById('model_make').value) select('model_make', values.model);
        for (const key of ['chassis', 'engine']) {
            const input = document.getElementById(key + '_no');
            if (!input.value) input.value = values[key].toUpperCase();
        }
        if (owner) {
            select('customer', values.owner);
            const address = document.querySelector('textarea[name="address"]');
            if (!address.value && !address.readOnly) address.value = values.address;
        }
        vehicle.dispatchEvent(new Event('rc:applied'));
        dialog.close();
    };
    ui('snap').onclick = () => { if (video.videoWidth) scan(); };
    ui('camera').onclick = camera;
    ui('upload').onclick = () => { ++version; stopCamera(); ui('file').click(); };
    for (const input of [ui('file'), ui('capture'), document.getElementById('rcNativeCamera'), document.getElementById('rcUpload')]) {
        input.onchange = e => {
            const file = e.target.files[0];
            e.target.value = '';
            if (!file) return;
            if (!dialog.open) dialog.showModal();
            scan(file);
        };
    }
    ui('close').onclick = ui('cancel').onclick = () => dialog.close();
    dialog.onclose = () => {
        ++version;
        stopCamera();
        busy(false);
        preview.removeAttribute('src');
        preview.hidden = true;
        dialog.querySelector('pre').textContent = '';
        Object.values(fields).forEach(input => input.value = '');
        ui('owner').checked = false;
        status('');
    };
    document.getElementById('rcCamera').onclick = camera;
})();
