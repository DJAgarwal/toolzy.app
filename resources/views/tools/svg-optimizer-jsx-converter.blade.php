@extends('layouts.app')

@push('styles')
<style>
.svg-preview-box {
    min-height: 180px;
    border-radius: 10px;
    border: 1px solid #dee2e6;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.svg-bg-checker {
    background-image:
        linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
        linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
        linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
    background-size: 16px 16px;
    background-position: 0 0, 0 8px, 8px -8px, -8px 0;
    background-color: #fff;
}
.svg-bg-dark { background-color: #0f172a; color: #f8fafc; }
.svg-bg-light { background-color: #ffffff; color: #0f172a; }
.svg-preview-box svg {
    max-width: 100%;
    max-height: 150px;
    width: auto;
    height: auto;
}
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side Privacy: Your brand logos, Figma exports, and SVGs never leave your browser." />

    <p class="text-muted mb-4">
        Optimize bloated Figma, Illustrator, and Sketch SVGs locally in your browser—strip editor metadata and unsafe script tags, round decimal precision, convert fills to <code>currentColor</code>, and export clean <strong>SVG</strong>, <strong>React JSX / TSX</strong>, <strong>CSS Data URI</strong>, or <strong>Vue 3 SFC</strong> code.
    </p>

    <!-- Sample & Upload Bar -->
    <div class="d-flex flex-wrap gap-2 align-items-center mb-4 p-3 rounded-3 bg-light border">
        <span class="small fw-bold text-uppercase text-muted me-1"><i class="bi bi-bezier2 me-1 text-primary"></i>Samples:</span>
        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill svg-sample" data-sample="figma">Bloated Figma Icon</button>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill svg-sample" data-sample="badge">Multi-Color Shield SVG</button>
        <div class="ms-auto">
            <label for="svgFileInput" class="btn btn-sm btn-outline-dark rounded-pill mb-0">
                <i class="bi bi-upload me-1"></i>Upload .SVG
                <input type="file" id="svgFileInput" class="d-none" accept=".svg,image/svg+xml">
            </label>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left: Input & Optimization Options -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-code-slash text-primary me-2"></i>Raw SVG Input</h6>
                    <button type="button" id="btnClearSvg" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </div>
                <div class="card-body d-flex flex-column">
                    <textarea id="svgRawInput" class="form-control font-monospace small mb-3" rows="11" spellcheck="false" placeholder="Paste your <svg>...</svg> markup here..."></textarea>

                    <div class="row g-2 small mb-2">
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input svg-opt" type="checkbox" id="optStripMeta" checked>
                                <label class="form-check-label" for="optStripMeta">Strip Editor Metadata</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input svg-opt" type="checkbox" id="optRemoveEmptyGroups" checked>
                                <label class="form-check-label" for="optRemoveEmptyGroups">Remove Empty &lt;g&gt;</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input svg-opt" type="checkbox" id="optRemoveComments" checked>
                                <label class="form-check-label" for="optRemoveComments">Strip XML &amp; Comments</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input svg-opt" type="checkbox" id="optCurrentColor">
                                <label class="form-check-label" for="optCurrentColor">Use <code>currentColor</code></label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input svg-opt" type="checkbox" id="optMinify" checked>
                                <label class="form-check-label" for="optMinify">Minify Whitespace</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2">
                                <label for="optPrecision" class="small fw-semibold mb-0">Decimals:</label>
                                <select id="optPrecision" class="form-select form-select-sm" style="width: auto;">
                                    <option value="none">Keep</option>
                                    <option value="1">1</option>
                                    <option value="2" selected>2</option>
                                    <option value="3">3</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Preview, Size Savings & Output Tabs -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                        <div class="small">
                            <span class="badge bg-secondary me-1">Original: <span id="statOrigBytes">0 B</span></span>
                            <span class="badge bg-primary me-1">Optimized: <span id="statOptBytes">0 B</span></span>
                            <span class="badge bg-success" id="statPctSaved">0% Saved</span>
                        </div>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-secondary preview-bg active" data-bg="svg-bg-checker">Checker</button>
                            <button type="button" class="btn btn-outline-secondary preview-bg" data-bg="svg-bg-light">Light</button>
                            <button type="button" class="btn btn-outline-secondary preview-bg" data-bg="svg-bg-dark">Dark</button>
                        </div>
                    </div>
                    <div id="svgPreviewBox" class="svg-preview-box svg-bg-checker"></div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active fw-semibold svg-tab" data-mode="svg" data-bs-toggle="tab" data-bs-target="#tab-out-svg">Optimized SVG</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link fw-semibold svg-tab" data-mode="jsx" data-bs-toggle="tab" data-bs-target="#tab-out-jsx">React JSX / TSX</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link fw-semibold svg-tab" data-mode="css" data-bs-toggle="tab" data-bs-target="#tab-out-css">CSS Data URI</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link fw-semibold svg-tab" data-mode="vue" data-bs-toggle="tab" data-bs-target="#tab-out-vue">Vue 3 SFC</button>
                        </li>
                    </ul>
                    <div class="d-flex gap-2">
                        <button type="button" id="btnCopySvgOut" class="btn btn-sm btn-primary"><i class="bi bi-clipboard me-1"></i>Copy</button>
                        <button type="button" id="btnDownloadSvg" class="btn btn-sm btn-outline-success"><i class="bi bi-download me-1"></i>.SVG</button>
                    </div>
                </div>
                <div class="card-body tab-content">
                    <div class="tab-pane fade show active" id="tab-out-svg">
                        <textarea id="outSvgText" class="form-control font-monospace small bg-light" rows="10" readonly></textarea>
                    </div>
                    <div class="tab-pane fade" id="tab-out-jsx">
                        <textarea id="outJsxText" class="form-control font-monospace small bg-light" rows="10" readonly></textarea>
                    </div>
                    <div class="tab-pane fade" id="tab-out-css">
                        <textarea id="outCssText" class="form-control font-monospace small bg-light" rows="10" readonly></textarea>
                    </div>
                    <div class="tab-pane fade" id="tab-out-vue">
                        <textarea id="outVueText" class="form-control font-monospace small bg-light" rows="10" readonly></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', () => {
    const SAMPLES = {
        figma: `\x3C?xml version="1.0" encoding="utf-8"?>
<!-- Generator: Figma / Illustrator Export -->
<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="48" height="48" viewBox="0 0 48.0000 48.0000" fill="none">
  <metadata>Created with bloated export settings</metadata>
  <defs></defs>
  <g id="empty-wrapper"></g>
  <g id="Icon">
    <path d="M24.0001 4.12345L42.87654 14.99999V33.00001L24.00000 43.87654L5.12345 33.00001V14.99999L24.0001 4.12345Z" stroke="#0d6efd" stroke-width="3.000" stroke-linecap="round" stroke-linejoin="round" fill="none" />
    <circle cx="24.0000" cy="24.0000" r="6.5000" fill="#0d6efd" />
  </g>
</svg>`,
        badge: `<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64" fill="none">
  <!-- Security Shield -->
  <path d="M32 6L10 15V30C10 43.5 19.4 55.8 32 59C44.6 55.8 54 43.5 54 30V15L32 6Z" fill="#dbeafe" stroke="#1d4ed8" stroke-width="3" stroke-linejoin="round"/>
  <path d="M23 32L29.5 38.5L42 25" stroke="#16a34a" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
</svg>`
    };

    const svgRawInput = document.getElementById('svgRawInput');
    const svgFileInput = document.getElementById('svgFileInput');
    const btnClearSvg = document.getElementById('btnClearSvg');
    const optStripMeta = document.getElementById('optStripMeta');
    const optRemoveEmptyGroups = document.getElementById('optRemoveEmptyGroups');
    const optRemoveComments = document.getElementById('optRemoveComments');
    const optCurrentColor = document.getElementById('optCurrentColor');
    const optMinify = document.getElementById('optMinify');
    const optPrecision = document.getElementById('optPrecision');

    const statOrigBytes = document.getElementById('statOrigBytes');
    const statOptBytes = document.getElementById('statOptBytes');
    const statPctSaved = document.getElementById('statPctSaved');
    const svgPreviewBox = document.getElementById('svgPreviewBox');

    const outSvgText = document.getElementById('outSvgText');
    const outJsxText = document.getElementById('outJsxText');
    const outCssText = document.getElementById('outCssText');
    const outVueText = document.getElementById('outVueText');
    const btnCopySvgOut = document.getElementById('btnCopySvgOut');
    const btnDownloadSvg = document.getElementById('btnDownloadSvg');

    let activeTab = 'svg';

    function roundNumbersInAttr(str, decimals) {
        if (decimals === 'none') return str;
        const p = parseInt(decimals, 10);
        return str.replace(/-?\d+\.\d+/g, (num) => {
            const val = parseFloat(num);
            return Number.isFinite(val) ? String(Number(val.toFixed(p))) : num;
        });
    }

    function sanitizeAndCleanSvg(raw) {
        let src = raw.trim();
        if (!src) return '';
        if (optRemoveComments.checked) {
            src = src.replace(/<\?xml[\s\S]*?\?>/gi, '').replace(/<!DOCTYPE[\s\S]*?>/gi, '').replace(/<!--[\s\S]*?-->/g, '').trim();
        }
        const parser = new DOMParser();
        const doc = parser.parseFromString(src, 'image/svg+xml');
        const svgEl = doc.querySelector('svg');
        if (!svgEl || doc.querySelector('parsererror')) return null;

        // Remove unsafe script tags and editor metadata nodes
        svgEl.querySelectorAll('script, foreignObject').forEach(n => n.remove());
        if (optStripMeta.checked) {
            svgEl.querySelectorAll('metadata, title, desc').forEach(n => n.remove());
        }

        // Clean attributes across all elements
        const walk = (node) => {
            if (node.nodeType !== 1) return;
            for (const attr of Array.from(node.attributes)) {
                const name = attr.name;
                if (/^on/i.test(name)) {
                    node.removeAttribute(name);
                    continue;
                }
                if (optStripMeta.checked && (/^(inkscape:|sodipodi:|sketch:|data-name)/i.test(name) || name === 'xmlns:xlink')) {
                    if (!svgEl.innerHTML.includes('xlink:href')) {
                        node.removeAttribute(name);
                        continue;
                    }
                }
                if (optCurrentColor.checked && (name === 'fill' || name === 'stroke') && attr.value !== 'none' && attr.value !== 'transparent') {
                    node.setAttribute(name, 'currentColor');
                }
                if (['d', 'points', 'viewBox', 'cx', 'cy', 'r', 'rx', 'ry', 'x', 'y', 'x1', 'y1', 'x2', 'y2', 'width', 'height', 'stroke-width'].includes(name)) {
                    node.setAttribute(name, roundNumbersInAttr(attr.value, optPrecision.value));
                }
            }
            Array.from(node.children).forEach(walk);
        };
        walk(svgEl);

        if (optRemoveEmptyGroups.checked) {
            for (let pass = 0; pass < 3; pass++) {
                svgEl.querySelectorAll('g, defs').forEach(g => {
                    if (g.children.length === 0 && !g.textContent.trim()) g.remove();
                });
            }
        }

        const serializer = new XMLSerializer();
        let out = serializer.serializeToString(svgEl);
        if (optMinify.checked) {
            out = out.replace(/>\s+</g, '><').replace(/\s{2,}/g, ' ').trim();
        }
        return out;
    }

    function svgToJsx(svgStr) {
        let jsx = svgStr.replace(/\s([A-Za-z][A-Za-z0-9:-]*)=/g, (full, attr) => {
            if (attr === 'class') return ' className=';
            if (attr === 'for') return ' htmlFor=';
            if (attr === 'xmlns:xlink') return ' xmlnsXlink=';
            if (attr === 'xlink:href') return ' xlinkHref=';
            if (attr.startsWith('data-') || attr.startsWith('aria-') || !attr.includes('-')) return full;
            const camel = attr.replace(/-([a-z])/gi, (_, c) => c.toUpperCase());
            return ' ' + camel + '=';
        });

        jsx = jsx.replace(/<svg([^>]*)>/i, '<svg$1 {...props}>');
        return `import React from 'react';\n\nexport const IconComponent: React.FC<React.SVGProps<SVGSVGElement>> = (props) => (\n  ${jsx}\n);\n`;
    }

    function svgToCssDataUri(svgStr) {
        const encoded = encodeURIComponent(svgStr)
            .replace(/'/g, '%27')
            .replace(/"/g, '%22');
        return `.icon-svg {\n  display: inline-block;\n  background-image: url("data:image/svg+xml,${encoded}");\n  background-repeat: no-repeat;\n  background-size: contain;\n}`;
    }

    function runOptimize() {
        const raw = svgRawInput.value || '';
        const origBytes = new Blob([raw]).size;
        statOrigBytes.textContent = origBytes + ' B';

        if (!raw.trim()) {
            svgPreviewBox.innerHTML = '<span class="text-muted small">Preview appears here</span>';
            outSvgText.value = '';
            outJsxText.value = '';
            outCssText.value = '';
            outVueText.value = '';
            statOptBytes.textContent = '0 B';
            statPctSaved.textContent = '0% Saved';
            return;
        }

        const cleaned = sanitizeAndCleanSvg(raw);
        if (!cleaned) {
            svgPreviewBox.innerHTML = '<span class="text-danger small">Invalid SVG markup. Make sure &lt;svg&gt; root tag is valid.</span>';
            return;
        }

        svgPreviewBox.innerHTML = cleaned;
        outSvgText.value = cleaned;
        outJsxText.value = svgToJsx(cleaned);
        outCssText.value = svgToCssDataUri(cleaned);
        outVueText.value = `<template>\n  ${cleaned}\n</template>\n`;

        const optBytes = new Blob([cleaned]).size;
        const saved = Math.max(0, origBytes - optBytes);
        const pct = origBytes > 0 ? Math.round((saved / origBytes) * 100) : 0;
        statOptBytes.textContent = optBytes + ' B';
        statPctSaved.textContent = pct + '% Saved';
    }

    svgRawInput.addEventListener('input', runOptimize);
    document.querySelectorAll('.svg-opt').forEach(el => el.addEventListener('change', runOptimize));
    optPrecision.addEventListener('change', runOptimize);

    document.querySelectorAll('.svg-sample').forEach(btn => {
        btn.addEventListener('click', () => {
            svgRawInput.value = SAMPLES[btn.dataset.sample] || '';
            runOptimize();
        });
    });

    svgFileInput.addEventListener('change', async (e) => {
        const f = e.target.files[0];
        if (!f) return;
        svgRawInput.value = await f.text();
        runOptimize();
        e.target.value = '';
    });

    btnClearSvg.addEventListener('click', () => { svgRawInput.value = ''; runOptimize(); });

    document.querySelectorAll('.preview-bg').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.preview-bg').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            svgPreviewBox.className = 'svg-preview-box ' + btn.dataset.bg;
        });
    });

    document.querySelectorAll('.svg-tab').forEach(tab => {
        tab.addEventListener('click', () => { activeTab = tab.dataset.mode; });
    });

    btnCopySvgOut.addEventListener('click', () => {
        const map = { svg: outSvgText, jsx: outJsxText, css: outCssText, vue: outVueText };
        const val = map[activeTab]?.value || '';
        if (!val) return;
        copyToClipboard(val, btnCopySvgOut, 'Copied!');
    });

    btnDownloadSvg.addEventListener('click', () => {
        if (!outSvgText.value) return;
        const blob = new Blob([outSvgText.value], { type: 'image/svg+xml' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'optimized.svg';
        a.click();
        setTimeout(() => URL.revokeObjectURL(url), 4000);
    });

    svgRawInput.value = SAMPLES.figma;
    runOptimize();
});
</script>
@endpush
