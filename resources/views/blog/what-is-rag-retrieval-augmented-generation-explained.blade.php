@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <!-- Article Header -->
            <header class="mb-5 text-center">
                <div class="mb-3">
                    <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2 rounded-pill">AI Architecture &amp; Search</span>
                    <span class="badge bg-info-subtle text-info fw-semibold px-3 py-2 rounded-pill ms-2">Local RAG &amp; pgvector Guide</span>
                </div>
                <h1 class="display-5 fw-bold mb-4 text-dark lh-sm">What Is RAG (Retrieval-Augmented Generation)? Architecture, Vector Databases, and RAG vs. Fine-Tuning</h1>
                <p class="lead text-secondary max-width-720 mx-auto mb-4">
                    Learn how Retrieval-Augmented Generation grounds LLMs in private, real-time documents to slash hallucinations—master chunking, pgvector vs. Chroma, RAG vs. fine-tuning, hybrid search, and build a 100% local Python RAG pipeline with Ollama.
                </p>
                <div class="d-flex align-items-center justify-content-center text-muted gap-3 small flex-wrap">
                    <span class="d-flex align-items-center"><i class="bi bi-person-circle me-1 text-primary"></i> Toolzy Team</span>
                    <span>•</span>
                    <span class="d-flex align-items-center"><i class="bi bi-calendar3 me-1 text-primary"></i> {{ date('F d, Y') }}</span>
                    <span>•</span>
                    <span class="d-flex align-items-center"><i class="bi bi-clock me-1 text-primary"></i> 18 min read</span>
                </div>
            </header>

            <hr class="my-4 opacity-10">

            <!-- Featured Overview Box -->
            <div class="p-4 mb-5 rounded-4 bg-light border border-primary-subtle shadow-sm">
                <div class="d-flex align-items-start gap-3">
                    <div class="bg-primary text-white rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; flex-shrink: 0;">
                        <i class="bi bi-database-fill-check fs-4"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2 text-dark">Executive Summary &amp; Key Takeaways</h5>
                        <ul class="mb-0 text-secondary ps-3 small leading-relaxed">
                            <li><strong>Facts via Retrieval, Fluency via LLM:</strong> RAG separates an AI model's reasoning engine from its knowledge store—fetching relevant passages at query time instead of relying on frozen pre-training weights.</li>
                            <li><strong>Two Distinct Pipelines:</strong> An offline <em>Indexing Pipeline</em> (parse &rarr; chunk &rarr; embed &rarr; store) and a live <em>Query Pipeline</em> (embed query &rarr; filter &rarr; retrieve &rarr; rerank &rarr; generate with citations).</li>
                            <li><strong>RAG vs. Fine-Tuning:</strong> Use <strong>RAG</strong> for dynamic facts, private documents, permissions, and citations; use <strong>Fine-Tuning</strong> to teach a specialized tone, format, or domain style.</li>
                            <li><strong>Hybrid Search + Reranking Wins:</strong> Combining dense vector search with keyword search (BM25) via Reciprocal Rank Fusion and cross-encoder reranking consistently outperforms naive vector-only RAG.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Table of Contents Quick Links -->
            <div class="p-4 mb-5 rounded-4 bg-body-tertiary border">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-list-nested me-2 text-primary"></i> Table of Contents</h6>
                <div class="row g-2 small">
                    <div class="col-md-6">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><a href="#introduction" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> Introduction: Why Pre-Trained LLMs Fall Short</a></li>
                            <li class="mb-2"><a href="#what-is-rag" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 1. What Is Retrieval-Augmented Generation (RAG)?</a></li>
                            <li class="mb-2"><a href="#how-rag-works" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 2. How RAG Works: The 2-Stage Architecture</a></li>
                            <li class="mb-2"><a href="#chunking-and-embeddings" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 3. Chunking Strategies, Embeddings &amp; Context Headers</a></li>
                            <li class="mb-2"><a href="#vector-databases" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 4. Vector Databases Compared (with pgvector SQL)</a></li>
                            <li class="mb-2"><a href="#rag-vs-finetuning" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 5. RAG vs. Fine-Tuning vs. Long Context</a></li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><a href="#local-rag-tutorial" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 6. Build a 100% Local Python RAG Pipeline (Ollama + Chroma)</a></li>
                            <li class="mb-2"><a href="#hybrid-and-reranking" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 7. Production RAG: Hybrid Search, Reranking &amp; Agentic RAG</a></li>
                            <li class="mb-2"><a href="#evaluating-rag" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 8. How to Evaluate RAG Quality (The RAG Triad)</a></li>
                            <li class="mb-2"><a href="#rag-security-pitfalls" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 9. RAG Security &amp; Common Mistakes to Avoid</a></li>
                            <li class="mb-2"><a href="#faqs" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 10. Frequently Asked Questions (FAQ)</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Article Body -->
            <article class="blog-content fs-5 leading-relaxed text-dark">

                <!-- Introduction -->
                <section id="introduction" class="mb-5">
                    <p class="lead">
                        Out of the box, Large Language Models have two fundamental blind spots: their training data freezes at a past cutoff date, and they have zero visibility into your private files, product documentation, or company databases.
                    </p>
                    <p>
                        When you ask a standalone LLM about a pricing policy updated yesterday or an internal API endpoint, it either refuses to answer or—worse—confidently invents a plausible-sounding falsehood (a <strong>hallucination</strong>).
                    </p>
                    <div class="p-4 my-4 rounded-4 bg-primary-subtle border-start border-primary border-4">
                        <p class="fs-5 fw-bold text-primary mb-0">
                            Retrieval-Augmented Generation (RAG) solves both problems by giving the model an open-book exam: look up the exact relevant passages first, then synthesize an answer grounded strictly in those sources.
                        </p>
                    </div>
                    <p>
                        RAG is the backbone of AI customer support bots, internal knowledge assistants, documentation copilots, and many <a href="{{ url('/blog/context-engineering-ai-agents') }}" class="text-primary text-decoration-none fw-semibold">context-engineered AI agents</a>. Let's break down how every piece fits together and build a working local RAG pipeline from scratch.
                    </p>
                </section>

                <!-- Section 1 -->
                <section id="what-is-rag" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">1. What Is Retrieval-Augmented Generation (RAG)?</h2>
                    <p>
                        <strong>Retrieval-Augmented Generation (RAG)</strong> is an AI architectural pattern that combines an information retrieval engine (semantic vector search, keyword search, or a hybrid of both) with a generative Large Language Model.
                    </p>
                    <p>
                        Instead of stuffing a 10,000-page knowledge base into every prompt—or retraining model weights whenever a PDF changes—RAG retrieves only the top few relevant paragraphs for the user's query and supplies them inside the prompt as verified reference context.
                    </p>
                    <ul class="lh-lg">
                        <li><strong>Always Fresh:</strong> Update, add, or delete a document in your index and the AI reflects the change within seconds.</li>
                        <li><strong>Verifiable Citations:</strong> Because the system tracks exactly which chunks were retrieved, the UI can render clickable source links for every claim.</li>
                        <li><strong>Permission-Aware:</strong> Retrieval filters enforce user roles and tenant IDs before the LLM ever sees a single token of restricted text.</li>
                    </ul>
                </section>

                <!-- Section 2 -->
                <section id="how-rag-works" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">2. How RAG Works: The 2-Stage Architecture</h2>
                    <p>
                        Every RAG application runs two distinct workflows: an <strong>offline Indexing Pipeline</strong> that prepares your documents, and an <strong>online Query Pipeline</strong> that answers user questions in real time.
                    </p>

                    <div class="row g-3 my-4">
                        <div class="col-md-6">
                            <div class="p-4 rounded-4 border bg-light h-100">
                                <h5 class="fw-bold text-primary mb-2"><i class="bi bi-box-arrow-in-down me-2"></i>Stage A: Indexing Pipeline (Offline)</h5>
                                <ol class="small text-secondary mb-0 ps-3 lh-lg">
                                    <li><strong>Ingest &amp; Clean:</strong> Parse PDFs, Markdown, HTML, Notion, or DB records into clean structured text.</li>
                                    <li><strong>Chunking:</strong> Split long documents into focused, overlapping chunks (typically 300–600 tokens).</li>
                                    <li><strong>Embedding:</strong> Pass each chunk through an embedding model to convert semantic meaning into a numeric vector.</li>
                                    <li><strong>Index &amp; Tag:</strong> Save vectors, raw text, and metadata (<code>source</code>, <code>tenant_id</code>, <code>updated_at</code>) in your database.</li>
                                </ol>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-4 rounded-4 border bg-light h-100">
                                <h5 class="fw-bold text-success mb-2"><i class="bi bi-search me-2"></i>Stage B: Query Pipeline (Online)</h5>
                                <ol class="small text-secondary mb-0 ps-3 lh-lg">
                                    <li><strong>Embed Query:</strong> Convert the user's question into a vector using the exact same embedding model.</li>
                                    <li><strong>Filter &amp; Retrieve:</strong> Apply metadata/ACL filters, then fetch top-K vector + keyword matches.</li>
                                    <li><strong>Rerank (Recommended):</strong> Score the top ~20 candidates down to the best 4–5 using a cross-encoder reranker.</li>
                                    <li><strong>Augment &amp; Generate:</strong> Inject retrieved passages into the LLM prompt with strict citation &amp; refusal instructions.</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <!-- Visual 5-Step Query Flow Card -->
                    <div class="p-4 rounded-4 bg-light border my-4">
                        <h5 class="fw-bold text-dark mb-3 text-center"><i class="bi bi-diagram-2 text-primary me-2"></i> Live Query Execution Flow</h5>
                        <div class="row text-center g-2 small">
                            <div class="col-md-2 col-6">
                                <div class="p-3 bg-white rounded-3 border shadow-sm h-100">
                                    <span class="badge bg-primary mb-2">Step 1</span>
                                    <strong class="d-block mb-1 text-dark">User Query</strong>
                                    Optional rewrite for clarity
                                </div>
                            </div>
                            <div class="col-md-2 col-6">
                                <div class="p-3 bg-white rounded-3 border shadow-sm h-100">
                                    <span class="badge bg-primary mb-2">Step 2</span>
                                    <strong class="d-block mb-1 text-dark">Embed</strong>
                                    Convert question to vector
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-3 bg-white rounded-3 border shadow-sm h-100">
                                    <span class="badge bg-primary mb-2">Step 3</span>
                                    <strong class="d-block mb-1 text-dark">Hybrid Retrieve</strong>
                                    ACL filter + Vector &amp; BM25
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-3 bg-white rounded-3 border shadow-sm h-100">
                                    <span class="badge bg-primary mb-2">Step 4</span>
                                    <strong class="d-block mb-1 text-dark">Rerank &amp; Ground</strong>
                                    Keep top 4–5 relevant chunks
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="p-3 bg-white rounded-3 border shadow-sm h-100">
                                    <span class="badge bg-success mb-2">Step 5</span>
                                    <strong class="d-block mb-1 text-dark">Cited Answer</strong>
                                    Generate with sources
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 3 -->
                <section id="chunking-and-embeddings" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">3. Chunking Strategies, Embeddings &amp; Context Headers</h2>
                    <p>
                        Poor chunking is the #1 reason RAG pipelines return incomplete or off-target answers. If a chunk cuts right through the middle of a table or forgets which document it came from, even a frontier LLM cannot fix it downstream.
                    </p>

                    <h4 class="fw-bold text-dark mt-4 mb-2">How Embeddings &amp; Similarity Metrics Work</h4>
                    <p>
                        An <strong>embedding model</strong> (such as <code>nomic-embed-text</code>, <code>bge-m3</code>, or OpenAI's <code>text-embedding-3-small</code>) maps text into a dense numeric vector (e.g., 768 or 1,536 dimensions). Phrases with similar meaning land close together in vector space, allowing similarity search (typically <strong>cosine similarity</strong> or inner product) to match <em>"cancel subscription"</em> with <em>"how to terminate your recurring billing plan"</em> even when zero exact words overlap.
                    </p>

                    <h4 class="fw-bold text-dark mt-4 mb-2">Comparing Chunking Strategies</h4>
                    <div class="table-responsive my-3">
                        <table class="table table-bordered table-hover align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 24%;">Strategy</th>
                                    <th style="width: 44%;">How It Splits Text</th>
                                    <th style="width: 32%;">Best Use Case</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-semibold">Fixed-Size + Overlap</td>
                                    <td>Slices every N tokens (e.g., 500) with 10–15% overlap between adjacent chunks.</td>
                                    <td>Quick baseline for plain unstructured prose.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Structure-Aware / Recursive</td>
                                    <td>Splits along Markdown headings (<code>##</code>), paragraphs, then sentences before falling back to character limits.</td>
                                    <td>Technical docs, blogs, and knowledge bases (best default).</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Parent-Child (Small-to-Big)</td>
                                    <td>Embeds small 200-token child chunks for sharp retrieval, but hands the full 1,000-token parent section to the LLM.</td>
                                    <td>Complex manuals, API references, and contracts.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-info border-info-subtle shadow-sm rounded-4 p-4 my-4">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-lightbulb-fill fs-2 text-info"></i>
                            <div>
                                <strong class="d-block mb-1">Pro Tip: Prepend Contextual Headers Before Embedding</strong>
                                <span class="small text-secondary">
                                    A chunk reading <em>"Pro tier allows 600 requests per minute"</em> loses meaning if it doesn't mention which product or file it belongs to. Prepend a short header like <code>[Doc: api-docs.md | Section: Rate Limits]</code> to every chunk before generating its embedding—this single trick dramatically boosts retrieval recall.
                                </span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 4 -->
                <section id="vector-databases" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">4. Vector Databases Compared (with <code>pgvector</code> SQL Example)</h2>
                    <p>
                        You do not always need a brand-new database cluster just to store embeddings. Pick the simplest option that fits your scale and existing stack:
                    </p>
                    <div class="table-responsive my-4">
                        <table class="table table-bordered table-hover align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 21%;">Database</th>
                                    <th style="width: 23%;">Deployment</th>
                                    <th style="width: 56%;">When to Choose It</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold">pgvector (PostgreSQL)</td>
                                    <td>Postgres Extension</td>
                                    <td>Best default if you already run PostgreSQL—keeps relational ACL permissions, full-text search (<code>tsvector</code>), and HNSW vectors in one ACID database.</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Chroma / LanceDB</td>
                                    <td>Embedded / Local</td>
                                    <td>Zero-ops local prototyping, desktop AI apps, and small-to-medium private knowledge bases.</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Qdrant / Milvus</td>
                                    <td>Dedicated Vector Engine</td>
                                    <td>High-throughput payload filtering, native sparse+dense hybrid search, and tens of millions+ of vectors.</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Pinecone</td>
                                    <td>Managed Serverless</td>
                                    <td>Fully managed cloud scaling when your team wants zero vector index maintenance.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h4 class="fw-bold text-dark mt-4 mb-2">Production Example: Vector + Tenant Filtering in PostgreSQL (<code>pgvector</code>)</h4>
                    <p class="small text-secondary">
                        If your app already uses Postgres, enabling <code>pgvector</code> takes one SQL extension and an <code>HNSW</code> index for fast approximate nearest-neighbor search:
                    </p>
                    <div class="bg-dark text-light p-3 rounded-3 font-monospace small mb-3">
<pre class="mb-0 text-light"><code>CREATE EXTENSION IF NOT EXISTS vector;

CREATE TABLE document_chunks (
    id BIGSERIAL PRIMARY KEY,
    tenant_id BIGINT NOT NULL,
    source TEXT NOT NULL,
    content TEXT NOT NULL,
    embedding VECTOR(768) NOT NULL
);

CREATE INDEX ON document_chunks USING hnsw (embedding vector_cosine_ops);

-- Retrieve top 5 closest chunks strictly within the user's tenant
SELECT id, source, content, 1 - (embedding &lt;=&gt; $1) AS similarity
FROM document_chunks
WHERE tenant_id = $2
ORDER BY embedding &lt;=&gt; $1
LIMIT 5;</code></pre>
                    </div>
                </section>

                <!-- Section 5: RAG vs Fine-Tuning vs Long Context -->
                <section id="rag-vs-finetuning" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">5. RAG vs. Fine-Tuning vs. Long Context Windows</h2>
                    <p>
                        One of the most frequent architecture debates is whether to build RAG, fine-tune an open-weight model, or simply stuff all documents into a 1M-token context window. Each excels at a different job:
                    </p>

                    <div class="table-responsive my-4">
                        <table class="table table-bordered table-hover align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 22%;">Criterion</th>
                                    <th style="width: 26%;">RAG</th>
                                    <th style="width: 26%;">Fine-Tuning (LoRA / SFT)</th>
                                    <th style="width: 26%;">Long Context Prompting</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-semibold">Primary Strength</td>
                                    <td>Dynamic facts, private docs, citations</td>
                                    <td>Output style, formatting, specialized domain jargon</td>
                                    <td>Deep analysis of 1–20 files in a single session</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Data Freshness</td>
                                    <td>Real-time (seconds after indexing)</td>
                                    <td>Frozen until the next training run</td>
                                    <td>Real-time (whatever is attached in prompt)</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Hallucination Control</td>
                                    <td>High (grounded + verifiable sources)</td>
                                    <td>Moderate (models still invent facts)</td>
                                    <td>Moderate-High (degrades with noisy filler)</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Cost &amp; Latency</td>
                                    <td>Low per query (small focused prompts)</td>
                                    <td>Upfront GPU cost, short prompt per query</td>
                                    <td>Expensive &amp; slower TTFT on every turn</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="p-4 rounded-4 bg-body-tertiary border">
                        <h6 class="fw-bold text-dark mb-1">Decision Rule of Thumb</h6>
                        <p class="small text-secondary mb-0">
                            <strong>Fine-tuning teaches a model how to behave; RAG gives it what to know.</strong> When building private or offline apps, teams often pair a quantized <a href="{{ url('/blog/what-is-llm-quantization') }}" class="text-primary text-decoration-none fw-semibold">GGUF model</a> with RAG so they get low memory usage plus live document accuracy.
                        </p>
                    </div>
                </section>

                <!-- Section 6: Local RAG Tutorial -->
                <section id="local-rag-tutorial" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">6. Build a 100% Local Python RAG Pipeline (Ollama + Chroma)</h2>
                    <p>
                        You don't need cloud API keys or paid vector databases to run a production-style RAG prototype. Using <a href="{{ url('/blog/how-to-run-ai-models-locally-on-pc-free') }}" class="text-primary text-decoration-none fw-semibold">Ollama locally</a>, both embeddings and generation stay completely offline on your machine.
                    </p>

                    <h4 class="fw-bold text-dark mt-4 mb-2">Step 1: Pull Local Embedding &amp; Chat Models</h4>
                    <div class="bg-dark text-light p-3 rounded-3 font-monospace small mb-3">
<pre class="mb-0 text-light"><code># Pull a fast local embedding model and a local chat model
ollama pull nomic-embed-text
ollama pull llama3.2

# Install Python dependencies
pip install chromadb ollama</code></pre>
                    </div>

                    <h4 class="fw-bold text-dark mt-4 mb-2">Step 2: Chunk, Embed, Filter &amp; Ground Locally (<code>local_rag.py</code>)</h4>
                    <p class="small text-secondary">
                        Notice three production habits included in this script: (1) overlapping text chunking with contextual source headers, (2) cosine distance filtering so irrelevant chunks don't mislead the LLM, and (3) returning both the grounded answer and explicit cited sources:
                    </p>
                    <div class="bg-dark text-light p-3 rounded-3 font-monospace small mb-3" style="max-height: 640px; overflow-y: auto;">
<pre class="mb-0 text-light"><code>import chromadb
import ollama


def chunk_text(text: str, source: str, chunk_size: int = 350, overlap: int = 60) -> list[dict]:
    """Split text into overlapping word chunks with contextual source headers."""
    words = text.split()
    chunks = []
    step = max(1, chunk_size - overlap)
    for idx, start in enumerate(range(0, len(words), step)):
        segment = " ".join(words[start : start + chunk_size])
        contextualized = f"[Source: {source} | Chunk {idx}]\n{segment}"
        chunks.append({"id": f"{source}::{idx}", "source": source, "text": contextualized})
    return chunks


# 1. Sample docs (swap with your own Markdown / PDF reader)
raw_docs = [
    (
        "billing-policy.md",
        "billing",
        "Annual subscriptions include a full 14-day refund window from the initial purchase date. "
        "Monthly plans are non-refundable after renewal. Enterprise invoices support NET-30 terms.",
    ),
    (
        "api-docs.md",
        "engineering",
        "Free tier API keys allow 60 requests per minute. Pro tier increases the burst limit to "
        "600 requests per minute with automatic webhook retries and exponential backoff.",
    ),
    (
        "ops-runbook.md",
        "engineering",
        "Production Laravel queue workers run under systemd as toolzy-worker.service and require "
        "php artisan queue:restart after every deployment so workers load new code.",
    ),
]

# 2. Persistent Chroma collection configured for cosine distance
chroma = chromadb.PersistentClient(path="./rag_db")
collection = chroma.get_or_create_collection(
    name="company_docs",
    metadata={"hnsw:space": "cosine"},
)

# 3. Chunk & embed each document using local Ollama
for source, category, body in raw_docs:
    for chunk in chunk_text(body, source):
        emb = ollama.embed(model="nomic-embed-text", input=chunk["text"])["embeddings"][0]
        collection.upsert(
            ids=[chunk["id"]],
            embeddings=[emb],
            documents=[chunk["text"]],
            metadatas=[{"source": chunk["source"], "category": category}],
        )


def ask_rag(question: str, category: str | None = None, top_k: int = 3, max_distance: float = 0.55) -> dict:
    query_emb = ollama.embed(model="nomic-embed-text", input=question)["embeddings"][0]

    query_kwargs = {
        "query_embeddings": [query_emb],
        "n_results": top_k,
        "include": ["documents", "metadatas", "distances"],
    }
    if category:
        query_kwargs["where"] = {"category": category}

    results = collection.query(**query_kwargs)

    # Filter out weak/unrelated matches above cosine distance threshold
    kept_docs = []
    cited_sources = []
    for doc, meta, dist in zip(results["documents"][0], results["metadatas"][0], results["distances"][0]):
        if dist <= max_distance:
            kept_docs.append(doc)
            if meta["source"] not in cited_sources:
                cited_sources.append(meta["source"])

    if not kept_docs:
        return {
            "answer": "I could not find relevant information in the indexed documents.",
            "sources": [],
        }

    context = "\n\n---\n\n".join(kept_docs)
    prompt = (
        "Answer the question using ONLY the provided context. "
        "Cite the source filename in brackets. If the context does not contain the answer, say so.\n\n"
        f"Context:\n{context}\n\n"
        f"Question: {question}"
    )

    response = ollama.chat(
        model="llama3.2",
        messages=[{"role": "user", "content": prompt}],
    )
    return {"answer": response["message"]["content"], "sources": cited_sources}


if __name__ == "__main__":
    result = ask_rag("How many requests per minute do Pro API keys get?", category="engineering")
    print("Answer:", result["answer"])
    print("Sources:", result["sources"])</code></pre>
                    </div>
                </section>

                <!-- Section 7 -->
                <section id="hybrid-and-reranking" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">7. Production RAG: Hybrid Search, Reranking &amp; Agentic RAG</h2>
                    <p>
                        Pure vector search works well for conceptual phrasing, but often struggles on exact product SKUs, error codes (like <code>SQLSTATE[HY000]</code>), acronyms, or multi-part questions. Production systems upgrade naive RAG with three patterns:
                    </p>
                    <ul class="lh-lg">
                        <li><strong>Hybrid Search (Dense Vectors + BM25):</strong> Runs semantic vector search and lexical keyword search in parallel, then merges both ranked lists using <em>Reciprocal Rank Fusion (RRF)</em>: <code>score = 1 / (k + rank_vector) + 1 / (k + rank_bm25)</code>.</li>
                        <li><strong>Cross-Encoder Reranking:</strong> Fast bi-encoders retrieve the top 20–30 candidate chunks, and a cross-encoder reranker (such as Cohere Rerank or local <code>bge-reranker-v2-m3</code>) jointly reads each query + chunk pair to pick the top 4–5 with dramatically higher precision.</li>
                        <li><strong>Agentic RAG:</strong> Instead of a rigid single-shot lookup, an agent decides whether to rewrite ambiguous queries, search multiple collections, or invoke structured database tools via <a href="{{ url('/blog/what-is-mcp-model-context-protocol-explained') }}" class="text-primary text-decoration-none fw-semibold">MCP</a> before answering.</li>
                    </ul>
                </section>

                <!-- Section 8 -->
                <section id="evaluating-rag" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">8. How to Evaluate RAG Quality (The RAG Triad)</h2>
                    <p>
                        When a RAG answer goes wrong, you need to know whether the <em>retriever</em> failed to find the right paragraph or the <em>LLM</em> ignored it. Measure both stages using the RAG Triad:
                    </p>
                    <div class="row g-3 my-3">
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <h6 class="fw-bold text-primary mb-1">Context Recall &amp; Precision</h6>
                                <p class="small text-secondary mb-0">Did retrieval surface all necessary evidence in the top-K chunks without flooding the prompt with noise?</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <h6 class="fw-bold text-success mb-1">Faithfulness (Groundedness)</h6>
                                <p class="small text-secondary mb-0">Can every claim in the final answer be verified directly from the retrieved context with zero invented facts?</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <h6 class="fw-bold text-info mb-1">Answer Relevance</h6>
                                <p class="small text-secondary mb-0">Did the response directly and concisely answer what the user asked?</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 9: Security & Pitfalls -->
                <section id="rag-security-pitfalls" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">9. RAG Security &amp; Common Mistakes to Avoid</h2>
                    <div class="row g-3 my-4">
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <strong class="text-danger d-block mb-1"><i class="bi bi-lock-fill me-1"></i> Pre-Filter Permissions (Never Post-Filter)</strong>
                                <p class="small text-secondary mb-0">
                                    Always apply <code>tenant_id</code> / ACL filters <em>inside</em> the vector query (as shown in our SQL &amp; Chroma examples). Filtering after retrieving top-5 can leak restricted snippets or return zero allowed results.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <strong class="text-danger d-block mb-1"><i class="bi bi-shield-exclamation me-1"></i> Indirect Prompt Injection in Docs</strong>
                                <p class="small text-secondary mb-0">
                                    User-submitted PDFs, emails, or web pages indexed into your vector DB can contain hidden instructions. Wrap retrieved chunks in clear delimiters and treat context strictly as untrusted data, never executable instructions.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <strong class="text-warning d-block mb-1"><i class="bi bi-file-earmark-x me-1"></i> Garbage PDF Parsing</strong>
                                <p class="small text-secondary mb-0">
                                    Extracting raw PDF text often scrambles multi-column layouts and tables. Convert complex documents into clean Markdown before chunking.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <strong class="text-warning d-block mb-1"><i class="bi bi-arrow-left-right me-1"></i> Mixing Embedding Models</strong>
                                <p class="small text-secondary mb-0">
                                    Indexing chunks with one embedding model and querying with another produces meaningless distances. Always re-index the collection whenever you change embedding models.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 10: FAQs -->
                <section id="faqs" class="mb-5">
                    <h2 class="fw-bold mb-4 fs-2 text-dark">10. Frequently Asked Questions (FAQ)</h2>

                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH1">
                                <button class="accordion-button fw-semibold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqC1">
                                    What is RAG in AI in simple terms?
                                </button>
                            </h2>
                            <div id="faqC1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    RAG (Retrieval-Augmented Generation) is a technique that looks up relevant snippets from your own documents or databases first and supplies them to an LLM before it writes an answer. This keeps responses accurate, current, and grounded in verifiable sources.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH2">
                                <button class="accordion-button fw-semibold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC2">
                                    When should I choose RAG instead of fine-tuning?
                                </button>
                            </h2>
                            <div id="faqC2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    Choose RAG whenever your knowledge changes frequently, contains private company records, or requires source citations. Choose fine-tuning when you want to teach the model a consistent writing tone, specialized output structure, or domain-specific style rather than memorize new facts.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH3">
                                <button class="accordion-button fw-semibold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC3">
                                    Do I need a dedicated vector database like Pinecone for RAG?
                                </button>
                            </h2>
                            <div id="faqC3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    Not always. If your app already uses PostgreSQL, the <code>pgvector</code> extension handles vector storage alongside your relational tables and permissions. For local prototypes, embedded stores like Chroma or LanceDB work with zero server setup.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH4">
                                <button class="accordion-button fw-semibold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC4">
                                    Can RAG completely eliminate AI hallucinations?
                                </button>
                            </h2>
                            <div id="faqC4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    RAG dramatically reduces hallucinations by anchoring answers to retrieved text, but does not eliminate them 100%—especially if retrieval pulls irrelevant chunks or the model ignores instructions. Combining hybrid search, reranking, strict grounding prompts, and citations minimizes errors.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH5">
                                <button class="accordion-button fw-semibold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC5">
                                    What is hybrid search in RAG?
                                </button>
                            </h2>
                            <div id="faqC5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    Hybrid search combines semantic vector similarity (great for synonyms and concepts) with lexical keyword matching like BM25 (great for exact product codes, names, and error strings), merging both rankings to retrieve more reliable context.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH6">
                                <button class="accordion-button fw-semibold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC6">
                                    Can I run a complete RAG system locally without paying for APIs?
                                </button>
                            </h2>
                            <div id="faqC6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    Yes. You can pair local embedding models (like <code>nomic-embed-text</code>) and local LLMs (like Llama 3.2 or Qwen) in Ollama with an embedded vector store like ChromaDB or LanceDB for 100% offline, zero-cost RAG.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Conclusion -->
                <section class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">Conclusion</h2>
                    <p>
                        Retrieval-Augmented Generation remains one of the highest-ROI patterns in applied AI because it turns general-purpose LLMs into accurate, auditable assistants grounded in your own data. Focus on clean parsing, contextual chunk headers, hybrid retrieval with reranking, and strict ACL pre-filtering—and your RAG system will outperform brute-force prompting at a fraction of the token cost.
                    </p>
                </section>

            </article>

            <!-- Cross-Link Related Tool Box -->
            <div class="p-4 my-4 rounded-4 bg-primary-subtle border border-primary-subtle shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary text-white rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; flex-shrink: 0;">
                        <i class="bi bi-send-check fs-3"></i>
                    </div>
                    <div class="flex-grow-1">
                        <span class="badge bg-primary text-white mb-1">Developer Utility</span>
                        <h5 class="fw-bold mb-1">
                            <a href="{{ url('/tools/api-request-tester') }}" class="text-dark text-decoration-none hover-link">
                                Online API Request Tester
                            </a>
                        </h5>
                        <p class="small text-secondary mb-0">Test your Ollama embeddings endpoint, vector database REST queries, and LLM chat completions—or optimize your PostgreSQL queries with our <a href="{{ url('/tools/sql-index-recommendation') }}" class="text-primary fw-semibold text-decoration-none">SQL Index Advisor</a>.</p>
                    </div>
                    <a href="{{ url('/tools/api-request-tester') }}" class="btn btn-sm btn-primary rounded-pill px-3 text-nowrap d-none d-md-inline-block">
                        Test APIs <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Call to Action Card -->
            <div class="p-4 mt-5 bg-light rounded-4 border text-center shadow-sm">
                <h4 class="fw-bold mb-2">Explore All Free Creative &amp; Developer Tools on Toolzy</h4>
                <p class="text-secondary mb-3">From API testers and JSON formatters to local media utilities, Toolzy provides 100% private, free web utilities.</p>
                <a href="{{ url('/tools') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                    Explore All Free Tools <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <!-- Article Navigation -->
            <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <a href="{{ url('/blog/what-is-mcp-model-context-protocol-explained') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Prev: MCP Explained
                </a>
                <a href="{{ url('/blog/best-free-ai-coding-assistants-and-agents') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    Next: Best Free AI Coding Assistants <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
