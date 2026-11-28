@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side Privacy: API bearer tokens, OpenAPI specs, and internal cURL commands are parsed strictly inside your browser with zero server logs." />

    <p class="text-muted mb-4">
        Convert any <strong>cURL command</strong> or <strong>OpenAPI 3.0 / Swagger JSON spec</strong> into clean, production-ready client code for <strong>JavaScript Fetch</strong>, <strong>PHP Laravel <code>Http::</code></strong>, <strong>Python <code>requests</code></strong>, <strong>Axios</strong>, <strong>Go <code>net/http</code></strong>, and <strong>TypeScript Interfaces</strong>.
    </p>

    <!-- Sample Bar -->
    <div class="d-flex flex-wrap gap-2 align-items-center mb-4 p-3 rounded-3 bg-light border">
        <span class="small fw-bold text-uppercase text-muted me-1"><i class="bi bi-terminal-plus me-1 text-primary"></i>Load Sample:</span>
        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill api-sample" data-sample="curlPost">POST JSON cURL</button>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill api-sample" data-sample="curlGet">GET Auth + Query cURL</button>
        <button type="button" class="btn btn-sm btn-outline-dark rounded-pill api-sample" data-sample="openapi">OpenAPI 3.0 Spec</button>
        <div class="ms-auto">
            <label for="specUploadInput" class="btn btn-sm btn-outline-secondary rounded-pill mb-0">
                <i class="bi bi-upload me-1"></i>Load .json / .sh
                <input type="file" id="specUploadInput" class="d-none" accept=".json,.txt,.sh,.curl">
            </label>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left: cURL / OpenAPI Input -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-code-square text-primary me-2"></i>cURL or OpenAPI Input</h6>
                    <div class="d-flex gap-2">
                        <select id="specModeSelect" class="form-select form-select-sm" style="width: auto;">
                            <option value="auto" selected>Auto-Detect</option>
                            <option value="curl">cURL Command</option>
                            <option value="openapi">OpenAPI JSON</option>
                        </select>
                        <button type="button" id="btnClearApiInput" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
                <div class="card-body d-flex flex-column">
                    <div id="openapiSelectorWrap" class="mb-3 d-none">
                        <label for="openapiOpSelect" class="form-label small fw-bold text-primary mb-1">Select OpenAPI Endpoint</label>
                        <select id="openapiOpSelect" class="form-select form-select-sm font-monospace"></select>
                    </div>

                    <textarea id="apiSpecInput" class="form-control font-monospace small flex-grow-1 mb-3" rows="16" spellcheck="false" placeholder="Paste curl -X POST https://api.example.com/... or OpenAPI 3.0 JSON..."></textarea>

                    <div id="parsedEndpointSummary" class="p-2 px-3 rounded bg-light border small font-monospace"></div>
                </div>
            </div>
        </div>

        <!-- Right: Generated Client Code -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active fw-semibold code-tab" data-lang="fetch" data-bs-toggle="tab" data-bs-target="#pane-fetch">JS Fetch</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link fw-semibold code-tab" data-lang="laravel" data-bs-toggle="tab" data-bs-target="#pane-laravel">Laravel Http</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link fw-semibold code-tab" data-lang="python" data-bs-toggle="tab" data-bs-target="#pane-python">Python</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link fw-semibold code-tab" data-lang="axios" data-bs-toggle="tab" data-bs-target="#pane-axios">Axios</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link fw-semibold code-tab" data-lang="go" data-bs-toggle="tab" data-bs-target="#pane-go">Go</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link fw-semibold code-tab" data-lang="ts" data-bs-toggle="tab" data-bs-target="#pane-ts">TS Types</button>
                        </li>
                    </ul>
                    <button type="button" id="btnCopyApiCode" class="btn btn-sm btn-primary">
                        <i class="bi bi-clipboard me-1"></i>Copy Code
                    </button>
                </div>
                <div class="card-body tab-content">
                    <div class="tab-pane fade show active" id="pane-fetch">
                        <textarea id="outFetch" class="form-control font-monospace small bg-light" rows="18" readonly></textarea>
                    </div>
                    <div class="tab-pane fade" id="pane-laravel">
                        <textarea id="outLaravel" class="form-control font-monospace small bg-light" rows="18" readonly></textarea>
                    </div>
                    <div class="tab-pane fade" id="pane-python">
                        <textarea id="outPython" class="form-control font-monospace small bg-light" rows="18" readonly></textarea>
                    </div>
                    <div class="tab-pane fade" id="pane-axios">
                        <textarea id="outAxios" class="form-control font-monospace small bg-light" rows="18" readonly></textarea>
                    </div>
                    <div class="tab-pane fade" id="pane-go">
                        <textarea id="outGo" class="form-control font-monospace small bg-light" rows="18" readonly></textarea>
                    </div>
                    <div class="tab-pane fade" id="pane-ts">
                        <textarea id="outTs" class="form-control font-monospace small bg-light" rows="18" readonly></textarea>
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
        curlPost: `curl -X POST "https://api.example.com/v1/rag/search?namespace=docs" \\
  -H "Authorization: Bearer sk_test_demo_12345" \\
  -H "Content-Type: application/json" \\
  -d '{"query":"postgres index bloat","top_k":5,"hybrid":true}'`,
        curlGet: `curl -G "https://api.github.com/repos/laravel/framework/issues" \\
  -H "Accept: application/vnd.github+json" \\
  -H "X-GitHub-Api-Version: 2022-11-28"`,
        openapi: JSON.stringify({
            openapi: '3.0.3',
            info: { title: 'Toolzy Analytics API', version: '1.0.0' },
            servers: [{ url: 'https://api.toolzy.app/v1' }],
            paths: {
                '/queries/analyze': {
                    post: {
                        summary: 'Analyze SQL execution plan',
                        requestBody: {
                            content: {
                                'application/json': {
                                    schema: {
                                        type: 'object',
                                        properties: {
                                            sql: { type: 'string', example: 'SELECT * FROM users WHERE email = ?' },
                                            dialect: { type: 'string', example: 'postgres' },
                                            explain: { type: 'boolean', example: true }
                                        }
                                    }
                                }
                            }
                        }
                    }
                },
                '/tools/{slug}': {
                    get: {
                        summary: 'Fetch tool metadata by slug',
                        parameters: [{ name: 'include_faqs', in: 'query', schema: { type: 'boolean', example: true } }]
                    }
                }
            }
        }, null, 2)
    };

    const specModeSelect = document.getElementById('specModeSelect');
    const openapiSelectorWrap = document.getElementById('openapiSelectorWrap');
    const openapiOpSelect = document.getElementById('openapiOpSelect');
    const apiSpecInput = document.getElementById('apiSpecInput');
    const specUploadInput = document.getElementById('specUploadInput');
    const btnClearApiInput = document.getElementById('btnClearApiInput');
    const parsedEndpointSummary = document.getElementById('parsedEndpointSummary');
    const btnCopyApiCode = document.getElementById('btnCopyApiCode');

    const outFetch = document.getElementById('outFetch');
    const outLaravel = document.getElementById('outLaravel');
    const outPython = document.getElementById('outPython');
    const outAxios = document.getElementById('outAxios');
    const outGo = document.getElementById('outGo');
    const outTs = document.getElementById('outTs');

    let activeLang = 'fetch';
    let parsedOpenApiOps = [];

    function shellSplit(cmd) {
        const cleaned = cmd.replace(/\\\r?\n/g, ' ').trim();
        const args = [];
        let cur = '';
        let quote = null;
        for (let i = 0; i < cleaned.length; i++) {
            const ch = cleaned[i];
            if (quote) {
                if (ch === '\\' && quote === '"' && i + 1 < cleaned.length) {
                    cur += cleaned[++i];
                } else if (ch === quote) {
                    quote = null;
                } else {
                    cur += ch;
                }
            } else {
                if (ch === '"' || ch === "'") {
                    quote = ch;
                } else if (/\s/.test(ch)) {
                    if (cur) { args.push(cur); cur = ''; }
                } else {
                    cur += ch;
                }
            }
        }
        if (cur) args.push(cur);
        return args;
    }

    function parseCurl(cmd) {
        const tokens = shellSplit(cmd);
        let method = null;
        let forceGet = false;
        let url = '';
        const headers = {};
        let body = null;
        const formFields = [];

        for (let i = 0; i < tokens.length; i++) {
            const t = tokens[i];
            if (t === 'curl' && i === 0) continue;
            if (t === '-G' || t === '--get') {
                forceGet = true;
            } else if ((t === '-X' || t === '--request') && tokens[i + 1]) {
                method = tokens[++i].toUpperCase();
            } else if ((t === '-H' || t === '--header') && tokens[i + 1]) {
                const h = tokens[++i];
                const idx = h.indexOf(':');
                if (idx !== -1) headers[h.slice(0, idx).trim()] = h.slice(idx + 1).trim();
            } else if ((t === '-d' || t === '--data' || t === '--data-raw' || t === '--data-binary' || t === '--data-urlencode') && tokens[i + 1]) {
                body = tokens[++i];
            } else if ((t === '-u' || t === '--user') && tokens[i + 1]) {
                headers['Authorization'] = 'Basic ' + btoa(tokens[++i]);
            } else if ((t === '-b' || t === '--cookie') && tokens[i + 1]) {
                headers['Cookie'] = tokens[++i];
            } else if ((t === '-F' || t === '--form') && tokens[i + 1]) {
                formFields.push(tokens[++i]);
            } else if (t === '--url' && tokens[i + 1]) {
                url = tokens[++i];
            } else if (/^https?:\/\//i.test(t) || (!t.startsWith('-') && !url && t.includes('.'))) {
                url = /^https?:\/\//i.test(t) ? t : 'https://' + t;
            }
        }

        if (!method) method = forceGet ? 'GET' : ((body !== null || formFields.length) ? 'POST' : 'GET');
        let finalUrl = url || 'https://api.example.com/endpoint';
        if (forceGet && body && !body.trim().startsWith('{')) {
            finalUrl += (finalUrl.includes('?') ? '&' : '?') + body.trim();
            body = null;
        }
        let jsonBody = null;
        if (body) {
            try { jsonBody = JSON.parse(body); } catch {}
        }
        return { method, url: finalUrl, headers, body, jsonBody, formFields };
    }

    function escapeHtml(str) {
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function toPhpValue(val, level = 0) {
        const pad = '    '.repeat(level);
        const childPad = '    '.repeat(level + 1);
        if (val === null) return 'null';
        if (typeof val === 'boolean') return val ? 'true' : 'false';
        if (typeof val === 'number') return String(val);
        if (typeof val === 'string') return JSON.stringify(val);
        if (Array.isArray(val)) {
            if (!val.length) return '[]';
            return '[\n' + val.map(v => `${childPad}${toPhpValue(v, level + 1)}`).join(',\n') + `\n${pad}]`;
        }
        const entries = Object.entries(val);
        if (!entries.length) return '[]';
        return '[\n' + entries.map(([k, v]) => `${childPad}${JSON.stringify(k)} => ${toPhpValue(v, level + 1)}`).join(',\n') + `\n${pad}]`;
    }

    function toPythonValue(val, level = 0) {
        const pad = '    '.repeat(level);
        const childPad = '    '.repeat(level + 1);
        if (val === null) return 'None';
        if (typeof val === 'boolean') return val ? 'True' : 'False';
        if (typeof val === 'number') return String(val);
        if (typeof val === 'string') return JSON.stringify(val);
        if (Array.isArray(val)) {
            if (!val.length) return '[]';
            return '[\n' + val.map(v => `${childPad}${toPythonValue(v, level + 1)}`).join(',\n') + `\n${pad}]`;
        }
        const entries = Object.entries(val);
        if (!entries.length) return '{}';
        return '{\n' + entries.map(([k, v]) => `${childPad}${JSON.stringify(k)}: ${toPythonValue(v, level + 1)}`).join(',\n') + `\n${pad}}`;
    }

    function schemaToExample(schema) {
        if (!schema || typeof schema !== 'object') return {};
        if ('example' in schema) return schema.example;
        if (schema.type === 'object' && schema.properties) {
            const o = {};
            for (const [k, v] of Object.entries(schema.properties)) o[k] = schemaToExample(v);
            return o;
        }
        if (schema.type === 'array') return [schemaToExample(schema.items || { type: 'string' })];
        if (schema.type === 'integer' || schema.type === 'number') return 1;
        if (schema.type === 'boolean') return true;
        return 'string';
    }

    function extractOpenApiOps(spec) {
        const base = (spec.servers?.[0]?.url || 'https://api.example.com').replace(/\/$/, '');
        const ops = [];
        for (const [path, methods] of Object.entries(spec.paths || {})) {
            for (const [m, op] of Object.entries(methods || {})) {
                if (!['get', 'post', 'put', 'patch', 'delete'].includes(m.toLowerCase())) continue;
                const headers = {};
                let jsonBody = null;
                let url = base + path;
                const queryParts = [];
                (op.parameters || []).forEach(p => {
                    if (p.in === 'query') queryParts.push(`${encodeURIComponent(p.name)}=${encodeURIComponent(p.schema?.example ?? 'value')}`);
                });
                if (queryParts.length) url += '?' + queryParts.join('&');

                const appJson = op.requestBody?.content?.['application/json'];
                if (appJson?.schema) {
                    headers['Content-Type'] = 'application/json';
                    jsonBody = schemaToExample(appJson.schema);
                }
                ops.push({
                    label: `${m.toUpperCase()} ${path}${op.summary ? ' — ' + op.summary : ''}`,
                    req: {
                        method: m.toUpperCase(),
                        url,
                        headers,
                        body: jsonBody ? JSON.stringify(jsonBody) : null,
                        jsonBody,
                        formFields: []
                    }
                });
            }
        }
        return ops;
    }

    function inferTsInterface(val, name = 'RequestPayload') {
        function tsType(v, indent = 0) {
            const pad = '  '.repeat(indent);
            if (v === null) return 'null';
            if (Array.isArray(v)) return (v.length ? tsType(v[0], indent) : 'unknown') + '[]';
            if (typeof v === 'object') {
                const lines = Object.entries(v).map(([k, val]) => `${pad}  ${/^[A-Za-z_]\w*$/.test(k) ? k : JSON.stringify(k)}: ${tsType(val, indent + 1)};`);
                return `{\n${lines.join('\n')}\n${pad}}`;
            }
            return typeof v;
        }
        return `export interface ${name} ${typeof val === 'object' && val !== null && !Array.isArray(val) ? tsType(val) : `{ data: ${tsType(val)}; }`}`;
    }

    function renderCodeOutputs(req) {
        const headersJson = JSON.stringify(req.headers, null, 2);
        const hasHeaders = Object.keys(req.headers).length > 0;
        const bodyExprJs = req.jsonBody ? `JSON.stringify(${JSON.stringify(req.jsonBody, null, 2)})` : (req.body ? JSON.stringify(req.body) : null);

        parsedEndpointSummary.innerHTML = `<span class="badge bg-primary me-2">${escapeHtml(req.method)}</span><span>${escapeHtml(req.url)}</span>`;

        // 1. JS Fetch
        const fetchOpts = [`  method: '${req.method}'`];
        if (hasHeaders) fetchOpts.push(`  headers: ${headersJson.replace(/\n/g, '\n  ')}`);
        if (bodyExprJs) fetchOpts.push(`  body: ${bodyExprJs.replace(/\n/g, '\n  ')}`);
        outFetch.value = `const response = await fetch(${JSON.stringify(req.url)}, {\n${fetchOpts.join(',\n')}\n});\n\nif (!response.ok) {\n  throw new Error(\`HTTP \${response.status}\`);\n}\nconst data = await response.json();\nconsole.log(data);`;

        // 2. PHP Laravel Http::
        let laravelChain = 'use Illuminate\\Support\\Facades\\Http;\n\n$response = Http::';
        const chainCalls = [];
        if (hasHeaders) chainCalls.push(`withHeaders(${toPhpValue(req.headers)})`);
        const mLower = req.method.toLowerCase();
        if (req.jsonBody && typeof req.jsonBody === 'object' && !Array.isArray(req.jsonBody)) {
            chainCalls.push(`${mLower}(${JSON.stringify(req.url)}, ${toPhpValue(req.jsonBody)})`);
        } else if (req.body) {
            chainCalls.push(`withBody(${JSON.stringify(req.body)}, 'application/json')->${mLower}(${JSON.stringify(req.url)})`);
        } else {
            chainCalls.push(`${mLower}(${JSON.stringify(req.url)})`);
        }
        outLaravel.value = laravelChain + chainCalls.join('->') + ";\n\n$data = $response->throw()->json();";

        // 3. Python requests
        const pyLines = ['import requests', ''];
        pyLines.push(`url = ${JSON.stringify(req.url)}`);
        if (hasHeaders) pyLines.push(`headers = ${toPythonValue(req.headers)}`);
        if (req.jsonBody !== null) pyLines.push(`payload = ${toPythonValue(req.jsonBody)}`);
        else if (req.body) pyLines.push(`data = ${JSON.stringify(req.body)}`);
        const pyArgs = ['url'];
        if (hasHeaders) pyArgs.push('headers=headers');
        if (req.jsonBody !== null) pyArgs.push('json=payload');
        else if (req.body) pyArgs.push('data=data');
        pyLines.push(`response = requests.request(${JSON.stringify(req.method)}, ${pyArgs.join(', ')}, timeout=15)`);
        pyLines.push('response.raise_for_status()');
        pyLines.push('print(response.json())');
        outPython.value = pyLines.join('\n');

        // 4. Axios
        const axOpts = [`  method: '${req.method}'`, `  url: ${JSON.stringify(req.url)}`];
        if (hasHeaders) axOpts.push(`  headers: ${headersJson.replace(/\n/g, '\n  ')}`);
        if (req.jsonBody) axOpts.push(`  data: ${JSON.stringify(req.jsonBody, null, 2).replace(/\n/g, '\n  ')}`);
        else if (req.body) axOpts.push(`  data: ${JSON.stringify(req.body)}`);
        outAxios.value = `import axios from 'axios';\n\nconst { data } = await axios({\n${axOpts.join(',\n')}\n});\nconsole.log(data);`;

        // 5. Go net/http
        const goHeaders = Object.entries(req.headers).map(([k, v]) => `    req.Header.Set(${JSON.stringify(k)}, ${JSON.stringify(v)})`).join('\n');
        const goBodySetup = req.body
            ? `    body := strings.NewReader(${JSON.stringify(req.body)})\n    req, err := http.NewRequest(${JSON.stringify(req.method)}, ${JSON.stringify(req.url)}, body)`
            : `    req, err := http.NewRequest(${JSON.stringify(req.method)}, ${JSON.stringify(req.url)}, nil)`;
        outGo.value = `package main\n\nimport (\n    "fmt"\n    "io"\n    "net/http"\n${req.body ? '    "strings"\n' : ''})\n\nfunc main() {\n${goBodySetup}\n    if err != nil { panic(err) }\n${goHeaders ? goHeaders + '\n' : ''}    resp, err := http.DefaultClient.Do(req)\n    if err != nil { panic(err) }\n    defer resp.Body.Close()\n    raw, _ := io.ReadAll(resp.Body)\n    fmt.Println(string(raw))\n}`;

        // 6. TypeScript Types
        outTs.value = req.jsonBody
            ? inferTsInterface(req.jsonBody, 'ApiRequestBody') + '\n'
            : `// No JSON body present for this ${req.method} request.\nexport type EndpointUrl = ${JSON.stringify(req.url)};\n`;
    }

    function processInput() {
        const raw = apiSpecInput.value.trim();
        if (!raw) {
            openapiSelectorWrap.classList.add('d-none');
            parsedEndpointSummary.textContent = 'Waiting for cURL or OpenAPI input...';
            [outFetch, outLaravel, outPython, outAxios, outGo, outTs].forEach(el => { el.value = ''; });
            return;
        }

        const mode = specModeSelect.value;
        const looksJson = mode === 'openapi' || (mode === 'auto' && raw.startsWith('{'));

        if (looksJson) {
            try {
                const spec = JSON.parse(raw);
                parsedOpenApiOps = extractOpenApiOps(spec);
                if (parsedOpenApiOps.length) {
                    openapiSelectorWrap.classList.remove('d-none');
                    openapiOpSelect.innerHTML = parsedOpenApiOps.map((o, i) => `<option value="${i}">${escapeHtml(o.label)}</option>`).join('');
                    renderCodeOutputs(parsedOpenApiOps[0].req);
                    return;
                }
            } catch {}
        }

        openapiSelectorWrap.classList.add('d-none');
        renderCodeOutputs(parseCurl(raw));
    }

    apiSpecInput.addEventListener('input', processInput);
    specModeSelect.addEventListener('change', processInput);
    openapiOpSelect.addEventListener('change', () => {
        const op = parsedOpenApiOps[parseInt(openapiOpSelect.value, 10)];
        if (op) renderCodeOutputs(op.req);
    });

    document.querySelectorAll('.api-sample').forEach(btn => {
        btn.addEventListener('click', () => {
            specModeSelect.value = 'auto';
            apiSpecInput.value = SAMPLES[btn.dataset.sample] || '';
            processInput();
        });
    });

    specUploadInput.addEventListener('change', async (e) => {
        const f = e.target.files[0];
        if (!f) return;
        apiSpecInput.value = await f.text();
        processInput();
        e.target.value = '';
    });

    btnClearApiInput.addEventListener('click', () => { apiSpecInput.value = ''; processInput(); });

    document.querySelectorAll('.code-tab').forEach(tab => {
        tab.addEventListener('click', () => { activeLang = tab.dataset.lang; });
    });

    btnCopyApiCode.addEventListener('click', () => {
        const map = { fetch: outFetch, laravel: outLaravel, python: outPython, axios: outAxios, go: outGo, ts: outTs };
        const val = map[activeLang]?.value || '';
        if (!val) return;
        copyToClipboard(val, btnCopyApiCode, 'Code snippet copied!');
    });

    apiSpecInput.value = SAMPLES.curlPost;
    processInput();
});
</script>
@endpush
