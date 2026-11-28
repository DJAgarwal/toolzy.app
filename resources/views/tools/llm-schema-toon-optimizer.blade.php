@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side Processing: Payloads, API responses, and schemas are converted locally inside your browser with zero server uploads." />

    <p class="text-muted mb-4">
        Convert verbose JSON arrays and objects into compact <strong>TOON (Token-Oriented Object Notation)</strong> to cut LLM context token consumption by 35–60%, or generate strict <strong>OpenAI/Anthropic JSON Schema</strong>, <strong>Zod TypeScript</strong>, and <strong>Python Pydantic v2</strong> models with live token-savings metrics.
    </p>

    <!-- Sample Bar -->
    <div class="d-flex flex-wrap gap-2 align-items-center mb-4 p-3 rounded-3 bg-light border">
        <span class="small fw-bold text-uppercase text-muted me-1"><i class="bi bi-braces-asterisk me-1 text-primary"></i>Load Sample:</span>
        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill sample-json" data-sample="orders">E-Commerce Orders Array</button>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill sample-json" data-sample="users">Users &amp; Roles Table</button>
        <button type="button" class="btn btn-sm btn-outline-dark rounded-pill sample-json" data-sample="telemetry">API Telemetry Logs</button>
        <div class="ms-auto d-flex align-items-center gap-2">
            <label for="toonDelimiterSelect" class="small fw-semibold text-muted mb-0">TOON Delimiter:</label>
            <select id="toonDelimiterSelect" class="form-select form-select-sm" style="width: auto;">
                <option value="," selected>Comma (,)</option>
                <option value="\t">Tab (\t)</option>
                <option value="|">Pipe (|)</option>
            </select>
        </div>
    </div>

    <!-- Token Savings KPIs -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="small text-muted fw-semibold">Pretty / Minified JSON</div>
                    <div class="h4 fw-bold text-dark mb-0"><span id="statPrettyTokens">0</span> <small class="fs-6 text-muted">/ <span id="statMinTokens">0</span></small></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="small text-muted fw-semibold">Compact TOON Tokens</div>
                    <div class="h4 fw-bold text-primary mb-0" id="statToonTokens">0</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="small text-muted fw-semibold">Token Reduction</div>
                    <div class="h4 fw-bold text-success mb-0" id="statSavingsPct">0%</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="small text-muted fw-semibold">Saved / 100K Prompts (Sonnet 4)</div>
                    <div class="h4 fw-bold text-success mb-0" id="statCostSaved">$0.00</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left: JSON Input -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-filetype-json text-primary me-2"></i>JSON Input Payload</h6>
                    <div class="btn-group btn-group-sm">
                        <button type="button" id="btnBeautifyJson" class="btn btn-outline-secondary">Format</button>
                        <button type="button" id="btnClearJson" class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
                <div class="card-body d-flex flex-column">
                    <textarea id="jsonSourceInput" class="form-control font-monospace small flex-grow-1 mb-2" rows="18" spellcheck="false" placeholder="Paste any JSON object or array..."></textarea>
                    <div id="jsonErrorAlert" class="alert alert-danger py-2 px-3 small mb-0 d-none"></div>
                </div>
            </div>
        </div>

        <!-- Right: Output Tabs -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active fw-semibold output-tab" data-mode="toon" data-bs-toggle="tab" data-bs-target="#pane-toon">TOON Format</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link fw-semibold output-tab" data-mode="jsonschema" data-bs-toggle="tab" data-bs-target="#pane-jsonschema">JSON Schema (Strict)</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link fw-semibold output-tab" data-mode="zod" data-bs-toggle="tab" data-bs-target="#pane-zod">Zod (TS)</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link fw-semibold output-tab" data-mode="pydantic" data-bs-toggle="tab" data-bs-target="#pane-pydantic">Pydantic v2</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link fw-semibold output-tab" data-mode="decode" data-bs-toggle="tab" data-bs-target="#pane-decode">TOON &rarr; JSON</button>
                        </li>
                    </ul>
                    <button type="button" id="btnCopyActiveOut" class="btn btn-sm btn-primary">
                        <i class="bi bi-clipboard me-1"></i>Copy Output
                    </button>
                </div>
                <div class="card-body tab-content">
                    <div class="tab-pane fade show active" id="pane-toon">
                        <p class="small text-muted mb-2">Tabular header + row encoding eliminates repeated JSON keys across uniform object arrays.</p>
                        <textarea id="outToon" class="form-control font-monospace small bg-light" rows="16" readonly></textarea>
                    </div>
                    <div class="tab-pane fade" id="pane-jsonschema">
                        <p class="small text-muted mb-2">OpenAI &amp; Anthropic Structured Outputs ready (<code>additionalProperties: false</code> &amp; strict <code>required</code> fields).</p>
                        <textarea id="outJsonSchema" class="form-control font-monospace small bg-light" rows="16" readonly></textarea>
                    </div>
                    <div class="tab-pane fade" id="pane-zod">
                        <p class="small text-muted mb-2">TypeScript Zod validation schema inferred directly from your sample payload.</p>
                        <textarea id="outZod" class="form-control font-monospace small bg-light" rows="16" readonly></textarea>
                    </div>
                    <div class="tab-pane fade" id="pane-pydantic">
                        <p class="small text-muted mb-2">Python Pydantic v2 <code>BaseModel</code> definitions for FastAPI, LangChain, and Agents SDK.</p>
                        <textarea id="outPydantic" class="form-control font-monospace small bg-light" rows="16" readonly></textarea>
                    </div>
                    <div class="tab-pane fade" id="pane-decode">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">Paste any TOON tabular block below to decode it back to JSON.</span>
                            <button type="button" id="btnLoadCurrentToon" class="btn btn-sm btn-outline-primary">Load Current TOON</button>
                        </div>
                        <textarea id="toonDecodeInput" class="form-control font-monospace small mb-2" rows="6" placeholder="orders[2]{id,customer,total}:&#10;  1001,Ava,149.5&#10;  1002,Liam,29"></textarea>
                        <textarea id="outDecodedJson" class="form-control font-monospace small bg-light" rows="8" readonly placeholder="Decoded JSON appears here..."></textarea>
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
        orders: {
            currency: 'USD',
            orders: [
                { id: 1001, customer: 'Ava Patel', tier: 'pro', total: 149.50, paid: true },
                { id: 1002, customer: 'Liam Chen', tier: 'starter', total: 29.00, paid: true },
                { id: 1003, customer: 'Sofia Gomez', tier: 'enterprise', total: 499.00, paid: false },
                { id: 1004, customer: 'Noah Brooks', tier: 'pro', total: 149.50, paid: true }
            ]
        },
        users: [
            { id: 1, email: 'dheeraj@toolzy.app', role: 'admin', active: true, mfa_enabled: true },
            { id: 2, email: 'maria@acme.io', role: 'editor', active: true, mfa_enabled: false },
            { id: 3, email: 'sam@acme.io', role: 'viewer', active: false, mfa_enabled: true }
        ],
        telemetry: {
            service: 'rag-gateway',
            region: 'us-east-1',
            spans: [
                { span_id: 'sp-91a', op: 'embed_query', ms: 18, ok: true },
                { span_id: 'sp-91b', op: 'pgvector_search', ms: 42, ok: true },
                { span_id: 'sp-91c', op: 'rerank_top10', ms: 65, ok: true }
            ]
        }
    };

    const jsonSourceInput = document.getElementById('jsonSourceInput');
    const jsonErrorAlert = document.getElementById('jsonErrorAlert');
    const toonDelimiterSelect = document.getElementById('toonDelimiterSelect');
    const btnBeautifyJson = document.getElementById('btnBeautifyJson');
    const btnClearJson = document.getElementById('btnClearJson');
    const btnCopyActiveOut = document.getElementById('btnCopyActiveOut');

    const statPrettyTokens = document.getElementById('statPrettyTokens');
    const statMinTokens = document.getElementById('statMinTokens');
    const statToonTokens = document.getElementById('statToonTokens');
    const statSavingsPct = document.getElementById('statSavingsPct');
    const statCostSaved = document.getElementById('statCostSaved');

    const outToon = document.getElementById('outToon');
    const outJsonSchema = document.getElementById('outJsonSchema');
    const outZod = document.getElementById('outZod');
    const outPydantic = document.getElementById('outPydantic');
    const toonDecodeInput = document.getElementById('toonDecodeInput');
    const outDecodedJson = document.getElementById('outDecodedJson');
    const btnLoadCurrentToon = document.getElementById('btnLoadCurrentToon');

    let activeMode = 'toon';

    function approxTokens(str) {
        if (!str) return 0;
        const parts = str.match(/\s+|[A-Za-z]+(?:'[a-z]+)?|\d{1,3}|[^\s\w]/g) || [];
        let n = 0;
        for (const p of parts) {
            if (/^\s+$/.test(p)) n += Math.max(0, Math.floor((p.length - 1) / 4));
            else n += p.length <= 5 ? 1 : Math.ceil(p.length / 4);
        }
        return n;
    }

    function formatScalarToon(val, delim) {
        if (val === null) return 'null';
        if (typeof val === 'boolean' || typeof val === 'number') return String(val);
        const s = String(val);
        if (s === '' || s.includes(delim) || s.includes('\n') || s.includes('"') || /^\s|\s$/.test(s)) {
            return '"' + s.replace(/"/g, '\\"') + '"';
        }
        return s;
    }

    function isUniformObjectArray(arr) {
        if (!Array.isArray(arr) || arr.length === 0) return false;
        if (!arr.every(x => x && typeof x === 'object' && !Array.isArray(x))) return false;
        const firstKeys = Object.keys(arr[0]).join('|');
        return arr.every(x => {
            if (Object.keys(x).join('|') !== firstKeys) return false;
            return Object.values(x).every(v => v === null || typeof v !== 'object');
        });
    }

    function toToon(val, delim, indent = 0, keyName = null) {
        const pad = '  '.repeat(indent);
        if (Array.isArray(val)) {
            if (isUniformObjectArray(val)) {
                const keys = Object.keys(val[0]);
                const header = `${pad}${keyName ? keyName : ''}[${val.length}]{${keys.join(delim)}}:`;
                const rows = val.map(row => `${pad}  ` + keys.map(k => formatScalarToon(row[k], delim)).join(delim));
                return [header, ...rows].join('\n');
            }
            const lines = [`${pad}${keyName ? keyName : ''}[${val.length}]:`];
            val.forEach(item => {
                if (item && typeof item === 'object') lines.push(`${pad}  - ` + toToon(item, delim, indent + 2).trimStart());
                else lines.push(`${pad}  - ${formatScalarToon(item, delim)}`);
            });
            return lines.join('\n');
        }
        if (val && typeof val === 'object') {
            const lines = [];
            if (keyName) lines.push(`${pad}${keyName}:`);
            const childIndent = keyName ? indent + 1 : indent;
            const childPad = '  '.repeat(childIndent);
            for (const [k, v] of Object.entries(val)) {
                if (Array.isArray(v)) lines.push(toToon(v, delim, childIndent, k));
                else if (v && typeof v === 'object') lines.push(toToon(v, delim, childIndent, k));
                else lines.push(`${childPad}${k}: ${formatScalarToon(v, delim)}`);
            }
            return lines.join('\n');
        }
        return `${pad}${keyName ? keyName + ': ' : ''}${formatScalarToon(val, delim)}`;
    }

    function inferJsonSchema(val) {
        if (val === null) return { type: 'null' };
        if (Array.isArray(val)) {
            return {
                type: 'array',
                items: val.length > 0 ? inferJsonSchema(val[0]) : {}
            };
        }
        if (typeof val === 'object') {
            const props = {};
            const req = [];
            for (const [k, v] of Object.entries(val)) {
                props[k] = inferJsonSchema(v);
                req.push(k);
            }
            return {
                type: 'object',
                properties: props,
                required: req,
                additionalProperties: false
            };
        }
        if (typeof val === 'number') return { type: Number.isInteger(val) ? 'integer' : 'number' };
        if (typeof val === 'boolean') return { type: 'boolean' };
        return { type: 'string' };
    }

    function toZod(val, indent = 0) {
        const pad = '  '.repeat(indent);
        if (val === null) return 'z.null()';
        if (Array.isArray(val)) {
            return `z.array(${val.length > 0 ? toZod(val[0], indent) : 'z.unknown()'})`;
        }
        if (typeof val === 'object') {
            const entries = Object.entries(val).map(([k, v]) => `${pad}  ${/^[A-Za-z_]\w*$/.test(k) ? k : JSON.stringify(k)}: ${toZod(v, indent + 1)}`);
            return `z.object({\n${entries.join(',\n')}\n${pad}})`;
        }
        if (typeof val === 'number') return Number.isInteger(val) ? 'z.number().int()' : 'z.number()';
        if (typeof val === 'boolean') return 'z.boolean()';
        return 'z.string()';
    }

    function pascalCase(str) {
        return String(str).replace(/[^A-Za-z0-9]+(.)/g, (_, c) => c.toUpperCase()).replace(/^./, c => c.toUpperCase()) || 'Item';
    }

    function toPydantic(val, rootName = 'RootPayload') {
        const models = [];
        function walk(node, className) {
            if (Array.isArray(node)) {
                if (node.length > 0 && node[0] && typeof node[0] === 'object' && !Array.isArray(node[0])) {
                    const itemCls = walk(node[0], pascalCase(className) + 'Item');
                    return `list[${itemCls}]`;
                }
                return node.length > 0 ? `list[${walk(node[0], className)}]` : 'list[Any]';
            }
            if (node && typeof node === 'object') {
                const fields = [];
                for (const [k, v] of Object.entries(node)) {
                    const fieldClsName = pascalCase(k);
                    const pyType = walk(v, fieldClsName);
                    fields.push(`    ${k}: ${pyType}`);
                }
                models.push(`class ${className}(BaseModel):\n${fields.length ? fields.join('\n') : '    pass'}`);
                return className;
            }
            if (node === null) return 'Optional[Any]';
            if (typeof node === 'number') return Number.isInteger(node) ? 'int' : 'float';
            if (typeof node === 'boolean') return 'bool';
            return 'str';
        }
        const topType = walk(val, rootName);
        if (Array.isArray(val)) {
            models.push(`# Root type annotation:\nPayloadList = ${topType}`);
        }
        return `from typing import Any, Optional\nfrom pydantic import BaseModel\n\n` + models.join('\n\n');
    }

    function processJson() {
        const raw = jsonSourceInput.value.trim();
        if (!raw) {
            jsonErrorAlert.classList.add('d-none');
            outToon.value = '';
            outJsonSchema.value = '';
            outZod.value = '';
            outPydantic.value = '';
            statPrettyTokens.textContent = '0';
            statToonTokens.textContent = '0';
            statSavingsPct.textContent = '0%';
            statCostSaved.textContent = '$0.00';
            return;
        }
        try {
            const parsed = JSON.parse(raw);
            jsonErrorAlert.classList.add('d-none');
            const delim = toonDelimiterSelect.value === '\\t' ? '\t' : toonDelimiterSelect.value;

            const pretty = JSON.stringify(parsed, null, 2);
            const minified = JSON.stringify(parsed);
            const toon = toToon(parsed, delim);

            outToon.value = toon;
            outJsonSchema.value = JSON.stringify({ $schema: 'https://json-schema.org/draft/2020-12/schema', ...inferJsonSchema(parsed) }, null, 2);
            outZod.value = `import { z } from "zod";\n\nexport const PayloadSchema = ${toZod(parsed)};\n\nexport type Payload = z.infer<typeof PayloadSchema>;`;
            outPydantic.value = toPydantic(parsed);

            const tPretty = approxTokens(pretty);
            const tMin = approxTokens(minified);
            const tToon = approxTokens(toon);
            const saved = Math.max(0, tPretty - tToon);
            const pct = tPretty > 0 ? Math.round((saved / tPretty) * 100) : 0;
            // Claude Sonnet 4 input pricing: $3.00 / 1M tokens
            const dollarsSaved100k = (saved * 100000 / 1_000_000) * 3.0;

            statPrettyTokens.textContent = tPretty.toLocaleString();
            statMinTokens.textContent = tMin.toLocaleString();
            statToonTokens.textContent = tToon.toLocaleString();
            statSavingsPct.textContent = pct + '%';
            statCostSaved.textContent = '$' + dollarsSaved100k.toFixed(2);
        } catch (err) {
            jsonErrorAlert.classList.remove('d-none');
            jsonErrorAlert.textContent = 'Invalid JSON: ' + err.message;
        }
    }

    function parseScalarToon(rawVal) {
        const s = rawVal.trim();
        if (s === 'null') return null;
        if (s === 'true') return true;
        if (s === 'false') return false;
        if (/^-?\d+(\.\d+)?$/.test(s)) return Number(s);
        if (s.startsWith('"') && s.endsWith('"')) return s.slice(1, -1).replace(/\\"/g, '"');
        return s;
    }

    function splitToonRow(line, delim) {
        const cells = [];
        let cur = '';
        let inQuotes = false;
        for (let i = 0; i < line.length; i++) {
            const c = line[i];
            if (c === '"' && line[i - 1] !== '\\') { inQuotes = !inQuotes; cur += c; }
            else if (!inQuotes && c === delim) { cells.push(cur); cur = ''; }
            else cur += c;
        }
        cells.push(cur);
        return cells;
    }

    function decodeToonSimple(src) {
        const lines = src.replace(/\r\n/g, '\n').split('\n').filter(l => l.trim());
        const root = {};
        let topArray = null;
        for (let i = 0; i < lines.length; i++) {
            const trimmed = lines[i].trim();
            const tbl = trimmed.match(/^([A-Za-z0-9_.-]*)\[(\d+)\]\{([^}]+)\}:$/);
            if (tbl) {
                const key = tbl[1];
                const count = parseInt(tbl[2], 10);
                const cols = tbl[3].includes('\t') ? tbl[3].split('\t') : tbl[3].includes('|') ? tbl[3].split('|') : tbl[3].split(',');
                const delim = tbl[3].includes('\t') ? '\t' : tbl[3].includes('|') ? '|' : ',';
                const rows = [];
                for (let r = 0; r < count && i + 1 < lines.length; r++) {
                    i++;
                    const vals = splitToonRow(lines[i].trim(), delim);
                    const obj = {};
                    cols.forEach((col, ci) => { obj[col.trim()] = parseScalarToon(vals[ci] ?? ''); });
                    rows.push(obj);
                }
                if (key) root[key] = rows;
                else topArray = rows;
                continue;
            }
            const kv = trimmed.match(/^([A-Za-z0-9_.-]+):\s*(.+)$/);
            if (kv) root[kv[1]] = parseScalarToon(kv[2]);
        }
        return topArray || root;
    }

    function runToonDecode() {
        const raw = toonDecodeInput.value.trim();
        if (!raw) { outDecodedJson.value = ''; return; }
        try {
            outDecodedJson.value = JSON.stringify(decodeToonSimple(raw), null, 2);
        } catch (err) {
            outDecodedJson.value = 'Decode error: ' + err.message;
        }
    }

    toonDecodeInput.addEventListener('input', runToonDecode);
    btnLoadCurrentToon.addEventListener('click', () => {
        toonDecodeInput.value = outToon.value;
        runToonDecode();
    });

    jsonSourceInput.addEventListener('input', processJson);
    toonDelimiterSelect.addEventListener('change', processJson);
    btnBeautifyJson.addEventListener('click', () => {
        try {
            jsonSourceInput.value = JSON.stringify(JSON.parse(jsonSourceInput.value), null, 2);
            processJson();
        } catch {}
    });
    btnClearJson.addEventListener('click', () => { jsonSourceInput.value = ''; processJson(); });

    document.querySelectorAll('.sample-json').forEach(btn => {
        btn.addEventListener('click', () => {
            jsonSourceInput.value = JSON.stringify(SAMPLES[btn.dataset.sample], null, 2);
            processJson();
        });
    });

    document.querySelectorAll('.output-tab').forEach(tab => {
        tab.addEventListener('click', () => { activeMode = tab.dataset.mode; });
    });

    btnCopyActiveOut.addEventListener('click', () => {
        const map = { toon: outToon, jsonschema: outJsonSchema, zod: outZod, pydantic: outPydantic, decode: outDecodedJson };
        const txt = map[activeMode]?.value || '';
        if (!txt) return;
        copyToClipboard(txt, btnCopyActiveOut, 'Output copied!');
    });

    jsonSourceInput.value = JSON.stringify(SAMPLES.orders, null, 2);
    processJson();
});
</script>
@endpush
