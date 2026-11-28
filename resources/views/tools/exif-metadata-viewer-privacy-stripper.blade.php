@extends('layouts.app')

@push('styles')
<style>
.exif-drop-zone {
    border: 2px dashed #0d6efd;
    background-color: #f8fafc;
    border-radius: 12px;
    padding: 32px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
}
.exif-drop-zone:hover, .exif-drop-zone.drag-over {
    background-color: #eff6ff;
    border-color: #0b5ed7;
}
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side Privacy: Your photos never leave your device. Binary EXIF/GPS inspection and metadata removal happen strictly inside your browser." />

    <p class="text-muted mb-4">
        Inspect hidden <strong>EXIF camera data, GPS coordinates, timestamps, and PNG text chunks</strong> embedded inside your photos, then strip all tracking metadata in one click (lossless JPEG header removal or clean canvas re-encode) for single photos or batches.
    </p>

    <!-- Drop Zone -->
    <div id="exifDropZone" class="exif-drop-zone mb-4">
        <input type="file" id="exifFileInput" accept="image/jpeg,image/png,image/webp,image/tiff" multiple class="d-none">
        <i class="bi bi-geo-alt-fill text-primary" style="font-size: 2.8rem;"></i>
        <h5 class="fw-bold text-dark mt-2 mb-1">Drop Photos Here or Click to Inspect &amp; Strip EXIF</h5>
        <p class="text-muted small mb-2">Supports single or batch JPEG, PNG, and WebP files. Zero uploads.</p>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
            <i class="bi bi-shield-lock me-1"></i> Reads EXIF, GPS, XMP &amp; PNG Chunks
        </span>
    </div>

    <!-- Workspace -->
    <div id="exifWorkspace" class="d-none">
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3 p-3 rounded-3 bg-light border">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <label for="stripModeSelect" class="small fw-bold text-muted mb-0">Strip Method:</label>
                <select id="stripModeSelect" class="form-select form-select-sm" style="width: auto;">
                    <option value="lossless" selected>Lossless Header Strip (JPEG/PNG binary)</option>
                    <option value="reencode">Clean Canvas Re-encode (All Formats, Quality 92%)</option>
                </select>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <button type="button" id="btnAddMorePhotos" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Add Photos</button>
                <button type="button" id="btnStripAllZip" class="btn btn-sm btn-success fw-bold">
                    <i class="bi bi-file-earmark-zip me-1"></i>Strip All &amp; Download
                </button>
                <button type="button" id="btnClearExifList" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Clear</button>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left: File List -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-images text-primary me-2"></i>Loaded Photos (<span id="photoCountLabel">0</span>)</h6>
                    </div>
                    <div id="photoQueueList" class="list-group list-group-flush small" style="max-height: 520px; overflow-y: auto;"></div>
                </div>
            </div>

            <!-- Right: Selected Photo Privacy Audit & Tags -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h6 class="mb-0 fw-bold text-truncate" id="selectedPhotoTitle">Select a photo to inspect metadata</h6>
                        <div class="d-flex gap-2">
                            <button type="button" id="btnCopyExifJson" class="btn btn-sm btn-outline-secondary" disabled>
                                <i class="bi bi-braces me-1"></i>Copy JSON
                            </button>
                            <button type="button" id="btnDownloadSingleClean" class="btn btn-sm btn-primary fw-semibold" disabled>
                                <i class="bi bi-shield-check me-1"></i>Download Clean Copy
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-3 align-items-center">
                            <div class="col-md-4 text-center">
                                <img id="selectedPhotoThumb" src="" alt="Selected photo preview" class="img-fluid rounded border shadow-sm" style="max-height: 170px;">
                            </div>
                            <div class="col-md-8">
                                <div id="privacyAlertBox" class="alert alert-secondary small mb-2"></div>
                                <div id="gpsCoordsBox" class="p-2 px-3 rounded bg-danger-subtle border border-danger-subtle small d-none"></div>
                            </div>
                        </div>

                        <h6 class="fw-bold small text-uppercase text-muted mb-2">Extracted Metadata Tags</h6>
                        <div class="table-responsive" style="max-height: 320px; overflow-y: auto;">
                            <table class="table table-sm table-striped small mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 34%;">Tag / Field</th>
                                        <th>Value</th>
                                    </tr>
                                </thead>
                                <tbody id="exifTagsBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}" src="{{ asset('js/jszip.min.js') }}"></script>
<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', () => {
    const exifDropZone = document.getElementById('exifDropZone');
    const exifFileInput = document.getElementById('exifFileInput');
    const exifWorkspace = document.getElementById('exifWorkspace');
    const stripModeSelect = document.getElementById('stripModeSelect');
    const btnAddMorePhotos = document.getElementById('btnAddMorePhotos');
    const btnStripAllZip = document.getElementById('btnStripAllZip');
    const btnClearExifList = document.getElementById('btnClearExifList');
    const photoCountLabel = document.getElementById('photoCountLabel');
    const photoQueueList = document.getElementById('photoQueueList');
    const selectedPhotoTitle = document.getElementById('selectedPhotoTitle');
    const selectedPhotoThumb = document.getElementById('selectedPhotoThumb');
    const privacyAlertBox = document.getElementById('privacyAlertBox');
    const gpsCoordsBox = document.getElementById('gpsCoordsBox');
    const exifTagsBody = document.getElementById('exifTagsBody');
    const btnCopyExifJson = document.getElementById('btnCopyExifJson');
    const btnDownloadSingleClean = document.getElementById('btnDownloadSingleClean');

    let items = []; // { id, file, buffer, url, tags, gps, hasPrivacyRisk }
    let selectedIndex = -1;

    const IFD0_TAGS = {
        0x010F: 'Camera Make', 0x0110: 'Camera Model', 0x0112: 'Orientation',
        0x0131: 'Software', 0x0132: 'Modify Date', 0x013B: 'Artist / Author',
        0x8298: 'Copyright', 0x8769: 'ExifIFD Pointer', 0x8825: 'GPSInfo Pointer'
    };
    const EXIF_TAGS = {
        0x829A: 'Exposure Time', 0x829D: 'F-Number', 0x8827: 'ISO Speed',
        0x9003: 'Date Taken (Original)', 0x9004: 'Create Date', 0x920A: 'Focal Length',
        0xA002: 'Pixel Width', 0xA003: 'Pixel Height', 0xA431: 'Body Serial Number',
        0xA433: 'Lens Make', 0xA434: 'Lens Model', 0x9286: 'User Comment'
    };
    const GPS_TAGS = {
        0x0001: 'GPSLatitudeRef', 0x0002: 'GPSLatitude', 0x0003: 'GPSLongitudeRef',
        0x0004: 'GPSLongitude', 0x0005: 'GPSAltitudeRef', 0x0006: 'GPSAltitude',
        0x001D: 'GPSDateStamp'
    };

    function escapeHtml(str) {
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function readAscii(view, start, len) {
        let s = '';
        for (let i = 0; i < len && start + i < view.byteLength; i++) {
            const c = view.getUint8(start + i);
            if (c === 0) break;
            if (c >= 32 && c <= 126) s += String.fromCharCode(c);
        }
        return s.trim();
    }

    function readTiffIfd(view, tiffStart, ifdOffset, littleEndian, dict) {
        const out = {};
        const pos = tiffStart + ifdOffset;
        if (pos + 2 > view.byteLength) return out;
        const entries = view.getUint16(pos, littleEndian);
        const TYPE_SIZE = { 1: 1, 2: 1, 3: 2, 4: 4, 5: 8, 7: 1, 9: 4, 10: 8 };

        for (let i = 0; i < entries; i++) {
            const entryPos = pos + 2 + i * 12;
            if (entryPos + 12 > view.byteLength) break;
            const tag = view.getUint16(entryPos, littleEndian);
            const type = view.getUint16(entryPos + 2, littleEndian);
            const count = view.getUint32(entryPos + 4, littleEndian);
            const size = (TYPE_SIZE[type] || 1) * count;
            const valOffset = size <= 4 ? entryPos + 8 : tiffStart + view.getUint32(entryPos + 8, littleEndian);
            if (valOffset + size > view.byteLength) continue;

            let value = null;
            if (type === 2) {
                value = readAscii(view, valOffset, count);
            } else if (type === 3) {
                value = count === 1 ? view.getUint16(valOffset, littleEndian) : Array.from({ length: count }, (_, k) => view.getUint16(valOffset + k * 2, littleEndian));
            } else if (type === 4) {
                value = count === 1 ? view.getUint32(valOffset, littleEndian) : Array.from({ length: count }, (_, k) => view.getUint32(valOffset + k * 4, littleEndian));
            } else if (type === 5 || type === 10) {
                const signed = type === 10;
                const readRat = (off) => {
                    const num = signed ? view.getInt32(off, littleEndian) : view.getUint32(off, littleEndian);
                    const den = signed ? view.getInt32(off + 4, littleEndian) : view.getUint32(off + 4, littleEndian);
                    return den ? num / den : 0;
                };
                value = count === 1 ? readRat(valOffset) : Array.from({ length: count }, (_, k) => readRat(valOffset + k * 8));
            }

            if (value !== null && value !== '') {
                out[dict[tag] || `Tag 0x${tag.toString(16).toUpperCase()}`] = value;
                out[`__raw_${tag}`] = value;
            }
        }
        return out;
    }

    function dmsToDecimal(dms, ref) {
        if (!Array.isArray(dms) || dms.length < 3) return null;
        let dec = dms[0] + dms[1] / 60 + dms[2] / 3600;
        if (ref === 'S' || ref === 'W') dec = -dec;
        return Number.isFinite(dec) ? dec : null;
    }

    function parseMetadata(buffer, file) {
        const view = new DataView(buffer);
        const tags = {};
        let gps = null;

        // JPEG: SOI = FF D8
        if (view.byteLength > 4 && view.getUint16(0, false) === 0xFFD8) {
            let offset = 2;
            while (offset + 4 <= view.byteLength) {
                const marker = view.getUint16(offset, false);
                offset += 2;
                if (marker === 0xFFDA || marker === 0xFFD9) break;
                const segLen = view.getUint16(offset, false);
                if (segLen < 2 || offset + segLen > view.byteLength) break;

                if (marker === 0xFFE1) {
                    const header = readAscii(view, offset + 2, 6);
                    if (header === 'Exif') {
                        const tiffStart = offset + 8;
                        const byteOrder = view.getUint16(tiffStart, false);
                        const le = byteOrder === 0x4949;
                        const firstIfd = view.getUint32(tiffStart + 4, le);
                        const ifd0 = readTiffIfd(view, tiffStart, firstIfd, le, IFD0_TAGS);
                        for (const [k, v] of Object.entries(ifd0)) {
                            if (!k.startsWith('__raw_') && !k.endsWith('Pointer')) tags[k] = String(v);
                        }
                        if (ifd0.__raw_0x8769) {
                            const exif = readTiffIfd(view, tiffStart, ifd0.__raw_0x8769, le, EXIF_TAGS);
                            for (const [k, v] of Object.entries(exif)) {
                                if (!k.startsWith('__raw_')) {
                                    tags[k] = typeof v === 'number' && !Number.isInteger(v) ? v.toFixed(4) : String(v);
                                }
                            }
                        }
                        if (ifd0.__raw_0x8825) {
                            const g = readTiffIfd(view, tiffStart, ifd0.__raw_0x8825, le, GPS_TAGS);
                            const lat = dmsToDecimal(g.__raw_0x0002, g.__raw_0x0001);
                            const lon = dmsToDecimal(g.__raw_0x0004, g.__raw_0x0003);
                            if (lat !== null && lon !== null) {
                                gps = { lat, lon, alt: g.__raw_0x0006 ?? null };
                                tags['GPS Latitude'] = lat.toFixed(6);
                                tags['GPS Longitude'] = lon.toFixed(6);
                                if (gps.alt !== null) tags['GPS Altitude'] = `${Number(gps.alt).toFixed(1)} m`;
                            }
                        }
                    } else if (readAscii(view, offset + 2, 29).includes('ns.adobe.com/xap')) {
                        tags['XMP Metadata Packet'] = `Present (${segLen} bytes)`;
                    }
                } else if (marker === 0xFFFE) {
                    tags['JPEG Comment (COM)'] = readAscii(view, offset + 2, segLen - 2) || `${segLen} bytes`;
                }
                offset += segLen;
            }
        }
        // PNG signature: 89 50 4E 47
        else if (view.byteLength > 8 && view.getUint32(0, false) === 0x89504E47) {
            let offset = 8;
            while (offset + 12 <= view.byteLength) {
                const len = view.getUint32(offset, false);
                const type = readAscii(view, offset + 4, 4);
                if (['tEXt', 'iTXt', 'zTXt', 'eXIf'].includes(type)) {
                    const txt = type === 'eXIf' ? `Binary EXIF (${len} bytes)` : readAscii(view, offset + 8, Math.min(len, 120));
                    tags[`PNG ${type} Chunk`] = txt || `${len} bytes`;
                }
                offset += 12 + len;
                if (type === 'IEND') break;
            }
        }

        tags['File Name'] = file.name;
        tags['File Size'] = (file.size / 1024).toFixed(1) + ' KB';
        tags['MIME Type'] = file.type || 'unknown';

        const metaKeysCount = Object.keys(tags).filter(k => !['File Name', 'File Size', 'MIME Type'].includes(k)).length;
        return { tags, gps, hasPrivacyRisk: Boolean(gps) || metaKeysCount > 0 };
    }

    function stripJpegLossless(buffer) {
        const bytes = new Uint8Array(buffer);
        if (bytes[0] !== 0xFF || bytes[1] !== 0xD8) return null;
        const out = [new Uint8Array([0xFF, 0xD8])];
        let pos = 2;
        while (pos + 4 <= bytes.length) {
            if (bytes[pos] !== 0xFF) break;
            const marker = (bytes[pos] << 8) | bytes[pos + 1];
            if (marker === 0xFFDA) {
                // Start of Scan: keep rest of image stream intact
                out.push(bytes.slice(pos));
                break;
            }
            if (marker === 0xFFD9) {
                out.push(bytes.slice(pos, pos + 2));
                break;
            }
            const segLen = (bytes[pos + 2] << 8) | bytes[pos + 3];
            // Strip APP1..APP15 & COM (keep APP0 JFIF & APP2 ICC color profile so colors never shift!)
            const isSensitiveApp = ((marker >= 0xFFE1 && marker <= 0xFFEF && marker !== 0xFFE2) || marker === 0xFFFE);
            if (!isSensitiveApp) {
                out.push(bytes.slice(pos, pos + 2 + segLen));
            }
            pos += 2 + segLen;
        }
        return new Blob(out, { type: 'image/jpeg' });
    }

    function stripPngLossless(buffer) {
        const bytes = new Uint8Array(buffer);
        const view = new DataView(buffer);
        if (view.getUint32(0, false) !== 0x89504E47) return null;
        const out = [bytes.slice(0, 8)];
        let offset = 8;
        while (offset + 12 <= bytes.length) {
            const len = view.getUint32(offset, false);
            const type = String.fromCharCode(bytes[offset + 4], bytes[offset + 5], bytes[offset + 6], bytes[offset + 7]);
            if (!['tEXt', 'iTXt', 'zTXt', 'eXIf', 'tIME'].includes(type)) {
                out.push(bytes.slice(offset, offset + 12 + len));
            }
            offset += 12 + len;
            if (type === 'IEND') break;
        }
        return new Blob(out, { type: 'image/png' });
    }

    async function createCleanBlob(item) {
        const mode = stripModeSelect.value;
        if (mode === 'lossless') {
            if (item.file.type === 'image/jpeg') {
                const b = stripJpegLossless(item.buffer);
                if (b) return b;
            } else if (item.file.type === 'image/png') {
                const b = stripPngLossless(item.buffer);
                if (b) return b;
            }
        }
        // Clean canvas re-encode fallback / explicit mode
        return new Promise((resolve) => {
            const img = new Image();
            img.onload = () => {
                const c = document.createElement('canvas');
                c.width = img.naturalWidth;
                c.height = img.naturalHeight;
                c.getContext('2d').drawImage(img, 0, 0);
                const mime = ['image/png', 'image/webp'].includes(item.file.type) ? item.file.type : 'image/jpeg';
                c.toBlob(resolve, mime, 0.92);
            };
            img.onerror = () => resolve(null);
            img.src = item.url;
        });
    }

    function renderQueue() {
        photoCountLabel.textContent = items.length;
        if (!items.length) {
            exifWorkspace.classList.add('d-none');
            exifDropZone.classList.remove('d-none');
            return;
        }
        exifDropZone.classList.add('d-none');
        exifWorkspace.classList.remove('d-none');

        photoQueueList.innerHTML = items.map((it, idx) => `
            <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center ${idx === selectedIndex ? 'active' : ''}" data-idx="${idx}">
                <span class="text-truncate me-2">${escapeHtml(it.file.name)}</span>
                <span class="badge ${it.gps ? 'bg-danger' : it.hasPrivacyRisk ? 'bg-warning text-dark' : 'bg-success'}">
                    ${it.gps ? 'GPS!' : it.hasPrivacyRisk ? 'EXIF' : 'Clean'}
                </span>
            </button>
        `).join('');

        photoQueueList.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', () => selectPhoto(parseInt(btn.dataset.idx, 10)));
        });
    }

    function selectPhoto(idx) {
        selectedIndex = idx;
        renderQueue();
        const it = items[idx];
        if (!it) return;

        selectedPhotoTitle.textContent = it.file.name;
        selectedPhotoThumb.src = it.url;
        btnDownloadSingleClean.disabled = false;
        btnCopyExifJson.disabled = false;

        if (it.gps) {
            privacyAlertBox.className = 'alert alert-danger small mb-2';
            privacyAlertBox.innerHTML = '<i class="bi bi-exclamation-octagon-fill me-1"></i><strong>High Privacy Risk:</strong> Exact GPS coordinates &amp; device metadata embedded in this file!';
            gpsCoordsBox.classList.remove('d-none');
            const osmUrl = `https://www.openstreetmap.org/?mlat=${it.gps.lat.toFixed(6)}&mlon=${it.gps.lon.toFixed(6)}#map=15/${it.gps.lat.toFixed(6)}/${it.gps.lon.toFixed(6)}`;
            gpsCoordsBox.innerHTML = `<strong>Coordinates:</strong> ${it.gps.lat.toFixed(6)}, ${it.gps.lon.toFixed(6)} &mdash; <a href="${osmUrl}" target="_blank" rel="noopener noreferrer" class="fw-bold">View on OpenStreetMap</a>`;
        } else if (it.hasPrivacyRisk) {
            privacyAlertBox.className = 'alert alert-warning small mb-2';
            privacyAlertBox.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i><strong>Metadata Detected:</strong> Camera/software/timestamp tags present (no GPS found).';
            gpsCoordsBox.classList.add('d-none');
        } else {
            privacyAlertBox.className = 'alert alert-success small mb-2';
            privacyAlertBox.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i><strong>Privacy Clean:</strong> No EXIF/GPS/XMP metadata headers found.';
            gpsCoordsBox.classList.add('d-none');
        }

        exifTagsBody.innerHTML = Object.entries(it.tags).map(([k, v]) => `
            <tr>
                <td class="fw-semibold text-dark">${escapeHtml(k)}</td>
                <td class="font-monospace text-secondary">${escapeHtml(v)}</td>
            </tr>
        `).join('');
    }

    async function handleFiles(fileList) {
        for (const f of Array.from(fileList)) {
            if (!f.type.startsWith('image/')) continue;
            const buffer = await f.arrayBuffer();
            const parsed = parseMetadata(buffer, f);
            items.push({ id: Date.now() + Math.random(), file: f, buffer, url: URL.createObjectURL(f), ...parsed });
        }
        if (items.length && selectedIndex === -1) selectedIndex = 0;
        if (items.length) selectPhoto(selectedIndex);
    }

    exifDropZone.addEventListener('click', () => exifFileInput.click());
    btnAddMorePhotos.addEventListener('click', () => exifFileInput.click());
    exifDropZone.addEventListener('dragover', (e) => { e.preventDefault(); exifDropZone.classList.add('drag-over'); });
    exifDropZone.addEventListener('dragleave', () => exifDropZone.classList.remove('drag-over'));
    exifDropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        exifDropZone.classList.remove('drag-over');
        if (e.dataTransfer.files.length) handleFiles(e.dataTransfer.files);
    });
    exifFileInput.addEventListener('change', (e) => {
        if (e.target.files.length) handleFiles(e.target.files);
        e.target.value = '';
    });

    btnCopyExifJson.addEventListener('click', () => {
        const it = items[selectedIndex];
        if (!it) return;
        copyToClipboard(JSON.stringify({ tags: it.tags, gps: it.gps }, null, 2), btnCopyExifJson, 'Metadata JSON copied!');
    });

    btnDownloadSingleClean.addEventListener('click', async () => {
        const it = items[selectedIndex];
        if (!it) return;
        const cleanBlob = await createCleanBlob(it);
        if (!cleanBlob) {
            showToast('Could not re-encode this image format cleanly in browser.', 'danger');
            return;
        }
        const url = URL.createObjectURL(cleanBlob);
        const a = document.createElement('a');
        a.href = url;
        a.download = it.file.name.replace(/(\.[^.]+)$/, '-clean$1');
        a.click();
        setTimeout(() => URL.revokeObjectURL(url), 4000);
        showToast('Clean image downloaded with all EXIF/GPS stripped!', 'success');
    });

    btnStripAllZip.addEventListener('click', async () => {
        if (!items.length) return;
        if (items.length === 1) { btnDownloadSingleClean.click(); return; }
        const zip = new JSZip();
        let added = 0;
        for (const it of items) {
            const cleanBlob = await createCleanBlob(it);
            if (cleanBlob) {
                zip.file(it.file.name.replace(/(\.[^.]+)$/, '-clean$1'), cleanBlob);
                added++;
            }
        }
        if (!added) return;
        const zipBlob = await zip.generateAsync({ type: 'blob' });
        const url = URL.createObjectURL(zipBlob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'toolzy-clean-photos.zip';
        a.click();
        setTimeout(() => URL.revokeObjectURL(url), 5000);
        showToast(`Stripped EXIF from ${added} photos and packaged ZIP!`, 'success');
    });

    btnClearExifList.addEventListener('click', () => {
        items.forEach(it => URL.revokeObjectURL(it.url));
        items = [];
        selectedIndex = -1;
        renderQueue();
    });
});
</script>
@endpush
