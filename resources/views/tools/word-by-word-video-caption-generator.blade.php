@extends('layouts.app')

@push('styles')
<style>
.drag-drop-area {
    border: 2px dashed #0d6efd;
    background-color: #f8fafc;
    border-radius: 12px;
    padding: 40px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.25s ease;
}
.drag-drop-area:hover, .drag-drop-area.drag-over {
    background-color: #eff6ff;
    border-color: #0b5ed7;
    transform: translateY(-1px);
}
.stage-item {
    padding: 10px 14px;
    border-radius: 8px;
    background: #f8fafc;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    margin-bottom: 6px;
    border: 1px solid #e2e8f0;
}
.stage-item.active {
    background: #eff6ff;
    border-color: #0d6efd;
    font-weight: 600;
    color: #0d6efd;
}
.stage-item.completed {
    background: #f0fdf4;
    border-color: #86efac;
    color: #166534;
}
.preview-container {
    max-width: 420px;
    margin: 0 auto;
    background: #000;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);
}
.color-picker-input {
    width: 44px;
    height: 38px;
    padding: 2px;
    cursor: pointer;
}
</style>
@endpush

@section('content')
<x-ui-trust-indicator message="Your video is processed entirely inside your browser. No video, audio, or transcript is ever uploaded to our servers or any external API." />

<!-- Privacy, Safety & Sandboxing Reassurance Banner -->
<div class="alert alert-light border border-primary-subtle shadow-sm rounded-3 mb-4 p-3">
    <div class="row g-3 align-items-center">
        <div class="col-md-4 d-flex align-items-center">
            <i class="bi bi-shield-check text-success fs-2 me-3 flex-shrink-0"></i>
            <div>
                <strong class="d-block text-dark small">100% Client-Side Privacy</strong>
                <span class="text-muted small">Your video never uploads to our servers or third-party clouds.</span>
            </div>
        </div>
        <div class="col-md-4 d-flex align-items-center">
            <i class="bi bi-cpu text-primary fs-2 me-3 flex-shrink-0"></i>
            <div>
                <strong class="d-block text-dark small">Safe Web Sandbox</strong>
                <span class="text-muted small">Runs inside browser memory. Zero software or installers downloaded.</span>
            </div>
        </div>
        <div class="col-md-4 d-flex align-items-center">
            <i class="bi bi-arrow-repeat text-danger fs-2 me-3 flex-shrink-0"></i>
            <div>
                <strong class="d-block text-dark small">Complete Cache Control</strong>
                <span class="text-muted small">Toggle auto-purge or clear browser storage with 1 click anytime.</span>
            </div>
        </div>
    </div>
</div>

<!-- Step 1: Upload / Drop Zone -->
<div id="uploadSection" class="mb-4">
    <div id="dragDropArea" class="drag-drop-area position-relative">
        <input type="file" id="videoFileInput" accept="video/mp4,video/quicktime,video/webm" class="d-none" />
        <div class="mb-3">
            <i class="bi bi-file-earmark-play text-primary" style="font-size: 3.5rem;"></i>
        </div>
        <h4 class="fw-bold text-dark mb-1">Select Video or Drag &amp; Drop Here</h4>
        <p class="text-muted mb-2">Supported formats: <strong>MP4, MOV, WebM</strong></p>
        <span class="badge bg-light text-primary border border-primary px-3 py-2 rounded-pill">
            <i class="bi bi-shield-lock-fill me-1"></i> 100% Client-Side In-Browser Processing
        </span>
        <div class="small text-secondary mt-3">Recommended duration: Up to 60 seconds for optimal browser memory.</div>
    </div>
</div>

<!-- Step 2: Video Summary Card (Hidden initially) -->
<div id="videoInfoCard" class="card border border-light-subtle shadow-sm mb-4 d-none">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-3 fs-3">
                    <i class="bi bi-film"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1" id="infoFileName">video.mp4</h5>
                    <div class="text-muted small d-flex flex-wrap gap-3">
                        <span><i class="bi bi-hdd me-1"></i><span id="infoFileSize">0 MB</span></span>
                        <span><i class="bi bi-clock me-1"></i><span id="infoDuration">00:00</span></span>
                        <span><i class="bi bi-aspect-ratio me-1"></i><span id="infoResolution">-</span></span>
                    </div>
                </div>
            </div>
            <div>
                <button type="button" class="btn btn-outline-danger btn-sm" id="removeVideoBtn">
                    <i class="bi bi-trash me-1"></i> Change Video
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Step 3: Options / Settings Drawer -->
<div class="accordion mb-4" id="optionsAccordion">
    <div class="accordion-item border shadow-sm rounded-3 overflow-hidden">
        <h2 class="accordion-header" id="headingOptions">
            <button class="accordion-button collapsed fw-bold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOptions" aria-expanded="false" aria-controls="collapseOptions">
                <i class="bi bi-sliders me-2 text-primary"></i> Caption &amp; AI Styling Options
                <span class="badge bg-primary-subtle text-primary ms-3">Default: Viral Word-by-Word Preset</span>
            </button>
        </h2>
        <div id="collapseOptions" class="accordion-collapse collapse" aria-labelledby="headingOptions" data-bs-parent="#optionsAccordion">
            <div class="accordion-body bg-light bg-opacity-50">
                <div class="row g-3">
                    <!-- Whisper Model Selection -->
                    <div class="col-md-6">
                        <label for="modelSelect" class="form-label fw-semibold">
                            AI Whisper Model <span class="badge bg-secondary-subtle text-secondary small">Downloaded to browser cache</span>
                        </label>
                        <select id="modelSelect" class="form-select">
                            <option value="onnx-community/whisper-small_timestamped" selected>Whisper Small (~240MB, Highest Accuracy - Default)</option>
                            <option value="onnx-community/whisper-base.en_timestamped">Whisper Base (~75MB, Balanced Speed &amp; Accuracy)</option>
                            <option value="onnx-community/whisper-tiny.en_timestamped">Whisper Tiny (~39MB, Fastest / Ultra-light)</option>
                        </select>
                        <div class="form-text">Whisper Small provides the closest match to the original benchmark. Models are cached locally in your browser.</div>
                    </div>

                    <!-- Words Per Chunk -->
                    <div class="col-md-6">
                        <label for="wordsPerChunk" class="form-label fw-semibold">Caption Display Style</label>
                        <select id="wordsPerChunk" class="form-select">
                            <option value="1" selected>One word at a time (Exact Reference Preset)</option>
                            <option value="2">2 words per chunk</option>
                            <option value="3">3 words per chunk</option>
                        </select>
                        <div class="form-text">Display single spoken words or small groups with active word highlighting.</div>
                    </div>

                    <!-- Highlight Color -->
                    <div class="col-md-3">
                        <label for="highlightColor" class="form-label fw-semibold">Highlight Color</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="color" id="highlightColor" class="form-control form-control-color color-picker-input" value="#FFFF00" />
                            <span class="small text-muted font-monospace" id="highlightColorHex">#FFFF00 (Yellow)</span>
                        </div>
                    </div>

                    <!-- Text Color -->
                    <div class="col-md-3">
                        <label for="primaryColor" class="form-label fw-semibold">Primary Text Color</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="color" id="primaryColor" class="form-control form-control-color color-picker-input" value="#FFFFFF" />
                            <span class="small text-muted font-monospace" id="primaryColorHex">#FFFFFF (White)</span>
                        </div>
                    </div>

                    <!-- Font Size -->
                    <div class="col-md-3">
                        <label for="fontSizeInput" class="form-label fw-semibold">Font Size (Base 1080p)</label>
                        <input type="number" id="fontSizeInput" class="form-control" value="140" min="60" max="240" step="5" />
                        <div class="form-text">Default: 140</div>
                    </div>

                    <!-- Bottom Margin -->
                    <div class="col-md-3">
                        <label for="bottomMarginInput" class="form-label fw-semibold">Bottom Margin (px)</label>
                        <input type="number" id="bottomMarginInput" class="form-control" value="400" min="100" max="800" step="10" />
                        <div class="form-text">Default: 400</div>
                    </div>

                    <!-- Font Family -->
                    <div class="col-md-4">
                        <label for="fontSelect" class="form-label fw-semibold">Font Family</label>
                        <select id="fontSelect" class="form-select">
                            <option value="Arial" selected>Arial (Bold)</option>
                            <option value="Sans-Serif">Sans-Serif</option>
                        </select>
                    </div>

                    <!-- Outline Thickness -->
                    <div class="col-md-4">
                        <label for="outlineInput" class="form-label fw-semibold">Outline Border</label>
                        <input type="number" id="outlineInput" class="form-control" value="5" min="1" max="15" />
                        <div class="form-text">Default: 5</div>
                    </div>

                    <!-- Shadow Depth -->
                    <div class="col-md-4">
                        <label for="shadowInput" class="form-label fw-semibold">Shadow Depth</label>
                        <input type="number" id="shadowInput" class="form-control" value="2" min="0" max="10" />
                        <div class="form-text">Default: 2</div>
                    </div>

                    <!-- Storage & Cache Control -->
                    <div class="col-12 mt-3 pt-3 border-top">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" id="keepModelCacheChk" checked>
                                <label class="form-check-label fw-semibold" for="keepModelCacheChk">
                                    Keep AI model in browser cache for fast future use
                                </label>
                                <div class="text-muted small">
                                    If unchecked, downloaded AI model files are automatically wiped from your browser memory as soon as processing completes.
                                </div>
                            </div>
                            <div>
                                <button type="button" class="btn btn-outline-danger btn-sm" id="clearModelCacheBtn">
                                    <i class="bi bi-trash3 me-1"></i> Clear Model Cache Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="resetDefaultsBtn">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset to Python Preset
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Step 4: Action Button -->
<div class="text-center mb-4">
    <button type="button" id="generateCaptionsBtn" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-bold shadow" disabled>
        <i class="bi bi-magic me-2"></i> Generate Captions
    </button>
</div>

<!-- Step 5: Real-Time Processing Status (Hidden initially) -->
<div id="processingCard" class="card border border-primary-subtle shadow-sm mb-4 d-none">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0 text-dark">
                <span class="spinner-border spinner-border-sm text-primary me-2" role="status"></span>
                <span id="currentStageTitle">Preparing video...</span>
            </h5>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small" id="elapsedTimer"><i class="bi bi-clock me-1"></i> 00:00</span>
                <button type="button" class="btn btn-outline-danger btn-sm" id="cancelProcessBtn">Cancel</button>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="progress mb-4" style="height: 12px;">
            <div id="stageProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%;"></div>
        </div>

        <!-- Stages Checklist -->
        <div class="row g-2">
            <div class="col-md-4">
                <div class="stage-item" id="stageAudio">
                    <i class="bi bi-circle me-2"></i> 1. Extract Audio
                </div>
            </div>
            <div class="col-md-4">
                <div class="stage-item" id="stageModel">
                    <i class="bi bi-circle me-2"></i> 2. Load AI Model
                </div>
            </div>
            <div class="col-md-4">
                <div class="stage-item" id="stageTranscribe">
                    <i class="bi bi-circle me-2"></i> 3. Word Timestamps
                </div>
            </div>
            <div class="col-md-4">
                <div class="stage-item" id="stageAss">
                    <i class="bi bi-circle me-2"></i> 4. Compile Captions
                </div>
            </div>
            <div class="col-md-4">
                <div class="stage-item" id="stageRender">
                    <i class="bi bi-circle me-2"></i> 5. Render Video (FFmpeg)
                </div>
            </div>
            <div class="col-md-4">
                <div class="stage-item" id="stageFinalize">
                    <i class="bi bi-circle me-2"></i> 6. Finalize MP4
                </div>
            </div>
        </div>

        <div class="mt-3 text-secondary small" id="liveStatusDetails">
            Initializing browser components...
        </div>
    </div>
</div>

<!-- Step 6: Result & Preview Card (Hidden initially) -->
<div id="resultCard" class="card border-0 shadow mb-4 d-none">
    <div class="card-header bg-success text-white py-3 text-center">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-check-circle-fill me-2"></i> Captions Generated &amp; Embedded Successfully!
        </h5>
    </div>
    <div class="card-body p-4 text-center">
        <p class="text-muted mb-4">Your video has been permanently rendered with synchronized word-by-word captions.</p>

        <!-- Video Player Preview -->
        <div class="preview-container mb-4">
            <video id="previewPlayer" controls class="w-100 d-block" playsinline></video>
        </div>

        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a id="downloadVideoBtn" class="btn btn-success btn-lg px-4 py-3 rounded-pill fw-bold shadow-sm" download="captioned-video.mp4">
                <i class="bi bi-download me-2"></i> Download Captioned MP4
            </a>
            <button type="button" class="btn btn-outline-secondary btn-lg px-4 py-3 rounded-pill fw-semibold" id="processAnotherBtn">
                <i class="bi bi-arrow-repeat me-2"></i> Process Another Video
            </button>
        </div>
        <div class="text-muted small mt-3" id="outputMetaDetails">
            Output Size: 0 MB
        </div>
    </div>
</div>

<hr class="my-5 opacity-25">

<!-- SEO Content / How It Works -->
<div class="row g-4 mt-2">
    <div class="col-lg-12">
        <h3 class="fw-bold mb-4 text-dark text-center">How to Generate Word-by-Word Video Captions Online in 4 Simple Steps</h3>
        <div class="row g-3 justify-content-center">
            <div class="col-md-3">
                <div class="card h-100 border-0 bg-light p-3 text-center">
                    <div class="d-flex justify-content-center mb-3">
                        <span class="badge bg-primary rounded-circle fs-5 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">1</span>
                    </div>
                    <h5 class="fw-semibold text-dark">Upload Video</h5>
                    <p class="text-muted small mb-0">Select or drag &amp; drop an MP4, MOV, or WebM video file directly into the browser upload box.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-0 bg-light p-3 text-center">
                    <div class="d-flex justify-content-center mb-3">
                        <span class="badge bg-primary rounded-circle fs-5 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">2</span>
                    </div>
                    <h5 class="fw-semibold text-dark">Customize Styling</h5>
                    <p class="text-muted small mb-0">Fine-tune the font size, yellow highlight color, bold outline, and bottom positioning margin if desired.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-0 bg-light p-3 text-center">
                    <div class="d-flex justify-content-center mb-3">
                        <span class="badge bg-primary rounded-circle fs-5 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">3</span>
                    </div>
                    <h5 class="fw-semibold text-dark">AI Speech-to-Text</h5>
                    <p class="text-muted small mb-0">OpenAI Whisper runs locally via WebGPU/WASM to compute microsecond-level word timestamps with high accuracy.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-0 bg-light p-3 text-center">
                    <div class="d-flex justify-content-center mb-3">
                        <span class="badge bg-primary rounded-circle fs-5 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">4</span>
                    </div>
                    <h5 class="fw-semibold text-dark">Preview &amp; Download</h5>
                    <p class="text-muted small mb-0">Watch the rendered preview with hardcoded captions and download your ready-to-publish MP4 file instantly.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<hr class="my-5 opacity-25">

<div class="row g-4 mt-2">
    <div class="col-lg-6">
        <h3 class="fw-bold mb-3 text-dark">Why Word-by-Word Captions Boost Viewer Retention</h3>
        <p class="text-muted">
            Animated, word-by-word subtitles have become the gold standard on platforms like <strong>TikTok, Instagram Reels, and YouTube Shorts</strong>. Rather than showing entire sentences at once, displaying each spoken word synchronized with active color highlights grabs attention and keeps viewers hooked from the very first second.
        </p>
        <p class="text-muted">
            Key benefits of using Toolzy's Word-by-Word Caption Generator:
        </p>
        <ul class="text-muted list-unstyled ps-0">
            <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i><strong>Higher Watch Time:</strong> Dynamic text animation drastically decreases swipe-away rates.</li>
            <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i><strong>Muted Auto-Play Support:</strong> Over 70% of social media users browse videos with sound off.</li>
            <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i><strong>Viral Aesthetics:</strong> Bold Arial typography, black shadow borders, and bright yellow highlight.</li>
            <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i><strong>Full Audio Preservation:</strong> Original audio is retained with zero loss in fidelity.</li>
        </ul>
    </div>
    <div class="col-lg-6">
        <h3 class="fw-bold mb-3 text-dark">100% In-Browser Privacy &amp; Zero Cloud Uploads</h3>
        <p class="text-muted">
            Most online video tools require you to upload your personal videos to remote cloud servers or third-party transcription services. This creates serious privacy concerns, introduces upload latency, and often hits you with hidden paywalls.
        </p>
        <p class="text-muted">
            Toolzy executes the entire AI speech recognition and video encoding pipeline <strong>exclusively inside your web browser</strong>:
        </p>
        <ul class="text-muted list-unstyled ps-0">
            <li class="mb-2"><i class="bi bi-shield-check text-success me-2"></i><strong>No Server Uploads:</strong> Your video and extracted audio never leave your device.</li>
            <li class="mb-2"><i class="bi bi-shield-check text-success me-2"></i><strong>No External APIs:</strong> No OpenAI or cloud API keys required.</li>
            <li class="mb-2"><i class="bi bi-shield-check text-success me-2"></i><strong>Browser Caching:</strong> Download the AI model once; subsequent visits run offline/cached.</li>
            <li class="mb-2"><i class="bi bi-shield-check text-success me-2"></i><strong>No Watermarks or Subscriptions:</strong> Free, transparent, and private.</li>
        </ul>
    </div>
</div>

<hr class="my-5 opacity-25">

<!-- Reassurance & In-Browser AI Explanation Section -->
<div class="row g-4 mt-2">
    <div class="col-lg-12">
        <h3 class="fw-bold mb-3 text-dark">Understanding Safe In-Browser AI: Zero Risk &amp; Complete Storage Control</h3>
        <p class="text-muted">
            When you first use this tool, your browser downloads an open-source <strong>Whisper AI speech recognition model</strong>. Because many users are accustomed to cloud tools, seeing "downloading AI model" can sometimes raise questions. Here is exactly what happens behind the scenes:
        </p>
        <div class="row g-3 mt-1">
            <div class="col-md-4">
                <div class="card h-100 border p-3 bg-light bg-opacity-50">
                    <h5 class="fw-semibold text-primary"><i class="bi bi-file-lock2 me-2"></i>No Software Installed</h5>
                    <p class="text-muted small mb-0">
                        Toolzy never installs programs, installers (.exe / .dmg), background services, or extensions on your system. It operates strictly within your browser's sandboxed memory just like any standard web page.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border p-3 bg-light bg-opacity-50">
                    <h5 class="fw-semibold text-primary"><i class="bi bi-hdd-network me-2"></i>Standard Web Caching</h5>
                    <p class="text-muted small mb-0">
                        The AI model files are saved in standard browser storage (Cache Storage and IndexedDB). This is identical to how your browser caches images, fonts, and scripts so pages load instantly on repeat visits.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border p-3 bg-light bg-opacity-50">
                    <h5 class="fw-semibold text-primary"><i class="bi bi-trash3 me-2"></i>1-Click Instant Purge</h5>
                    <p class="text-muted small mb-0">
                        You have total control. If you prefer not to retain the model weights, toggle off "Keep AI model in browser cache" or click the "Clear Model Cache Now" button at any time to instantly wipe every byte.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<hr class="my-5 opacity-25">

<!-- Comparison Table: Toolzy vs Traditional Cloud Tools -->
<div class="row g-4 mt-2 mb-4">
    <div class="col-lg-12">
        <h3 class="fw-bold mb-3 text-dark text-center">Toolzy In-Browser Captions vs Traditional Online Tools</h3>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col" style="width: 30%;">Feature / Capability</th>
                        <th scope="col" class="text-center text-primary" style="width: 35%;">Toolzy AI Caption Generator</th>
                        <th scope="col" class="text-center text-muted" style="width: 35%;">Traditional Cloud Services</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Video Privacy</strong></td>
                        <td class="text-center text-success"><i class="bi bi-check-circle-fill me-1"></i> 100% Client-Side (0 uploads)</td>
                        <td class="text-center text-danger"><i class="bi bi-x-circle me-1"></i> Uploaded to third-party servers</td>
                    </tr>
                    <tr>
                        <td><strong>Word-by-Word Active Highlighting</strong></td>
                        <td class="text-center text-success"><i class="bi bi-check-circle-fill me-1"></i> Included (Custom yellow highlight)</td>
                        <td class="text-center text-secondary">Often paid paywall or plain sentences</td>
                    </tr>
                    <tr>
                        <td><strong>Watermarks</strong></td>
                        <td class="text-center text-success"><i class="bi bi-check-circle-fill me-1"></i> None (100% Clean MP4)</td>
                        <td class="text-center text-danger"><i class="bi bi-x-circle me-1"></i> Watermarked on free tiers</td>
                    </tr>
                    <tr>
                        <td><strong>Account Sign-up / Credit Card</strong></td>
                        <td class="text-center text-success"><i class="bi bi-check-circle-fill me-1"></i> Not Required</td>
                        <td class="text-center text-danger"><i class="bi bi-x-circle me-1"></i> Usually mandatory</td>
                    </tr>
                    <tr>
                        <td><strong>Offline Capability</strong></td>
                        <td class="text-center text-success"><i class="bi bi-check-circle-fill me-1"></i> Yes (once cached in browser)</td>
                        <td class="text-center text-danger"><i class="bi bi-x-circle me-1"></i> Requires continuous internet</td>
                    </tr>
                    <tr>
                        <td><strong>Export Format</strong></td>
                        <td class="text-center text-success"><i class="bi bi-check-circle-fill me-1"></i> High-definition MP4 with hardcoded ASS</td>
                        <td class="text-center text-secondary">MP4, SRT, or restricted resolution</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}" type="module">
import { pipeline, env } from 'https://cdn.jsdelivr.net/npm/@huggingface/transformers@3.3.3';
import { FFmpeg } from '/vendor/ffmpeg/index.js';
import { toBlobURL, fetchFile } from '/vendor/ffmpeg/util.js';

// Configure Transformers.js for browser
env.allowLocalModels = false;

document.addEventListener('DOMContentLoaded', () => {
    // DOM Lookups
    const dragDropArea = document.getElementById('dragDropArea');
    const videoFileInput = document.getElementById('videoFileInput');
    const uploadSection = document.getElementById('uploadSection');
    const videoInfoCard = document.getElementById('videoInfoCard');
    const infoFileName = document.getElementById('infoFileName');
    const infoFileSize = document.getElementById('infoFileSize');
    const infoDuration = document.getElementById('infoDuration');
    const infoResolution = document.getElementById('infoResolution');
    const removeVideoBtn = document.getElementById('removeVideoBtn');

    // Settings
    const modelSelect = document.getElementById('modelSelect');
    const wordsPerChunkSelect = document.getElementById('wordsPerChunk');
    const highlightColorInput = document.getElementById('highlightColor');
    const highlightColorHex = document.getElementById('highlightColorHex');
    const primaryColorInput = document.getElementById('primaryColor');
    const primaryColorHex = document.getElementById('primaryColorHex');
    const fontSizeInput = document.getElementById('fontSizeInput');
    const bottomMarginInput = document.getElementById('bottomMarginInput');
    const fontSelect = document.getElementById('fontSelect');
    const outlineInput = document.getElementById('outlineInput');
    const shadowInput = document.getElementById('shadowInput');
    const keepModelCacheChk = document.getElementById('keepModelCacheChk');
    const clearModelCacheBtn = document.getElementById('clearModelCacheBtn');
    const resetDefaultsBtn = document.getElementById('resetDefaultsBtn');

    // Action & Processing
    const generateCaptionsBtn = document.getElementById('generateCaptionsBtn');
    const processingCard = document.getElementById('processingCard');
    const currentStageTitle = document.getElementById('currentStageTitle');
    const elapsedTimer = document.getElementById('elapsedTimer');
    const cancelProcessBtn = document.getElementById('cancelProcessBtn');
    const stageProgressBar = document.getElementById('stageProgressBar');
    const liveStatusDetails = document.getElementById('liveStatusDetails');

    // Stage checklist items
    const stageAudio = document.getElementById('stageAudio');
    const stageModel = document.getElementById('stageModel');
    const stageTranscribe = document.getElementById('stageTranscribe');
    const stageAss = document.getElementById('stageAss');
    const stageRender = document.getElementById('stageRender');
    const stageFinalize = document.getElementById('stageFinalize');

    // Result & Preview
    const resultCard = document.getElementById('resultCard');
    const previewPlayer = document.getElementById('previewPlayer');
    const downloadVideoBtn = document.getElementById('downloadVideoBtn');
    const processAnotherBtn = document.getElementById('processAnotherBtn');
    const outputMetaDetails = document.getElementById('outputMetaDetails');

    // State Variables
    let selectedFile = null;
    let videoDurationSec = 0;
    let videoWidth = 0;
    let videoHeight = 0;
    let timerInterval = null;
    let startTime = null;
    let isCancelled = false;
    let activeFFmpeg = null;
    let activeOutputUrl = null;

    // Color Hex Labels
    highlightColorInput.addEventListener('input', (e) => {
        highlightColorHex.textContent = e.target.value.toUpperCase();
    });
    primaryColorInput.addEventListener('input', (e) => {
        primaryColorHex.textContent = e.target.value.toUpperCase();
    });

    // Reset Defaults
    resetDefaultsBtn.addEventListener('click', () => {
        modelSelect.value = 'onnx-community/whisper-small_timestamped';
        wordsPerChunkSelect.value = '1';
        highlightColorInput.value = '#FFFF00';
        highlightColorHex.textContent = '#FFFF00 (Yellow)';
        primaryColorInput.value = '#FFFFFF';
        primaryColorHex.textContent = '#FFFFFF (White)';
        fontSizeInput.value = 140;
        bottomMarginInput.value = 400;
        fontSelect.value = 'Arial';
        outlineInput.value = 5;
        shadowInput.value = 2;
        keepModelCacheChk.checked = true;
        if (typeof showToast === 'function') showToast('Settings reset to reference preset.', 'info');
    });

    // Clear browser model cache
    async function clearBrowserModelCache(showFeedback = true) {
        try {
            if ('caches' in window) {
                const keys = await window.caches.keys();
                for (const key of keys) {
                    if (key.includes('transformers') || key.includes('onnx') || key.includes('huggingface')) {
                        await window.caches.delete(key);
                    }
                }
            }
            if (window.indexedDB) {
                try { indexedDB.deleteDatabase('transformers-cache'); } catch(e) {}
                try { indexedDB.deleteDatabase('onnx-cache'); } catch(e) {}
            }
            if (showFeedback && typeof showToast === 'function') {
                showToast('AI model cache cleared from your browser.', 'success');
            }
        } catch(e) {
            console.warn('Could not clear browser cache:', e);
        }
    }

    clearModelCacheBtn.addEventListener('click', () => {
        clearBrowserModelCache(true);
    });

    // File Drag & Drop
    dragDropArea.addEventListener('click', () => videoFileInput.click());
    dragDropArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        dragDropArea.classList.add('drag-over');
    });
    dragDropArea.addEventListener('dragleave', (e) => {
        e.preventDefault();
        dragDropArea.classList.remove('drag-over');
    });
    dragDropArea.addEventListener('drop', (e) => {
        e.preventDefault();
        dragDropArea.classList.remove('drag-over');
        if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
            handleVideoSelection(e.dataTransfer.files[0]);
        }
    });
    videoFileInput.addEventListener('change', () => {
        if (videoFileInput.files && videoFileInput.files.length > 0) {
            handleVideoSelection(videoFileInput.files[0]);
        }
    });

    // Format human filesize
    function formatBytes(bytes) {
        if (!bytes || bytes === 0) return '0 B';
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / 1024 / 1024).toFixed(2) + ' MB';
    }

    // Format seconds into MM:SS
    function formatDuration(sec) {
        const m = Math.floor(sec / 60);
        const s = Math.floor(sec % 60);
        return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
    }

    // Convert Hex to ASS color: &HAABBGGRR
    function hexToAssColor(hex, alpha = '00') {
        const clean = hex.replace('#', '');
        const r = clean.substring(0, 2);
        const g = clean.substring(2, 4);
        const b = clean.substring(4, 6);
        return `&H${alpha}${b}${g}${r}`.toUpperCase();
    }

    // Validate and inspect video file
    function handleVideoSelection(file) {
        const validTypes = ['video/mp4', 'video/quicktime', 'video/webm'];
        const ext = file.name.split('.').pop().toLowerCase();
        const validExts = ['mp4', 'mov', 'webm'];

        if (!validTypes.includes(file.type) && !validExts.includes(ext)) {
            if (typeof showToast === 'function') {
                showToast('Please upload a valid MP4, MOV, or WebM video file.', 'danger');
            } else {
                alert('Please upload a valid MP4, MOV, or WebM video file.');
            }
            return;
        }

        const tempUrl = URL.createObjectURL(file);
        const tempVideo = document.createElement('video');
        tempVideo.preload = 'metadata';
        tempVideo.src = tempUrl;

        tempVideo.onloadedmetadata = () => {
            URL.revokeObjectURL(tempUrl);
            videoDurationSec = tempVideo.duration;
            videoWidth = tempVideo.videoWidth;
            videoHeight = tempVideo.videoHeight;

            if (videoDurationSec > 90) {
                if (typeof showToast === 'function') {
                    showToast(`Video is ${Math.round(videoDurationSec)}s. For client-side processing, videos under 60-90s are recommended.`, 'warning');
                }
            }

            selectedFile = file;
            infoFileName.textContent = file.name;
            infoFileSize.textContent = formatBytes(file.size);
            infoDuration.textContent = formatDuration(videoDurationSec);
            infoResolution.textContent = `${videoWidth}x${videoHeight}`;

            videoInfoCard.classList.remove('d-none');
            generateCaptionsBtn.disabled = false;
            resultCard.classList.add('d-none');
        };

        tempVideo.onerror = () => {
            URL.revokeObjectURL(tempUrl);
            if (typeof showToast === 'function') {
                showToast('Unable to read video metadata. Please check the video format.', 'danger');
            }
        };
    }

    // Remove video
    removeVideoBtn.addEventListener('click', resetSelection);
    processAnotherBtn.addEventListener('click', resetSelection);

    function resetSelection() {
        if (activeOutputUrl) {
            URL.revokeObjectURL(activeOutputUrl);
            activeOutputUrl = null;
        }
        selectedFile = null;
        videoDurationSec = 0;
        videoFileInput.value = '';
        videoInfoCard.classList.add('d-none');
        generateCaptionsBtn.disabled = true;
        processingCard.classList.add('d-none');
        resultCard.classList.add('d-none');
        previewPlayer.pause();
        previewPlayer.src = '';
    }

    // Timer helpers
    function startTimer() {
        startTime = Date.now();
        elapsedTimer.textContent = '00:00';
        timerInterval = setInterval(() => {
            const elapsed = Math.floor((Date.now() - startTime) / 1000);
            elapsedTimer.innerHTML = `<i class="bi bi-clock me-1"></i> ${formatDuration(elapsed)}`;
        }, 1000);
    }

    function stopTimer() {
        if (timerInterval) {
            clearInterval(timerInterval);
            timerInterval = null;
        }
    }

    // Stage updates
    function setStage(stageKey, title, details, progressPct) {
        currentStageTitle.textContent = title;
        liveStatusDetails.textContent = details;
        stageProgressBar.style.width = `${progressPct}%`;

        const stages = [
            { key: 'audio', el: stageAudio },
            { key: 'model', el: stageModel },
            { key: 'transcribe', el: stageTranscribe },
            { key: 'ass', el: stageAss },
            { key: 'render', el: stageRender },
            { key: 'finalize', el: stageFinalize },
        ];

        let found = false;
        stages.forEach((s) => {
            if (s.key === stageKey) {
                found = true;
                s.el.className = 'stage-item active';
                s.el.querySelector('i').className = 'bi bi-arrow-repeat text-primary me-2';
            } else if (!found) {
                s.el.className = 'stage-item completed';
                s.el.querySelector('i').className = 'bi bi-check-circle-fill text-success me-2';
            } else {
                s.el.className = 'stage-item';
                s.el.querySelector('i').className = 'bi bi-circle me-2 text-muted';
            }
        });
    }

    // Cancel Processing
    cancelProcessBtn.addEventListener('click', () => {
        isCancelled = true;
        setStage('', 'Cancelling processing...', 'Cleaning up browser resources...', 0);
        if (activeFFmpeg) {
            try {
                activeFFmpeg.terminate();
            } catch(e) {}
            activeFFmpeg = null;
        }
        stopTimer();
        setTimeout(() => {
            processingCard.classList.add('d-none');
            generateCaptionsBtn.disabled = false;
            if (typeof showToast === 'function') showToast('Processing cancelled.', 'info');
        }, 500);
    });

    // 1. Audio Extraction via Web Audio API into 16kHz mono Float32Array PCM
    async function extractAudioPCM(file) {
        const arrayBuffer = await file.arrayBuffer();
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)({ sampleRate: 16000 });
        const audioBuffer = await audioCtx.decodeAudioData(arrayBuffer);

        let pcm;
        if (audioBuffer.numberOfChannels === 1) {
            pcm = audioBuffer.getChannelData(0);
        } else {
            const ch0 = audioBuffer.getChannelData(0);
            const ch1 = audioBuffer.getChannelData(1);
            pcm = new Float32Array(ch0.length);
            for (let i = 0; i < ch0.length; i++) {
                pcm[i] = (ch0[i] + ch1[i]) / 2;
            }
        }
        await audioCtx.close();
        return pcm;
    }

    // 2. ASS Subtitle Helpers
    function assTime(seconds) {
        const totalCs = Math.max(0, Math.round(seconds * 100));
        const cs = totalCs % 100;
        const totalS = Math.floor(totalCs / 100);
        const s = totalS % 60;
        const totalM = Math.floor(totalS / 60);
        const m = totalM % 60;
        const h = Math.floor(totalM / 60);
        return `${h}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}.${String(cs).padStart(2, '0')}`;
    }

    function escapeAss(text) {
        return text.replace(/\\/g, '').replace(/\{/g, '(').replace(/\}/g, ')');
    }

    function buildAssContent(words, config) {
        const fontName = config.fontName || 'Arial';
        const fontSize = parseInt(config.fontSize) || 140;
        const outline = parseInt(config.outline) || 5;
        const shadow = parseInt(config.shadow) || 2;
        const bottomMargin = parseInt(config.bottomMargin) || 400;
        const wordsPerChunk = parseInt(config.wordsPerChunk) || 1;
        const primaryAss = hexToAssColor(config.primaryColor || '#FFFFFF');
        const highlightAss = hexToAssColor(config.highlightColor || '#FFFF00');
        const black = '&H00000000';

        const header = `[Script Info]
ScriptType: v4.00+
PlayResX: 1080
PlayResY: 1920
ScaledBorderAndShadow: yes
WrapStyle: 2
YCbCr Matrix: None

[V4+ Styles]
Format: Name, Fontname, Fontsize, PrimaryColour, SecondaryColour, OutlineColour, BackColour, Bold, Italic, Underline, StrikeOut, ScaleX, ScaleY, Spacing, Angle, BorderStyle, Outline, Shadow, Alignment, MarginL, MarginR, MarginV, Encoding
Style: Caption,${fontName},${fontSize},${primaryAss},${primaryAss},${black},${black},-1,0,0,0,100,100,0,0,1,${outline},${shadow},2,80,80,${bottomMargin},1

[Events]
Format: Layer, Start, End, Style, Name, MarginL, MarginR, MarginV, Effect, Text
`;

        const events = [];
        for (let chunkStart = 0; chunkStart < words.length; chunkStart += wordsPerChunk) {
            const chunk = words.slice(chunkStart, chunkStart + wordsPerChunk);
            const chunkEndTime = chunk[chunk.length - 1].end;

            for (let i = 0; i < chunk.length; i++) {
                const word = chunk[i];
                const eventStart = word.start;
                let eventEnd = (i + 1 < chunk.length) ? chunk[i + 1].start : chunkEndTime;

                if (eventEnd <= eventStart) {
                    eventEnd = eventStart + 0.05;
                }

                const rendered = [];
                for (let j = 0; j < chunk.length; j++) {
                    if (j > 0) rendered.push(' ');
                    const escaped = escapeAss(chunk[j].text);
                    if (j === i) {
                        rendered.push(`{\\1c${highlightAss}}${escaped}{\\1c${primaryAss}}`);
                    } else {
                        rendered.push(escaped);
                    }
                }

                events.push(`Dialogue: 0,${assTime(eventStart)},${assTime(eventEnd)},Caption,,0,0,0,,${rendered.join('')}`);
            }
        }

        return header + events.join('\n') + '\n';
    }

    // 3. MAIN GENERATE WORKFLOW
    generateCaptionsBtn.addEventListener('click', async () => {
        if (!selectedFile) return;

        isCancelled = false;
        generateCaptionsBtn.disabled = true;
        processingCard.classList.remove('d-none');
        resultCard.classList.add('d-none');
        startTimer();

        try {
            // Stage 1: Extract Audio
            setStage('audio', 'Extracting audio stream...', 'Decoding audio to 16kHz Float32 PCM buffer...', 10);
            const pcm = await extractAudioPCM(selectedFile);
            if (isCancelled) return;

            // Stage 2: Initialize Whisper
            const selectedModel = modelSelect.value;
            const keepInCache = keepModelCacheChk.checked;
            env.useBrowserCache = keepInCache;

            setStage('model', 'Loading AI Speech Recognition Model...', `Loading ${selectedModel}...`, 25);
            
            const transcriber = await pipeline('automatic-speech-recognition', selectedModel, {
                device: 'webgpu' in navigator ? 'webgpu' : 'wasm',
                progress_callback: (p) => {
                    if (p.status === 'progress') {
                        const pct = Math.round(p.progress || 0);
                        setStage('model', 'Downloading AI model weights...', `Downloading ${p.file}: ${pct}%`, 25 + pct * 0.15);
                    }
                }
            });
            if (isCancelled) return;

            // Stage 3: Transcribe Speech & Generate Word Timestamps
            setStage('transcribe', 'Transcribing speech & calculating word timestamps...', 'Running AI inference...', 45);
            const output = await transcriber(pcm, {
                return_timestamps: 'word',
                chunk_length_s: 30
            });
            if (isCancelled) return;

            const words = [];
            if (output.chunks) {
                for (const chunk of output.chunks) {
                    const text = chunk.text.trim();
                    if (!text) continue;
                    const start = chunk.timestamp[0] ?? 0;
                    let end = chunk.timestamp[1] ?? (start + 0.5);
                    if (end <= start) end = start + 0.05;
                    words.push({ text, start, end });
                }
            }

            if (words.length === 0) {
                throw new Error('Whisper could not detect any spoken words in the video.');
            }

            // Stage 4: Compile Subtitle Styles
            setStage('ass', 'Compiling animated subtitle events...', `Generated ${words.length} synchronized words.`, 60);
            const captionConfig = {
                fontName: fontSelect.value,
                fontSize: fontSizeInput.value,
                outline: outlineInput.value,
                shadow: shadowInput.value,
                bottomMargin: bottomMarginInput.value,
                wordsPerChunk: wordsPerChunkSelect.value,
                highlightColor: highlightColorInput.value,
                primaryColor: primaryColorInput.value,
            };
            const assContent = buildAssContent(words, captionConfig);
            if (isCancelled) return;

            // Stage 5: Video Rendering with FFmpeg.wasm
            setStage('render', 'Loading FFmpeg WebAssembly...', 'Initializing video burning engine...', 70);
            const ffmpeg = new FFmpeg();
            activeFFmpeg = ffmpeg;

            const baseURL = window.location.origin + '/vendor/ffmpeg';

            ffmpeg.on('log', ({ message }) => {
                if (message.includes('frame=') || message.includes('time=')) {
                    liveStatusDetails.textContent = message;
                }
            });

            ffmpeg.on('progress', ({ progress }) => {
                const pct = Math.round(progress * 100);
                if (pct >= 0 && pct <= 100) {
                    setStage('render', `Burning captions into video: ${pct}%`, `Encoding frame data... ${pct}%`, 70 + pct * 0.25);
                }
            });

            await ffmpeg.load({
                coreURL: await toBlobURL(`${baseURL}/ffmpeg-core.js`, 'text/javascript'),
                wasmURL: await toBlobURL(`${baseURL}/ffmpeg-core.wasm`, 'application/wasm'),
            });
            if (isCancelled) return;

            setStage('render', 'Writing video & subtitle assets to memory...', 'Mounting fonts and subtitle layer...', 75);
            try {
                await ffmpeg.createDir('/fonts');
            } catch(e) {}

            // Load Arial font
            const fontResp = await fetch('/fonts/arial.ttf');
            const fontBuffer = await fontResp.arrayBuffer();
            await ffmpeg.writeFile('/fonts/arial.ttf', new Uint8Array(fontBuffer));

            await ffmpeg.writeFile('input.mp4', await fetchFile(selectedFile));
            await ffmpeg.writeFile('captions.ass', new TextEncoder().encode(assContent));
            if (isCancelled) return;

            setStage('render', 'Encoding captioned MP4 with libass...', 'Rendering animated word-by-word subtitles...', 80);
            
            await ffmpeg.exec([
                '-i', 'input.mp4',
                '-vf', 'subtitles=captions.ass:fontsdir=/fonts',
                '-c:v', 'libx264',
                '-preset', 'ultrafast',
                '-crf', '22',
                '-c:a', 'copy',
                '-movflags', '+faststart',
                'output.mp4'
            ]);
            if (isCancelled) return;

            // Stage 6: Finalize Output
            setStage('finalize', 'Finalizing captioned video...', 'Preparing preview and download stream...', 96);
            const outputData = await ffmpeg.readFile('output.mp4');
            const outputBlob = new Blob([outputData.buffer], { type: 'video/mp4' });
            
            if (activeOutputUrl) URL.revokeObjectURL(activeOutputUrl);
            activeOutputUrl = URL.createObjectURL(outputBlob);

            previewPlayer.src = activeOutputUrl;
            downloadVideoBtn.href = activeOutputUrl;
            const originalBase = selectedFile.name.replace(/\.[^/.]+$/, "");
            downloadVideoBtn.download = `${originalBase}-captioned.mp4`;
            outputMetaDetails.textContent = `Output: ${originalBase}-captioned.mp4 (${formatBytes(outputBlob.size)})`;

            // Clean up FFmpeg virtual memory
            try {
                await ffmpeg.deleteFile('input.mp4');
                await ffmpeg.deleteFile('captions.ass');
                await ffmpeg.deleteFile('output.mp4');
                await ffmpeg.deleteFile('/fonts/arial.ttf');
            } catch(e) {}

            // If user chose not to keep the model in cache, purge it immediately
            if (!keepInCache) {
                await clearBrowserModelCache(false);
            }

            stopTimer();
            processingCard.classList.add('d-none');
            resultCard.classList.remove('d-none');
            resultCard.scrollIntoView({ behavior: 'smooth', block: 'start' });

            if (typeof showToast === 'function') {
                showToast('Video captioned successfully!', 'success');
            }

        } catch (err) {
            console.error(err);
            stopTimer();
            processingCard.classList.add('d-none');
            generateCaptionsBtn.disabled = false;
            if (typeof showToast === 'function') {
                showToast(`Error: ${err.message}`, 'danger');
            } else {
                alert(`Error: ${err.message}`);
            }
        } finally {
            activeFFmpeg = null;
        }
    });
});
</script>
@endpush
