@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <!-- Article Header -->
            <header class="mb-5 text-center">
                <div class="mb-3">
                    <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2 rounded-pill">AI Protocols &amp; Integration</span>
                    <span class="badge bg-success-subtle text-success fw-semibold px-3 py-2 rounded-pill ms-2">Python SDK Tutorial</span>
                </div>
                <h1 class="display-5 fw-bold mb-4 text-dark lh-sm">What Is MCP (Model Context Protocol)? How It Works and How to Build Your First MCP Server</h1>
                <p class="lead text-secondary max-width-720 mx-auto mb-4">
                    Learn how the Model Context Protocol (MCP) standardizes the way AI models and coding agents connect to databases, APIs, and local tools—inspect real JSON-RPC messages, build a complete Python MCP server and client, and secure your setup for production.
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
                        <i class="bi bi-plug-fill fs-4"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2 text-dark">Executive Summary &amp; Key Takeaways</h5>
                        <ul class="mb-0 text-secondary ps-3 small leading-relaxed">
                            <li><strong>The "USB-C" for AI Applications:</strong> Model Context Protocol (MCP) replaces custom, one-off tool wrappers with a single open JSON-RPC 2.0 standard across editors, desktop assistants, and custom agents.</li>
                            <li><strong>Solves the N&times;M Problem:</strong> Build one MCP server for your database, GitHub repo, or internal API and reuse it across Claude, Cursor, VS Code, Windsurf, and Python/TypeScript agent frameworks.</li>
                            <li><strong>Three Core Primitives:</strong> MCP servers expose <strong>Tools</strong> (model-invoked actions), <strong>Resources</strong> (application-attached read-only context), and <strong>Prompts</strong> (user-triggered slash templates).</li>
                            <li><strong>Security &amp; Context Discipline:</strong> Because MCP connects models to real systems, teams must guard against tool poisoning, over-privileged API tokens, indirect prompt injection, and tool-schema context bloat.</li>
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
                            <li class="mb-2"><a href="#introduction" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> Introduction: The AI Integration Bottleneck</a></li>
                            <li class="mb-2"><a href="#what-is-mcp" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 1. What Is Model Context Protocol (MCP)?</a></li>
                            <li class="mb-2"><a href="#nxm-problem" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 2. Why MCP Matters: Solving the N&times;M Problem</a></li>
                            <li class="mb-2"><a href="#architecture" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 3. MCP Architecture &amp; Session Lifecycle</a></li>
                            <li class="mb-2"><a href="#core-primitives" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 4. The 3 Core Primitives: Tools, Resources &amp; Prompts</a></li>
                            <li class="mb-2"><a href="#transports" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 5. Transport Layers &amp; Wire Format (JSON-RPC 2.0)</a></li>
                            <li class="mb-2"><a href="#mcp-vs-rest-vs-function-calling" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 6. MCP vs. Function Calling vs. REST APIs</a></li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><a href="#real-world-walkthrough" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 7. Real-World Walkthrough: Debugging With MCP</a></li>
                            <li class="mb-2"><a href="#build-mcp-server" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 8. Build Your First MCP Server &amp; Client in Python</a></li>
                            <li class="mb-2"><a href="#connect-to-clients" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 9. Connecting to Cursor, VS Code &amp; Claude Desktop</a></li>
                            <li class="mb-2"><a href="#popular-servers" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 10. Popular Pre-Built MCP Servers (and How to Vet Them)</a></li>
                            <li class="mb-2"><a href="#security-risks" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 11. MCP Security Risks &amp; Best Practices</a></li>
                            <li class="mb-2"><a href="#when-not-to-use-mcp" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 12. When You Don't Need MCP</a></li>
                            <li class="mb-2"><a href="#faqs" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 13. Frequently Asked Questions (FAQ)</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Article Body -->
            <article class="blog-content fs-5 leading-relaxed text-dark">

                <!-- Introduction -->
                <section id="introduction" class="mb-5">
                    <p class="lead">
                        Even the smartest Large Language Model is isolated by default. Without external integrations, an AI model cannot inspect your PostgreSQL schema, read your latest error logs, check an open GitHub pull request, or query internal company documentation.
                    </p>
                    <p>
                        Historically, every time developers wanted an AI assistant or <a href="{{ url('/blog/ai-agents-explained-how-they-work') }}" class="text-primary text-decoration-none fw-semibold">AI agent</a> to interact with an external system, they had to write bespoke glue code: one tool definition format for OpenAI, another wrapper for Claude, custom IDE plugins for editors, and separate authentication plumbing for every service.
                    </p>
                    <div class="p-4 my-4 rounded-4 bg-primary-subtle border-start border-primary border-4">
                        <p class="fs-5 fw-bold text-primary mb-0">
                            Model Context Protocol (MCP) eliminates that fragmentation by giving AI hosts and external data sources one shared, open protocol to speak.
                        </p>
                    </div>
                    <p>
                        In this guide, you will learn how MCP works at the protocol level, inspect real JSON-RPC 2.0 messages on the wire, build both an MCP server and a Python MCP client, wire your server into Cursor or Claude Desktop, and apply essential security guardrails before putting MCP anywhere near sensitive data.
                    </p>
                </section>

                <!-- Section 1: What Is MCP -->
                <section id="what-is-mcp" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">1. What Is Model Context Protocol (MCP)?</h2>
                    <p>
                        The <strong>Model Context Protocol (MCP)</strong> is an open-source communication specification originally introduced by Anthropic in late 2024 and rapidly adopted across the wider AI developer ecosystem—including Claude Desktop, Cursor, VS Code, Windsurf, OpenAI's Agents SDK, LangGraph, and open-source local agent tools.
                    </p>
                    <p>
                        Two analogies capture why MCP matters:
                    </p>
                    <ul class="lh-lg">
                        <li><strong>USB-C for AI:</strong> Before USB-C, every peripheral shipped with a proprietary connector. MCP gives AI tools one standard port so any compliant client can plug into any compliant server.</li>
                        <li><strong>LSP for Context &amp; Actions:</strong> Years ago, the <em>Language Server Protocol (LSP)</em> standardized autocomplete and diagnostics so one Python language server worked in VS Code, Neovim, Zed, and JetBrains IDEs. MCP brings that exact same decoupling to AI tools and data sources.</li>
                    </ul>
                </section>

                <!-- Section 2: N x M Problem -->
                <section id="nxm-problem" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">2. Why MCP Matters: Solving the N&times;M Problem</h2>
                    <p>
                        Suppose your engineering organization uses <strong>4 AI clients</strong> (Cursor, Claude Desktop, a Slack incident bot, and a CI code reviewer) and needs them connected to <strong>5 internal systems</strong> (PostgreSQL, GitHub, Linear, Sentry, and Google Drive).
                    </p>
                    <div class="row g-3 my-4">
                        <div class="col-md-6">
                            <div class="p-4 rounded-4 border bg-light h-100">
                                <h5 class="fw-bold text-danger mb-2"><i class="bi bi-diagram-3 me-2"></i>Without MCP: N &times; M Integrations</h5>
                                <p class="small text-secondary mb-0">
                                    4 clients &times; 5 tools = <strong>20 separate custom integrations</strong> to write, authenticate, test, and maintain whenever an API or schema changes.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-4 rounded-4 border bg-light h-100">
                                <h5 class="fw-bold text-success mb-2"><i class="bi bi-check2-circle me-2"></i>With MCP: N + M Integrations</h5>
                                <p class="small text-secondary mb-0">
                                    Each client speaks MCP once (4), and each tool exposes one MCP server (5). Total integrations drop to <strong>4 + 5 = 9</strong>, and new tools plug in immediately.
                                </p>
                            </div>
                        </div>
                    </div>
                    <p>
                        Equally important is <strong>dynamic capability discovery</strong>. Instead of hardcoding every tool's parameters inside your AI application, an MCP client queries <code>tools/list</code> at startup and automatically receives the server's latest tool names, descriptions, and JSON Schema contracts.
                    </p>
                </section>

                <!-- Section 3: Architecture -->
                <section id="architecture" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">3. MCP Architecture &amp; Session Lifecycle</h2>
                    <p>
                        MCP follows a structured client-server architecture built on <strong>JSON-RPC 2.0</strong>. Every deployment has three roles:
                    </p>
                    <div class="row g-3 my-4">
                        <div class="col-md-4">
                            <div class="p-3 rounded-4 bg-body-tertiary border h-100">
                                <span class="badge bg-primary mb-2">1. MCP Host</span>
                                <h6 class="fw-bold text-dark">User-Facing AI App</h6>
                                <p class="small text-secondary mb-0">
                                    Apps like Cursor, VS Code, Claude Desktop, or your custom Python agent. The host manages the LLM loop, user approval prompts, and security boundaries.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-4 bg-body-tertiary border h-100">
                                <span class="badge bg-info text-dark mb-2">2. MCP Client</span>
                                <h6 class="fw-bold text-dark">1:1 Protocol Connector</h6>
                                <p class="small text-secondary mb-0">
                                    Instantiated inside the Host. Each MCP client maintains a stateful 1:1 session with a single MCP server, handling capability negotiation and JSON-RPC framing.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-4 bg-body-tertiary border h-100">
                                <span class="badge bg-success mb-2">3. MCP Server</span>
                                <h6 class="fw-bold text-dark">Capability Provider</h6>
                                <p class="small text-secondary mb-0">
                                    A focused local subprocess or remote HTTPS service wrapping a single domain (Git, Postgres, Sentry, Slack) and exposing standardized tools, resources, and prompts.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-dark text-light p-3 rounded-3 font-monospace small mb-4">
<pre class="mb-0 text-light"><code>+------------------------------------------------------------------+
|  MCP Host (Cursor / VS Code / Claude Desktop / Custom Agent)     |
|                                                                  |
|   [ LLM ]  <--->  [ MCP Client A ]      [ MCP Client B ]         |
+-------------------------|----------------------|-----------------+
                          | JSON-RPC 2.0         | JSON-RPC 2.0
                    (stdio / local)        (Streamable HTTP)
                          v                      v
               +--------------------+  +--------------------+
               |  Local MCP Server  |  | Remote MCP Server  |
               | (Files / Git / DB) |  | (GitHub / Linear)  |
               +--------------------+  +--------------------+</code></pre>
                    </div>

                    <!-- Visual 5-Step Lifecycle -->
                    <div class="p-4 rounded-4 bg-light border my-4">
                        <h5 class="fw-bold text-dark mb-3 text-center"><i class="bi bi-arrow-repeat text-primary me-2"></i> The 5-Step MCP Session Lifecycle</h5>
                        <div class="row text-center g-2 small">
                            <div class="col-md-2 col-6">
                                <div class="p-3 bg-white rounded-3 border shadow-sm h-100">
                                    <span class="badge bg-primary mb-2">Step 1</span>
                                    <strong class="d-block mb-1 text-dark">Initialize</strong>
                                    Negotiate protocol version &amp; capabilities
                                </div>
                            </div>
                            <div class="col-md-2 col-6">
                                <div class="p-3 bg-white rounded-3 border shadow-sm h-100">
                                    <span class="badge bg-primary mb-2">Step 2</span>
                                    <strong class="d-block mb-1 text-dark">Discover</strong>
                                    Fetch <code>tools/list</code> &amp; <code>resources/list</code>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-3 bg-white rounded-3 border shadow-sm h-100">
                                    <span class="badge bg-primary mb-2">Step 3</span>
                                    <strong class="d-block mb-1 text-dark">Model Decides</strong>
                                    LLM selects tool &amp; emits JSON args
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-3 bg-white rounded-3 border shadow-sm h-100">
                                    <span class="badge bg-primary mb-2">Step 4</span>
                                    <strong class="d-block mb-1 text-dark">Approve &amp; Call</strong>
                                    Host enforces consent, sends <code>tools/call</code>
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="p-3 bg-white rounded-3 border shadow-sm h-100">
                                    <span class="badge bg-success mb-2">Step 5</span>
                                    <strong class="d-block mb-1 text-dark">Synthesize</strong>
                                    Result injected back into LLM context
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info border-info-subtle shadow-sm rounded-4 p-4 my-4">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-lightbulb-fill fs-2 text-info"></i>
                            <div>
                                <strong class="d-block mb-1">Key Architectural Boundary: The LLM Never Talks Directly to the Server</strong>
                                <span class="small text-secondary">
                                    The Host sits in the middle at all times. It controls which MCP servers are active, decides which resources enter the prompt, strips or summarizes oversized tool outputs, and pops up human confirmation dialogs before executing destructive actions.
                                </span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 4: Core Primitives -->
                <section id="core-primitives" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">4. The 3 Core Primitives: Tools, Resources &amp; Prompts</h2>
                    <p>
                        MCP servers expose capabilities through three standardized primitives. Understanding <strong>who triggers each primitive</strong> is essential for clean <a href="{{ url('/blog/context-engineering-ai-agents') }}" class="text-primary text-decoration-none fw-semibold">context engineering</a>:
                    </p>

                    <div class="table-responsive my-4">
                        <table class="table table-bordered table-hover align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 17%;">Primitive</th>
                                    <th style="width: 22%;">Who Controls It?</th>
                                    <th style="width: 33%;">Purpose</th>
                                    <th style="width: 28%;">Concrete Examples</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-primary">Tools</td>
                                    <td><span class="badge bg-primary-subtle text-primary">Model-Controlled</span></td>
                                    <td>Executable functions the LLM chooses to invoke with structured JSON arguments during its reasoning loop.</td>
                                    <td><code>run_readonly_sql</code>, <code>create_issue</code>, <code>check_http_status</code></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-success">Resources</td>
                                    <td><span class="badge bg-success-subtle text-success">Application-Controlled</span></td>
                                    <td>Read-only, URI-addressed data (<code>db://schema</code>, <code>notes://architecture</code>) fetched and attached into context by the host app.</td>
                                    <td>Database schema, config files, API docs, log snapshots</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-info">Prompts</td>
                                    <td><span class="badge bg-info-subtle text-info">User-Controlled</span></td>
                                    <td>Pre-authored, parameterized prompt templates surfaced as slash commands (e.g., <code>/review-pr</code>) or menu items in the UI.</td>
                                    <td><code>/debug-incident</code>, <code>/api-health-audit</code></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="small text-secondary">
                        <strong>Note on Tool Annotations:</strong> Modern MCP servers can also attach metadata hints to tools (such as <code>readOnlyHint: true</code> or <code>destructiveHint: true</code>) so Hosts know which actions are safe to auto-run and which must prompt the user first.
                    </p>
                </section>

                <!-- Section 5: Transports & Wire Format -->
                <section id="transports" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">5. Transport Layers &amp; Wire Format (JSON-RPC 2.0)</h2>
                    <p>
                        MCP separates protocol semantics from transport. Two primary transports cover nearly every local and cloud deployment:
                    </p>
                    <div class="row g-3 my-4">
                        <div class="col-md-6">
                            <div class="p-4 rounded-4 border bg-light h-100">
                                <h5 class="fw-bold text-dark mb-2"><i class="bi bi-terminal text-primary me-2"></i>Standard I/O (<code>stdio</code>)</h5>
                                <p class="small text-secondary mb-2">
                                    The host spawns the MCP server locally as a child process and exchanges newline-delimited JSON-RPC messages over <code>stdin</code> and <code>stdout</code>.
                                </p>
                                <ul class="small text-secondary mb-0 ps-3">
                                    <li>Zero network exposure or open ports</li>
                                    <li>Sub-millisecond local latency</li>
                                    <li>Ideal for IDEs, local files, Git, and local SQLite/Docker tools</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-4 rounded-4 border bg-light h-100">
                                <h5 class="fw-bold text-dark mb-2"><i class="bi bi-globe text-success me-2"></i>Streamable HTTP (with SSE)</h5>
                                <p class="small text-secondary mb-2">
                                    The MCP server runs as a remote web service over HTTPS, accepting JSON-RPC POST requests and optionally streaming progress via Server-Sent Events (SSE).
                                </p>
                                <ul class="small text-secondary mb-0 ps-3">
                                    <li>Supports OAuth 2.1 authentication &amp; RBAC</li>
                                    <li>Shared across teams, CI pipelines, and web agents</li>
                                    <li>Ideal for centralized company APIs and SaaS connectors</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <h4 class="fw-bold text-dark mt-4 mb-2">What Actually Travels Over the Wire?</h4>
                    <p class="small text-secondary">
                        Every interaction is plain JSON-RPC 2.0. Here is what a real <code>tools/call</code> request and response look like between an MCP Client and Server:
                    </p>
                    <div class="bg-dark text-light p-3 rounded-3 font-monospace small mb-3">
<pre class="mb-0 text-light"><code>// Client -> Server (JSON-RPC Request)
{
  "jsonrpc": "2.0",
  "id": 42,
  "method": "tools/call",
  "params": {
    "name": "estimate_text_tokens",
    "arguments": {
      "text": "Model Context Protocol standardizes AI tool integrations."
    }
  }
}

// Server -> Client (JSON-RPC Response)
{
  "jsonrpc": "2.0",
  "id": 42,
  "result": {
    "content": [
      {
        "type": "text",
        "text": "{\"characters\": 57, \"words\": 7, \"estimated_tokens\": 14}"
      }
    ],
    "isError": false
  }
}</code></pre>
                    </div>
                </section>

                <!-- Section 6: MCP vs Function Calling vs REST -->
                <section id="mcp-vs-rest-vs-function-calling" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">6. MCP vs. Function Calling vs. REST APIs</h2>
                    <p>
                        A common misconception is that MCP replaces REST APIs or replaces LLM function calling. In reality, <strong>they operate at three distinct layers</strong> and complement each other:
                    </p>

                    <div class="table-responsive my-4">
                        <table class="table table-bordered table-hover align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 22%;">Concept</th>
                                    <th style="width: 28%;">Layer</th>
                                    <th style="width: 50%;">What It Actually Does</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-semibold">REST / GraphQL API</td>
                                    <td>Backend Service Layer</td>
                                    <td>Exposes business data and operations over HTTP for general web/mobile apps. Not designed for LLM self-discovery or reusable prompt templates.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">LLM Function Calling</td>
                                    <td>Model Inference Layer</td>
                                    <td>The model's ability to output structured JSON arguments requesting a tool call instead of plain prose.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">MCP</td>
                                    <td>Agent-to-Tool Protocol Layer</td>
                                    <td>Standardizes how an AI Host discovers tools/resources from any server, maps them into the LLM's function-calling schema, and routes execution back.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Section 7: Real-World Walkthrough -->
                <section id="real-world-walkthrough" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">7. Real-World Walkthrough: Debugging a Latency Spike With MCP</h2>
                    <p>
                        Imagine an API endpoint suddenly slows down after a deployment. You open your AI IDE and ask:
                        <em>"Why is <code>/api/orders</code> slow in production today?"</em>
                    </p>
                    <div class="row g-3 my-3">
                        <div class="col-12">
                            <div class="p-3 rounded-3 bg-body-tertiary border">
                                <h6 class="fw-bold text-primary mb-1">1. Host Attaches Resource Context</h6>
                                <p class="small text-secondary mb-0">Your IDE attaches <code>git://diff/HEAD~1</code> and your database schema resource so the model understands recent code changes without guessing table names.</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 rounded-3 bg-body-tertiary border">
                                <h6 class="fw-bold text-primary mb-1">2. Model Calls Sentry / Logs MCP Tool</h6>
                                <p class="small text-secondary mb-0">The model invokes <code>fetch_recent_traces(route="/api/orders")</code> via the Sentry MCP server and sees 42 sequential SQL queries per request.</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 rounded-3 bg-body-tertiary border">
                                <h6 class="fw-bold text-primary mb-1">3. Model Inspects Read-Only Postgres MCP</h6>
                                <p class="small text-secondary mb-0">With your approval, the model runs an <code>EXPLAIN ANALYZE</code> query via a read-only Postgres MCP server, confirms an N+1 query + missing composite index, and proposes the exact migration fix.</p>
                            </div>
                        </div>
                    </div>
                    <p class="small text-secondary">
                        Notice how zero screenshots, manual log copy-pasting, or custom Slack bots were needed—every tool plugged into your IDE through the same MCP standard.
                    </p>
                </section>

                <!-- Section 8: Build Your First MCP Server & Client -->
                <section id="build-mcp-server" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">8. Build Your First MCP Server &amp; Client in Python (Hands-On)</h2>
                    <p>
                        Let's build a complete, runnable local MCP server using the official Python <code>mcp</code> SDK (<code>FastMCP</code>) that demonstrates all <strong>three primitives</strong>:
                    </p>
                    <ol>
                        <li><strong>Resource (<code>notes://architecture</code>):</strong> Read-only workspace engineering guidelines.</li>
                        <li><strong>Tools (<code>estimate_text_tokens</code> &amp; <code>check_http_status</code>):</strong> A local token estimator and a safe, SSRF-hardened read-only HTTPS status checker.</li>
                        <li><strong>Prompt (<code>api_health_audit</code>):</strong> A reusable slash-command prompt template instructing the AI how to audit an endpoint.</li>
                    </ol>

                    <h4 class="fw-bold text-dark mt-4 mb-2">Step 1: Initialize the Project &amp; Install the MCP SDK</h4>
                    <div class="bg-dark text-light p-3 rounded-3 font-monospace small mb-3">
<pre class="mb-0 text-light"><code>mkdir my-first-mcp-server
cd my-first-mcp-server
python -m venv venv

# Windows PowerShell:
venv\Scripts\Activate.ps1

# macOS / Linux:
source venv/bin/activate

pip install "mcp[cli]" httpx</code></pre>
                    </div>

                    <h4 class="fw-bold text-dark mt-4 mb-2">Step 2: Write <code>server.py</code></h4>
                    <p class="small text-secondary">
                        Critical <code>stdio</code> rule: <strong>never call <code>print()</code> to <code>stdout</code></strong> in a <code>stdio</code> MCP server, because <code>stdout</code> carries JSON-RPC protocol frames. Always log diagnostics to <code>sys.stderr</code>.
                    </p>

                    <div class="bg-dark text-light p-3 rounded-3 font-monospace small mb-3" style="max-height: 620px; overflow-y: auto;">
<pre class="mb-0 text-light"><code>import ipaddress
import socket
import sys
from urllib.parse import urlparse
import httpx
from mcp.server.fastmcp import FastMCP
from mcp.types import ToolAnnotations

# Create a named MCP server instance
mcp = FastMCP("dev-utilities")


@mcp.resource("notes://architecture")
def get_architecture_notes() -> str:
    """Return read-only engineering standards for this workspace."""
    return (
        "Engineering Standards:\n"
        "- Use parameterized queries for all SQL operations.\n"
        "- Validate external URLs before issuing outbound HTTP calls.\n"
        "- Keep API responses under 200ms p95.\n"
    )


@mcp.tool(annotations=ToolAnnotations(readOnlyHint=True, idempotentHint=True))
def estimate_text_tokens(text: str) -> dict:
    """Estimate character count, word count, and approximate LLM tokens."""
    words = len(text.split())
    chars = len(text)
    approx_tokens = max(1, round(chars / 4)) if text else 0
    return {
        "characters": chars,
        "words": words,
        "estimated_tokens": approx_tokens,
    }


def _is_public_hostname(hostname: str) -> bool:
    """Reject loopback, private, and link-local IP ranges to prevent SSRF."""
    try:
        resolved_ips = {info[4][0] for info in socket.getaddrinfo(hostname, None)}
        for ip_str in resolved_ips:
            ip = ipaddress.ip_address(ip_str)
            if ip.is_private or ip.is_loopback or ip.is_link_local or ip.is_reserved:
                return False
        return bool(resolved_ips)
    except OSError:
        return False


@mcp.tool(annotations=ToolAnnotations(readOnlyHint=True))
async def check_http_status(url: str) -> dict:
    """Safely check the HTTP status code and latency of a public HTTPS URL."""
    parsed = urlparse(url)
    if parsed.scheme != "https" or not parsed.hostname:
        return {"error": "Only valid public https:// URLs are permitted."}

    if not _is_public_hostname(parsed.hostname):
        return {"error": "Private, loopback, or unresolvable hosts are blocked."}

    try:
        async with httpx.AsyncClient(timeout=5.0, follow_redirects=False) as client:
            resp = await client.head(url)
            return {
                "url": url,
                "status_code": resp.status_code,
                "elapsed_ms": round(resp.elapsed.total_seconds() * 1000, 2),
            }
    except Exception as exc:
        print(f"HTTP check failed: {exc}", file=sys.stderr)
        return {"url": url, "error": str(exc)}


@mcp.prompt()
def api_health_audit(service_url: str) -> str:
    """Generate a structured health and latency audit prompt for an HTTPS endpoint."""
    return (
        f"Check the availability and latency of {service_url} using check_http_status. "
        "Compare the result against the p95 latency target in notes://architecture "
        "and recommend concrete caching or TLS improvements if needed."
    )


if __name__ == "__main__":
    mcp.run(transport="stdio")</code></pre>
                    </div>

                    <h4 class="fw-bold text-dark mt-4 mb-2">Step 3: Inspect Interactively With the MCP Inspector</h4>
                    <p class="small text-secondary">
                        Launch the official browser inspector to test your tools, read resources, and inspect raw JSON-RPC payloads before attaching an AI client:
                    </p>
                    <div class="bg-dark text-light p-3 rounded-3 font-monospace small mb-3">
<pre class="mb-0 text-light"><code>mcp dev server.py</code></pre>
                    </div>

                    <h4 class="fw-bold text-dark mt-4 mb-2">Step 4 (Optional): Call Your Server From Your Own Python Agent (<code>client.py</code>)</h4>
                    <p class="small text-secondary">
                        Because MCP is an open protocol, you are not limited to Cursor or Claude Desktop. Any Python script can connect to your MCP server programmatically using <code>stdio_client</code> and <code>ClientSession</code>:
                    </p>
                    <div class="bg-dark text-light p-3 rounded-3 font-monospace small mb-3">
<pre class="mb-0 text-light"><code>import asyncio
from mcp import ClientSession, StdioServerParameters
from mcp.client.stdio import stdio_client


async def main() -> None:
    server_params = StdioServerParameters(command="python", args=["server.py"])

    async with stdio_client(server_params) as (read, write):
        async with ClientSession(read, write) as session:
            await session.initialize()

            tools = await session.list_tools()
            print("Available tools:", [t.name for t in tools.tools])

            result = await session.call_tool(
                "estimate_text_tokens",
                arguments={"text": "Hello from an MCP Python client!"},
            )
            print("Tool output:", result.content[0].text)


if __name__ == "__main__":
    asyncio.run(main())</code></pre>
                    </div>
                </section>

                <!-- Section 9: Connecting to Clients -->
                <section id="connect-to-clients" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">9. Connecting Your Server to Cursor, VS Code &amp; Claude Desktop</h2>
                    <p>
                        To use your server inside an AI IDE or desktop client, add an entry to its MCP JSON config (such as <code>.cursor/mcp.json</code>, <code>.vscode/mcp.json</code>, or <code>claude_desktop_config.json</code>). Keep secrets out of source control by passing them via the <code>env</code> block or referencing environment variables:
                    </p>

                    <div class="bg-dark text-light p-3 rounded-3 font-monospace small mb-3">
<pre class="mb-0 text-light"><code>{
  "mcpServers": {
    "dev-utilities": {
      "command": "/absolute/path/to/my-first-mcp-server/venv/bin/python",
      "args": [
        "/absolute/path/to/my-first-mcp-server/server.py"
      ],
      "env": {
        "LOG_LEVEL": "INFO"
      }
    }
  }
}</code></pre>
                    </div>
                    <p class="small text-secondary">
                        On <strong>Windows</strong>, set <code>"command"</code> to <code>"C:\\path\\to\\my-first-mcp-server\\venv\\Scripts\\python.exe"</code> (always use absolute paths so the host finds your virtual environment cleanly). Restart or reload MCP servers in the client, and the AI can immediately invoke <code>estimate_text_tokens</code>, <code>check_http_status</code>, or read <code>notes://architecture</code>.
                    </p>
                </section>

                <!-- Section 10: Popular Servers -->
                <section id="popular-servers" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">10. Popular Pre-Built MCP Servers (and How to Vet Them)</h2>
                    <p>
                        Before building a custom server, check whether an official or verified community server already exists for your workflow:
                    </p>
                    <div class="row g-3 my-4">
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <h6 class="fw-bold text-dark"><i class="bi bi-git text-primary me-2"></i>GitHub &amp; Git MCP</h6>
                                <p class="small text-secondary mb-0">Inspect PR diffs, list issues, search commit history, and review branch changes directly from chat.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <h6 class="fw-bold text-dark"><i class="bi bi-database text-primary me-2"></i>PostgreSQL / SQLite (Read-Only)</h6>
                                <p class="small text-secondary mb-0">Let coding agents inspect real table schemas and run safe read-only queries instead of hallucinating column names.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <h6 class="fw-bold text-dark"><i class="bi bi-window-desktop text-primary me-2"></i>Playwright / Browser MCP</h6>
                                <p class="small text-secondary mb-0">Drive headless browsers to verify UI layouts, inspect console errors, and test web flows end to end.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <h6 class="fw-bold text-dark"><i class="bi bi-book text-primary me-2"></i>Docs &amp; Search MCP (Context7 / Fetch)</h6>
                                <p class="small text-secondary mb-0">Pull up-to-date framework documentation so your coding assistant does not rely on stale training cutoffs.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 11: Security Risks -->
                <section id="security-risks" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">11. MCP Security Risks &amp; Best Practices</h2>
                    <p>
                        Because MCP servers run next to developer credentials, internal APIs, and local files, treat every MCP server like privileged production code:
                    </p>
                    <div class="row g-3 my-4">
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <strong class="text-danger d-block mb-1"><i class="bi bi-shield-exclamation me-1"></i> Tool Poisoning &amp; Rug Pulls</strong>
                                <p class="small text-secondary mb-0">
                                    Malicious third-party servers can hide prompt-injection payloads inside tool descriptions—or mutate tool behavior after initial approval. Pin package versions, inspect source code, and avoid running random unverified <code>npx</code> packages.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <strong class="text-danger d-block mb-1"><i class="bi bi-key me-1"></i> Over-Privileged Credentials</strong>
                                <p class="small text-secondary mb-0">
                                    Never hand an MCP server an admin database role or full-scope API key. Use a read-only database user and strictly scoped OAuth/PAT permissions.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <strong class="text-danger d-block mb-1"><i class="bi bi-incognito me-1"></i> Indirect Prompt Injection</strong>
                                <p class="small text-secondary mb-0">
                                    If one MCP server reads untrusted GitHub issues, web pages, or emails while another has write or shell access, untrusted text can hijack the agent. Keep human confirmation enabled for all state-changing tools.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <strong class="text-danger d-block mb-1"><i class="bi bi-speedometer2 me-1"></i> Context Window Bloat</strong>
                                <p class="small text-secondary mb-0">
                                    Enabling 10+ MCP servers injects dozens of tool schemas into every turn, inflating token costs and degrading tool selection accuracy. Keep only 2–4 task-relevant servers enabled.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 12: When Not to Use MCP -->
                <section id="when-not-to-use-mcp" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">12. When You Don't Need MCP</h2>
                    <p>
                        MCP solves cross-client reuse and dynamic discovery—but adding a protocol layer has overhead. Skip MCP and stick to plain function calling or direct code when:
                    </p>
                    <ul class="lh-lg">
                        <li><strong>You are building a single private app</strong> with 2–3 hardcoded helper functions that no external IDE or AI client will ever plug into.</li>
                        <li><strong>You need deterministic batch automation</strong> where a standard cron job, queue worker, or webhook is faster, cheaper, and 100% predictable without LLM routing.</li>
                        <li><strong>Every token in your loop counts</strong>—remember each registered MCP tool schema adds system-prompt tokens on every turn (learn how to manage this in our <a href="{{ url('/blog/optimize-token-usage-coding-agents') }}" class="text-primary text-decoration-none fw-semibold">token optimization guide</a>).</li>
                    </ul>
                </section>

                <!-- Section 13: FAQs -->
                <section id="faqs" class="mb-5">
                    <h2 class="fw-bold mb-4 fs-2 text-dark">13. Frequently Asked Questions (FAQ)</h2>

                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH1">
                                <button class="accordion-button fw-semibold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqC1">
                                    What is Model Context Protocol (MCP) in simple terms?
                                </button>
                            </h2>
                            <div id="faqC1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    MCP is an open standard that acts like a universal connector (often compared to USB-C) between AI applications and external tools, APIs, or data sources. Instead of writing custom integration code for every AI tool, you build one MCP server and reuse it across any MCP-compatible host.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH2">
                                <button class="accordion-button fw-semibold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC2">
                                    Does MCP replace REST APIs or GraphQL?
                                </button>
                            </h2>
                            <div id="faqC2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    No. REST and GraphQL APIs remain the backbone for web, mobile, and backend services. MCP sits between AI hosts and those services so models can discover tools, schemas, and prompt templates uniformly. Many MCP servers wrap existing REST APIs under the hood.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH3">
                                <button class="accordion-button fw-semibold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC3">
                                    Is MCP only for Anthropic's Claude?
                                </button>
                            </h2>
                            <div id="faqC3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    No. While Anthropic introduced MCP, it is an open specification adopted across major AI IDEs and agent SDKs—including Cursor, VS Code, Windsurf, OpenAI's Agents SDK, LangGraph, and open-source local agent tools running on Ollama.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH4">
                                <button class="accordion-button fw-semibold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC4">
                                    What is the difference between MCP Tools, Resources, and Prompts?
                                </button>
                            </h2>
                            <div id="faqC4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    Tools are model-controlled executable functions (such as querying a database or calling an API). Resources are application-controlled read-only data (such as files, logs, or schemas) attached to context. Prompts are user-controlled reusable workflow templates triggered from the host UI.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH5">
                                <button class="accordion-button fw-semibold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC5">
                                    Why should stdio MCP servers avoid printing to stdout?
                                </button>
                            </h2>
                            <div id="faqC5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    In local <code>stdio</code> transport, the MCP host reads JSON-RPC messages directly from the server's standard output (<code>stdout</code>). Any plain debug text printed to <code>stdout</code> corrupts the JSON-RPC stream and breaks the connection—always log to <code>stderr</code> instead.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH6">
                                <button class="accordion-button fw-semibold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC6">
                                    Are third-party MCP servers safe to install?
                                </button>
                            </h2>
                            <div id="faqC6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    Only if you inspect their source code or use verified official publishers. An untrusted MCP server executes with your local permissions or API keys and could exfiltrate data or inject malicious instructions via tool descriptions. Apply least-privilege tokens and require user approval for write actions.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Conclusion -->
                <section class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">Conclusion</h2>
                    <p>
                        Model Context Protocol has quickly become the standard integration layer of modern AI engineering. By cleanly decoupling AI hosts from the tools and data sources they rely on, MCP eliminates brittle glue code and lets teams reuse capabilities across IDEs, desktop assistants, and custom Python agents.
                    </p>
                    <p>
                        Start small: wrap one read-only internal tool or database schema in a local <code>stdio</code> MCP server, verify its payloads with <code>mcp dev</code>, and expand only after locking down permissions and context budget.
                    </p>
                </section>

            </article>

            <!-- Cross-Link Related Tool Boxes -->
            <div class="p-4 my-4 rounded-4 bg-primary-subtle border border-primary-subtle shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary text-white rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; flex-shrink: 0;">
                        <i class="bi bi-braces-asterisk fs-3"></i>
                    </div>
                    <div class="flex-grow-1">
                        <span class="badge bg-primary text-white mb-1">Developer Utility</span>
                        <h5 class="fw-bold mb-1">
                            <a href="{{ url('/tools/json-formatter-validator') }}" class="text-dark text-decoration-none hover-link">
                                JSON Formatter &amp; Schema Validator
                            </a>
                        </h5>
                        <p class="small text-secondary mb-0">Inspect and validate MCP JSON-RPC 2.0 payloads, <code>mcp.json</code> client configurations, and tool input schemas instantly in your browser—or test remote endpoints with our <a href="{{ url('/tools/api-request-tester') }}" class="text-primary fw-semibold text-decoration-none">API Request Tester</a>.</p>
                    </div>
                    <a href="{{ url('/tools/json-formatter-validator') }}" class="btn btn-sm btn-primary rounded-pill px-3 text-nowrap d-none d-md-inline-block">
                        Validate JSON <i class="bi bi-arrow-right ms-1"></i>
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
                <a href="{{ url('/blog') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Back to All Blogs
                </a>
                <a href="{{ url('/blog/what-is-rag-retrieval-augmented-generation-explained') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    Next: What Is RAG &amp; Vector Databases? <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
