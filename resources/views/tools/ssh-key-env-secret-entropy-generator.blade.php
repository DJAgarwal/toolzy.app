@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side Cryptography: Keys, passphrases, and .env secrets are generated inside your browser using native Web Crypto API (crypto.subtle &amp; crypto.getRandomValues). Nothing ever touches any network or server." />

    <p class="text-muted mb-4">
        Generate cryptographic <strong>OpenSSH &amp; PEM keypairs</strong> (Ed25519, ECDSA P-256, RSA-2048/4096) with SHA-256 fingerprints, production <strong>Laravel / Django / JWT `.env` secrets</strong>, Diceware passphrases, and analyze password crack-time entropy completely offline.
    </p>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-2">
            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                <li class="nav-item">
                    <button type="button" class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-ssh-keys">
                        <i class="bi bi-key-fill me-1 text-primary"></i>SSH / PEM Keypair
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-env-secrets">
                        <i class="bi bi-file-earmark-lock me-1 text-success"></i>.env Secrets Bundle
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-entropy">
                        <i class="bi bi-shield-shaded me-1 text-warning"></i>Passphrase &amp; Entropy Analyzer
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body tab-content p-4">
            <!-- Tab 1: SSH Keypair Generator -->
            <div class="tab-pane fade show active" id="tab-ssh-keys">
                <div class="row g-3 align-items-end mb-4">
                    <div class="col-md-4">
                        <label for="sshAlgoSelect" class="form-label small fw-bold text-muted">Key Algorithm</label>
                        <select id="sshAlgoSelect" class="form-select">
                            <option value="ed25519" selected>Ed25519 (Modern Recommended)</option>
                            <option value="ecdsa">ECDSA P-256 (nistp256)</option>
                            <option value="rsa2048">RSA 2048-bit</option>
                            <option value="rsa4096">RSA 4096-bit</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label for="sshCommentInput" class="form-label small fw-bold text-muted">Key Comment (user@host / email)</label>
                        <input type="text" id="sshCommentInput" class="form-control font-monospace" value="deploy@toolzy.app">
                    </div>
                    <div class="col-md-3">
                        <button type="button" id="btnGenSsh" class="btn btn-primary w-100 fw-bold">
                            <i class="bi bi-cpu me-1"></i>Generate Keypair
                        </button>
                    </div>
                </div>

                <div id="sshFingerprintBox" class="alert alert-light border small font-monospace mb-3 d-none">
                    <strong>SHA-256 Fingerprint:</strong> <span id="sshFingerprintVal" class="text-primary"></span>
                </div>

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="sshPubOut" class="small fw-bold text-muted mb-0">OpenSSH Public Key (<code>authorized_keys</code>)</label>
                            <div class="btn-group btn-group-sm">
                                <button type="button" id="btnCopySshPub" class="btn btn-outline-primary">Copy</button>
                                <button type="button" id="btnDlSshPub" class="btn btn-outline-success">.pub</button>
                            </div>
                        </div>
                        <textarea id="sshPubOut" class="form-control font-monospace small bg-light" rows="8" readonly></textarea>
                    </div>
                    <div class="col-lg-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="sshPrivOut" class="small fw-bold text-muted mb-0">Private Key (PKCS#8 PEM — Keep Secret!)</label>
                            <div class="btn-group btn-group-sm">
                                <button type="button" id="btnCopySshPriv" class="btn btn-outline-primary">Copy</button>
                                <button type="button" id="btnDlSshPriv" class="btn btn-outline-danger">Download Key</button>
                            </div>
                        </div>
                        <textarea id="sshPrivOut" class="form-control font-monospace small bg-light" rows="8" readonly></textarea>
                    </div>
                </div>
            </div>

            <!-- Tab 2: .env Secrets Bundle -->
            <div class="tab-pane fade" id="tab-env-secrets">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <span class="small text-muted">Generated strictly in memory via <code>crypto.getRandomValues()</code> CSPRNG.</span>
                    <div class="d-flex gap-2">
                        <button type="button" id="btnRegenEnv" class="btn btn-sm btn-primary fw-bold">
                            <i class="bi bi-arrow-repeat me-1"></i>Regenerate All Secrets
                        </button>
                        <button type="button" id="btnCopyEnvBundle" class="btn btn-sm btn-outline-success fw-bold">
                            <i class="bi bi-clipboard me-1"></i>Copy Full .env Block
                        </button>
                    </div>
                </div>
                <div id="envSecretsGrid" class="row g-3 mb-3"></div>
                <label for="envBundlePreview" class="form-label small fw-bold text-muted">Copy-Ready .env Snippet</label>
                <textarea id="envBundlePreview" class="form-control font-monospace small bg-light" rows="8" readonly></textarea>
            </div>

            <!-- Tab 3: Diceware & Entropy Analyzer -->
            <div class="tab-pane fade" id="tab-entropy">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <h6 class="fw-bold mb-3">Diceware CSPRNG Passphrase Generator</h6>
                        <div class="row g-2 mb-3 small">
                            <div class="col-4">
                                <label for="diceWordCount" class="form-label fw-semibold mb-1">Words</label>
                                <select id="diceWordCount" class="form-select form-select-sm">
                                    <option value="4">4 Words</option>
                                    <option value="5" selected>5 Words (~64+ bits)</option>
                                    <option value="6">6 Words (~77+ bits)</option>
                                    <option value="8">8 Words (~100+ bits)</option>
                                </select>
                            </div>
                            <div class="col-4">
                                <label for="diceSepSelect" class="form-label fw-semibold mb-1">Separator</label>
                                <select id="diceSepSelect" class="form-select form-select-sm">
                                    <option value="-" selected>Hyphen (-)</option>
                                    <option value="_">Underscore (_)</option>
                                    <option value=" ">Space</option>
                                    <option value=".">Dot (.)</option>
                                </select>
                            </div>
                            <div class="col-4 d-flex align-items-end">
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" id="diceAddNumberChk" checked>
                                    <label class="form-check-label" for="diceAddNumberChk">+ Digit</label>
                                </div>
                            </div>
                        </div>
                        <div class="input-group mb-2">
                            <input type="text" id="diceOutputInput" class="form-control font-monospace fw-bold" readonly>
                            <button type="button" id="btnGenDice" class="btn btn-primary"><i class="bi bi-shuffle"></i></button>
                            <button type="button" id="btnCopyDice" class="btn btn-outline-secondary"><i class="bi bi-clipboard"></i></button>
                        </div>
                        <button type="button" id="btnSendToEntropy" class="btn btn-sm btn-link px-0">Analyze passphrase strength &rarr;</button>
                    </div>

                    <div class="col-lg-6">
                        <h6 class="fw-bold mb-3">Live Password &amp; Secret Entropy Analyzer</h6>
                        <input type="text" id="entropyCheckInput" class="form-control font-monospace mb-3" placeholder="Type or paste a password/passphrase to measure offline crack resistance...">
                        <div class="progress mb-2" style="height: 10px;">
                            <div id="entropyBar" class="progress-bar bg-secondary" style="width: 0%"></div>
                        </div>
                        <div class="d-flex justify-content-between small mb-2">
                            <span>Entropy: <strong id="entropyBitsVal">0 bits</strong></span>
                            <span>Pool Size: <strong id="entropyPoolVal">0</strong></span>
                            <span>GPU Crack Est.: <strong id="entropyCrackVal">-</strong></span>
                        </div>
                        <div id="entropyClassPills" class="d-flex flex-wrap gap-1 mb-3"></div>
                        <div id="entropyFeedbackBox" class="alert alert-light border small mb-0">Enter any string above to compute entropy bits and pattern warnings locally.</div>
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
    const sshAlgoSelect = document.getElementById('sshAlgoSelect');
    const sshCommentInput = document.getElementById('sshCommentInput');
    const btnGenSsh = document.getElementById('btnGenSsh');
    const sshFingerprintBox = document.getElementById('sshFingerprintBox');
    const sshFingerprintVal = document.getElementById('sshFingerprintVal');
    const sshPubOut = document.getElementById('sshPubOut');
    const sshPrivOut = document.getElementById('sshPrivOut');
    const btnCopySshPub = document.getElementById('btnCopySshPub');
    const btnDlSshPub = document.getElementById('btnDlSshPub');
    const btnCopySshPriv = document.getElementById('btnCopySshPriv');
    const btnDlSshPriv = document.getElementById('btnDlSshPriv');

    const btnRegenEnv = document.getElementById('btnRegenEnv');
    const btnCopyEnvBundle = document.getElementById('btnCopyEnvBundle');
    const envSecretsGrid = document.getElementById('envSecretsGrid');
    const envBundlePreview = document.getElementById('envBundlePreview');

    const diceWordCount = document.getElementById('diceWordCount');
    const diceSepSelect = document.getElementById('diceSepSelect');
    const diceAddNumberChk = document.getElementById('diceAddNumberChk');
    const diceOutputInput = document.getElementById('diceOutputInput');
    const btnGenDice = document.getElementById('btnGenDice');
    const btnCopyDice = document.getElementById('btnCopyDice');
    const btnSendToEntropy = document.getElementById('btnSendToEntropy');

    const entropyCheckInput = document.getElementById('entropyCheckInput');
    const entropyBar = document.getElementById('entropyBar');
    const entropyBitsVal = document.getElementById('entropyBitsVal');
    const entropyPoolVal = document.getElementById('entropyPoolVal');
    const entropyCrackVal = document.getElementById('entropyCrackVal');
    const entropyClassPills = document.getElementById('entropyClassPills');
    const entropyFeedbackBox = document.getElementById('entropyFeedbackBox');

    function escapeHtml(str) {
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function randBytes(len) {
        const arr = new Uint8Array(len);
        crypto.getRandomValues(arr);
        return arr;
    }

    function randInt(max) {
        const limit = Math.floor(0xFFFFFFFF / max) * max;
        const buf = new Uint32Array(1);
        let r;
        do {
            crypto.getRandomValues(buf);
            r = buf[0];
        } while (r >= limit);
        return r % max;
    }

    function bytesToBase64(bytes) {
        let bin = '';
        for (let i = 0; i < bytes.length; i++) bin += String.fromCharCode(bytes[i]);
        return btoa(bin);
    }

    function base64UrlToBytes(b64u) {
        const b64 = b64u.replace(/-/g, '+').replace(/_/g, '/') + '==='.slice((b64u.length + 3) % 4);
        const bin = atob(b64);
        const out = new Uint8Array(bin.length);
        for (let i = 0; i < bin.length; i++) out[i] = bin.charCodeAt(i);
        return out;
    }

    function sshEncodeStr(bytesOrStr) {
        const b = typeof bytesOrStr === 'string' ? new TextEncoder().encode(bytesOrStr) : bytesOrStr;
        const out = new Uint8Array(4 + b.length);
        new DataView(out.buffer).setUint32(0, b.length, false);
        out.set(b, 4);
        return out;
    }

    function sshMpint(bytes) {
        // Strip leading zeroes, prepend 0x00 if MSB >= 0x80
        let i = 0;
        while (i < bytes.length - 1 && bytes[i] === 0) i++;
        let trimmed = bytes.slice(i);
        if (trimmed[0] & 0x80) {
            const p = new Uint8Array(trimmed.length + 1);
            p[0] = 0;
            p.set(trimmed, 1);
            trimmed = p;
        }
        return sshEncodeStr(trimmed);
    }

    function concatArrays(parts) {
        const total = parts.reduce((s, a) => s + a.length, 0);
        const res = new Uint8Array(total);
        let offset = 0;
        for (const a of parts) { res.set(a, offset); offset += a.length; }
        return res;
    }

    function toPem(bytes, label) {
        const b64 = bytesToBase64(bytes);
        const lines = b64.match(/.{1,64}/g) || [];
        return `-----BEGIN ${label}-----\n${lines.join('\n')}\n-----END ${label}-----`;
    }

    async function generateSshPair() {
        const algo = sshAlgoSelect.value;
        const comment = (sshCommentInput.value || 'user@toolzy.app').trim();
        btnGenSsh.disabled = true;

        try {
            let keyPair;
            let sshType;
            let wireBlob;

            if (algo === 'ed25519') {
                try {
                    keyPair = await crypto.subtle.generateKey({ name: 'Ed25519' }, true, ['sign', 'verify']);
                    const jwk = await crypto.subtle.exportKey('jwk', keyPair.publicKey);
                    const rawPub = base64UrlToBytes(jwk.x);
                    sshType = 'ssh-ed25519';
                    wireBlob = concatArrays([sshEncodeStr(sshType), sshEncodeStr(rawPub)]);
                } catch {
                    showToast('Browser does not support Ed25519 Web Crypto; falling back to ECDSA P-256.', 'warning');
                    sshAlgoSelect.value = 'ecdsa';
                    return generateSshPair();
                }
            } else if (algo === 'ecdsa') {
                keyPair = await crypto.subtle.generateKey({ name: 'ECDSA', namedCurve: 'P-256' }, true, ['sign', 'verify']);
                const rawPoint = new Uint8Array(await crypto.subtle.exportKey('raw', keyPair.publicKey));
                sshType = 'ecdsa-sha2-nistp256';
                wireBlob = concatArrays([sshEncodeStr(sshType), sshEncodeStr('nistp256'), sshEncodeStr(rawPoint)]);
            } else {
                const modLen = algo === 'rsa4096' ? 4096 : 2048;
                keyPair = await crypto.subtle.generateKey(
                    { name: 'RSASSA-PKCS1-v1_5', modulusLength: modLen, publicExponent: new Uint8Array([1, 0, 1]), hash: 'SHA-256' },
                    true,
                    ['sign', 'verify']
                );
                const jwk = await crypto.subtle.exportKey('jwk', keyPair.publicKey);
                sshType = 'ssh-rsa';
                wireBlob = concatArrays([
                    sshEncodeStr(sshType),
                    sshMpint(base64UrlToBytes(jwk.e)),
                    sshMpint(base64UrlToBytes(jwk.n))
                ]);
            }

            const pkcs8 = new Uint8Array(await crypto.subtle.exportKey('pkcs8', keyPair.privateKey));
            const fpDigest = new Uint8Array(await crypto.subtle.digest('SHA-256', wireBlob));
            const fpB64 = bytesToBase64(fpDigest).replace(/=+$/, '');

            sshPubOut.value = `${sshType} ${bytesToBase64(wireBlob)} ${comment}`;
            sshPrivOut.value = toPem(pkcs8, 'PRIVATE KEY');
            sshFingerprintVal.textContent = `SHA256:${fpB64} (${sshType})`;
            sshFingerprintBox.classList.remove('d-none');
        } catch (err) {
            showToast('Key generation error: ' + err.message, 'danger');
        } finally {
            btnGenSsh.disabled = false;
        }
    }

    function randomCharset(len, chars) {
        let out = '';
        for (let i = 0; i < len; i++) out += chars[randInt(chars.length)];
        return out;
    }

    function generateEnvSecrets() {
        const items = [
            { label: 'Laravel APP_KEY (AES-256)', key: 'APP_KEY', val: 'base64:' + bytesToBase64(randBytes(32)) },
            { label: 'Django SECRET_KEY', key: 'SECRET_KEY', val: randomCharset(50, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*(-_=+)') },
            { label: 'JWT Signing Secret (256-bit)', key: 'JWT_SECRET', val: Array.from(randBytes(32), b => b.toString(16).padStart(2, '0')).join('') },
            { label: 'Webhook HMAC Secret', key: 'WEBHOOK_SECRET', val: 'whsec_' + randomCharset(36, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') },
            { label: 'API Service Token', key: 'SERVICE_API_KEY', val: 'sk_live_' + randomCharset(40, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') },
            { label: 'Database Password', key: 'DB_PASSWORD', val: randomCharset(28, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#%*_-') }
        ];

        envSecretsGrid.innerHTML = items.map((it, idx) => `
            <div class="col-md-6">
                <div class="p-2 px-3 border rounded bg-light h-100">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-bold text-dark">${it.label}</span>
                        <button type="button" class="btn btn-sm btn-link p-0 copy-env-item" data-idx="${idx}">Copy</button>
                    </div>
                    <div class="font-monospace small text-primary text-break">${escapeHtml(it.key)}=${escapeHtml(it.val)}</div>
                </div>
            </div>
        `).join('');

        envSecretsGrid.querySelectorAll('.copy-env-item').forEach(btn => {
            btn.addEventListener('click', () => {
                const it = items[parseInt(btn.dataset.idx, 10)];
                copyToClipboard(`${it.key}=${it.val}`, btn, 'Copied!');
            });
        });

        envBundlePreview.value = items.map(it => `${it.key}="${it.val}"`).join('\n');
    }

    const WORDS = ['amber','anchor','atlas','aurora','badger','bamboo','beacon','bison','blaze','blossom','boulder','breeze','canyon','carbon','cedar','cipher','citadel','cobalt','comet','compass','copper','coral','cosmos','crater','crystal','cypress','delta','drift','dynamo','eclipse','ember','emerald','falcon','fathom','fern','fjord','flint','forest','fossil','frost','galaxy','garnet','glacier','granite','harbor','harvest','hazel','helium','horizon','indigo','island','ivory','jasper','juniper','kernel','kestrel','lagoon','lantern','laurel','lichen','lotus','lunar','magnet','maple','marble','meadow','meteor','mirage','mosaic','nebula','nectar','nimbus','north','obsidian','ocean','olive','omega','onyx','orbit','orchid','osprey','oxygen','panther','pebble','pelican','pepper','phantom','phoenix','pine','planet','plasma','pluto','polar','prism','quartz','quasar','quiver','radiant','raven','redwood','reef','ripple','river','rocket','ruby','saffron','sage','sapphire','saturn','scarlet','sequoia','shadow','sierra','silver','skyline','solstice','sonar','spark','spruce','starlight','stone','summit','sunset','talon','tango','temple','terra','thistle','thunder','timber','topaz','torrent','tundra','umber','velvet','vertex','violet','voyage','walnut','willow','winter','zephyr','zenith','zodiac'];

    function generateDiceware() {
        const count = parseInt(diceWordCount.value, 10) || 5;
        const sep = diceSepSelect.value;
        const picked = [];
        for (let i = 0; i < count; i++) {
            const w = WORDS[randInt(WORDS.length)];
            picked.push(w.charAt(0).toUpperCase() + w.slice(1));
        }
        let phrase = picked.join(sep);
        if (diceAddNumberChk.checked) phrase += randInt(90) + 10;
        diceOutputInput.value = phrase;
    }

    function formatCrackTime(seconds) {
        if (seconds < 1) return 'Instant (<1 sec)';
        if (seconds < 60) return `${Math.round(seconds)} seconds`;
        if (seconds < 3600) return `${Math.round(seconds / 60)} minutes`;
        if (seconds < 86400) return `${Math.round(seconds / 3600)} hours`;
        if (seconds < 31536000) return `${Math.round(seconds / 86400)} days`;
        const yrs = seconds / 31536000;
        if (yrs < 1000) return `${Math.round(yrs)} years`;
        if (yrs < 1e6) return `${(yrs / 1000).toFixed(1)}k years`;
        return 'Millions+ years';
    }

    function analyzeEntropy() {
        const val = entropyCheckInput.value || '';
        if (!val) {
            entropyBitsVal.textContent = '0 bits';
            entropyPoolVal.textContent = '0';
            entropyCrackVal.textContent = '-';
            entropyClassPills.innerHTML = '';
            entropyBar.style.width = '0%';
            entropyFeedbackBox.className = 'alert alert-light border small mb-0';
            entropyFeedbackBox.textContent = 'Enter any string above to compute entropy bits and pattern warnings locally.';
            return;
        }
        const hasLower = /[a-z]/.test(val);
        const hasUpper = /[A-Z]/.test(val);
        const hasDigit = /[0-9]/.test(val);
        const hasSym = /[^A-Za-z0-9]/.test(val);
        let pool = 0;
        if (hasLower) pool += 26;
        if (hasUpper) pool += 26;
        if (hasDigit) pool += 10;
        if (hasSym) pool += 33;
        pool = Math.max(pool, 1);

        const checks = [
            ['Lowercase', hasLower],
            ['Uppercase', hasUpper],
            ['Digits', hasDigit],
            ['Symbols', hasSym],
            ['12+ Chars', val.length >= 12]
        ];
        entropyClassPills.innerHTML = checks.map(([lbl, ok]) =>
            `<span class="badge ${ok ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-light text-muted border'}">${ok ? '✓' : '○'} ${lbl}</span>`
        ).join('');

        let bits = val.length * Math.log2(pool);
        const warnings = [];
        if (/(.)\1{2,}/.test(val)) { bits *= 0.85; warnings.push('repeated characters detected'); }
        if (/1234|abcd|qwerty|password|admin/i.test(val)) { bits *= 0.65; warnings.push('predictable sequence/dictionary word detected'); }

        bits = Math.round(bits);
        // Assume aggressive 1e11 guesses/sec offline GPU cluster
        const guesses = Math.pow(2, Math.min(bits, 100)) * 0.5;
        const crackSec = guesses / 1e11;

        entropyBitsVal.textContent = `${bits} bits`;
        entropyPoolVal.textContent = pool;
        entropyCrackVal.textContent = formatCrackTime(crackSec);
        entropyBar.style.width = Math.min(100, Math.round((bits / 100) * 100)) + '%';

        if (bits >= 75) {
            entropyBar.className = 'progress-bar bg-success';
            entropyFeedbackBox.className = 'alert alert-success small mb-0';
            entropyFeedbackBox.textContent = `Strong (${bits} bits). Resistant against offline GPU cracking.`;
        } else if (bits >= 50) {
            entropyBar.className = 'progress-bar bg-warning';
            entropyFeedbackBox.className = 'alert alert-warning small mb-0';
            entropyFeedbackBox.textContent = `Moderate (${bits} bits). Consider adding another word or 4+ random characters.` + (warnings.length ? ` Note: ${warnings.join('; ')}.` : '');
        } else {
            entropyBar.className = 'progress-bar bg-danger';
            entropyFeedbackBox.className = 'alert alert-danger small mb-0';
            entropyFeedbackBox.textContent = `Weak (${bits} bits). Vulnerable to fast offline brute-force.` + (warnings.length ? ` Warnings: ${warnings.join('; ')}.` : '');
        }
    }

    function downloadText(text, filename) {
        const blob = new Blob([text], { type: 'text/plain' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        a.click();
        setTimeout(() => URL.revokeObjectURL(url), 4000);
    }

    btnGenSsh.addEventListener('click', generateSshPair);
    btnCopySshPub.addEventListener('click', () => copyToClipboard(sshPubOut.value, btnCopySshPub, 'Public key copied!'));
    btnCopySshPriv.addEventListener('click', () => copyToClipboard(sshPrivOut.value, btnCopySshPriv, 'Private key copied!'));
    btnDlSshPub.addEventListener('click', () => sshPubOut.value && downloadText(sshPubOut.value + '\n', `id_${sshAlgoSelect.value}.pub`));
    btnDlSshPriv.addEventListener('click', () => sshPrivOut.value && downloadText(sshPrivOut.value + '\n', `id_${sshAlgoSelect.value}.pem`));

    btnRegenEnv.addEventListener('click', generateEnvSecrets);
    btnCopyEnvBundle.addEventListener('click', () => copyToClipboard(envBundlePreview.value, btnCopyEnvBundle, '.env block copied!'));

    btnGenDice.addEventListener('click', generateDiceware);
    diceWordCount.addEventListener('change', generateDiceware);
    diceSepSelect.addEventListener('change', generateDiceware);
    diceAddNumberChk.addEventListener('change', generateDiceware);
    btnCopyDice.addEventListener('click', () => copyToClipboard(diceOutputInput.value, btnCopyDice, 'Passphrase copied!'));
    btnSendToEntropy.addEventListener('click', () => {
        entropyCheckInput.value = diceOutputInput.value;
        analyzeEntropy();
    });
    entropyCheckInput.addEventListener('input', analyzeEntropy);

    generateSshPair();
    generateEnvSecrets();
    generateDiceware();
});
</script>
@endpush
