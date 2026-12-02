(() => {
    const MAX_SECONDS = 30;
    const $ = (id) => document.getElementById(id);

    // ---------- Preview gambar ----------
    $('image').addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (!file) return;
        $('image-preview').src = URL.createObjectURL(file);
        $('image-preview').hidden = false;
    });

    // ---------- Rekam suara ----------
    const form = $('flashcard-form');
    const audio = $('audio-preview');
    const input = $('audio');
    const status = $('record-status');
    const saveUrl = $('recorder').dataset.saveUrl;
    const btn = {
        record: $('btn-record'), stop: $('btn-stop'), play: $('btn-play'),
        again: $('btn-again'), save: $('btn-save'),
    };
    let recorder = null;
    let timer = null;

    const say = (text) => { status.textContent = text; };

    function setState(recording) {
        const unsaved = input.files.length > 0;
        btn.record.disabled = recording || unsaved;
        btn.stop.disabled = !recording;
        btn.play.disabled = recording || !audio.getAttribute('src');
        btn.again.disabled = recording || !unsaved;
        btn.save.disabled = recording || !unsaved;
        input.disabled = recording;
        form.querySelector('[type="submit"]').disabled = recording;
    }

    // Menaruh file ke input form, sehingga ikut tersimpan oleh "Save Flashcard".
    function useFile(file) {
        const box = new DataTransfer();
        box.items.add(file);
        input.files = box.files;
        audio.src = URL.createObjectURL(file);
        setState(false);
    }

    async function startRecording() {
        if (!navigator.mediaDevices?.getUserMedia || !window.MediaRecorder) {
            say('Perekaman tidak didukung. Buka lewat http://localhost atau alamat https, atau unggah file audio.');
            return;
        }

        let stream;
        btn.record.disabled = true;
        try {
            stream = await navigator.mediaDevices.getUserMedia({ audio: true });
        } catch (error) {
            say('Mikrofon tidak bisa dipakai. Izinkan akses mikrofon di browser.');
            setState(false);
            return;
        }

        const chunks = [];
        recorder = new MediaRecorder(stream);
        recorder.ondataavailable = (e) => { if (e.data.size) chunks.push(e.data); };
        recorder.onstop = async () => {
            clearInterval(timer);
            stream.getTracks().forEach((track) => track.stop());
            say('Memproses rekaman...');

            const blob = new Blob(chunks, { type: recorder.mimeType });
            let file;
            try {
                file = new File([await toWav(blob)], 'rekaman.wav', { type: 'audio/wav' });
            } catch (error) {
                if (!blob.type.includes('webm')) {
                    say('Rekaman gagal diproses. Coba rekam lagi.');
                    setState(false);
                    return;
                }
                file = new File([blob], 'rekaman.webm', { type: 'audio/webm' });
            }
            useFile(file);
            say('Rekaman siap. Dengarkan dengan Play, lalu klik Save Audio.');
        };

        recorder.start();
        let seconds = 0;
        say('Merekam... 0 detik');
        timer = setInterval(() => {
            say(`Merekam... ${++seconds} detik`);
            if (seconds >= MAX_SECONDS) stopRecording();
        }, 1000);
        setState(true);
    }

    function stopRecording() {
        if (recorder?.state === 'recording') {
            btn.stop.disabled = true;
            recorder.stop();
        }
    }

    // WAV bisa diputar di hampir semua HP, termasuk iPhone.
    async function toWav(blob) {
        const context = new AudioContext();
        const decoded = await context.decodeAudioData(await blob.arrayBuffer());
        await context.close();

        const rate = 22050;
        const offline = new OfflineAudioContext(1, Math.ceil(decoded.duration * rate), rate);
        const source = offline.createBufferSource();
        source.buffer = decoded;
        source.connect(offline.destination);
        source.start();
        const samples = (await offline.startRendering()).getChannelData(0);

        const view = new DataView(new ArrayBuffer(44 + samples.length * 2));
        const text = (at, value) => [...value].forEach((c, i) => view.setUint8(at + i, c.charCodeAt(0)));
        text(0, 'RIFF');
        view.setUint32(4, 36 + samples.length * 2, true);
        text(8, 'WAVE');
        text(12, 'fmt ');
        view.setUint32(16, 16, true);
        view.setUint16(20, 1, true);          // PCM
        view.setUint16(22, 1, true);          // mono
        view.setUint32(24, rate, true);
        view.setUint32(28, rate * 2, true);
        view.setUint16(32, 2, true);
        view.setUint16(34, 16, true);
        text(36, 'data');
        view.setUint32(40, samples.length * 2, true);
        samples.forEach((s, i) => {
            view.setInt16(44 + i * 2, Math.max(-1, Math.min(1, s)) * 0x7fff, true);
        });
        return new Blob([view], { type: 'audio/wav' });
    }

    async function saveAudio() {
        // Kartu baru: simpan seluruh form.
        if (!saveUrl) {
            form.requestSubmit();
            return;
        }

        btn.save.disabled = true;
        say('Menyimpan...');
        const body = new FormData();
        body.append('audio', input.files[0]);

        try {
            const response = await fetch(saveUrl, {
                method: 'POST',
                body,
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
            });
            const result = await response.json().catch(() => ({}));
            if (!response.ok) throw new Error(result.message || `Gagal menyimpan (kode ${response.status}).`);

            input.value = '';
            audio.src = result.url;
            say(result.message);
            setState(false);
        } catch (error) {
            say(error.message);
            setState(false);
        }
    }

    function recordAgain() {
        input.value = '';
        audio.removeAttribute('src');
        setState(false);
        startRecording();
    }

    btn.record.addEventListener('click', startRecording);
    btn.stop.addEventListener('click', stopRecording);
    btn.play.addEventListener('click', () => {
        audio.currentTime = 0;
        audio.play().catch(() => say('Suara tidak bisa diputar.'));
    });
    btn.again.addEventListener('click', recordAgain);
    btn.save.addEventListener('click', saveAudio);

    input.addEventListener('change', () => {
        const file = input.files[0];
        if (!file) return;
        audio.src = URL.createObjectURL(file);
        say(`File "${file.name}" dipilih. Klik Save Audio untuk menyimpan.`);
        setState(false);
    });
})();
