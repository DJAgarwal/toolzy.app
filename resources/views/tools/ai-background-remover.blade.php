@extends('layouts.app')

@push('styles')
<style>
.bg-drop-zone {
    border: 2px dashed #0d6efd;
    background-color: #f8fafc;
    border-radius: 12px;
    padding: 36px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
}
.bg-drop-zone:hover, .bg-drop-zone.drag-over {
    background-color: #eff6ff;
    border-color: #0b5ed7;
}
.checkerboard-stage {
    background-image:
        linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
        linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
        linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
    background-size: 20px 20px;
    background-position: 0 0, 0 10px, 10px -10px, -10px 0;
    background-color: #ffffff;
    border: 1px solid #dee2e6;
    border-radius: 10px;
    min-height: 320px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    padding: 12px;
}
#resultCanvas, #originalPreviewImg {
    max-width: 100%;
    max-height: 460px;
    height: auto;
    border-radius: 6px;
}
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side AI: Photos never upload to any server. Neural segmentation (Xenova/modnet) runs locally inside your browser via WebAssembly/ONNX with full-resolution watermark-free PNG export." />

    <p class="text-muted mb-4">
        Remove photo backgrounds locally in your browser with AI subject segmentation or instant 0-MB solid/white color keying. Tune edge feathering, swap backdrop colors, and export transparent PNGs or WebPs at full resolution—free with no credits or watermarks.
    </p>

    <!-- Upload Drop Zone -->
    <div id="bgUploadZone" class="bg-drop-zone mb-4">
        <input type="file" id="bgImageInput" accept="image/png,image/jpeg,image/webp" class="d-none">
        <i class="bi bi-person-bounding-box text-primary" style="font-size: 3rem;"></i>
        <h5 class="fw-bold text-dark mt-2 mb-1">Select or Drop an Image (Portrait, Product, Logo)</h5>
        <p class="text-muted small mb-2">Supports JPG, PNG, and WebP. Full original dimensions preserved on export.</p>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
            <i class="bi bi-cpu me-1"></i> Offline Neural Model + Instant Logo Color-Key Mode
        </span>
    </div>

    <!-- Workspace -->
    <div id="bgWorkspace" class="d-none">
        <div class="row g-4">
            <!-- Left: Controls -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-sliders text-primary me-2"></i>Cutout Controls</h6>
                        <button type="button" id="btnResetImage" class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i> New Image</button>
                    </div>
                    <div class="card-body">
                        <label class="form-label small fw-bold text-muted">Removal Engine</label>
                        <div class="d-grid gap-2 mb-3">
                            <button type="button" id="btnRunAiModel" class="btn btn-primary fw-bold py-2">
                                <i class="bi bi-magic me-2"></i>Remove Background (AI Neural Model)
                            </button>
                            <button type="button" id="btnRunColorKey" class="btn btn-outline-secondary btn-sm fw-semibold">
                                <i class="bi bi-stars me-1"></i>Instant 0-MB Corner Color Key (White / Solid BG)
                            </button>
                            <button type="button" id="btnPickBgColor" class="btn btn-outline-dark btn-sm fw-semibold">
                                <i class="bi bi-eyedropper me-1"></i>Pick Key Color From Image Click
                            </button>
                        </div>

                        <div id="aiProgressBox" class="d-none mb-3">
                            <div class="small text-primary fw-semibold mb-1" id="aiProgressLabel">Loading neural segmentation model (~25 MB)...</div>
                            <div class="progress" style="height: 8px;">
                                <div id="aiProgressBar" class="progress-bar progress-bar-striped progress-bar-animated" style="width: 15%"></div>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label for="matteThresholdInput" class="form-label small fw-bold d-flex justify-content-between">
                                <span>Matte Cutoff / Tolerance</span>
                                <span id="matteThresholdVal" class="text-primary">0.45</span>
                            </label>
                            <input type="range" id="matteThresholdInput" class="form-range" min="0.05" max="0.90" step="0.05" value="0.45">
                        </div>

                        <div class="mb-3">
                            <label for="edgeSoftnessInput" class="form-label small fw-bold d-flex justify-content-between">
                                <span>Edge Feather / Softness</span>
                                <span id="edgeSoftnessVal" class="text-primary">0.25</span>
                            </label>
                            <input type="range" id="edgeSoftnessInput" class="form-range" min="0.00" max="0.50" step="0.05" value="0.25">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Replacement Backdrop</label>
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <button type="button" class="btn btn-sm btn-outline-dark bg-preset active" data-bg="transparent">Transparent</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary bg-preset" data-bg="#ffffff">White</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary bg-preset" data-bg="#0f172a">Dark</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary bg-preset" data-bg="#0d6efd">Studio Blue</button>
                                <input type="color" id="customBackdropColor" class="form-control form-control-color form-control-sm" value="#f8fafc" title="Pick custom background color">
                            </div>
                        </div>

                        <hr>

                        <div class="d-grid gap-2">
                            <button type="button" id="btnDownloadPng" class="btn btn-success fw-bold" disabled>
                                <i class="bi bi-download me-1"></i>Download Full-Res PNG
                            </button>
                            <button type="button" id="btnDownloadWebp" class="btn btn-outline-success btn-sm fw-semibold" disabled>
                                <i class="bi bi-download me-1"></i>Download WebP
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Stage -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-image text-primary me-2"></i>Preview Stage (<span id="imgDimensionsLabel">-</span>)</h6>
                        <div class="btn-group btn-group-sm">
                            <button type="button" id="btnViewCutout" class="btn btn-primary">Cutout Result</button>
                            <button type="button" id="btnViewOriginal" class="btn btn-outline-primary">Original</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="checkerboard-stage" id="previewStageWrap">
                            <canvas id="resultCanvas"></canvas>
                            <img id="originalPreviewImg" class="d-none" alt="Original uploaded image">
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
import { AutoModel, AutoProcessor, RawImage, env } from 'https://cdn.jsdelivr.net/npm/@huggingface/transformers@3.3.3';

env.allowLocalModels = false;

document.addEventListener('DOMContentLoaded', () => {
    const bgUploadZone = document.getElementById('bgUploadZone');
    const bgImageInput = document.getElementById('bgImageInput');
    const bgWorkspace = document.getElementById('bgWorkspace');
    const btnResetImage = document.getElementById('btnResetImage');
    const btnRunAiModel = document.getElementById('btnRunAiModel');
    const btnRunColorKey = document.getElementById('btnRunColorKey');
    const btnPickBgColor = document.getElementById('btnPickBgColor');
    const aiProgressBox = document.getElementById('aiProgressBox');
    const aiProgressLabel = document.getElementById('aiProgressLabel');
    const aiProgressBar = document.getElementById('aiProgressBar');

    const matteThresholdInput = document.getElementById('matteThresholdInput');
    const edgeSoftnessInput = document.getElementById('edgeSoftnessInput');
    const matteThresholdVal = document.getElementById('matteThresholdVal');
    const edgeSoftnessVal = document.getElementById('edgeSoftnessVal');
    const customBackdropColor = document.getElementById('customBackdropColor');
    const btnDownloadPng = document.getElementById('btnDownloadPng');
    const btnDownloadWebp = document.getElementById('btnDownloadWebp');

    const imgDimensionsLabel = document.getElementById('imgDimensionsLabel');
    const btnViewCutout = document.getElementById('btnViewCutout');
    const btnViewOriginal = document.getElementById('btnViewOriginal');
    const resultCanvas = document.getElementById('resultCanvas');
    const ctx = resultCanvas.getContext('2d');
    const originalPreviewImg = document.getElementById('originalPreviewImg');

    let loadedImg = null;
    let originalPixels = null; // ImageData from original image
    let rawAlphaMatte = null;  // Float32Array (0..1) of length width * height
    let backdropMode = 'transparent';
    let sourceFileName = 'cutout';
    let modnetModel = null;
    let modnetProcessor = null;
    let pickMode = false;

    function loadSelectedFile(file) {
        if (!file) return;
        sourceFileName = file.name.replace(/\.[^.]+$/, '') || 'cutout';
        const url = URL.createObjectURL(file);
        const img = new Image();
        img.onload = () => {
            loadedImg = img;
            resultCanvas.width = img.naturalWidth;
            resultCanvas.height = img.naturalHeight;
            ctx.clearRect(0, 0, resultCanvas.width, resultCanvas.height);
            ctx.drawImage(img, 0, 0);
            originalPixels = ctx.getImageData(0, 0, resultCanvas.width, resultCanvas.height);
            rawAlphaMatte = null;

            originalPreviewImg.src = url;
            imgDimensionsLabel.textContent = `${img.naturalWidth} × ${img.naturalHeight}px`;
            bgUploadZone.classList.add('d-none');
            bgWorkspace.classList.remove('d-none');
            btnDownloadPng.disabled = true;
            btnDownloadWebp.disabled = true;
            showCutoutView();
        };
        img.src = url;
    }

    function showCutoutView() {
        resultCanvas.classList.remove('d-none');
        originalPreviewImg.classList.add('d-none');
        btnViewCutout.className = 'btn btn-primary';
        btnViewOriginal.className = 'btn btn-outline-primary';
    }

    function showOriginalView() {
        resultCanvas.classList.add('d-none');
        originalPreviewImg.classList.remove('d-none');
        btnViewCutout.className = 'btn btn-outline-primary';
        btnViewOriginal.className = 'btn btn-primary';
    }

    function applyMatteAndRender() {
        if (!originalPixels || !rawAlphaMatte) return;
        const W = originalPixels.width;
        const H = originalPixels.height;
        const src = originalPixels.data;
        const outImg = ctx.createImageData(W, H);
        const dst = outImg.data;

        const threshold = parseFloat(matteThresholdInput.value) || 0.45;
        const softness = parseFloat(edgeSoftnessInput.value) || 0.25;
        const lowEdge = Math.max(0, threshold - softness);
        const highEdge = Math.min(1, threshold + softness);
        const span = Math.max(0.01, highEdge - lowEdge);

        for (let i = 0; i < W * H; i++) {
            const p = i * 4;
            const rawA = rawAlphaMatte[i];
            let a = (rawA - lowEdge) / span;
            if (a < 0) a = 0;
            else if (a > 1) a = 1;
            const origAlphaFactor = src[p + 3] / 255;
            dst[p] = src[p];
            dst[p + 1] = src[p + 1];
            dst[p + 2] = src[p + 2];
            dst[p + 3] = Math.round(a * origAlphaFactor * 255);
        }

        if (backdropMode === 'transparent') {
            ctx.putImageData(outImg, 0, 0);
        } else {
            const temp = document.createElement('canvas');
            temp.width = W;
            temp.height = H;
            temp.getContext('2d').putImageData(outImg, 0, 0);
            ctx.fillStyle = backdropMode;
            ctx.fillRect(0, 0, W, H);
            ctx.drawImage(temp, 0, 0);
        }

        btnDownloadPng.disabled = false;
        btnDownloadWebp.disabled = false;
    }

    async function runAiSegmentation() {
        if (!loadedImg) return;
        btnRunAiModel.disabled = true;
        btnRunColorKey.disabled = true;
        aiProgressBox.classList.remove('d-none');

        try {
            if (!modnetModel || !modnetProcessor) {
                aiProgressLabel.textContent = 'Downloading Xenova/modnet model into browser cache...';
                aiProgressBar.style.width = '25%';
                modnetModel = await AutoModel.from_pretrained('Xenova/modnet', {
                    progress_callback: (p) => {
                        if (p.status === 'progress') {
                            const pct = Math.max(10, Math.round(p.progress || 0));
                            aiProgressBar.style.width = pct + '%';
                            aiProgressLabel.textContent = `Caching ${p.file || 'model weights'}: ${pct}%`;
                        }
                    }
                });
                modnetProcessor = await AutoProcessor.from_pretrained('Xenova/modnet');
            }

            aiProgressBar.style.width = '80%';
            aiProgressLabel.textContent = 'Running local neural matte inference...';

            // Downscale for fast neural inference, then resize output alpha matte back to full natural resolution
            const maxInfDim = 1024;
            const scale = Math.min(1, maxInfDim / Math.max(loadedImg.naturalWidth, loadedImg.naturalHeight));
            const infW = Math.max(1, Math.round(loadedImg.naturalWidth * scale));
            const infH = Math.max(1, Math.round(loadedImg.naturalHeight * scale));
            const offCanvas = document.createElement('canvas');
            offCanvas.width = infW;
            offCanvas.height = infH;
            offCanvas.getContext('2d').drawImage(loadedImg, 0, 0, infW, infH);
            const image = await RawImage.fromURL(offCanvas.toDataURL('image/png'));

            const { pixel_values } = await modnetProcessor(image);
            const { output } = await modnetModel({ input: pixel_values });
            const matteImg = await RawImage.fromTensor(output[0].clamp(0, 1).mul(255).to('uint8')).resize(loadedImg.naturalWidth, loadedImg.naturalHeight);

            const matteData = matteImg.data;
            const totalPixels = loadedImg.naturalWidth * loadedImg.naturalHeight;
            rawAlphaMatte = new Float32Array(totalPixels);
            const stride = Math.max(1, Math.floor(matteData.length / totalPixels));
            for (let i = 0; i < totalPixels; i++) {
                rawAlphaMatte[i] = matteData[i * stride] / 255;
            }

            applyMatteAndRender();
            showCutoutView();
            aiProgressBar.style.width = '100%';
            aiProgressLabel.textContent = 'AI background removal complete!';
            showToast('Background removed locally with zero uploads!', 'success');
        } catch (err) {
            aiProgressLabel.textContent = 'AI model error: ' + err.message;
            showToast('AI segmentation failed: ' + err.message, 'danger');
        } finally {
            btnRunAiModel.disabled = false;
            btnRunColorKey.disabled = false;
            setTimeout(() => aiProgressBox.classList.add('d-none'), 2000);
        }
    }

    function runColorKeyRgb(bgR, bgG, bgB, toastMsg) {
        if (!originalPixels) return;
        const W = originalPixels.width;
        const H = originalPixels.height;
        const src = originalPixels.data;

        rawAlphaMatte = new Float32Array(W * H);
        const maxDist = 260;
        for (let i = 0; i < W * H; i++) {
            const p = i * 4;
            const dr = src[p] - bgR;
            const dg = src[p + 1] - bgG;
            const db = src[p + 2] - bgB;
            const dist = Math.sqrt(dr * dr + dg * dg + db * db);
            rawAlphaMatte[i] = Math.min(1, dist / maxDist);
        }
        matteThresholdInput.value = '0.25';
        matteThresholdVal.textContent = '0.25';
        applyMatteAndRender();
        showCutoutView();
        showToast(toastMsg, 'success');
    }

    function runCornerColorKey() {
        if (!originalPixels) return;
        const W = originalPixels.width;
        const src = originalPixels.data;
        const bgR = (src[0] + src[(W - 1) * 4]) / 2;
        const bgG = (src[1] + src[(W - 1) * 4 + 1]) / 2;
        const bgB = (src[2] + src[(W - 1) * 4 + 2]) / 2;
        runColorKeyRgb(bgR, bgG, bgB, 'Instant corner color-key cutout applied!');
    }

    function downloadCanvas(mime, ext) {
        resultCanvas.toBlob((blob) => {
            if (!blob) return;
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `${sourceFileName}-no-bg.${ext}`;
            a.click();
            setTimeout(() => URL.revokeObjectURL(url), 4000);
        }, mime, 0.95);
    }

    bgUploadZone.addEventListener('click', () => bgImageInput.click());
    bgUploadZone.addEventListener('dragover', (e) => { e.preventDefault(); bgUploadZone.classList.add('drag-over'); });
    bgUploadZone.addEventListener('dragleave', () => bgUploadZone.classList.remove('drag-over'));
    bgUploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        bgUploadZone.classList.remove('drag-over');
        if (e.dataTransfer.files[0]) loadSelectedFile(e.dataTransfer.files[0]);
    });
    bgImageInput.addEventListener('change', (e) => {
        if (e.target.files[0]) loadSelectedFile(e.target.files[0]);
    });

    btnRunAiModel.addEventListener('click', runAiSegmentation);
    btnRunColorKey.addEventListener('click', runCornerColorKey);
    btnPickBgColor.addEventListener('click', () => {
        if (!originalPixels) return;
        pickMode = !pickMode;
        btnPickBgColor.classList.toggle('active', pickMode);
        resultCanvas.style.cursor = pickMode ? 'crosshair' : 'default';
        if (pickMode) showToast('Click any background pixel on the preview image to key it out.', 'info');
    });
    resultCanvas.addEventListener('click', (e) => {
        if (!pickMode || !originalPixels) return;
        const rect = resultCanvas.getBoundingClientRect();
        const x = Math.min(originalPixels.width - 1, Math.max(0, Math.floor(((e.clientX - rect.left) / rect.width) * originalPixels.width)));
        const y = Math.min(originalPixels.height - 1, Math.max(0, Math.floor(((e.clientY - rect.top) / rect.height) * originalPixels.height)));
        const p = (y * originalPixels.width + x) * 4;
        const src = originalPixels.data;
        pickMode = false;
        btnPickBgColor.classList.remove('active');
        resultCanvas.style.cursor = 'default';
        runColorKeyRgb(src[p], src[p + 1], src[p + 2], `Color key applied from RGB(${src[p]}, ${src[p + 1]}, ${src[p + 2]})!`);
    });
    btnViewCutout.addEventListener('click', showCutoutView);
    btnViewOriginal.addEventListener('click', showOriginalView);

    matteThresholdInput.addEventListener('input', () => {
        matteThresholdVal.textContent = parseFloat(matteThresholdInput.value).toFixed(2);
        applyMatteAndRender();
    });
    edgeSoftnessInput.addEventListener('input', () => {
        edgeSoftnessVal.textContent = parseFloat(edgeSoftnessInput.value).toFixed(2);
        applyMatteAndRender();
    });

    document.querySelectorAll('.bg-preset').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.bg-preset').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            backdropMode = btn.dataset.bg;
            applyMatteAndRender();
        });
    });
    customBackdropColor.addEventListener('input', () => {
        document.querySelectorAll('.bg-preset').forEach(b => b.classList.remove('active'));
        backdropMode = customBackdropColor.value;
        applyMatteAndRender();
    });

    btnDownloadPng.addEventListener('click', () => downloadCanvas('image/png', 'png'));
    btnDownloadWebp.addEventListener('click', () => downloadCanvas('image/webp', 'webp'));

    btnResetImage.addEventListener('click', () => {
        loadedImg = null;
        originalPixels = null;
        rawAlphaMatte = null;
        bgImageInput.value = '';
        bgWorkspace.classList.add('d-none');
        bgUploadZone.classList.remove('d-none');
    });
});
</script>
@endpush
