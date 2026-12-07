import * as faceapi from '@vladmandic/face-api/dist/face-api.esm.js';

const root = document.getElementById('face-root');

if (root) {
    const mode = root.dataset.mode;          // 'enroll' atau 'verify'
    const url = root.dataset.url;
    const video = document.getElementById('video');
    const statusEl = document.getElementById('status');
    const livenessBox = document.getElementById('liveness-steps');
    const step1El = document.getElementById('liveness-step-1');
    const step2El = document.getElementById('liveness-step-2');
    const step3El = document.getElementById('liveness-step-3');
    const btn = document.getElementById('btn');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    const setStatus = (t) => (statusEl.textContent = t);
    const opts = new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.5 });
    let stream;

    // Hitung jarak Euclidean 2 titik 2D
    const dist = (a, b) => Math.hypot(a.x - b.x, a.y - b.y);

    // Hitung Eye Aspect Ratio (EAR) dari 6 titik landmark mata
    function calcEAR(eye) {
        const v1 = dist(eye[1], eye[5]);
        const v2 = dist(eye[2], eye[4]);
        const h = dist(eye[0], eye[3]);
        return h > 0 ? (v1 + v2) / (2 * h) : 0;
    }

    // Hitung rasio arah hadap kepala (yaw): ~0.5 = lurus, <0.37 atau >0.63 = menoleh
    function calcYawRatio(landmarks) {
        const pos = landmarks.positions;
        const leftCheek = pos[0];
        const rightCheek = pos[16];
        const noseTip = pos[30];
        const width = dist(leftCheek, rightCheek);
        if (width <= 0) return 0.5;
        return dist(leftCheek, noseTip) / width;
    }

    function setStepBadge(el, state, label) {
        if (!el) return;
        const base = 'flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-semibold border transition ';
        if (state === 'done') {
            el.className = base + 'bg-emerald-500/20 text-emerald-300 border-emerald-400/40';
            el.textContent = '✓ ' + label;
        } else if (state === 'active') {
            el.className = base + 'bg-sky-500/20 text-sky-200 border-sky-400/50 animate-pulse';
            el.textContent = '● ' + label;
        } else {
            el.className = base + 'bg-slate-800/70 text-slate-400 border-slate-700/70';
            el.textContent = '○ ' + label;
        }
    }

    async function detectSingleWithLandmarks() {
        const all = await faceapi.detectAllFaces(video, opts).withFaceLandmarks();
        if (all.length === 0) return { error: 'Wajah tidak terdeteksi. Pastikan cahaya cukup.' };
        if (all.length > 1) return { error: 'Terdeteksi lebih dari 1 wajah. Pastikan hanya Anda di depan kamera.' };
        return { detection: all[0] };
    }

    async function sampleDescriptor() {
        const all = await faceapi
            .detectAllFaces(video, opts)
            .withFaceLandmarks()
            .withFaceDescriptors();
        if (all.length !== 1) return null;
        return Array.from(all[0].descriptor);
    }

    async function runLivenessCheck() {
        const timeoutMs = 15000;
        const turnDir = Math.random() < 0.5 ? 'kiri' : 'kanan';
        const turnLabel = turnDir === 'kiri' ? 'Toleh Kiri' : 'Toleh Kanan';

        if (livenessBox) livenessBox.classList.remove('hidden');
        setStepBadge(step1El, 'active', `1. ${turnLabel}`);
        setStepBadge(step2El, 'pending', '2. Kedipkan Mata');
        setStepBadge(step3El, 'pending', '3. Pindai Wajah');

        // --- TAHAP 1: TANTANGAN TOLEH KEPALA ACAK (ANTI-FOTO STATIS) ---
        setStatus(`Liveness 1/2: Silakan ${turnLabel.toLowerCase()} sedikit, lalu hadap depan.`);
        const start1 = Date.now();
        let turned = false;

        while (Date.now() - start1 < timeoutMs) {
            const res = await detectSingleWithLandmarks();
            if (res.error) {
                setStatus(res.error);
            } else {
                const yaw = calcYawRatio(res.detection.landmarks);
                // Karena video webcam bisa mirror/non-mirror, cek pergeseran jelas dari posisi tengah (0.50)
                if (!turned && (yaw < 0.37 || yaw > 0.63)) {
                    turned = true;
                    setStatus('Gerakan terdeteksi! Sekarang hadapkan wajah lurus ke kamera.');
                } else if (turned && yaw >= 0.41 && yaw <= 0.59) {
                    break;
                }
            }
            await new Promise((r) => setTimeout(r, 150));
        }

        if (!turned) {
            return { ok: false, message: 'Uji liveness gagal (gerakan kepala tidak terdeteksi). Ulangi dan ikuti instruksi.' };
        }
        setStepBadge(step1El, 'done', `1. ${turnLabel}`);

        // --- TAHAP 2: DETEKSI KEDIPAN MATA (RESPONSIF & KALIBRASI OTOMATIS) ---
        setStepBadge(step2El, 'active', '2. Kedipkan Mata');
        setStatus('Liveness 2/2: Hadap kamera, lalu kedipkan mata Anda.');

        const start2 = Date.now();
        let openSamples = [];
        let maxEAR = 0;
        let eyesClosed = false;
        let blinked = false;

        while (Date.now() - start2 < timeoutMs) {
            const res = await detectSingleWithLandmarks();
            if (res.error) {
                setStatus(res.error);
            } else {
                const lm = res.detection.landmarks;
                const ear = (calcEAR(lm.getLeftEye()) + calcEAR(lm.getRightEye())) / 2;

                if (openSamples.length < 2) {
                    openSamples.push(ear);
                    maxEAR = Math.max(maxEAR, ear);
                } else {
                    if (!eyesClosed && ear > maxEAR) {
                        maxEAR = ear;
                    }
                    const closeThreshold = maxEAR * 0.89;
                    const openThreshold = maxEAR * 0.93;

                    if (!eyesClosed && ear < closeThreshold) {
                        eyesClosed = true;
                        setStatus('Kedipan terdeteksi! Buka mata kembali...');
                    } else if (eyesClosed && ear >= openThreshold) {
                        blinked = true;
                        break;
                    }
                }
            }
            await new Promise((r) => setTimeout(r, 30));
        }

        if (!blinked) {
            return { ok: false, message: 'Uji liveness gagal (kedipan mata tidak terdeteksi). Pastikan cahaya cukup lalu coba lagi.' };
        }
        setStepBadge(step2El, 'done', '2. Kedipkan Mata');
        setStepBadge(step3El, 'active', '3. Pindai Wajah');

        return { ok: true, challenge: `toleh_${turnDir}+kedip` };
    }

    async function init() {
        setStatus('Memuat model biometrik...');
        await faceapi.tf.ready();
        await faceapi.nets.tinyFaceDetector.loadFromUri('/models');
        await faceapi.nets.faceLandmark68Net.loadFromUri('/models');
        await faceapi.nets.faceRecognitionNet.loadFromUri('/models');

        stream = await navigator.mediaDevices.getUserMedia({
            video: { width: 480, height: 360, facingMode: 'user' },
        });
        video.srcObject = stream;
        await video.play();

        setStatus('Kamera siap. Klik tombol untuk mulai uji Liveness & pemindaian wajah.');
        btn.disabled = false;
    }

    btn.addEventListener('click', async () => {
        btn.disabled = true;

        try {
            // 1. Jalankan Active Liveness Detection (Anti-Spoofing)
            const live = await runLivenessCheck();
            if (!live.ok) {
                setStatus(live.message);
                btn.disabled = false;
                return;
            }

            // 2. Ambil sampel 128-dimensi face descriptor
            const n = mode === 'enroll' ? 5 : 2;
            const samples = [];

            for (let i = 0; i < n; i++) {
                setStatus(`Liveness lolos! Memindai vektor wajah (${i + 1}/${n})...`);
                const d = await sampleDescriptor();
                if (!d) {
                    setStatus('Wajah tidak terdeteksi saat pemindaian. Pastikan hanya satu wajah di depan kamera.');
                    btn.disabled = false;
                    return;
                }
                samples.push(d);
                await new Promise((r) => setTimeout(r, 350));
            }

            setStepBadge(step3El, 'done', '3. Pindai Wajah');
            setStatus('Memverifikasi ke server...');

            const avg = samples[0].map((_, i) => samples.reduce((s, d) => s + d[i], 0) / samples.length);

            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    descriptor: avg,
                    liveness_passed: true,
                    challenge: live.challenge,
                }),
            });
            const data = await res.json().catch(() => ({}));

            if (res.ok && data.ok) {
                setStatus('Berhasil! Mengalihkan...');
                stream?.getTracks().forEach((t) => t.stop());
                window.location.href = data.redirect;
            } else {
                setStatus(data.message || 'Verifikasi gagal.');
                btn.disabled = false;
            }
        } catch (err) {
            setStatus('Gagal memindai wajah: ' + (err?.message || 'coba lagi.'));
            btn.disabled = false;
        }
    });

    init().catch((e) => setStatus('Gagal memulai kamera/model: ' + e.message));
}
