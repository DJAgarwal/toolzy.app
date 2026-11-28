@extends('layouts.app')

@push('styles')
<style>
.doc-preview-shell {
    background: #e2e8f0;
    padding: 20px;
    border-radius: 10px;
    max-height: 640px;
    overflow-y: auto;
}
.doc-paper {
    background: #ffffff;
    color: #1e293b;
    max-width: 794px;
    margin: 0 auto;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.14);
    border-radius: 4px;
    min-height: 500px;
    line-height: 1.6;
}
.doc-paper h1, .doc-paper h2, .doc-paper h3 {
    color: var(--doc-accent, #0d6efd);
    margin-top: 1.1em;
    margin-bottom: 0.45em;
    font-weight: 700;
}
.doc-paper h1:first-child { margin-top: 0; }
.doc-paper h1 { font-size: 1.85rem; border-bottom: 2px solid var(--doc-accent, #0d6efd); padding-bottom: 6px; }
.doc-paper h2 { font-size: 1.35rem; }
.doc-paper table {
    width: 100%;
    border-collapse: collapse;
    margin: 14px 0;
    font-size: 0.92rem;
}
.doc-paper th, .doc-paper td {
    border: 1px solid #cbd5e1;
    padding: 8px 10px;
    text-align: left;
}
.doc-paper th {
    background: #f8fafc;
    font-weight: 700;
}
.doc-paper pre {
    background: #0f172a;
    color: #f8fafc;
    padding: 12px 14px;
    border-radius: 6px;
    overflow-x: auto;
    font-size: 0.85rem;
}
.doc-paper code {
    background: #f1f5f9;
    padding: 2px 5px;
    border-radius: 4px;
    font-size: 0.88em;
}
.doc-paper pre code {
    background: transparent;
    padding: 0;
    color: inherit;
}
.doc-paper blockquote {
    border-left: 4px solid var(--doc-accent, #0d6efd);
    background: #f8fafc;
    padding: 8px 14px;
    margin: 12px 0;
    color: #475569;
}
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side Studio: Invoices, resumes, and documentation render locally inside your browser—export true selectable-text vector PDFs with zero uploads and zero watermarks." />

    <p class="text-muted mb-4">
        Write or paste <strong>Markdown</strong> or <strong>HTML</strong>, choose a clean document layout (Invoice, README, Resume, Proposal), customize typography, margins, and accent colors, and export a <strong>crisp vector-text PDF</strong> or standalone HTML file.
    </p>

    <!-- Presets & Controls Bar -->
    <div class="d-flex flex-wrap gap-2 align-items-center mb-4 p-3 rounded-3 bg-light border">
        <span class="small fw-bold text-uppercase text-muted me-1"><i class="bi bi-file-richtext me-1 text-primary"></i>Templates:</span>
        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill doc-tpl" data-tpl="invoice">Freelancer Invoice</button>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill doc-tpl" data-tpl="readme">Technical Spec / README</button>
        <button type="button" class="btn btn-sm btn-outline-dark rounded-pill doc-tpl" data-tpl="resume">Clean Developer CV</button>
        <button type="button" class="btn btn-sm btn-outline-info text-dark rounded-pill doc-tpl" data-tpl="proposal">Client Proposal</button>

        <div class="ms-auto d-flex flex-wrap gap-2 align-items-center">
            <select id="inputFormatSelect" class="form-select form-select-sm" style="width: auto;">
                <option value="md" selected>Markdown Mode</option>
                <option value="html">Raw HTML Mode</option>
            </select>
            <label for="mdUploadInput" class="btn btn-sm btn-outline-secondary mb-0">
                <i class="bi bi-upload me-1"></i>Load .md/.html
                <input type="file" id="mdUploadInput" class="d-none" accept=".md,.markdown,.html,.htm,.txt">
            </label>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left: Source & Layout Settings -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Document Source</h6>
                    <button type="button" id="btnClearDoc" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </div>
                <div class="card-body d-flex flex-column">
                    <textarea id="docSourceInput" class="form-control font-monospace small mb-3 flex-grow-1" rows="16" spellcheck="false"></textarea>

                    <div class="row g-2 small">
                        <div class="col-6 col-md-4">
                            <label for="pageSizeSelect" class="form-label fw-bold text-muted mb-1">Page Size</label>
                            <select id="pageSizeSelect" class="form-select form-select-sm">
                                <option value="A4" selected>A4 (210×297mm)</option>
                                <option value="Letter">US Letter</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-4">
                            <label for="pageMarginSelect" class="form-label fw-bold text-muted mb-1">Margins</label>
                            <select id="pageMarginSelect" class="form-select form-select-sm">
                                <option value="12mm">Narrow (12mm)</option>
                                <option value="18mm" selected>Normal (18mm)</option>
                                <option value="25mm">Wide (25mm)</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-4">
                            <label for="docFontSelect" class="form-label fw-bold text-muted mb-1">Font Family</label>
                            <select id="docFontSelect" class="form-select form-select-sm">
                                <option value="sans" selected>Clean Sans</option>
                                <option value="serif">Editorial Serif</option>
                                <option value="mono">Dev Monospace</option>
                            </select>
                        </div>
                        <div class="col-8">
                            <label for="docTitleHeaderInput" class="form-label fw-bold text-muted mb-1">PDF Filename / Header</label>
                            <input type="text" id="docTitleHeaderInput" class="form-control form-control-sm" value="document-export">
                        </div>
                        <div class="col-4">
                            <label for="docAccentInput" class="form-label fw-bold text-muted mb-1">Accent Color</label>
                            <input type="color" id="docAccentInput" class="form-control form-control-color form-control-sm w-100" value="#0d6efd">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Live Print Preview & Export -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-pdf text-danger me-2"></i>Live Clean Print Preview</h6>
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="button" id="btnCopyCleanHtml" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-code me-1"></i>Copy HTML
                        </button>
                        <button type="button" id="btnDownloadHtmlFile" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download me-1"></i>Download HTML
                        </button>
                        <button type="button" id="btnExportCleanPdf" class="btn btn-sm btn-primary fw-bold">
                            <i class="bi bi-printer-fill me-1"></i>Save / Print Vector PDF
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="doc-preview-shell">
                        <div id="docPaperPreview" class="doc-paper"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<iframe id="printPdfFrame" class="d-none" title="Print PDF Frame"></iframe>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', () => {
    const TEMPLATES = {
        invoice: `# INVOICE #INV-2026-042

**From:** Alex Rivera Studio (alex@studio.dev)
**Bill To:** Northstar SaaS Inc.
**Issue Date:** Nov 28, 2026  |  **Due Date:** Dec 12, 2026

---

## Services Rendered

| Description | Hours | Rate | Total |
| :--- | :---: | :---: | ---: |
| Backend API Architecture & PostgreSQL Indexing | 14 | $95.00 | $1,330.00 |
| RAG Search Pipeline & Tokenizer Cost Audit | 8 | $95.00 | $760.00 |
| Security Hardening (Docker + Nginx TLS) | 4 | $95.00 | $380.00 |

> **Subtotal:** $2,470.00  
> **Tax (0%):** $0.00  
> **Total Due:** **$2,470.00 USD**

### Payment Notes
- Bank / ACH routing details provided on client onboarding agreement.
- Thank you for your business!`,
        readme: `# Toolzy Microservice Architecture Spec

> **Status:** Production Ready  |  **Owner:** Platform Team

## Overview
This service processes incoming webhook events asynchronously via Redis queues with exponential backoff and idempotency keys.

## Key Requirements
- [x] TLS 1.3 enforced at Nginx edge reverse proxy
- [x] Non-root Docker runtime user with \`read_only: true\`
- [x] Strict JSON Schema validation on all LLM tool calls

\`\`\`bash
# Run migrations & verify health endpoint
php artisan migrate --force
curl -sf https://api.example.com/healthz
\`\`\``,
        resume: `# Jordan Lee — Senior Full-Stack Engineer

San Francisco, CA  |  jordan@example.dev  |  github.com/jordanlee

## Summary
Backend & AI systems engineer with 7+ years building high-throughput Laravel, PostgreSQL, and browser-WASM web applications.

## Experience

### Lead Engineer — CloudForge (2023 – Present)
- Reduced p95 query latency by **68%** using partial composite indexes and EXPLAIN ANALYZE audits.
- Built offline-first RAG search tools running WebAssembly neural embeddings inside user browsers.

### Software Engineer — StackPulse (2020 – 2023)
- Scaled multi-tenant API gateways to 45M requests/day across containerized Docker clusters.

## Skills
PHP / Laravel, TypeScript, PostgreSQL, Docker, Nginx, RAG & LLM Context Optimization`,
        proposal: `# Q1 Web Performance & AI Search Proposal

Prepared for **Acme Commerce**

## 1. Objectives
1. Cut database query latency during peak traffic below 35ms.
2. Deploy privacy-first documentation search across 1,200 internal PDFs.

## 2. Milestones & Pricing

| Phase | Deliverable | Timeline | Fee |
| :--- | :--- | :---: | ---: |
| Phase 1 | SQL Slow-Query Audit & Index Rollout | Week 1 | $1,500 |
| Phase 2 | Hybrid BM25 + Vector Search Integration | Weeks 2–3 | $3,200 |`
    };

    const docSourceInput = document.getElementById('docSourceInput');
    const inputFormatSelect = document.getElementById('inputFormatSelect');
    const mdUploadInput = document.getElementById('mdUploadInput');
    const btnClearDoc = document.getElementById('btnClearDoc');
    const pageSizeSelect = document.getElementById('pageSizeSelect');
    const pageMarginSelect = document.getElementById('pageMarginSelect');
    const docFontSelect = document.getElementById('docFontSelect');
    const docTitleHeaderInput = document.getElementById('docTitleHeaderInput');
    const docAccentInput = document.getElementById('docAccentInput');
    const docPaperPreview = document.getElementById('docPaperPreview');
    const btnCopyCleanHtml = document.getElementById('btnCopyCleanHtml');
    const btnDownloadHtmlFile = document.getElementById('btnDownloadHtmlFile');
    const btnExportCleanPdf = document.getElementById('btnExportCleanPdf');
    const printPdfFrame = document.getElementById('printPdfFrame');

    function escapeHtml(s) {
        return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function sanitizeHtmlString(html) {
        const doc = new DOMParser().parseFromString(html, 'text/html');
        doc.querySelectorAll('script, iframe, object, embed').forEach(el => el.remove());
        doc.querySelectorAll('*').forEach(el => {
            for (const attr of Array.from(el.attributes)) {
                if (/^on/i.test(attr.name) || (/^(href|src)$/i.test(attr.name) && /^\s*javascript:/i.test(attr.value))) {
                    el.removeAttribute(attr.name);
                }
            }
        });
        return doc.body.innerHTML;
    }

    function inlineMd(text) {
        let out = escapeHtml(text);
        out = out.replace(/`([^`]+)`/g, '<code>$1</code>');
        out = out.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
        out = out.replace(/__([^_]+)__/g, '<strong>$1</strong>');
        out = out.replace(/\*([^*]+)\*/g, '<em>$1</em>');
        out = out.replace(/~~([^~]+)~~/g, '<del>$1</del>');
        out = out.replace(/!\[([^\]]*)\]\(((?:https?:\/\/|data:image\/)[^\s)]+)\)/g, '<img src="$2" alt="$1" style="max-width:100%;height:auto;">');
        out = out.replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/g, '<a href="$2" target="_blank" rel="noopener">$1</a>');
        return out;
    }

    function markdownToHtml(md) {
        const lines = md.replace(/\r\n/g, '\n').split('\n');
        const out = [];
        let i = 0;

        while (i < lines.length) {
            const line = lines[i];

            // Fenced code block
            if (line.trim().startsWith('```')) {
                const codeLines = [];
                i++;
                while (i < lines.length && !lines[i].trim().startsWith('```')) {
                    codeLines.push(escapeHtml(lines[i]));
                    i++;
                }
                i++;
                out.push(`<pre><code>${codeLines.join('\n')}</code></pre>`);
                continue;
            }

            // Horizontal rule
            if (/^\s*([-*_]){3,}\s*$/.test(line)) {
                out.push('<hr>');
                i++;
                continue;
            }

            // Headings
            const hm = line.match(/^(#{1,6})\s+(.*)$/);
            if (hm) {
                const lvl = hm[1].length;
                out.push(`<h${lvl}>${inlineMd(hm[2])}</h${lvl}>`);
                i++;
                continue;
            }

            // Table block
            if (line.includes('|') && i + 1 < lines.length && /^\s*\|?[\s:-]+\|/.test(lines[i + 1])) {
                const parseRow = (r) => r.trim().replace(/^\|/, '').replace(/\|$/, '').split('|').map(c => c.trim());
                const headers = parseRow(line);
                i += 2;
                const rows = [];
                while (i < lines.length && lines[i].includes('|') && lines[i].trim()) {
                    rows.push(parseRow(lines[i]));
                    i++;
                }
                let tbl = '<table><thead><tr>' + headers.map(h => `<th>${inlineMd(h)}</th>`).join('') + '</tr></thead><tbody>';
                rows.forEach(r => {
                    tbl += '<tr>' + headers.map((_, idx) => `<td>${inlineMd(r[idx] || '')}</td>`).join('') + '</tr>';
                });
                tbl += '</tbody></table>';
                out.push(tbl);
                continue;
            }

            // Blockquote
            if (line.trim().startsWith('>')) {
                const bq = [];
                while (i < lines.length && lines[i].trim().startsWith('>')) {
                    bq.push(inlineMd(lines[i].replace(/^\s*>\s?/, '')));
                    i++;
                }
                out.push(`<blockquote>${bq.join('<br>')}</blockquote>`);
                continue;
            }

            // Unordered / Task list
            if (/^\s*[-*]\s+/.test(line)) {
                const items = [];
                while (i < lines.length && /^\s*[-*]\s+/.test(lines[i])) {
                    let body = lines[i].replace(/^\s*[-*]\s+/, '');
                    body = body.replace(/^\[x\]\s+/i, '&#9745; ').replace(/^\[\s\]\s+/, '&#9744; ');
                    items.push(`<li>${inlineMd(body)}</li>`);
                    i++;
                }
                out.push(`<ul>${items.join('')}</ul>`);
                continue;
            }

            // Ordered list
            if (/^\s*\d+\.\s+/.test(line)) {
                const items = [];
                while (i < lines.length && /^\s*\d+\.\s+/.test(lines[i])) {
                    items.push(`<li>${inlineMd(lines[i].replace(/^\s*\d+\.\s+/, ''))}</li>`);
                    i++;
                }
                out.push(`<ol>${items.join('')}</ol>`);
                continue;
            }

            if (!line.trim()) {
                i++;
                continue;
            }

            const para = [];
            while (i < lines.length && lines[i].trim() && !/^(#{1,6}\s|```|>|\s*[-*]\s|\s*\d+\.\s|\s*([-*_]){3,}\s*$)/.test(lines[i])) {
                para.push(inlineMd(lines[i]));
                i++;
            }
            out.push(`<p>${para.join('<br>')}</p>`);
        }

        return out.join('\n');
    }

    function getFontCss() {
        const f = docFontSelect.value;
        if (f === 'serif') return 'Georgia, "Times New Roman", serif';
        if (f === 'mono') return 'ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace';
        return 'system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif';
    }

    function buildRenderedBodyHtml() {
        const src = docSourceInput.value || '';
        return inputFormatSelect.value === 'html' ? sanitizeHtmlString(src) : markdownToHtml(src);
    }

    function renderDocumentPreview() {
        const html = buildRenderedBodyHtml();
        docPaperPreview.style.setProperty('--doc-accent', docAccentInput.value);
        docPaperPreview.style.padding = pageMarginSelect.value;
        docPaperPreview.style.fontFamily = getFontCss();
        docPaperPreview.innerHTML = html || '<p class="text-muted">Start typing Markdown or HTML on the left...</p>';
    }

    function buildFullStandaloneHtml() {
        const accent = docAccentInput.value;
        const margin = pageMarginSelect.value;
        const size = pageSizeSelect.value;
        const font = getFontCss();
        const title = (docTitleHeaderInput.value || 'document').replace(/[<>"]/g, '');
        const bodyHtml = buildRenderedBodyHtml();

        return `<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>${title}</title>
<style>
@page { size: ${size}; margin: ${margin}; }
body { font-family: ${font}; color: #1e293b; line-height: 1.6; max-width: 800px; margin: 0 auto; padding: 10px 0; }
h1, h2, h3 { color: ${accent}; margin-top: 1.1em; margin-bottom: 0.45em; }
h1:first-child { margin-top: 0; }
h1 { font-size: 1.85rem; border-bottom: 2px solid ${accent}; padding-bottom: 6px; }
table { width: 100%; border-collapse: collapse; margin: 14px 0; font-size: 0.92rem; }
th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
th { background: #f8fafc; font-weight: 700; }
pre { background: #0f172a; color: #f8fafc; padding: 12px 14px; border-radius: 6px; overflow-x: auto; font-size: 0.85rem; }
code { background: #f1f5f9; padding: 2px 5px; border-radius: 4px; font-size: 0.88em; }
pre code { background: transparent; padding: 0; color: inherit; }
blockquote { border-left: 4px solid ${accent}; background: #f8fafc; padding: 8px 14px; margin: 12px 0; color: #475569; }
@media print { body { max-width: none; padding: 0; } }
</style>
</head>
<body>${bodyHtml}</body>
</html>`;
    }

    docSourceInput.addEventListener('input', renderDocumentPreview);
    inputFormatSelect.addEventListener('change', renderDocumentPreview);
    pageMarginSelect.addEventListener('change', renderDocumentPreview);
    docFontSelect.addEventListener('change', renderDocumentPreview);
    docAccentInput.addEventListener('input', renderDocumentPreview);

    document.querySelectorAll('.doc-tpl').forEach(btn => {
        btn.addEventListener('click', () => {
            inputFormatSelect.value = 'md';
            docSourceInput.value = TEMPLATES[btn.dataset.tpl] || '';
            docTitleHeaderInput.value = btn.dataset.tpl + '-export';
            renderDocumentPreview();
        });
    });

    mdUploadInput.addEventListener('change', async (e) => {
        const f = e.target.files[0];
        if (!f) return;
        docSourceInput.value = await f.text();
        inputFormatSelect.value = /\.html?$/i.test(f.name) ? 'html' : 'md';
        docTitleHeaderInput.value = f.name.replace(/\.[^.]+$/, '');
        renderDocumentPreview();
        e.target.value = '';
    });

    btnClearDoc.addEventListener('click', () => { docSourceInput.value = ''; renderDocumentPreview(); });

    btnCopyCleanHtml.addEventListener('click', () => {
        copyToClipboard(buildRenderedBodyHtml(), btnCopyCleanHtml, 'Clean HTML copied!');
    });

    btnDownloadHtmlFile.addEventListener('click', () => {
        const blob = new Blob([buildFullStandaloneHtml()], { type: 'text/html' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `${(docTitleHeaderInput.value || 'document').trim()}.html`;
        a.click();
        setTimeout(() => URL.revokeObjectURL(url), 4000);
    });

    btnExportCleanPdf.addEventListener('click', () => {
        const fullHtml = buildFullStandaloneHtml();
        const doc = printPdfFrame.contentWindow.document;
        doc.open();
        doc.write(fullHtml);
        doc.close();
        doc.title = (docTitleHeaderInput.value || 'document').replace(/[<>"]/g, '');
        setTimeout(() => {
            printPdfFrame.contentWindow.focus();
            printPdfFrame.contentWindow.print();
        }, 120);
    });

    docSourceInput.value = TEMPLATES.invoice;
    renderDocumentPreview();
});
</script>
@endpush
