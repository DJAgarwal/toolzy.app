@extends('layouts.app')

@push('styles')
<style>
.pdf-drop-zone {
    border: 2px dashed #0d6efd;
    background-color: #f8fafc;
    border-radius: 12px;
    padding: 36px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
}
.pdf-drop-zone:hover, .pdf-drop-zone.drag-over {
    background-color: #eff6ff;
    border-color: #0b5ed7;
}
.page-thumb-card {
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    background: #fff;
    transition: all 0.15s ease;
}
.page-thumb-card.selected {
    border-color: #0d6efd;
    background: #eff6ff;
}
.page-thumb-wrap {
    height: 185px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    border-radius: 6px;
    overflow: hidden;
    padding: 6px;
}
.page-thumb-wrap img {
    max-width: 100%;
    max-height: 100%;
    box-shadow: 0 2px 6px rgba(0,0,0,0.12);
    transition: transform 0.2s ease;
}
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side Privacy: Sensitive contracts, tax forms, and PDFs never leave your device. Page thumbnails, splitting, rotation, and reordering happen locally inside your browser." />

    <p class="text-muted mb-4">
        Visually <strong>split, extract pages, rotate (90°/180°/270°), reorder, duplicate, or delete PDF pages</strong> cleanly offline with zero server uploads, zero file-count limits, and lossless vector quality.
    </p>

    <!-- Upload Zone -->
    <div id="splitUploadZone" class="pdf-drop-zone mb-4">
        <input type="file" id="splitPdfInput" accept="application/pdf" class="d-none">
        <i class="bi bi-scissors text-primary" style="font-size: 3rem;"></i>
        <h5 class="fw-bold text-dark mt-2 mb-1">Select or Drop a PDF Document to Split, Rotate or Reorder</h5>
        <p class="text-muted small mb-2">Preserves original vector fonts, clickable links, and high resolution.</p>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill" id="splitUploadStatus">
            <i class="bi bi-shield-check me-1"></i> Lossless Local Processing (Zero Uploads)
        </span>
    </div>

    <!-- Workspace -->
    <div id="splitWorkspace" class="d-none">
        <!-- Control Bar -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body py-3">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-5">
                        <div class="d-flex flex-wrap gap-1 align-items-center">
                            <span class="small fw-bold text-muted me-1">Select:</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary sel-preset" data-mode="all">All</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary sel-preset" data-mode="none">None</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary sel-preset" data-mode="odd">Odd</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary sel-preset" data-mode="even">Even</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary sel-preset" data-mode="invert">Invert</button>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text fw-semibold">Pages</span>
                            <input type="text" id="pageRangeInput" class="form-control font-monospace" placeholder="e.g. 1-3, 5, 8">
                            <button type="button" id="btnApplyRange" class="btn btn-outline-primary fw-semibold">Select</button>
                        </div>
                    </div>
                    <div class="col-lg-3 text-lg-end">
                        <span class="small fw-bold text-primary me-2" id="pageStatsLabel">0 pages</span>
                        <button type="button" id="btnCloseSplitPdf" class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i> Close</button>
                    </div>
                </div>

                <hr class="my-3">

                <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="button" id="btnRotateSelected" class="btn btn-sm btn-outline-dark">
                            <i class="bi bi-arrow-clockwise me-1"></i>Rotate Selected 90°
                        </button>
                        <button type="button" id="btnDeleteSelected" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash me-1"></i>Remove Selected
                        </button>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="button" id="btnExtractSelected" class="btn btn-sm btn-outline-primary fw-bold">
                            <i class="bi bi-file-earmark-arrow-down me-1"></i>Extract Selected PDF
                        </button>
                        <button type="button" id="btnSplitAllZip" class="btn btn-sm btn-outline-success fw-bold">
                            <i class="bi bi-file-earmark-zip me-1"></i>Split Every Page (ZIP)
                        </button>
                        <button type="button" id="btnSaveFullEdited" class="btn btn-sm btn-primary fw-bold">
                            <i class="bi bi-download me-1"></i>Save Edited PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Grid -->
        <div id="pagesThumbGrid" class="row g-3"></div>
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}" src="https://cdnjs.cloudflare.com/ajax/libs/pdf-lib/1.17.1/pdf-lib.min.js"></script>
<script nonce="{{ $cspNonce }}" src="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.min.js"></script>
<script nonce="{{ $cspNonce }}" src="{{ asset('js/jszip.min.js') }}"></script>
<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', async () => {
    if (window.pdfjsLib) {
        try {
            const wResp = await fetch('https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.worker.min.js');
            const wBlob = new Blob([await wResp.text()], { type: 'application/javascript' });
            pdfjsLib.GlobalWorkerOptions.workerSrc = URL.createObjectURL(wBlob);
        } catch (e) {
            console.warn('PDF worker init fallback:', e);
        }
    }

    const splitUploadZone = document.getElementById('splitUploadZone');
    const splitUploadStatus = document.getElementById('splitUploadStatus');
    const splitPdfInput = document.getElementById('splitPdfInput');
    const splitWorkspace = document.getElementById('splitWorkspace');
    const pageRangeInput = document.getElementById('pageRangeInput');
    const btnApplyRange = document.getElementById('btnApplyRange');
    const pageStatsLabel = document.getElementById('pageStatsLabel');
    const btnCloseSplitPdf = document.getElementById('btnCloseSplitPdf');
    const btnRotateSelected = document.getElementById('btnRotateSelected');
    const btnDeleteSelected = document.getElementById('btnDeleteSelected');
    const btnExtractSelected = document.getElementById('btnExtractSelected');
    const btnSplitAllZip = document.getElementById('btnSplitAllZip');
    const btnSaveFullEdited = document.getElementById('btnSaveFullEdited');
    const pagesThumbGrid = document.getElementById('pagesThumbGrid');

    let sourceBytes = null;
    let sourceName = 'document';
    // Each item: { id, origIndex (0-based), thumbUrl, rotation (0/90/180/270), selected }
    let pagesState = [];

    function renderGrid() {
        const selectedCount = pagesState.filter(p => p.selected).length;
        pageStatsLabel.textContent = `${pagesState.length} page(s) · ${selectedCount} selected`;

        pagesThumbGrid.innerHTML = pagesState.map((p, idx) => `
            <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                <div class="page-thumb-card p-2 h-100 d-flex flex-column ${p.selected ? 'selected' : ''}" data-idx="${idx}">
                    <div class="d-flex justify-content-between align-items-center mb-1 small">
                        <div class="form-check mb-0">
                            <input class="form-check-input page-sel-chk" type="checkbox" data-idx="${idx}" id="chkPg${idx}" ${p.selected ? 'checked' : ''}>
                            <label class="form-check-label fw-bold" for="chkPg${idx}">#${idx + 1}</label>
                        </div>
                        <span class="badge bg-light text-muted border">Orig ${p.origIndex + 1}</span>
                    </div>
                    <div class="page-thumb-wrap mb-2 toggle-card-area" data-idx="${idx}">
                        <img src="${p.thumbUrl}" alt="Page ${idx + 1}" style="transform: rotate(${p.rotation}deg);">
                    </div>
                    <div class="btn-group btn-group-sm mt-auto w-100">
                        <button type="button" class="btn btn-outline-secondary act-left" data-idx="${idx}" ${idx === 0 ? 'disabled' : ''} title="Move Left"><i class="bi bi-chevron-left"></i></button>
                        <button type="button" class="btn btn-outline-secondary act-rot" data-idx="${idx}" title="Rotate 90°"><i class="bi bi-arrow-clockwise"></i></button>
                        <button type="button" class="btn btn-outline-secondary act-dup" data-idx="${idx}" title="Duplicate"><i class="bi bi-files"></i></button>
                        <button type="button" class="btn btn-outline-danger act-del" data-idx="${idx}" title="Delete"><i class="bi bi-x-lg"></i></button>
                        <button type="button" class="btn btn-outline-secondary act-right" data-idx="${idx}" ${idx === pagesState.length - 1 ? 'disabled' : ''} title="Move Right"><i class="bi bi-chevron-right"></i></button>
                    </div>
                </div>
            </div>
        `).join('');

        pagesThumbGrid.querySelectorAll('.page-sel-chk').forEach(chk => {
            chk.addEventListener('change', () => {
                pagesState[parseInt(chk.dataset.idx, 10)].selected = chk.checked;
                renderGrid();
            });
        });
        pagesThumbGrid.querySelectorAll('.toggle-card-area').forEach(area => {
            area.addEventListener('click', () => {
                const i = parseInt(area.dataset.idx, 10);
                pagesState[i].selected = !pagesState[i].selected;
                renderGrid();
            });
        });
        pagesThumbGrid.querySelectorAll('.act-left').forEach(btn => {
            btn.addEventListener('click', () => {
                const i = parseInt(btn.dataset.idx, 10);
                if (i > 0) {
                    [pagesState[i - 1], pagesState[i]] = [pagesState[i], pagesState[i - 1]];
                    renderGrid();
                }
            });
        });
        pagesThumbGrid.querySelectorAll('.act-right').forEach(btn => {
            btn.addEventListener('click', () => {
                const i = parseInt(btn.dataset.idx, 10);
                if (i < pagesState.length - 1) {
                    [pagesState[i], pagesState[i + 1]] = [pagesState[i + 1], pagesState[i]];
                    renderGrid();
                }
            });
        });
        pagesThumbGrid.querySelectorAll('.act-rot').forEach(btn => {
            btn.addEventListener('click', () => {
                const i = parseInt(btn.dataset.idx, 10);
                pagesState[i].rotation = (pagesState[i].rotation + 90) % 360;
                renderGrid();
            });
        });
        pagesThumbGrid.querySelectorAll('.act-dup').forEach(btn => {
            btn.addEventListener('click', () => {
                const i = parseInt(btn.dataset.idx, 10);
                pagesState.splice(i + 1, 0, { ...pagesState[i], id: Date.now() + Math.random() });
                renderGrid();
            });
        });
        pagesThumbGrid.querySelectorAll('.act-del').forEach(btn => {
            btn.addEventListener('click', () => {
                if (pagesState.length <= 1) {
                    showToast('At least one page must remain in the PDF.', 'warning');
                    return;
                }
                pagesState.splice(parseInt(btn.dataset.idx, 10), 1);
                renderGrid();
            });
        });
    }

    async function openPdf(file) {
        try {
            sourceName = file.name.replace(/\.pdf$/i, '') || 'document';
            const buf = await file.arrayBuffer();
            sourceBytes = new Uint8Array(buf);

            const pdf = await pdfjsLib.getDocument({ data: sourceBytes.slice() }).promise;
            pagesState = [];
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');

            for (let p = 1; p <= pdf.numPages; p++) {
                splitUploadStatus.textContent = `Rendering page thumbnail ${p} of ${pdf.numPages}...`;
                const page = await pdf.getPage(p);
                const vp = page.getViewport({ scale: 0.45 });
                canvas.width = vp.width;
                canvas.height = vp.height;
                await page.render({ canvasContext: ctx, viewport: vp }).promise;
                pagesState.push({
                    id: p,
                    origIndex: p - 1,
                    thumbUrl: canvas.toDataURL('image/png'),
                    rotation: 0,
                    selected: true
                });
            }

            splitUploadStatus.innerHTML = '<i class="bi bi-shield-check me-1"></i> Lossless Local Processing (Zero Uploads)';
            splitUploadZone.classList.add('d-none');
            splitWorkspace.classList.remove('d-none');
            renderGrid();
            showToast(`Loaded ${pdf.numPages} page(s) locally.`, 'success');
        } catch (err) {
            splitUploadStatus.innerHTML = '<i class="bi bi-shield-check me-1"></i> Lossless Local Processing (Zero Uploads)';
            showToast('Failed to read PDF: ' + err.message, 'danger');
        }
    }

    async function buildPdfFromPages(subset) {
        const srcDoc = await PDFLib.PDFDocument.load(sourceBytes);
        const outDoc = await PDFLib.PDFDocument.create();
        for (const item of subset) {
            const [copied] = await outDoc.copyPages(srcDoc, [item.origIndex]);
            if (item.rotation) {
                const existing = copied.getRotation().angle || 0;
                copied.setRotation(PDFLib.degrees((existing + item.rotation) % 360));
            }
            outDoc.addPage(copied);
        }
        return await outDoc.save();
    }

    function downloadBytes(bytes, filename) {
        const blob = new Blob([bytes], { type: 'application/pdf' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        a.click();
        setTimeout(() => URL.revokeObjectURL(url), 4000);
    }

    splitUploadZone.addEventListener('click', () => splitPdfInput.click());
    splitUploadZone.addEventListener('dragover', (e) => { e.preventDefault(); splitUploadZone.classList.add('drag-over'); });
    splitUploadZone.addEventListener('dragleave', () => splitUploadZone.classList.remove('drag-over'));
    splitUploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        splitUploadZone.classList.remove('drag-over');
        if (e.dataTransfer.files[0]) openPdf(e.dataTransfer.files[0]);
    });
    splitPdfInput.addEventListener('change', (e) => {
        if (e.target.files[0]) openPdf(e.target.files[0]);
    });

    document.querySelectorAll('.sel-preset').forEach(btn => {
        btn.addEventListener('click', () => {
            const m = btn.dataset.mode;
            pagesState.forEach((p, idx) => {
                if (m === 'all') p.selected = true;
                else if (m === 'none') p.selected = false;
                else if (m === 'odd') p.selected = (idx % 2 === 0);
                else if (m === 'even') p.selected = (idx % 2 === 1);
                else if (m === 'invert') p.selected = !p.selected;
            });
            renderGrid();
        });
    });

    btnApplyRange.addEventListener('click', () => {
        const raw = pageRangeInput.value.trim();
        if (!raw) return;
        const set = new Set();
        raw.split(',').forEach(part => {
            const tr = part.trim();
            const range = tr.match(/^(\d+)\s*-\s*(\d+)$/);
            if (range) {
                const a = Math.max(1, parseInt(range[1], 10));
                const b = Math.min(pagesState.length, parseInt(range[2], 10));
                for (let k = Math.min(a, b); k <= Math.max(a, b); k++) set.add(k - 1);
            } else if (/^\d+$/.test(tr)) {
                const num = parseInt(tr, 10);
                if (num >= 1 && num <= pagesState.length) set.add(num - 1);
            }
        });
        pagesState.forEach((p, idx) => { p.selected = set.has(idx); });
        renderGrid();
    });
    pageRangeInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            btnApplyRange.click();
        }
    });

    btnRotateSelected.addEventListener('click', () => {
        pagesState.forEach(p => { if (p.selected) p.rotation = (p.rotation + 90) % 360; });
        renderGrid();
    });

    btnDeleteSelected.addEventListener('click', () => {
        const remaining = pagesState.filter(p => !p.selected);
        if (!remaining.length) {
            showToast('Cannot delete every page from the PDF.', 'warning');
            return;
        }
        pagesState = remaining;
        renderGrid();
    });

    btnExtractSelected.addEventListener('click', async () => {
        const chosen = pagesState.filter(p => p.selected);
        if (!chosen.length) { showToast('Select at least one page to extract.', 'warning'); return; }
        const bytes = await buildPdfFromPages(chosen);
        downloadBytes(bytes, `${sourceName}-extracted.pdf`);
        showToast(`Extracted ${chosen.length} page(s)!`, 'success');
    });

    btnSaveFullEdited.addEventListener('click', async () => {
        const bytes = await buildPdfFromPages(pagesState);
        downloadBytes(bytes, `${sourceName}-edited.pdf`);
        showToast('Saved edited PDF!', 'success');
    });

    btnSplitAllZip.addEventListener('click', async () => {
        const chosen = pagesState.filter(p => p.selected);
        const target = chosen.length ? chosen : pagesState;
        const zip = new JSZip();
        const srcDoc = await PDFLib.PDFDocument.load(sourceBytes);
        for (let i = 0; i < target.length; i++) {
            const outDoc = await PDFLib.PDFDocument.create();
            const [copied] = await outDoc.copyPages(srcDoc, [target[i].origIndex]);
            if (target[i].rotation) {
                const existing = copied.getRotation().angle || 0;
                copied.setRotation(PDFLib.degrees((existing + target[i].rotation) % 360));
            }
            outDoc.addPage(copied);
            zip.file(`${sourceName}-page-${String(i + 1).padStart(2, '0')}.pdf`, await outDoc.save());
        }
        const zipBlob = await zip.generateAsync({ type: 'blob' });
        const url = URL.createObjectURL(zipBlob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `${sourceName}-split-pages.zip`;
        a.click();
        setTimeout(() => URL.revokeObjectURL(url), 5000);
        showToast(`Split into ${target.length} individual PDFs in ZIP!`, 'success');
    });

    btnCloseSplitPdf.addEventListener('click', () => {
        sourceBytes = null;
        pagesState = [];
        splitPdfInput.value = '';
        splitWorkspace.classList.add('d-none');
        splitUploadZone.classList.remove('d-none');
    });
});
</script>
@endpush
