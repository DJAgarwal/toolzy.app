@extends('layouts.app')

@push('styles')
<style>
.drop-zone-clipper {
    border: 2px dashed #0d6efd;
    background-color: #f8fafc;
    border-radius: 12px;
    padding: 36px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
}
.drop-zone-clipper:hover, .drop-zone-clipper.drag-over {
    background-color: #eff6ff;
    border-color: #0b5ed7;
}
#waveformCanvas {
    width: 100%;
    height: 150px;
    background: #0f172a;
    border-radius: 10px;
    display: block;
}
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side: Audio silence detection and FFmpeg MP4 clipping run strictly inside your browser with zero server uploads or watermarks." />

    <p class="text-muted mb-4">
        Automatically detect and cut awkward silent pauses from tutorials, talking-head clips, podcasts, or gameplay recordings—and optionally convert 16:9 video into vertical 9:16 Shorts/Reels with blurred background framing.
    </p>

    <!-- Upload Area -->
    <div id="uploadCard" class="drop-zone-clipper mb-4">
        <input type="file" id="videoInput" accept="video/mp4,video/quicktime,video/webm" class="d-none">
        <i class="bi bi-scissors text-primary" style="font-size: 3rem;"></i>
        <h5 class="fw-bold text-dark mt-2 mb-1">Drop MP4, MOV, or WebM Video Here</h5>
        <p class="text-muted small mb-2">Recommended up to 2–3 minutes for smooth in-browser WebAssembly encoding.</p>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
            <i class="bi bi-shield-lock me-1"></i> Powered by Web Audio API + FFmpeg.wasm
        </span>
    </div>

    <!-- Workspace (Shown after file load) -->
    <div id="workspaceSection" class="d-none">
        <div class="row g-4 mb-4">
            <!-- Left: Waveform & Segment Preview -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h6 class="mb-0 fw-bold" id="fileTitleLabel">video.mp4</h6>
                            <small class="text-muted" id="fileMetaLabel">-</small>
                        </div>
                        <button type="button" id="btnResetVideo" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>Load Another Video
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center small mb-2">
                            <span class="fw-semibold text-dark"><i class="bi bi-soundwave text-primary me-1"></i>Audio Energy &amp; Cut Map</span>
                            <span>
                                <span class="badge bg-success-subtle text-success me-1">Kept Speech</span>
                                <span class="badge bg-danger-subtle text-danger">Removed Silence</span>
                            </span>
                        </div>
                        <canvas id="waveformCanvas" width="900" height="150" class="mb-3"></canvas>

                        <!-- Stats Strip -->
                        <div class="row g-2 text-center mb-3">
                            <div class="col-6 col-md-3">
                                <div class="p-2 rounded bg-light border">
                                    <div class="small text-muted">Original</div>
                                    <div class="fw-bold font-monospace" id="statOriginalDur">0.0s</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-2 rounded bg-light border">
                                    <div class="small text-muted">New Output</div>
                                    <div class="fw-bold font-monospace text-success" id="statNewDur">0.0s</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-2 rounded bg-light border">
                                    <div class="small text-muted">Silence Cut</div>
                                    <div class="fw-bold font-monospace text-danger" id="statRemovedDur">0.0s (0%)</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-2 rounded bg-light border">
                                    <div class="small text-muted">Kept Clips</div>
                                    <div class="fw-bold font-monospace text-primary" id="statKeptSegments">0</div>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-bold small text-uppercase text-muted mb-2">Detected Active Segments</h6>
                        <div id="segmentsList" class="border rounded p-2 bg-light small font-monospace" style="max-height: 165px; overflow-y: auto;"></div>
                    </div>
                </div>
            </div>

            <!-- Right: Detection & Export Controls -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-sliders text-primary me-2"></i>Silence &amp; Clip Settings</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex gap-2 mb-3">
                            <button type="button" class="btn btn-outline-primary btn-sm flex-fill clip-preset" data-thresh="-29" data-min="300" data-pad="80">Tight Jump Cuts</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill clip-preset" data-thresh="-38" data-min="600" data-pad="160">Natural Podcast</button>
                        </div>
                        <div class="mb-3">
                            <label for="thresholdInput" class="form-label small fw-semibold mb-1">
                                Silence Threshold: <span id="thresholdVal" class="text-primary">-34 dB</span>
                            </label>
                            <input type="range" class="form-range" id="thresholdInput" min="-55" max="-15" step="1" value="-34">
                            <div class="form-text small">Higher (closer to -15 dB) cuts more aggressively; lower keeps quiet whispers.</div>
                        </div>

                        <div class="mb-3">
                            <label for="minSilenceInput" class="form-label small fw-semibold mb-1">
                                Min Silence Duration: <span id="minSilenceVal" class="text-primary">450 ms</span>
                            </label>
                            <input type="range" class="form-range" id="minSilenceInput" min="200" max="2000" step="50" value="450">
                        </div>

                        <div class="mb-3">
                            <label for="paddingInput" class="form-label small fw-semibold mb-1">
                                Speech Padding: <span id="paddingVal" class="text-primary">120 ms</span>
                            </label>
                            <input type="range" class="form-range" id="paddingInput" min="0" max="400" step="20" value="120">
                            <div class="form-text small">Keeps brief breathing room before and after words so cuts feel natural.</div>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label for="aspectModeSelect" class="form-label small fw-semibold mb-1">Output Framing</label>
                            <select id="aspectModeSelect" class="form-select form-select-sm">
                                <option value="original" selected>Keep Original Aspect Ratio (Fastest)</option>
                                <option value="crop_9_16">9:16 Vertical Center Crop (1080&times;1920 Shorts/Reels)</option>
                                <option value="blur_9_16">9:16 Vertical Blurred Stack (Full Width + Blur BG)</option>
                            </select>
                        </div>

                        <button type="button" id="btnExportClip" class="btn btn-primary w-100 fw-bold py-2">
                            <i class="bi bi-film me-2"></i>Cut Silence &amp; Export MP4
                        </button>

                        <div id="exportProgressBox" class="mt-3 d-none">
                            <div class="small fw-semibold text-primary mb-1" id="exportStatusText">Initializing FFmpeg.wasm...</div>
                            <div class="progress" style="height: 10px;">
                                <div id="exportProgressBar" class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Result Card -->
        <div id="resultSection" class="card border-success shadow-sm d-none mb-4">
            <div class="card-header bg-success-subtle text-success fw-bold py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span><i class="bi bi-check-circle-fill me-2"></i>Clip Ready for Download (Zero Watermarks)</span>
                <a id="downloadClipBtn" href="#" download="clipped-no-silence.mp4" class="btn btn-success btn-sm fw-bold rounded-pill px-3">
                    <i class="bi bi-download me-1"></i>Download MP4
                </a>
            </div>
            <div class="card-body text-center bg-dark">
                <video id="outputPreviewPlayer" controls class="rounded" style="max-height: 440px; max-width: 100%;"></video>
                <div id="outputSummaryMeta" class="small text-light mt-2"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}" type="module">
import { FFmpeg } from '/vendor/ffmpeg/index.js';
import { toBlobURL, fetchFile } from '/vendor/ffmpeg/util.js';

document.addEventListener('DOMContentLoaded', () => {
    const uploadCard = document.getElementById('uploadCard');
    const videoInput = document.getElementById('videoInput');
    const workspaceSection = document.getElementById('workspaceSection');
    const fileTitleLabel = document.getElementById('fileTitleLabel');
    const fileMetaLabel = document.getElementById('fileMetaLabel');
    const btnResetVideo = document.getElementById('btnResetVideo');
    const waveformCanvas = document.getElementById('waveformCanvas');
    const ctx = waveformCanvas.getContext('2d');

    const thresholdInput = document.getElementById('thresholdInput');
    const minSilenceInput = document.getElementById('minSilenceInput');
    const paddingInput = document.getElementById('paddingInput');
    const thresholdVal = document.getElementById('thresholdVal');
    const minSilenceVal = document.getElementById('minSilenceVal');
    const paddingVal = document.getElementById('paddingVal');
    const aspectModeSelect = document.getElementById('aspectModeSelect');

    const statOriginalDur = document.getElementById('statOriginalDur');
    const statNewDur = document.getElementById('statNewDur');
    const statRemovedDur = document.getElementById('statRemovedDur');
    const statKeptSegments = document.getElementById('statKeptSegments');
    const segmentsList = document.getElementById('segmentsList');

    const btnExportClip = document.getElementById('btnExportClip');
    const exportProgressBox = document.getElementById('exportProgressBox');
    const exportStatusText = document.getElementById('exportStatusText');
    const exportProgressBar = document.getElementById('exportProgressBar');
    const resultSection = document.getElementById('resultSection');
    const downloadClipBtn = document.getElementById('downloadClipBtn');
    const outputPreviewPlayer = document.getElementById('outputPreviewPlayer');
    const outputSummaryMeta = document.getElementById('outputSummaryMeta');

    let selectedFile = null;
    let audioDuration = 0;
    let windowRms = [];
    const WINDOW_SEC = 0.02; // 20ms analysis bins
    let keptSegments = [];
    let outputBlobUrl = null;

    function formatBytes(bytes) {
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function formatTime(sec) {
        return sec.toFixed(2) + 's';
    }

    uploadCard.addEventListener('click', () => videoInput.click());
    uploadCard.addEventListener('dragover', (e) => { e.preventDefault(); uploadCard.classList.add('drag-over'); });
    uploadCard.addEventListener('dragleave', () => uploadCard.classList.remove('drag-over'));
    uploadCard.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadCard.classList.remove('drag-over');
        if (e.dataTransfer.files[0]) loadVideoFile(e.dataTransfer.files[0]);
    });
    videoInput.addEventListener('change', (e) => {
        if (e.target.files[0]) loadVideoFile(e.target.files[0]);
    });

    async function loadVideoFile(file) {
        selectedFile = file;
        resultSection.classList.add('d-none');
        fileTitleLabel.textContent = file.name;
        fileMetaLabel.textContent = `${formatBytes(file.size)} • Decoding audio waveform...`;
        uploadCard.classList.add('d-none');
        workspaceSection.classList.remove('d-none');

        try {
            const buffer = await file.arrayBuffer();
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            const decoded = await audioCtx.decodeAudioData(buffer.slice(0));
            audioDuration = decoded.duration;
            const channel = decoded.getChannelData(0);
            const samplesPerWin = Math.max(1, Math.floor(decoded.sampleRate * WINDOW_SEC));

            windowRms = [];
            for (let i = 0; i < channel.length; i += samplesPerWin) {
                let sumSq = 0;
                const end = Math.min(channel.length, i + samplesPerWin);
                for (let j = i; j < end; j++) sumSq += channel[j] * channel[j];
                const rms = Math.sqrt(sumSq / (end - i));
                const db = rms > 1e-6 ? 20 * Math.log10(rms) : -100;
                windowRms.push({ rms, db });
            }
            await audioCtx.close();

            fileMetaLabel.textContent = `${formatBytes(file.size)} • Duration: ${audioDuration.toFixed(2)}s`;
            recomputeSegments();
        } catch (err) {
            showToast('Could not decode audio track from this video. Ensure the file contains an audio stream.', 'danger');
            resetUI();
        }
    }

    function recomputeSegments() {
        const threshDb = parseFloat(thresholdInput.value);
        const minSilSec = parseFloat(minSilenceInput.value) / 1000;
        const padSec = parseFloat(paddingInput.value) / 1000;

        thresholdVal.textContent = `${threshDb} dB`;
        minSilenceVal.textContent = `${minSilenceInput.value} ms`;
        paddingVal.textContent = `${paddingInput.value} ms`;

        if (!windowRms.length) return;

        // Identify silent runs >= minSilSec
        const silentRuns = [];
        let silStart = null;
        for (let i = 0; i < windowRms.length; i++) {
            const isSilent = windowRms[i].db < threshDb;
            if (isSilent && silStart === null) silStart = i * WINDOW_SEC;
            if (!isSilent && silStart !== null) {
                const silEnd = i * WINDOW_SEC;
                if (silEnd - silStart >= minSilSec) silentRuns.push([silStart, silEnd]);
                silStart = null;
            }
        }
        if (silStart !== null) {
            const silEnd = audioDuration;
            if (silEnd - silStart >= minSilSec) silentRuns.push([silStart, silEnd]);
        }

        // Invert silent runs into active speech segments with padding
        const rawKept = [];
        let cursor = 0;
        for (const [sStart, sEnd] of silentRuns) {
            const segStart = Math.max(0, cursor - (cursor > 0 ? padSec : 0));
            const segEnd = Math.min(audioDuration, sStart + padSec);
            if (segEnd - segStart > 0.08) rawKept.push([segStart, segEnd]);
            cursor = sEnd;
        }
        if (audioDuration - cursor > 0.08) {
            rawKept.push([Math.max(0, cursor - (cursor > 0 ? padSec : 0)), audioDuration]);
        }

        // Merge overlapping or micro-gap (<80ms) segments
        keptSegments = [];
        for (const [start, end] of rawKept) {
            if (keptSegments.length && start - keptSegments[keptSegments.length - 1][1] < 0.08) {
                keptSegments[keptSegments.length - 1][1] = Math.max(keptSegments[keptSegments.length - 1][1], end);
            } else {
                keptSegments.push([start, end]);
            }
        }

        // Fallback if video is entirely silent under current threshold
        const newDur = keptSegments.reduce((acc, s) => acc + (s[1] - s[0]), 0);
        const removedDur = Math.max(0, audioDuration - newDur);
        const savedPct = audioDuration > 0 ? Math.round((removedDur / audioDuration) * 100) : 0;

        statOriginalDur.textContent = formatTime(audioDuration);
        statNewDur.textContent = formatTime(newDur);
        statRemovedDur.textContent = `${formatTime(removedDur)} (${savedPct}%)`;
        statKeptSegments.textContent = keptSegments.length;

        segmentsList.innerHTML = keptSegments.length
            ? keptSegments.map((s, idx) => `<span class="badge bg-white text-dark border me-1 mb-1">#${idx + 1}: ${s[0].toFixed(2)}s &rarr; ${s[1].toFixed(2)}s (${(s[1] - s[0]).toFixed(2)}s)</span>`).join('')
            : '<span class="text-danger">No active speech segments above threshold. Lower threshold (e.g. -45 dB).</span>';

        drawWaveform(threshDb);
    }

    function drawWaveform(threshDb) {
        const W = waveformCanvas.width;
        const H = waveformCanvas.height;
        ctx.fillStyle = '#0f172a';
        ctx.fillRect(0, 0, W, H);

        if (!windowRms.length) return;

        // Shade kept vs removed timeline regions
        const total = audioDuration || 1;
        ctx.fillStyle = 'rgba(220, 53, 69, 0.22)';
        ctx.fillRect(0, 0, W, H);

        ctx.fillStyle = 'rgba(25, 135, 84, 0.28)';
        for (const [start, end] of keptSegments) {
            const x = (start / total) * W;
            const w = ((end - start) / total) * W;
            ctx.fillRect(x, 0, w, H);
        }

        // Draw waveform bars
        const step = Math.max(1, Math.floor(windowRms.length / W));
        for (let px = 0; px < W; px++) {
            const idx = Math.min(windowRms.length - 1, Math.floor((px / W) * windowRms.length));
            let peak = 0;
            let avgDb = -100;
            for (let k = 0; k < step && idx + k < windowRms.length; k++) {
                if (windowRms[idx + k].rms > peak) {
                    peak = windowRms[idx + k].rms;
                    avgDb = windowRms[idx + k].db;
                }
            }
            const barH = Math.max(2, Math.min(H - 12, peak * H * 1.4));
            ctx.fillStyle = avgDb >= threshDb ? '#22c55e' : '#f87171';
            ctx.fillRect(px, (H - barH) / 2, 1, barH);
        }
    }

    [thresholdInput, minSilenceInput, paddingInput].forEach(el => el.addEventListener('input', recomputeSegments));

    document.querySelectorAll('.clip-preset').forEach(btn => {
        btn.addEventListener('click', () => {
            thresholdInput.value = btn.dataset.thresh;
            minSilenceInput.value = btn.dataset.min;
            paddingInput.value = btn.dataset.pad;
            recomputeSegments();
        });
    });

    function resetUI() {
        selectedFile = null;
        windowRms = [];
        keptSegments = [];
        videoInput.value = '';
        workspaceSection.classList.add('d-none');
        resultSection.classList.add('d-none');
        uploadCard.classList.remove('d-none');
        exportProgressBox.classList.add('d-none');
    }
    btnResetVideo.addEventListener('click', resetUI);

    btnExportClip.addEventListener('click', async () => {
        if (!selectedFile) return;
        if (!keptSegments.length) {
            showToast('No speech segments detected. Lower the silence threshold first.', 'warning');
            return;
        }
        if (keptSegments.length > 45) {
            showToast('Too many tiny cuts (' + keptSegments.length + '). Increase Min Silence Duration to keep under 45 segments.', 'warning');
            return;
        }

        btnExportClip.disabled = true;
        exportProgressBox.classList.remove('d-none');
        exportProgressBar.style.width = '10%';
        exportStatusText.textContent = 'Loading FFmpeg WebAssembly engine...';

        try {
            const ffmpeg = new FFmpeg();
            const baseURL = window.location.origin + '/vendor/ffmpeg';
            ffmpeg.on('progress', ({ progress }) => {
                const pct = Math.min(98, Math.max(15, Math.round(15 + progress * 83)));
                exportProgressBar.style.width = pct + '%';
                exportStatusText.textContent = `Rendering trimmed MP4 (${pct}%)...`;
            });

            await ffmpeg.load({
                coreURL: await toBlobURL(`${baseURL}/ffmpeg-core.js`, 'text/javascript'),
                wasmURL: await toBlobURL(`${baseURL}/ffmpeg-core.wasm`, 'application/wasm'),
            });

            const extMatch = selectedFile.name.toLowerCase().match(/\.(mp4|mov|webm)$/);
            const inputName = `input.${extMatch ? extMatch[1] : 'mp4'}`;
            await ffmpeg.writeFile(inputName, await fetchFile(selectedFile));

            // Build filter_complex to trim + concat kept segments and optionally format 9:16
            const filters = [];
            const concatInputs = [];
            keptSegments.forEach(([start, end], i) => {
                filters.push(`[0:v]trim=start=${start.toFixed(3)}:end=${end.toFixed(3)},setpts=PTS-STARTPTS[v${i}]`);
                filters.push(`[0:a]atrim=start=${start.toFixed(3)}:end=${end.toFixed(3)},asetpts=PTS-STARTPTS[a${i}]`);
                concatInputs.push(`[v${i}][a${i}]`);
            });

            const mode = aspectModeSelect.value;
            const n = keptSegments.length;
            if (mode === 'crop_9_16') {
                filters.push(`${concatInputs.join('')}concat=n=${n}:v=1:a=1[vc][outa]`);
                filters.push(`[vc]crop=ih*9/16:ih,scale=1080:1920,setsar=1,format=yuv420p[outv]`);
            } else if (mode === 'blur_9_16') {
                filters.push(`${concatInputs.join('')}concat=n=${n}:v=1:a=1[vc][outa]`);
                filters.push(`[vc]split=2[bgsrc][fgsrc];[bgsrc]scale=1080:1920:force_original_aspect_ratio=increase,crop=1080:1920,boxblur=20:5[bg];[fgsrc]scale=1080:-2[fg];[bg][fg]overlay=(W-w)/2:(H-h)/2,setsar=1,format=yuv420p[outv]`);
            } else {
                filters.push(`${concatInputs.join('')}concat=n=${n}:v=1:a=1[vc][outa]`);
                filters.push(`[vc]scale=trunc(iw/2)*2:trunc(ih/2)*2,setsar=1,format=yuv420p[outv]`);
            }

            exportStatusText.textContent = `Encoding ${n} active segments with FFmpeg...`;
            await ffmpeg.exec([
                '-i', inputName,
                '-filter_complex', filters.join(';'),
                '-map', '[outv]',
                '-map', '[outa]',
                '-c:v', 'libx264',
                '-preset', 'ultrafast',
                '-crf', '22',
                '-c:a', 'aac',
                '-b:a', '128k',
                '-movflags', '+faststart',
                'output.mp4'
            ]);

            const data = await ffmpeg.readFile('output.mp4');
            const blob = new Blob([data.buffer], { type: 'video/mp4' });
            if (outputBlobUrl) URL.revokeObjectURL(outputBlobUrl);
            outputBlobUrl = URL.createObjectURL(blob);

            outputPreviewPlayer.src = outputBlobUrl;
            downloadClipBtn.href = outputBlobUrl;
            const baseName = selectedFile.name.replace(/\.[^/.]+$/, '');
            downloadClipBtn.download = `${baseName}-no-silence.mp4`;
            outputSummaryMeta.textContent = `Exported ${baseName}-no-silence.mp4 (${formatBytes(blob.size)})`;

            try { await ffmpeg.deleteFile(inputName); await ffmpeg.deleteFile('output.mp4'); } catch (e) {}

            exportProgressBar.style.width = '100%';
            exportStatusText.textContent = 'Completed!';
            resultSection.classList.remove('d-none');
            resultSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            showToast('Silence removed and video exported!', 'success');
        } catch (err) {
            console.error(err);
            showToast('FFmpeg export error: ' + err.message, 'danger');
        } finally {
            btnExportClip.disabled = false;
        }
    });
});
</script>
@endpush
