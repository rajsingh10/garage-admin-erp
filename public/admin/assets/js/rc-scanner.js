(() => {
    'use strict';
    const dialog = document.querySelector('#rcReview');
    if (!dialog) return;
    const base = new URL('../rc-ocr/', document.currentScript.src).href;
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
    function parse(text) {
        const lines = text.split(/\r?\n/).map(s => s.trim()).filter(Boolean);
        // OCR commonly reads a zero as O in the numeric district code.
        const plateText = text.toUpperCase().replace(/\b([A-Z]{2}[ -]*)O(?=\d[A-Z -]{0,5}\d{4}\b)/g, '$10');
        const result = {reg: compact(plateText.match(plate)?.[0] || '')};
        const labels = {
            chassis: /\b(?:chass?is|chasis|vin)\b/i,
            engine: /\b(?:engine(?:\s*\/\s*motor)?|eng\.?|motor)\s*(?:no\.?|number|#|:)/i,
            model: /\b(?:maker['’]?s?\s*(?:class(?:ification)?|model)|(?:make\s*\/\s*)?model(?:\s*name)?)\b/i,
            owner: /\b(?:registered\s+)?owner['’]?s?\s*name\b/i,
            address: /\b(?:(?:present|permanent|current)\s+)?address\b/i
        };
        const boundary = /\b(?:chassis|engine|fuel|colour|color|registration|regn|owner|maker|model|date|financier|address|signature|seating|validity|father|vehicle class|month|cubic|wheel|body type|manufactur\w*)\b/i;
        lines.forEach((line, i) => {
            for (const [key, pattern] of Object.entries(labels)) {
                const match = line.match(pattern);
                if (!match || result[key]) continue;
                let value = line.slice(match.index + match[0].length)
                    .replace(/^\s*(?:no\b|number\b)?[\s.:#-]*/i, '');
                let j = i + 1;
                if (!value && lines[j] && !boundary.test(lines[j])) value = lines[j++];
                if (key !== 'owner' && key !== 'address') value = value.split(boundary)[0].trim();
                if (key === 'address') {
                    while (value && !/\b\d{6}\b/.test(value) && j <= i + 3 && lines[j] && !boundary.test(lines[j])) {
                        value += ', ' + lines[j++];
                    }
                }
                if (key === 'engine' || key === 'chassis') {
                    value = compact(value);
                    if (!/^(?=.*\d)[A-Z0-9]{6,25}$/.test(value) || /XXX/.test(value)) continue;
                }
                result[key] = value;
            }
        });
        if (!result.chassis) result.chassis = text.match(/\b(?=[A-Z0-9]*\d)[A-HJ-NPR-Z0-9]{17}\b/i)?.[0]?.toUpperCase();
        return result;
    }

    let library, stream, worker, version = 0;
    function loadEngine() {
        if (window.Tesseract) return Promise.resolve();
        return library ||= new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = base + 'tesseract.min.js';
            script.onload = resolve;
            script.onerror = () => { library = null; reject(new Error('OCR unavailable')); };
            document.head.append(script);
        });
    }
    function stopCamera() {
        stream?.getTracks().forEach(t => t.stop());
        stream = video.srcObject = null;
        video.hidden = ui('snap').hidden = true;
    }
    function busy(active) {
        for (const key of ['apply', 'upload', 'camera']) ui(key).disabled = active;
    }
    async function camera() {
        stopCamera();
        const id = ++version;
        if (!navigator.mediaDevices?.getUserMedia) return ui('capture').click();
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
        } catch {
            if (id !== version) return;
            stopCamera();
            status('Camera unavailable. Allow camera access or choose Add photo.');
        }
    }
    const provider = document.getElementById('rcProvider');
    const notice = ui('notice');
    async function readPhoto(canvas, id) {
        if (provider.value) {
            const body = new FormData();
            body.append('provider', provider.value);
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
        await loadEngine();
        if (id !== version) return;
        const engine = await Tesseract.createWorker('eng', 1, {
            workerPath: base + 'worker.min.js', corePath: base + 'tesseract-core-lstm.wasm.js',
            langPath: base, workerBlobURL: false,
            logger: m => {
                if (id === version && m.status === 'recognizing text') status('Reading RC… ' + Math.round(m.progress * 100) + '%');
            }
        });
        if (id !== version) return engine.terminate();
        worker = engine;
        await engine.setParameters({tessedit_pageseg_mode: '6'});
        const {data} = await engine.recognize(canvas);
        return {found: parse(data.text), text: data.text};
    }
    async function scan(file) {
        const id = ++version;
        busy(true);
        status('Reading RC…');
        let bitmap;
        try {
            if (file && file.size > 20 * 1024 * 1024) return status('Choose an image under 20 MB.');
            const source = file ? (bitmap = await createImageBitmap(file)) : video;
            if (id !== version) return;
            const w = source.videoWidth || source.width, h = source.videoHeight || source.height;
            if (!w || !h) throw new Error('No frame');
            const canvas = document.createElement('canvas');
            const scale = Math.min(2, 2200 / Math.max(w, h));
            canvas.width = w * scale;
            canvas.height = h * scale;
            const ctx = canvas.getContext('2d');
            if (!provider.value) ctx.filter = 'grayscale(1) contrast(125%)';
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
            if (id === version) status(provider.value ? 'AI scan failed. Retry or close and select On device.' : 'Could not scan. Try a clear JPG or PNG.');
        } finally {
            bitmap?.close();
            if (id === version) { worker?.terminate(); worker = null; busy(false); }
        }
    }

    function select(id, text) {
        const el = document.getElementById(id);
        const match = [...el.options].find(o => o.value && o.text.trim().toUpperCase() === text.toUpperCase()
            && (id !== 'customer' || o.value === text));
        if (!match) el.add(new Option(text, text));
        el.value = match ? match.value : text;
        window.jQuery?.(el).trigger('change.select2');
    }
    ui('apply').onclick = () => {
        const values = Object.fromEntries(Object.entries(fields).map(([key, input]) => [key, input.value.trim()]));
        const vehicle = document.getElementById('vehicle_number');
        const current = vehicle.value;
        const reg = compact(values.reg || current);
        if (!reg || reg.match(plate)?.[0] !== reg) return status('Check the vehicle registration number before applying.');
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
        document.getElementById('chassis_no').value ||= values.chassis.toUpperCase();
        document.getElementById('engine_no').value ||= values.engine.toUpperCase();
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
    for (const key of ['file', 'capture']) {
        ui(key).onchange = e => {
            const file = e.target.files[0];
            e.target.value = '';
            if (file) scan(file);
        };
    }
    ui('close').onclick = ui('cancel').onclick = () => dialog.close();
    dialog.onclose = () => {
        ++version;
        stopCamera();
        worker?.terminate();
        worker = null;
        busy(false);
        preview.removeAttribute('src');
        preview.hidden = true;
        dialog.querySelector('pre').textContent = '';
        Object.values(fields).forEach(input => input.value = '');
        ui('owner').checked = false;
        status('');
    };
    function openScanner(useCamera) {
        notice.textContent = provider.value
            ? 'Photos in this scan will be sent to ' + provider.selectedOptions[0].text + ' for processing.'
            : 'Photos stay on this device.';
        if (provider.value && !window.confirm(notice.textContent + ' Continue?')) return;
        dialog.showModal();
        if (useCamera) camera();
        else ui('file').click();
    }
    document.getElementById('rcCamera').onclick = () => openScanner(true);
    document.getElementById('rcUpload').onclick = () => openScanner(false);
})();
