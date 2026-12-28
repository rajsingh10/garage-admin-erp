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
    const video = dialog.querySelector('video'), previews = ui('previews');
    const photos = [];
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
        ui('apply').disabled = active;
        for (const key of ['upload', 'camera']) ui(key).disabled = active || photos.length >= 2;
        ui('file').multiple = photos.length === 0;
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
            video.hidden = ui('snap').hidden = false;
            await video.play();
        } catch (error) {
            if (id !== version) return;
            stopCamera();
            status('Camera unavailable. Allow camera access or choose Add photo.');
        }
    }
    const notice = ui('notice');
    async function readPhoto(photo, id) {
        const body = new FormData();
        body.append('photo', photo, 'rc.jpg');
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
    async function scan(files) {
        if (files.length + photos.length > 2) {
            return status(photos.length ? 'Choose just one more photo.' : 'Choose up to two photos, front and back of the same RC.');
        }
        const id = ++version;
        busy(true);
        const errors = [];
        for (const file of files) {
            const error = await scanPhoto(file, id);
            if (id !== version) return;
            if (error) errors.push(error);
        }
        busy(false);
        status(errors.length ? errors.join(' ') : photos.length === 2
            ? 'Both photos processed. Verify the combined details below.'
            : 'Review the details below. Add the other side if needed.');
    }
    async function scanPhoto(file, id) {
        const label = 'Photo ' + (photos.length + 1);
        status(label + ' · Preparing RC photo…');
        let bitmap, progressTimer;
        try {
            if (file && file.size > 20 * 1024 * 1024) return 'Choose an image under 20 MB.';
            const source = file ? (bitmap = await decodePhoto(file)) : video;
            if (id !== version) return;
            const w = source.videoWidth || source.width, h = source.videoHeight || source.height;
            if (!w || !h) throw new Error('No frame');
            const canvas = document.createElement('canvas');
            const scale = Math.min(1, 1800 / Math.max(w, h));
            canvas.width = w * scale;
            canvas.height = h * scale;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(source, 0, 0, canvas.width, canvas.height);
            stopCamera();
            if (bitmap && bitmap.close) bitmap.close();
            bitmap = null;
            const photo = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', 0.83));
            if (id !== version) return;
            if (!photo) throw new Error('Image encoding failed');
            const preview = new Image();
            preview.alt = 'RC ' + label;
            preview.style.cssText = 'flex:1;min-width:0;width:0;max-height:30vh;object-fit:contain';
            preview.src = URL.createObjectURL(photo);
            previews.append(preview);
            status(label + ' · Reading vehicle details…');
            progressTimer = setTimeout(() => {
                if (id === version) status(label + ' · Still reading the RC…');
            }, 7000);
            const result = await readPhoto(photo, id);
            if (id !== version) return;
            const {found, text} = result;
            if (fields.reg.value && found.reg && compact(fields.reg.value) !== found.reg) {
                return 'Different registration detected. That photo was skipped.';
            }
            photos.push(preview);
            dialog.querySelector('pre').textContent += text + '\n';
            let count = 0;
            for (const [key, value] of Object.entries(found)) {
                if (value && !fields[key].value) { fields[key].value = value; count++; }
            }
            if (!count) return label + ' added no new fields. Check the recognized text.';
        } catch {
            return label + ' could not be read. Try a clearer photo.';
        } finally {
            clearTimeout(progressTimer);
            if (bitmap && bitmap.close) bitmap.close();
            if (id === version) {
                for (const image of Array.from(previews.children)) {
                    if (!photos.includes(image)) {
                        URL.revokeObjectURL(image.src);
                        image.remove();
                    }
                }
            }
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
    ui('snap').onclick = () => { if (video.videoWidth) scan([null]); };
    ui('camera').onclick = camera;
    ui('upload').onclick = () => { ++version; stopCamera(); ui('file').click(); };
    for (const input of [ui('file'), ui('capture'), document.getElementById('rcNativeCamera'), document.getElementById('rcUpload')]) {
        input.onchange = e => {
            const files = Array.from(e.target.files);
            e.target.value = '';
            if (!files.length) return;
            if (!dialog.open) dialog.showModal();
            scan(files);
        };
    }
    ui('close').onclick = ui('cancel').onclick = () => dialog.close();
    dialog.onclose = () => {
        ++version;
        stopCamera();
        for (const image of previews.children) URL.revokeObjectURL(image.src);
        previews.textContent = '';
        photos.length = 0;
        busy(false);
        dialog.querySelector('pre').textContent = '';
        Object.values(fields).forEach(input => input.value = '');
        ui('owner').checked = false;
        status('');
    };
    document.getElementById('rcCamera').onclick = camera;
})();
