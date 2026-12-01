@extends('layouts.app')

@section('content')
<div class="py-4">
    <!-- Blog Header Banner -->
    <div class="p-5 mb-5 rounded-4 hero-gradient text-center shadow-sm d-flex flex-column align-items-center justify-content-center">
        <h1 class="display-5 fw-bold mb-3">Toolzy Blogs</h1>
        <p class="lead text-muted max-width-720 mx-auto">
            Discover developer guides, productivity hacks, and updates on free web utilities to streamline your digital workflow.
        </p>
    </div>

    <!-- Articles Grid -->
    <div class="row g-4">
        <!-- Delimitation Bill 2026 Lok Sabha Vote (Newest) -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition hover-shadow">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> Dec 01, 2026</small>
                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1 small">Miscellaneous</span>
                    </div>
                    <h2 class="card-title h5 fw-bold mb-3">
                        <a href="{{ url('/blog/delimitation-bill-2026-lok-sabha-vote-explained') }}" class="text-dark text-decoration-none hover-link">
                            Delimitation Bill 2026 Passes Lok Sabha Vote: 316 Yes Out of 465 Votes Explained
                        </a>
                    </h2>
                    <p class="card-text text-secondary mb-4 flex-grow-1 small leading-relaxed">
                        How the Delimitation &amp; Women's Reservation package cleared the 310-vote threshold with 316 Ayes out of 465 votes, what the 850-seat plan means, and what comes next.
                    </p>
                    <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 30px; height: 30px; font-size: 13px;">
                                T
                            </div>
                            <span class="small text-muted font-weight-medium">Toolzy Team</span>
                        </div>
                        <a href="{{ url('/blog/delimitation-bill-2026-lok-sabha-vote-explained') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            Read Article <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- What Is MCP (Model Context Protocol)? -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition hover-shadow">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ date('M d, Y') }}</small>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 small">AI Protocols &amp; Integration</span>
                    </div>
                    <h2 class="card-title h5 fw-bold mb-3">
                        <a href="{{ url('/blog/what-is-mcp-model-context-protocol-explained') }}" class="text-dark text-decoration-none hover-link">
                            What Is MCP (Model Context Protocol)? Build Your First MCP Server
                        </a>
                    </h2>
                    <p class="card-text text-secondary mb-4 flex-grow-1 small leading-relaxed">
                        Learn how MCP connects AI models and coding agents to databases, APIs, and local tools—plus build a working Python MCP server with FastMCP.
                    </p>
                    <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 30px; height: 30px; font-size: 13px;">
                                T
                            </div>
                            <span class="small text-muted font-weight-medium">Toolzy Team</span>
                        </div>
                        <a href="{{ url('/blog/what-is-mcp-model-context-protocol-explained') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            Read Article <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- What Is RAG (Retrieval-Augmented Generation)? -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition hover-shadow">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ date('M d, Y') }}</small>
                        <span class="badge bg-info-subtle text-info rounded-pill px-2.5 py-1 small">AI Architecture &amp; Search</span>
                    </div>
                    <h2 class="card-title h5 fw-bold mb-3">
                        <a href="{{ url('/blog/what-is-rag-retrieval-augmented-generation-explained') }}" class="text-dark text-decoration-none hover-link">
                            What Is RAG? Vector Databases &amp; RAG vs. Fine-Tuning Explained
                        </a>
                    </h2>
                    <p class="card-text text-secondary mb-4 flex-grow-1 small leading-relaxed">
                        Master Retrieval-Augmented Generation architecture, chunking, pgvector vs. Chroma, RAG vs. fine-tuning, and build a 100% local RAG app with Ollama.
                    </p>
                    <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 30px; height: 30px; font-size: 13px;">
                                T
                            </div>
                            <span class="small text-muted font-weight-medium">Toolzy Team</span>
                        </div>
                        <a href="{{ url('/blog/what-is-rag-retrieval-augmented-generation-explained') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            Read Article <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Best Free AI Coding Assistants and Agents in 2026 -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition hover-shadow">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ date('M d, Y') }}</small>
                        <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 small">AI Coding &amp; Productivity</span>
                    </div>
                    <h2 class="card-title h5 fw-bold mb-3">
                        <a href="{{ url('/blog/best-free-ai-coding-assistants-and-agents') }}" class="text-dark text-decoration-none hover-link">
                            Best Free AI Coding Assistants and Agents in 2026 (Complete Comparison)
                        </a>
                    </h2>
                    <p class="card-text text-secondary mb-4 flex-grow-1 small leading-relaxed">
                        Compare GitHub Copilot Free, Cursor, Windsurf, Continue.dev, Cline, Gemini CLI, and Aider—plus set up an unlimited free local coding assistant.
                    </p>
                    <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 30px; height: 30px; font-size: 13px;">
                                T
                            </div>
                            <span class="small text-muted font-weight-medium">Toolzy Team</span>
                        </div>
                        <a href="{{ url('/blog/best-free-ai-coding-assistants-and-agents') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            Read Article <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- AI Agents Explained (Newest) -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition hover-shadow">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ date('M d, Y') }}</small>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 small">AI &amp; Agentic Systems</span>
                    </div>
                    <h2 class="card-title h5 fw-bold mb-3">
                        <a href="{{ url('/blog/ai-agents-explained-how-they-work') }}" class="text-dark text-decoration-none hover-link">
                            AI Agents Explained: How They Work and How to Build Your First AI Agent
                        </a>
                    </h2>
                    <p class="card-text text-secondary mb-4 flex-grow-1 small leading-relaxed">
                        Discover what AI agents are, how the iterative agent loop works, key components, leading frameworks, and build a working Python research assistant with tool calling.
                    </p>
                    <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 30px; height: 30px; font-size: 13px;">
                                T
                            </div>
                            <span class="small text-muted font-weight-medium">Toolzy Team</span>
                        </div>
                        <a href="{{ url('/blog/ai-agents-explained-how-they-work') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            Read Article <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- What Is LLM Quantization? -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition hover-shadow">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ date('M d, Y') }}</small>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 small">AI &amp; Machine Learning</span>
                    </div>
                    <h2 class="card-title h5 fw-bold mb-3">
                        <a href="{{ url('/blog/what-is-llm-quantization') }}" class="text-dark text-decoration-none hover-link">
                            What Is LLM Quantization? Run Powerful AI Models With Less RAM
                        </a>
                    </h2>
                    <p class="card-text text-secondary mb-4 flex-grow-1 small leading-relaxed">
                        Demystify GGUF, Q4_K_M, and 4-bit vs 8-bit precision. Learn how quantization compresses model weights by up to 75% to run local AI on ordinary consumer RAM.
                    </p>
                    <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 30px; height: 30px; font-size: 13px;">
                                T
                            </div>
                            <span class="small text-muted font-weight-medium">Toolzy Team</span>
                        </div>
                        <a href="{{ url('/blog/what-is-llm-quantization') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            Read Article <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- How to Run AI Models Locally on Your PC for Free -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition hover-shadow">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ date('M d, Y') }}</small>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 small">Local AI &amp; Privacy</span>
                    </div>
                    <h2 class="card-title h5 fw-bold mb-3">
                        <a href="{{ url('/blog/how-to-run-ai-models-locally-on-pc-free') }}" class="text-dark text-decoration-none hover-link">
                            How to Run AI Models Locally on Your PC for Free (2026 Guide)
                        </a>
                    </h2>
                    <p class="card-text text-secondary mb-4 flex-grow-1 small leading-relaxed">
                        Discover how to download and run open-weight AI models locally with Ollama and LM Studio. Master hardware specs, GGUF quantization, offline chat, and developer APIs.
                    </p>
                    <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 30px; height: 30px; font-size: 13px;">
                                T
                            </div>
                            <span class="small text-muted font-weight-medium">Toolzy Team</span>
                        </div>
                        <a href="{{ url('/blog/how-to-run-ai-models-locally-on-pc-free') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            Read Article <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- How to Make Money With GTA 5 Clips Using AI -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition hover-shadow">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ date('M d, Y') }}</small>
                        <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 small">AI & Content Creation</span>
                    </div>
                    <h2 class="card-title h5 fw-bold mb-3">
                        <a href="{{ url('/blog/how-to-make-money-with-gta-5-clips-using-ai') }}" class="text-dark text-decoration-none hover-link">
                            How to Make Money With GTA 5 Clips Using AI: A Beginner's Guide
                        </a>
                    </h2>
                    <p class="card-text text-secondary mb-4 flex-grow-1 small leading-relaxed">
                        Learn how to build an automated GTA 5 clipping workflow with Whisper AI, create dynamic word-by-word captions, navigate Rockstar's copyright policy, and monetize gameplay videos.
                    </p>
                    <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 30px; height: 30px; font-size: 13px;">
                                T
                            </div>
                            <span class="small text-muted font-weight-medium">Toolzy Team</span>
                        </div>
                        <a href="{{ url('/blog/how-to-make-money-with-gta-5-clips-using-ai') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            Read Article <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trending AI Blog Topics 2026 -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition hover-shadow">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ date('M d, Y') }}</small>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 small">AI Trends & Strategy</span>
                    </div>
                    <h2 class="card-title h5 fw-bold mb-3">
                        <a href="{{ url('/blog/trending-ai-blog-topics-2026') }}" class="text-dark text-decoration-none hover-link">
                            Trending AI Blog Topics to Write About in 2026: 50 Ideas That Can Drive Traffic
                        </a>
                    </h2>
                    <p class="card-text text-secondary mb-4 flex-grow-1 small leading-relaxed">
                        Discover 50 high-impact AI blog topics to write about in 2026, from agentic systems and AI coding agents to AEO, multimodal models, security, and regulation.
                    </p>
                    <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 30px; height: 30px; font-size: 13px;">
                                T
                            </div>
                            <span class="small text-muted font-weight-medium">Toolzy Team</span>
                        </div>
                        <a href="{{ url('/blog/trending-ai-blog-topics-2026') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            Read Article <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Context Engineering Blog Card -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition hover-shadow">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ date('M d, Y') }}</small>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 small">AI & Architecture</span>
                    </div>
                    <h2 class="card-title h5 fw-bold mb-3">
                        <a href="{{ url('/blog/context-engineering-ai-agents') }}" class="text-dark text-decoration-none hover-link">
                            Context Engineering: How to Give AI Agents the Right Information
                        </a>
                    </h2>
                    <p class="card-text text-secondary mb-4 flex-grow-1 small leading-relaxed">
                        Learn how context engineering helps AI agents access the right information at the right time using compaction, memory, and RAG.
                    </p>
                    <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 30px; height: 30px; font-size: 13px;">
                                T
                            </div>
                            <span class="small text-muted font-weight-medium">Toolzy Team</span>
                        </div>
                        <a href="{{ url('/blog/context-engineering-ai-agents') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            Read Article <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Token Optimization Blog Card -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition hover-shadow">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ date('M d, Y') }}</small>
                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1 small">AI & Developer Tools</span>
                    </div>
                    <h2 class="card-title h5 fw-bold mb-3">
                        <a href="{{ url('/blog/optimize-token-usage-coding-agents') }}" class="text-dark text-decoration-none hover-link">
                            How to Optimize Token Usage in AI Coding Agents: A Practical Guide
                        </a>
                    </h2>
                    <p class="card-text text-secondary mb-4 flex-grow-1 small leading-relaxed">
                        Learn how to reduce token consumption in AI coding agents using context engineering, prompt optimization, and model selection.
                    </p>
                    <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 30px; height: 30px; font-size: 13px;">
                                T
                            </div>
                            <span class="small text-muted font-weight-medium">Toolzy Team</span>
                        </div>
                        <a href="{{ url('/blog/optimize-token-usage-coding-agents') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            Read Article <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
