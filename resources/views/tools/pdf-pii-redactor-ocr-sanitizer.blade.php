@extends('layouts.app')

@push('styles')
<style>
.pdf-drop-zone {
    border: 2px dashed #0d6efd;
    background-color: #f8fafc;
    border-radius: 12px;
    padding: 34px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
}
.pdf-drop-zone:hover, .pdf-drop-zone.drag-over {
    background-color: #eff6ff;
    border-color: #0b5ed7;
}
.canvas-stage-wrap {
    position: relative;
    display: inline-block;
    max-width: 100%;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    overflow: hidden;
    background: #fff;
    cursor: crosshair;
}
#pdfRenderCanvas, #pdfOverlayCanvas {
    display: block;
    max-width: 100%;
    height: auto;
}
#pdfOverlayCanvas {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    touch-action: none;
}
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side Privacy: Sensitive PDFs, scanned IDs, and PII never upload to any server. Redactions are permanently rasterized into pixels with metadata stripped." />

    <p class="text-muted mb-4">
        Automatically detect emails, phone numbers, credit cards, SSNs, and API keys/JWTs in PDFs (including scanned image PDFs via in-browser OCR), draw custom blackout boxes, and export an irreversible flattened PDF with metadata stripped.
    </p>

    <!-- Upload Drop Zone -->
    <div id="pdfUploadZone" class="pdf-drop-zone mb-4">
        <input type="file" id="pdfRedactorInput" accept="application/pdf" class="d-none">
        <i class="bi bi-file-earmark-lock2 text-primary" style="font-size: 3rem;"></i>
        <h5 class="fw-bold text-dark mt-2 mb-1">Select or Drop a PDF Document to Redact</h5>
        <p class="text-muted small mb-2">Supports both digital text PDFs and scanned PDFs (via optional Tesseract.js OCR).</p>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
            <i class="bi bi-shield-fill-check me-1"></i> True Pixel Rasterization (No Recoverable Underlying Text)
        </span>
    </div>

    <!-- Workspace -->
    <div id="redactorWorkspace" class="d-none">
        <div class="row g-4 mb-4">
            <!-- Left: Page Canvas & Manual Drawing -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" id="btnPrevPage" class="btn btn-sm btn-outline-secondary"><i class="bi bi-chevron-left"></i></button>
                            <span class="small fw-bold" id="pageIndicatorLabel">Page 1 of 1</span>
                            <button type="button" id="btnNextPage" class="btn btn-sm btn-outline-secondary"><i class="bi bi-chevron-right"></i></button>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="button" id="btnRunOcrPage" class="btn btn-sm btn-outline-info fw-semibold">
                                <i class="bi bi-eye me-1"></i>OCR This Page
                            </button>
                            <button type="button" id="btnRunOcrAll" class="btn btn-sm btn-info text-white fw-semibold">
                                <i class="bi bi-layers me-1"></i>OCR All Pages
                            </button>
                            <button type="button" id="btnUndoManual" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Undo Last Box
                            </button>
                            <button type="button" id="btnResetPdf" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-x-lg me-1"></i>Close PDF
                            </button>
                        </div>
                    </div>
                    <div class="card-body text-center bg-light">
                        <div class="small text-muted mb-2">
                            <i class="bi bi-mouse me-1"></i>Click and drag anywhere on the page to draw a custom blackout redaction box.
                        </div>
                        <div class="canvas-stage-wrap shadow-sm">
                            <canvas id="pdfRenderCanvas"></canvas>
                            <canvas id="pdfOverlayCanvas"></canvas>
                        </div>
                        <div id="ocrStatusBanner" class="small text-primary fw-semibold mt-2 d-none"></div>
                    </div>
                </div>
            </div>

            <!-- Right: Detection Rules, Findings & Export -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-funnel text-primary me-2"></i>PII Auto-Detection &amp; Export</h6>
                    </div>
                    <div class="card-body">
                        <label class="form-label small fw-bold text-muted">Auto-Flag Categories</label>
                        <div class="row g-1 small mb-3">
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input pii-cat" type="checkbox" id="catEmail" value="email" checked>
                                    <label class="form-check-label" for="catEmail">Emails</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input pii-cat" type="checkbox" id="catPhone" value="phone" checked>
                                    <label class="form-check-label" for="catPhone">Phone Numbers</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input pii-cat" type="checkbox" id="catCard" value="card" checked>
                                    <label class="form-check-label" for="catCard">Credit Cards</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input pii-cat" type="checkbox" id="catSsn" value="ssn" checked>
                                    <label class="form-check-label" for="catSsn">SSNs</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input pii-cat" type="checkbox" id="catSecret" value="secret" checked>
                                    <label class="form-check-label" for="catSecret">API Keys / JWTs</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input pii-cat" type="checkbox" id="catIp" value="ip">
                                    <label class="form-check-label" for="catIp">IPv4 Addresses</label>
                                </div>
                            </div>
                        </div>

                        <label for="customRedactInput" class="form-label small fw-bold text-muted mb-1">Custom Words / Names (comma-separated)</label>
                        <div class="input-group input-group-sm mb-3">
                            <input type="text" id="customRedactInput" class="form-control" placeholder="e.g. John Doe, Acme Corp">
                            <button type="button" id="btnRescanPii" class="btn btn-outline-primary fw-semibold">Scan</button>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold small text-uppercase text-muted mb-0">
                                Page Boxes (<span id="pageRedactCount">0</span>) &middot; Total: <span id="activeRedactCount">0</span>
                            </h6>
                            <button type="button" id="btnClearPageBoxes" class="btn btn-link btn-sm p-0 text-danger text-decoration-none">Clear Page</button>
                        </div>
                        <div id="redactionsList" class="border rounded p-2 bg-light small mb-3" style="max-height: 230px; overflow-y: auto;"></div>

                        <div class="form-check form-switch small mb-3">
                            <input class="form-check-input" type="checkbox" id="stripMetadataChk" checked>
                            <label class="form-check-label fw-semibold" for="stripMetadataChk">Strip PDF Author &amp; Metadata</label>
                        </div>

                        <button type="button" id="btnExportRedacted" class="btn btn-primary w-100 fw-bold py-2">
                            <i class="bi bi-shield-lock-fill me-2"></i>Export Sanitized PDF
                        </button>

                        <div id="exportPdfProgress" class="mt-3 d-none">
                            <div class="small text-primary fw-semibold mb-1" id="exportPdfText">Rasterizing pages...</div>
                            <div class="progress" style="height: 8px;">
                                <div id="exportPdfBar" class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}" src="https://cdnjs.cloudflare.com/ajax/libs/pdf-lib/1.17.1/pdf-lib.min.js"></script>
<script nonce="{{ $cspNonce }}" src="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.min.js"></script>
<script nonce="{{ $cspNonce }}" src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', async () => {
    if (window.pdfjsLib) {
        try {
            const wResp = await fetch('https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.worker.min.js');
            const wBlob = new Blob([await wResp.text()], { type: 'application/javascript' });
            pdfjsLib.GlobalWorkerOptions.workerSrc = URL.createObjectURL(wBlob);
        } catch (e) {
            console.warn('PDF worker blob init:', e);
        }
    }

    const pdfUploadZone = document.getElementById('pdfUploadZone');
    const pdfRedactorInput = document.getElementById('pdfRedactorInput');
    const redactorWorkspace = document.getElementById('redactorWorkspace');
    const pdfRenderCanvas = document.getElementById('pdfRenderCanvas');
    const pdfOverlayCanvas = document.getElementById('pdfOverlayCanvas');
    const renderCtx = pdfRenderCanvas.getContext('2d');
    const overlayCtx = pdfOverlayCanvas.getContext('2d');

    const btnPrevPage = document.getElementById('btnPrevPage');
    const btnNextPage = document.getElementById('btnNextPage');
    const pageIndicatorLabel = document.getElementById('pageIndicatorLabel');
    const btnRunOcrPage = document.getElementById('btnRunOcrPage');
    const btnRunOcrAll = document.getElementById('btnRunOcrAll');
    const btnUndoManual = document.getElementById('btnUndoManual');
    const btnResetPdf = document.getElementById('btnResetPdf');
    const ocrStatusBanner = document.getElementById('ocrStatusBanner');

    const customRedactInput = document.getElementById('customRedactInput');
    const btnRescanPii = document.getElementById('btnRescanPii');
    const pageRedactCount = document.getElementById('pageRedactCount');
    const activeRedactCount = document.getElementById('activeRedactCount');
    const redactionsList = document.getElementById('redactionsList');
    const btnClearPageBoxes = document.getElementById('btnClearPageBoxes');
    const stripMetadataChk = document.getElementById('stripMetadataChk');
    const btnExportRedacted = document.getElementById('btnExportRedacted');
    const exportPdfProgress = document.getElementById('exportPdfProgress');
    const exportPdfText = document.getElementById('exportPdfText');
    const exportPdfBar = document.getElementById('exportPdfBar');

    let pdfDoc = null;
    let pdfFileName = 'document.pdf';
    let currentPageNum = 1;
    // Normalized boxes per page (0..1 relative to page width/height): { id, page, x, y, w, h, type, text, enabled, manual }
    let pageBoxes = {};
    let isDrawing = false;
    let drawStart = null;
    let currentPreviewBox = null;
    let tesseractWorkerBlobUrl = null;

    async function ensureTesseractWorkerBlob() {
        if (tesseractWorkerBlobUrl) return tesseractWorkerBlobUrl;
        try {
            const resp = await fetch('https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/worker.min.js');
            const blob = new Blob([await resp.text()], { type: 'application/javascript' });
            tesseractWorkerBlobUrl = URL.createObjectURL(blob);
        } catch (e) {
            console.warn('Tesseract blob worker init fallback:', e);
        }
        return tesseractWorkerBlobUrl;
    }

    function escapeHtml(str) {
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function luhnCheck(numStr) {
        const digits = numStr.replace(/\D/g, '');
        if (digits.length < 13 || digits.length > 19) return false;
        let sum = 0;
        let dbl = false;
        for (let i = digits.length - 1; i >= 0; i--) {
            let d = parseInt(digits[i], 10);
            if (dbl) { d *= 2; if (d > 9) d -= 9; }
            sum += d;
            dbl = !dbl;
        }
        return sum % 10 === 0;
    }

    function detectPiiCategories(str) {
        const cats = [];
        const active = new Set(Array.from(document.querySelectorAll('.pii-cat:checked')).map(c => c.value));

        if (active.has('email') && /[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/.test(str)) cats.push('email');
        if (active.has('ssn') && /\b\d{3}-\d{2}-\d{4}\b/.test(str)) cats.push('ssn');
        if (active.has('secret') && /(sk-[A-Za-z0-9]{16,}|ghp_[A-Za-z0-9]{20,}|AKIA[0-9A-Z]{16}|eyJ[A-Za-z0-9_-]{8,}\.[A-Za-z0-9_-]{8,}\.[A-Za-z0-9_-]{8,})/.test(str)) cats.push('secret');
        if (active.has('ip') && /\b(?:\d{1,3}\.){3}\d{1,3}\b/.test(str)) cats.push('ip');
        if (active.has('card')) {
            const cardMatches = str.match(/(?:\d[ -]*?){13,19}/g) || [];
            if (cardMatches.some(luhnCheck)) cats.push('card');
        }
        if (active.has('phone') && /(?:\+?\d{1,3}[\s.-]?)?(?:\(\d{3}\)|\d{3})[\s.-]?\d{3}[\s.-]?\d{4}\b/.test(str)) cats.push('phone');

        const customTerms = customRedactInput.value.split(',').map(s => s.trim()).filter(Boolean);
        for (const term of customTerms) {
            if (str.toLowerCase().includes(term.toLowerCase())) {
                cats.push('custom');
                break;
            }
        }
        return cats;
    }

    async function scanPdfPageText(pageNum) {
        const page = await pdfDoc.getPage(pageNum);
        const viewport = page.getViewport({ scale: 1.5 });
        const tc = await page.getTextContent();
        const manualAndOcrKeep = (pageBoxes[pageNum] || []).filter(b => b.manual || b.ocr);
        const found = [];
        let extractedChars = 0;

        for (const item of tc.items) {
            const text = (item.str || '').trim();
            if (!text) continue;
            extractedChars += text.length;
            const cats = detectPiiCategories(text);
            if (!cats.length) continue;

            // Convert PDF transform matrix into normalized viewport coordinates
            const tx = pdfjsLib.Util.transform(viewport.transform, item.transform);
            const fontH = Math.hypot(tx[2], tx[3]) || 12;
            const boxW = Math.max(12, (item.width || text.length * 6) * viewport.scale);
            const boxH = Math.max(12, fontH * 1.25);
            const x = Math.max(0, (tx[4] - 2) / viewport.width);
            const y = Math.max(0, (tx[5] - boxH * 0.85) / viewport.height);

            found.push({
                id: `p${pageNum}-auto-${found.length}`,
                page: pageNum,
                x,
                y,
                w: Math.min(1 - x, (boxW + 6) / viewport.width),
                h: Math.min(1 - y, boxH / viewport.height),
                type: cats[0],
                text: text.slice(0, 42),
                enabled: true,
                manual: false
            });
        }

        pageBoxes[pageNum] = [...found, ...manualAndOcrKeep];
        return extractedChars;
    }

    async function renderCurrentPage() {
        if (!pdfDoc) return;
        const page = await pdfDoc.getPage(currentPageNum);
        const viewport = page.getViewport({ scale: 1.5 });

        pdfRenderCanvas.width = viewport.width;
        pdfRenderCanvas.height = viewport.height;
        pdfOverlayCanvas.width = viewport.width;
        pdfOverlayCanvas.height = viewport.height;

        await page.render({ canvasContext: renderCtx, viewport }).promise;
        pageIndicatorLabel.textContent = `Page ${currentPageNum} of ${pdfDoc.numPages}`;
        btnPrevPage.disabled = currentPageNum <= 1;
        btnNextPage.disabled = currentPageNum >= pdfDoc.numPages;

        drawOverlayBoxes();
        renderRedactionSidebar();
    }

    function drawOverlayBoxes() {
        const W = pdfOverlayCanvas.width;
        const H = pdfOverlayCanvas.height;
        overlayCtx.clearRect(0, 0, W, H);

        const boxes = pageBoxes[currentPageNum] || [];
        for (const b of boxes) {
            if (!b.enabled) continue;
            overlayCtx.fillStyle = b.manual ? 'rgba(0, 0, 0, 0.85)' : 'rgba(220, 53, 69, 0.42)';
            overlayCtx.strokeStyle = b.manual ? '#000000' : '#dc3545';
            overlayCtx.lineWidth = 2;
            overlayCtx.fillRect(b.x * W, b.y * H, b.w * W, b.h * H);
            overlayCtx.strokeRect(b.x * W, b.y * H, b.w * W, b.h * H);
        }

        if (currentPreviewBox) {
            overlayCtx.fillStyle = 'rgba(13, 110, 253, 0.25)';
            overlayCtx.strokeStyle = '#0d6efd';
            overlayCtx.lineWidth = 2;
            overlayCtx.fillRect(currentPreviewBox.x * W, currentPreviewBox.y * H, currentPreviewBox.w * W, currentPreviewBox.h * H);
            overlayCtx.strokeRect(currentPreviewBox.x * W, currentPreviewBox.y * H, currentPreviewBox.w * W, currentPreviewBox.h * H);
        }
    }

    function renderRedactionSidebar() {
        const boxes = pageBoxes[currentPageNum] || [];
        const totalAll = Object.values(pageBoxes).reduce((sum, arr) => sum + arr.filter(b => b.enabled).length, 0);
        pageRedactCount.textContent = boxes.filter(b => b.enabled).length;
        activeRedactCount.textContent = totalAll;

        if (!boxes.length) {
            redactionsList.innerHTML = '<div class="text-muted text-center py-3">No redactions on this page yet. Drag on the page or run OCR.</div>';
            return;
        }

        redactionsList.innerHTML = boxes.map((b, i) => `
            <div class="d-flex justify-content-between align-items-center p-1 border-bottom gap-2">
                <div class="form-check mb-0 text-truncate">
                    <input class="form-check-input toggle-box" type="checkbox" data-idx="${i}" id="chkBox${i}" ${b.enabled ? 'checked' : ''}>
                    <label class="form-check-label text-truncate" for="chkBox${i}">
                        <span class="badge ${b.manual ? 'bg-dark' : 'bg-danger'} me-1">${escapeHtml(b.type)}</span>
                        <span class="font-monospace">${escapeHtml(b.text)}</span>
                    </label>
                </div>
                <button type="button" class="btn btn-link btn-sm text-danger p-0 remove-box" data-idx="${i}" title="Delete">&times;</button>
            </div>
        `).join('');

        redactionsList.querySelectorAll('.toggle-box').forEach(chk => {
            chk.addEventListener('change', () => {
                const idx = parseInt(chk.dataset.idx, 10);
                pageBoxes[currentPageNum][idx].enabled = chk.checked;
                drawOverlayBoxes();
                pageRedactCount.textContent = (pageBoxes[currentPageNum] || []).filter(b => b.enabled).length;
                activeRedactCount.textContent = Object.values(pageBoxes).reduce((sum, arr) => sum + arr.filter(b => b.enabled).length, 0);
            });
        });

        redactionsList.querySelectorAll('.remove-box').forEach(btn => {
            btn.addEventListener('click', () => {
                const idx = parseInt(btn.dataset.idx, 10);
                pageBoxes[currentPageNum].splice(idx, 1);
                drawOverlayBoxes();
                renderRedactionSidebar();
            });
        });
    }

    // Manual rectangle drawing
    function getNormalizedCoords(e) {
        const rect = pdfOverlayCanvas.getBoundingClientRect();
        return {
            x: Math.min(1, Math.max(0, (e.clientX - rect.left) / rect.width)),
            y: Math.min(1, Math.max(0, (e.clientY - rect.top) / rect.height))
        };
    }

    pdfOverlayCanvas.addEventListener('pointerdown', (e) => {
        if (e.button !== 0 && e.pointerType === 'mouse') return;
        isDrawing = true;
        drawStart = getNormalizedCoords(e);
        currentPreviewBox = null;
        pdfOverlayCanvas.setPointerCapture(e.pointerId);
    });
    pdfOverlayCanvas.addEventListener('pointermove', (e) => {
        if (!isDrawing || !drawStart) return;
        const pos = getNormalizedCoords(e);
        currentPreviewBox = {
            x: Math.min(drawStart.x, pos.x),
            y: Math.min(drawStart.y, pos.y),
            w: Math.abs(pos.x - drawStart.x),
            h: Math.abs(pos.y - drawStart.y)
        };
        drawOverlayBoxes();
    });
    function finishBoxDraw() {
        if (!isDrawing) return;
        isDrawing = false;
        if (currentPreviewBox && currentPreviewBox.w > 0.008 && currentPreviewBox.h > 0.008) {
            if (!pageBoxes[currentPageNum]) pageBoxes[currentPageNum] = [];
            pageBoxes[currentPageNum].push({
                id: `p${currentPageNum}-manual-${Date.now()}`,
                page: currentPageNum,
                ...currentPreviewBox,
                type: 'manual',
                text: 'Manual Blackout',
                enabled: true,
                manual: true
            });
            renderRedactionSidebar();
        }
        currentPreviewBox = null;
        drawStart = null;
        drawOverlayBoxes();
    }
    pdfOverlayCanvas.addEventListener('pointerup', finishBoxDraw);
    pdfOverlayCanvas.addEventListener('pointercancel', () => {
        isDrawing = false;
        currentPreviewBox = null;
        drawStart = null;
        drawOverlayBoxes();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isDrawing) {
            isDrawing = false;
            currentPreviewBox = null;
            drawStart = null;
            drawOverlayBoxes();
        }
    });

    async function loadPdfFile(file) {
        try {
            pdfFileName = file.name;
            const buf = await file.arrayBuffer();
            pdfDoc = await pdfjsLib.getDocument({ data: new Uint8Array(buf) }).promise;
            pageBoxes = {};
            currentPageNum = 1;
            let totalExtractedChars = 0;
            for (let p = 1; p <= pdfDoc.numPages; p++) {
                totalExtractedChars += await scanPdfPageText(p);
            }
            pdfUploadZone.classList.add('d-none');
            redactorWorkspace.classList.remove('d-none');
            ocrStatusBanner.classList.add('d-none');
            await renderCurrentPage();
            if (totalExtractedChars === 0) {
                showToast('Scanned/image PDF detected with no text layer. Click "OCR This Page" or "OCR All Pages" to detect PII.', 'warning');
            }
        } catch (err) {
            showToast('Failed to open PDF: ' + err.message, 'danger');
        }
    }

    pdfUploadZone.addEventListener('click', () => pdfRedactorInput.click());
    pdfUploadZone.addEventListener('dragover', (e) => { e.preventDefault(); pdfUploadZone.classList.add('drag-over'); });
    pdfUploadZone.addEventListener('dragleave', () => pdfUploadZone.classList.remove('drag-over'));
    pdfUploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        pdfUploadZone.classList.remove('drag-over');
        if (e.dataTransfer.files[0]) loadPdfFile(e.dataTransfer.files[0]);
    });
    pdfRedactorInput.addEventListener('change', (e) => {
        if (e.target.files[0]) loadPdfFile(e.target.files[0]);
    });

    btnPrevPage.addEventListener('click', async () => { if (currentPageNum > 1) { currentPageNum--; await renderCurrentPage(); } });
    btnNextPage.addEventListener('click', async () => { if (pdfDoc && currentPageNum < pdfDoc.numPages) { currentPageNum++; await renderCurrentPage(); } });

    btnUndoManual.addEventListener('click', () => {
        const list = pageBoxes[currentPageNum] || [];
        for (let i = list.length - 1; i >= 0; i--) {
            if (list[i].manual) { list.splice(i, 1); break; }
        }
        drawOverlayBoxes();
        renderRedactionSidebar();
    });

    btnClearPageBoxes.addEventListener('click', () => {
        pageBoxes[currentPageNum] = [];
        drawOverlayBoxes();
        renderRedactionSidebar();
    });

    btnRescanPii.addEventListener('click', async () => {
        if (!pdfDoc) return;
        for (let p = 1; p <= pdfDoc.numPages; p++) await scanPdfPageText(p);
        drawOverlayBoxes();
        renderRedactionSidebar();
        showToast('Rescanned all pages for PII and custom terms.', 'success');
    });
    customRedactInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            btnRescanPii.click();
        }
    });

    document.querySelectorAll('.pii-cat').forEach(chk => chk.addEventListener('change', () => btnRescanPii.click()));

    async function runOcrForPage(pageNum, canvasEl, workerBlobUrl) {
        const opts = {
            workerBlobURL: true,
            logger: m => {
                if (m.status === 'recognizing text') {
                    ocrStatusBanner.textContent = `Running OCR on Page ${pageNum} of ${pdfDoc.numPages}: ${Math.round((m.progress || 0) * 100)}%`;
                }
            }
        };
        if (workerBlobUrl) opts.workerPath = workerBlobUrl;

        const res = await Tesseract.recognize(canvasEl, 'eng', opts);
        const W = canvasEl.width;
        const H = canvasEl.height;
        const words = res.data?.words || [];
        // Replace only previous OCR boxes on this page while keeping digital + manual boxes
        const kept = (pageBoxes[pageNum] || []).filter(b => !b.ocr);
        const ocrFound = [];
        for (const w of words) {
            const cats = detectPiiCategories(w.text || '');
            if (!cats.length) continue;
            const bb = w.bbox;
            ocrFound.push({
                id: `p${pageNum}-ocr-${ocrFound.length}`,
                page: pageNum,
                x: Math.max(0, (bb.x0 - 2) / W),
                y: Math.max(0, (bb.y0 - 2) / H),
                w: Math.min(1, (bb.x1 - bb.x0 + 4) / W),
                h: Math.min(1, (bb.y1 - bb.y0 + 4) / H),
                type: `ocr-${cats[0]}`,
                text: w.text,
                enabled: true,
                manual: false,
                ocr: true
            });
        }
        pageBoxes[pageNum] = [...kept, ...ocrFound];
        return ocrFound.length;
    }

    btnRunOcrPage.addEventListener('click', async () => {
        if (!pdfDoc || !window.Tesseract) return;
        btnRunOcrPage.disabled = true;
        btnRunOcrAll.disabled = true;
        ocrStatusBanner.classList.remove('d-none');
        ocrStatusBanner.textContent = 'Initializing in-browser Tesseract OCR...';
        try {
            const workerBlobUrl = await ensureTesseractWorkerBlob();
            const added = await runOcrForPage(currentPageNum, pdfRenderCanvas, workerBlobUrl);
            ocrStatusBanner.textContent = `OCR complete on Page ${currentPageNum}: flagged ${added} PII token(s).`;
            drawOverlayBoxes();
            renderRedactionSidebar();
        } catch (err) {
            ocrStatusBanner.textContent = 'OCR error: ' + err.message;
        } finally {
            btnRunOcrPage.disabled = false;
            btnRunOcrAll.disabled = false;
        }
    });

    btnRunOcrAll.addEventListener('click', async () => {
        if (!pdfDoc || !window.Tesseract) return;
        btnRunOcrPage.disabled = true;
        btnRunOcrAll.disabled = true;
        ocrStatusBanner.classList.remove('d-none');
        ocrStatusBanner.textContent = 'Initializing in-browser Tesseract OCR for all pages...';
        try {
            const workerBlobUrl = await ensureTesseractWorkerBlob();
            const offCanvas = document.createElement('canvas');
            const offCtx = offCanvas.getContext('2d');
            let totalAdded = 0;
            for (let p = 1; p <= pdfDoc.numPages; p++) {
                const page = await pdfDoc.getPage(p);
                const viewport = page.getViewport({ scale: 1.5 });
                offCanvas.width = viewport.width;
                offCanvas.height = viewport.height;
                await page.render({ canvasContext: offCtx, viewport }).promise;
                totalAdded += await runOcrForPage(p, offCanvas, workerBlobUrl);
            }
            ocrStatusBanner.textContent = `OCR complete across all ${pdfDoc.numPages} page(s): flagged ${totalAdded} PII token(s).`;
            drawOverlayBoxes();
            renderRedactionSidebar();
            showToast(`Full-document OCR flagged ${totalAdded} PII token(s).`, 'success');
        } catch (err) {
            ocrStatusBanner.textContent = 'OCR error: ' + err.message;
        } finally {
            btnRunOcrPage.disabled = false;
            btnRunOcrAll.disabled = false;
        }
    });

    btnResetPdf.addEventListener('click', () => {
        pdfDoc = null;
        pageBoxes = {};
        pdfRedactorInput.value = '';
        redactorWorkspace.classList.add('d-none');
        pdfUploadZone.classList.remove('d-none');
        ocrStatusBanner.classList.add('d-none');
    });

    btnExportRedacted.addEventListener('click', async () => {
        if (!pdfDoc) return;
        btnExportRedacted.disabled = true;
        exportPdfProgress.classList.remove('d-none');
        exportPdfBar.style.width = '5%';

        try {
            const outDoc = await PDFLib.PDFDocument.create();
            if (stripMetadataChk.checked) {
                outDoc.setTitle('');
                outDoc.setAuthor('');
                outDoc.setSubject('');
                outDoc.setKeywords([]);
                outDoc.setCreator('');
                outDoc.setProducer('');
            }

            const offCanvas = document.createElement('canvas');
            const offCtx = offCanvas.getContext('2d');

            for (let p = 1; p <= pdfDoc.numPages; p++) {
                const pct = Math.round((p / pdfDoc.numPages) * 90);
                exportPdfBar.style.width = pct + '%';
                exportPdfText.textContent = `Rasterizing & scrubbing Page ${p} of ${pdfDoc.numPages}...`;

                const page = await pdfDoc.getPage(p);
                const viewport = page.getViewport({ scale: 2.0 });
                offCanvas.width = viewport.width;
                offCanvas.height = viewport.height;
                await page.render({ canvasContext: offCtx, viewport }).promise;

                // Paint irreversible solid black pixel blocks over active redactions
                const boxes = (pageBoxes[p] || []).filter(b => b.enabled);
                offCtx.fillStyle = '#000000';
                for (const b of boxes) {
                    offCtx.fillRect(
                        Math.floor(b.x * offCanvas.width),
                        Math.floor(b.y * offCanvas.height),
                        Math.ceil(b.w * offCanvas.width),
                        Math.ceil(b.h * offCanvas.height)
                    );
                }

                const pngDataUrl = offCanvas.toDataURL('image/png');
                const pngImg = await outDoc.embedPng(pngDataUrl);
                const origVp = page.getViewport({ scale: 1.0 });
                const newPage = outDoc.addPage([origVp.width, origVp.height]);
                newPage.drawImage(pngImg, { x: 0, y: 0, width: origVp.width, height: origVp.height });
            }

            exportPdfBar.style.width = '100%';
            exportPdfText.textContent = 'Finalizing sanitized PDF...';

            const pdfBytes = await outDoc.save();
            const blob = new Blob([pdfBytes], { type: 'application/pdf' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `${pdfFileName.replace(/\.pdf$/i, '')}-redacted.pdf`;
            a.click();
            setTimeout(() => URL.revokeObjectURL(url), 5000);
            showToast('Sanitized PDF exported with irreversible redactions!', 'success');
        } catch (err) {
            showToast('Export failed: ' + err.message, 'danger');
        } finally {
            btnExportRedacted.disabled = false;
            setTimeout(() => exportPdfProgress.classList.add('d-none'), 1500);
        }
    });
});
</script>
@endpush
