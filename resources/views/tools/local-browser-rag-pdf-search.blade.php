@extends('layouts.app')

@push('styles')
<style>
.rag-drop-zone {
    border: 2px dashed #0d6efd;
    background-color: #f8fafc;
    border-radius: 12px;
    padding: 24px 16px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
}
.rag-drop-zone:hover, .rag-drop-zone.drag-over {
    background-color: #eff6ff;
    border-color: #0b5ed7;
}
.chunk-hit-card {
    border-left: 4px solid #198754;
}
mark.rag-hl {
    background-color: #fff3cd;
    padding: 0 2px;
    border-radius: 3px;
}
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side Privacy: Your PDFs, Markdown docs, vector embeddings, and search queries stay strictly in browser memory." />

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <p class="text-muted mb-0">
            Drop private PDF, Markdown, TXT, or JSON documents to build an instant in-browser RAG knowledge base with Hybrid Search (BM25 + Semantic Embeddings via RRF) and optional local Ollama Q&amp;A.
        </p>
        <button type="button" id="btnLoadSampleDocs" class="btn btn-outline-primary btn-sm fw-semibold">
            <i class="bi bi-journal-code me-1"></i>Load Sample Docs
        </button>
    </div>

    <div class="row g-4 mb-4">
        <!-- Left: Document Indexing -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-database-add text-primary me-2"></i>1. Document Index</h6>
                    <button type="button" id="btnClearIndex" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </div>
                <div class="card-body">
                    <div id="ragDropZone" class="rag-drop-zone mb-3">
                        <input type="file" id="ragFileInput" multiple accept=".pdf,.txt,.md,.json,.csv" class="d-none">
                        <i class="bi bi-file-earmark-arrow-up text-primary fs-2"></i>
                        <div class="fw-bold text-dark small mt-1">Drop PDF, MD, TXT, or JSON files</div>
                        <div class="text-muted" style="font-size: 0.78rem;">Parsed &amp; chunked locally in memory</div>
                    </div>

                    <div class="row g-2 mb-3 small">
                        <div class="col-6">
                            <label for="ragChunkWords" class="form-label fw-semibold mb-1">Chunk Size (words)</label>
                            <input type="number" id="ragChunkWords" class="form-control form-control-sm" value="140" min="40" max="500">
                        </div>
                        <div class="col-6">
                            <label for="ragChunkOverlap" class="form-label fw-semibold mb-1">Overlap (words)</label>
                            <input type="number" id="ragChunkOverlap" class="form-control form-control-sm" value="25" min="0" max="150">
                        </div>
                    </div>

                    <div class="p-3 rounded-3 bg-light border mb-3 small">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="enableNeuralChk">
                            <label class="form-check-label fw-semibold" for="enableNeuralChk">Enable Neural Vector Embeddings</label>
                        </div>
                        <div class="text-secondary" style="font-size: 0.78rem;">
                            Uses <code>all-MiniLM-L6-v2</code> (~23 MB ONNX WASM cached locally) for true semantic + BM25 Hybrid RRF search. When off, uses instant 0-MB BM25 search.
                        </div>
                        <div id="embeddingStatusText" class="mt-2 fw-semibold text-primary d-none"></div>
                    </div>

                    <div class="d-flex justify-content-between small text-muted mb-2">
                        <span>Indexed Files: <strong id="statDocCount">0</strong></span>
                        <span>Chunks: <strong id="statRagChunkCount">0</strong></span>
                    </div>
                    <div id="indexedFilesList" class="small" style="max-height: 220px; overflow-y: auto;"></div>
                </div>
            </div>
        </div>

        <!-- Right: Hybrid Search + Local Ollama Q&A -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-search text-primary me-2"></i>2. Hybrid RAG Retrieval &amp; Grounded Answer</h6>
                </div>
                <div class="card-body">
                    <div class="input-group mb-3">
                        <input type="text" id="ragQueryInput" class="form-control" placeholder="Ask a question across your indexed documents (e.g., How many days is the annual refund window?)">
                        <select id="ragTopKSelect" class="form-select" style="max-width: 110px;">
                            <option value="3" selected>Top 3</option>
                            <option value="5">Top 5</option>
                            <option value="8">Top 8</option>
                        </select>
                        <button type="button" id="btnRunSearch" class="btn btn-primary fw-semibold px-4">
                            <i class="bi bi-search me-1"></i>Retrieve
                        </button>
                    </div>

                    <!-- Optional Local Ollama Box -->
                    <div class="p-3 rounded-3 bg-body-tertiary border mb-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <span class="fw-bold small text-dark"><i class="bi bi-cpu text-primary me-1"></i>Optional: Synthesize Grounded Answer via Local Ollama</span>
                            <div class="d-flex gap-2">
                                <button type="button" id="btnCopyPrompt" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-clipboard me-1"></i>Copy RAG Prompt
                                </button>
                                <button type="button" id="btnAskOllama" class="btn btn-success btn-sm fw-semibold">
                                    <i class="bi bi-chat-dots me-1"></i>Ask Local Ollama
                                </button>
                            </div>
                        </div>
                        <div class="row g-2 small">
                            <div class="col-md-7">
                                <input type="text" id="ollamaEndpointInput" class="form-control form-control-sm font-monospace" value="http://localhost:11434/api/chat" placeholder="http://localhost:11434/api/chat">
                            </div>
                            <div class="col-md-5">
                                <input type="text" id="ollamaModelInput" class="form-control form-control-sm font-monospace" value="llama3.2" placeholder="Model name (e.g. llama3.2, gemma4:e2b)">
                            </div>
                        </div>
                        <div id="ollamaAnswerBox" class="mt-3 p-3 rounded bg-white border small d-none" style="white-space: pre-wrap;"></div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold small text-uppercase text-muted mb-0">Retrieved Context Chunks</h6>
                        <span class="badge bg-light text-dark border" id="retrievalModeBadge">BM25 Lexical</span>
                    </div>
                    <div id="searchResultsContainer" style="max-height: 460px; overflow-y: auto;">
                        <div class="text-center text-muted py-5 small">Index a document or click "Load Sample Docs", then run a search query.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}" src="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.min.js"></script>
<script nonce="{{ $cspNonce }}" type="module">
import { pipeline, env } from 'https://cdn.jsdelivr.net/npm/@huggingface/transformers@3.3.3';

env.allowLocalModels = false;

document.addEventListener('DOMContentLoaded', async () => {
    // Wrap pdf.js worker in a same-origin Blob URL to satisfy strict worker-src 'self' blob: CSP
    if (window.pdfjsLib) {
        try {
            const workerResp = await fetch('https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.worker.min.js');
            const workerBlob = new Blob([await workerResp.text()], { type: 'application/javascript' });
            pdfjsLib.GlobalWorkerOptions.workerSrc = URL.createObjectURL(workerBlob);
        } catch (e) {
            console.warn('PDF worker fallback init:', e);
        }
    }

    const ragDropZone = document.getElementById('ragDropZone');
    const ragFileInput = document.getElementById('ragFileInput');
    const btnLoadSampleDocs = document.getElementById('btnLoadSampleDocs');
    const btnClearIndex = document.getElementById('btnClearIndex');
    const ragChunkWords = document.getElementById('ragChunkWords');
    const ragChunkOverlap = document.getElementById('ragChunkOverlap');
    const enableNeuralChk = document.getElementById('enableNeuralChk');
    const embeddingStatusText = document.getElementById('embeddingStatusText');
    const statDocCount = document.getElementById('statDocCount');
    const statRagChunkCount = document.getElementById('statRagChunkCount');
    const indexedFilesList = document.getElementById('indexedFilesList');

    const ragQueryInput = document.getElementById('ragQueryInput');
    const ragTopKSelect = document.getElementById('ragTopKSelect');
    const btnRunSearch = document.getElementById('btnRunSearch');
    const btnCopyPrompt = document.getElementById('btnCopyPrompt');
    const btnAskOllama = document.getElementById('btnAskOllama');
    const ollamaEndpointInput = document.getElementById('ollamaEndpointInput');
    const ollamaModelInput = document.getElementById('ollamaModelInput');
    const ollamaAnswerBox = document.getElementById('ollamaAnswerBox');
    const retrievalModeBadge = document.getElementById('retrievalModeBadge');
    const searchResultsContainer = document.getElementById('searchResultsContainer');

    let indexedDocs = []; // { name, chunkCount }
    let chunks = [];      // { id, source, text, tokens, embedding: Float32Array|null }
    let embedder = null;
    let lastTopHits = [];

    function escapeHtml(str) {
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    const STOPWORDS = new Set(['the','and','for','are','but','not','you','all','can','her','was','one','our','out','day','had','has','his','how','its','may','new','now','old','see','two','who','did','get','let','put','say','she','too','use','way','what','when','where','which','why','with','this','that','from','they','will','would','there','their','about','into','many','more','some','than','them','then','these','your']);

    function tokenizeWords(text, dropStopwords = false) {
        const toks = (text.toLowerCase().match(/[a-z0-9_]{2,}/g) || []);
        if (!dropStopwords) return toks;
        const filtered = toks.filter(t => !STOPWORDS.has(t));
        return filtered.length ? filtered : toks;
    }

    function chunkText(text, source) {
        const size = Math.max(40, parseInt(ragChunkWords.value, 10) || 140);
        const overlap = Math.min(size - 10, Math.max(0, parseInt(ragChunkOverlap.value, 10) || 25));
        const words = text.trim().split(/\s+/).filter(Boolean);
        const step = Math.max(1, size - overlap);
        const out = [];
        for (let i = 0, idx = 0; i < words.length; i += step, idx++) {
            const slice = words.slice(i, i + size).join(' ');
            const formatted = `[Source: ${source} | Chunk ${idx + 1}]\n${slice}`;
            out.push({
                id: `${source}::${idx + 1}`,
                source,
                text: formatted,
                tokens: tokenizeWords(formatted),
                embedding: null
            });
            if (i + size >= words.length) break;
        }
        return out;
    }

    async function ensureEmbedder() {
        if (embedder) return embedder;
        embeddingStatusText.classList.remove('d-none');
        embeddingStatusText.textContent = 'Downloading local MiniLM embedding model (~23 MB)...';
        embedder = await pipeline('feature-extraction', 'Xenova/all-MiniLM-L6-v2', {
            progress_callback: (p) => {
                if (p.status === 'progress') {
                    embeddingStatusText.textContent = `Loading ${p.file}: ${Math.round(p.progress || 0)}%`;
                }
            }
        });
        embeddingStatusText.textContent = 'Local MiniLM embeddings ready.';
        return embedder;
    }

    async function embedMissingChunks() {
        if (!enableNeuralChk.checked || !chunks.length) return;
        const model = await ensureEmbedder();
        let done = 0;
        const pending = chunks.filter(c => !c.embedding);
        for (const chunk of pending) {
            const out = await model(chunk.text, { pooling: 'mean', normalize: true });
            chunk.embedding = out.data;
            done++;
            embeddingStatusText.textContent = `Embedded ${done} / ${pending.length} chunks locally...`;
        }
        if (pending.length) embeddingStatusText.textContent = `All ${chunks.length} chunks embedded locally.`;
    }

    enableNeuralChk.addEventListener('change', async () => {
        if (enableNeuralChk.checked) {
            try {
                await embedMissingChunks();
                if (ragQueryInput.value.trim()) await runRetrieval();
            } catch (err) {
                showToast('Could not load local embedding model: ' + err.message, 'danger');
                enableNeuralChk.checked = false;
            }
        }
    });

    async function extractFileText(file) {
        if (file.name.toLowerCase().endsWith('.pdf')) {
            const buf = await file.arrayBuffer();
            const pdf = await pdfjsLib.getDocument({ data: new Uint8Array(buf) }).promise;
            let fullText = '';
            for (let p = 1; p <= pdf.numPages; p++) {
                const page = await pdf.getPage(p);
                const tc = await page.getTextContent();
                fullText += `\n\n--- Page ${p} ---\n` + tc.items.map(it => it.str).join(' ');
            }
            return fullText;
        }
        return await file.text();
    }

    async function rebuildAllChunks() {
        if (!indexedDocs.length) return;
        chunks = [];
        for (const doc of indexedDocs) {
            const newChunks = chunkText(doc.rawText, doc.name);
            doc.chunkCount = newChunks.length;
            chunks = chunks.concat(newChunks);
        }
        refreshIndexUI();
        if (enableNeuralChk.checked) await embedMissingChunks();
        if (ragQueryInput.value.trim()) await runRetrieval();
    }

    [ragChunkWords, ragChunkOverlap].forEach(el => {
        el.addEventListener('change', rebuildAllChunks);
    });

    async function ingestFiles(fileList) {
        for (const file of fileList) {
            try {
                const text = await extractFileText(file);
                const newChunks = chunkText(text, file.name);
                if (!newChunks.length) {
                    showToast(`"${file.name}" has no selectable text layer (scanned image PDF?).`, 'warning');
                    continue;
                }
                chunks = chunks.filter(c => c.source !== file.name).concat(newChunks);
                indexedDocs = indexedDocs.filter(d => d.name !== file.name).concat([{ name: file.name, rawText: text, chunkCount: newChunks.length }]);
            } catch (err) {
                showToast(`Failed to parse ${file.name}: ${err.message}`, 'danger');
            }
        }
        refreshIndexUI();
        if (enableNeuralChk.checked) await embedMissingChunks();
        if (ragQueryInput.value.trim()) await runRetrieval();
    }

    function refreshIndexUI() {
        statDocCount.textContent = indexedDocs.length;
        statRagChunkCount.textContent = chunks.length;
        indexedFilesList.innerHTML = indexedDocs.length
            ? indexedDocs.map((d, idx) => `
                <div class="d-flex justify-content-between align-items-center p-2 border rounded bg-light mb-1 gap-2">
                    <span class="text-truncate fw-semibold">${escapeHtml(d.name)}</span>
                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                        <span class="badge bg-primary-subtle text-primary">${d.chunkCount} chunks</span>
                        <button type="button" class="btn btn-link btn-sm text-danger p-0 remove-doc-btn" data-doc-idx="${idx}" title="Remove file">&times;</button>
                    </div>
                </div>
            `).join('')
            : '<div class="text-muted text-center py-2">No documents indexed yet.</div>';

        indexedFilesList.querySelectorAll('.remove-doc-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const idx = parseInt(btn.dataset.docIdx, 10);
                const removed = indexedDocs.splice(idx, 1)[0];
                if (removed) {
                    chunks = chunks.filter(c => c.source !== removed.name);
                    refreshIndexUI();
                    if (ragQueryInput.value.trim()) runRetrieval();
                }
            });
        });
    }

    function computeBm25Scores(queryTokens) {
        if (!chunks.length || !queryTokens.length) return chunks.map(() => 0);
        const N = chunks.length;
        const avgLen = chunks.reduce((s, c) => s + c.tokens.length, 0) / N || 1;
        const k1 = 1.5;
        const b = 0.75;

        const df = {};
        for (const qt of new Set(queryTokens)) {
            df[qt] = chunks.reduce((cnt, c) => cnt + (c.tokens.includes(qt) ? 1 : 0), 0);
        }

        return chunks.map(c => {
            let score = 0;
            const len = c.tokens.length || 1;
            const tfMap = {};
            for (const t of c.tokens) tfMap[t] = (tfMap[t] || 0) + 1;
            for (const qt of queryTokens) {
                const tf = tfMap[qt] || 0;
                if (!tf) continue;
                const idf = Math.log(1 + (N - df[qt] + 0.5) / (df[qt] + 0.5));
                score += idf * ((tf * (k1 + 1)) / (tf + k1 * (1 - b + b * (len / avgLen))));
            }
            return score;
        });
    }

    function cosineSim(a, b) {
        let dot = 0;
        for (let i = 0; i < a.length; i++) dot += a[i] * b[i];
        return dot; // already normalized
    }

    async function runRetrieval() {
        const query = ragQueryInput.value.trim();
        if (!query || !chunks.length) {
            searchResultsContainer.innerHTML = '<div class="text-center text-muted py-5 small">Index documents and enter a search query.</div>';
            lastTopHits = [];
            return;
        }

        const topK = parseInt(ragTopKSelect.value, 10) || 3;
        const qTokens = tokenizeWords(query, true);
        const bm25Scores = computeBm25Scores(qTokens);

        let usedNeural = false;
        let vecScores = chunks.map(() => 0);
        if (enableNeuralChk.checked) {
            await embedMissingChunks();
            const model = await ensureEmbedder();
            const qOut = await model(query, { pooling: 'mean', normalize: true });
            const qVec = qOut.data;
            vecScores = chunks.map(c => c.embedding ? cosineSim(qVec, c.embedding) : 0);
            usedNeural = true;
        }

        // Reciprocal Rank Fusion (RRF) when neural embeddings enabled; BM25 otherwise
        const bm25Ranked = chunks.map((_, i) => i).sort((a, b) => bm25Scores[b] - bm25Scores[a]);
        const vecRanked = chunks.map((_, i) => i).sort((a, b) => vecScores[b] - vecScores[a]);
        const bm25RankMap = {};
        bm25Ranked.forEach((idx, r) => { bm25RankMap[idx] = r + 1; });
        const vecRankMap = {};
        vecRanked.forEach((idx, r) => { vecRankMap[idx] = r + 1; });

        const kRrf = 60;
        const scored = chunks.map((chunk, idx) => {
            const bm25 = bm25Scores[idx];
            const sim = vecScores[idx];
            const rrf = usedNeural
                ? (1 / (kRrf + bm25RankMap[idx])) + (1 / (kRrf + vecRankMap[idx]))
                : bm25;
            return { chunk, bm25, sim, rrf };
        });

        scored.sort((a, b) => b.rrf - a.rrf);
        lastTopHits = scored.slice(0, topK);

        retrievalModeBadge.textContent = usedNeural ? 'Hybrid (BM25 + MiniLM Vectors via RRF)' : 'BM25 Lexical Search';
        retrievalModeBadge.className = usedNeural ? 'badge bg-success' : 'badge bg-primary';

        const hlRegex = qTokens.length ? new RegExp(`(${qTokens.map(t => t.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')).join('|')})`, 'gi') : null;
        searchResultsContainer.innerHTML = lastTopHits.map((hit, rank) => {
            let textHtml = escapeHtml(hit.chunk.text);
            if (hlRegex) textHtml = textHtml.replace(hlRegex, '<mark class="rag-hl">$1</mark>');
            return `
                <div class="card mb-3 border shadow-none chunk-hit-card">
                    <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center flex-wrap gap-2 small">
                        <span class="fw-bold text-dark">#${rank + 1} &bull; ${escapeHtml(hit.chunk.id)}</span>
                        <div class="font-monospace">
                            <span class="badge bg-primary-subtle text-primary">BM25: ${hit.bm25.toFixed(2)}</span>
                            ${usedNeural ? `<span class="badge bg-success-subtle text-success ms-1">Cosine: ${hit.sim.toFixed(3)}</span>` : ''}
                        </div>
                    </div>
                    <div class="card-body py-2 px-3 small" style="white-space: pre-wrap;">${textHtml}</div>
                </div>
            `;
        }).join('');
    }

    function buildGroundedPrompt() {
        const query = ragQueryInput.value.trim();
        const context = lastTopHits.map(h => h.chunk.text).join('\n\n---\n\n');
        return `Answer the question using ONLY the provided context. Cite the source filename in brackets. If the answer is missing from context, say you do not have enough information.\n\nContext:\n${context}\n\nQuestion: ${query}`;
    }

    btnRunSearch.addEventListener('click', runRetrieval);
    ragQueryInput.addEventListener('keydown', (e) => { if (e.key === 'Enter') runRetrieval(); });

    btnCopyPrompt.addEventListener('click', async () => {
        if (!lastTopHits.length) await runRetrieval();
        if (!lastTopHits.length) return showToast('Index documents and run a query first.', 'warning');
        copyToClipboard(buildGroundedPrompt(), btnCopyPrompt, 'Grounded RAG prompt copied!');
    });

    btnAskOllama.addEventListener('click', async () => {
        if (!lastTopHits.length) await runRetrieval();
        if (!lastTopHits.length) return showToast('Index documents and run a query first.', 'warning');
        const endpoint = ollamaEndpointInput.value.trim() || 'http://localhost:11434/api/chat';
        const model = ollamaModelInput.value.trim() || 'llama3.2';

        btnAskOllama.disabled = true;
        ollamaAnswerBox.classList.remove('d-none');
        ollamaAnswerBox.textContent = `Querying local Ollama (${model})...`;

        try {
            const resp = await fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    model,
                    stream: false,
                    messages: [{ role: 'user', content: buildGroundedPrompt() }]
                })
            });
            if (!resp.ok) throw new Error(`HTTP ${resp.status} from Ollama`);
            const data = await resp.json();
            ollamaAnswerBox.textContent = data?.message?.content || data?.response || JSON.stringify(data);
        } catch (err) {
            ollamaAnswerBox.textContent = `Could not reach local Ollama at ${endpoint}.\nMake sure Ollama is running locally (and CORS allows browser origins via OLLAMA_ORIGINS="*"), or use "Copy RAG Prompt" to paste into any LLM.\n\nDetails: ${err.message}`;
        } finally {
            btnAskOllama.disabled = false;
        }
    });

    ragDropZone.addEventListener('click', () => ragFileInput.click());
    ragDropZone.addEventListener('dragover', (e) => { e.preventDefault(); ragDropZone.classList.add('drag-over'); });
    ragDropZone.addEventListener('dragleave', () => ragDropZone.classList.remove('drag-over'));
    ragDropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        ragDropZone.classList.remove('drag-over');
        if (e.dataTransfer.files.length) ingestFiles(e.dataTransfer.files);
    });
    ragFileInput.addEventListener('change', (e) => {
        if (e.target.files.length) ingestFiles(e.target.files);
    });

    btnClearIndex.addEventListener('click', () => {
        indexedDocs = [];
        chunks = [];
        lastTopHits = [];
        ragFileInput.value = '';
        refreshIndexUI();
        searchResultsContainer.innerHTML = '<div class="text-center text-muted py-5 small">Index cleared. Upload files or load sample docs.</div>';
        ollamaAnswerBox.classList.add('d-none');
    });

    btnLoadSampleDocs.addEventListener('click', async () => {
        const sampleFiles = [
            new File([`Annual subscriptions include a full 14-day refund window from the initial purchase date. Monthly plans are non-refundable after renewal. Enterprise invoices support NET-30 terms and SOC-2 compliance documentation.`], 'billing-policy.md', { type: 'text/markdown' }),
            new File([`Free tier API keys allow 60 requests per minute with 15 burst concurrency. Pro tier keys increase the rate limit to 600 requests per minute with webhook retries. Production Laravel queues run under systemd as toolzy-worker.service and require php artisan queue:restart after every deployment.`], 'engineering-runbook.md', { type: 'text/markdown' })
        ];
        await ingestFiles(sampleFiles);
        ragQueryInput.value = 'How many days is the refund window for annual subscriptions?';
        await runRetrieval();
    });
});
</script>
@endpush
