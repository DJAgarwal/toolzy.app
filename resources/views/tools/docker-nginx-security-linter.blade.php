@extends('layouts.app')

@push('styles')
<style>
.finding-card { border-left: 4px solid #6c757d; }
.finding-critical { border-left-color: #dc3545; background-color: #fff5f5; }
.finding-high { border-left-color: #fd7e14; background-color: #fff9f2; }
.finding-medium { border-left-color: #ffc107; background-color: #fffdf2; }
.finding-low { border-left-color: #0dcaf0; background-color: #f4fcff; }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side: Your Dockerfiles, Compose manifests, and Nginx configs never leave your browser." />

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <p class="text-muted mb-0">
            Audit <code>Dockerfile</code>, <code>docker-compose.yml</code>, and <code>nginx.conf</code> configurations for security vulnerabilities, leaked secrets, layer-caching mistakes, and missing HTTP security headers.
        </p>
        <div class="dropdown">
            <button class="btn btn-outline-primary btn-sm dropdown-toggle fw-semibold" type="button" id="sampleConfigBtn" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-file-earmark-code me-1"></i> Load Sample Config
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="sampleConfigBtn">
                <li><a class="dropdown-item sample-cfg" data-cfg="dockerfile" href="#">Vulnerable Dockerfile (Node / PHP)</a></li>
                <li><a class="dropdown-item sample-cfg" data-cfg="compose" href="#">Insecure docker-compose.yml</a></li>
                <li><a class="dropdown-item sample-cfg" data-cfg="nginx" href="#">Un-hardened nginx.conf</a></li>
            </ul>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Left Input -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-shield-check text-primary me-2"></i>Configuration Input</h6>
                    <div class="d-flex align-items-center gap-2">
                        <select id="configTypeSelect" class="form-select form-select-sm" style="width: auto;">
                            <option value="auto" selected>Auto-Detect Format</option>
                            <option value="dockerfile">Dockerfile</option>
                            <option value="compose">docker-compose.yml</option>
                            <option value="nginx">nginx.conf</option>
                        </select>
                        <label for="configFileInput" class="btn btn-sm btn-outline-primary mb-0" title="Load local file">
                            <i class="bi bi-folder2-open"></i>
                            <input type="file" id="configFileInput" class="d-none" accept=".conf,.yml,.yaml,.txt,Dockerfile*">
                        </label>
                        <button type="button" id="btnClearConfig" class="btn btn-sm btn-outline-danger" title="Clear input"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <textarea id="configInput" class="form-control font-monospace small mb-3" rows="18" spellcheck="false" placeholder="Paste your Dockerfile, docker-compose.yml, or nginx.conf here..."></textarea>
                    <button type="button" id="btnRunAudit" class="btn btn-primary w-100 fw-bold py-2">
                        <i class="bi bi-search me-2"></i>Run Security &amp; Best-Practice Audit
                    </button>
                </div>
            </div>
        </div>

        <!-- Right Report -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-clipboard2-pulse text-primary me-2"></i>Audit Results</h6>
                    <span class="badge bg-secondary" id="detectedTypeBadge">Dockerfile</span>
                </div>
                <div class="card-body">
                    <!-- Score Strip -->
                    <div class="row g-2 mb-4 text-center">
                        <div class="col-4">
                            <div class="p-3 rounded bg-light border">
                                <div class="small text-muted fw-semibold">Security Score</div>
                                <div class="fs-2 fw-bold font-monospace" id="scoreValue">100</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded bg-light border">
                                <div class="small text-muted fw-semibold">Critical / High</div>
                                <div class="fs-3 fw-bold text-danger font-monospace" id="critHighCount">0</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded bg-light border">
                                <div class="small text-muted fw-semibold">Med / Low</div>
                                <div class="fs-3 fw-bold text-warning font-monospace" id="medLowCount">0</div>
                            </div>
                        </div>
                    </div>

                    <div id="auditFindingsContainer" style="max-height: 390px; overflow-y: auto;" class="mb-4"></div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold small text-uppercase text-muted mb-0">Recommended Hardening Snippets</h6>
                        <button type="button" id="btnCopyHardening" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-clipboard me-1"></i>Copy Fixes
                        </button>
                    </div>
                    <pre id="hardeningSnippetBox" class="bg-dark text-light p-3 rounded-3 font-monospace small mb-0" style="max-height: 200px; overflow-y: auto;"></pre>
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
        dockerfile: `FROM node:latest
WORKDIR /app
ENV DB_PASSWORD=supersecretpassword123
ENV STRIPE_SECRET=sk_live_demo_secret
COPY . .
RUN apt-get update && apt-get install -y curl
RUN curl -sSL https://example.com/install.sh | bash
RUN npm install
RUN chmod -R 777 /app/storage
EXPOSE 3000
CMD ["node", "server.js"]`,
        compose: `version: "3.8"
services:
  app:
    image: myorg/web-app:latest
    privileged: true
    volumes:
      - /var/run/docker.sock:/var/run/docker.sock
    environment:
      - APP_ENV=production
      - DB_PASSWORD=admin12345
    ports:
      - "80:8080"
  postgres:
    image: postgres:latest
    environment:
      POSTGRES_PASSWORD: my_plaintext_password
    ports:
      - "5432:5432"`,
        nginx: `server {
    listen 80;
    listen 443 ssl;
    server_name example.com;

    ssl_protocols TLSv1 TLSv1.1 TLSv1.2;
    autoindex on;

    root /var/www/html/public;
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
}`
    };

    const configInput = document.getElementById('configInput');
    const configTypeSelect = document.getElementById('configTypeSelect');
    const btnClearConfig = document.getElementById('btnClearConfig');
    const btnRunAudit = document.getElementById('btnRunAudit');
    const detectedTypeBadge = document.getElementById('detectedTypeBadge');
    const scoreValue = document.getElementById('scoreValue');
    const critHighCount = document.getElementById('critHighCount');
    const medLowCount = document.getElementById('medLowCount');
    const auditFindingsContainer = document.getElementById('auditFindingsContainer');
    const hardeningSnippetBox = document.getElementById('hardeningSnippetBox');
    const btnCopyHardening = document.getElementById('btnCopyHardening');

    function escapeHtml(str) {
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function detectFormat(text) {
        if (configTypeSelect.value !== 'auto') return configTypeSelect.value;
        if (/^\s*FROM\s+/im.test(text) || /^\s*(RUN|CMD|ENTRYPOINT|WORKDIR)\s+/im.test(text)) return 'dockerfile';
        if (/services:\s*$/im.test(text) || /^\s*image:\s+/im.test(text)) return 'compose';
        if (/server\s*\{|location\s+|listen\s+\d+/im.test(text)) return 'nginx';
        return 'dockerfile';
    }

    function auditDockerfile(text) {
        const lines = text.split(/\r?\n/);
        const findings = [];
        const fixes = [];

        lines.forEach((raw, idx) => {
            const lineNum = idx + 1;
            const line = raw.trim();
            if (!line || line.startsWith('#')) return;

            if (/^FROM\s+([^\s]+)(?:\s+AS\s+|$)/i.test(line)) {
                const img = line.match(/^FROM\s+([^\s]+)/i)[1];
                if (img !== 'scratch' && (!img.includes(':') || /:latest$/i.test(img)) && !img.includes('@sha256:')) {
                    findings.push({ severity: 'high', line: lineNum, title: 'Unpinned Base Image (:latest or missing tag)', detail: `Line ${lineNum}: "${img}" makes builds non-reproducible and risks unexpected breaking updates.`, fix: 'Pin an immutable minor/patch tag or SHA256 digest (e.g. node:22.11-alpine).' });
                }
            }
            if (/^(ENV|ARG)\s+.*?(PASSWORD|SECRET|TOKEN|PRIVATE_KEY|API_KEY)\s*[=\s]/i.test(line)) {
                findings.push({ severity: 'critical', line: lineNum, title: 'Hardcoded Secret in Image Layer', detail: `Line ${lineNum}: Secrets in ENV/ARG remain permanently readable via "docker history".`, fix: 'Use runtime env injection or Docker BuildKit "--mount=type=secret".' });
            }
            if (/curl\b.*\|\s*(bash|sh)|wget\b.*\|\s*(bash|sh)/i.test(line)) {
                findings.push({ severity: 'high', line: lineNum, title: 'Remote Script Piped Directly to Shell', detail: `Line ${lineNum}: Piping unverified remote scripts into bash/sh exposes builds to supply-chain tampering.`, fix: 'Download the script/binary, verify its SHA256 checksum, then execute.' });
            }
            if (/chmod\s+(-R\s+)?777\b/.test(line)) {
                findings.push({ severity: 'high', line: lineNum, title: 'World-Writable Permissions (chmod 777)', detail: `Line ${lineNum}: Grants read/write/execute to all system users inside the container.`, fix: 'Use least-privilege ownership (chown appuser:appuser) and 750/640 modes.' });
            }
            if (/apt-get\s+install/i.test(line) && !/--no-install-recommends/.test(line)) {
                findings.push({ severity: 'medium', line: lineNum, title: 'apt-get install Missing --no-install-recommends', detail: `Line ${lineNum}: Installs optional packages that bloat image size and attack surface.`, fix: 'Add "--no-install-recommends" and clean "/var/lib/apt/lists/*" in the same RUN layer.' });
            }
            if (/^ADD\s+/i.test(line) && !/https?:\/\//i.test(line)) {
                findings.push({ severity: 'low', line: lineNum, title: 'Use COPY Instead of ADD for Local Files', detail: `Line ${lineNum}: ADD silently extracts tarballs and fetches URLs; COPY is explicit and safer.`, fix: 'Replace ADD with COPY.' });
            }
            if (/^EXPOSE\s+.*\b22\b/i.test(line)) {
                findings.push({ severity: 'medium', line: lineNum, title: 'SSH Port (22) Exposed in Container', detail: `Line ${lineNum}: Running an SSH daemon inside containers violates single-process design and expands attack surface.`, fix: 'Remove EXPOSE 22 and use "docker exec" or bastion debugging instead.' });
            }
            if (/^\s*RUN\s+.*\bnpm\s+install\b/i.test(line) && !/\s-g\b|--global/.test(line)) {
                findings.push({ severity: 'low', line: lineNum, title: 'Use "npm ci" Instead of "npm install"', detail: `Line ${lineNum}: "npm install" can mutate dependencies outside lockfile hashes.`, fix: 'Use "npm ci --omit=dev" for deterministic, faster production builds.' });
            }
        });

        const copyDotIdx = lines.findIndex(l => /^\s*COPY\s+\.\s+/i.test(l));
        const depInstallIdx = lines.findIndex(l => /npm\s+(ci|install)|composer\s+install|pip\s+install/i.test(l));
        if (copyDotIdx !== -1 && depInstallIdx !== -1 && copyDotIdx < depInstallIdx) {
            findings.push({ severity: 'medium', line: copyDotIdx + 1, title: 'Inefficient Layer Caching (COPY . . before dependency install)', detail: `Line ${copyDotIdx + 1}: Copying the entire repo before installing packages invalidates dependency cache on every code edit.`, fix: 'COPY package.json / composer.json / requirements.txt first, run install, then COPY . .' });
        }

        if (!/^\s*USER\s+(?!root\b|0\b)\S+/im.test(text)) {
            findings.push({ severity: 'high', line: null, title: 'Container Runs as Root User', detail: 'No non-root USER instruction found. Processes inside the container run with UID 0.', fix: 'Create and switch to a non-root user before CMD/ENTRYPOINT.' });
            fixes.push('# Switch to non-root user\nRUN addgroup --system app && adduser --system --ingroup app app\nUSER app');
        }
        if (!/^\s*HEALTHCHECK\s+/im.test(text)) {
            findings.push({ severity: 'low', line: null, title: 'Missing HEALTHCHECK Instruction', detail: 'Orchestrators cannot detect hung application processes without a health check.', fix: 'Add HEALTHCHECK CMD curl -f http://localhost:3000/health || exit 1' });
            fixes.push('HEALTHCHECK --interval=30s --timeout=5s --retries=3 CMD wget -qO- http://localhost:3000/health || exit 1');
        }

        return { label: 'Dockerfile', findings, fixes };
    }

    function auditCompose(text) {
        const lines = text.split(/\r?\n/);
        const findings = [];
        const fixes = [];

        lines.forEach((raw, idx) => {
            const lineNum = idx + 1;
            const line = raw.trim();
            if (!line || line.startsWith('#')) return;

            if (/privileged:\s*true/i.test(line)) {
                findings.push({ severity: 'critical', line: lineNum, title: 'Privileged Container Mode Enabled', detail: `Line ${lineNum}: "privileged: true" disables isolation and grants near-root host capabilities.`, fix: 'Remove privileged: true and grant only specific capabilities with cap_add if strictly required.' });
                fixes.push('cap_drop:\n  - ALL\nsecurity_opt:\n  - no-new-privileges:true');
            }
            if (/\/var\/run\/docker\.sock/.test(line)) {
                findings.push({ severity: 'critical', line: lineNum, title: 'Docker Socket Mounted Inside Container', detail: `Line ${lineNum}: Mounting docker.sock allows full root-equivalent control over the host daemon.`, fix: 'Avoid mounting docker.sock, or isolate via a read-only socket proxy.' });
            }
            if (/network_mode:\s*["']?host["']?/i.test(line)) {
                findings.push({ severity: 'high', line: lineNum, title: 'Host Network Mode Enabled (network_mode: host)', detail: `Line ${lineNum}: Bypasses Docker network isolation and exposes host sockets directly to the container.`, fix: 'Use a user-defined bridge network and publish only explicit ports.' });
            }
            if (/image:\s*\S+:latest\b/i.test(line)) {
                findings.push({ severity: 'medium', line: lineNum, title: 'Unpinned :latest Image Tag', detail: `Line ${lineNum}: Using ":latest" risks unexpected breaking changes across deployments.`, fix: 'Pin a specific version tag (e.g., postgres:16.4-alpine).' });
            }
            if (/-\s*["']?(3306|5432|6379|27017):\d+["']?/.test(line)) {
                findings.push({ severity: 'high', line: lineNum, title: 'Database / Cache Port Exposed on All Interfaces (0.0.0.0)', detail: `Line ${lineNum}: Publishing internal DB ports without 127.0.0.1 exposes them externally if firewall rules lapse.`, fix: 'Bind strictly to localhost ("127.0.0.1:5432:5432") or use internal Docker networks without publishing ports.' });
            }
            if (/(PASSWORD|SECRET|TOKEN|API_KEY)\s*[:=]\s*["']?[A-Za-z0-9_\-!@#%^&*]{6,}["']?/i.test(line) && !/\$\{/.test(line)) {
                findings.push({ severity: 'high', line: lineNum, title: 'Plaintext Credential in Compose File', detail: `Line ${lineNum}: Avoid committing literal passwords or tokens inside docker-compose.yml.`, fix: 'Reference environment variables (${DB_PASSWORD}) or Docker secrets.' });
            }
        });

        if (!/no-new-privileges/i.test(text)) {
            findings.push({ severity: 'low', line: null, title: 'Missing security_opt: no-new-privileges:true', detail: 'Adding no-new-privileges prevents privilege escalation via setuid binaries.', fix: 'Add security_opt: ["no-new-privileges:true"] to services.' });
            fixes.push('security_opt:\n  - no-new-privileges:true\nread_only: true\nrestart: unless-stopped');
        }
        if (!/restart:/i.test(text)) {
            findings.push({ severity: 'low', line: null, title: 'Missing Service restart Policy', detail: 'Containers stay down after host reboots or crashes without a restart policy.', fix: 'Add "restart: unless-stopped" to long-running services.' });
        }
        if (!/healthcheck:/i.test(text)) {
            findings.push({ severity: 'low', line: null, title: 'Missing Service healthcheck', detail: 'Dependent services cannot wait on readiness reliably without healthcheck.', fix: 'Define healthcheck and depends_on condition: service_healthy.' });
        }

        return { label: 'docker-compose.yml', findings, fixes };
    }

    function auditNginx(text) {
        const lines = text.split(/\r?\n/);
        const findings = [];
        const fixes = [];

        lines.forEach((raw, idx) => {
            const lineNum = idx + 1;
            const line = raw.trim();
            if (!line || line.startsWith('#')) return;

            if (/ssl_protocols\b.*\bTLSv1(\.1)?\b/i.test(line)) {
                findings.push({ severity: 'critical', line: lineNum, title: 'Deprecated & Insecure TLS Protocol Enabled (TLSv1 / TLSv1.1)', detail: `Line ${lineNum}: TLS 1.0 and 1.1 are deprecated and vulnerable to protocol attacks.`, fix: 'Use strictly "ssl_protocols TLSv1.2 TLSv1.3;".' });
                fixes.push('ssl_protocols TLSv1.2 TLSv1.3;\nssl_prefer_server_ciphers on;');
            }
            if (/autoindex\s+on\s*;/i.test(line)) {
                findings.push({ severity: 'high', line: lineNum, title: 'Directory Listing Enabled (autoindex on)', detail: `Line ${lineNum}: Exposes server directory contents to anyone browsing folder URLs.`, fix: 'Set "autoindex off;" or remove the directive.' });
            }
            if (/add_header\s+Access-Control-Allow-Origin\s+["']?\*["']?/i.test(line)) {
                findings.push({ severity: 'high', line: lineNum, title: 'Wildcard CORS Origin (*)', detail: `Line ${lineNum}: Allows arbitrary third-party websites to read responses via cross-origin fetch.`, fix: 'Restrict Access-Control-Allow-Origin to explicit trusted domains.' });
            }
            if (/proxy_pass\s+http:\/\//i.test(line) && !/proxy_set_header\s+X-Forwarded-Proto/i.test(text)) {
                findings.push({ severity: 'low', line: lineNum, title: 'Missing X-Forwarded-Proto Proxy Header', detail: `Line ${lineNum}: Backend apps may misdetect HTTP instead of HTTPS when proxied.`, fix: 'Add "proxy_set_header X-Forwarded-Proto $scheme;" in location block.' });
            }
        });

        if (!/server_tokens\s+off\s*;/i.test(text)) {
            findings.push({ severity: 'medium', line: null, title: 'Missing server_tokens off', detail: 'Nginx exposes its exact version number in Server headers and default error pages.', fix: 'Add "server_tokens off;" inside http or server block.' });
            fixes.push('server_tokens off;');
        }
        if (!/Strict-Transport-Security/i.test(text)) {
            findings.push({ severity: 'high', line: null, title: 'Missing HSTS (Strict-Transport-Security) Header', detail: 'Without HSTS, visitors are vulnerable to SSL-stripping downgrade attacks on initial HTTP visits.', fix: 'Add Strict-Transport-Security header with max-age=31536000.' });
            fixes.push('add_header Strict-Transport-Security "max-age=31536000; includeSubDomains; preload" always;');
        }
        if (!/X-Frame-Options/i.test(text) && !/frame-ancestors/i.test(text)) {
            findings.push({ severity: 'medium', line: null, title: 'Missing Clickjacking Protection (X-Frame-Options / CSP frame-ancestors)', detail: 'Your site could be embedded in malicious iframes without framing restrictions.', fix: 'Add X-Frame-Options "SAMEORIGIN" and CSP frame-ancestors.' });
            fixes.push('add_header X-Frame-Options "DENY" always;\nadd_header X-Content-Type-Options "nosniff" always;\nadd_header Referrer-Policy "strict-origin-when-cross-origin" always;');
        }
        if (!/X-Content-Type-Options/i.test(text)) {
            findings.push({ severity: 'medium', line: null, title: 'Missing X-Content-Type-Options "nosniff"', detail: 'Browsers may MIME-sniff untrusted uploads as executable scripts.', fix: 'Add add_header X-Content-Type-Options "nosniff" always;' });
        }
        if (!/Content-Security-Policy/i.test(text)) {
            findings.push({ severity: 'medium', line: null, title: 'Missing Content-Security-Policy (CSP)', detail: 'CSP mitigates XSS and unauthorized script injection.', fix: 'Define a baseline Content-Security-Policy header.' });
        }
        if (!/location\s+~?\s*.*(\\\.|\.env|\.git)/i.test(text)) {
            findings.push({ severity: 'high', line: null, title: 'Hidden Dotfiles (.env / .git) Not Explicitly Blocked', detail: 'Without a dotfile deny rule, misconfigured static roots can accidentally expose .env or .git history.', fix: 'Block hidden dotfiles while allowing .well-known ACME challenges.' });
            fixes.push('location ~ /\\.(?!well-known).* {\n    deny all;\n    return 404;\n}');
        }
        if (/listen\s+80\b/i.test(text) && !/return\s+301\s+https:\/\//i.test(text)) {
            findings.push({ severity: 'medium', line: null, title: 'HTTP (Port 80) Not Redirected to HTTPS', detail: 'Port 80 listener does not redirect plaintext requests to HTTPS.', fix: 'Add "return 301 https://$host$request_uri;" inside port 80 server block.' });
            fixes.push('server {\n    listen 80;\n    server_name example.com;\n    return 301 https://$host$request_uri;\n}');
        }
        if (!/gzip\s+on\s*;/i.test(text)) {
            findings.push({ severity: 'low', line: null, title: 'Gzip Compression Not Enabled', detail: 'Enabling gzip reduces CSS/JS/JSON payload sizes by 60–80%.', fix: 'Add "gzip on;" and configure gzip_types.' });
            fixes.push('gzip on;\ngzip_types text/plain text/css application/json application/javascript text/xml application/xml;');
        }

        return { label: 'nginx.conf', findings, fixes };
    }

    function runAudit() {
        const text = configInput.value || '';
        if (!text.trim()) {
            auditFindingsContainer.innerHTML = '<div class="text-center text-muted py-5 small">Paste a configuration file to run the audit.</div>';
            hardeningSnippetBox.textContent = '';
            scoreValue.textContent = '-';
            critHighCount.textContent = '0';
            medLowCount.textContent = '0';
            return;
        }

        const fmt = detectFormat(text);
        const result = fmt === 'compose' ? auditCompose(text) : fmt === 'nginx' ? auditNginx(text) : auditDockerfile(text);
        detectedTypeBadge.textContent = result.label;

        const weights = { critical: 25, high: 15, medium: 8, low: 4 };
        let penalty = 0;
        let ch = 0;
        let ml = 0;

        result.findings.forEach(f => {
            penalty += weights[f.severity] || 5;
            if (f.severity === 'critical' || f.severity === 'high') ch++;
            else ml++;
        });

        const score = Math.max(0, 100 - penalty);
        scoreValue.textContent = score;
        scoreValue.className = `fs-2 fw-bold font-monospace ${score >= 80 ? 'text-success' : score >= 50 ? 'text-warning' : 'text-danger'}`;
        critHighCount.textContent = ch;
        medLowCount.textContent = ml;

        if (!result.findings.length) {
            auditFindingsContainer.innerHTML = '<div class="alert alert-success small"><i class="bi bi-shield-fill-check me-2"></i>No security or best-practice issues detected!</div>';
        } else {
            const badgeColors = { critical: 'bg-danger', high: 'bg-warning text-dark', medium: 'bg-info text-dark', low: 'bg-secondary' };
            auditFindingsContainer.innerHTML = result.findings.map(f => `
                <div class="card mb-2 border shadow-none finding-card finding-${f.severity}">
                    <div class="card-body py-2 px-3 small">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-dark">${escapeHtml(f.title)}</strong>
                            <span class="badge ${badgeColors[f.severity]} text-uppercase">${f.severity}</span>
                        </div>
                        <div class="text-secondary mb-1">${escapeHtml(f.detail)}</div>
                        <div class="text-primary fw-semibold"><i class="bi bi-wrench me-1"></i>${escapeHtml(f.fix)}</div>
                    </div>
                </div>
            `).join('');
        }

        hardeningSnippetBox.textContent = result.fixes.length
            ? result.fixes.join('\n\n')
            : '# Configuration looks solid! Follow least-privilege secrets & regular image patching.';
    }

    const configFileInput = document.getElementById('configFileInput');
    let auditDebounceTimer = null;

    btnRunAudit.addEventListener('click', runAudit);
    configTypeSelect.addEventListener('change', runAudit);
    configInput.addEventListener('input', () => {
        clearTimeout(auditDebounceTimer);
        auditDebounceTimer = setTimeout(runAudit, 250);
    });
    configFileInput.addEventListener('change', async (e) => {
        const file = e.target.files[0];
        if (!file) return;
        configInput.value = await file.text();
        const fname = file.name.toLowerCase();
        if (fname.includes('dockerfile')) configTypeSelect.value = 'dockerfile';
        else if (fname.includes('compose')) configTypeSelect.value = 'compose';
        else if (fname.includes('nginx') || fname.endsWith('.conf')) configTypeSelect.value = 'nginx';
        else configTypeSelect.value = 'auto';
        runAudit();
        e.target.value = '';
    });
    btnClearConfig.addEventListener('click', () => { configInput.value = ''; runAudit(); });
    btnCopyHardening.addEventListener('click', () => {
        if (!hardeningSnippetBox.textContent) return;
        copyToClipboard(hardeningSnippetBox.textContent, btnCopyHardening, 'Hardening snippets copied!');
    });

    document.querySelectorAll('.sample-cfg').forEach(el => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            configTypeSelect.value = 'auto';
            configInput.value = SAMPLES[el.dataset.cfg] || '';
            runAudit();
        });
    });

    configInput.value = SAMPLES.dockerfile;
    runAudit();
});
</script>
@endpush
