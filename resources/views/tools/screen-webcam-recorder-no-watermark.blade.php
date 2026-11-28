@extends('layouts.app')

@push('styles')
<style>
.rec-stage {
    background: #0f172a;
    border-radius: 12px;
    min-height: 360px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}
#recPreviewCanvas, #recordedVideoPlayer {
    max-width: 100%;
    max-height: 440px;
    border-radius: 8px;
}
.rec-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #dc3545;
    display: inline-block;
    animation: recPulse 1s infinite;
}
@keyframes recPulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.25; }
}
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side Recording: Screen video, webcam, and microphone streams stay strictly inside your browser memory—zero cloud uploads, zero time limits, and zero watermarks." />

    <p class="text-muted mb-4">
        Record your <strong>entire screen, app window, or browser tab</strong> with optional <strong>Picture-in-Picture webcam bubble</strong> and microphone commentary, trim the start/end seconds, and download instantly as WebM or watermark-free <strong>MP4 via local FFmpeg WebAssembly</strong>.
    </p>

    <div class="row g-4">
        <!-- Left: Setup & Controls -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-camera-video text-primary me-2"></i>Recording Setup</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="captureModeSelect" class="form-label small fw-bold text-muted">Capture Mode</label>
                        <select id="captureModeSelect" class="form-select">
                            <option value="screen" selected>Screen / Tab Only</option>
                            <option value="screen_cam">Screen + Webcam PiP Bubble</option>
                            <option value="cam">Webcam Only</option>
                        </select>
                    </div>

                    <div id="pipCornerWrap" class="mb-3 d-none">
                        <label for="pipCornerSelect" class="form-label small fw-bold text-muted">Webcam Bubble Corner</label>
                        <select id="pipCornerSelect" class="form-select form-select-sm">
                            <option value="br" selected>Bottom Right</option>
                            <option value="bl">Bottom Left</option>
                            <option value="tr">Top Right</option>
                            <option value="tl">Top Left</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Audio Inputs</label>
                        <div class="form-check form-switch mb-1">
                            <input class="form-check-input" type="checkbox" id="chkSystemAudio" checked>
                            <label class="form-check-label small" for="chkSystemAudio">Include System / Tab Audio</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="chkMicAudio" checked>
                            <label class="form-check-label small" for="chkMicAudio">Include Microphone Voiceover</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="fpsSelect" class="form-label small fw-bold text-muted">Framerate &amp; Quality</label>
                        <select id="fpsSelect" class="form-select form-select-sm">
                            <option value="30" selected>30 FPS (Standard 5 Mbps)</option>
                            <option value="60">60 FPS (Smooth Gameplay / UI 8 Mbps)</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="button" id="btnStartRec" class="btn btn-danger fw-bold py-2">
                            <i class="bi bi-record-circle me-2"></i>Start Recording
                        </button>
                        <div class="d-flex gap-2">
                            <button type="button" id="btnPauseRec" class="btn btn-outline-warning w-50 fw-semibold" disabled>
                                <i class="bi bi-pause-fill me-1"></i>Pause
                            </button>
                            <button type="button" id="btnStopRec" class="btn btn-dark w-50 fw-semibold" disabled>
                                <i class="bi bi-stop-fill me-1"></i>Stop
                            </button>
                        </div>
                    </div>

                    <div id="recLiveStatus" class="mt-3 p-2 px-3 rounded bg-light border small d-none">
                        <div class="d-flex justify-content-between align-items-center">
                            <span><span class="rec-dot me-2"></span><strong id="recStateLabel">Recording</strong></span>
                            <span class="font-monospace fw-bold" id="recTimerLabel">00:00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Preview & Post-Recording Export -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-display text-primary me-2"></i>Live Monitor &amp; Playback</h6>
                    <span class="badge bg-light text-dark border" id="recFileSizeBadge">Ready</span>
                </div>
                <div class="card-body">
                    <div class="rec-stage">
                        <div id="recEmptyHint" class="text-center text-light p-4">
                            <i class="bi bi-camera-reels fs-1 text-primary mb-2 d-block"></i>
                            <div class="fw-semibold">Click "Start Recording" to choose a screen, window, or camera</div>
                            <div class="small text-secondary mt-1">Zero uploads &middot; No watermark &middot; MP4 &amp; WebM output</div>
                        </div>
                        <canvas id="recPreviewCanvas" class="d-none"></canvas>
                        <video id="recordedVideoPlayer" controls class="d-none"></video>
                    </div>
                </div>
            </div>

            <!-- Export Card -->
            <div id="recExportCard" class="card border-success shadow-sm d-none">
                <div class="card-header bg-success-subtle text-success fw-bold py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span><i class="bi bi-check-circle-fill me-2"></i>Recording Complete (Zero Watermarks)</span>
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="button" id="btnDownloadWebm" class="btn btn-sm btn-outline-success fw-bold">
                            <i class="bi bi-download me-1"></i>Download WebM
                        </button>
                        <button type="button" id="btnExportMp4" class="btn btn-sm btn-success fw-bold">
                            <i class="bi bi-film me-1"></i>Convert &amp; Download MP4
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3 align-items-end small">
                        <div class="col-sm-4">
                            <label for="trimStartSec" class="form-label fw-semibold mb-1">Trim Start (sec)</label>
                            <input type="number" id="trimStartSec" class="form-control form-control-sm" value="0" min="0" step="0.5">
                        </div>
                        <div class="col-sm-4">
                            <label for="trimEndSec" class="form-label fw-semibold mb-1">Trim End (sec, 0 = full)</label>
                            <input type="number" id="trimEndSec" class="form-control form-control-sm" value="0" min="0" step="0.5">
                        </div>
                        <div class="col-sm-4 text-muted">
                            Optional start/end trim is applied automatically when exporting MP4.
                        </div>
                    </div>

                    <div id="mp4ProgressBox" class="mt-3 d-none">
                        <div class="small text-primary fw-semibold mb-1" id="mp4ProgressLabel">Loading local FFmpeg WASM...</div>
                        <div class="progress" style="height: 8px;">
                            <div id="mp4ProgressBar" class="progress-bar progress-bar-striped progress-bar-animated" style="width: 10%"></div>
                        </div>
                    </div>
                </div>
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
    const captureModeSelect = document.getElementById('captureModeSelect');
    const pipCornerWrap = document.getElementById('pipCornerWrap');
    const pipCornerSelect = document.getElementById('pipCornerSelect');
    const chkSystemAudio = document.getElementById('chkSystemAudio');
    const chkMicAudio = document.getElementById('chkMicAudio');
    const fpsSelect = document.getElementById('fpsSelect');

    const btnStartRec = document.getElementById('btnStartRec');
    const btnPauseRec = document.getElementById('btnPauseRec');
    const btnStopRec = document.getElementById('btnStopRec');
    const recLiveStatus = document.getElementById('recLiveStatus');
    const recStateLabel = document.getElementById('recStateLabel');
    const recTimerLabel = document.getElementById('recTimerLabel');
    const recFileSizeBadge = document.getElementById('recFileSizeBadge');

    const recEmptyHint = document.getElementById('recEmptyHint');
    const recPreviewCanvas = document.getElementById('recPreviewCanvas');
    const ctx = recPreviewCanvas.getContext('2d');
    const recordedVideoPlayer = document.getElementById('recordedVideoPlayer');

    const recExportCard = document.getElementById('recExportCard');
    const btnDownloadWebm = document.getElementById('btnDownloadWebm');
    const btnExportMp4 = document.getElementById('btnExportMp4');
    const trimStartSec = document.getElementById('trimStartSec');
    const trimEndSec = document.getElementById('trimEndSec');
    const mp4ProgressBox = document.getElementById('mp4ProgressBox');
    const mp4ProgressLabel = document.getElementById('mp4ProgressLabel');
    const mp4ProgressBar = document.getElementById('mp4ProgressBar');

    let mediaRecorder = null;
    let activeStreams = [];
    let recordedChunks = [];
    let recordedBlob = null;
    let recordedUrl = null;
    let drawRafId = null;
    let timerInterval = null;
    let elapsedSec = 0;
    let paused = false;
    let ffmpegInstance = null;
    let activeAudioCtx = null;

    captureModeSelect.addEventListener('change', () => {
        pipCornerWrap.classList.toggle('d-none', captureModeSelect.value !== 'screen_cam');
    });

    function cleanupStreams() {
        if (drawRafId) cancelAnimationFrame(drawRafId);
        drawRafId = null;
        if (timerInterval) clearInterval(timerInterval);
        timerInterval = null;
        if (activeAudioCtx) {
            try { activeAudioCtx.close(); } catch {}
            activeAudioCtx = null;
        }
        activeStreams.forEach(s => s.getTracks().forEach(t => t.stop()));
        activeStreams = [];
    }

    function formatTimer(sec) {
        const m = String(Math.floor(sec / 60)).padStart(2, '0');
        const s = String(sec % 60).padStart(2, '0');
        return `${m}:${s}`;
    }

    async function startRecording() {
        if (!navigator.mediaDevices) {
            showToast('Browser media capture requires HTTPS or localhost.', 'danger');
            return;
        }
        const mode = captureModeSelect.value;
        const fps = parseInt(fpsSelect.value, 10) || 30;
        const bitrate = fps >= 60 ? 8_000_000 : 5_000_000;

        cleanupStreams();
        recordedChunks = [];
        recordedBlob = null;
        if (recordedUrl) { URL.revokeObjectURL(recordedUrl); recordedUrl = null; }
        recExportCard.classList.add('d-none');
        recordedVideoPlayer.classList.add('d-none');

        try {
            let screenStream = null;
            let camStream = null;
            let micStream = null;

            if (mode === 'screen' || mode === 'screen_cam') {
                screenStream = await navigator.mediaDevices.getDisplayMedia({
                    video: { frameRate: fps },
                    audio: chkSystemAudio.checked
                });
                activeStreams.push(screenStream);
            }
            if (mode === 'cam' || mode === 'screen_cam') {
                camStream = await navigator.mediaDevices.getUserMedia({
                    video: { width: { ideal: 1280 }, height: { ideal: 720 }, frameRate: fps },
                    audio: false
                });
                activeStreams.push(camStream);
            }
            if (chkMicAudio.checked) {
                try {
                    micStream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    activeStreams.push(micStream);
                } catch {
                    showToast('Microphone permission denied; recording without mic audio.', 'warning');
                }
            }

            // Prepare visual canvas stream
            const primaryVideo = document.createElement('video');
            primaryVideo.muted = true;
            primaryVideo.playsInline = true;
            primaryVideo.srcObject = screenStream || camStream;
            await primaryVideo.play();

            let pipVideo = null;
            if (mode === 'screen_cam' && camStream) {
                pipVideo = document.createElement('video');
                pipVideo.muted = true;
                pipVideo.playsInline = true;
                pipVideo.srcObject = camStream;
                await pipVideo.play();
            }

            const rawW = primaryVideo.videoWidth || 1280;
            const rawH = primaryVideo.videoHeight || 720;
            const capScale = Math.min(1, 1920 / rawW);
            recPreviewCanvas.width = Math.round(rawW * capScale);
            recPreviewCanvas.height = Math.round(rawH * capScale);
            recEmptyHint.classList.add('d-none');
            recPreviewCanvas.classList.remove('d-none');

            const drawLoop = () => {
                const W = recPreviewCanvas.width;
                const H = recPreviewCanvas.height;
                ctx.drawImage(primaryVideo, 0, 0, W, H);
                if (pipVideo && pipVideo.readyState >= 2) {
                    const camSize = Math.round(Math.min(W, H) * 0.22);
                    const margin = 24;
                    const corner = pipCornerSelect.value;
                    const x = corner.endsWith('l') ? margin : W - camSize - margin;
                    const y = corner.startsWith('t') ? margin : H - camSize - margin;

                    ctx.save();
                    ctx.beginPath();
                    ctx.arc(x + camSize / 2, y + camSize / 2, camSize / 2, 0, Math.PI * 2);
                    ctx.closePath();
                    ctx.clip();
                    ctx.drawImage(pipVideo, x, y, camSize, camSize);
                    ctx.restore();

                    ctx.beginPath();
                    ctx.arc(x + camSize / 2, y + camSize / 2, camSize / 2, 0, Math.PI * 2);
                    ctx.lineWidth = 4;
                    ctx.strokeStyle = '#ffffff';
                    ctx.stroke();
                }
                drawRafId = requestAnimationFrame(drawLoop);
            };
            drawLoop();

            const canvasStream = recPreviewCanvas.captureStream(fps);
            const finalStream = new MediaStream(canvasStream.getVideoTracks());

            // Mix system audio + mic audio via AudioContext
            const audioTracks = [];
            if (screenStream) audioTracks.push(...screenStream.getAudioTracks());
            if (micStream) audioTracks.push(...micStream.getAudioTracks());
            if (audioTracks.length) {
                activeAudioCtx = new AudioContext();
                const dest = activeAudioCtx.createMediaStreamDestination();
                if (screenStream && screenStream.getAudioTracks().length) {
                    activeAudioCtx.createMediaStreamSource(new MediaStream(screenStream.getAudioTracks())).connect(dest);
                }
                if (micStream && micStream.getAudioTracks().length) {
                    activeAudioCtx.createMediaStreamSource(new MediaStream(micStream.getAudioTracks())).connect(dest);
                }
                dest.stream.getAudioTracks().forEach(t => finalStream.addTrack(t));
            }

            const mime = ['video/webm;codecs=vp9,opus', 'video/webm;codecs=vp8,opus', 'video/webm'].find(m => MediaRecorder.isTypeSupported(m)) || 'video/webm';
            mediaRecorder = new MediaRecorder(finalStream, { mimeType: mime, videoBitsPerSecond: bitrate });

            mediaRecorder.ondataavailable = (e) => {
                if (e.data && e.data.size > 0) {
                    recordedChunks.push(e.data);
                    const totalBytes = recordedChunks.reduce((s, c) => s + c.size, 0);
                    recFileSizeBadge.textContent = (totalBytes / (1024 * 1024)).toFixed(2) + ' MB';
                }
            };

            mediaRecorder.onstop = () => {
                cleanupStreams();
                recordedBlob = new Blob(recordedChunks, { type: mime });
                recordedUrl = URL.createObjectURL(recordedBlob);
                recPreviewCanvas.classList.add('d-none');
                recordedVideoPlayer.src = recordedUrl;
                recordedVideoPlayer.classList.remove('d-none');
                recExportCard.classList.remove('d-none');
                recLiveStatus.classList.add('d-none');
                btnStartRec.disabled = false;
                btnPauseRec.disabled = true;
                btnStopRec.disabled = true;
                recFileSizeBadge.textContent = (recordedBlob.size / (1024 * 1024)).toFixed(2) + ' MB WebM';
                showToast('Recording ready! Play back or export as WebM / MP4.', 'success');
            };

            if (screenStream) {
                screenStream.getVideoTracks()[0].addEventListener('ended', () => {
                    if (mediaRecorder && mediaRecorder.state !== 'inactive') mediaRecorder.stop();
                });
            }

            mediaRecorder.start(500);
            elapsedSec = 0;
            paused = false;
            recTimerLabel.textContent = '00:00';
            recStateLabel.textContent = 'Recording';
            recLiveStatus.classList.remove('d-none');
            btnStartRec.disabled = true;
            btnPauseRec.disabled = false;
            btnPauseRec.innerHTML = '<i class="bi bi-pause-fill me-1"></i>Pause';
            btnStopRec.disabled = false;

            timerInterval = setInterval(() => {
                if (!paused) {
                    elapsedSec++;
                    recTimerLabel.textContent = formatTimer(elapsedSec);
                }
            }, 1000);
        } catch (err) {
            cleanupStreams();
            showToast('Capture canceled or failed: ' + err.message, 'danger');
        }
    }

    btnStartRec.addEventListener('click', startRecording);

    btnPauseRec.addEventListener('click', () => {
        if (!mediaRecorder) return;
        if (mediaRecorder.state === 'recording') {
            mediaRecorder.pause();
            paused = true;
            recStateLabel.textContent = 'Paused';
            btnPauseRec.innerHTML = '<i class="bi bi-play-fill me-1"></i>Resume';
        } else if (mediaRecorder.state === 'paused') {
            mediaRecorder.resume();
            paused = false;
            recStateLabel.textContent = 'Recording';
            btnPauseRec.innerHTML = '<i class="bi bi-pause-fill me-1"></i>Pause';
        }
    });

    btnStopRec.addEventListener('click', () => {
        if (mediaRecorder && mediaRecorder.state !== 'inactive') mediaRecorder.stop();
    });

    btnDownloadWebm.addEventListener('click', () => {
        if (!recordedUrl) return;
        const a = document.createElement('a');
        a.href = recordedUrl;
        a.download = `toolzy-recording-${Date.now()}.webm`;
        a.click();
    });

    btnExportMp4.addEventListener('click', async () => {
        if (!recordedBlob) return;
        btnExportMp4.disabled = true;
        mp4ProgressBox.classList.remove('d-none');
        mp4ProgressBar.style.width = '10%';

        try {
            if (!ffmpegInstance) {
                mp4ProgressLabel.textContent = 'Loading local FFmpeg WebAssembly engine...';
                ffmpegInstance = new FFmpeg();
                ffmpegInstance.on('progress', ({ progress }) => {
                    const pct = Math.max(15, Math.min(98, Math.round((progress || 0) * 100)));
                    mp4ProgressBar.style.width = pct + '%';
                    mp4ProgressLabel.textContent = `Transcoding to H.264 MP4: ${pct}%`;
                });
                const coreURL = await toBlobURL('/vendor/ffmpeg/ffmpeg-core.js', 'text/javascript');
                const wasmURL = await toBlobURL('/vendor/ffmpeg/ffmpeg-core.wasm', 'application/wasm');
                await ffmpegInstance.load({ coreURL, wasmURL });
            }

            await ffmpegInstance.writeFile('capture.webm', await fetchFile(recordedBlob));
            const args = [];
            const ss = parseFloat(trimStartSec.value) || 0;
            const to = parseFloat(trimEndSec.value) || 0;
            if (ss > 0) args.push('-ss', String(ss));
            if (to > ss) args.push('-to', String(to));
            args.push(
                '-i', 'capture.webm',
                '-vf', 'scale=trunc(iw/2)*2:trunc(ih/2)*2,setsar=1,format=yuv420p',
                '-c:v', 'libx264', '-preset', 'ultrafast', '-crf', '23',
                '-c:a', 'aac', '-b:a', '128k',
                '-movflags', '+faststart',
                'output.mp4'
            );

            await ffmpegInstance.exec(args);
            const data = await ffmpegInstance.readFile('output.mp4');
            const mp4Blob = new Blob([data.buffer], { type: 'video/mp4' });
            const mp4Url = URL.createObjectURL(mp4Blob);
            const a = document.createElement('a');
            a.href = mp4Url;
            a.download = `toolzy-recording-${Date.now()}.mp4`;
            a.click();
            setTimeout(() => URL.revokeObjectURL(mp4Url), 5000);
            mp4ProgressBar.style.width = '100%';
            mp4ProgressLabel.textContent = 'MP4 exported successfully!';
            showToast('Clean MP4 exported with zero watermarks!', 'success');
        } catch (err) {
            mp4ProgressLabel.textContent = 'MP4 conversion error: ' + err.message;
            showToast('MP4 export failed: ' + err.message, 'danger');
        } finally {
            btnExportMp4.disabled = false;
        }
    });
});
</script>
@endpush
