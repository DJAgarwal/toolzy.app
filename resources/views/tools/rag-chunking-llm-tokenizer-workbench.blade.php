@extends('layouts.app')

@push('styles')
<style>
.chunk-card {
    border-left: 4px solid #0d6efd;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}
.chunk-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,0.06);
}
.chunk-color-0 { border-left-color: #0d6efd; }
.chunk-color-1 { border-left-color: #198754; }
.chunk-color-2 { border-left-color: #6f42c1; }
.chunk-color-3 { border-left-color: #fd7e14; }
.chunk-color-4 { border-left-color: #0dcaf0; }
.chunk-preview-pre {
    white-space: pre-wrap;
    word-break: break-word;
    font-size: 0.85rem;
    line-height: 1.5;
    max-height: 220px;
    overflow-y: auto;
}
.token-chip {
    display: inline-block;
    padding: 2px 6px;
    margin: 2px;
    border-radius: 4px;
    font-family: var(--bs-font-monospace);
    font-size: 0.78rem;
    border: 1px solid rgba(0,0,0,0.08);
}
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side: Your prompts, private docs, and RAG chunks never leave your browser." />

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <p class="text-muted mb-0">
            Split documents for RAG pipelines, visualize chunk overlaps and token distribution, estimate multi-model LLM &amp; prompt-caching costs, and audit your agent's context window budget.
        </p>
        <div class="dropdown">
            <button class="btn btn-outline-primary btn-sm dropdown-toggle fw-semibold" type="button" id="samplePresetBtn" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-lightning-charge me-1"></i> Load Sample Document
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="samplePresetBtn">
                <li><a class="dropdown-item sample-preset" data-preset="markdown" href="#">API Documentation (Markdown)</a></li>
                <li><a class="dropdown-item sample-preset" data-preset="policy" href="#">Company Billing Policy (Prose)</a></li>
                <li><a class="dropdown-item sample-preset" data-preset="code" href="#">Laravel Controller + SQL Code</a></li>
                <li><a class="dropdown-item sample-preset" data-preset="mcp" href="#">MCP Tool JSON Schema</a></li>
            </ul>
        </div>
    </div>

    <!-- Top Metrics Strip -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-light border text-center h-100">
                <div class="small text-muted fw-semibold">Estimated Tokens</div>
                <div class="fs-3 fw-bold text-primary font-monospace" id="statTokens">0</div>
                <div class="small text-secondary" id="statRatio">~0 chars/token</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-light border text-center h-100">
                <div class="small text-muted fw-semibold">Characters / Words</div>
                <div class="fs-4 fw-bold text-dark font-monospace" id="statCharsWords">0 / 0</div>
                <div class="small text-secondary" id="statLines">0 lines</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-light border text-center h-100">
                <div class="small text-muted fw-semibold">Generated RAG Chunks</div>
                <div class="fs-3 fw-bold text-success font-monospace" id="statChunks">0</div>
                <div class="small text-secondary" id="statAvgChunk">Avg 0 tokens/chunk</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-light border text-center h-100">
                <div class="small text-muted fw-semibold">Context Budget Used</div>
                <div class="fs-3 fw-bold font-monospace" id="statBudgetPct">0%</div>
                <div class="small text-secondary" id="statBudgetLabel">0 / 128,000 tokens</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column: Input & Chunking Controls -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-file-text text-primary me-2"></i>Document / Prompt Input</h6>
                    <div class="d-flex gap-2">
                        <label class="btn btn-sm btn-outline-secondary mb-0" title="Load local .txt, .md, or .json file">
                            <i class="bi bi-upload me-1"></i>Load File
                            <input type="file" id="docFileInput" accept=".txt,.md,.json,.php,.py,.js,.sql,.csv,.yaml,.yml" class="d-none">
                        </label>
                        <button type="button" class="btn btn-sm btn-outline-danger" id="btnClearInput"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <textarea id="sourceTextInput" class="form-control font-monospace small mb-3" rows="12" placeholder="Paste Markdown documentation, PDF text, JSON schemas, or source code here to tokenize and visualize RAG chunks..."></textarea>

                    <h6 class="fw-bold text-dark small text-uppercase mb-2"><i class="bi bi-sliders me-1 text-primary"></i>RAG Chunking Settings</h6>
                    <div class="row g-2 mb-3">
                        <div class="col-12">
                            <label for="chunkStrategy" class="form-label small fw-semibold mb-1">Splitting Strategy</label>
                            <select id="chunkStrategy" class="form-select form-select-sm">
                                <option value="recursive" selected>Recursive Structure-Aware (Markdown Headings &rarr; Paragraphs &rarr; Words)</option>
                                <option value="fixed">Fixed Token Window (Sliding Overlap)</option>
                                <option value="sentence">Sentence-Boundary Aware</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="chunkSizeInput" class="form-label small fw-semibold mb-1">Chunk Size: <span id="chunkSizeVal" class="text-primary">220</span> tokens</label>
                            <input type="range" class="form-range" id="chunkSizeInput" min="40" max="1500" step="10" value="220">
                        </div>
                        <div class="col-6">
                            <label for="chunkOverlapInput" class="form-label small fw-semibold mb-1">Overlap: <span id="chunkOverlapVal" class="text-primary">40</span> tokens</label>
                            <input type="range" class="form-range" id="chunkOverlapInput" min="0" max="300" step="10" value="40">
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input" type="checkbox" id="contextualHeaderChk" checked>
                                <label class="form-check-label small fw-semibold" for="contextualHeaderChk">Prepend Contextual Chunk Header (<code>[Doc | Section]</code>)</label>
                            </div>
                            <input type="text" id="docNameInput" class="form-control form-control-sm mt-2" value="api-docs.md" placeholder="Document source name (e.g. billing-policy.md)">
                        </div>
                    </div>

                    <hr class="my-3">
                    <h6 class="fw-bold text-dark small text-uppercase mb-2"><i class="bi bi-speedometer2 me-1 text-primary"></i>Agent Context Budget Inputs</h6>
                    <div class="row g-2 small">
                        <div class="col-6">
                            <label for="targetWindowSelect" class="form-label mb-1 fw-semibold">Context Window</label>
                            <select id="targetWindowSelect" class="form-select form-select-sm">
                                <option value="8192">8K (Local Small LLM)</option>
                                <option value="32768">32K (Local / Mid Tier)</option>
                                <option value="128000" selected>128K (GPT-4o / Llama 3.3)</option>
                                <option value="200000">200K (Claude Sonnet)</option>
                                <option value="1000000">1M (Gemini 2.5 Pro)</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="systemTokensInput" class="form-label mb-1 fw-semibold">System Prompt Tokens</label>
                            <input type="number" id="systemTokensInput" class="form-control form-control-sm" value="850" min="0" step="50">
                        </div>
                        <div class="col-6">
                            <label for="mcpToolCountInput" class="form-label mb-1 fw-semibold">Enabled Tools / MCPs</label>
                            <input type="number" id="mcpToolCountInput" class="form-control form-control-sm" value="8" min="0" max="100">
                        </div>
                        <div class="col-6">
                            <label for="historyTurnsInput" class="form-label mb-1 fw-semibold">History Turns (~650 tok/turn)</label>
                            <input type="number" id="historyTurnsInput" class="form-control form-control-sm" value="6" min="0" max="100">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Interactive Visualizers -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white pt-3 pb-0">
                    <ul class="nav nav-tabs card-header-tabs" id="workbenchTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-semibold" id="tab-chunks-btn" data-bs-toggle="tab" data-bs-target="#tab-chunks" type="button" role="tab">
                                <i class="bi bi-layers me-1"></i>RAG Chunks (<span id="tabChunkCount">0</span>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="tab-tokens-btn" data-bs-toggle="tab" data-bs-target="#tab-tokens" type="button" role="tab">
                                <i class="bi bi-currency-dollar me-1"></i>Cost &amp; Token Breakdown
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="tab-budget-btn" data-bs-toggle="tab" data-bs-target="#tab-budget" type="button" role="tab">
                                <i class="bi bi-bar-chart-steps me-1"></i>Context Budget
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body tab-content">
                    <!-- Tab 1: RAG Chunks -->
                    <div class="tab-pane fade show active" id="tab-chunks" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div class="small text-secondary" id="chunkSummaryBanner">Adjust sliders on the left to inspect split boundaries.</div>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-primary" id="btnExportJson"><i class="bi bi-filetype-json me-1"></i>Export JSON</button>
                                <button type="button" class="btn btn-outline-success" id="btnExportJsonl"><i class="bi bi-download me-1"></i>Download JSONL</button>
                            </div>
                        </div>
                        <div id="chunksContainer" style="max-height: 620px; overflow-y: auto;"></div>
                    </div>

                    <!-- Tab 2: Cost & Token Breakdown -->
                    <div class="tab-pane fade" id="tab-tokens" role="tabpanel">
                        <div class="row g-3 mb-3 align-items-end">
                            <div class="col-md-4">
                                <label for="expectedOutputInput" class="form-label small fw-semibold mb-1">Expected Output Tokens/Req</label>
                                <input type="number" id="expectedOutputInput" class="form-control form-control-sm" value="400" min="0" step="50">
                            </div>
                            <div class="col-md-4">
                                <label for="dailyRequestsInput" class="form-label small fw-semibold mb-1">Requests / Day (Projection)</label>
                                <input type="number" id="dailyRequestsInput" class="form-control form-control-sm" value="1000" min="1" step="100">
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-1">
                                    <input class="form-check-input" type="checkbox" id="promptCachingChk">
                                    <label class="form-check-label small fw-semibold" for="promptCachingChk">Simulate 75% Cached Input</label>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive mb-4">
                            <table class="table table-sm table-bordered table-hover align-middle small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Model</th>
                                        <th>Input / 1M</th>
                                        <th>Output / 1M</th>
                                        <th>Cost / Request</th>
                                        <th>Est. Monthly (30d)</th>
                                    </tr>
                                </thead>
                                <tbody id="pricingTableBody"></tbody>
                            </table>
                        </div>

                        <h6 class="fw-bold small text-uppercase text-muted mb-2">Embedding Cost for All Chunks</h6>
                        <div id="embeddingCostSummary" class="p-2 px-3 rounded-3 bg-body-tertiary border small mb-4"></div>

                        <h6 class="fw-bold small text-uppercase text-muted mb-2">Token Segment Preview (First 120 Tokens)</h6>
                        <div id="tokenPreviewBox" class="p-3 rounded-3 bg-light border" style="max-height: 210px; overflow-y: auto;"></div>
                    </div>

                    <!-- Tab 3: Context Window Budget -->
                    <div class="tab-pane fade" id="tab-budget" role="tabpanel">
                        <p class="small text-secondary mb-3">
                            Visualizes how your document chunks, static system rules, MCP tool schemas (~220 tokens/tool), and multi-turn conversation history share your model's active context window.
                        </p>

                        <div class="progress mb-3" style="height: 28px;" id="budgetProgressBar"></div>

                        <div class="row g-2 small mb-4" id="budgetLegend"></div>

                        <div id="budgetAdviceBox" class="alert alert-info small mb-0"></div>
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
        markdown: `# Toolzy API Rate Limits & Authentication\n\n## Overview\nAll authenticated requests require a Bearer token sent inside the Authorization header over HTTPS. Unencrypted HTTP requests are rejected with status 403.\n\n## Tier Quotas\nFree tier API keys permit up to 60 requests per minute with a burst allowance of 15 concurrent requests. Pro tier API keys increase the limit to 600 requests per minute with webhook retry guarantees.\n\n## Retry & Exponential Backoff\nWhen receiving HTTP 429 Too Many Requests, inspect the Retry-After header and pause before retrying. Use jittered exponential backoff starting at 500ms up to 30 seconds.\n\n## Webhook Signatures\nEvery webhook payload is signed with HMAC-SHA256 using your workspace secret. Always compare digests in constant time to prevent timing attacks.`,
        policy: `Annual subscriptions include a full 14-day refund window starting from the initial invoice timestamp. Monthly subscriptions renew automatically on the billing anniversary and are non-refundable once the billing cycle begins, though you can cancel anytime to stop future charges.\n\nEnterprise accounts on NET-30 invoicing receive dedicated onboarding, SOC-2 compliance documentation, and custom data retention policies. Any dispute regarding duplicate charges must be submitted within 60 days to billing@toolzy.app with the transaction ID.`,
        code: `\x3C?php\n\nnamespace App\\Http\\Controllers;\n\nuse App\\Models\\StaticPage;\nuse Illuminate\\Support\\Facades\\Cache;\n\nclass PageHelper\n{\n    public static function getCachedMetadata(string $slug): ?array\n    {\n        $key = 'metadata_' . strtolower(trim($slug, '/'));\n        return Cache::remember($key, 3600, function () use ($slug) {\n            $page = StaticPage::where('page_name', $slug)->first();\n            return $page ? $page->toArray() : null;\n        });\n    }\n}`,
        mcp: `{\n  "name": "run_readonly_sql",\n  "description": "Execute a safe read-only SELECT query against the analytics PostgreSQL replica to inspect table schemas or aggregate metrics.",\n  "inputSchema": {\n    "type": "object",\n    "properties": {\n      "sql": { "type": "string", "description": "Valid PostgreSQL SELECT statement with LIMIT <= 100." },\n      "timeout_ms": { "type": "integer", "default": 3000 }\n    },\n    "required": ["sql"],\n    "additionalProperties": false\n  }\n}`
    };

    const MODELS = [
        { name: 'Local Ollama (Llama / Qwen)', inPerM: 0.00, outPerM: 0.00, badge: 'bg-primary' },
        { name: 'Gemini 2.5 Flash', inPerM: 0.15, outPerM: 0.60, badge: 'bg-success' },
        { name: 'GPT-4o-mini', inPerM: 0.15, outPerM: 0.60, badge: 'bg-success' },
        { name: 'DeepSeek-V3', inPerM: 0.27, outPerM: 1.10, badge: 'bg-info text-dark' },
        { name: 'Claude Haiku 3.5', inPerM: 0.80, outPerM: 4.00, badge: 'bg-secondary' },
        { name: 'OpenAI o3-mini', inPerM: 1.10, outPerM: 4.40, badge: 'bg-warning text-dark' },
        { name: 'Gemini 2.5 Pro', inPerM: 1.25, outPerM: 10.00, badge: 'bg-warning text-dark' },
        { name: 'GPT-4o', inPerM: 2.50, outPerM: 10.00, badge: 'bg-danger' },
        { name: 'Claude Sonnet 4', inPerM: 3.00, outPerM: 15.00, badge: 'bg-danger' }
    ];

    const sourceTextInput = document.getElementById('sourceTextInput');
    const docFileInput = document.getElementById('docFileInput');
    const btnClearInput = document.getElementById('btnClearInput');
    const chunkStrategy = document.getElementById('chunkStrategy');
    const chunkSizeInput = document.getElementById('chunkSizeInput');
    const chunkOverlapInput = document.getElementById('chunkOverlapInput');
    const chunkSizeVal = document.getElementById('chunkSizeVal');
    const chunkOverlapVal = document.getElementById('chunkOverlapVal');
    const contextualHeaderChk = document.getElementById('contextualHeaderChk');
    const docNameInput = document.getElementById('docNameInput');
    const targetWindowSelect = document.getElementById('targetWindowSelect');
    const systemTokensInput = document.getElementById('systemTokensInput');
    const mcpToolCountInput = document.getElementById('mcpToolCountInput');
    const historyTurnsInput = document.getElementById('historyTurnsInput');
    const expectedOutputInput = document.getElementById('expectedOutputInput');
    const dailyRequestsInput = document.getElementById('dailyRequestsInput');
    const promptCachingChk = document.getElementById('promptCachingChk');

    const statTokens = document.getElementById('statTokens');
    const statRatio = document.getElementById('statRatio');
    const statCharsWords = document.getElementById('statCharsWords');
    const statLines = document.getElementById('statLines');
    const statChunks = document.getElementById('statChunks');
    const statAvgChunk = document.getElementById('statAvgChunk');
    const statBudgetPct = document.getElementById('statBudgetPct');
    const statBudgetLabel = document.getElementById('statBudgetLabel');
    const tabChunkCount = document.getElementById('tabChunkCount');
    const chunksContainer = document.getElementById('chunksContainer');
    const chunkSummaryBanner = document.getElementById('chunkSummaryBanner');
    const pricingTableBody = document.getElementById('pricingTableBody');
    const embeddingCostSummary = document.getElementById('embeddingCostSummary');
    const tokenPreviewBox = document.getElementById('tokenPreviewBox');
    const budgetProgressBar = document.getElementById('budgetProgressBar');
    const budgetLegend = document.getElementById('budgetLegend');
    const budgetAdviceBox = document.getElementById('budgetAdviceBox');
    const btnExportJson = document.getElementById('btnExportJson');
    const btnExportJsonl = document.getElementById('btnExportJsonl');

    let lastChunks = [];

    // BPE-approximating tokenizer splitting words, subwords, digits, punctuation, and whitespace runs
    function tokenize(text) {
        if (!text) return [];
        const rawParts = text.match(/\s+|[A-Za-z]+(?:'[a-z]+)?|\d{1,3}|[^\s\w]/g) || [];
        const tokens = [];
        for (const part of rawParts) {
            if (/^\s+$/.test(part)) {
                if (part.length > 4) {
                    for (let i = 0; i < part.length; i += 4) tokens.push(part.slice(i, i + 4));
                } else {
                    tokens.push(part);
                }
            } else if (/^[A-Za-z]+$/.test(part) && part.length > 7) {
                for (let i = 0; i < part.length; i += 5) tokens.push(part.slice(i, i + 5));
            } else {
                tokens.push(part);
            }
        }
        return tokens;
    }

    function countTokens(text) {
        return tokenize(text).length;
    }

    function escapeHtml(str) {
        return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function buildChunks(text) {
        const chunkSize = Math.max(40, parseInt(chunkSizeInput.value, 10) || 220);
        const overlap = Math.min(chunkSize - 10, Math.max(0, parseInt(chunkOverlapInput.value, 10) || 0));
        const strategy = chunkStrategy.value;
        const addHeader = contextualHeaderChk.checked;
        const docName = (docNameInput.value || 'document.md').trim();
        if (!text.trim()) return [];

        let rawChunks = [];

        if (strategy === 'fixed') {
            const toks = tokenize(text);
            const step = Math.max(1, chunkSize - overlap);
            for (let i = 0, idx = 0; i < toks.length; i += step, idx++) {
                const slice = toks.slice(i, i + chunkSize).join('');
                rawChunks.push({ text: slice.trim(), section: 'Window ' + (idx + 1), overlapTokens: idx > 0 ? Math.min(overlap, toks.slice(i).length) : 0 });
                if (i + chunkSize >= toks.length) break;
            }
        } else if (strategy === 'sentence') {
            const sentences = text.match(/[^.!?\n]+[.!?\n]+|\S+$/g) || [text];
            let current = [];
            let currentTok = 0;
            let nextOverlapTok = 0;
            for (const s of sentences) {
                const sTok = countTokens(s);
                if (currentTok + sTok > chunkSize && current.length > 0) {
                    rawChunks.push({ text: current.join(' ').trim(), section: 'Sentence Group', overlapTokens: nextOverlapTok });
                    const carried = [];
                    let carriedTok = 0;
                    for (let j = current.length - 1; j >= 0; j--) {
                        const t = countTokens(current[j]);
                        if (carriedTok + t <= overlap) {
                            carried.unshift(current[j]);
                            carriedTok += t;
                        } else break;
                    }
                    current = carried;
                    currentTok = carriedTok;
                    nextOverlapTok = carriedTok;
                }
                current.push(s.trim());
                currentTok += sTok;
            }
            if (current.length) rawChunks.push({ text: current.join(' ').trim(), section: 'Sentence Group', overlapTokens: nextOverlapTok });
        } else {
            // Recursive structure-aware: split by markdown headings / paragraphs
            const blocks = text.split(/\n{2,}/);
            let activeHeading = 'General';
            let buffer = [];
            let bufferTok = 0;
            let nextOverlapTok = 0;

            const flushBuffer = () => {
                if (!buffer.length) return;
                rawChunks.push({ text: buffer.join('\n\n').trim(), section: activeHeading, overlapTokens: nextOverlapTok });
                const carried = [];
                let carriedTok = 0;
                for (let j = buffer.length - 1; j >= 0; j--) {
                    const t = countTokens(buffer[j]);
                    if (carriedTok + t <= overlap) {
                        carried.unshift(buffer[j]);
                        carriedTok += t;
                    } else break;
                }
                buffer = carried;
                bufferTok = carriedTok;
                nextOverlapTok = carriedTok;
            };

            for (const rawBlock of blocks) {
                const block = rawBlock.trim();
                if (!block) continue;
                const headingMatch = block.match(/^#{1,4}\s+(.+)/);
                if (headingMatch) {
                    flushBuffer();
                    activeHeading = headingMatch[1].trim();
                }
                const bTok = countTokens(block);
                if (bTok > chunkSize) {
                    flushBuffer();
                    const toks = tokenize(block);
                    const step = Math.max(1, chunkSize - overlap);
                    for (let i = 0; i < toks.length; i += step) {
                        rawChunks.push({ text: toks.slice(i, i + chunkSize).join('').trim(), section: activeHeading, overlapTokens: i > 0 ? overlap : 0 });
                        if (i + chunkSize >= toks.length) break;
                    }
                    buffer = [];
                    bufferTok = 0;
                    continue;
                }
                if (bufferTok + bTok > chunkSize && buffer.length > 0) {
                    flushBuffer();
                }
                buffer.push(block);
                bufferTok += bTok;
            }
            if (buffer.length) rawChunks.push({ text: buffer.join('\n\n').trim(), section: activeHeading, overlapTokens: 0 });
        }

        return rawChunks.map((c, idx) => {
            const finalText = addHeader
                ? `[Doc: ${docName} | Section: ${c.section} | Chunk ${idx + 1}]\n${c.text}`
                : c.text;
            return {
                index: idx + 1,
                section: c.section,
                text: finalText,
                tokens: countTokens(finalText),
                chars: finalText.length,
                overlapTokens: c.overlapTokens
            };
        });
    }

    function updateAll() {
        const sizeVal = Math.max(40, parseInt(chunkSizeInput.value, 10) || 220);
        const maxOverlap = Math.max(0, sizeVal - 10);
        chunkOverlapInput.max = String(maxOverlap);
        if (parseInt(chunkOverlapInput.value, 10) > maxOverlap) {
            chunkOverlapInput.value = String(maxOverlap);
        }
        chunkSizeVal.textContent = sizeVal;
        chunkOverlapVal.textContent = chunkOverlapInput.value;

        const text = sourceTextInput.value || '';
        const tokens = tokenize(text);
        const tokenCount = tokens.length;
        const charCount = text.length;
        const wordCount = text.trim() ? text.trim().split(/\s+/).length : 0;
        const lineCount = text ? text.split(/\r?\n/).length : 0;

        statTokens.textContent = tokenCount.toLocaleString();
        statRatio.textContent = tokenCount ? `~${(charCount / tokenCount).toFixed(2)} chars/token` : '~0 chars/token';
        statCharsWords.textContent = `${charCount.toLocaleString()} / ${wordCount.toLocaleString()}`;
        statLines.textContent = `${lineCount.toLocaleString()} lines`;

        // Chunks
        lastChunks = buildChunks(text);
        statChunks.textContent = lastChunks.length;
        tabChunkCount.textContent = lastChunks.length;
        const totalChunkTokens = lastChunks.reduce((a, b) => a + b.tokens, 0);
        const avgChunkTok = lastChunks.length ? Math.round(totalChunkTokens / lastChunks.length) : 0;
        statAvgChunk.textContent = `Avg ${avgChunkTok} tokens/chunk`;
        chunkSummaryBanner.textContent = lastChunks.length
            ? `${lastChunks.length} chunks generated (${totalChunkTokens.toLocaleString()} total indexed tokens across chunks).`
            : 'Paste text on the left to inspect chunks.';

        renderChunks(lastChunks);
        renderPricing(tokenCount, totalChunkTokens);
        renderTokenPreview(tokens);
        renderBudget(tokenCount);
    }

    function renderChunks(chunks) {
        if (!chunks.length) {
            chunksContainer.innerHTML = '<div class="text-center text-muted py-5 small">No text provided yet. Load a sample or paste your document.</div>';
            return;
        }
        chunksContainer.innerHTML = chunks.map((c, idx) => `
            <div class="card mb-3 border shadow-none chunk-card chunk-color-${idx % 5}">
                <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="fw-bold small text-dark">Chunk #${c.index} <span class="text-muted fw-normal">&bull; ${escapeHtml(c.section)}</span></span>
                    <div class="d-flex gap-2 align-items-center">
                        ${c.overlapTokens ? `<span class="badge bg-info-subtle text-info">~${c.overlapTokens} overlap tok</span>` : ''}
                        <span class="badge bg-primary-subtle text-primary font-monospace">${c.tokens} tokens</span>
                        <span class="badge bg-secondary-subtle text-secondary font-monospace">${c.chars} chars</span>
                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 copy-chunk-btn" data-idx="${idx}" title="Copy this chunk"><i class="bi bi-clipboard"></i></button>
                    </div>
                </div>
                <div class="card-body py-2 px-3">
                    <pre class="mb-0 chunk-preview-pre text-dark">${escapeHtml(c.text)}</pre>
                </div>
            </div>
        `).join('');

        chunksContainer.querySelectorAll('.copy-chunk-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const chunk = lastChunks[parseInt(btn.dataset.idx, 10)];
                if (chunk) copyToClipboard(chunk.text, btn, `Chunk #${chunk.index} copied!`);
            });
        });
    }

    function renderPricing(inputTokens, totalChunkTokens = 0) {
        const outTokens = Math.max(0, parseInt(expectedOutputInput.value, 10) || 0);
        const dailyReq = Math.max(1, parseInt(dailyRequestsInput.value, 10) || 1);
        const cached = promptCachingChk.checked;
        const effectiveInRatio = cached ? 0.325 : 1.0; // 75% cached at 90% discount = 0.25 + 0.075

        pricingTableBody.innerHTML = MODELS.map(m => {
            const perReq = ((inputTokens * effectiveInRatio / 1_000_000) * m.inPerM) + ((outTokens / 1_000_000) * m.outPerM);
            const monthly = perReq * dailyReq * 30;
            return `
                <tr>
                    <td class="fw-semibold">${m.name}</td>
                    <td class="font-monospace">$${m.inPerM.toFixed(2)}</td>
                    <td class="font-monospace">$${m.outPerM.toFixed(2)}</td>
                    <td class="font-monospace fw-semibold">$${perReq.toFixed(5)}</td>
                    <td class="font-monospace"><span class="badge ${m.badge}">$${monthly.toFixed(2)} / mo</span></td>
                </tr>
            `;
        }).join('');

        const embSmall = (totalChunkTokens / 1_000_000) * 0.02;
        const embLarge = (totalChunkTokens / 1_000_000) * 0.13;
        embeddingCostSummary.innerHTML = `One-time embedding cost for <strong>${totalChunkTokens.toLocaleString()}</strong> chunk tokens: <code>nomic-embed-text (Ollama)</code> <strong>$0.00</strong> &bull; <code>text-embedding-3-small</code> <strong>$${embSmall.toFixed(6)}</strong> &bull; <code>text-embedding-3-large</code> <strong>$${embLarge.toFixed(6)}</strong>`;
    }

    function renderTokenPreview(tokens) {
        if (!tokens.length) {
            tokenPreviewBox.innerHTML = '<span class="text-muted small">Token breakdown will appear here...</span>';
            return;
        }
        const palette = ['#e7f1ff', '#e8f5e9', '#fff3cd', '#f3e8ff', '#e0f7fa'];
        tokenPreviewBox.innerHTML = tokens.slice(0, 120).map((t, i) => {
            const display = t.replace(/\n/g, '\\n').replace(/ /g, '&middot;');
            return `<span class="token-chip" style="background:${palette[i % palette.length]}">${escapeHtml(display)}</span>`;
        }).join('') + (tokens.length > 120 ? `<div class="small text-muted mt-2">...plus ${(tokens.length - 120).toLocaleString()} more tokens</div>` : '');
    }

    function renderBudget(docTokens) {
        const windowLimit = parseInt(targetWindowSelect.value, 10) || 128000;
        const systemTok = Math.max(0, parseInt(systemTokensInput.value, 10) || 0);
        const mcpCount = Math.max(0, parseInt(mcpToolCountInput.value, 10) || 0);
        const mcpTokens = mcpCount * 220;
        const turns = Math.max(0, parseInt(historyTurnsInput.value, 10) || 0);
        const historyTokens = turns * 650;
        const topChunkCount = Math.min(4, lastChunks.length);
        const ragTokens = lastChunks.length ? lastChunks.slice(0, topChunkCount).reduce((a, b) => a + b.tokens, 0) : docTokens;

        const totalUsed = systemTok + mcpTokens + ragTokens + historyTokens;
        const pct = Math.min(100, Math.round((totalUsed / windowLimit) * 100));

        statBudgetPct.textContent = `${pct}%`;
        statBudgetPct.className = `fs-3 fw-bold font-monospace ${pct > 80 ? 'text-danger' : pct > 55 ? 'text-warning' : 'text-success'}`;
        statBudgetLabel.textContent = `${totalUsed.toLocaleString()} / ${windowLimit.toLocaleString()} tokens`;

        const segments = [
            { label: 'System Prompt', val: systemTok, color: 'bg-primary' },
            { label: `MCP / Tool Tax (${mcpCount} tools)`, val: mcpTokens, color: 'bg-warning text-dark' },
            { label: lastChunks.length ? `Top-${topChunkCount} RAG Chunks` : 'Raw Doc Input', val: ragTokens, color: 'bg-success' },
            { label: `Turn History (${turns} turns)`, val: historyTokens, color: 'bg-info text-dark' }
        ];

        budgetProgressBar.innerHTML = segments.map(s => {
            const w = Math.max(0, (s.val / windowLimit) * 100);
            return `<div class="progress-bar ${s.color}" style="width: ${w.toFixed(2)}%" title="${s.label}: ${s.val.toLocaleString()} tokens"></div>`;
        }).join('');

        budgetLegend.innerHTML = segments.map(s => `
            <div class="col-6">
                <div class="p-2 rounded border bg-light d-flex justify-content-between align-items-center">
                    <span><span class="badge ${s.color} me-1">&nbsp;</span>${s.label}</span>
                    <strong class="font-monospace">${s.val.toLocaleString()} tok</strong>
                </div>
            </div>
        `).join('');

        if (totalUsed > windowLimit) {
            budgetAdviceBox.className = 'alert alert-danger small mb-0';
            budgetAdviceBox.innerHTML = `<strong>Overflow Alert:</strong> Context (${totalUsed.toLocaleString()} tok) exceeds the ${windowLimit.toLocaleString()} window! Compact turn history or reduce chunk count.`;
        } else if (pct > 60 || mcpCount > 12) {
            budgetAdviceBox.className = 'alert alert-warning small mb-0';
            budgetAdviceBox.innerHTML = `<strong>Signal Density Warning:</strong> ${pct}% window utilization${mcpCount > 12 ? ` and ${mcpCount} active MCP tools` : ''} can increase latency and attention drift. Consider scoping tools under 10 and compacting turns.`;
        } else {
            budgetAdviceBox.className = 'alert alert-success small mb-0';
            budgetAdviceBox.innerHTML = `<strong>Healthy Context Budget:</strong> ${pct}% used (${(windowLimit - totalUsed).toLocaleString()} tokens remaining for model reasoning and output).`;
        }
    }

    // Event bindings
    [sourceTextInput, chunkStrategy, chunkSizeInput, chunkOverlapInput, contextualHeaderChk, docNameInput,
     targetWindowSelect, systemTokensInput, mcpToolCountInput, historyTurnsInput,
     expectedOutputInput, dailyRequestsInput, promptCachingChk].forEach(el => {
        el.addEventListener('input', updateAll);
        el.addEventListener('change', updateAll);
    });

    document.querySelectorAll('.sample-preset').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const key = btn.dataset.preset;
            sourceTextInput.value = SAMPLES[key] || '';
            docNameInput.value = key === 'markdown' ? 'api-docs.md' : key === 'policy' ? 'billing-policy.md' : key === 'code' ? 'PageHelper.php' : 'mcp-schema.json';
            updateAll();
        });
    });

    docFileInput.addEventListener('change', async (e) => {
        const file = e.target.files[0];
        if (!file) return;
        docNameInput.value = file.name;
        sourceTextInput.value = await file.text();
        updateAll();
    });

    btnClearInput.addEventListener('click', () => {
        sourceTextInput.value = '';
        updateAll();
    });

    btnExportJson.addEventListener('click', () => {
        if (!lastChunks.length) return showToast('Nothing to export.', 'warning');
        copyToClipboard(JSON.stringify(lastChunks, null, 2), btnExportJson, 'Chunks JSON copied!');
    });

    btnExportJsonl.addEventListener('click', () => {
        if (!lastChunks.length) return showToast('Nothing to export.', 'warning');
        const jsonl = lastChunks.map(c => JSON.stringify(c)).join('\n');
        const blob = new Blob([jsonl], { type: 'application/x-ndjson' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = `${(docNameInput.value || 'chunks').replace(/\.[^/.]+$/, '')}-chunks.jsonl`;
        a.click();
        URL.revokeObjectURL(a.href);
    });

    // Load default markdown sample on init
    sourceTextInput.value = SAMPLES.markdown;
    updateAll();
});
</script>
@endpush
